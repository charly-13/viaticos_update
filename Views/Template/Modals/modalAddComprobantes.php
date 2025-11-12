<div class="modal fade" id="modalFormAddComprobantes" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen-custom modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModalComprobante">Nueva Categoría</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form name="formViaticoAprobacionJefaturaSuperior" class="form-horizontal" enctype="multipart/form-data" method="POST">
          <input type="hidden" id="idconcepto" name="idconcepto">
          <input type="hidden" id="idviatico" name="idviatico">
          <input type="hidden" id="comprobado_subtotal" name="comprobado_subtotal">
          <input type="hidden" id="comprobado_iva" name="comprobado_iva">
          <input type="hidden" id="comprobado_total" name="comprobado_total">

          <div id="contenedorDias"></div>
        </form>
      </div>
      <div class="modal-footer bg-light d-flex justify-content-between align-items-center">
        <div id="resumenTotalGastos" class="fw-bold text-primary fs-5" style="color:#d16032; font-size:1.25rem;"></div>
        <div class="d-flex gap-2">
          <button class="btn btn-success" onclick="guardarComprobantes()">Guardar comprobantes</button>
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
</div>

<style>

.modal-fullscreen-custom {
  width: 100% !important;
  max-width: 100% !important;
  height: 100% !important;
  margin: 0 !important;
  padding: 0 !important;
}

.modal-fullscreen-custom .modal-content {
  height: 100% !important;
  border-radius: 0 !important;
}
</style>




