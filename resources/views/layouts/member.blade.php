<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nexus-Board - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/nexus.css') }}" rel="stylesheet">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">N</span>Nexus-Board
        <small>Espace Membre</small>
    </div>

    <nav class="sidebar-nav">
        <div class="section-label">General</div>
        <a href="{{ route('member.dashboard') }}"
           class="{{ request()->routeIs('member.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="{{ route('member.messages') }}"
           class="{{ request()->routeIs('member.messages') ? 'active' : '' }}">
            <span class="nav-icon">💬</span> Messages
        </a>
        <a href="{{ route('member.tasks') }}"
           class="{{ request()->routeIs('member.tasks') ? 'active' : '' }}">
            <span class="nav-icon">✅</span> Mes Taches
        </a>

        <div class="section-label">Compte</div>
        <a href="{{ route('member.profile') }}"
           class="{{ request()->routeIs('member.profile') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> Mon Profil
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <div class="user-role">
                Membre
                @if(auth()->user()->department)
                    — {{ auth()->user()->department }}
                @endif
            </div>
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