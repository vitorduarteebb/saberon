<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const ROLE_ADMIN = 'admin';
    const ROLE_ALUNO = 'aluno';
    const ROLE_REVENDEDOR = 'revendedor';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'status',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is aluno
     */
    public function isAluno(): bool
    {
        return $this->role === self::ROLE_ALUNO;
    }

    /**
     * Check if user is revendedor
     */
    public function isRevendedor(): bool
    {
        return $this->role === self::ROLE_REVENDEDOR;
    }

    /**
     * Get role display name
     */
    public function getRoleDisplayAttribute(): string
    {
        switch($this->role) {
            case self::ROLE_ADMIN:
                return 'Administrador';
            case self::ROLE_ALUNO:
                return 'Aluno';
            case self::ROLE_REVENDEDOR:
                return 'Revendedor';
            default:
                return 'Usuário';
        }
    }

    /**
     * Get avatar URL
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/avatars/' . $this->avatar);
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }
}
