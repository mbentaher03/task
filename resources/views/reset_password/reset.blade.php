@extends('layouts.app')
@section('title', 'Nouveau mot de passe')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0">Nexus-Board</h4>
                <small>Choisir un nouveau mot de passe</small>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('reset_password.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nouveau mot de passe</label>
                        <input type="password"
                               name="password"
                               class="form-control form-control-lg"
                               placeholder="Minimum 8 caracteres"
                               required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Confirmer le mot de passe</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control form-control-lg"
                               placeholder="Repetez le mot de passe"
                               required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2">
                        Mettre a jour le mot de passe
                    </button>
                    <hr>
                    <div class="text-center">
                        <a href="{{ route('login') }}">Retour a la connexion</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection