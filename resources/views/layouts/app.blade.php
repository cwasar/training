<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Дневник тренировок</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .workout-card { transition: transform 0.2s; }
        .workout-card:hover { transform: translateY(-2px); }
        .exercise-set { border-left: 4px solid #007bff; }
        .progress-bar { background-color: #28a745; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('workouts.index') }}">
            <i class="fas fa-dumbbell"></i> Дневник тренировок
        </a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('workouts.index') }}">
                <i class="fas fa-history"></i> История тренировок
            </a>
            <a class="nav-link" href="{{ route('workouts.create') }}">
                <i class="fas fa-plus-circle"></i> Новая тренировка
            </a>
            <a class="nav-link" href="{{ route('exercises.index') }}">
                <i class="fas fa-list"></i> Упражнения
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
