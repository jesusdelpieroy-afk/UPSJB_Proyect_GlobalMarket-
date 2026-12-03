{{-- Formulario compartido por create y edit: en edit existe $usuario; en create no --}}
<div class="row g-3">
  <div class="col-md-6 col-12">
    <label class="form-label" for="name">Nombre</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $usuario->name ?? '') }}">
    @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="email">Correo electrónico</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $usuario->email ?? '') }}">
    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="telefono">Teléfono (opcional)</label>
    <input type="text" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $usuario->telefono ?? '') }}">
    @error('telefono')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="rol_id">Rol</label>
    <select name="rol_id" id="rol_id" class="form-select @error('rol_id') is-invalid @enderror"><option value="">Elige…</option>@foreach ($roles as $op)<option value="{{ $op->id }}" @selected(old('rol_id', $usuario->rol_id ?? '') == $op->id)>{{ $op->nombre }}</option>@endforeach</select>
    @error('rol_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="password">Contraseña</label>
    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    <div class="form-text">Mínimo 6 caracteres. Al editar, vacía = no cambia.</div>
  </div>
  <div class="col-md-6 col-12">
    <label class="form-label" for="password_confirmation">Confirmar contraseña</label>
    {{-- Sin value: la contraseña guardada está encriptada y nunca se vuelve a mostrar --}}
    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button type="submit" class="btn btn-primary">Guardar</button>
  <a href="{{ route('usuarios.index') }}" class="btn btn-light">Cancelar</a>
</div>
