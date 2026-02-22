<?php

namespace Database\Seeders;

use App\Models\SkateModel;
use App\Models\Skate;
use Illuminate\Database\Seeder;

class SkateModelSeeder extends Seeder
{
    public function run(): void
    {
        $figures = SkateModel::create(['name' => 'Фигурные']);
        $hockey = SkateModel::create(['name' => 'Хоккейные']);

        foreach ([36, 37, 38, 39, 40, 41, 42, 43, 44] as $size) {
            Skate::create([
                'skate_model_id' => $figures->id,
                'size' => $size,
                'quantity' => 5,
            ]);
            Skate::create([
                'skate_model_id' => $hockey->id,
                'size' => $size,
                'quantity' => 5,
            ]);
        }
    }
}
