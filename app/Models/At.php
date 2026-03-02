<?php

// app/Models/At.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class At extends Model
{
    protected $table = 'at';
    protected $casts = [
    'tanggal' => 'date',
];
    protected $fillable = [
        'kode_gabung',
        'kode_gabung_2',
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',
        'team_leader_id',
        'check_ke',
        'check_time',
        'alsafe_no',
        'alsafe_pressure',
        'alsafe_filter_usage',
        'tt101',
        'tt140',
        'tt150',
        'tt160',
        'lt110',
        'pt130',
        'm124',
        'afm_run',
        'notes',
    ];


    public function sku()
    {
        return $this->belongsTo(Sku::class);
    }
    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }

    public function teamLeader()
    {
        return $this->belongsTo(TeamLeader::class);
    }
}
