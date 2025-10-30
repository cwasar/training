<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use App\Models\Exercise;
use App\Models\ExerciseSet;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    /**
     * Показать список всех тренировок
     */
    public function index()
    {
        // with('sets.exercise') - жадная загрузка для оптимизации запросов
        // Загружаем подходы и связанные с ними упражнения сразу
        $workouts = Workout::with('sets.exercise')
            ->orderBy('workout_date', 'desc')
            ->get();

        return view('workouts.index', compact('workouts'));
    }

    /**
     * Показать форму создания новой тренировки
     */
    public function create()
    {
        $exercises = Exercise::all(); // Все упражнения для выпадающего списка
        return view('workouts.create', compact('exercises'));
    }

    /**
     * Сохранить новую тренировку
     */
    public function store(Request $request)
    {
        // Валидация данных
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'workout_date' => 'required|date',
            'notes' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:1'
        ]);

        // Создаем тренировку
        $workout = Workout::create($validated);

        // Перенаправляем на страницу тренировки
        return redirect()->route('workouts.show', $workout)
            ->with('success', 'Тренировка создана! Теперь добавьте подходы.');
    }

    /**
     * Показать конкретную тренировку
     */
    public function show(Workout $workout)
    {
        // Загружаем подходы с упражнениями для этой тренировки
        $workout->load('sets.exercise');
        $exercises = Exercise::all();

        return view('workouts.show', compact('workout', 'exercises'));
    }

    /**
     * Добавить подход к тренировке
     */
    public function addSet(Request $request, Workout $workout)
    {
        $validated = $request->validate([
            'exercise_id' => 'required|exists:exercises,id',
            'set_number' => 'required|integer|min:1',
            'reps' => 'required|integer|min:1',
            'weight' => 'required|numeric|min:0'
        ]);

        // Создаем подход и автоматически связываем с тренировкой
        $workout->sets()->create($validated);

        return redirect()->back()
            ->with('success', 'Подход добавлен!');
    }

    /**
     * Удалить подход из тренировки
     */
    public function deleteSet(Workout $workout, ExerciseSet $set)
    {
        // Проверяем, что подход принадлежит этой тренировке
        if ($set->workout_id === $workout->id) {
            $set->delete();
            return redirect()->back()
                ->with('success', 'Подход удален!');
        }

        return redirect()->back()
            ->with('error', 'Ошибка: подход не принадлежит этой тренировке');
    }
}
