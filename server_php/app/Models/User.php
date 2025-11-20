<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'uuid',
        'username',
        'password',
        'nickname',
        'email',
        'phone',
        'telegram',
        'qq',
        'avatar',
        'status',
        'level',
        'user_type',
        'used_quota',
        'total_quota',
        'used_traffic',
        'total_traffic',
        'traffic_reset_at',
        'traffic_limited',
        'max_instances',
        'max_cpu',
        'max_memory',
        'max_disk',
        'max_bandwidth',
        'invite_code',
        'last_login_at',
        'oauth2_provider_id',
        'oauth2_uid',
        'oauth2_username',
        'oauth2_email',
        'oauth2_avatar',
        'oauth2_extra',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'traffic_reset_at' => 'datetime',
        'last_login_at' => 'datetime',
        'traffic_limited' => 'boolean',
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
}
