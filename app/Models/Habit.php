<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'days_of_week',
        'habit_type',
        'target_value',
        'current_progress',
        'is_active',
        'streak',
        'last_completed_at',
    ];

    protected $casts = [
        'days_of_week' => 'array',
        'is_active' => 'boolean',
        'last_completed_at' => 'date_time',
    ];

    // 🔗 Relationships

    /**
     * Get the user that owns the habit.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all logs associated with the habit.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function logs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // 🧠 Helper Methods
    /**
     * Get all activity logs for the habit.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'loggable');
    }

    /**
     * Add progress for time or count-based habits.
     *
     * @param int $amount
     * @return void
     */
    public function addProgress(int $amount): void
    {
        $this->current_progress += $amount;

        // If the habit has a target value (time/count), check completion
        if ($this->habit_type !== 'simple' && $this->target_value) {
            if ($this->current_progress >= $this->target_value) {
                $this->markCompleted();
            }
        } elseif ($this->habit_type === 'simple') {
            // Simple habits are considered complete immediately
            $this->markCompleted();
        }

        $this->save();
    }

    /**
     * Mark the habit as completed for today.
     */
    public function markCompleted(): void
    {
        $today = Carbon::today();

        if (!$this->last_completed_at || !$this->last_completed_at->isSameDay($today)) {
            $this->streak += 1;
        }

        $this->last_completed_at = now();
        $this->current_progress = $this->target_value ?? 0;
    }
}
