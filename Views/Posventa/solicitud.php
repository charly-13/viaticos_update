<?php
headerAdmin($data);
getModal('modalComprobantesPosventa', $data);
getModal('modalComprobantesPosventaDetalle', $data);
getModal('modalMaterialesRechazados', $data);
?>

<?php
$arrSolicitud = $data['arrSolicitud'] ?? [];
$sol         = $arrSolicitud['solicitud']  ?? [];
$materiales  = $arrSolicitud['materiales'] ?? [];
$materialesAprobados  = $arrSolicitud['materialesAprobados'] ?? [];




$arrSolicitudAprobados = $data['arrSolicitudAprobados'] ?? []; 
$materialesAprobados  = $arrSolicitudAprobados['materiales'] ?? [];
// dep($materialesAprobados);

$arrFacturas = $data['arrFacturas'] ?? [];

$BASE_FILES_URL = base_url() . '/Assets/uploads/posventa/';

// Helpers locales
function fmt_fecha_corta($dt)
{
  if (empty($dt)) return '—';
  // Asume 'YYYY-mm-dd HH:ii:ss' o 'YYYY-mm-dd'
  return substr($dt, 0, 10);
}

// Folio / Fecha / Email
$folio = $sol['codigo']
  ?? ($sol['codigo_solicitud'] ?? ($sol['folio'] ?? '—'));


$codigoSolicitud = $sol['codigo_solicitud'];
$email_solicitante = $sol['email_corporativo'];


$fecha = $sol['fechacreacion']
  ?? ($sol['fecharegistro'] ?? ($sol['fecha_creacion'] ?? '—'));

$email = $sol['email']
  ?? ($sol['email_solicitante'] ?? '—');

$nombre = ($sol['nombre_1'] ?? '') . ' ' . ($sol['apellido_paterno'] ?? '') . ' ' . ($sol['apellido_materno'] ?? '');
$descripcion =  $sol['descripcion'] ?? '';

// === NIVEL / ESTATUS PARA TIMELINE ===
// 2 -> Enviada (solo paso 1 done, barra 50%)
// 8 -> Aprobada final (pasos 1,2,3 done, barra 100%)
// $nivel = (int)($sol['nivel'] ?? $sol['estado'] ?? $sol['paso_actual'] ?? 2);

// $step1Class = 't-step';
// $step2Class = 't-step';
// $step3Class = 't-step';
// $progressFill = '0%';

// if ($nivel >= 8) {
//   $step1Class = 't-step done';
//   $step2Class = 't-step done';
//   $step3Class = 't-step done';
//   $progressFill = '80%';
// } else if ($nivel >= 2) {
//   $step1Class = 't-step done';
//   $step2Class = 't-step';
//   $step3Class = 't-step';
//   $progressFill = '40%';
// } else {
//   $step1Class = 't-step';
//   $step2Class = 't-step';
//   $step3Class = 't-step';
//   $progressFill = '0%';
// }

$nivel = (int)($sol['nivel'] ?? $sol['estado'] ?? $sol['paso_actual'] ?? 1);

$step1Class = 't-step';
$step2Class = 't-step';
$step3Class = 't-step';
$progressFill = '0%';

// === Lógica principal ===
if ($nivel == 8) {
  // ✅ Aprobada por Director (todo aprobado)
  $step1Class = 't-step done';
  $step2Class = 't-step done';      // Gerente aprobado
  $step3Class = 't-step done';      // Director aprobado
  $progressFill = '80%';
} else if ($nivel == 7) {
  // ❌ Rechazada por Director, Gerente aprobado
  $step1Class = 't-step done';
  $step2Class = 't-step done';      // Gerente aprobado
  $step3Class = 't-step rejected';  // Director rechazó
  $progressFill = '80%';
} else if ($nivel == 5) {
  // ✅ Aprobada por Gerente, pendiente Director
  $step1Class = 't-step done';
  $step2Class = 't-step done';      // Gerente aprobado
  $step3Class = 't-step';           // Director sin resolver
  $progressFill = '80%';
} else if ($nivel == 4) {
  // ❌ Rechazada por Gerente
  $step1Class = 't-step done';
  $step2Class = 't-step rejected';  // Gerente rechazó
  $step3Class = 't-step';           // Director no entra
  $progressFill = '40%';
} else if ($nivel >= 2) {
  // Enviada, aún no revisada por Gerente
  $step1Class = 't-step done';
  $step2Class = 't-step';
  $step3Class = 't-step';
  $progressFill = '40%';
} else {
  // Estado inicial
  $step1Class = 't-step';
  $step2Class = 't-step';
  $step3Class = 't-step';
  $progressFill = '0%';
}




// Helper dinero
function money_mx($n)
{
  return '$' . number_format((float)$n, 2, '.', ',');
}
?>
<style>
  :root {
    /* Paleta corporativa */
    --brand: #ff7a00;
    --brand-600: #e76f00;
    --ok: #16a34a;
    --ok-600: #15803d;
    --bad: #dc3545;
    --soft: #f8fafc;
    --muted: #6b7280;
    --ink: #0f172a;
    --line: #e5e7eb;
    --card: #ffffff;
  }

  .t-step.done .t-badge {
    background-color: #28a745;
    /* verde */
    color: white;
    content: "✔";
  }

  .t-step.rejected .t-badge {
    background-color: #dc3545;
    /* rojo */
    color: white;
    content: "✖";
  }

  /* Para mostrar íconos dentro del círculo */
  .t-step.rejected .t-badge::before {
    content: "✖";
    font-weight: bold;
  }

  .t-step.done .t-badge::before {
    content: "✔";
    font-weight: bold;
  }


  /* ---------- Contenedores / tipografía ---------- */
  .title-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 16px 14px;
    margin: 10px 0 18px;
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #f7f8fb 100%);
    border: 1px solid #eef2f7;
  }

  .title-bar h5 {
    margin: 0;
    font-weight: 900;
    letter-spacing: .3px;
    color: #0b1324;
    text-transform: uppercase;
    font-size: 1rem;
  }

  .title-bar .subtitle {
    display: block;
    color: #94a3b8;
    font-weight: 700;
    font-size: .8rem;
    margin-top: 2px;
    letter-spacing: .2px;
  }

  /* ---------- Tarjeta contenedora ---------- */
  .card-flat {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 12px 28px rgba(2, 6, 23, .06);
    overflow: hidden;
    background: var(--card);
  }

  .card-flat .card-header {
    background: linear-gradient(180deg, #ffffff 0%, #f7f8fb 100%);
    border: 0;
    padding: 20px 22px;
  }

  .card-flat .card-header h5 {
    color: var(--ink);
    font-weight: 800;
    letter-spacing: .2px;
  }

  .card-flat .card-header small {
    color: #9aa3af;
    font-weight: 600;
  }

  /* ---------- Timeline ---------- */
  .timeline {
    position: relative;
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 12px;
    padding: 10px 8px 0;
    margin-bottom: 6px
  }

  .timeline::before {
    content: "";
    position: absolute;
    left: 10%;
    right: 10%;
    top: 29px;
    height: 4px;
    background: #e9ecef;
    border-radius: 10px;
  }

  .progress-fill {
    position: absolute;
    left: 10%;
    top: 29px;
    height: 4px;
    background: linear-gradient(90deg, var(--brand) 0%, var(--brand-600) 100%);
    border-radius: 10px;
    box-shadow: 0 0 0 2px rgba(255, 122, 0, .12), 0 2px 8px rgba(255, 122, 0, .25);
    transition: width .35s ease;
  }

  .t-step {
    text-align: center;
    position: relative
  }

  .t-badge {
    width: 38px;
    height: 38px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    color: #64748b;
    background: #e9ecef;
    border: 3px solid #fff;
    box-shadow: 0 0 0 4px #e9ecef;
  }

  .t-label {
    display: block;
    margin-top: 6px;
    font-size: .84rem;
    color: #6b7280;
    font-weight: 700;
  }

  .t-step.done .t-badge {
    background: var(--ok);
    color: #fff;
    box-shadow: 0 0 0 4px rgba(22, 163, 74, .15)
  }

  .t-step.done .t-label {
    color: #065f46
  }

  .t-step.active .t-badge {
    background: var(--brand);
    color: #fff;
    box-shadow: 0 0 0 4px rgba(255, 122, 0, .2)
  }

  .t-step.active .t-label {
    color: #111827
  }

  /* ---------- Fichas de información ---------- */
  .info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }

  @media (max-width: 992px) {
    .info-grid {
      grid-template-columns: repeat(2, 1fr)
    }
  }

  @media (max-width: 576px) {
    .info-grid {
      grid-template-columns: 1fr
    }
  }

  .info-item {
    background: var(--soft);
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 14px 16px;
  }

  .info-item small {
    display: block;
    color: #94a3b8;
    font-weight: 800;
    letter-spacing: .4px;
    text-transform: uppercase;
    font-size: .75rem;
  }

  .info-item span {
    display: block;
    color: var(--ink);
    font-weight: 900;
    font-size: 1rem;
    letter-spacing: .2px;
  }

  /* ---------- Tabla de conceptos / detalle ---------- */
  .section-card {
    background: #fff;
    border: 1px solid #eef2f7;
    border-radius: 16px;
    padding: 14px;
    box-shadow: 0 6px 14px rgba(2, 6, 23, .04);
  }

  .table {
    --cell-y: .6rem;
    font-size: .92rem;
  }

  .table> :not(caption)>*>* {
    vertical-align: middle;
    padding-top: var(--cell-y);
    padding-bottom: var(--cell-y);
  }

  .table thead th {
    background: linear-gradient(180deg, #f3f4f6 0%, #eef2f7 100%) !important;
    color: #334155;
    text-transform: uppercase;
    letter-spacing: .35px;
    font-size: .78rem;
    border-bottom: 2px solid #e5e7eb;
    text-align: center;
  }

  .table tbody td:nth-child(1),
  .table tbody td:nth-child(2),
  .table tbody td:nth-child(3),
  .table tbody td:nth-child(7),
  .table tbody td:nth-child(8),
  .table tbody td:nth-child(9),
  .table tbody td:nth-child(10) {
    text-align: center;
  }

  .table tbody tr:nth-child(odd) {
    background: #fcfcfd
  }

  .table tbody tr:hover {
    background: #fff7f1;
    box-shadow: inset 0 0 0 9999px rgba(255, 122, 0, .04);
  }

  td strong.text-dark {
    color: #0b1324 !important;
    font-weight: 900;
    letter-spacing: .2px;
  }

  /* ---------- Badges de estatus ---------- */
  .badge-status {
    display: inline-block;
    padding: .35rem .6rem;
    border-radius: 10px;
    font-weight: 700;
    font-size: .78rem;
  }

  .badge-status.pendiente {
    background: #fff7e6;
    color: #a16207;
    border: 1px solid #ffe2b6;
  }

  .badge-status.aprobado {
    background: #eafaf0;
    color: #16a34a;
    border: 1px solid #bfe7cf;
  }

  .badge-status.rechazado {
    background: #fdecec;
    color: #b91c1c;
    border: 1px solid #f6bcbc;
  }

  .badge-status.pendiente {
    background: #fdecec;
    color: #b91c1c;
    border: 1px solid #ecf1a4ff;
  }

  /* ---------- Comentario ---------- */
  .comment-area {
    width: 100%;
    min-width: 220px;
    min-height: 40px;
    resize: vertical;
    font-size: .9rem;
    border-radius: 10px;
    border: 1px solid var(--line);
  }

  .comment-area:focus {
    outline: 0;
    border-color: #cbd5e1;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, .15);
  }

  /* ---------- Totales ---------- */
  .totales {
    display: flex;
    justify-content: flex-end;
    gap: 24px;
    margin-top: 10px;
  }

  .totales .box {
    background: #fff;
    border: 1px dashed #dbe1e8;
    border-radius: 12px;
    padding: 14px 18px;
    min-width: 260px;
  }

  .totales .label {
    color: #6b7280;
    font-size: .83rem;
    font-weight: 700;
    letter-spacing: .3px;
    text-transform: uppercase;
  }

  .totales .val {
    font-weight: 900;
    font-size: 1.25rem;
    color: #0b1324;
    letter-spacing: .3px;
  }

  /* ---------- Botón imprimir ---------- */
  .btn-outline-secondary.btn-sm {
    border-radius: 10px;
    font-weight: 700;
  }

  .btn-outline-secondary.btn-sm:hover {
    background: #f3f4f6;
    border-color: #e5e7eb;
  }

  /* ---------- Indicadores ---------- */
  .section-title {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 12px;
    background: #fff;
    border: 1px solid #eef2f7;
    box-shadow: 0 4px 10px rgba(2, 6, 23, .04);
  }

  .section-title .dot {
    width: 10px;
    height: 10px;
    border-radius: 999px;
    background: var(--brand);
    box-shadow: 0 0 0 4px rgba(255, 122, 0, .15);
  }

  .section-title .pill {
    margin-left: auto;
    padding: .2rem .5rem;
    border-radius: 999px;
    font-size: .75rem;
    font-weight: 800;
    color: #0b1324;
    background: #f3f4f6;
    border: 1px solid #e8edf3;
  }

  .bg-light {
    background: #f8f9fa !important;
  }
</style>

<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fas fa-chart-pie"></i> <?= $data['page_title'] ?></h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="#"><?= $data['page_title'] ?></a></li>
    </ul>
  </div>

  <div class="card card-flat">
    <div class="card-header d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-3">
        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#fff;border:1px solid #eee;">
          <i class="fas fa-shopping-cart" style="font-size:18px;color:var(--brand)"></i>
        </div>
        <div>
          <h5 class="mb-0">Detalle de Solicitud</h5>
          <small class="text-muted">Avance, datos generales y conceptos</small>
        </div>
      </div>

      <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
        <i class="fas fa-print me-1"></i> Imprimir
      </button>
    </div>

    <div class="card-body">
      <!-- Línea de tiempo -->
      <section class="mb-3">
        <div class="timeline" id="timeline">
          <span class="progress-fill" id="progressFill" style="width: <?= htmlspecialchars($progressFill) ?>;"></span>

          <div class="<?= $step1Class ?>" data-step="1">
            <span class="t-badge">1</span>
            <span class="t-label">Enviada</span>
          </div>

          <div class="<?= $step2Class ?>" data-step="2">
            <span class="t-badge">2</span>
            <span class="t-label">Gerente</span>
          </div>

          <div class="<?= $step3Class ?>" data-step="3">
            <span class="t-badge">3</span>
            <span class="t-label">Director</span>
          </div>
        </div>
      </section>


<input type="hidden" id="estatusSolicitudPosventa" value="<?= $nivel ?>">
<input type="hidden" id="idSolicitudVista" value="<?= (int)($sol['idsolicitud'] ?? 0) ?>">
<input type="hidden" id="codigoSolicituVista" value="<?= $folio ?>">
<input type="hidden" id="idUsuarioVista" value="<?= $sol['idusuario'] ?>">
<input type="hidden" id="adjuntoFacturas" value="<?= $sol['adjunto_facturas'] ?>">



      <!-- Datos generales -->
      <section class="mb-4 section-card">
        <div class="title-bar">
          <h5><i class="fas fa-id-badge me-2" style="color: var(--brand)"></i>Datos generales de la solicitud</h5>
        </div>
        <div class="info-grid">
          <div class="info-item">
            <small>Folio</small>
            <span id="folioText"><?= htmlspecialchars($folio) ?></span>
          </div>
          <div class="info-item">
            <small>Fecha hora de registro</small>
            <span id="fechaText"><?= htmlspecialchars($fecha) ?></span>
          </div>
          <div class="info-item">
            <small>Solicita</small>
            <span id="emailText"><?= htmlspecialchars(trim($nombre)) ?></span>
          </div>
        </div>
        <br>
        <div class="info-item" style="border-radius:14px;">
          <small>Motivo / Descripción de la solicitud</small>
          <span><?= $descripcion ?></span>
        </div>
      </section>





            <div class="row mb-4">
              <div class="col-12">

                <table class="table table-bordered">
                  <tbody>
                    <tr>
                      <th><i class="fas fa-briefcase"></i> Motivo</th>
                      <td><?= $sol['motivo'] ?></td>
                    </tr>

                    <?php if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx') {  ?>
           <tr>
                      <th><i class="fas fa-align-left"></i> Centro de Costo Inicial</th>



                   <td>
  <div class="d-flex align-items-center gap-2 w-100">
    <!-- valores guardados -->

    <!-- Inputs dinámicos -->
<div class="d-flex flex-column" style="min-width: 360px;">
  <label for="">DIRECCIÓN</label>


  <input type="text" class="form-control" value="<?= $sol['nombre_direccion_inicial'] ?>" readonly>
  <br>
  <label for="">ÁREA</label>
  <!-- Te recomiendo también selectpicker aquí para uniformidad -->

  <input type="text" class="form-control" value="<?= $sol['numero_centro_inicial']. ' - ' . $sol['nombre_centro_inicial']?>" readonly>
          <br>
</div>

  </div>
</td>

                    </tr>

                    <tr>
                      <th><i class="fas fa-align-left"></i> Centro de Costo Final</th>

<td>
  <div class="d-flex align-items-center gap-2 w-100">
    <!-- valores guardados -->
    <input type="hidden" id="centroCostoSeleccionado" value="<?= $sol['idcc_area_final'] ?>">
      <input type="hidden" id="direccionescentroCostoSeleccionado" value="<?= $sol['id_area_centro_costos_final'] ?>">
    <input type="hidden" id="idviaticodos" name="idviaticodos" value="<?= $sol['idsolicitud'] ?>">

    <!-- Inputs dinámicos -->
<div class="d-flex flex-column" style="min-width: 360px;">
  <label for="">DIRECCIÓN</label>
  <input type="hidden" id="ccSeleccionado" name="ccSeleccionado" value="">

  <select class="form-control selectpicker" data-live-search="true"
          id="listCentrosCosto" name="listCentrosCosto" required></select>
  <br>
  <label for="">ÁREA</label>
  <!-- Te recomiendo también selectpicker aquí para uniformidad -->

  <select class="form-control selectpicker" data-live-search="true"
          id="listDirecciones" name="listDirecciones" required></select>
          <br>
              <button type="button" class="btn btn-primary btn-sm ms-2" id="btnActualizarCC">
      <i class="fas fa-sync-alt" aria-hidden="true"></i> Actualizar
    </button>
</div>

  </div>
</td>


                    </tr>

                    <?php }  ?>








                  </tbody>
                </table>
              </div>
            </div>

      <?php if ($_SESSION['userData']['id_usuario'] == ($sol['idusuario'] ?? null)) { ?>

        <!-- Tabla conceptos solicitante -->
        <section class="section-card">
          <div class="title-bar">
            <h5><i class="fas fa-list-ul me-2" style="color: var(--brand)"></i> Conceptos de la solicitud</h5>
            <span class="subtitle"> Detalle de los materiales solicitados</span>
          </div>

          <div class="table-responsive">
            <table id="tablaConceptos" class="table table-hover align-middle">
              <thead class="table-light">
                <!-- <tr>
                <th style="width:70px">#</th>
                <th style="width:110px">Cantidad</th>
                <th style="width:120px">Unidad</th>
                <th>Descripción</th>
                <th style="width:170px">Precio estimado (MXN)</th>
                <th style="width:220px">Proveedor sugerido</th>
                <th style="width:140px">Total línea</th>
                <th style="width:120px">Estatus </th>
                <th style="width:200px">Comentario</th> 
                <th style="width:260px">Revisó</th>
                <th style="width:260px">Estatus Director</th>
                <th style="width:260px">Director Comentarios</th>
                 <th style="width:260px">Revisó director</th>
              </tr> -->

                <tr>
                  <th style="width:70px">#</th>
                  <th style="width:110px">Cotización</th>
                  <th style="width:110px">Cantidad</th>
                  <th style="width:120px">Unidad</th>
                  <th>Descripción</th>
                  <th style="width:170px">Precio estimado (MXN)</th>
                  <th style="width:220px">Proveedor sugerido</th>
                  <th style="width:140px">Total línea</th>

                  <!-- 🔸 Primer nivel de aprobación (Gerente) -->
                  <th style="width:160px">Estatus Gerente</th>
                  <th style="width:200px">Comentario Gerente</th>
                  <th style="width:200px">Revisó Gerente</th>

                  <!-- 🔸 Segundo nivel de aprobación (Director) -->
                  <th style="width:160px">Estatus Director</th>
                  <th style="width:200px">Comentario Director</th>
                  <th style="width:200px">Revisó Director</th>
                </tr>




              </thead>
              <tbody>
                <?php
                $granTotal = 0.00;
                if (!empty($materiales)):
                  foreach ($materiales as $idx => $m):
                    $cantidad    = (float)($m['cantidad'] ?? 0);
                    $unidad      = trim((string)($m['unidad'] ?? ''));
                    $desc        = trim((string)($m['descripcion'] ?? ''));
                    $precio      = (float)($m['precioestimado'] ?? ($m['precio_estimado'] ?? 0));
                    $proveedor   = trim((string)($m['proveedor'] ?? ($m['proveedor_sugerido'] ?? '')));
                    $totalLinea  = (float)($m['total'] ?? ($cantidad * $precio));
                    $estatus     = $m['estatus'] ?? 1;
                    $comentario  = $m['comentario'] ?? '';
                    $cotizacion  = $m['rutacotizacion'] ?? '';
                    $autorizo_jefedirecto  = $m['autorizo_jefedirecto'] ?? '';
                    $autorizo_jefesuperior  = $m['autorizo_jefesuperior'] ?? '';
                    $granTotal  += $totalLinea;

                    $estatusDirector     = $m['estatus_director'] ?? 1;
                    $comentarioDirector = $m['comentario_director'] ?? '';
                ?>
                    <tr>
                      <td><?= ($idx + 1) ?></td>
                      <td class="text-center">
                        <?php if (!empty($cotizacion)): ?>
                          <a href="<?= media(); ?>/uploads/cotizaciones_posventa/<?= $cotizacion ?>"
                            class="btn btn-xxs btn-primary"
                            target="_blank"
                            title="Ver Cotización">
                            Ver Cotización
                          </a>
                        <?php else: ?>
                          <button class="btn btn-xxs btn-secondary" disabled title="Sin cotización">
                            Sin Cotización
                          </button>
                        <?php endif; ?>
                      </td>
                      <td><?= htmlspecialchars($cantidad) ?></td>
                      <td><?= htmlspecialchars($unidad) ?></td>
                      <td><?= htmlspecialchars($desc) ?></td>
                      <td><?= money_mx($precio) ?></td>
                      <td><?= htmlspecialchars($proveedor) ?></td>
                      <td><strong class="text-dark"><?= money_mx($totalLinea) ?></strong></td>
                      <td>
                        <?php
                        $cls = 'pendiente';
                        $txt = 'Pendiente';
                        if ($estatus == 2) {
                          $cls = 'rechazado';
                          $txt = 'Rechazado';
                        } elseif ($estatus == 3) {
                          $cls = 'aprobado';
                          $txt = 'Aprobado';
                        }
                        ?>
                        <span class="badge badge-status <?= $cls ?>"><?= $txt ?></span>
                      </td>
                      <td>
                        <textarea class="form-control form-control-sm comment-area" disabled><?= htmlspecialchars($comentario) ?></textarea>
                      </td>
                      <td><?= $autorizo_jefedirecto ?></td>



                      <td>
                        <?php
                        $clsd = 'pendiente';
                        $txt = 'Pendiente';
                        if ($estatusDirector == 2) {
                          $clsd = 'rechazado';
                          $txt = 'Rechazado';
                        } elseif ($estatusDirector == 3) {
                          $clsd = 'aprobado';
                          $txt = 'Aprobado';
                        }
                        ?>
                        <span class="badge badge-status <?= $clsd ?>"><?= $txt ?></span>
                      </td>
                      <td>
                        <textarea class="form-control form-control-sm comment-area" disabled><?= htmlspecialchars($comentarioDirector) ?></textarea>
                      </td>
                      <td><?= $autorizo_jefesuperior ?></td>
                    </tr>
                  <?php
                  endforeach;
                else:
                  ?>
                  <tr>
                    <td colspan="10" class="text-center text-muted">Sin materiales registrados.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <!-- Totales -->
          <div class="totales">
            <div class="box">
              <div class="label">Total estimado de la solicitud</div>
              <div class="val" id="totalSolicitud"><?= money_mx($granTotal) ?></div>
            </div>
          </div>
        </section>

        <?php if (($sol['adjunto_facturas'] ?? '') == "NO" && $nivel >= 8) { ?>
          <!-- Botón centrado -->
          <div class="text-center mt-4">
            <button class="btn btn-primary px-4 py-2" onclick="openModal(<?= (int)($sol['idsolicitud'] ?? 0) ?>,'<?= $folio ?>');">
              <i class="fa fa-upload me-2"></i> Cargar comprobantes
            </button>
          </div>
        <?php  } else if ($nivel == 4 || $nivel == 7) {  ?>

          <div class="text-center mt-4">
            <button class="btn btn-primary px-4 py-2" onclick="openModalActualizarMateriales(<?= (int)($sol['idsolicitud'] ?? 0) ?>,'<?= $folio ?>');">
              <i class="fa fa-upload me-2"></i> Actualizar comprobantes
            </button>
          </div>
        <?php }  ?>



      <?php } else {  ?>


        <section class="section-card">
          <div class="title-bar">
            <h5><i class="fas fa-tasks me-2" style="color: var(--brand)"></i>Revisión de conceptos</h5>
            <span class="subtitle">Aprobación / Rechazo por renglón</span>
          </div>

          <div class="table-responsive">
            <table id="tablaConceptos" class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th style="width:70px">#</th>
                  <th style="width:110px">Cotización</th>
                  <th style="width:110px">Cantidad</th>
                  <th style="width:120px">Unidad</th>
                  <th>Descripción</th>
                  <th style="width:170px">Precio estimado (MXN)</th>
                  <th style="width:220px">Proveedor sugerido</th>
                  <th style="width:140px">Total línea</th>
                  <th style="width:120px">Estatus</th>
                  <th style="width:280px">Acción</th>
                  <th style="width:200px">Comentario</th>
                  <th style="width:260px">Revisó</th>
                  <?php if ($_SESSION['userData']['email_usuario'] == 'sergio.chavarria@ldrsolutions.com.mx') { ?>
                    <th style="width:120px">Estatus</th>
                    <th style="width:280px">Acción</th>
                    <th style="width:260px">Comentario Director</th>
                    <th style="width:260px">Revisó</th>
                  <?php  } ?>
                  <?php if ($_SESSION['userData']['email_usuario'] != 'sergio.chavarria@ldrsolutions.com.mx') { ?>
                    <th style="width:260px">Comentario Director</th>
                    <th style="width:260px">Revisó</th>
                  <?php  } ?>
                </tr>
              </thead>
              <tbody>
                <?php
                $granTotal = 0.00;
                if (!empty($materiales)):
                  foreach ($materiales as $idx => $m):
                    $cantidad    = (float)($m['cantidad'] ?? 0);
                    $unidad      = trim((string)($m['unidad'] ?? ''));
                    $desc        = trim((string)($m['descripcion'] ?? ''));
                    $precio      = (float)($m['precioestimado'] ?? ($m['precio_estimado'] ?? 0));
                    $proveedor   = trim((string)($m['proveedor'] ?? ($m['proveedor_sugerido'] ?? '')));
                    $totalLinea  = (float)($m['total'] ?? ($cantidad * $precio));
                    $estatus     = $m['estatus'] ?? 1;
                    $comentario  = $m['comentario'] ?? '';
                    $autorizo_jefedirecto  = $m['autorizo_jefedirecto'] ?? '';
                    $autorizo_jefesuperior  = $m['autorizo_jefesuperior'] ?? '';
                    $cotizacion  = $m['rutacotizacion'] ?? '';
                    $granTotal  += $totalLinea;


                    $estatusDirector     = $m['estatus_director'] ?? 1;
                    $comentarioDirector  = $m['comentario_director'] ?? '';
                ?>
                    <tr>
                      <td><?= ($idx + 1) ?></td>
                      <td class="text-center">
                        <?php if (!empty($cotizacion)): ?>
                          <a href="<?= media(); ?>/uploads/cotizaciones_posventa/<?= $cotizacion ?>"
                            class="btn btn-xxs btn-primary"
                            target="_blank"
                            title="Ver Cotización">
                            Ver Cotización
                          </a>
                        <?php else: ?>
                          <button class="btn btn-xxs btn-secondary" disabled title="Sin cotización">
                            Sin Cotización
                          </button>
                        <?php endif; ?>
                      </td>
                      <td><?= htmlspecialchars($cantidad) ?></td>
                      <td><?= htmlspecialchars($unidad) ?></td>
                      <td><?= htmlspecialchars($desc) ?></td>
                      <td><?= money_mx($precio) ?></td>
                      <td><?= htmlspecialchars($proveedor) ?></td>
                      <td><strong class="text-dark"><?= money_mx($totalLinea) ?></strong></td>

                      <td>
                        <?php
                        $cls = 'pendiente';
                        $txt = 'Pendiente';
                        if ($estatus == 2) {
                          $cls = 'rechazado';
                          $txt = 'Rechazado';
                        } elseif ($estatus == 3) {
                          $cls = 'aprobado';
                          $txt = 'Aprobado';
                        }
                        ?>
                        <span class="badge badge-status <?= $cls ?>"><?= $txt ?></span>
                      </td>

                      <td>
                        <?php if ($_SESSION['userData']['email_usuario'] == 'sergio.chavarria@ldrsolutions.com.mx') { ?>
                          <div class="action-inline">
                            <?php if ($estatus == 1) { ?>
                              <button class="btn btn-success btn-sm btn-xxs" disabled onclick="evaluarMaterial(this, '3', <?= (int)($m['idmaterial'] ?? 0) ?>, <?= (int)($sol['idsolicitud'] ?? 0) ?>)">Aprobar</button>
                              <button class="btn btn-danger btn-sm btn-xxs" disabled onclick="evaluarMaterial(this, '2', <?= (int)($m['idmaterial'] ?? 0) ?> , <?= (int)($sol['idsolicitud'] ?? 0) ?>)">Rechazar</button>
                            <?php } elseif ($estatus == 2) { ?>
                              <i class="fas fa-times-circle" style="font-size:1.5rem;color:red;"></i>
                            <?php } elseif ($estatus == 3) { ?>
                              <i class="fas fa-check-circle" style="font-size:1.5rem;color:green;"></i>
                            <?php } ?>
                          </div>
                        <?php } else { ?>

                          <div class="action-inline">
                            <?php if ($estatus == 1) { ?>
                              <button class="btn btn-success btn-sm btn-xxs" onclick="evaluarMaterial(this, '3', <?= (int)($m['idmaterial'] ?? 0) ?>, <?= (int)($sol['idsolicitud'] ?? 0) ?>)">Aprobar</button>
                              <button class="btn btn-danger btn-sm btn-xxs" onclick="evaluarMaterial(this, '2', <?= (int)($m['idmaterial'] ?? 0) ?> , <?= (int)($sol['idsolicitud'] ?? 0) ?>)">Rechazar</button>
                            <?php } elseif ($estatus == 2) { ?>
                              <i class="fas fa-times-circle" style="font-size:1.5rem;color:red;"></i>
                            <?php } elseif ($estatus == 3) { ?>
                              <i class="fas fa-check-circle" style="font-size:1.5rem;color:green;"></i>
                            <?php } ?>
                          </div>

                        <?php } ?>
                      </td>

                      <td>
                        <?php if ($_SESSION['userData']['email_usuario'] == 'sergio.chavarria@ldrsolutions.com.mx') { ?>
                          <textarea class="comentariosJefaturasup form-control form-control-sm comment-area" disabled
                            <?= ($estatus == 2 || $estatus == 3) ? 'readonly' : '' ?>><?= htmlspecialchars($comentario) ?></textarea>
                        <?php } else { ?>
                          <textarea class="comentariosJefaturasup form-control form-control-sm comment-area"
                            <?= ($estatus == 2 || $estatus == 3) ? 'readonly' : '' ?>><?= htmlspecialchars($comentario) ?></textarea>
                        <?php } ?>
                      </td>


                      <td><?= htmlspecialchars($autorizo_jefedirecto ?? '') ?></td>


                      <?php if ($_SESSION['userData']['email_usuario'] != 'sergio.chavarria@ldrsolutions.com.mx') { ?>
                        <td><textarea class="comentariosJefaturaDirector form-control form-control-sm comment-area"
                            <?= ($estatusDirector == 2 || $estatusDirector == 3 || $estatusDirector == 1) ? 'readonly' : '' ?>><?= htmlspecialchars($comentarioDirector) ?></textarea>

                        </td>
                        <td><?= htmlspecialchars($autorizo_jefesuperior ?? '') ?></td>
                      <?php } ?>

                      <?php if ($_SESSION['userData']['email_usuario'] == 'sergio.chavarria@ldrsolutions.com.mx') { ?>
                        <td>
                          <?php
                          $cls = 'pendiente';
                          $txt = 'Pendiente';
                          if ($estatusDirector == 2) {
                            $cls = 'rechazado';
                            $txt = 'Rechazado';
                          } elseif ($estatusDirector == 3) {
                            $cls = 'aprobado';
                            $txt = 'Aprobado';
                          }
                          ?>
                          <span class="badge badge-status-director <?= $cls ?>"><?= $txt ?></span>
                        </td>

                        <td>
                          <div class="action-inline">
                            <?php if ($estatusDirector == 1) { ?>
                              <button class="btn btn-success btn-sm btn-xxs" onclick="evaluarMaterialDirector(this, '3', <?= (int)($m['idmaterial'] ?? 0) ?>, <?= (int)($sol['idsolicitud'] ?? 0) ?>)">Aprobar</button>
                              <button class="btn btn-danger btn-sm btn-xxs" onclick="evaluarMaterialDirector(this, '2', <?= (int)($m['idmaterial'] ?? 0) ?> , <?= (int)($sol['idsolicitud'] ?? 0) ?>)">Rechazar</button>
                            <?php } elseif ($estatusDirector == 2) { ?>
                              <i class="fas fa-times-circle" style="font-size:1.5rem;color:red;"></i>
                            <?php } elseif ($estatusDirector == 3) { ?>
                              <i class="fas fa-check-circle" style="font-size:1.5rem;color:green;"></i>
                            <?php } ?>
                          </div>
                        </td>

                        <td>
                          <textarea class="comentariosJefaturaDirector form-control form-control-sm comment-area"
                            <?= ($estatusDirector == 2 || $estatusDirector == 3) ? 'readonly' : '' ?>><?= htmlspecialchars($comentarioDirector) ?></textarea>
                        </td>

                        <td><?= $autorizo_jefesuperior ?></td>

                      <?php  } ?>



                    </tr>
                  <?php
                  endforeach;
                else:
                  ?>
                  <tr>
                    <td colspan="11" class="text-center text-muted">Sin materiales registrados.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>


          <div class="totales d-flex justify-content-end align-items-center flex-wrap gap-3 mt-3">

          <?php if ($_SESSION['userData']['email_usuario'] == 'sergio.chavarria@ldrsolutions.com.mx' && ($nivel == 2 || $nivel == 5 )) { ?>
  <div class="acciones-globales d-flex align-items-center gap-2">
    <button class="btn btn-success btn-sm px-3" onclick="aprobarTodos()">
      <i class="fas fa-check-circle me-1"></i> Aprobar todo
    </button>
    <button class="btn btn-danger btn-sm px-3" onclick="rechazarTodos()">
      <i class="fas fa-times-circle me-1"></i> Rechazar todo
    </button>
  </div>

  <?php  } ?>

  <div class="box text-end">
    <div class="label fw-semibold">Total estimado de la solicitud</div>
    <div class="val h5 mb-0" id="totalSolicitud"><?= money_mx($granTotal) ?></div>
  </div>
</div>



          

          <div class="footer-actions mt-4">
            <div class="d-flex align-items-center gap-2">
              <i class="fa fa-info-circle text-muted"></i>
              <small class="text-muted">Usa los botones por renglón para <b>Aprobar/Rechazar</b> y escribe un comentario por cada registro.</small>
            </div>
          </div>
        </section>

      <?php  } ?>






      <?php if ($sol['estado'] >= '8') { ?>
        <!-- Detalle de comprobación -->
        <br><br>
        <div class="section-title">
          <span class="dot"></span>
          <h6 class="mb-0" style="font-weight:900; letter-spacing:.3px;">Detalle de comprobación</h6>
          <span class="pill">Vinculado por # de concepto</span>
        </div>

        <section class="section-card mt-3">
          <div class="title-bar">
            <h5><i class="fas fa-file-invoice me-2" style="color: var(--brand)"></i>Comprobantes asociados</h5>
            <span class="subtitle">Facturas y tickets cargados</span>
          </div>

          <div class="table-responsive">

            <?php if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx') { ?>

              <table id="tablaConceptos" class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th style="width:70px">#</th>
                    <th style="width:110px">Tipo</th>
                    <th>Proveedor</th>
                    <th style="width:170px">Descripción</th>
                    <th style="width:220px">Subtotal</th>
                    <th style="width:140px">IVA</th>
                    <th style="width:120px">Total</th>
                    <th style="width:220px">Evidencias</th>
                    <th style="width:220px">Estatus</th>
                    <th style="width:220px">Acción</th>
                    <th style="width:220px">Comentario</th>
                    <th style="width:220px">Revisó</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sumSub = 0.0;
                  $sumIva = 0.0;
                  $sumTot = 0.0;

                  if (!empty($arrFacturas)):
                    foreach ($arrFacturas as $idx => $f):

                      $tipo        = strtolower(trim((string)($f['tipo'] ?? '')));  // factura | ticket
                      $folio       = trim((string)($f['folio_factura'] ?? ''));
                      $proveedor   = trim((string)($f['proveedor'] ?? ''));
                      $desc        = trim((string)($f['descripcion'] ?? ''));
                      $fechaCFDI   = fmt_fecha_corta($f['fechafactura'] ?? '');
                      $subtotal    = (float)($f['subtotal'] ?? 0);
                      $iva         = (float)($f['iva'] ?? 0);
                      $total       = (float)($f['total'] ?? 0);
                      $sumSub     += $subtotal;
                      $sumIva     += $iva;
                      $sumTot     += $total;

                      $rutapdf    = trim((string)($f['rutapdf'] ?? ''));
                      $rutaxml    = trim((string)($f['rutaxml'] ?? ''));
                      $pdfUrl     = $rutapdf ? $BASE_FILES_URL . $rutapdf : '';
                      $xmlUrl     = $rutaxml ? $BASE_FILES_URL . $rutaxml : '';

                      $idMaterial = (int)($f['idmaterial'] ?? 0);

                      $estatusf     = $f['estatus'] ?? 1;
                      $comentariof  = $f['comentarios'] ?? '';
                  ?>
                      <tr data-idmaterial="<?= $idMaterial ?>">
                        <td><?= ($idx + 1) ?></td>
                        <td><?= htmlspecialchars(strtoupper($tipo)) ?></td>
                        <td><?= htmlspecialchars($proveedor ?: '—') ?></td>
                        <td><?= htmlspecialchars($desc ?: '—') ?></td>
                        <td class="text-end"><span><?= money_mx($subtotal) ?></span></td>
                        <td class="text-end"><span><?= money_mx($iva) ?></span></td>
                        <td class="text-end"><strong class="text-dark"><?= money_mx($total) ?></strong></td>


                        <!-- Evidencias -->
                        <td class="text-center">
                          <?php if ($tipo === 'ticket'): ?>
                            <?php if ($pdfUrl): ?>
                              <a href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">TICKET</a>
                            <?php else: ?>
                              <button class="btn btn-sm btn-outline-secondary" disabled>TICKET</button>
                            <?php endif; ?>
                          <?php else: /* factura (u otros) */ ?>
                            <?php if ($pdfUrl): ?>
                              <a href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">PDF</a>
                            <?php else: ?>
                              <span class="text-muted">PDF —</span>
                            <?php endif; ?>

                            <?php if ($xmlUrl): ?>
                              <a href="<?= htmlspecialchars($xmlUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary ms-1">XML</a>
                            <?php else: ?>
                              <span class="text-muted ms-1">XML —</span>
                            <?php endif; ?>
                          <?php endif; ?>
                        </td>



                        <td>
                          <?php
                          $clsf = 'pendiente';
                          $txtf = 'Pendiente';
                          if ($estatusf == 2) {
                            $clsf = 'rechazado';
                            $txtf = 'Rechazado';
                          } elseif ($estatusf == 3) {
                            $clsf = 'aprobado';
                            $txtf = 'Aprobado';
                          } elseif ($estatusf == 4) {
                            $clsf = 'pendiente';
                            $txtf = 'Comprobante pendiente';
                          }
                          ?>
                          <span class="badge badge-status-compras <?= $clsf ?>"><?= $txtf ?></span>
                        </td>

                        <td>
                          <?php if ($estatusf == 1) { ?>
                            <button class="btn btn-success btn-sm btn-xxs" onclick="evaluarFactura(this, '3', <?= (int)($f['idfactura'] ?? 0) ?>, <?= (int)($sol['idsolicitud'] ?? 0) ?>,'<?= htmlspecialchars($codigoSolicitud)  ?>','<?= htmlspecialchars($email_solicitante)  ?>')">Aprobar </button>
                            <button class="btn btn-danger btn-sm btn-xxs" onclick="evaluarFactura(this, '2', <?= (int)($f['idfactura'] ?? 0) ?> , <?= (int)($sol['idsolicitud'] ?? 0) ?>,'<?= htmlspecialchars($codigoSolicitud)  ?>','<?= htmlspecialchars($email_solicitante)  ?>')">Rechazar</button>
                          <?php } elseif ($estatusf == 2) { ?>
                            <i class="fas fa-times-circle" style="font-size:1.5rem;color:red;"></i>
                          <?php } elseif ($estatusf == 3) { ?>
                            <i class="fas fa-check-circle" style="font-size:1.5rem;color:green;"></i>
                          <?php } elseif ($estatusf == 4) { ?>
                            <i class="fas fa-times-circle" style="font-size:1.5rem;color:orange;"></i>
                          <?php } ?>
                        </td>

                        <td>
                          <textarea class="comentariosJefaturasup form-control form-control-sm comment-area-compras"
                            <?= ($estatusf == 2 || $estatusf == 3 || $estatusf == 4) ? 'readonly' : '' ?>><?= htmlspecialchars($comentariof) ?></textarea>
                        </td>
                        <td><?= htmlspecialchars($sol['usuario_aprobo_compras'] ?? '') ?></td>







                      </tr>
                    <?php
                    endforeach;
                  else:
                    ?>
                    <tr>
                      <td colspan="10" class="text-center text-muted">Sin facturas cargadas.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>


            <?php  } else { ?>



              <table id="tablaConceptos" class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th style="width:70px">#</th>
                    <th style="width:110px">Tipo</th>
                    <th>Proveedor</th>
                    <th style="width:170px">Descripción</th>
                    <th style="width:220px">Subtotal</th>
                    <th style="width:140px">IVA</th>
                    <th style="width:120px">Total</th>
                    <th style="width:220px">Evidencias</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sumSub = 0.0;
                  $sumIva = 0.0;
                  $sumTot = 0.0;

                  if (!empty($arrFacturas)):
                    foreach ($arrFacturas as $idx => $f):

                      $tipo        = strtolower(trim((string)($f['tipo'] ?? '')));  // factura | ticket
                      $folio       = trim((string)($f['folio_factura'] ?? ''));
                      $proveedor   = trim((string)($f['proveedor'] ?? ''));
                      $desc        = trim((string)($f['descripcion'] ?? ''));
                      $fechaCFDI   = fmt_fecha_corta($f['fechafactura'] ?? '');
                      $subtotal    = (float)($f['subtotal'] ?? 0);
                      $iva         = (float)($f['iva'] ?? 0);
                      $total       = (float)($f['total'] ?? 0);
                      $sumSub     += $subtotal;
                      $sumIva     += $iva;
                      $sumTot     += $total;

                      $rutapdf    = trim((string)($f['rutapdf'] ?? ''));
                      $rutaxml    = trim((string)($f['rutaxml'] ?? ''));
                      $pdfUrl     = $rutapdf ? $BASE_FILES_URL . $rutapdf : '';
                      $xmlUrl     = $rutaxml ? $BASE_FILES_URL . $rutaxml : '';

                      $idMaterial = (int)($f['idmaterial'] ?? 0);
                  ?>
                      <tr data-idmaterial="<?= $idMaterial ?>">
                        <td><?= ($idx + 1) ?></td>
                        <td><?= htmlspecialchars(strtoupper($tipo)) ?></td>
                        <td><?= htmlspecialchars($proveedor ?: '—') ?></td>
                        <td><?= htmlspecialchars($desc ?: '—') ?></td>
                        <td class="text-end"><span><?= money_mx($subtotal) ?></span></td>
                        <td class="text-end"><span><?= money_mx($iva) ?></span></td>
                        <td class="text-end"><strong class="text-dark"><?= money_mx($total) ?></strong></td>


                        <!-- Evidencias -->
                        <td class="text-center">
                          <?php if ($tipo === 'ticket'): ?>
                            <?php if ($pdfUrl): ?>
                              <a href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">TICKET</a>
                            <?php else: ?>
                              <button class="btn btn-sm btn-outline-secondary" disabled>TICKET</button>
                            <?php endif; ?>
                          <?php else: /* factura (u otros) */ ?>
                            <?php if ($pdfUrl): ?>
                              <a href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">PDF</a>
                            <?php else: ?>
                              <span class="text-muted">PDF —</span>
                            <?php endif; ?>

                            <?php if ($xmlUrl): ?>
                              <a href="<?= htmlspecialchars($xmlUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary ms-1">XML</a>
                            <?php else: ?>
                              <span class="text-muted ms-1">XML —</span>
                            <?php endif; ?>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php
                    endforeach;
                  else:
                    ?>
                    <tr>
                      <td colspan="10" class="text-center text-muted">Sin facturas cargadas.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>



            <?php  } ?>

          </div>

          <!-- Totales -->
          <div class="totales">
            <div class="box">
              <div class="label">Total comprobado de la solicitud</div>
              <div class="val"><?= money_mx($sumTot) ?></div>
            </div>
          </div>



          <div class="text-center mt-4">
            <a class="btn btn-secondary me-3" style="width: 300px;" href="javascript:void(0);" onclick="window.history.back();">
              <i class="fa fa-arrow-left"></i> REGRESAR
            </a>

            <?php
            if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' && $sol['estado'] >= 8 && $sol['adjunto_facturas'] != 'FINALIZADO') {
            ?>
              <button class="btn btn-success" style="width: 300px;" type="button" onclick="finalizarSolicitud(<?= (int)($sol['idsolicitud'] ?? 0) ?>, '<?= $sol['adjunto_facturas'] ?? '' ?>', '<?= $codigoSolicitud ?>', '<?= $email_solicitante ?>')">
                <i class="fa fa-tasks"></i> Finalizar Solicitud
              </button>
            <?php } ?>
          </div>



        </section>
      <?php }  ?>




    </div>
  </div>
</main>

<?php footerAdmin($data); ?>