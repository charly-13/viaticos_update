<?php 
    headerAdmin($data); 
    // getModal('modalGestionConciliacion',$data);
    //  getModal('modalGestionConciliacionVuelos',$data);
    // dep($data['gastoMDiavVuelosHotel']);
?>
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fas fa-box-tissue"></i> <?= $data['page_title'] ?></h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?= base_url(); ?>/categorias"><?= $data['page_title'] ?></a></li>
    </ul>
  </div>

  <div class="card shadow-sm">
    <div class="card-header bg-white">
      <h2 class="mb-0 text-center text-primario">
        <i class="fas fa-chart-line me-2"></i> Módulo de Reportes
      </h2>
    </div>
    <div class="card-body">
      <!-- Filtros -->
         <form id="formReportes" name="formReportes">

        <!-- Sección de configuración -->
        <div class="form-section">
          <div class="section-title" style="color: #e97e2e; font-size: 20px; font-weight: bold;">Configuración del Reporte</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label"><i class="fas fa-users"></i> ¿Reporte por?</label>
              <select class="form-select form-control" id="tipoReporteUsuario" name="tipoReporteUsuario">
                <option value="todos">Todos los usuarios</option>
                <option value="usuario">Usuario específico</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label"><i class="fas fa-briefcase"></i> ¿Centro de costo?</label>
              <select class="form-select form-control" id="tipoReporteCosto" name="tipoReporteCosto">
                <option value="general">General</option>
                <option value="centro">Por centro de costo</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mt-3">
            <div class="col-md-6 d-none" id="usuarioGroup">
              <label class="form-label"><i class="fas fa-user"></i> Usuario</label>
   <select class="form-control selectpicker" data-live-search="true" id="listUsuarios" name="listUsuarios" required></select>
            </div>

            <div class="col-md-6 d-none" id="centroCostoGroup">
              <label class="form-label"><i class="fas fa-building"></i> Centro de Costo</label>
        <select class="form-control selectpicker" data-live-search="true" id="listCentros" name="listCentros" required></select>
            </div>
          </div>
        </div>
<br>
        <!-- Sección de filtros -->
        <div class="form-section">
          <div class="section-title" style="color: #e97e2e; font-size: 20px; font-weight: bold;">Filtros del Reporte</div>
          <br>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label"><i class="fas fa-calendar-alt"></i> Desde</label>
              <input type="date" class="form-control" id="desde" name="desde">
            </div>
            <div class="col-md-4">
              <label class="form-label"><i class="fas fa-calendar-check"></i> Hasta</label>
              <input type="date" class="form-control" id="hasta" name="hasta">
            </div>
            <!-- <div class="col-md-4">
              <label class="form-label"><i class="fas fa-filter"></i> Concepto</label>
              <select class="form-select form-control" id="estado" name="estado">
                <option value="0">-- Selecciona --</option>
                <option value="generales">Viáticos generales</option>
                <option value="vuelos">Vuelos más hoteles</option>
                <option value="ambos" selected>Todos</option>
              </select>
            </div> -->
          </div>
        </div>

        <!-- Botón -->
        <!-- <div class="d-grid mt-4">
          <button type="submit" class="btn btn-primary py-3 fs-5">
            <i class="fas fa-download me-2"></i> Ejecutar y Descargar Reporte
          </button>
        </div> -->

        <div class="col-12 mt-3">
  <button type="submit" class="btn btn-dark w-100 py-2 fs-5" style="font-size: 23px;">
    <i class="fas fa-download me-2"></i>   Ejecutar y Descargar Reporte
  </button>
</div>

      </form>
      <br>

      <div id="divViaticosGenerales" style="display: none;">

      <!-- TÍTULO: VIÁTICOS GENERALES -->
<div class="mb-3 p-3 rounded text-white" style="background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1350&q=80'), linear-gradient(90deg, #007bff, #6610f2); background-size: cover;">
  <h4 class="mb-0"><i class="fas fa-briefcase me-2"></i> Viáticos Generales</h4>
</div>

      <!-- Tabla resumen -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
          <thead class="table-light">
            <tr class="text-center">
              <th>Folio</th>
              <th>Correo</th>
              <!-- <th>Periodo</th> -->
              <th>Total Solicitado</th>
              <th>Total Comprobado</th>
              <th>Diferencia</th>
              <th>Saldo</th>
              <th>Monto Conciliado</th>
              <th>Estado</th>
            
            </tr>
          </thead>
          <tbody id="tablaReportesGenerales">
          </tbody>
        </table>
      </div>
</div>

<hr>
  <div id="divViaticosVuelo" style="display: none;">
<!-- TÍTULO: VIÁTICOS VUELOS + HOTEL -->
<div class="mb-3 p-3 rounded text-white" style="background: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1350&q=80'), linear-gradient(90deg, #20c997, #17a2b8); background-size: cover;">
  <h4 class="mb-0"><i class="fas fa-plane-departure me-2"></i> Viáticos Vuelos + Hotel</h4>
</div>

            <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
          <thead class="table-light">
            <tr class="text-center">
              <th>Folio</th>
              <th>Correo</th>
              <th>Tipo de Solicitud</th>
              <th>Subtotal Hoteles</th>
              <th>Subtotal Vuelos</th>
              <th>Total</th>
              <th>Estado</th>
              
            </tr>
          </thead>
          <tbody id="tablaReportesVuelos">
          </tbody>
        </table>
      </div>
      </div>


    </div>
  </div>



</main>
<?php footerAdmin($data); ?>
