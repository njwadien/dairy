<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandarThermise extends Model
{
    protected $table = 'standar_parameter_thermise';
    protected $primaryKey = 'id';

    protected $fillable = [
        'key',
        'label',
        'unit',
        'standar_type',
        'min_value',
        'max_value',
        'berlaku',
        'acuan'
    ];
}
