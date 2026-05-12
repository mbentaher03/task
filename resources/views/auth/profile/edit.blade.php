@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Mon profil - Compétences</div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label>Nom affiché</label>
                        <input type="text" name="display_name" class="form-control" value="{{ $user->display_name }}">
                    </div>
                    
                    <div class="mb-3">
                        <label>Compétences (séparées par des virgules)</label>
                        <input type="text" name="skills" class="form-control" 
                               value="{{ implode(', ', $skillsList) }}" 
                               placeholder="ex: électricité, soudure, pilotage drone">
                        <small class="text-muted">Ces tags permettront aux autres de trouver votre expertise</small>
                    </div>
                    
                    <div class="mb-3">
                        <label>Photo de profil</label>
                        <input type="file" name="avatar" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection