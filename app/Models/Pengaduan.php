<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';

    // WAJIB ADA: Mendaftarkan kolom agar bisa diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'kategori_id',
        'tanggal',
        'lokasi',
        'keterangan',
        'foto',
        'status'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Relasi ke Feedback (Jamak)
    public function feedbacks()
    {
        return $this->hasMany(Feedback::class)->orderBy('tanggal', 'asc');
    }
}
