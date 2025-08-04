@extends('layouts.app')

@section('content')
<h2 class="mb-4">{{ $superhero->hero_name }}</h2>

<div class="card mb-4">
    <div class="row g-0">
        <div class="col-md-4">
            <img src="{{ $superhero->photo_url }}" class="img-fluid rounded-start" alt="Foto del superhéroe">
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">Nombre real: {{ $superhero->real_name }}</h5>
                <p class="card-text"><strong>Información adicional:</strong><br>{{ $superhero->info }}</p>
                <a href="{{ route('superheroes.edit', $superhero->id) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('superheroes.destroy', $superhero->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Seguro que quieres eliminarlo?')">Eliminar</button>
                </form>
                <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </div>
    </div>
</div>
@endsection
