<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MRUModel extends Model
{
    protected $table = "mru";
    protected $primaryKey = 'id';

    protected $fillable = [
        'supplier_id',
        'tanggal',
        'temp_fm',
        'jam_mulai',
        'jam_beres',
        'temp_t011',
        'total_minute',
        'vol_liter',
        'vol_kilo',
        'destination_tank',
        'operator_id',
        'tl_id'
    ];
}
