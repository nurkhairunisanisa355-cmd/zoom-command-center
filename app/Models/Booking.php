<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'kode_booking', 'perangkat_daerah_id', 'tanggal_mulai', 'tanggal_selesai',
        'jam_mulai', 'jam_selesai', 'judul_meeting',
        'nama_pemesan', 'no_whatsapp', 'file_surat', 'status',
    ];

    public function perangkatDaerah()
    {
        return $this->belongsTo(PerangkatDaerah::class, 'perangkat_daerah_id');
    }
}