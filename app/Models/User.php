<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table    = 'users';
    protected $fillable = ['nama', 'email', 'hp', 'role', 'status', 'password', 'foto'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['email_verified_at' => 'datetime'];
    // TIDAK pakai 'password' => 'hashed' karena kita bcrypt manual di controller

    public function getRoleLabelAttribute(): string
    {
        return $this->role == '1' ? 'Super Admin' : 'Admin';
    }

    public function getRoleBadgeAttribute(): string
    {
        return $this->role == '1' ? 'badge-superadmin' : 'badge-admin';
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status == 1 ? 'Aktif' : 'Non Aktif';
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status == 1 ? 'badge-aktif' : 'badge-nonaktif';
    }

    public function getInisialsAttribute(): string
    {
        $kata = explode(' ', trim($this->nama));
        $init = '';
        foreach (array_slice($kata, 0, 2) as $k) {
            $init .= strtoupper(substr($k, 0, 1));
        }
        return $init;
    }
}
