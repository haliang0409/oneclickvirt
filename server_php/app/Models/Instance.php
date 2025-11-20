<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Instance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'name',
        'provider_name',
        'provider_id',
        'status',
        'image',
        'instance_type',
        'cpu',
        'memory',
        'disk',
        'bandwidth',
        'network',
        'private_ip',
        'public_ip',
        'ipv6_address',
        'public_ipv6',
        'ssh_port',
        'port_range_start',
        'port_range_end',
        'username',
        'password',
        'os_type',
        'region',
        'used_traffic_in',
        'used_traffic_out',
        'used_traffic',
        'max_traffic',
        'traffic_limited',
        'traffic_limit_reason',
        'vnstat_interface',
        'expired_at',
        'user_id',
        'soft_deleted',
    ];

    protected $casts = [
        'traffic_limited' => 'boolean',
        'soft_deleted' => 'boolean',
        'expired_at' => 'datetime',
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

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
