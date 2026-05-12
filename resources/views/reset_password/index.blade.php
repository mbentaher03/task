@extends('layouts.app')
@section('title', 'Mot de passe oublie')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0">Nexus-Board</h4>
                <small>Reinitialiser votre mot de passe</small>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <p class="text-muted mb-4">
                    Entrez votre adresse email. Vous recevrez
                    un code a 6 chiffres pour reinitialiser votre mot de passe.
                </p>
                <form method="POST" action="{{ route('reset_password.send') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Adresse Email</label>
                        <input type="email"
                               name="email"
                               class="form-control form-control-lg"
                               value="{{ old('email') }}"
                               placeholder="votre@email.com"
                               required autofocus>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2">
                        Envoyer le code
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