<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parameter extends Model
{
    protected $fillable = ['key', 'label', 'unit'];

    public function standards()
    {
        return $this->hasMany(Parameter::class);
    }
}
