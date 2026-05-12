<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nexus-Board Admin - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/nexus.css') }}" rel="stylesheet">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">N</span>Nexus-Board
        <small>Espace President</small>
    </div>

    <nav class="sidebar-nav">
        <div class="section-label">General</div>
        <a href="{{ route('admin.index') }}"
           class="{{ request()->routeIs('admin.index') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="{{ route('admin.messages') }}"
           class="{{ request()->routeIs('admin.messages') ? 'active' : '' }}">
            <span class="nav-icon">💬</span> Messages
        </a>

        <div class="section-label">Gestion</div>
        <a href="{{ route('admin.tasks') }}"
           class="{{ request()->routeIs('admin.tasks') ? 'active' : '' }}">
            <span class="nav-icon">✅</span> Taches
        </a>
        <a href="{{ route('admin.members') }}"
           class="{{ request()->routeIs('admin.members') ? 'active' : '' }}">
            <span class="nav-icon">👥</span> Membres
        </a>

        <div class="section-label">Compte</div>
        <a href="{{ route('admin.profile') }}"
           class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> Mon Profil
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-role mb-2">President</div>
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