<!-- Modal -->
<div class="modal fade" id="modalFormReembolsos" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl-custom">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Nueva </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <form id="formFacturas" name="formFacturas">

                  <input type="hidden" class="form-control" id="idcc_area_inicial" readonly name="idcc_area_inicial">
          <input type="hidden" class="form-control" id="idcc_direccion_final" readonly name="idcc_direccion_final">

          <input type="hidden" id="idviatico" name="idviatico" value="">
          <input type="hidden" id="usuarioid" name="usuarioid" value="<?= $_SESSION['userData']['id_usuario'] ?>">
             <input type="hidden" id="" name="" value="">
          <input type="hidden" id="idjefedirecto" name="idjefedirecto" > 
          <input type="hidden" id="idjefedirectosuperior" name="idjefedirectosuperior" > 
          <input type="hidden" id="id_colaborador" name="id_colaborador" > 
           <input type="hidden" id="email_jefe_directo" name="email_jefe_directo" value="<?= $_SESSION['userData']['email_jefe'] ?>">
          <input class="form-control" id="fechacreacion" name="fechacreacion" type="datetime-local" readonly style="display: none;">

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
                <!-- <div class="col-6 mb-3">
                  <label for="listCentrosCosto">Centro de Costo <span class="required">*</span></label>
                  <select class="form-control" data-live-search="true" id="listCentrosCosto"  required></select>
                </div> -->

                                <div class="col-3 mb-3">
                  <label for="cc_area">CC - Área <span class="required">*</span></label>

                      <input type="text" class="form-control" id="cc_area" readonly name="cc_area" required style="font-size: 12px;">
                </div>
                      <div class="col-3 mb-3">
                  <label for="cc_direccion">CC - Dirección <span class="required">*</span></label>
                       <input type="text" class="form-control" id="cc_direccion" readonly name="cc_direccion" required style="font-size: 12px;">
                </div>



                <div class="col-3 mb-3">
                  <label class="control-label">Fecha de Salida <span class="required">*</span></label>
                  <input class="form-control" id="fecha_salida" name="fecha_salida" type="date" >
                </div>

                <div class="col-3 mb-3">
                  <label class="control-label">Fecha de Regreso <span class="required">*</span></label>
                  <input class="form-control" id="fecha_regreso" name="fecha_regreso" type="date" >
                </div>
              </div>
              <!-- <div class="row">
                <div class="col-6 mb-3">

                </div>
                <div class="col-6 mb-3">
                  <h2 class="infoDiasSeleccionados" id="infoDias"></h2>
                  <input type="hidden" id="inputDias" name="inputDias" value="1">
                </div>
              </div> -->

              <div class="row">
                <div class="col-6 mb-3">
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
                    <option value="Otros">Otros</option>

                  </select>
                </div>
                <div class="col-6 mb-3">
                  <label for="listArea">Lugar de destino <span class="required">*</span></label>
                  <input class="form-control" id="lugar_destino" name="lugar_destino" type="text"  autocomplete="off">
                </div>
              </div>
              <div class="mb-3">
                <label class="control-label">Describe las actividades que realizaste. <span class="required">*</span></label>
                <textarea class="form-control" id="txtDescripcion" name="txtDescripcion"></textarea>
              </div>
            </div>

            <!-- Columna Derecha (Tabla) -->
            <div class="col-md-6">

            <!-- Datos Bancarios -->
             <div id="divDatosBancarios">
<div class="mb-3">
  <h5 class="text-primary"><i class="fa fa-university"></i> Información Bancaria</h5>
  <p class="text-muted">Confirma tus datos bancarios. Si necesitas cambiar la cuenta o no puedes ingresar por falta de datos, comunícate con RH...</p>
</div>


            <!-- Inputs Bancarios -->
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="listBancos">Banco <span class="required">*</span></label>
                  <select class="form-control mi-select-disabled" id="listBancos"  name="listBancos" ></select>
     


  </div>
  <div class="col-md-6 mb-3">
    <label for="biaticos_nombre_titular">Nombre del titular <span class="required">*</span></label>
    <input type="text" class="form-control" id="biaticos_nombre_titular" readonly name="biaticos_nombre_titular"  value="<?= $_SESSION['userData']['nombre_1'] . ' ' . $_SESSION['userData']['apellido_paterno'] . ' ' . $_SESSION['userData']['apellido_materno'] ?>" required>
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label for="biaticos_numero_cuenta">Número de cuenta <span class="required">*</span></label>
    <input type="text" class="form-control" id="biaticos_numero_cuenta" readonly name="biaticos_numero_cuenta" maxlength="20"  autocomplete="off">
  </div>
  <div class="col-md-6 mb-3">
    <label for="biaticos_clabe_interbancaria">CLABE interbancaria <span class="required">*</span></label>
    <input type="text" class="form-control" id="biaticos_clabe_interbancaria" readonly name="biaticos_clabe_interbancaria" maxlength="18"  autocomplete="off">
  </div>
</div>
</div>


            </div>
          </div>
          <div class="row">
             <div class="col-md-12">

                          <label>Conceptos <span class="required">*</span></label>
             <table class="table table-bordered table-striped">
          <thead class="table-light">
            <tr>
              <th>Concepto</th>
              <th>XML</th>
              <th>PDF</th>
              <th>Descripción</th>
              <th>Subtotal</th>
              <th>IVA</th>
              <th>Total</th>
              <th>Comentarios</th>
              <th>Acción</th>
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

               <button type="button" id="btnAgregarFactura" class="btn btn-success mb-3">
          <i class="fa fa-plus"></i> Agregar Gasto
        </button>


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
