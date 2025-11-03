<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'habit_id',
        'todo_id',
        'action',
        'notes',
    ];

    // 🔗 Relationships

    // Each log belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A log can be linked to a habit (optional)
    public function habit()
    {
        return $this->belongsTo(Habit::class);
    }

    // A log can be linked to a todo (optional)
    public function todo()
    {
        return $this->belongsTo(Todo::class);
    }
}
