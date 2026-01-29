<?php

namespace App\Models;

use App\Models\Todo; // ⬅️ WAJIB ADA
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany; // ⬅️ WAJIB ADA

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ✅ RELASI KE TODOS
    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class);
    }
}
