<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'muscle_group'
    ];

    /**
     * Получить все подходы для этого упражнения
     */
    public function sets()
    {
        return $this->hasMany(ExerciseSet::class);
    }

    /**
     * Получить тренировки через подходы (отношение многие-ко-многим через промежуточную таблицу)
     */
    public function workouts()
    {
        return $this->hasManyThrough(Workout::class, ExerciseSet::class);
    }

}
