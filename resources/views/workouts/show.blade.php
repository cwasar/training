@extends('layouts.app')

@section('title', $workout->title)

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">{{ $workout->title }}</h3>
                        <div class="text-end">
                            <div class="h5 mb-0">{{ $workout->workout_date->format('d.m.Y') }}</div>
                            @if($workout->duration_minutes)
                                <small>{{ $workout->duration_minutes }} минут</small>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($workout->notes)
                        <div class="mb-3">
                            <strong>Заметки:</strong>
                            <p class="mb-0">{{ $workout->notes }}</p>
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <a href="{{ route('workouts.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Назад
                        </a>
                    </div>
                </div>
            </div>

            <!-- Блок добавления нового подхода -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-plus"></i> Добавить подход</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('workouts.sets.store', $workout) }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="exercise_id" class="form-label">Упражнение *</label>
                                <select class="form-select @error('exercise_id') is-invalid @enderror"
                                        id="exercise_id" name="exercise_id" required>
                                    <option value="">Выберите упражнение...</option>
                                    @foreach($exercises as $exercise)
                                        <option value="{{ $exercise->id }}"
                                            {{ old('exercise_id') == $exercise->id ? 'selected' : '' }}>
                                            {{ $exercise->name }} ({{ $exercise->muscle_group }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('exercise_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <label for="set_number" class="form-label">Подход № *</label>
                                <input type="number" class="form-control @error('set_number') is-invalid @enderror"
                                       id="set_number" name="set_number" value="{{ old('set_number', 1) }}"
                                       min="1" required>
                                @error('set_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <label for="reps" class="form-label">Повторения *</label>
                                <input type="number" class="form-control @error('reps') is-invalid @enderror"
                                       id="reps" name="reps" value="{{ old('reps') }}"
                                       placeholder="12" min="1" required>
                                @error('reps')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <label for="weight" class="form-label">Вес (кг) *</label>
                                <input type="number" step="0.5" class="form-control @error('weight') is-invalid @enderror"
                                       id="weight" name="weight" value="{{ old('weight') }}"
                                       placeholder="67.5" min="0" required>
                                @error('weight')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-plus"></i> Добавить
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Список подходов -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> Подходы
                        <span class="badge bg-primary">{{ $workout->sets->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($workout->sets->count() > 0)
                        <!-- Группируем подходы по упражнениям -->
                        @php
                            $groupedSets = $workout->sets->groupBy('exercise_id');
                        @endphp

                        @foreach($groupedSets as $exerciseId => $sets)
                            @php
                                $exercise = $sets->first()->exercise;
                                $maxWeight = $sets->max('weight');
                                $totalVolume = $sets->sum(function($set) {
                                    return $set->weight * $set->reps;
                                });
                            @endphp

                            <div class="exercise-group mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="text-primary mb-0">
                                        {{ $exercise->name }}
                                        @if($exercise->muscle_group)
                                            <small class="text-muted">({{ $exercise->muscle_group }})</small>
                                        @endif
                                    </h5>
                                    <div class="text-muted">
                                        Макс. вес: <strong>{{ $maxWeight }} кг</strong> |
                                        Объем: <strong>{{ $totalVolume }} кг</strong>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-light">
                                        <tr>
                                            <th>Подход</th>
                                            <th>Вес (кг)</th>
                                            <th>Повторения</th>
                                            <th>Объем</th>
                                            <th>Действия</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($sets->sortBy('set_number') as $set)
                                            <tr>
                                                <td><strong>{{ $set->set_number }}</strong></td>
                                                <td>{{ $set->weight }}</td>
                                                <td>{{ $set->reps }}</td>
                                                <td><strong>{{ $set->weight * $set->reps }} кг</strong></td>
                                                <td>
                                                    <form action="{{ route('workouts.sets.destroy', ['workout' => $workout, 'set' => $set]) }}"
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                                onclick="return confirm('Удалить этот подход?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <hr>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-dumbbell fa-2x text-muted mb-3"></i>
                            <p class="text-muted">Подходов пока нет. Добавьте первый подход!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
