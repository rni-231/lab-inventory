<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nim',
        'phone',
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

    /**
     * Riwayat surat bebas laboratorium milik mahasiswa.
     */
    public function labClearanceCertificates(): HasMany
    {
        return $this->hasMany(
            LabClearanceCertificate::class,
            'user_id'
        );
    }

    /**
     * Riwayat surat bebas laboratorium yang diterbitkan admin.
     */
    public function issuedLabClearanceCertificates(): HasMany
    {
        return $this->hasMany(
            LabClearanceCertificate::class,
            'issued_by'
        );
    }
}
