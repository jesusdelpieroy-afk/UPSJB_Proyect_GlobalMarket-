{{-- Formulario compartido por create y edit: en edit existe $pago; en create no --}}
<div class="row g-3">
  <div class="col-md-8">
    <label class="form-label" for="nombre">Nombre del método</label>
    <input type="text" name="nombre" id="nombre" maxlength="60" placeholder="Ej.: Yape, Plin, BCP Soles" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $pago->nombre ?? '') }}">
    @error('nombre')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4">
    <label class="form-label" for="orden">Orden</label>
    <input type="number" name="orden" id="orden" min="0" step="1" class="form-control @error('orden') is-invalid @enderror" value="{{ old('orden', $pago->orden ?? 0) }}">
    @error('orden')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label" for="titular">Titular (opcional)</label>
    <input type="text" name="titular" id="titular" maxlength="100" class="form-control @error('titular') is-invalid @enderror" value="{{ old('titular', $pago->titular ?? '') }}">
    @error('titular')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label" for="numero">Número de celular o de cuenta</label>
    <input type="text" name="numero" id="numero" maxlength="40" class="form-control @error('numero') is-invalid @enderror" value="{{ old('numero', $pago->numero ?? '') }}">
    @error('numero')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label" for="cci">CCI – cuenta interbancaria (opcional)</label>
    <input type="text" name="cci" id="cci" maxlength="40" class="form-control @error('cci') is-invalid @enderror" value="{{ old('cci', $pago->cci ?? '') }}">
    @error('cci')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label" for="instrucciones">Indicaciones (opcional)</label>
    <input type="text" name="instrucciones" id="instrucciones" maxlength="200" placeholder="Ej.: Pon tu nombre en el mensaje" class="form-control @error('instrucciones') is-invalid @enderror" value="{{ old('instrucciones', $pago->instrucciones ?? '') }}">
    @error('instrucciones')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
  </div>
  <div class="col-12">
    <label class="form-label" for="imagen">Foto del código QR (Yape, Plin…)</label>
    <div class="img-drop">
      <img src="{{ isset($pago) && $pago->imagenUrl() ? $pago->imagenUrl() : asset('img/logo.png') }}" alt="Vista previa" id="prev_imagen" class="{{ isset($pago) && $pago->imagenUrl() ? '' : 'is-logo' }}">
      <div>
        <input type="file" name="imagen" id="imagen" accept="image/*" class="form-control form-control-sm @error('imagen') is-invalid @enderror"
               onchange="if(this.files[0]){var i=document.getElementById('prev_imagen');i.src=URL.createObjectURL(this.files[0]);i.classList.remove('is-logo')}">
        @error('imagen')<div class="text-primary small">{{ $message }}</div>@enderror
        <div class="form-text">Sube la captura de tu QR. El cliente podrá escanearlo o ampliarlo.</div>
        @if (isset($pago) && $pago->imagen)
          <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="quitar_imagen" value="1" id="quitar_imagen"><label class="form-check-label small" for="quitar_imagen">Quitar la imagen actual</label></div>
        @endif
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="form-check form-switch">
      <input class="form-check-input" type="checkbox" role="switch" name="activo" value="1" id="activo" @checked(old('activo', $pago->activo ?? true))>
      <label class="form-check-label" for="activo">Mostrar este método a los clientes</label>
    </div>
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button type="submit" class="btn btn-primary">Guardar</button>
  <a href="{{ route('pagos.index') }}" class="btn btn-light">Cancelar</a>
</div>
