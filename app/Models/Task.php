<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'created_by',
        'assigned_to',
        'parent_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'estimated_hours',
        'logged_hours',
        'order',
    ];

    protected $casts = [
        'due_date'        => 'date',
        'estimated_hours' => 'decimal:1',
        'logged_hours'    => 'decimal:1',
    ];

    const STATUSES   = ['todo', 'in_progress', 'in_review', 'done'];
    const PRIORITIES = ['low', 'medium', 'high', 'urgent'];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function parent()
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }

    public function subtasks()
    {
        return $this->hasMany(Task::class, 'parent_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function files()
    {
        return $this->hasMany(TaskFile::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'task_tag');
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'done';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'todo'        => 'secondary',
            'in_progress' => 'primary',
            'in_review'   => 'warning',
            'done'        => 'success',
            default       => 'secondary',
        };
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())->where('status', '!=', 'done');
    }

    public function scopeParent($query)
    {
        return $query->whereNull('parent_id');
    }
}
