<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Matrix\Operators\Operator;

class Area extends Model
{
    protected $fillable = [
        'nama',
        'is_active',
    ];

    public function operators()
    {
        return $this->hasMany(Operator::class);
    }
}
