<?php

// app/Models/Production.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $fillable = [
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',
        'batch',
        'batch_code',
        'start',
        'finish',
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
