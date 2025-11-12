<div class="modal fade" id="modalVuelohotel" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl-custom modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formViaticos"></form>
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Solicitud</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
   <div class="modal-body">


          <input type="hidden" id="idviatico" name="idviatico" value="">
          <input type="hidden" id="usuarioid" name="usuarioid" value="<?= $_SESSION['userData']['id_usuario'] ?>">

 
          <input type="hidden" id="id_ccarea" name="id_ccarea" value="<?= $_SESSION['userData']['id_ccarea'] ?>">
                   <input type="hidden" id="id_ccdireccion" name="id_ccdireccion" value="<?= $_SESSION['userData']['id_ccdireccion'] ?>">


             <!-- <input type="hidden" id="" name="" value=""> -->
          <input type="hidden" id="idjefedirecto" name="idjefedirecto" > 
          <input type="hidden" id="idjefedirectosuperior" name="idjefedirectosuperior" > 
          <input type="hidden" id="id_colaborador" name="id_colaborador" > 
           <input type="hidden" id="email_jefe_directo" name="email_jefe_directo" value="<?= $_SESSION['userData']['email_jefe'] ?>">
          <input class="form-control" id="fechacreacion" name="fechacreacion" type="datetime-local" readonly style="display: none;">

          <div class="row">
            <!-- Columna Izquierda -->
            <div class="col-md-5">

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
           
                   <select class="form-control selectpicker" data-live-search="true" id="listCentrosCosto"  name="listCentrosCosto" ></select>
                </div> -->



                                <div class="col-3 mb-3">
                  <label for="cc_area">CC - Área <span class="required">*</span></label>

                      <input type="text" class="form-control" id="cc_area" readonly name="cc_area" required style="font-size: 12px;" value="<?= $_SESSION['userData']['numero_area_centro_costos'] . ' -  ' . $_SESSION['userData']['nombre_area_centro_costos']  ?>">
                </div>
                      <div class="col-3 mb-3">
                  <label for="cc_direccion">CC - Dirección <span class="required">*</span></label>
                       <input type="text" class="form-control" id="cc_direccion" readonly name="cc_direccion" required style="font-size: 12px;" value="<?= $_SESSION['userData']['nombre_direccion_centro_costo']   ?>">
                </div>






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
                <!-- <div class="col-3 mb-3">
                  <label class="control-label">Fecha de Salida <span class="required">*</span></label>
                  <input class="form-control" id="fecha_salida" name="fecha_salida" type="date" required>
                </div>

                <div class="col-3 mb-3">
                  <label class="control-label">Fecha de Regreso <span class="required">*</span></label>
                  <input class="form-control" id="fecha_regreso" name="fecha_regreso" type="date" required>
                </div> -->
              </div>


              <div class="mb-3">
                <label class="control-label">Ingresa la descripción de las actividades a realizar. <span class="required">*</span></label>
                <textarea class="form-control" id="txtDescripcion" name="txtDescripcion"></textarea>
              </div>
            </div>

            <!-- Columna Derecha (Tabla) -->
            <div class="col-md-7">


  
    <label class="form-label">
      <strong><i class="fa fa-tasks text-primary me-1"></i> ¿Qué necesitas incluir?</strong>
    </label>
    <!-- <div class="d-flex flex-wrap gap-2">
      <div class="form-check form-check-inline">
        <input class="form-check-input tipo-solicitud" type="radio" name="tipo" value="vuelo">
        <label class="form-check-label">
          <i class="fa fa-plane text-info me-1"></i> Solo Vuelo
        </label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input tipo-solicitud" type="radio" name="tipo" value="hotel">
        <label class="form-check-label">
          <i class="fa fa-hotel text-success me-1"></i> Solo Hotel
        </label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input tipo-solicitud" type="radio" name="tipo" value="ambos">
        <label class="form-check-label">
          <i class="fa fa-suitcase-rolling text-warning me-1"></i> Vuelo + Hotel
        </label>
      </div>
    </div> -->

    <div class="d-flex flex-wrap gap-2 tipo-solicitud-group">
  <div class="form-check form-check-inline">
    <input class="form-check-input tipo-solicitud" type="radio" name="tipo" value="vuelo" id="tipoVuelos">
    <label class="form-check-label" for="tipoVuelos">
      <i class="fa fa-plane icono-opcion text-info me-2"></i> Solo Vuelo
    </label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input tipo-solicitud" type="radio" name="tipo" value="hotel" id="tipoHotel">
    <label class="form-check-label" for="tipoHotel">
      <i class="fa fa-hotel icono-opcion text-success me-2"></i> Solo Hotel
    </label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input tipo-solicitud" type="radio" name="tipo" value="ambos" id="tipoAmbos">
    <label class="form-check-label" for="tipoAmbos">
      <i class="fa fa-suitcase-rolling icono-opcion text-warning me-2"></i> Vuelo + Hotel
    </label>
  </div>
</div>

 

    <!-- Nacional o internacional -->
        <div id="seccionAmbito" class="d-none">
          <label class="form-label"><strong>¿Viaje nacional o internacional?</strong></label>
          <select id="ambitoViaje" class="form-select form-control">
            <option value="">-- Selecciona --</option>
            <option value="nacional">Nacional</option>
            <option value="internacional">Internacional</option>
          </select>
        </div>

<div class="row d-none" id="seccionDocumentosInternacional">
  
  <!-- Acta de nacimiento -->
  <div class="col-md-6">
    <label class="form-label"><strong>Visa</strong></label>
    <!-- <input type="file" class="form-control" id="actaNacimiento" name="actaNacimiento" accept=".pdf"> -->
         <input type="file" class="form-control" id="visa" name="visa" accept=".pdf">
  </div>

  <!-- Pasaporte -->
  <div class="col-md-6">
    <label class="form-label"><strong>Pasaporte</strong></label>
    <input type="file" class="form-control" id="passaporte" name="passaporte" accept=".pdf">
  </div>

</div>

<!-- <div class="row d-none" id="seccionDocumentosInternacional" accept=".pdf">
  
  <div class="col-md-12">
    <label class="form-label"><strong>Visa</strong></label>
    <input type="file" class="form-control" id="visa" name="visa" accept=".pdf">
  </div>

</div> -->





                <!-- Tipo de vuelo -->
        <div id="seccionVueloTipo" class=" d-none">
          <label class="form-label"><strong>Tipo de vuelo</strong></label>
          <select id="tipoVuelo" class="form-select form-control">
            <option value="">-- Selecciona --</option>
            <option value="redondo">Vuelo redondo</option>
             <option value="sencillo">Sencillo</option>
            <option value="tramos">Múlti destino</option>
          </select>
        </div>

        <!-- Tramos -->
        <div id="contenedorTramosVuelo" class="d-none">
          <br>
          <h6><i class="bi bi-geo-alt"></i> <span id="tituloOpcion">Itinerario de Vuelo</span> </h6>
          <div id="tramosVuelo"></div>
          <button class="btn btn-primary btn-sm mt-2" id="btnVuelo" onclick="validarCamposTramoVuelo();">
            <i class="bi bi-plus-circle-dotted"></i> Agregar Destino
          </button>

             <button class="btn btn-primary btn-sm mt-2" id="btnHotelSimple" onclick="validarCamposHotel()">
            <i class="bi bi-plus-circle-dotted"></i> Agregar Hotel
          </button>
        </div>
              <br><br>
       
              <!-- Botones centrados en 6 columnas cada uno -->
              <!-- <div class="row text-center">
                <div class="col-6">
                  <button id="btnActionForm" class="btn btn-primary w-100" type="submit">
                    <i class="fa fa-fw fa-lg fas fa-paper-plane"></i>
                    <span id="btnText">Solicitar</span>
                  </button>
                </div>
                <div class="col-6">
                  <button class="btn btn-danger w-100" type="button" data-dismiss="modal">
                    <i class="fa fa-fw fa-lg fa-times-circle"></i>
                    Cerrar
                  </button>
                </div>
              </div> -->

            </div>
          </div>
     
      </div>
      <div class="modal-footer">
          <button class="btn btn-danger" type="button" data-dismiss="modal"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cerrar</button>
        <button type="button" id="btnActionForm" class="btn btn-success" onclick="enviarSolicitudViaticos()">Enviar Solicitud</button>
      </div>
    </div>
     </form>
  </div>
</div>