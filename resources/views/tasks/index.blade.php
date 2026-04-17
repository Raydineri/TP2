@extends('layouts.app')
@section('title', 'Mes Tâches')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">Mes Tâches</h1>
            <p class="text-muted mb-0"><small>{{ $tasks->count() }} tâche(s) total</small></p>
        </div>
    </div>

    @forelse($tasks as $task)
        <div class="card mb-3 shadow-sm border-0">
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col">
                        <h5 class="card-title mb-2 {{ $task->completed ? 'text-decoration-line-through text-muted' : '' }}">
                            {{ $task->title }}
                        </h5>
                        @if($task->description)
                            <p class="card-text text-muted mb-0">{{ $task->description }}</p>
                        @endif
                    </div>
                    <div class="col-auto">
                        @if($task->completed)
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Terminée</span>
                        @else
                            <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> En cours</span>
                        @endif
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr ?')">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center py-5">
            <h5><i class="bi bi-inbox"></i> Aucune tâche</h5>
            <p>Créez une nouvelle tâche pour commencer</p>
        </div>
    @endforelse
@endsection
