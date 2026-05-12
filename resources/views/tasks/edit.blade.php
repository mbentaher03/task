@extends(auth()->user()->role === 'president' ? 'layouts.admin' : 'layouts.vp')
@section('title', 'Modifier la tache')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title mb-0">Modifier la tache</div>
    <a href="{{ route('admin.tasks') }}" class="btn btn-sm btn-outline-secondary">← Retour</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Titre *</label>
                        <input type="text" name="title"
                               class="form-control"
                               value="{{ old('title', $task->title) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Details de la tache...">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Assigne a *</label>
                        <select name="assigned_to" class="form-select" required>
                            <option value="">Choisir...</option>
                            @foreach($members as $m)
                                <option value="{{ $m->id }}"
                                    {{ old('assigned_to', $task->assigned_to) == $m->id ? 'selected' : '' }}>
                                    {{ $m->name }} ({{ $m->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Statut</label>
                            <select name="status" class="form-select">
                                <option value="todo"        {{ old('status', $task->status) === 'todo'        ? 'selected' : '' }}>A faire</option>
                                <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>En cours</option>
                                <option value="done"        {{ old('status', $task->status) === 'done'        ? 'selected' : '' }}>Termine</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Priorite</label>
                            <select name="priority" class="form-select">
                                <option value="low"    {{ old('priority', $task->priority) === 'low'    ? 'selected' : '' }}>Faible</option>
                                <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>Moyenne</option>
                                <option value="high"   {{ old('priority', $task->priority) === 'high'   ? 'selected' : '' }}>Haute</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Echeance</label>
                            <input type="date" name="due_date"
                                   class="form-control"
                                   value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            Sauvegarder
                        </button>
                        <a href="{{ route('admin.tasks') }}" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection
