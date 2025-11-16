<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang bisa diisi massal.
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'dob',
        'gender',
        'address',
        'city',
        'contact_no',
        'paypal_id',
    ];

    /**
     * Atribut yang disembunyikan.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang perlu di-cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ✅ Tambahkan fungsi pengecekan role di bawah ini
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isVisitor(): bool
    {
        return $this->role === 'visitor';
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
