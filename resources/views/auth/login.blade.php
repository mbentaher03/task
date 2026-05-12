@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<style>
    body { background: linear-gradient(135deg, #053F5C 0%, #429EBD 50%, #9FE7F5 100%); min-height:100vh; }
    .login-card {
        border: none; border-radius: 20px;
        box-shadow: 0 20px 60px rgba(5,63,92,0.3);
        overflow: hidden;
    }
    .login-header {
        background: linear-gradient(135deg, #053F5C, #429EBD);
        padding: 32px; text-align: center; color: #fff;
    }
    .login-header h4 { font-weight: 800; font-size: 24px; margin-bottom: 4px; }
    .login-header small { color: rgba(255,255,255,0.7); }
    .login-body { padding: 32px; }
    .login-body .form-label { color: #053F5C; font-weight: 600; font-size: 13px; }
    .login-body .form-control {
        border: 1.5px solid rgba(5,63,92,0.12);
        border-radius: 10px; padding: 12px 16px;
    }
    .login-body .form-control:focus {
        border-color: #429EBD;
        box-shadow: 0 0 0 3px rgba(66,158,189,0.15);
    }
    .btn-login {
        background: linear-gradient(135deg, #053F5C, #429EBD);
        border: none; color: #fff; border-radius: 10px; padding: 12px;
        font-weight: 600; font-size: 15px; transition: all .3s;
    }
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(5,63,92,0.3);
        color: #fff;
    }
    .brand-icon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 48px; height: 48px; border-radius: 14px;
        background: #F7AD19; color: #053F5C;
        font-size: 22px; font-weight: 800; margin-bottom: 12px;
    }
</style>

<div class="row justify-content-center" style="min-height:100vh;align-items:center">
    <div class="col-md-5 col-lg-4">
        <div class="login-card card">
            <div class="login-header">
                <div class="brand-icon">N</div>
                <h4>Nexus-Board</h4>
                <small>Connectez-vous a votre espace</small>
            </div>
            <div class="login-body">

                @if(session('success'))
                    <div class="alert alert-success" style="border-radius:10px">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger" style="border-radius:10px">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="{{ old('email') }}"
                               placeholder="votre@email.com" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" name="password"
                               placeholder="••••••••" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember">
                        <label class="form-check-label" for="remember" style="font-size:13px;color:#6b8299">
                            Se souvenir de moi
                        </label>
                    </div>

                    <button type="submit" class="btn btn-login w-100">
                        Se connecter
                    </button>

                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}" style="color:#429EBD;font-size:13px">
                            Mot de passe oublie ?
                        </a>
                    </div>

                    <hr style="border-color:rgba(5,63,92,0.08)">

                    <div class="text-center">
                        <a href="{{ route('register') }}" style="color:#053F5C;font-weight:600;font-size:14px">
                            Pas encore de compte ? Creer un compte
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection