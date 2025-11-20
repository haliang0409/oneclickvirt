<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Task extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'task_type',
        'status',
        'progress',
        'error_message',
        'cancel_reason',
        'status_message',
        'task_data',
        'started_at',
        'completed_at',
        'estimated_duration',
        'timeout_duration',
        'preallocated_cpu',
        'preallocated_memory',
        'preallocated_disk',
        'preallocated_bandwidth',
        'user_id',
        'provider_id',
        'instance_id',
        'can_force_stop',
        'is_force_stoppable',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'can_force_stop' => 'boolean',
        'is_force_stoppable' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function instance()
    {
        return $this->belongsTo(Instance::class);
    }
}
