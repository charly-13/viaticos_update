<!-- Modal -->
<div class="modal fade" id="modalGestionConciliacion" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Nuevo Centro de Costo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

 <!-- Selector -->
<div class="mb-4 text-center">
  <label class="form-label form-title d-block mb-3">
    <i class="fas fa-list"></i> Selecciona una acción:
  </label>
  <div class="d-flex justify-content-center gap-4 flex-wrap">

    <!-- Card: Devolver -->
    <div class="card shadow-sm text-center" id="card-reembolso" style="width: 12rem;">
      <div class="card-body">
        <input class="form-check-input d-none" type="radio" name="accion" id="devolver" onclick="toggleForms('reembolso')">
        <label class="form-check-label d-block cursor-pointer" for="devolver">
          <i class="fas fa-undo-alt fa-2x mb-2 text-warning"></i><br>
          <strong>Reembolso</strong>
        </label>
      </div>
    </div>

    <!-- Card: Solicitar -->
    <div class="card shadow-sm text-center" id="card-devolucion" style="width: 12rem;">
      <div class="card-body">
        <input class="form-check-input d-none" type="radio" name="accion" id="solicitar" onclick="toggleForms('devolucion')">
        <label class="form-check-label d-block cursor-pointer" for="solicitar">
          <i class="fas fa-hand-holding-usd fa-2x mb-2 text-success"></i><br>
          <strong>Devolución</strong>
        </label>
      </div>
    </div>

    <!-- Card: Conciliar -->
   <div class="card shadow-sm text-center" id="card-conciliar" style="width: 12rem;">
      <div class="card-body">
        <input class="form-check-input d-none" type="radio" name="accion" id="conciliar" onclick="toggleForms('conciliar')">
        <label class="form-check-label d-block cursor-pointer" for="conciliar">
          <i class="fas fa-balance-scale fa-2x mb-2 text-primary"></i><br>
          <strong>Conciliar</strong>
        </label>
      </div>
    </div>

  </div>
</div>


          <!-- FORM REEMBOLSO -->
          <form id="form-reembolso" class="form-section-conciliacion border rounded p-3 mb-3 bg-white">
            <h6 class="form-title mb-3"><i class="fas fa-undo-alt me-1"></i> Formulario de Reembolso</h6>
            <div class="mb-3">
              <label class="form-label">Cantidad a devolver</label>
                <input type="hidden" class="form-control" value="" name="idviaticorembolso" id="idviaticorembolso" readonly>
                 <input type="hidden" class="form-control" value="" name="montoDevolucionCrudoReembolso" id="montoDevolucionCrudoReembolso" readonly>
                  <input type="hidden" class="form-control" value="" name="emailReembolso" id="emailReembolso" readonly>
              <input type="text" class="form-control" value=""  name="montoReembolso" id="montoReembolso" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">Comentarios</label>
              <textarea class="form-control" name="comentarios" rows="3" placeholder="Escribe tus comentarios..."></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label"> Adjuntar Comprobante (PDF o imagen)</label>
              <input type="file" name="comprobante" class="form-control" accept=".pdf,image/*">
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-2"><i class="fas fa-paper-plane me-1"></i> Enviar Reembolso</button>
          </form>

          <!-- FORM DEVOLUCIÓN -->
          <form id="form-devolucion" class="form-section-conciliacion border rounded p-3 mb-3 bg-white">
            <h6 class="form-title mb-3"><i class="fas fa-hand-holding-usd me-1"></i> Enviar Solicitud</h6>
                 <div class="mb-3">
              <label class="form-label">Cantidad a Solicitar</label>
              <input type="text" class="form-control" value=""  name="montoDevolucion" id="montoDevolucion" readonly>
              <input type="hidden" class="form-control" value=""  name="montoDevolucionCrudo" id="montoDevolucionCrudo" readonly>
              <input type="hidden" class="form-control" value="" name="idviaticoDevolucion" id="idviaticoDevolucion" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">Correo del solicitante</label>
              <input type="email"  class="form-control"  required name="emailSolicitante" id="emailSolicitante" readonly>
            </div>
                      <div class="mb-3">
              <label class="form-label">Ingresa un comentario para solicitar la devolución (se enviará por correo).</label>
              <!-- <input type="email"  class="form-control"  required name="emailSolicitante" id="emailSolicitante" readonly> -->
              <textarea name="txtTexto" id="txtTexto" rows="4" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-2"><i class="fas fa-envelope me-1"></i> Enviar Solicitud</button>
          </form>

          <!-- FORM CONCILIAR -->
       <form id="form-conciliar" class="form-section-conciliacion border rounded p-3 mb-3 bg-white">
  <input type="hidden" class="form-control" value="" name="idviatico" id="idviatico" readonly>
  
  <h6 class="form-title mb-3">
    <i class="fas fa-balance-scale me-1"></i> Conciliar Solicitud
  </h6>

  <!-- Nota visible -->
  <div class="alert alert-warning small d-flex align-items-start" role="alert">
    <i class="fas fa-exclamation-circle me-2 mt-1"></i>
    <div>
      <span style="font-size: 14px!important;"> Al conciliar esta solicitud, confirmo que estoy consciente del ajuste de viáticos y acepto los saldos resultantes (ya sea reembolso o devolución).</span>
    </div>
  </div>

  <button type="submit" class="btn btn-primary w-100 mt-2">
    <i class="fas fa-check-circle me-1"></i> Conciliar
  </button>
</form>

     
      </div>
    </div>
  </div>
</div>

