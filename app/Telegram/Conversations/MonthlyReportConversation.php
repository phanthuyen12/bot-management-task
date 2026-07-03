<?php

namespace App\Telegram\Conversations;

use App\Models\Report;
use App\Services\ReportService;
use App\Telegram\Concerns\CachesTelegramUser;
use App\Telegram\Concerns\ExitsToHomeMenu;
use App\Telegram\Concerns\PromptsForceReply;
use App\Telegram\Views\MessageTemplates;
use Carbon\Carbon;
use SergiX44\Nutgram\Conversations\Conversation;
use SergiX44\Nutgram\Nutgram;
use Throwable;

class MonthlyReportConversation extends Conversation
{
    use CachesTelegramUser;
    use ExitsToHomeMenu;
    use PromptsForceReply;

    protected string $highlights = '';
    protected string $achievements = '';
    protected ?string $next_goals = null;

    public function start(Nutgram $bot): void
    {
        $this->setSkipHandlers(true);

        $user = $this->telegramUser($bot, true);
        $team = $user?->team;

        if ($team && $team->monthly_kpis->count() > 0) {
            $firstKpi = $team->monthly_kpis->first();
            $this->sendForceReplyPrompt(
                $bot,
                MessageTemplates::kpiPrompt($firstKpi->name, $firstKpi->question_text),
                'Nhập KPI…',
            );
            $bot->setUserData('current_monthly_kpi_index', 0);
            $this->next('askKpis');
        } else {
            $bot->sendMessage('❌ Team của bạn chưa có Kịch bản báo cáo tháng (KPI). Vui lòng liên hệ Admin.');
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
        if (!$team || $team->monthly_kpis->isEmpty()) {
            $this->finishReport($bot);
            return;
        }

        $currentIndex = (int) $bot->getUserData('current_monthly_kpi_index', null, 0);
        $kpis = $team->monthly_kpis;
        $currentKpi = $kpis[$currentIndex];

        $text = $this->acceptForceReplyText(
            $bot,
            MessageTemplates::kpiPrompt($currentKpi->name, $currentKpi->question_text),
        );
        if ($text === null) {
            return;
        }

        $kpiAnswers = $bot->getUserData('monthly_kpi_answers', null, []);
        $kpiAnswers[$currentKpi->name] = $text;
        $bot->setUserData('monthly_kpi_answers', $kpiAnswers);

        $nextIndex = $currentIndex + 1;

        if ($nextIndex < $kpis->count()) {
            $nextKpi = $kpis[$nextIndex];
            $this->sendForceReplyPrompt(
                $bot,
                MessageTemplates::kpiPrompt($nextKpi->name, $nextKpi->question_text),
                'Nhập KPI…',
            );
            $bot->setUserData('current_monthly_kpi_index', $nextIndex);
            $this->next('askKpis');
        } else {
            $this->finishReport($bot);
        }
    }

    protected function finishReport(Nutgram $bot): void
    {
        $user = $this->telegramUser($bot);

        if (!$user) {
            $bot->sendMessage('❌ Không tìm thấy tài khoản. Gõ /start để đăng ký.');
            $this->end();
            return;
        }

        try {
            $report = Report::updateOrCreate(
                [
                    'telegram_user_id' => $user->id,
                    'type' => 'monthly',
                    'date' => Carbon::now()->startOfMonth()->toDateString(),
                ],
                [
                    'data' => [
                        'highlights' => $this->highlights,
                        'achievements' => $this->achievements,
                        'next_goals' => $this->next_goals,
                        'kpis' => $bot->getUserData('monthly_kpi_answers', null, []),
                    ],
                    'status' => 'submitted',
                ]
            );

            $points = app(ReportService::class)->calculatePoints($report);
            $report->update(['points_earned' => $points]);
            $user->increment('points', $points);

            $bot->sendMessage("🎉 Đã ghi nhận báo cáo tháng! (+{$points} điểm)");
        } catch (Throwable $e) {
            report($e);
            $bot->sendMessage('❌ Không lưu được báo cáo tháng. Vui lòng thử lại sau.');
        }

        $this->end();
    }
}
