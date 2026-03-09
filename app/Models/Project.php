<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_id',
        'name',
        'description',
        'status',
        'priority',
        'start_date',
        'due_date',
        'color',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date'   => 'date',
    ];

    const STATUSES   = ['planning', 'active', 'on_hold', 'completed', 'cancelled'];
    const PRIORITIES = ['low', 'medium', 'high', 'urgent'];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'project_members')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function files()
    {
        return $this->hasMany(ProjectFile::class);
    }

    // ─── Accessors / Helpers ──────────────────────────────────────────────────

    public function getProgressAttribute(): int
    {
        $total = $this->tasks()->count();
        if ($total === 0) return 0;
        $done = $this->tasks()->where('status', 'done')->count();
        return (int) round(($done / $total) * 100);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'planning'  => 'secondary',
            'active'    => 'success',
            'on_hold'   => 'warning',
            'completed' => 'info',
            'cancelled' => 'danger',
            default     => 'secondary',
        };
    }

    public function getPriorityBadgeAttribute(): string
    {
        return match ($this->priority) {
            'low'    => 'success',
            'medium' => 'warning',
            'high'   => 'danger',
            'urgent' => 'dark',
            default  => 'secondary',
        };
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeForUser($query, $userId)
    {
        return $query->where('owner_id', $userId)
                     ->orWhereHas('members', fn ($q) => $q->where('users.id', $userId));
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
