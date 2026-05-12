@extends(auth()->user()->role === 'president' ? 'layouts.admin' : 'layouts.vp')
@section('title', 'Toutes les taches')
@section('content')

<div class="page-title">✅ Toutes les taches</div>

{{-- TASKS TABLE --}}
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Tache</th>
                    <th>Assigne a</th>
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
                    <td><small>{{ $task->assignee->name ?? '-' }}</small></td>
                    <td>
                        <span class="badge bg-{{
                            $task->status==='done'         ? 'success' :
                            ($task->status==='in_progress' ? 'warning'  : 'secondary')
                        }}">{{ $task->status }}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{
                            $task->priority==='high'   ? 'danger' :
                            ($task->priority==='medium' ? 'warning' : 'info')
                        }}">{{ $task->priority }}</span>
                    </td>
                    <td>
                        <small class="{{ $task->due_date && $task->due_date->isPast() && $task->status!=='done' ? 'text-danger fw-bold' : '' }}">
                            {{ $task->due_date ? $task->due_date->format('d/m/Y') : '-' }}
                        </small>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('tasks.edit', $task) }}"
                               class="btn btn-xs btn-outline-primary py-0 px-2"
                               style="font-size:12px">Modifier</a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                  onsubmit="return confirm('Supprimer cette tache ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-outline-danger py-0 px-2"
                                        style="font-size:12px">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Aucune tache.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
