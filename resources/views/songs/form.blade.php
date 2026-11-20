{{-- Formulario compartido por create y edit. Recibe: $artistas y $seleccionados --}}
{{-- Regla del profesor: old() solo al crear. Al editar se muestra el valor guardado en la BD. --}}
@php
    $editando = isset($song);
@endphp

@csrf

<div class="form-group">
    <label for="title">Title *</label>
    <input type="text" name="title" id="title" maxlength="255" required
           class="form-control @error('title') is-invalid @enderror"
           value="{{ $editando ? $song->title : old('title') }}" placeholder="Song title">
    @error('title')
        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="album">Album</label>
            <input type="text" name="album" id="album" maxlength="255"
                   class="form-control @error('album') is-invalid @enderror"
                   value="{{ $editando ? $song->album : old('album') }}" placeholder="Optional">
            @error('album')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="genre">Genre</label>
            <input type="text" name="genre" id="genre" maxlength="100"
                   class="form-control @error('genre') is-invalid @enderror"
                   value="{{ $editando ? $song->genre : old('genre') }}" placeholder="Rock, pop, ballad…">
            @error('genre')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="duration_in_seconds">Duration in seconds</label>
            <input type="number" name="duration_in_seconds" id="duration_in_seconds" min="0"
                   class="form-control @error('duration_in_seconds') is-invalid @enderror"
                   value="{{ $editando ? $song->duration_in_seconds : old('duration_in_seconds') }}" placeholder="e.g. 245">
            @error('duration_in_seconds')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="release_date">Release date</label>
            <input type="date" name="release_date" id="release_date"
                   class="form-control @error('release_date') is-invalid @enderror"
                   value="{{ $editando ? ($song->release_date ? $song->release_date->format('Y-m-d') : '') : old('release_date') }}">
            @error('release_date')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
    </div>
</div>

{{-- Relación N:M: un select múltiple que se guarda con sync().
     Lleva id="artist_ids" para que selectors.js lo convierta en desplegable (Select2). --}}
<div class="form-group">
    <label for="artist_ids">Artists</label>
    <select name="artist_ids[]" id="artist_ids" multiple
            class="form-control @error('artist_ids') is-invalid @enderror">
        @foreach ($artistas as $artista)
            <option value="{{ $artista->id }}"
                {{ in_array($artista->id, $seleccionados ?? []) ? 'selected' : '' }}>
                {{ $artista->name }}
            </option>
        @endforeach
    </select>
    <small class="form-text text-muted">
        Open the list and pick the artists of this song. Remove one with its ×.
    </small>
    @error('artist_ids')
        <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>

{{-- El input oculto hace que un checkbox sin marcar envíe 0 --}}
<div class="custom-control custom-checkbox mb-2">
    <input type="hidden" name="status" value="0">
    <input type="checkbox" name="status" id="status" value="1" class="custom-control-input"
           {{ ($editando ? $song->status : old('status', true)) ? 'checked' : '' }}>
    <label for="status" class="custom-control-label">Active song</label>
</div>
