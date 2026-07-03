<?php

namespace App\Telegram\Conversations;

use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Conversations\Conversation;
use App\Models\User;

class ConnectAccountConversation extends Conversation
{
    public function start(Nutgram $bot): void
    {
        $bot->sendMessage(
            "🔑 Bạn chưa liên kết tài khoản website.\n\nVui lòng nhập mã Token Telegram (có trên trang Dashboard của website) để kết nối:"
        );
        $this->next('askForToken');
    }

    public function askForToken(Nutgram $bot): void
    {
        $token = trim($bot->message()->text);

        $user = User::where('telegram_key', $token)->first();

        if (!$user) {
            $bot->sendMessage("❌ Mã Token không chính xác. Vui lòng thử lại:");
            $this->next('askForToken');
            return;
        }

        if ($user->telegram_id) {
            $bot->sendMessage("⚠️ Mã Token này đã được sử dụng bởi một tài khoản Telegram khác. Vui lòng tạo token mới hoặc huỷ liên kết cũ trên website.");
            $this->end();
            return;
        }

        $telegramUser = $bot->user();
        
        $user->update([
            'telegram_id' => $telegramUser->id,
            'telegram_username' => $telegramUser->username,
        ]);

        $bot->sendMessage("✅ Liên kết tài khoản thành công! Xin chào {$user->name}. Bạn có thể bắt đầu sử dụng các chức năng của Bot.");
        
        $this->end();
        app(\App\Http\Controllers\TelegramBotController::class)->showMenu($bot, $user);
    }
}
