{{-- Mensajes flash que envían store(), update() y destroy() --}}
@if (session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" data-autohide>
    <i class="bi bi-check-circle me-1"></i>{{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
  </div>
@endif
@if (session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
    <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
  </div>
@endif
@if ($errors->any())
  <div class="alert alert-danger border-0 shadow-sm" role="alert">
    <i class="bi bi-exclamation-triangle me-1"></i>Revisa los campos marcados en rojo.
  </div>
@endif
