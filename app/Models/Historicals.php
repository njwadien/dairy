<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historicals extends Model
{
    protected $fillable = [

        'kode_gabung2',
        'tanggal',
        'week',
        'lbn',
        'sku_id',
        'paper',
        'shift',
        'line',
        'batch',
        'batch_formula',
        'team_leader_id',
        'start',
        'finish',
        'time',
        'minute',
        'mesin',
        'loss_group',
        'area',
        'event',
        'komponen',
        'alarm_problem',
        'action',
        'operator_id',
        'waste_isi',
        'waste_kosong',
        'bulan',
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

    public function getRouteKeyName()
    {
        return 'id';
    }
}
