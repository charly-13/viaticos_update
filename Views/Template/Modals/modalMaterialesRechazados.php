<!-- Modal -->
<div class="modal fade" id="modalFormCorregirMateriales" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl-custom">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Corregir Materiales Rechazados </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body"> 

        <form id="formMaterialesRechazados" name="formMaterialesRechazados">
          <input type="hidden" id="idviatico" name="idviatico" value="">
          <input type="hidden" id="usuarioid" name="usuarioid" value="<?= $_SESSION['userData']['id_usuario'] ?>">

                         <input type="hidden" class="form-control" id="idcc_area_inicial" readonly name="idcc_area_inicial" value="<?= $_SESSION['userData']['id_ccarea'] ?>">
          <input type="hidden" class="form-control" id="idcc_direccion_final" readonly name="idcc_direccion_final" value="<?= $_SESSION['userData']['id_ccarea'] ?>">




          <input type="hidden" id="idjefedirecto" name="idjefedirecto" value="<?= $_SESSION['userData']['id_colaborador_jefe'] ?>"> 
          <input type="hidden" id="idjefedirectosuperior" name="idjefedirectosuperior" value="<?= $_SESSION['userData']['id_colaborador_jefe_superior'] ?>"> 
          <input type="hidden" id="id_colaborador" name="id_colaborador" > 
           <input type="hidden" id="email_jefe_directo" name="email_jefe_directo" value="<?= $_SESSION['userData']['email_jefe'] ?>">
            <input type="hidden" id="email_jefe_directo_superior" name="email_jefe_directo_superior" value="<?= $_SESSION['userData']['email_jefe_superior'] ?>">
          <input class="form-control" id="fechacreacion" name="fechacreacion" type="datetime-local" readonly style="display: none;">
          <input type="hidden" id="codigo_solicitud" name="codigo_solicitud">

          <div class="row">
            <!-- Columna Izquierda -->
            <div class="col-md-6">
 
             <div class="row">
                <div class="col-6 mb-3">
                  <label class="control-label">Nombre del Colaborador <span class="required">*</span></label>
                  <input class="form-control" id="nombreusuario" name="nombreusuario" type="text" required
                    value="<?= $_SESSION['userData']['nombre_1'] . ' ' . $_SESSION['userData']['apellido_paterno'] . ' ' . $_SESSION['userData']['apellido_materno'] ?>"
                    readonly>
                </div>
                <div class="col-6 mb-3">
                  <label for="listArea">Departamento <span class="required">*</span></label>
                  <select class="form-control" data-live-search="true" id="listArea" name="listArea"></select>
                </div>
              </div> 


           <div class="row">

                               <div class="col-3 mb-3">
                  <label for="cc_area">CC - Área <span class="required">*</span></label>

                      <input type="text" class="form-control" id="cc_area" readonly name="cc_area" required style="font-size: 12px;" value="<?= $_SESSION['userData']['numero_area_centro_costos'] . ' -  ' . $_SESSION['userData']['nombre_area_centro_costos']  ?>">
                </div>
                      <div class="col-3 mb-3">
                  <label for="cc_direccion">CC - Dirección <span class="required">*</span></label>
                       <input type="text" class="form-control" id="cc_direccion" readonly name="cc_direccion" required style="font-size: 12px;" value="<?= $_SESSION['userData']['nombre_direccion_centro_costo']   ?>">
                </div>

                         <div class="col-6 mb-3">
                  <label for="listArea">Lugar de Compra <span class="required">*</span></label>
                  <input class="form-control" id="lugar_compra" name="lugar_compra" type="text"  autocomplete="off">
                </div>


 
              </div> 

              <div class="row">
                  <div class="col-12 mb-3">
                   <label for="motivo">Motivo<span class="required">*</span></label>
                  <select class="form-control" data-live-search="true" id="motivo" name="motivo">
                  <option value="0">--Selecciona--</option>
                        <option value="Capacitación">Capacitación</option>
                    <option value="Entrega de vehículos a cliente">Entrega de vehículos a cliente</option>
                    <option value="Revisión técnica en sitio">Revisión técnica en sitio</option>
                    <option value="Atención a garantía fuera de sede">Atención a garantía fuera de sede</option>
                    <option value="Participación en ferias o exposiciones automotrices">Participación en ferias o exposiciones automotrices</option>
                    <option value="Supervisión de sucursales o talleres">Supervisión de sucursales o talleres</option>
                    <option value="Negociaciones o visitas con proveedores">Negociaciones o visitas con proveedores</option>
                    <option value="Revisión o auditoría de flotilla">Revisión o auditoría de flotilla</option>
                    <option value="Soporte a ventas en otras sucursales">Soporte a ventas en otras sucursales</option>
                    <option value="Recolección o traslado de unidades">Recolección o traslado de unidades</option>
                    <option value="Visita a clientes corporativos">Visita a clientes corporativos</option>
                    <option value="Pruebas de manejo o evaluación de unidades">Pruebas de manejo o evaluación de unidades</option>
                    <option value="Trámites administrativos o legales fuera de la ciudad">Trámites administrativos o legales fuera de la ciudad</option>
                    <option value="Revisión de instalaciones (logística o seguridad)">Revisión de instalaciones (logística o seguridad)</option>
                  </select>
                </div>
                </div>


             <div class="row">
                <div class="col-6 mb-3">

                </div>
                <div class="col-6 mb-3">
                  <h2 class="infoDiasSeleccionados" id="infoDias"></h2>
                  <input type="hidden" id="inputDias" name="inputDias" value="1">
                </div>
              </div> 
            </div>

            <!-- Columna Derecha (Tabla) -->
            <div class="col-md-6">

       <div class="mb-3">
                <label class="control-label">Motivo / Descripción de la solicitud. <span class="required">*</span></label>
                <textarea class="form-control" id="txtDescripcion" name="txtDescripcion"></textarea>
              </div> 

            </div>
          </div>
          <div class="row">
             <div class="col-md-12">

 

<div class="card shadow-sm border-0 mb-3">
  <div class="card-header bg-light fw-bold">
    Conceptos
    <span class="required text-danger">*</span>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table id="tablaMteriales" class="table table-sm align-middle" style="min-width:1080px;">
        <thead class="table-light">
          <tr>
            <th style="width:90px;">Cant.</th>
            <th style="width:160px;">Unidad</th>
            <th>Descripción</th>
            <th style="width:180px;">Precio estimado (MXN)</th>
            <th style="width:220px;">Proveedor sugerido</th>
            <th style="width:140px;">Motivo Rechazo</th>
            <th style="width:140px;">Cotización</th>
            <th style="width:140px;">Total línea</th>
            <th style="width:70px;"></th>
          </tr>
        </thead>
        <tbody></tbody>
        <tfoot>
          <tr>
            <td colspan="7" class="text-end fw-bold fs-6">Total general:</td>
            <td id="ftTotal" class="fw-bold fs-6 money">$0.00</td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- <div class="card-footer text-end">
    <button type="button" id="btnAgregarMaterial" class="btn btn-success">
      <i class="fa fa-plus"></i> Agregar fila
    </button>
  </div> -->
</div>





                            <!-- Botones centrados en 6 columnas cada uno -->
              <div class="row text-center">
                <div class="col-6">
                     <button class="btn btn-danger w-100" type="button" data-dismiss="modal">
                    <i class="fa fa-fw fa-lg fa-times-circle"></i>
                    Cancelar
                  </button>
                </div>
                <div class="col-6">
       

                          <button id="btnActionForm" class="btn btn-primary w-100" type="submit">
                    <i class="fa fa-fw fa-lg fas fa-paper-plane"></i>
                    <span id="btnText">Solicitar</span>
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
