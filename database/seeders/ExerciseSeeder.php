<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            [
                'name' => 'Приседания со штангой',
                'muscle_group' => 'Ноги',
                'description' => 'Базовое упражнение для развития мышц ног'
            ],
            [
                'name' => 'Жим штанги лежа',
                'muscle_group' => 'Грудь',
                'description' => 'Базовое упражнение для развития грудных мышц'
            ],
            [
                'name' => 'Становая тяга',
                'muscle_group' => 'Спина',
                'description' => 'Базовое упражнение для развития мышц спины и ног'
            ],
            [
                'name' => 'Подтягивания',
                'muscle_group' => 'Спина',
                'description' => 'Упражнение с собственным весом для развития широчайших мышц'
            ],
            [
                'name' => 'Отжимания на брусьях',
                'muscle_group' => 'Грудь/Трицепс',
                'description' => 'Упражнение для развития грудных мышц и трицепса'
            ],
        ];

        foreach ($exercises as $exercise) {
            Exercise::create($exercise);
        }
    }
}
