{{-- Formulario compartido por create y edit: en edit existe $producto; en create no --}}
<div class="row g-3">
  <div class="col-md-6 col-12">
    <label class="form-label" for="categoria_id">Categoría</label>
    <select name="categoria_id" id="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror"><option value="">Elige…</option>@foreach ($categorias as $op)<option value="{{ $op->id }}" @selected(old('categoria_id', $producto->categoria_id ?? '') == $op->id)>{{ $op->nombre }}</option>@endforeach</select>
    @error('categoria_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $producto->nombre ?? '') }}">
    @error('nombre')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="precio">Precio</label>
    <input type="number" name="precio" id="precio" class="form-control @error('precio') is-invalid @enderror" value="{{ old('precio', $producto->precio ?? '') }}" step="0.01" min="0">
    @error('precio')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="stock">Stock (unidades)</label>
    <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $producto->stock ?? 10) }}" step="1" min="0">
    @error('stock')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    <div class="form-text">Con 0 aparece como agotado.</div>
  </div>
  <div class="col-md-12 col-12">
    <label class="form-label" for="descripcion">Descripción</label>
    <textarea name="descripcion" id="descripcion" rows="2" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
    @error('descripcion')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-12 col-12">
    <label class="form-label" for="imagen">Foto del producto</label>
    <div class="img-drop"><img src="{{ isset($producto) && $producto->imagenUrl() ? $producto->imagenUrl() : asset('img/logo.png') }}" alt="Vista previa" id="prev_imagen"><div><input type="file" name="imagen" id="imagen" accept="image/*" class="form-control form-control-sm @error('imagen') is-invalid @enderror" onchange="if(this.files[0])document.getElementById('prev_imagen').src=URL.createObjectURL(this.files[0])"><div class="form-text">Se verá en 3D en la tienda. Funciona mejor con fotos nítidas y fondo limpio.</div></div></div>
    @error('imagen')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button type="submit" class="btn btn-primary">Guardar</button>
  <a href="{{ route('productos.index') }}" class="btn btn-light">Cancelar</a>
</div>
