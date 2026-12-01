<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordRecoveryCode extends Model
{
    protected $fillable = ['user_id', 'email', 'code_hash', 'expires_at', 'attempts', 'verified_at'];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }
}
