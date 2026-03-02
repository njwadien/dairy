<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdUht extends Model
{
    protected $table = 'produht';

    protected $fillable = [
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',
        'start',
        'finish',
        'batch',
        'batch_code',
    ];

    /* ================= RELATION ================= */

    public function sku()
    {
        return $this->belongsTo(Sku::class);
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}
