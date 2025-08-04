@extends('layouts.app')

@section('content')
<h1>Nuevo Superhéroe</h1>

<form action="{{ route('superheroes.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nombre real</label>
        <input type="text" name="real_name" class="form-control" value="{{ old('real_name') }}" required>
    </div>
    <div class="mb-3">
        <label>Alias</label>
        <input type="text" name="hero_name" class="form-control" value="{{ old('hero_name') }}" required>
    </div>
    <div class="mb-3">
        <label>URL de la foto</label>
        <input type="url" name="photo_url" class="form-control" value="{{ old('photo_url') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Información adicional</label>
        <textarea name="additional_info" class="form-control" rows="4">{{ old('additional_info') }}</textarea>
    </div>

    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

<form action="{{ route('superheroes.store') }}" method="POST">
    @csrf
    <!-- tus inputs -->
</form>
@endsection
