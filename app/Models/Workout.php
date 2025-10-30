<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    use HasFactory;

    protected $fillable = [
        'workout_date',
        'title',
        'notes',
        'duration_minutes'
    ];

    protected $casts = [
        'workout_date' => 'date', // Автоматическое преобразование в Carbon объект
    ];

    /**
     * Получить все подходы этой тренировки
     */
    public function sets()
    {
        return $this->hasMany(ExerciseSet::class);
    }

    /**
     * Получить упражнения через подходы
     */
    public function exercises()
    {
        return $this->hasManyThrough(Exercise::class, ExerciseSet::class);
    }

}
