<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = ['id', 'username', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->id)) {
                do {
                    $id = random_int(10000000, 99999999);
                } while (static::where('id', $id)->exists());

                $user->id = $id;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
