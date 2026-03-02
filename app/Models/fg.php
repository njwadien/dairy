<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class fg extends Model
{
    protected $table='fg';
    protected $fillable = [
        'tanggal_produksi',
        'tanggal_serah_terima',
        'shift',
        'no_dokumen',
        'line',
        'no_urut',
        'no_palet',
        'jam_awal_palet',
        'jam_akhir_palet',
        'qty',
        'kode_batch',
        'tempat_penyimpanan',
        'status',
        'operator_produksi_signature',
        'petugas_gudang_signature',
        'shift_leader_signature',
    ];
}
