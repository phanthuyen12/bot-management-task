<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password');
            }

            if (! Schema::hasColumn('users', 'ref_code')) {
                $table->string('ref_code')->nullable()->unique()->after('role');
            }

            if (! Schema::hasColumn('users', 'ref_link')) {
                $table->string('ref_link')->nullable()->after('ref_code');
            }

            if (! Schema::hasColumn('users', 'telegram_key')) {
                $table->string('telegram_key')->nullable()->unique()->after('ref_link');
            }

            if (! Schema::hasColumn('users', 'telegram_id')) {
                $table->string('telegram_id')->nullable()->after('telegram_key');
            }

            if (! Schema::hasColumn('users', 'telegram_username')) {
                $table->string('telegram_username')->nullable()->after('telegram_id');
            }

            if (! Schema::hasColumn('users', 'telegram_active_at')) {
                $table->timestamp('telegram_active_at')->nullable()->after('telegram_username');
            }

            if (! Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('active')->after('telegram_active_at');
            }

            if (! Schema::hasColumn('users', 'is_referral_enabled')) {
                $table->boolean('is_referral_enabled')->default(true)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'phone',
                'role',
                'ref_code',
                'ref_link',
                'telegram_key',
                'telegram_id',
                'telegram_username',
                'telegram_active_at',
                'status',
                'is_referral_enabled',
            ];

            $existing = array_values(array_filter($columns, fn (string $column) => Schema::hasColumn('users', $column)));

            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};
