<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    protected $table = 'operators';

    protected $fillable = [
        'nama',
        'area_id',
        'team_leader_id',
        'is_active',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function teamLeader()
    {
        return $this->belongsTo(TeamLeader::class);
    }
}
