@extends('layouts.app')

@section('title', 'Modifier la tache')

@section('content')
    <section class="form-card">
        <header class="form-header">
            <h1>Modifier la tache</h1>
            <p class="muted-text">Mets a jour le contenu puis enregistre.</p>
        </header>

        <form action="{{ route('tasks.update', $task) }}" method="POST" class="task-form">
            @csrf
            @method('PUT')

            <label for="title">Titre *</label>
            <input
                id="title"
                type="text"
                name="title"
                value="{{ old('title', $task->title) }}"
                class="form-input @error('title') is-invalid @enderror"
            >
            @error('title')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                class="form-input"
                rows="4"
            >{{ old('description', $task->description) }}</textarea>

            <label class="checkbox-row" for="completed">
                <input id="completed" type="checkbox" name="completed" {{ $task->completed ? 'checked' : '' }}>
                <span>Marquer comme terminee</span>
            </label>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Mettre a jour</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Annuler</a>
            </div>
        </form>
    </section>
@endsection
