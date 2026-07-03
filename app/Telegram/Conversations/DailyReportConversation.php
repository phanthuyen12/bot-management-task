<?php

namespace App\Telegram\Conversations;

use App\Models\TelegramUser;
use App\Models\Report;
use App\Telegram\Concerns\CachesTelegramUser;
use App\Telegram\Concerns\ExitsToHomeMenu;
use App\Telegram\Concerns\PromptsForceReply;
use App\Telegram\TelegramResponse;
use App\Telegram\Views\MessageTemplates;
use Carbon\Carbon;
use SergiX44\Nutgram\Conversations\Conversation;
use SergiX44\Nutgram\Nutgram;

class DailyReportConversation extends Conversation
{
    use CachesTelegramUser;
    use ExitsToHomeMenu;
    use PromptsForceReply;

    protected $tasks_done;
    protected $stuck_task;
    protected $support_needed = 'support_none';
    protected $support_person = null;
    protected $mood;
    protected $feeling;
    protected $kpi_answers = [];

    public function start(Nutgram $bot): void
    {
        $this->setSkipHandlers(true);

        $user = $this->telegramUser($bot, true);
        $team = $user?->team;

        if ($team && $team->daily_kpis->count() > 0) {
            $firstKpi = $team->daily_kpis->first();
            $this->sendForceReplyPrompt(
                $bot,
                MessageTemplates::kpiPrompt($firstKpi->name, $firstKpi->question_text),
                'Nhập KPI…',
            );
            $bot->setUserData('current_kpi_index', 0);
            $this->next('askKpis');
        } else {
            $bot->sendMessage('❌ Team của bạn chưa có Kịch bản báo cáo (KPI). Vui lòng liên hệ Admin.');
            $this->end();
        }
    }

    public function askKpis(Nutgram $bot): void
    {
        if ($this->shouldExitToHome($bot)) {
            $this->exitToHome($bot);
            return;
        }

        $user = $this->telegramUser($bot, true);
        $team = $user?->team;
        if (!$team || $team->daily_kpis->isEmpty()) {
            $this->finishReport($bot);
            return;
        }

        $currentIndex = (int) $bot->getUserData('current_kpi_index', null, 0);
        $kpis = $team->daily_kpis;
        $currentKpi = $kpis[$currentIndex];

        $text = $this->acceptForceReplyText(
            $bot,
            MessageTemplates::kpiPrompt($currentKpi->name, $currentKpi->question_text),
        );
        if ($text === null) {
            return;
        }

        $this->kpi_answers[$currentKpi->name] = $text;

        $nextIndex = $currentIndex + 1;

        if ($nextIndex < $kpis->count()) {
            $nextKpi = $kpis[$nextIndex];
            $this->sendForceReplyPrompt(
                $bot,
                MessageTemplates::kpiPrompt($nextKpi->name, $nextKpi->question_text),
                'Nhập KPI…',
            );
            $bot->setUserData('current_kpi_index', $nextIndex);
            $this->next('askKpis');
        } else {
            $this->finishReport($bot);
        }
    }

    protected function finishReport(Nutgram $bot): void
    {
        $user = $this->telegramUser($bot);

        if (!$user) {
            $bot->sendMessage('❌ Không tìm thấy tài khoản. Gõ /start.');
            $this->end();
            return;
        }

        Report::updateOrCreate(
            [
                'telegram_user_id' => $user->id,
                'type' => 'daily',
                'date' => Carbon::today(),
            ],
            [
                'data' => [
                    'tasks_done' => $this->tasks_done,
                    'stuck_task' => $this->stuck_task,
                    'support_needed' => $this->support_needed,
                    'support_person' => $this->support_person,
                    'mood' => $this->mood,
                    'feeling' => $this->feeling,
                    'kpis' => $this->kpi_answers,
                ],
                'points_earned' => 10,
                'status' => 'submitted',
            ]
        );

        $bot->sendMessage('🎉 Cảm ơn bạn đã hoàn thành báo cáo ngày! Bé đã ghi nhận.');
        $this->end();
    }
}
