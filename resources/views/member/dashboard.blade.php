@extends('layouts.member')
@section('title', 'Dashboard')
@section('content')

{{-- WELCOME BANNER --}}
<div class="welcome-banner">
    <h2>👋 Bonjour, {{ auth()->user()->name }} !</h2>
    <p>Voici un apercu de vos taches aujourd'hui.</p>
    <img src="{{ asset('images/illustration1.png') }}" alt=""
         class="banner-illustration d-none d-lg-block">
</div>

{{-- STATS --}}
<div class="row mb-4 g-4">
    <div class="col-md-4">
        <a href="{{ route('member.tasks', ['status' => 'todo']) }}" class="text-decoration-none">
            <div class="stat-card stat-danger">
                <div class="stat-number">{{ $tasksByStatus['todo'] }}</div>
                <div class="stat-label">A faire</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('member.tasks', ['status' => 'in_progress']) }}" class="text-decoration-none">
            <div class="stat-card stat-warning">
                <div class="stat-number">{{ $tasksByStatus['in_progress'] }}</div>
                <div class="stat-label">En cours</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('member.tasks', ['status' => 'done']) }}" class="text-decoration-none">
            <div class="stat-card stat-success">
                <div class="stat-number">{{ $tasksByStatus['done'] }}</div>
                <div class="stat-label">Terminees</div>
            </div>
        </a>
    </div>
</div>

{{-- TASKS --}}
<div class="card">
    <div class="card-header pt-3 fw-bold d-flex justify-content-between align-items-center">
        Mes taches
        <a href="{{ route('member.tasks') }}" class="btn btn-sm btn-dark">Voir tout</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Tache</th>
                    <th>Description</th>
                    <th>Priorite</th>
                    <th>Echeance</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allTasks->take(5) as $task)
                <tr>
                    <td><strong>{{ $task->title }}</strong></td>
                    <td><small class="text-muted">{{ $task->description ? Str::limit($task->description, 40) : '-' }}</small></td>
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
                                <option value="todo"        {{ $task->status==='todo'        ?'selected':'' }}>A faire</option>
                                <option value="in_progress" {{ $task->status==='in_progress' ?'selected':'' }}>En cours</option>
                                <option value="done"        {{ $task->status==='done'        ?'selected':'' }}>Termine</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Aucune tache assignee pour le moment.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection