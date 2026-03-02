<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aimed extends Model
{
    protected $table = 'aimed';
    protected $casts = [
        'tanggal' => 'date',
    ];
    protected $fillable = [
        'sku_id',
        'tanggal',
        'shift',
        'line',
        'batch',
        'jumlah_aimed',
        'jumlah_rilis',
        'jumlah_reject',
    ];

    public function sku()
    {
        return $this->belongsTo(Sku::class);
    }
}
