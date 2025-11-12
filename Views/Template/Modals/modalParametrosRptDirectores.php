<!-- Modal -->
<div class="modal fade" id="modalReporteGeneral" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" >
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Reporte General de Solicitudes Finalizadas</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
<form id="formReporteGeneral" name="formReporteGeneral" class="form-horizontal">
    <input type="hidden" id="idColaborador" name="idColaborador">

  <!-- Tipo de reporte -->
  <div class="form-group row">
    <label class="col-sm-4 col-form-label">Tipo de reporte</label>
    <div class="col-sm-8">
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="tipo_reporte" id="reporte_general" value="general" checked>
        <label class="form-check-label" for="reporte_general">
          General
        </label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="tipo_reporte" id="reporte_rango" value="rango">
        <label class="form-check-label" for="reporte_rango">
          Por rango de fechas
        </label>
      </div>
    </div>
  </div>

  <!-- Rango de fechas (se muestra solo si eligen "rango") -->
  <div id="grupoRangoFechas" class="border rounded p-3 mb-3" style="display: none;">
    <div class="form-group row">
      <label for="fecha_inicio" class="col-sm-4 col-form-label">Fecha inicio</label>
      <div class="col-sm-8">
        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio">
      </div>
    </div>
    <div class="form-group row">
      <label for="fecha_fin" class="col-sm-4 col-form-label">Fecha fin</label>
      <div class="col-sm-8">
        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin">
      </div>
    </div>
  </div>

  <!-- Botón generar -->
  <div class="text-right">
    <button type="submit" id="btnGenerarReporte" class="btn btn-primary">
      <i class="fa fa-print"></i> Generar reporte
    </button>
  </div>

</form>

      </div>
    </div>
  </div>
</div>



