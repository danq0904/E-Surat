<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nomor_surat',
        'tanggal_surat',
        'pengirim',
        'perihal',
        'file_surat'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}