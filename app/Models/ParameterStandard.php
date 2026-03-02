<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParameterStandard extends Model
{
    protected $table = 'standar';

    protected $fillable = [
        'parameter_id',
        'line',
        'standard_type',
        'min_value',
        'max_value',
        'fixed_value',
        'berlaku',
        'acuan'
    ];

    public function parameter()
    {
        return $this->belongsTo(Parameter::class);
    }

    public function getDisplayStandardAttribute()
    {
        $fmt = function ($v) {
            if ($v === null || $v === '') {
                return '';
            }

            return is_numeric($v)
                ? rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.')
                : $v;
        };

        if ($this->standard_type === 'range') {
            return $fmt($this->min_value) . ' - ' . $fmt($this->max_value);
        }

        return $fmt($this->fixed_value);
    }
    public function getLineLabelAttribute()
    {
        return $this->line ?? 'Semua Line';
    }

    public static function forLine($parameterId, $line, $tanggal = null)
    {
        $tanggal = $tanggal ?? now()->toDateString();

        return self::where('parameter_id', $parameterId)
            ->where(function ($q) use ($line) {
                $q->where('line', $line)
                    ->orWhereNull('line');
            })
            ->whereDate('berlaku', '<=', $tanggal)
            ->orderByDesc('berlaku')
            ->orderByRaw('line IS NULL')
            ->first();
    }
}
