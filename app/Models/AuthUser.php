<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthUser extends Model
{
    protected $fillable = [
        'email',
        'email_confirmed_at',
        'last_sign_in_at',
        'is_anonymous'
    ];

    public function usuario(){
        return $this->hasOne(Usuario::class);
    }
}
