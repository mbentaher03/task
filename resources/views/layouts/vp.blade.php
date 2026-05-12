<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nexus-Board VP - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/nexus.css') }}" rel="stylesheet">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">N</span>Nexus-Board
        <small>Espace Vice President</small>
    </div>

    <nav class="sidebar-nav">
        <div class="section-label">General</div>
        <a href="{{ route('vp.dashboard') }}"
           class="{{ request()->routeIs('vp.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="{{ route('vp.messages') }}"
           class="{{ request()->routeIs('vp.messages') ? 'active' : '' }}">
            <span class="nav-icon">💬</span> Messages
        </a>

        <div class="section-label">Taches</div>
        <a href="{{ route('vp.tasks.received') }}"
           class="{{ request()->routeIs('vp.tasks.received') ? 'active' : '' }}">
            <span class="nav-icon">📥</span> Taches recues
        </a>
        <a href="{{ route('vp.tasks.assign') }}"
           class="{{ request()->routeIs('vp.tasks.assign') ? 'active' : '' }}">
            <span class="nav-icon">📤</span> Assigner des taches
        </a>

        <div class="section-label">Compte</div>
        <a href="{{ route('vp.profile') }}"
           class="{{ request()->routeIs('vp.profile') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> Mon Profil
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-role mb-2">
            Vice President
            @if(auth()->user()->department)
                — {{ auth()->user()->department }}
            @endif
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100">Deconnexion</button>
        </form>
    </div>
</div>

<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>