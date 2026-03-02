<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrepCheckUht extends Model
{
    protected $table = 'prep_check_uht';
    protected $fillable = [
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',
        'uht_id',
        'water_supply',
        'air_supply',
        'steam_supply',
        'cooling_water_supply',
        'cooling_tower_water_supply',
    ];

    public function sku()
    {
        return $this->belongsTo(Sku::class);
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }

    public function uht()
    {
        return $this->belongsTo(Uht::class);
    }
}

