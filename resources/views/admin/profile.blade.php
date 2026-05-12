@extends('layouts.admin')
@section('title', 'Mon Profil')
@section('content')

<div class="page-title">👤 Mon Profil</div>

<div class="row">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-3 fw-bold">
                Informations personnelles
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nom complet</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Age</label>
                            <input type="number" name="age" class="form-control"
                                   value="{{ old('age', $user->age) }}"
                                   min="16" max="100" placeholder="Ex: 35">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Telephone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="Ex: +213 555 000000">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Departement</label>
                            <select name="department" class="form-control">
                                <option value="">-- Choisir --</option>
                                <option value="Finance"    {{ old('department', $user->department)=='Finance'    ?'selected':'' }}>Finance</option>
                                <option value="RH"         {{ old('department', $user->department)=='RH'         ?'selected':'' }}>RH</option>
                                <option value="Marketing"  {{ old('department', $user->department)=='Marketing'  ?'selected':'' }}>Marketing</option>
                                <option value="Production" {{ old('department', $user->department)=='Production' ?'selected':'' }}>Production</option>
                                <option value="BD"         {{ old('department', $user->department)=='BD'         ?'selected':'' }}>BD</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark mt-3">
                        Sauvegarder
                    </button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-3 fw-bold">
                Changer le mot de passe
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.password') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe actuel</label>
                        <input type="password" name="current_password"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nouveau mot de passe</label>
                        <input type="password" name="password"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Confirmer</label>
                        <input type="password" name="password_confirmation"
                               class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-dark">
                        Changer le mot de passe
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body text-center py-4">
                <div style="width:80px;height:80px;border-radius:50%;
                            background:#0f172a;color:#fff;font-size:28px;
                            font-weight:700;display:flex;align-items:center;
                            justify-content:center;margin:0 auto 16px">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold">{{ $user->name }}</h5>
                <small class="text-muted">{{ $user->email }}</small>
                <div class="mt-2">
                    <span class="badge bg-danger">President</span>
                    @if($user->department)
                        <span class="badge bg-dark ms-1">{{ $user->department }}</span>
                    @endif
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="fw-bold">{{ \App\Models\User::count() }}</div>
                        <small class="text-muted">Membres</small>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold">{{ \App\Models\Task::count() }}</div>
                        <small class="text-muted">Taches</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection