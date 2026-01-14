<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskActivity extends Model
{
    protected $fillable = [
        'task_id',
        'actor_id',
        'type',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array', // json <-> array
    ];

    // RELATIONS
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
