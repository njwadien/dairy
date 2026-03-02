<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotesUht extends Model
{
    protected $table='notes_uht';
    protected $fillable = [
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',
        'line',
        'problem',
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
