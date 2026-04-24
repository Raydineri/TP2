@extends('layouts.app')

@section('title', 'Nouvelle tache')

@section('content')
    <section class="form-card">
        <header class="form-header">
            <h1>Nouvelle tache</h1>
            <p class="muted-text">Ajoute un titre clair puis une description optionnelle.</p>
        </header>

        <form action="{{ route('tasks.store') }}" method="POST" class="task-form">
            @csrf

            <label for="title">Titre *</label>
            <input
                id="title"
                type="text"
                name="title"
                value="{{ old('title') }}"
                class="form-input @error('title') is-invalid @enderror"
                placeholder="Ex: Finaliser le TP Laravel"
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
                placeholder="Details utiles..."
            >{{ old('description') }}</textarea>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Annuler</a>
            </div>
        </form>
    </section>
@endsection
