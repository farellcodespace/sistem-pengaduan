<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'kategori',
        'status',
        'balasan',
        'foto',
        'is_anonymous',  // tambahan baru
        'resolved_at',   // tambahan baru
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'resolved_at'  => 'datetime',
    ];

    // ── Relasi: pengaduan milik satu user ──
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ── Helper: apakah pengaduan sudah selesai? ──
    public function isSelesai(): bool
    {
        return $this->status === 'selesai';
    }

    // ── Helper: nama pelapor (anonim atau asli) ──
    public function getNamaPelaporAttribute(): string
    {
        return $this->is_anonymous ? 'Anonim' : $this->user->name;
    }
}