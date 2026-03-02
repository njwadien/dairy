<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EndProd extends Model
{
    protected $table ='end_prod';
    protected $fillable = [
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',
        'start_cip',
        'finish_cip',
        'ta_flex_area',
        'tpop',
        'homogenizer',
        'balance_tank',
        'modul',
        'floor',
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
