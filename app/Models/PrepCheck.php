<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrepCheck extends Model
{
    protected $fillable = [
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',
        'at_id',
        'leaks',
        'machine',
        'pipes',
        'tank',
        'tank_outlet_union',
        'tank_safety_valve',
        'steam_safety_valve',
        'working_area',
        'tpop',
        'cip_return_valve',
        'operation_air',
        'steam_pressure',
        'water_supply',
        'cooling_water',
    ];

    public function sku()
    {
        return $this->belongsTo(Sku::class);
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }

    public function at()
    {
        return $this->belongsTo(At::class);
    }
}
