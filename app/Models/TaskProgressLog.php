<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskProgressLog extends Model
{
    protected $fillable = [
        'task_id',
        'log_date',
        'progress_percent',
        'status_after',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'log_date'        => 'date',
        'progress_percent'=> 'integer',
    ];

    // RELATIONS
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
