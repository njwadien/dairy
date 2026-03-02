<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Strip extends Model
{
    protected $table = 'strip';
    protected $fillable = [
        'kode_gabung',
        'kode_gabung2',
        'tanggal',
        'shift',
        'line',
        'nama_strip',
        'splicing_ke',
        'sku_id',
        'operator_id',
        'jam_splicing',
        'no_order',
        'no_reel',
        'counter_pack',
        'keterangan'
    ];
    protected $casts = [
        'tanggal' => 'date',

    ];

    public function sku()
    {
        return $this->belongsTo(Sku::class);
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}
