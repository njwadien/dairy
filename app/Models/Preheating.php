<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preheating extends Model
{
    protected $table = 'preheating';

    protected $fillable = [
        'kode_gabung',
        'kode_gabung2',
        'tanggal',
        'shift',
        'line',
        'jam_ke',
        'sku_id',
        'operator_id',
        'preheating',
        'tube_sealing',
        'spraying',
        'drying',
        'start_mesin',
        'temp_prester',
        'temp_steam_bar',
    ];

    protected $casts = [
        'tanggal'      => 'date',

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
