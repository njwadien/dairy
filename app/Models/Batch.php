<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model

{
    protected $table = 'batch';

    protected $fillable = [
        'kode_gabung',
        'kode_gabung2',
        'tanggal',
        'shift',
        'line',
        'check_ke',
        'sku_id',
        'operator_id',
        'batch',
        'batch_formula',
        'start_batch',
        'finish_batch',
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
