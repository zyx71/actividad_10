@extends('layouts.app')

@section('content')
<h2 class="mb-4">Editar superhéroe</h2>

<form action="{{ route('superheroes.update', $superhero->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nombre real</label>
        <input type="text" name="real_name" class="form-control" value="{{ $superhero->real_name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nombre de superhéroe</label>
        <input type="text" name="hero_name" class="form-control" value="{{ $superhero->hero_name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Foto actual</label><br>
        @if($superhero->photo_url)
            <img src="{{ asset($superhero->photo_url) }}" alt="Foto de {{ $superhero->hero_name }}" width="150" class="mb-2">
        @else
            <p>No hay foto cargada.</p>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">Cambiar foto (opcional)</label>
        <input type="file" name="photo_url" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Información adicional</label>
        <textarea name="additional_info" class="form-control" rows="4">{{ $superhero->additional_info }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
