<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Termise extends Model
{
    protected $table = 'thermise';
    protected $primaryKey = 'id';

    protected $fillable = [
        'tanggal',
        'start_steril',
        'start_production',
        'stop_production',
        'supplier_id',
        'destination_tank',
        'volume',
        'used_in_batch',
        'check_ke',
        'inlet_temp',
        'thermising_temp',
        'stabilization',
        'outlet_temp',
        'stream_temp',
        'transfer_flow',
        'v222',
        'v218'
    ];
}
