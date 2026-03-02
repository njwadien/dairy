<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operators = [
            'Heri Ahmad',
            'Hera Permana',
            'Adzin Naufal',
            'Fikri Herdiansyah',
            'Rano H',
            'Aji M',
            'Ari Daril Barkah',
            'Rizal',
            'Wawa',
            'Arip Saripudin',
            'Hendi Suhendar',
            'Asep Mulya',
            'Debora',
            'Mumu Muharom',
            'Ardiansyah',
            'Anggi Saputra'
        ];
        foreach ($operators as $op) {
            \App\Models\Operator::create(['nama' => $op]);
        }
    }
}
