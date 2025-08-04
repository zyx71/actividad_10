@csrf
<div class="mb-3">
    <label for="real_name" class="form-label">Nombre real</label>
    <input type="text" name="real_name" class="form-control" value="{{ old('real_name', $superhero->real_name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="hero_name" class="form-label">Nombre del superhéroe</label>
    <input type="text" name="hero_name" class="form-control" value="{{ old('hero_name', $superhero->hero_name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="photo_url" class="form-label">URL de la foto</label>
    <input type="url" name="photo_url" class="form-control" value="{{ old('photo_url', $superhero->photo_url ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="additional_info" class="form-label">Información adicional</label>
    <textarea name="additional_info" class="form-control" rows="4">{{ old('additional_info', $superhero->additional_info ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">Guardar</button>
<a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>
