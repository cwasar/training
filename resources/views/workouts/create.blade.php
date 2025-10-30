@extends('layouts.app')

@section('title', 'Новая тренировка')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Новая тренировка</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('workouts.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Название тренировки *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title') }}"
                                   placeholder="Например: Грудь и трицепс, Ноги, Спина..." required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="workout_date" class="form-label">Дата тренировки *</label>
                            <input type="date" class="form-control @error('workout_date') is-invalid @enderror"
                                   id="workout_date" name="workout_date"
                                   value="{{ old('workout_date', date('Y-m-d')) }}" required>
                            @error('workout_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="duration_minutes" class="form-label">Длительность (минуты)</label>
                            <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror"
                                   id="duration_minutes" name="duration_minutes"
                                   value="{{ old('duration_minutes') }}"
                                   placeholder="Например: 60" min="1">
                            @error('duration_minutes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Заметки</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                      id="notes" name="notes" rows="3"
                                      placeholder="Как прошла тренировка? Самочувствие...">{{ old('notes') }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Создать тренировку
                            </button>
                            <a href="{{ route('workouts.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Назад к истории
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
