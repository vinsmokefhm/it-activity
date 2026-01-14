<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskSchedule extends Model
{
    protected $fillable = [
        'task_id',
        'label',
        'planned_start',
        'planned_end',
        'actual_start',
        'actual_end',
    ];

    protected $casts = [
        'planned_start' => 'datetime',
        'planned_end'   => 'datetime',
        'actual_start'  => 'datetime',
        'actual_end'    => 'datetime',
    ];

    // RELATIONS
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
