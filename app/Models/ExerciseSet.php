<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExerciseSet extends Model
{
    use HasFactory;

    protected $fillable = [
        'workout_id',
        'exercise_id',
        'set_number',
        'reps',
        'weight',
        'notes'
    ];

    protected $casts = [
        'weight' => 'decimal:2', // Всегда храним 2 знака после запятой
    ];

    /**
     * Получить тренировку, к которой принадлежит подход
     */
    public function workout()
    {
        return $this->belongsTo(Workout::class);
    }

    /**
     * Получить упражнение, к которому принадлежит подход
     */
    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

}
