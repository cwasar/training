@extends('layouts.app')

@section('title', 'Упражнения')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-list"></i> Упражнения</h1>
                <a href="{{ route('exercises.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Добавить упражнение
                </a>
            </div>

            @if($exercises->count() > 0)
                <div class="row">
                    @foreach($exercises->groupBy('muscle_group') as $muscleGroup => $groupExercises)
                        <div class="col-12 mb-4">
                            <h4 class="border-bottom pb-2">
                                {{ $muscleGroup ?: 'Без группы' }}
                            </h4>
                            <div class="row">
                                @foreach($groupExercises as $exercise)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $exercise->name }}</h5>
                                                @if($exercise->description)
                                                    <p class="card-text text-muted small">
                                                        {{ Str::limit($exercise->description, 100) }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-dumbbell fa-3x text-muted mb-3"></i>
                    <h3>Упражнений пока нет</h3>
                    <p class="text-muted">Добавьте свои первые упражнения!</p>
                    <a href="{{ route('exercises.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus"></i> Добавить упражнение
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
