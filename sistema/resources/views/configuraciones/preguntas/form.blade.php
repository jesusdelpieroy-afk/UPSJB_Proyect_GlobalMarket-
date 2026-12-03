{{-- Formulario compartido por create y edit: en edit existe $pregunta; en create no --}}
<div class="row g-3">
  <div class="col-md-9 col-12">
    <label class="form-label" for="pregunta">Pregunta</label>
    <input type="text" name="pregunta" id="pregunta" class="form-control @error('pregunta') is-invalid @enderror" value="{{ old('pregunta', $pregunta->pregunta ?? '') }}">
    @error('pregunta')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-3 col-12">
    <label class="form-label" for="orden">Orden</label>
    <input type="number" name="orden" id="orden" class="form-control @error('orden') is-invalid @enderror" value="{{ old('orden', $pregunta->orden ?? 0) }}" step="1" min="0">
    @error('orden')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-12 col-12">
    <label class="form-label" for="respuesta">Respuesta</label>
    <textarea name="respuesta" id="respuesta" rows="4" class="form-control @error('respuesta') is-invalid @enderror">{{ old('respuesta', $pregunta->respuesta ?? '') }}</textarea>
    @error('respuesta')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button type="submit" class="btn btn-primary">Guardar</button>
  <a href="{{ route('preguntas.index') }}" class="btn btn-light">Cancelar</a>
</div>
