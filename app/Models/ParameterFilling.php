<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParameterFilling extends Model
{
    protected $table = 'parameter_fillings';

    protected $fillable = [
        'kode_gabung',
        'kode_gabung2',
        'tanggal',
        'shift',
        'sku_id',
        'line',
        'operator_id',
        'check_ke',
        'jam_check',
        'cek_kebocoran_valve',
        'temperature_ls',
        'temperature_sa',
        'aseptic_chamber',
        'air_knife',
        'steam_barrier',
        'peroxide_bath',
        'peroxide_tank',
        'pack_top',
        'pack_bottom',
        'air_superheater',
        'conc_peroxide',
        'cooling_jaw_r',
        'cooling_jaw_l',
        'ls_pressure',
        'jaws_pressure',
        'cutting_pressure',
        'vol_pack_kiri',
        'vol_pack_kanan',
        'vol_rata_rata',
        'cek_area_aseptic_chamber',
        'tank_no',
    ];

    public function sku()
    {
        return $this->belongsTo(Sku::class);
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }

    public function formatNumber($value)
    {
        if ($value === null || $value === '') {
            return '-';
        }

        if (!is_numeric($value)) {
            return $value;
        }

        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }

    public function fmt($value)
    {
        if ($value === null || $value === '') {
            return '-';
        }

        if (!is_numeric($value)) {
            return $value;
        }

        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }
}
