<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Parameter;

class ParameterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['key' => 'valve_check', 'label' => 'Cek Kebocoran Valve', 'unit' => 'OK / NOT OK'],
            ['key' => 'temperature_ls', 'label' => 'Temperature LS', 'unit' => '°C'],
            ['key' => 'temperature_sa', 'label' => 'Temperature SA', 'unit' => '°C'],
            ['key' => 'aseptic_chamber', 'label' => 'Aseptic Chamber', 'unit' => '°C'],
            ['key' => 'air_knife', 'label' => 'Air Knife', 'unit' => '°C'],
            ['key' => 'steam_barrier', 'label' => 'Steam Barrier', 'unit' => '°C'],
            ['key' => 'peroxide_bath', 'label' => 'Peroxide Bath', 'unit' => '°C'],
            ['key' => 'peroxide_tank', 'label' => 'Peroxide Tank', 'unit' => '°C'],
            ['key' => 'pack_top', 'label' => 'Temp. Pack Top', 'unit' => '°C'],
            ['key' => 'pack_bottom', 'label' => 'Temp. Pack Bottom', 'unit' => '°C'],
            ['key' => 'air_superheater', 'label' => 'Air Superheater', 'unit' => '°C'],
            ['key' => 'conc_peroxide', 'label' => 'Conc Peroxide (H2O2)', 'unit' => '%'],
            ['key' => 'cooling_jaw_r', 'label' => 'Cooling Jaw (R)', 'unit' => ''],
            ['key' => 'cooling_jaw_l', 'label' => 'Cooling Jaw (L)', 'unit' => ''],
            ['key' => 'ls_pressure', 'label' => 'LS Pressure', 'unit' => 'BAR'],
            ['key' => 'jaws_pressure', 'label' => 'Jaws Pressure', 'unit' => 'BAR'],
            ['key' => 'cutting_pressure', 'label' => 'Cutting Pressure', 'unit' => 'BAR'],
            ['key' => 'vol_pack_left', 'label' => 'Vol. Pack Kiri', 'unit' => 'WEIGHT'],
            ['key' => 'vol_pack_right', 'label' => 'Vol. Pack Kanan', 'unit' => 'WEIGHT'],
            ['key' => 'vol_pack_avg', 'label' => 'Vol. Rata-rata', 'unit' => 'WEIGHT'],
        ];

        foreach ($data as $row) {
            Parameter::updateOrCreate(
                ['key' => $row['key']],
                $row
            );
        }
    }
}
