{{-- Formulario compartido por create y edit: en edit existe $rol; en create no --}}
<div class="row g-3">
  <div class="col-md-12 col-12">
    <label class="form-label" for="nombre">Nombre del rol</label>
    <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $rol->nombre ?? '') }}">
    @error('nombre')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-12 col-12">
    <label class="form-label" for="descripcion">Descripción</label>
    <textarea name="descripcion" id="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $rol->descripcion ?? '') }}</textarea>
    @error('descripcion')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button type="submit" class="btn btn-primary">Guardar</button>
  <a href="{{ route('roles.index') }}" class="btn btn-light">Cancelar</a>
</div>
