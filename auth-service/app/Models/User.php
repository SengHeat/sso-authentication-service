<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use SengHeat\LaravelSso\Traits\HasSSOProfile;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasSSOProfile;

    protected $fillable = [
        'name',
        'email',
        'password',
        'api_token',
        'sso_provider',
        'sso_provider_id',
        'sso_token',
        'sso_avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'sso_token',
        'api_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }
}
