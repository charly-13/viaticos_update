<!-- Modal -->
<div class="modal fade" id="modalFormComprobantesPosventaRechazados" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl-custom">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Nueva </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <form id="formComprobacion" name="formComprobacion">
          <input type="hidden" id="idviatico" name="idviatico" value="">
            <input type="hidden" id="codigo_solicitud" name="codigo_solicitud" value="">
          <input type="hidden" id="usuarioid" name="usuarioid" value="<?= $_SESSION['userData']['id_usuario'] ?>">

                         <input type="hidden" class="form-control" id="idcc_area_inicial" readonly name="idcc_area_inicial" value="<?= $_SESSION['userData']['id_ccarea'] ?>">
          <input type="hidden" class="form-control" id="idcc_direccion_final" readonly name="idcc_direccion_final" value="<?= $_SESSION['userData']['id_ccarea'] ?>">



             <input type="hidden" id="" name="" value="">
          <input type="hidden" id="idjefedirecto" name="idjefedirecto" > 
          <input type="hidden" id="idjefedirectosuperior" name="idjefedirectosuperior" > 
          <input type="hidden" id="id_colaborador" name="id_colaborador" > 
           <input type="hidden" id="email_jefe_directo" name="email_jefe_directo" value="<?= $_SESSION['userData']['email_jefe'] ?>">
          <input class="form-control" id="fechacreacion" name="fechacreacion" type="datetime-local" readonly style="display: none;">

          <div class="row">
             <div class="col-md-12">

            <label>Conceptos <span class="required">*</span></label>


            <p class="text-muted mb-2">
  <i class="fas fa-info-circle text-primary me-1"></i>
  Carga correctamente los archivos <strong>XML</strong> y <strong>tickets/PDF</strong> de acuerdo con el <strong>concepto registrado</strong>.
</p>



             <table class="table table-bordered table-striped">
   <thead class="table-light">
  <tr>
    <th>Concepto</th>
    <th>XML</th>
    <th>PDF/TICKET</th>
    <th>Descripción</th>
    <th>Subtotal</th>
    <th>IVA</th>
    <th>Total</th>
    <th>Proveedor</th>
    <th>Motivo Rechazo</th>

  </tr>
</thead>
          <tbody id="tabla-facturas">
            <!-- Fila inicial -->
          </tbody>
          <tfoot>
            <tr>
              <td colspan="4" class="text-end fw-bold">Total General:</td>
              <td><input type="text" id="sumSubtotal" class="form-control" readonly></td>
              <td><input type="text" id="sumIva" class="form-control" readonly></td>
              <td><input type="text" id="sumTotal" class="form-control" readonly></td>
              <td colspan="2"></td>
            </tr>
          </tfoot>
        </table>

                            <!-- Botones centrados en 6 columnas cada uno -->
              <div class="row text-center">
                <div class="col-6">
                     <button class="btn btn-danger w-100" type="button" data-dismiss="modal">
                    <i class="fa fa-fw fa-lg fa-times-circle"></i>
                    Cancelar
                  </button>
                </div>
                <div class="col-6">
       

                          <button id="btnActionForm" class="btn btn-primary w-100" type="button" onclick="actualizarComprobantes()">
                    <i class="fa fa-fw fa-lg fas fa-paper-plane"></i>
                    <span id="btnText">Guardar</span>
                  </button>
                </div>
              </div>

             </div>

          </div>
        </form>
      </div>
    </div>
  </div>
</div>



Ayudame a crear una leyenda que diga, carga correctamente los xml  tickets de acuerdo al concepto registrado. 