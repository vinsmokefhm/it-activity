<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    // Department constants
    const DEPARTMENT_IT = 'Information Technology';
    const DEPARTMENT_MIS = 'Management Information & System';

    // Status constants
    const STATUS_TODO = 'todo';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_DONE = 'done';
    const STATUS_BLOCKED = 'blocked';

    // Priority constants
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_URGENT = 'urgent';

    protected $fillable = [
        'project_id',
        'department',
        'title',
        'description',
        'status',
        'priority',
        'assignee_id',
        'created_by',
        'due_date',
        'estimate_hours',
        'progress_current',
    ];

    protected $casts = [
        'due_date'         => 'date',
        'estimate_hours'   => 'integer',
        'progress_current' => 'integer',
    ];

    // RELATIONS
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function progressLogs()
    {
        return $this->hasMany(TaskProgressLog::class);
    }

    public function schedules()
    {
        return $this->hasMany(TaskSchedule::class);
    }

    public function activities()
    {
        return $this->hasMany(TaskActivity::class);
    }

    // HELPER METHODS

    /**
     * Get all available departments
     */
    public static function getDepartments()
    {
        return [
            self::DEPARTMENT_IT => self::DEPARTMENT_IT,
            self::DEPARTMENT_MIS => self::DEPARTMENT_MIS,
        ];
    }

    /**
     * Get department badge color
     */
    public function getDepartmentColorAttribute()
    {
        return match($this->department) {
            self::DEPARTMENT_IT => 'blue',
            self::DEPARTMENT_MIS => 'purple',
            default => 'gray',
        };
    }

    /**
     * Get department short name
     */
    public function getDepartmentShortAttribute()
    {
        return match($this->department) {
            self::DEPARTMENT_IT => 'IT',
            self::DEPARTMENT_MIS => 'MIS',
            default => 'N/A',
        };
    }

    /**
     * Get status color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_TODO => 'gray',
            self::STATUS_IN_PROGRESS => 'blue',
            self::STATUS_DONE => 'green',
            self::STATUS_BLOCKED => 'red',
            default => 'gray',
        };
    }

    /**
     * Get priority color
     */
    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            self::PRIORITY_LOW => 'gray',
            self::PRIORITY_MEDIUM => 'yellow',
            self::PRIORITY_HIGH => 'orange',
            self::PRIORITY_URGENT => 'red',
            default => 'gray',
        };
    }

    /**
     * Check if task is overdue
     */
    public function isOverdue()
    {
        return $this->due_date &&
            $this->due_date->isPast() &&
            $this->status !== self::STATUS_DONE;
    }

    /**
     * Get progress percentage
     */
    public function getProgressPercentAttribute()
    {
        return $this->progress_current ?? 0;
    }

    /**
     * Scope: Filter by department
     */
    public function scopeDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Scope: Filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by priority
     */
    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope: Overdue tasks
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->where('status', '!=', self::STATUS_DONE);
    }
}
