<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uht extends Model
{
    protected $table = 'uht';
    protected $fillable = [
        'kode_gabung',
        'kode_gabung2',
        'tanggal',
        'shift',
        'sku_id',
        'operator_id',
        'team_leader_id',
        'check_ke',
        'check_time',
        'pwca',
        'ti02',
        'ti03',
        'tt10',
        'press_homo',
        'flow',
        'tc44',
        'hc',
        'tsl42',
        'f0',
        'ti06',
        'ti08',
        'delta_t',
        'ps44',
        'ps66',
        'notes'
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
