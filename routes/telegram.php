<?php
/** @var SergiX44\Nutgram\Nutgram $bot */

use SergiX44\Nutgram\Nutgram;
use App\Http\Controllers\TelegramBotController;
use App\Telegram\ConversationStarter;
use App\Telegram\Conversations\ConnectAccountConversation;
use App\Telegram\TelegramResponse;

/*
|--------------------------------------------------------------------------
| Nutgram Handlers
|--------------------------------------------------------------------------
*/

$bot->onCommand('start', [TelegramBotController::class, 'start'])
    ->description('Khởi động bot');

$bot->onCommand('baocaongay', [TelegramBotController::class, 'dailyReport'])
    ->description('Báo cáo ngày hôm nay');

$bot->onCommand('baocaotuan', [TelegramBotController::class, 'weeklyReport'])
    ->description('Báo cáo tuần');

$bot->onCommand('baocaothang', [TelegramBotController::class, 'monthlyReport'])
    ->description('Báo cáo tháng');

$bot->onCommand('linkref', [TelegramBotController::class, 'linkRef'])
    ->description('Lấy link giới thiệu');

$bot->onCommand('tongref', [TelegramBotController::class, 'totalRef'])
    ->description('Tổng khách hàng đã giới thiệu');

$bot->onCommand('info', [TelegramBotController::class, 'info'])
    ->description('Xem thông tin tài khoản');

$bot->onCallbackQueryData('menu_home', [TelegramBotController::class, 'start']);
$bot->onCallbackQueryData('menu_daily', [TelegramBotController::class, 'dailyReport']);
$bot->onCallbackQueryData('menu_weekly', [TelegramBotController::class, 'weeklyReport']);
$bot->onCallbackQueryData('menu_monthly', [TelegramBotController::class, 'monthlyReport']);
$bot->onCallbackQueryData('menu_linkref', [TelegramBotController::class, 'linkRef']);
$bot->onCallbackQueryData('menu_totalref', [TelegramBotController::class, 'totalRef']);
$bot->onCallbackQueryData('menu_info', [TelegramBotController::class, 'info']);

$bot->fallback(function (Nutgram $bot) {
    $bot->sendMessage(
        text: "❓ Tôi chưa hiểu lệnh này.\n\nGõ /start để xem menu chính.",
    );
});
