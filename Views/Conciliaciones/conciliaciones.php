<?php 
    headerAdmin($data); 
    getModal('modalGestionConciliacion',$data);
     getModal('modalGestionConciliacionVuelos',$data);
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
        <i class="fas fa-file-invoice-dollar me-2"></i> Conciliación de Viáticos
      </h2>
    </div>
    <div class="card-body">
      <!-- Filtros -->
      <form class="row g-3 mb-4" id="formConciliacion" name="formConciliacion">
        <div class="col-md-4">
          <label class="form-label fw-semibold"><i class="fas fa-user icono"></i> Usuario</label>
     <select class="form-control selectpicker" data-live-search="true" id="listUsuarios" name="listUsuarios" required></select>

        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold"><i class="fas fa-calendar-alt icono"></i> Desde</label>
          <input type="date" class="form-control" id="desde" name="desde">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold"><i class="fas fa-calendar-check icono"></i> Hasta</label>
          <input type="date" class="form-control" id="hasta" name="hasta">
        </div>
        <div class="col-md-2">
          <label class="form-label  fw-semibold"><i class="fas fa-filter icono"></i> Estado</label>
          <select class="form-select form-control" id="estado" name="estado">
            <option value="Todos">Todos</option>
            <option value="Pendiente">Pendiente</option>
            <option value="Conciliado">Conciliado</option>
            <!-- <option value="diferencia">Con diferencia</option> -->
          </select>
        </div>
<div class="col-12 mt-3">
  <button type="submit" class="btn btn-primary w-100 py-2 fs-5">
    <i class="fas fa-search me-2"></i> Buscar Conciliaciones
  </button>
</div>
      </form>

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
              <th>Gestión</th>
            </tr>
          </thead>
          <tbody id="tablaConciliaciones">
          </tbody>
        </table>
      </div>


<hr>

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
              <th>Acción</th>
            </tr>
          </thead>
          <tbody id="tablaConciliacionesVuelos">
          </tbody>
        </table>
      </div>


    </div>
  </div>

</main>
<?php footerAdmin($data); ?>
