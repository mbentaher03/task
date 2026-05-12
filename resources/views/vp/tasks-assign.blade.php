@extends('layouts.vp')
@section('title', 'Assigner des taches')
@section('content')

<div class="page-title">📤 Assigner des taches aux membres</div>

<div class="row">
    {{-- ASSIGN FORM --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-3 fw-bold">
                Nouvelle tache
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Titre *</label>
                        <input type="text" name="title"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Details de la tache..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Assigner a *</label>
                        <select name="assigned_to" class="form-select" required>
                            <option value="">Choisir un membre...</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">
                                    {{ $member->name }}
                                    @if($member->department)
                                        ({{ $member->department }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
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
                    <button type="submit" class="btn btn-warning text-white w-100">
                        Assigner la tache
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ASSIGNED TASKS LIST --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-3 fw-bold">
                Taches assignees aux membres
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tache</th>
                            <th>Membre</th>
                            <th>Statut</th>
                            <th>Echeance</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignedTasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>
                                <strong>{{ $task->assignee->name ?? '-' }}</strong>
                                @if(isset($task->assignee->department))
                                    <br><small class="text-muted">{{ $task->assignee->department }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{
                                    $task->status==='done'        ? 'success' :
                                    ($task->status==='in_progress'? 'warning'  : 'secondary')
                                }}">{{ $task->status }}</span>
                            </td>
                            <td>
                                <small>{{ $task->due_date ? $task->due_date->format('d/m/Y') : '-' }}</small>
                            </td>
                            <td>
                                <form method="POST"
                                      action="{{ route('tasks.destroy', $task) }}"
                                      onsubmit="return confirm('Supprimer ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-outline-danger py-0 px-2"
                                            style="font-size:12px">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Aucune tache assignee.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection