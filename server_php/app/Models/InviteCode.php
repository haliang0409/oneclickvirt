<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InviteCode extends Model
{
    protected $fillable = ['code', 'status', 'user_id', 'created_by'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
