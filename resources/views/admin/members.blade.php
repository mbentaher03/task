@extends('layouts.admin')
@section('title', 'Gestion des Membres')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title mb-0">Gestion des Membres</div>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addMemberModal">
        + Ajouter un membre
    </button>
</div>

{{-- FILTERS --}}
<div class="card border-0 shadow-sm rounded-3 mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('admin.members') }}">
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Rechercher par nom ou email..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select form-select-sm">
                        <option value="">Tous les roles</option>
                        <option value="president"     {{ request('role')=='president'     ?'selected':'' }}>President</option>
                        <option value="vicepresident" {{ request('role')=='vicepresident' ?'selected':'' }}>Vice President</option>
                        <option value="member"        {{ request('role')=='member'        ?'selected':'' }}>Membre</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="department" class="form-select form-select-sm">
                        <option value="">Tous les departements</option>
                        <option value="Finance"    {{ request('department')=='Finance'    ?'selected':'' }}>Finance</option>
                        <option value="RH"         {{ request('department')=='RH'         ?'selected':'' }}>RH</option>
                        <option value="Marketing"  {{ request('department')=='Marketing'  ?'selected':'' }}>Marketing</option>
                        <option value="Production" {{ request('department')=='Production' ?'selected':'' }}>Production</option>
                        <option value="BD"         {{ request('department')=='BD'         ?'selected':'' }}>BD</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-dark btn-sm w-100">Filtrer</button>
                </div>
                <div class="col-md-2 text-end">
                    <a href="{{ route('admin.members') }}" class="btn btn-outline-secondary btn-sm">
                        Reinitialiser
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MEMBERS TABLE --}}
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Role actuel</th>
                    <th>Departement</th>
                    <th>Changer role + departement</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>
                        <strong>{{ $user->name }}</strong>
                        @if($user->id === auth()->id())
                            <span class="badge bg-danger ms-1">Vous</span>
                        @endif
                    </td>
                    <td><small>{{ $user->email }}</small></td>
                    <td>
                        <span class="badge bg-{{
                            $user->role==='president'     ? 'danger' :
                            ($user->role==='vicepresident'? 'warning' : 'secondary')
                        }}">{{ $user->role }}</span>
                    </td>
                    <td>
                        <small class="text-muted">
                            {{ $user->department ?? 'Non defini' }}
                        </small>
                    </td>
                    <td>
                        @if($user->id !== auth()->id())
                        <form method="POST"
                              action="{{ route('admin.updateRole', $user) }}"
                              class="d-flex gap-2 align-items-center flex-wrap">
                            @csrf @method('PATCH')
                            <select name="role" class="form-select form-select-sm w-auto">
                                <option value="member"
                                    {{ $user->role==='member'        ?'selected':'' }}>Membre</option>
                                <option value="vicepresident"
                                    {{ $user->role==='vicepresident' ?'selected':'' }}>Vice President</option>
                                <option value="president"
                                    {{ $user->role==='president'     ?'selected':'' }}>President</option>
                            </select>
                            <select name="department" class="form-select form-select-sm w-auto">
                                <option value="">-- Departement --</option>
                                <option value="Finance"    {{ $user->department=='Finance'    ?'selected':'' }}>Finance</option>
                                <option value="RH"         {{ $user->department=='RH'         ?'selected':'' }}>RH</option>
                                <option value="Marketing"  {{ $user->department=='Marketing'  ?'selected':'' }}>Marketing</option>
                                <option value="Production" {{ $user->department=='Production' ?'selected':'' }}>Production</option>
                                <option value="BD"         {{ $user->department=='BD'         ?'selected':'' }}>BD</option>
                            </select>
                            <button class="btn btn-sm btn-dark">Changer</button>
                        </form>

                        {{-- DELETE BUTTON --}}
                        <form method="POST"
                              action="{{ route('admin.deleteUser', $user) }}"
                              class="mt-1"
                              onsubmit="return confirm('Supprimer {{ $user->name }} definitivement ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger w-100">
                                Supprimer le compte
                            </button>
                        </form>
                        @else
                            <small class="text-muted">Non modifiable</small>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ADD MEMBER MODAL --}}
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un nouveau membre</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.storeUser') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom complet *</label>
                        <input type="text" name="name" class="form-control" required
                               placeholder="Ex: Ahmed Benali">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email *</label>
                        <input type="email" name="email" class="form-control" required
                               placeholder="Ex: ahmed@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe *</label>
                        <input type="password" name="password" class="form-control" required
                               minlength="8" placeholder="Minimum 8 caracteres">
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Role *</label>
                            <select name="role" class="form-select" required>
                                <option value="member">Membre</option>
                                <option value="vicepresident">Vice President</option>
                                <option value="president">President</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Departement</label>
                            <select name="department" class="form-select">
                                <option value="">-- Choisir --</option>
                                <option value="Finance">Finance</option>
                                <option value="RH">RH</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Production">Production</option>
                                <option value="BD">BD</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection