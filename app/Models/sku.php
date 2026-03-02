<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sku extends Model
{
    protected $table = 'skus';
    protected $fillable = ['kode'];
}
