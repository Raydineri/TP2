<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Todo App')</title>
    @php
        $hasViteAssets = file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json'));
    @endphp
    @if ($hasViteAssets)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="app-shell">
<main class="page-container">
    <header class="top-nav">
        <a href="{{ route('tasks.index') }}" class="brand-link">Todo App</a>

        <nav class="nav-links" aria-label="Navigation principale">
            <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->is('tasks*') ? 'is-active' : '' }}">Taches</a>
            <a href="{{ url('/home') }}" class="nav-link {{ request()->is('/') || request()->is('home') ? 'is-active' : '' }}">Accueil</a>
            <a href="{{ url('/about') }}" class="nav-link {{ request()->is('about') ? 'is-active' : '' }}">About</a>
            <a href="{{ url('/contact') }}" class="nav-link {{ request()->is('contact') ? 'is-active' : '' }}">Contact</a>
            <a href="{{ url('/services') }}" class="nav-link {{ request()->is('services') ? 'is-active' : '' }}">Services</a>
        </nav>
    </header>

    @if (session('success'))
        <div class="flash-message flash-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="flash-message flash-error">Veuillez corriger les champs en erreur.</div>
    @endif

    @yield('content')
</main>
</body>
</html>
