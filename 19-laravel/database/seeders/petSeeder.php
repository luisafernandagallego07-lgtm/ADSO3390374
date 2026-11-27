<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class petSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pet = new \App\Models\Pet;
        $pet->name = 'Pocho';
        $pet->kind = 'Dog';
        $pet->weight = 10.4;
        $pet->age = 1;
        $pet->breed = 'Corgi';
        $pet->location  = 'Manizales';
        $pet->description = 'Lovely & Charming pet, very hungry';
        $pet->save(); 

        $pet = new \App\Models\Pet;
        $pet->name        = 'Michi';
        $pet->kind        = 'Cat';
        $pet->weight      = 4.5;
        $pet->age         = 3;
        $pet->breed       = 'Maine Coon';
        $pet->location    = 'Bogotá DC';
        $pet->description = 'Big & Flurry pet, Chisma';
        $pet->save(); 


        $pet = new \App\Models\Pet;
        $pet->name        = 'pepo ';
        $pet->kind        = 'Pig';
        $pet->weight      = 25.2;
        $pet->age         = 5;
        $pet->breed       = 'Mini';
        $pet->location    = 'Cali';
        $pet->description = 'Very smart , Carefully with chocolate';
        $pet->save(); 

        //
    }
}
