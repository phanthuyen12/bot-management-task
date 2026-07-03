<?php

namespace App\Http\Controllers;

use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use App\Models\User;
use App\Models\Customer;
use App\Telegram\ConversationStarter;
use App\Telegram\Conversations\ConnectAccountConversation;
use App\Telegram\TelegramResponse;

class TelegramBotController extends Controller
{
    public function start(Nutgram $bot): void
    {
        if ($bot->isCallbackQuery()) {
            TelegramResponse::answerCallback($bot);
        }

        $userId = $bot->userId();
        $chatId = $bot->chatId();
        if ($userId !== null && $chatId !== null) {
            $bot->endConversation($userId, $chatId);
        }

        $user = User::where('telegram_id', $bot->user()->id)->first();

        if (!$user) {
            ConversationStarter::beginFresh($bot, ConnectAccountConversation::class);
            return;
        }

        $this->showMenu($bot, $user);
    }

    public function showMenu(Nutgram $bot, User $user)
    {
        $keyboard = InlineKeyboardMarkup::make()
            ->addRow(
                InlineKeyboardButton::make('👤 Thông tin TK', callback_data: 'menu_info')
            )
            ->addRow(
                InlineKeyboardButton::make('📊 Hôm nay', callback_data: 'menu_daily'),
                InlineKeyboardButton::make('📅 Tuần này', callback_data: 'menu_weekly')
            )
            ->addRow(
                InlineKeyboardButton::make('📆 Tháng này', callback_data: 'menu_monthly'),
                InlineKeyboardButton::make('👥 Tổng Ref', callback_data: 'menu_totalref')
            )
            ->addRow(
                InlineKeyboardButton::make('🔗 Lấy Link Ref', callback_data: 'menu_linkref')
            );

        $text = "🌟 <b>Xin chào {$user->name}!</b>\n\nBạn đang ở Menu chính. Hãy chọn một chức năng bên dưới để xem báo cáo nhé:";

        if ($bot->isCallbackQuery()) {
            $bot->editMessageText(
                text: $text,
                parse_mode: ParseMode::HTML,
                reply_markup: $keyboard
            );
        } else {
            $bot->sendMessage(
                text: $text,
                parse_mode: ParseMode::HTML,
                reply_markup: $keyboard
            );
        }
    }

    protected function requireLinkedUser(Nutgram $bot): ?User
    {
        $user = User::where('telegram_id', $bot->user()->id)->first();

        if (!$user) {
            $bot->sendMessage("⚠️ Bạn chưa liên kết tài khoản. Gõ /start để kết nối.");
            return null;
        }

        return $user;
    }

    protected function sendOrEdit(Nutgram $bot, string $text)
    {
        $keyboard = InlineKeyboardMarkup::make()->addRow(
            InlineKeyboardButton::make('🔙 Quay lại Menu', callback_data: 'menu_home')
        );

        if ($bot->isCallbackQuery()) {
            $bot->editMessageText(
                text: $text,
                parse_mode: ParseMode::HTML,
                reply_markup: $keyboard
            );
        } else {
            $bot->sendMessage(
                text: $text,
                parse_mode: ParseMode::HTML,
                reply_markup: $keyboard
            );
        }
    }

    public function info(Nutgram $bot): void
    {
        if ($bot->isCallbackQuery()) TelegramResponse::answerCallback($bot);
        $user = $this->requireLinkedUser($bot);
        if (!$user) return;

        $role = $user->role === 'admin' ? '⭐ Quản trị viên' : '👤 Người dùng';
        
        $text = "👤 <b>THÔNG TIN TÀI KHOẢN</b>\n\n";
        $text .= "<b>Họ tên:</b> {$user->name}\n";
        $text .= "<b>Email:</b> {$user->email}\n";
        $text .= "<b>Vai trò:</b> {$role}\n";
        $text .= "<b>Trạng thái:</b> " . ucfirst($user->status) . "\n";
        
        $this->sendOrEdit($bot, $text);
    }

    public function dailyReport(Nutgram $bot): void
    {
        if ($bot->isCallbackQuery()) TelegramResponse::answerCallback($bot);
        $user = $this->requireLinkedUser($bot);
        if (!$user) return;

        $count = Customer::where('ref_user_id', $user->id)
            ->whereDate('created_at', today())
            ->count();
            
        $text = "📊 <b>Báo cáo Hôm nay</b>\n\nBạn đã giới thiệu được: <b>{$count}</b> khách hàng mới.";
        $this->sendOrEdit($bot, $text);
    }

    public function weeklyReport(Nutgram $bot): void
    {
        if ($bot->isCallbackQuery()) TelegramResponse::answerCallback($bot);
        $user = $this->requireLinkedUser($bot);
        if (!$user) return;

        $count = Customer::where('ref_user_id', $user->id)
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();
            
        $text = "📅 <b>Báo cáo Tuần này</b>\n\nBạn đã giới thiệu được: <b>{$count}</b> khách hàng mới.";
        $this->sendOrEdit($bot, $text);
    }

    public function monthlyReport(Nutgram $bot): void
    {
        if ($bot->isCallbackQuery()) TelegramResponse::answerCallback($bot);
        $user = $this->requireLinkedUser($bot);
        if (!$user) return;

        $count = Customer::where('ref_user_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        $text = "📆 <b>Báo cáo Tháng này</b>\n\nBạn đã giới thiệu được: <b>{$count}</b> khách hàng mới.";
        $this->sendOrEdit($bot, $text);
    }

    public function linkRef(Nutgram $bot): void
    {
        if ($bot->isCallbackQuery()) TelegramResponse::answerCallback($bot);
        $user = $this->requireLinkedUser($bot);
        if (!$user) return;

        $text = "🔗 <b>Link giới thiệu của bạn:</b>\n\n<code>{$user->ref_link}</code>\n\n(Bạn có thể chạm vào link trên để copy)";
        $this->sendOrEdit($bot, $text);
    }

    public function totalRef(Nutgram $bot): void
    {
        if ($bot->isCallbackQuery()) TelegramResponse::answerCallback($bot);
        $user = $this->requireLinkedUser($bot);
        if (!$user) return;

        $count = Customer::where('ref_user_id', $user->id)->count();

        $text = "👥 <b>Tổng quan</b>\n\nTổng số khách hàng bạn đã giới thiệu từ trước đến nay: <b>{$count}</b>";
        $this->sendOrEdit($bot, $text);
    }
}
