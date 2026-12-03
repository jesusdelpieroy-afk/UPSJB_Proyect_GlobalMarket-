{{-- Formulario compartido por create y edit: en edit existe $cliente; en create no --}}
<div class="row g-3">
  <div class="col-md-12 col-12">
    <label class="form-label" for="nombre">Nombre completo</label>
    <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $cliente->nombre ?? '') }}">
    @error('nombre')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="dni">DNI (8 dígitos, opcional)</label>
    <input type="text" name="dni" id="dni" class="form-control @error('dni') is-invalid @enderror" value="{{ old('dni', $cliente->dni ?? '') }}" maxlength="8">
    @error('dni')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="telefono">Teléfono (opcional)</label>
    <input type="text" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $cliente->telefono ?? '') }}">
    @error('telefono')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button type="submit" class="btn btn-primary">Guardar</button>
  <a href="{{ route('clientes.index') }}" class="btn btn-light">Cancelar</a>
</div>
