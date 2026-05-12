@extends('layouts.admin')
@section('title', 'Gestion des Taches')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title mb-0">Gestion des Taches</div>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#assignModal">
        + Assigner une tache a un VP
    </button>
</div>

{{-- FILTERS --}}
<div class="card border-0 shadow-sm rounded-3 mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('admin.tasks') }}">
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Rechercher..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">Tous les membres</option>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}"
                                {{ request('user_id')==$m->id?'selected':'' }}>
                                {{ $m->name }} ({{ $m->role }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Tous statuts</option>
                        <option value="todo"        {{ request('status')=='todo'        ?'selected':'' }}>A faire</option>
                        <option value="in_progress" {{ request('status')=='in_progress' ?'selected':'' }}>En cours</option>
                        <option value="done"        {{ request('status')=='done'        ?'selected':'' }}>Termine</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priority" class="form-select form-select-sm">
                        <option value="">Toutes priorites</option>
                        <option value="high"   {{ request('priority')=='high'   ?'selected':'' }}>Haute</option>
                        <option value="medium" {{ request('priority')=='medium' ?'selected':'' }}>Moyenne</option>
                        <option value="low"    {{ request('priority')=='low'    ?'selected':'' }}>Faible</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark btn-sm w-100">OK</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TASKS TABLE --}}
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Tache</th>
                    <th>Assigne a</th>
                    <th>Role</th>
                    <th>Statut</th>
                    <th>Priorite</th>
                    <th>Echeance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>
                        <strong>{{ $task->assignee->name ?? '-' }}</strong>
                    </td>
                    <td>
                        <span class="badge bg-{{
                            ($task->assignee->role ?? '') === 'vicepresident' ? 'warning' : 'secondary'
                        }}">{{ $task->assignee->role ?? '-' }}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{
                            $task->status==='done'        ? 'success' :
                            ($task->status==='in_progress'? 'warning'  : 'secondary')
                        }}">{{ $task->status }}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{
                            $task->priority==='high'   ? 'danger' :
                            ($task->priority==='medium' ? 'warning' : 'info')
                        }}">{{ $task->priority }}</span>
                    </td>
                    <td>
                        <small class="{{ $task->due_date && $task->due_date->isPast() && $task->status!=='done' ? 'text-danger fw-bold':'' }}">
                            {{ $task->due_date ? $task->due_date->format('d/m/Y') : '-' }}
                        </small>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('tasks.edit', $task) }}"
                               class="btn btn-xs btn-outline-primary py-0 px-2"
                               style="font-size:12px">Modifier</a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                  onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-outline-danger py-0 px-2"
                                        style="font-size:12px">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Aucune tache.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ASSIGN TASK TO VP MODAL --}}
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assigner une tache a un VP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('tasks.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Titre *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Details de la tache..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Assigner au VP *</label>
                        <select name="assigned_to" class="form-select" required>
                            <option value="">Choisir un VP...</option>
                            @foreach($vps as $vp)
                                <option value="{{ $vp->id }}">{{ $vp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Priorite</label>
                            <select name="priority" class="form-select">
                                <option value="low">Faible</option>
                                <option value="medium" selected>Moyenne</option>
                                <option value="high">Haute</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Echeance</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Assigner</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection