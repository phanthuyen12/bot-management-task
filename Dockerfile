FROM php:8.3-cli-alpine

RUN apk add --no-cache \
    bash \
    curl \
    git \
    unzip \
    libzip-dev \
    mysql-client \
    netcat-openbsd \
    $PHPIZE_DEPS

RUN docker-php-ext-install \
    pdo_mysql \
    zip \
    pcntl

RUN pecl install redis && docker-php-ext-enable redis

# Cài đặt ngrok tự động nhận diện chip (Intel/AMD hoặc Apple Silicon/ARM)
RUN ARCH=$(uname -m) && \
    if [ "$ARCH" = "x86_64" ]; then \
        NGROK_URL="https://bin.equinox.io/c/bNyj1mQVY4c/ngrok-v3-stable-linux-amd64.tgz"; \
    elif [ "$ARCH" = "aarch64" ] || [ "$ARCH" = "arm64" ]; then \
        NGROK_URL="https://bin.equinox.io/c/bNyj1mQVY4c/ngrok-v3-stable-linux-arm64.tgz"; \
    else \
        echo "Unsupported architecture: $ARCH" && exit 1; \
    fi && \
    curl -sLo /tmp/ngrok.tgz "$NGROK_URL" && \
    tar -xvzf /tmp/ngrok.tgz -C /usr/local/bin && \
    rm /tmp/ngrok.tgz

WORKDIR /var/www/html

# COPY FULL SOURCE TRƯỚC
COPY . .

# SAU ĐÓ composer install
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

RUN chmod -R 777 storage bootstrap/cache

EXPOSE 8000

CMD sh -c "\
while ! nc -z \$DB_HOST \$DB_PORT; do \
  echo waiting for db; \
  sleep 2; \
done; \
php artisan migrate --force; \
php artisan db:seed --class=AdminUserSeeder --force; \
php artisan serve --host=0.0.0.0 --port=8000 & \
LARAVEL_PID=\$!; \
if [ ! -z \"\$NGROK_AUTHTOKEN\" ]; then \
  echo \"Khởi động ngrok...\"; \
  ngrok config add-authtoken \$NGROK_AUTHTOKEN; \
  ngrok http 8000 --log=stdout & \
fi; \
wait \$LARAVEL_PID"
