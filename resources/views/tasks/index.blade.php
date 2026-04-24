@extends('layouts.app')

@section('title', 'Mes Taches')

@section('content')
    <section class="tasks-header">
        <div>
            <h1>Mes taches</h1>
            <p class="muted-text">Organisees par date de creation.</p>
        </div>
        <div class="tasks-count-actions">
            <span class="count-badge">{{ $tasks->count() }} total</span>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Nouvelle tache</a>
        </div>
    </section>

    @forelse ($tasks as $task)
        <article class="task-card {{ $task->completed ? 'is-completed' : '' }}">
            <div class="task-main">
                <h2 class="task-title">{{ $task->title }}</h2>
                @if ($task->description)
                    <p class="task-description">{{ $task->description }}</p>
                @else
                    <p class="task-description muted-text">Aucune description.</p>
                @endif
            </div>

            <div class="task-meta">
                <span class="status-badge {{ $task->completed ? 'done' : 'todo' }}">
                    {{ $task->completed ? 'Terminee' : 'A faire' }}
                </span>

                <div class="task-actions">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Modifier</a>

                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cette tache ?')">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <section class="empty-state">
            <h2>Aucune tache pour le moment</h2>
            <p class="muted-text">Commence par ajouter ta premiere tache.</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Creer une tache</a>
        </section>
    @endforelse
@endsection
