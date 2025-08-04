@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Lista de Superhéroes</h1>
    <a href="{{ route('superheroes.create') }}" class="btn btn-success">+ Nuevo Superhéroe</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped shadow">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Alias</th>
            <th>Foto</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($superheroes as $hero)
        <tr>
            <td>{{ $hero->id }}</td>
            <td>{{ $hero->real_name }}</td>
            <td>{{ $hero->hero_name }}</td>
            <td><img src="{{ $hero->photo_url }}" width="50" alt="foto"></td>
            <td>
                <a href="{{ route('superheroes.show', $hero) }}" class="btn btn-info btn-sm">Ver</a>
                <a href="{{ route('superheroes.edit', $hero) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('superheroes.destroy', $hero) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('¿Eliminar este héroe?')" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
