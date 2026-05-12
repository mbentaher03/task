@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0">📋 Nexus-Board</h4>
                <small>Créer votre compte</small>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom complet</label>
                        <input type="text"
                               class="form-control"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Votre nom"
                               required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email"
                               class="form-control"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="votre@email.com"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe</label>
                        <input type="password"
                               class="form-control"
                               name="password"
                               placeholder="Minimum 8 caractères"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Confirmer le mot de passe</label>
                        <input type="password"
                               class="form-control"
                               name="password_confirmation"
                               placeholder="Répétez le mot de passe"
                               required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-2">
                        Créer mon compte
                    </button>

                    <hr>

                    <div class="text-center">
                        <a href="{{ route('login') }}">Déjà un compte ? Se connecter</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection