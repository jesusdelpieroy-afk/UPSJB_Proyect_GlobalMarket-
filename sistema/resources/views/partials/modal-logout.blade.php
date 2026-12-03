<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content gm-modal">
      <div class="modal-body text-center p-4">
        <i class="bi bi-box-arrow-right text-primary" style="font-size:2.2rem"></i>
        <h2 class="h5 fw-bold mt-2" id="logoutTitle">¿Cerrar sesión?</h2>
        <p class="text-secondary small">Tendrás que ingresar de nuevo para administrar la tienda.</p>
        <form method="POST" action="{{ route('logout') }}" class="d-grid gap-2">
          @csrf
          <button type="submit" class="btn btn-primary">Sí, cerrar sesión</button>
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
        </form>
      </div>
    </div>
  </div>
</div>
