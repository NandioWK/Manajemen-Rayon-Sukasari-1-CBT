<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Trait untuk model yang ingin memiliki relasi polimorfik ke riwayat activity_logs
trait HasActivityLogs
{
    /** Relasi polimorfik (morphMany) ke activity_logs. */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }
}
