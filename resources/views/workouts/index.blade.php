@extends('layouts.app')

@section('title', 'История тренировок')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-history"></i> История тренировок</h1>
                <a href="{{ route('workouts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Новая тренировка
                </a>
            </div>

            @if($workouts->count() > 0)
                <div class="row">
                    @foreach($workouts as $workout)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card workout-card h-100">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        {{ $workout->title }}
                                    </h5>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i>
                                        {{ $workout->workout_date->format('d.m.Y') }}
                                    </small>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <strong>Подходов:</strong> {{ $workout->sets->count() }}
                                    </div>
                                    @if($workout->duration_minutes)
                                        <div class="mb-2">
                                            <strong>Длительность:</strong> {{ $workout->duration_minutes }} мин.
                                        </div>
                                    @endif
                                    @if($workout->notes)
                                        <div class="mb-2">
                                            <strong>Заметки:</strong>
                                            <p class="mb-0 text-muted">{{ Str::limit($workout->notes, 100) }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('workouts.show', $workout) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> Подробнее
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-dumbbell fa-3x text-muted mb-3"></i>
                    <h3>Тренировок пока нет</h3>
                    <p class="text-muted">Начните свою первую тренировку!</p>
                    <a href="{{ route('workouts.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus"></i> Создать первую тренировку
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
