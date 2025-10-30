@extends('layouts.app')

@section('title', 'Добавить упражнение')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-plus"></i> Добавить упражнение</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('exercises.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Название упражнения *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}"
                                   placeholder="Например: Жим штанги лежа" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="muscle_group" class="form-label">Группа мышц</label>
                            <input type="text" class="form-control @error('muscle_group') is-invalid @enderror"
                                   id="muscle_group" name="muscle_group" value="{{ old('muscle_group') }}"
                                   placeholder="Например: Грудь, Ноги, Спина...">
                            @error('muscle_group')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Описание техники</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="3"
                                      placeholder="Описание правильной техники выполнения...">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Добавить упражнение
                            </button>
                            <a href="{{ route('exercises.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Назад к списку
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
