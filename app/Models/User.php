<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status_akun',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isClient(): bool
    {
        return $this->role === 'Client';
    }

    public function isEO(): bool
    {
        return $this->role === 'EO';
    }

    public function clientProfile()
    {
        return $this->hasOne(ClientProfile::class, 'user_id');
    }

    public function eoProfile()
    {
        return $this->hasOne(EoProfile::class, 'user_id');
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'id_client');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'id_pengirim');
    }
}
