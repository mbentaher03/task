@extends('layouts.app')
@section('title', 'Entrer le code')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0">Nexus-Board</h4>
                <small>Verification du code</small>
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
                    Un code a 6 chiffres a ete envoye a
                    <strong>{{ session('reset_email') }}</strong>.
                    Entrez-le ci-dessous.
                </p>
                <form method="POST" action="{{ route('reset_password.verify.post') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold">Code de verification</label>
                        <input type="text"
                               name="code"
                               class="form-control form-control-lg text-center"
                               placeholder="_ _ _ _ _ _"
                               maxlength="6"
                               style="font-size:28px;letter-spacing:12px;font-weight:bold"
                               required autofocus>
                        <small class="text-muted">Ce code expire dans 30 minutes.</small>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2">
                        Verifier le code
                    </button>
                    <hr>
                    <div class="text-center">
                        <a href="{{ route('reset_password.index') }}">
                            Renvoyer un nouveau code
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection