@extends('layouts.vp')
@section('title', 'Taches recues')
@section('content')

<div class="page-title">📥 Taches recues de l'Admin</div>

{{-- FILTERS --}}
<div class="card border-0 shadow-sm rounded-3 mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('vp.tasks.received') }}">
            <div class="row g-2">
                <div class="col-md-4">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Tous les statuts</option>
                        <option value="todo"        {{ request('status')=='todo'        ?'selected':'' }}>A faire</option>
                        <option value="in_progress" {{ request('status')=='in_progress' ?'selected':'' }}>En cours</option>
                        <option value="done"        {{ request('status')=='done'        ?'selected':'' }}>Termine</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="date" name="due_date"
                           class="form-control form-control-sm"
                           value="{{ request('due_date') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark btn-sm w-100">Filtrer</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tache</th>
                    <th>Description</th>
                    <th>Priorite</th>
                    <th>Echeance</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td><strong>{{ $task->title }}</strong></td>
                    <td>
                        <small class="text-muted">
                            {{ $task->description ? Str::limit($task->description, 60) : '-' }}
                        </small>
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
                        <form method="POST" action="{{ route('tasks.updateStatus', $task) }}">
                            @csrf @method('PATCH')
                            <select name="status"
                                    class="form-select form-select-sm d-inline w-auto"
                                    onchange="this.form.submit()">
                                <option value="todo"
                                    {{ $task->status==='todo'        ?'selected':'' }}>A faire</option>
                                <option value="in_progress"
                                    {{ $task->status==='in_progress' ?'selected':'' }}>En cours</option>
                                <option value="done"
                                    {{ $task->status==='done'        ?'selected':'' }}>Termine</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Aucune tache recue.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection