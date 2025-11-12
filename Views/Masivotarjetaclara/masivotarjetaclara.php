<?php 
  headerAdmin($data); 
?>

<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fas fa-chart-pie"></i> <?= $data['page_title'] ?></h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?= base_url(); ?>/masivotarjetaclara"><?= $data['page_title'] ?></a></li>
    </ul>
  </div>

  <div class="container-fluid">

    <!-- ========== PASO 1: Seleccionar tipo (siempre visible) ========== -->
    <div class="row justify-content-center mb-3">
      <div class="col-md-12">
        <div class="step-title step-gris">
          <span class="step-badge bg-primary text-white">1</span>
          <strong>Selecciona el tipo</strong>
        </div>

        <div class="row row-cols-1 row-cols-md-2 g-3 align-items-stretch">
          <!-- Card: Vuelos -->
          <div class="col">
            <div class="card h-100 shadow-sm selectable-card" data-tipo="vuelos" style="cursor:pointer; border-radius:14px;">
              <div class="card-body d-flex flex-column text-center">
                <i class="fa-solid fa-plane-departure fa-2xl mb-2"></i>
                <h5 class="mt-2 mb-0 fw-bold">Vuelos</h5>
                <small class="text-muted">Carga masiva con XLSX</small>
                <div class="mt-auto pt-2">
                  <span class="badge bg-light text-dark">Layout para vuelos</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Card: Hospedaje -->
          <div class="col">
            <div class="card h-100 shadow-sm selectable-card" data-tipo="hospedaje" style="cursor:pointer; border-radius:14px;">
              <div class="card-body d-flex flex-column text-center">
                <i class="fa-solid fa-hotel fa-2xl mb-2"></i>
                <h5 class="mt-2 mb-0 fw-bold">Hospedaje</h5>
                <small class="text-muted">Carga masiva con XLSX</small>
                <div class="mt-auto pt-2">
                  <span class="badge bg-light text-dark">Layout para hoteles</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Cards de layout por tipo (ocultos hasta elegir) -->
        <div id="layoutCardsWrap" class="row row-cols-1 row-cols-md-2 g-3 mt-2" style="display:none;">
          <div class="col" id="layoutVuelosCard" style="display:none;">
            <div class="card h-100 shadow-sm">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-2"><i class="fa fa-file-excel-o me-2"></i> Layout aceptado para Vuelos (.xlsx)</h5>
                <p class="text-muted small mb-3">Descarga el layout oficial para preparar <b>Vuelos</b>.</p>
                <div class="mt-auto">
                  <a href="<?= base_url(); ?>/Assets/uploads/help/MASIVO_VUELOS_V3.xlsx" class="btn btn-gris w-100">
                    <i class="fa fa-download me-1"></i> Descargar layout
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col" id="layoutHospedajeCard" style="display:none;">
            <div class="card h-100 shadow-sm">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-2"><i class="fa fa-file-excel-o me-2"></i> Layout aceptado para Hospedaje (.xlsx)</h5>
                <p class="text-muted small mb-3">Descarga el layout oficial para preparar <b>Hospedaje</b>.</p>
                <div class="mt-auto">
                  <a href="<?= base_url(); ?>/Assets/uploads/help/MASIVO_HOSPEDAJE_V3.xlsx" class="btn btn-gris w-100">
                    <i class="fa fa-download me-1"></i> Descargar layout
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /col -->
    </div><!-- /row Paso 1 -->

    <!-- ========== PASO 2: Dropzone (aparece al elegir tipo) ========== -->
    <div class="row justify-content-center" id="step2Row" style="display:none;">
      <div class="col-md-12">
        <div class="step-title step-gris">
          <span class="step-badge bg-primary text-white">2</span>
          <strong>Sube tu archivo XLSX</strong>
        </div>

        <!-- DZ Vuelos -->
        <form id="dzVuelos" class="dropzone border-0 shadow-sm" style="display:none; border-radius:14px;" action="javascript:void(0)">
          <div class="dz-message" data-dz-message>
            <span><i class="fa-regular fa-file-excel"></i> Arrastra aquí tu <strong>XLSX de Vuelos</strong> o haz clic</span>
          </div>
        </form>

        <!-- DZ Hospedaje -->
        <form id="dzHospedaje" class="dropzone border-0 shadow-sm" style="display:none; border-radius:14px;" action="javascript:void(0)">
          <div class="dz-message" data-dz-message>
            <span><i class="fa-regular fa-file-excel"></i> Arrastra aquí tu <strong>XLSX de Hospedaje</strong> o haz clic</span>
          </div>
        </form>

        <div class="alert alert-info mt-3" id="helperMsg" style="display:none;">
          <i class="fa fa-info-circle me-1"></i> Solo archivos <strong>.xlsx</strong>. Se validarán columnas requeridas.
        </div>
      </div>
    </div>

    <!-- ========== PASO 3: Título fuera del card + Card con tabla (oculto) ========== -->
    <div class="row justify-content-center mt-4" id="step3Row" style="display:none;">
      <div class="col-md-12">
        <div class="step-title mb-2 step-gris">
          <span class="step-badge bg-primary text-white">3</span>
          <strong>Revisa el preview de datos extraídos</strong>
        </div>

        <div id="previewCard" class="card shadow-sm">
          <div class="card-body">
            <div class="table-wrap">
              <table id="tablaPreview" class="table table-sm table-striped table-bordered align-middle mb-0" style="font-size:.92rem;">
                <thead></thead>
                <tbody></tbody>
              </table>
            </div>

            <div id="previewEmpty" class="text-center text-muted py-4">Aún no hay datos para mostrar.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========== PASO 4: Card independiente (oculto) ========== -->
    <div class="row justify-content-center mt-3" id="step4Row" style="display:none;">
      <div class="col-md-12">
        <div class="step-title step-gris">
          <span class="step-badge bg-primary text-white">4</span>
          <strong>Selecciona la carpeta raíz con subcarpetas por <u>CLAVE RESERVACION</u></strong>
        </div>

        <div id="folderPickerCard" class="card shadow-sm">
          <div class="card-body">
            <!-- <h6 class="mb-2"><i class="fa fa-folder-open me-2"></i> Selecciona la carpeta raíz con subcarpetas por <u>CLAVE DE RESERVACION</u></h6> -->
            <p class="text-muted mb-3" style="font-size:.92rem;">
              Ejemplo: <code>RAIZ/YYUW/*.xml</code> y <code>RAIZ/YYUW/*.pdf</code>.
            </p>

            <input type="file" id="folderPicker" webkitdirectory directory multiple class="form-control"/>
            <small class="text-muted d-block mt-2">
              Se buscarán <strong>.xml</strong> y <strong>.pdf</strong> en cada subcarpeta cuyo nombre coincida con la <strong>CLAVE RESERVACION</strong>.
            </small>

            <div id="folderSummary" class="mt-3" style="display:none;">
              <span class="badge bg-secondary me-2" id="badgeFolders">0 carpetas</span>
              <span class="badge bg-secondary me-2" id="badgeFiles">0 archivos</span>
              <span class="badge bg-secondary" id="badgeMatched">0 filas con archivos</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========== PASO 5: Card independiente (oculto) ========== -->
    <div class="row justify-content-center mt-3" id="step5Row" style="display:none;">
      <div class="col-md-12">
        <div class="step-title mb-2 step-gris">
          <span class="step-badge bg-primary text-white">5</span>
          <strong>Guardar</strong>
        </div>

        <div class="card shadow-sm">
          <div class="card-body">
            <button id="btnGuardarMasivo" class="btn btn-primary">
              <i class="fa fa-save me-1"></i> Guardar
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Leyenda de duplicados (se muestra cuando detectes dupes) -->
    <div id="dupLegend" class="alert alert-danger mt-3" style="display:none;">
      <i class="fa fa-triangle-exclamation me-2"></i>
      <strong>Claves de reservación duplicadas encontradas:</strong>
      <div class="small text-muted">Corrige el archivo antes de volver a cargar. No se mostrará la tabla hasta que no haya duplicados.</div>
      <ul id="dupList" class="mb-0 mt-2" style="columns: 2;"></ul>
    </div>

  </div><!-- /container-fluid -->
</main>

<?php footerAdmin($data); ?>
