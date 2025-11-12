<!-- Modal -->
<div class="modal fade" id="modalsolicitarComprobantes" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Solicitud de Comprobantes</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

          <!-- FORM DEVOLUCIÓN -->
          <form id="form-comprobantes" class=" border rounded p-3 mb-3 bg-white">
            <!-- <h6 class="form-title mb-3"><i class="fas fa-hand-holding-usd me-1"></i> Enviar Solicitud</h6> -->

                      <div class="mb-3">
              <label class="form-label">Ingrese un comentario solicitando al usuario la carga de los comprobantes faltantes. Este mensaje será enviado por correo electrónico.</label>
                    <input type="hidden"  class="form-control"   name="idviatico" id="idviatico" readonly> 
      <input type="hidden"  class="form-control"   name="emailSolicitante" id="emailSolicitante" readonly> 
              <textarea name="txtTexto" id="txtTexto" rows="4" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-2"><i class="fas fa-envelope me-1"></i> Enviar correo</button>
          </form>



     
      </div>
    </div>
  </div>
</div>

