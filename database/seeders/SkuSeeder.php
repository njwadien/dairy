<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skus =['LUTCO3','LUTST3','LUTFK3','CUTCO3','CRDCO3','LUTCO2','LUTCC2'];
        foreach($skus as $sku){
            \App\Models\Sku::create(['kode' => $sku]);
        }
    }
}
