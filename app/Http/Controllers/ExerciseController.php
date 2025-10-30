<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index()
    {
        $exercises = Exercise::orderBy('muscle_group')->orderBy('name')->get();
        return view('exercises.index', compact('exercises'));
    }

    public function create()
    {
        return view('exercises.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:exercises',
            'muscle_group' => 'nullable|string|max:255',
            'description' => 'nullable|string'
        ]);

        Exercise::create($validated);

        return redirect()->route('exercises.index')
            ->with('success', 'Упражнение добавлено!');
    }
}
