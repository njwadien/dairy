<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamLeader extends Model
{
    protected $table ='team_leader';
    protected $fillable = [
        'nama',
        'bagian',
        'is_active',
    ];

}
