@extends('layouts.member')
@section('title', 'Mon Profil')
@section('content')

<div class="page-title">👤 Mon Profil</div>

<div class="row">

    {{-- LEFT: Profile info --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-3 fw-bold">
                Informations personnelles
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('member.profile.update') }}">
                    @csrf @method('PUT')

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nom complet</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}"
                                   required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Age</label>
                            <input type="number" name="age"
                                   class="form-control"
                                   value="{{ old('age', $user->age) }}"
                                   min="16" max="100"
                                   placeholder="Ex: 24">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Telephone</label>
                            <input type="text" name="phone"
                                   class="form-control"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="Ex: +213 555 123456">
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
                        Sauvegarder les modifications
                    </button>
                </form>
            </div>
        </div>

        {{-- CHANGE PASSWORD --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-3 fw-bold">
                Changer le mot de passe
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('member.profile.password') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe actuel</label>
                        <input type="password" name="current_password"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nouveau mot de passe</label>
                        <input type="password" name="password"
                               class="form-control"
                               placeholder="Minimum 8 caracteres"
                               required>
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

    {{-- RIGHT: Stats card --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body text-center py-4">
                <div style="width:80px;height:80px;border-radius:50%;
                            background:#1a1a2e;color:#fff;
                            display:flex;align-items:center;justify-content:center;
                            font-size:28px;font-weight:700;margin:0 auto 16px">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                <small class="text-muted">{{ $user->email }}</small>
                <div class="mt-2">
                    <span class="badge bg-secondary">Membre</span>
                    @if($user->department)
                        <span class="badge bg-dark ms-1">{{ $user->department }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-3 fw-bold">
                Ma performance
            </div>
            <div class="card-body">
                @php
                    $done    = \App\Models\Task::where('assigned_to', auth()->id())->where('status','done')->count();
                    $total   = \App\Models\Task::where('assigned_to', auth()->id())->count();
                    $percent = $total > 0 ? round(($done / $total) * 100) : 0;
                @endphp

                <div class="d-flex justify-content-between mb-1">
                    <small>Taches terminees</small>
                    <small class="fw-bold">{{ $done }} / {{ $total }}</small>
                </div>
                <div class="progress mb-3" style="height:10px">
                    <div class="progress-bar bg-success"
                         style="width:{{ $percent }}%"></div>
                </div>
                <div class="text-center">
                    <h2 class="text-success fw-bold">{{ $percent }}%</h2>
                    <small class="text-muted">Taux de completion</small>
                </div>

                <hr>

                <div class="row text-center">
                    <div class="col-4">
                        <div class="fw-bold text-danger">
                            {{ \App\Models\Task::where('assigned_to', auth()->id())->where('status','todo')->count() }}
                        </div>
                        <small class="text-muted">A faire</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">
                            {{ \App\Models\Task::where('assigned_to', auth()->id())->where('status','in_progress')->count() }}
                        </div>
                        <small class="text-muted">En cours</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">{{ $done }}</div>
                        <small class="text-muted">Terminees</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection