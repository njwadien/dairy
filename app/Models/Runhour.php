<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Runhour extends Model
{
    protected $table = 'runhour';
    protected $fillable = [
        'kode_gabung',
        'kode_gabung2',
        'tanggal',
        'shift',
        'line',
        'sku_id',
        'operator_id',
        'hour_start',
        'hour_stop',
        'total_hour'
    ];
    protected $casts = [
        'tanggal' => 'date',
        'total_hour' => 'decimal:2',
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
