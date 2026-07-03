<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'team_leader_telegram_user_id', 'report_template_id'];

    public function users(): HasMany
    {
        return $this->hasMany(TelegramUser::class);
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(TelegramUser::class, 'team_leader_telegram_user_id');
    }

    public function reportTemplate(): BelongsTo
    {
        return $this->belongsTo(ReportTemplate::class);
    }

    public function getKpisAttribute()
    {
        return $this->reportTemplate ? $this->reportTemplate->kpis : collect();
    }

    public function getDailyKpisAttribute()
    {
        return $this->reportTemplate ? $this->reportTemplate->kpis->where('cycle', 'daily')->values() : collect();
    }

    public function getWeeklyKpisAttribute()
    {
        return $this->reportTemplate ? $this->reportTemplate->kpis->where('cycle', 'weekly')->values() : collect();
    }

    public function getMonthlyKpisAttribute()
    {
        return $this->reportTemplate ? $this->reportTemplate->kpis->where('cycle', 'monthly')->values() : collect();
    }
}
