<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EndProdUht extends Model
{
    protected $table = 'endproduht';

    protected $fillable = [
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',

        'start_cip',
        'finish_cip',

        'ta_flex',
        'tpop',
        'homogenizer',
        'balance_tank',
        'floor',
        'modul',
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
