<!-- Modal -->
<div class="modal fade" id="modalDetalleSolicitudPosventa" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header headerUpdate">
        <h5 class="modal-title" id="titleModal">Nueva </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

      <form id="formDetalleMaterial" autocomplete="off">
  <!-- Enlaza el detalle con la fila/concepto -->
  <input type="hidden" name="idmaterial_detalle" id="idmaterial_detalle" value="">
  <input type="hidden" name="row_index_detalle" id="row_index_detalle" value="">


  <!-- ¿Quién será el responsable de este material? -->
  <div class="form-group">
    <label for="responsable_material" class="font-weight-semibold">
      <i class="fa fa-user-tie mr-1"></i> ¿Quién será el responsable de este material?
    </label>
<select class="form-control" id="responsable_material" name="responsable_material" required>
  <option value="" selected disabled>Cargando responsables…</option>
</select>
  </div>

  <!-- Unidades asignadas al responsable (se muestra solo si tiene asignación) -->
<div id="grupoUnidades" class="form-group d-none">
  <label for="unidad_asignada">
    <i class="fa fa-car mr-1"></i> Unidad asignada al responsable
  </label>
  <select class="form-control" id="unidad_asignada" name="unidad_asignada">
    <option value="" selected disabled>Cargando unidades…</option>
  </select>
  <small id="unidadesHelp" class="form-text text-muted d-none"></small>
</div>

      <div id="divUnidadOtro"  class="form-group d-none">
    <label for="unidad_otro">
      <i class="fa fa-tag mr-1"></i> VIN  (OTRO)
    </label>
    <input type="text" class="form-control" id="unidad_otro" name="unidad_otro" placeholder="Ej. 1HGCM82633A004352">
  </div>



  

  <!-- ¿Cliente o Proyecto? -->
  <div class="form-group mb-2">
    <label class="d-block font-weight-semibold mb-2">
      <i class="fa fa-clipboard-list mr-1"></i> ¿El material se ocupa para un cliente o para un proyecto?
    </label>

    <div class="custom-control custom-radio custom-control-inline">
      <input type="radio" id="destino_cliente" name="destino_material" value="cliente" class="custom-control-input">
      <label class="custom-control-label" for="destino_cliente">
        <i class="fa fa-user mr-1"></i> Cliente
      </label>
    </div>

    <div class="custom-control custom-radio custom-control-inline">
      <input type="radio" id="destino_proyecto" name="destino_material" value="proyecto" class="custom-control-input">
      <label class="custom-control-label" for="destino_proyecto">
        <i class="fa fa-project-diagram mr-1"></i> Proyecto
      </label>
    </div>
  </div>

  <!-- Campo visible cuando se elige PROYECTO -->
  <div id="grupoProyecto" class="form-group d-none">
    <label for="nombre_proyecto">
      <i class="fa fa-tag mr-1"></i> Nombre del proyecto
    </label>
    <input type="text" class="form-control" id="nombre_proyecto" name="nombre_proyecto" placeholder="Ej. Implementación POSVENTA 2025">
  </div>

  <!-- Campo visible cuando se elige CLIENTE -->
  <div id="grupoCliente" class="form-group d-none"> 
    <label for="cliente_asignado">
      <i class="fa fa-building mr-1"></i> Cliente
    </label>
     <input type="text" class="form-control" id="cliente_asignado" name="cliente_asignado" placeholder="Ej. BIMBO">
        <!-- <select class="form-control" id="cliente_asignado" name="cliente_asignado"> -->

    <!-- <select class="form-control" id="cliente_asignado" name="cliente_asignado">
      <option value="" selected disabled>Selecciona un cliente…</option>
      Catálogo de ejemplo (ajústalo a tu BD) 
      <option value="Bimbo">Bimbo</option>
      <option value="Barcel">Barcel</option>
      <option value="Coca-Cola">Coca-Cola</option>
      <option value="OXXO">OXXO</option>
      <option value="Walmart">Walmart</option>
      <option value="Soriana">Soriana</option>
      <option value="HEB">HEB</option>
    </select> -->
  </div>

    <div class="form-group">
    <label for="tipo_producto">
      <i class="fa fa-building mr-1"></i> (selecciona si es un activo o un insumo)
    </label>
     
    <select class="form-control" id="tipo_producto" name="tipo_producto">
      <option value="" selected>-- Selecciona --</option>
      <option value="Insumo">Insumo</option>
      <option value="Activo">Activo</option>
    </select>
  </div>




    <div  class="form-group">
    <label for="vin_trabajado">
      <i class="fa fa-tag mr-1"></i> VIN trabajado
    </label>
    <input type="text" class="form-control" id="vin_trabajado" name="vin_trabajado" placeholder="Ej. 1HGCM82633A004352">
  </div>

  <hr class="mt-3 mb-3">

  <div class="d-flex justify-content-end">
    <button type="button" class="btn btn-light mr-2" data-dismiss="modal">
      <i class="fa fa-times mr-1"></i> Cerrar
    </button>
    <button type="submit" class="btn btn-primary">
      <i class="fa fa-save mr-1"></i> Guardar detalle
    </button>
  </div>
</form>


      </div>
    </div>
  </div>
</div>


