<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password_hash',
        'division',
        'role_id',
        'is_active',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
        ];
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function isSupport()
    {
        return $this->role->name === 'IT_SUPPORT';
    }

    public function isAdmin()
    {
        return $this->role->name === 'ADMIN';
    }

    public function isUser()
    {
        return $this->role->name === 'USER';
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
