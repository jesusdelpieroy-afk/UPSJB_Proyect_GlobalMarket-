{{-- Formulario compartido por create y edit: en edit existe $promocion; en create no --}}
<div class="row g-3">
  <div class="col-md-8 col-12">
    <label class="form-label" for="titulo">Título</label>
    <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo', $promocion->titulo ?? '') }}" placeholder="Ej. Semana del hogar">
    @error('titulo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-4 col-12">
    <label class="form-label" for="porcentaje">Descuento (%)</label>
    <input type="number" name="porcentaje" id="porcentaje" class="form-control @error('porcentaje') is-invalid @enderror" value="{{ old('porcentaje', $promocion->porcentaje ?? '') }}" step="1" min="1" max="90">
    @error('porcentaje')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-12 col-12">
    <label class="form-label" for="descripcion">Descripción</label>
    <textarea name="descripcion" id="descripcion" rows="2" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $promocion->descripcion ?? '') }}</textarea>
    @error('descripcion')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-4 col-12">
    <label class="form-label" for="aplica_todos">Se aplica a</label>
    <select name="aplica_todos" id="aplica_todos" class="form-select @error('aplica_todos') is-invalid @enderror"><option value="1" @selected((string) old('aplica_todos', isset($promocion) ? (int) $promocion->aplica_todos : '1') === '1')>Todos los productos</option><option value="0" @selected((string) old('aplica_todos', isset($promocion) ? (int) $promocion->aplica_todos : '1') === '0')>Solo productos elegidos</option></select>
    @error('aplica_todos')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-4 col-12">
    <label class="form-label" for="vence">Válida hasta (opcional)</label>
    <input type="date" name="vence" id="vence" class="form-control @error('vence') is-invalid @enderror" value="{{ old('vence', ($promocion->vence ?? null)?->format('Y-m-d')) }}">
    @error('vence')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-4 col-12">
    <label class="form-label" for="activa">Estado</label>
    <select name="activa" id="activa" class="form-select @error('activa') is-invalid @enderror"><option value="1" @selected((string) old('activa', isset($promocion) ? (int) $promocion->activa : '1') === '1')>Activa</option><option value="0" @selected((string) old('activa', isset($promocion) ? (int) $promocion->activa : '1') === '0')>Pausada</option></select>
    @error('activa')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-12 col-12">
    <label class="form-label" for="productos">Productos con descuento (si eligió «solo productos elegidos»)</label>
    <div class="check-list">@forelse ($productos as $op)<label class="form-check"><input class="form-check-input" type="checkbox" name="productos[]" value="{{ $op->id }}" @checked(in_array($op->id, old('productos', isset($promocion) ? $promocion->productos->pluck('id')->all() : [])))> <span class="form-check-label">{{ $op->nombre }}</span></label>@empty<small class="text-secondary">Primero agrega productos.</small>@endforelse</div>
    @error('productos')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-12 col-12">
    <label class="form-label" for="imagen">Imagen (opcional)</label>
    <div class="img-drop"><img src="{{ isset($promocion) && $promocion->imagenUrl() ? $promocion->imagenUrl() : asset('img/logo.png') }}" alt="Vista previa" id="prev_imagen"><div><input type="file" name="imagen" id="imagen" accept="image/*" class="form-control form-control-sm @error('imagen') is-invalid @enderror" onchange="if(this.files[0])document.getElementById('prev_imagen').src=URL.createObjectURL(this.files[0])"></div></div>
    @error('imagen')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button type="submit" class="btn btn-primary">Guardar</button>
  <a href="{{ route('promociones.index') }}" class="btn btn-light">Cancelar</a>
</div>
