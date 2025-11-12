<?php 
    headerAdmin($data); 
    getModal('modalComprobantesPosventaRechazados',$data);
?>

<?php
  $arrSolicitud = $data['arrSolicitud'] ?? [];
  $sol         = $arrSolicitud['solicitud']  ?? [];
  $facturas  = $arrSolicitud['facturas'] ?? [];

  $arrFacturas = $data['arrFacturas'] ?? [];

  $BASE_FILES_URL = base_url() . '/Assets/uploads/posventa/';

  // Helpers locales
  function fmt_fecha_corta($dt){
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
  $nivel = (int)($sol['nivel'] ?? $sol['estado'] ?? $sol['paso_actual'] ?? 2);

  $step1Class = 't-step';
  $step2Class = 't-step';
  $step3Class = 't-step';
  $progressFill = '0%';

  if ($nivel >= 8) {
    $step1Class = 't-step done';
    $step2Class = 't-step done';
    $step3Class = 't-step done';
    $progressFill = '80%';
  } else if ($nivel >= 2) {
    $step1Class = 't-step done';
    $step2Class = 't-step';
    $step3Class = 't-step';
    $progressFill = '40%';
  } else {
    $step1Class = 't-step';
    $step2Class = 't-step';
    $step3Class = 't-step';
    $progressFill = '0%';
  }

  // Helper dinero
  function money_mx($n){ 
    return '$'.number_format((float)$n, 2, '.', ','); 
  }
?>
<style>
  :root{
    /* Paleta corporativa */
    --brand: #ff7a00;
    --brand-600: #e76f00;
    --ok: #16a34a;
    --ok-600:#15803d;
    --bad:#dc3545;
    --soft:#f8fafc;
    --muted:#6b7280;
    --ink:#0f172a;
    --line:#e5e7eb;
    --card:#ffffff;
  }

  /* ---------- Contenedores / tipografía ---------- */
  .title-bar{
    display:flex; align-items:center; justify-content:center;
    gap:10px; padding:16px 14px; margin:10px 0 18px;
    border-radius:14px; background:linear-gradient(180deg,#ffffff 0%, #f7f8fb 100%);
    border:1px solid #eef2f7;
  }
  .title-bar h5{
    margin:0; font-weight:900; letter-spacing:.3px; color:#0b1324;
    text-transform:uppercase; font-size:1rem;
  }
  .title-bar .subtitle{
    display:block; color:#94a3b8; font-weight:700; font-size:.8rem;
    margin-top:2px; letter-spacing:.2px;
  }

  /* ---------- Tarjeta contenedora ---------- */
  .card-flat{
    border:0;
    border-radius:18px;
    box-shadow:0 12px 28px rgba(2,6,23,.06);
    overflow:hidden;
    background:var(--card);
  }
  .card-flat .card-header{
    background:linear-gradient(180deg,#ffffff 0%, #f7f8fb 100%);
    border:0;
    padding:20px 22px;
  }
  .card-flat .card-header h5{
    color:var(--ink);
    font-weight:800;
    letter-spacing:.2px;
  }
  .card-flat .card-header small{
    color:#9aa3af;
    font-weight:600;
  }

  /* ---------- Timeline ---------- */
  .timeline{
    position:relative;
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:12px;
    padding:10px 8px 0;
    margin-bottom:6px
  }
  .timeline::before{
    content:"";
    position:absolute;
    left:10%; right:10%; top:29px;
    height:4px; background:#e9ecef; border-radius:10px;
  }
  .progress-fill{
    position:absolute; left:10%; top:29px; height:4px;
    background:linear-gradient(90deg, var(--brand) 0%, var(--brand-600) 100%);
    border-radius:10px;
    box-shadow:0 0 0 2px rgba(255,122,0,.12), 0 2px 8px rgba(255,122,0,.25);
    transition:width .35s ease;
  }
  .t-step{text-align:center; position:relative}
  .t-badge{
    width:38px; height:38px; border-radius:999px;
    display:inline-flex; align-items:center; justify-content:center;
    font-weight:800; color:#64748b; background:#e9ecef;
    border:3px solid #fff; box-shadow:0 0 0 4px #e9ecef;
  }
  .t-label{
    display:block; margin-top:6px; font-size:.84rem;
    color:#6b7280; font-weight:700;
  }
  .t-step.done .t-badge{
    background:var(--ok); color:#fff; box-shadow:0 0 0 4px rgba(22,163,74,.15)
  }
  .t-step.done .t-label{ color:#065f46 }
  .t-step.active .t-badge{
    background:var(--brand); color:#fff; box-shadow:0 0 0 4px rgba(255,122,0,.2)
  }
  .t-step.active .t-label{ color:#111827 }

  /* ---------- Fichas de información ---------- */
  .info-grid{
    display:grid; grid-template-columns:repeat(3,1fr);
    gap:16px;
  }
  @media (max-width: 992px){ .info-grid{grid-template-columns:repeat(2,1fr)} }
  @media (max-width: 576px){ .info-grid{grid-template-columns:1fr} }
  .info-item{
    background:var(--soft);
    border:1px solid var(--line);
    border-radius:14px;
    padding:14px 16px;
  }
  .info-item small{
    display:block; color:#94a3b8; font-weight:800;
    letter-spacing:.4px; text-transform:uppercase; font-size:.75rem;
  }
  .info-item span{
    display:block; color:var(--ink); font-weight:900;
    font-size:1rem; letter-spacing:.2px;
  }

  /* ---------- Tabla de conceptos / detalle ---------- */
  .section-card{
    background:#fff; border:1px solid #eef2f7; border-radius:16px; padding:14px;
    box-shadow:0 6px 14px rgba(2,6,23,.04);
  }

  .table{
    --cell-y: .6rem;
    font-size:.92rem;
  }
  .table > :not(caption) > * > *{
    vertical-align:middle;
    padding-top:var(--cell-y);
    padding-bottom:var(--cell-y);
  }
  .table thead th{
    background:linear-gradient(180deg, #f3f4f6 0%, #eef2f7 100%) !important;
    color:#334155; text-transform:uppercase; letter-spacing:.35px;
    font-size:.78rem; border-bottom:2px solid #e5e7eb; text-align:center;
  }
  .table tbody td:nth-child(1),
  .table tbody td:nth-child(2),
  .table tbody td:nth-child(3),
  .table tbody td:nth-child(7),
  .table tbody td:nth-child(8),
  .table tbody td:nth-child(9),
  .table tbody td:nth-child(10){
    text-align:center;
  }
  .table tbody tr:nth-child(odd){ background:#fcfcfd }
  .table tbody tr:hover{
    background:#fff7f1;
    box-shadow:inset 0 0 0 9999px rgba(255,122,0,.04);
  }
  td strong.text-dark{
    color:#0b1324 !important; font-weight:900; letter-spacing:.2px;
  }

  /* ---------- Badges de estatus ---------- */
  .badge-status{ display:inline-block; padding:.35rem .6rem; border-radius:10px; font-weight:700; font-size:.78rem; }
  .badge-status.pendiente{ background:#fff7e6; color:#a16207; border:1px solid #ffe2b6; }
  .badge-status.aprobado{ background:#eafaf0; color:#16a34a; border:1px solid #bfe7cf; }
  .badge-status.rechazado{ background:#fdecec; color:#b91c1c; border:1px solid #f6bcbc; }

  /* ---------- Comentario ---------- */
  .comment-area{
    width:100%; min-width:220px; min-height:40px; resize:vertical;
    font-size:.9rem;
    border-radius:10px; border:1px solid var(--line);
  }
  .comment-area:focus{ outline:0; border-color:#cbd5e1; box-shadow:0 0 0 3px rgba(148,163,184,.15); }

  /* ---------- Totales ---------- */
  .totales{
    display:flex; justify-content:flex-end; gap:24px; margin-top:10px;
  }
  .totales .box{
    background:#fff; border:1px dashed #dbe1e8; border-radius:12px;
    padding:14px 18px; min-width:260px;
  }
  .totales .label{
    color:#6b7280; font-size:.83rem; font-weight:700; letter-spacing:.3px;
    text-transform:uppercase;
  }
  .totales .val{
    font-weight:900; font-size:1.25rem; color:#0b1324; letter-spacing:.3px;
  }

  /* ---------- Botón imprimir ---------- */
  .btn-outline-secondary.btn-sm{
    border-radius:10px; font-weight:700;
  }
  .btn-outline-secondary.btn-sm:hover{
    background:#f3f4f6; border-color:#e5e7eb;
  }

  /* ---------- Indicadores ---------- */
  .section-title{
    display:flex; align-items:center; gap:10px;
    padding:12px 14px; border-radius:12px; background:#fff;
    border:1px solid #eef2f7; box-shadow:0 4px 10px rgba(2,6,23,.04);
  }
  .section-title .dot{
    width:10px; height:10px; border-radius:999px; background:var(--brand);
    box-shadow:0 0 0 4px rgba(255,122,0,.15);
  }
  .section-title .pill{
    margin-left:auto; padding:.2rem .5rem; border-radius:999px; font-size:.75rem; font-weight:800;
    color:#0b1324; background:#f3f4f6; border:1px solid #e8edf3;
  }

  .bg-light{ background:#f8f9fa !important; }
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


      <?php if(($sol['adjunto_facturas'] ?? '')=="NO") { ?>
      <!-- Detalle de comprobación -->


      <section class="section-card mt-3">
        <div class="title-bar">
          <h5><i class="fas fa-file-invoice me-2" style="color: var(--brand)"></i>Comprobantes Calificados por Compras</h5>
          <span class="subtitle">Facturas y tickets gestionados</span>
        </div>

        <div class="table-responsive">
          
      


                  <table id="tablaConceptos" class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:70px">#</th>
      
                <th>Material</th>
                <th style="width:220px">Subtotal</th>
                <th style="width:140px">IVA</th>
                <th style="width:120px">Total</th>
                <th style="width:220px">Evidencias</th>
                <th style="width:220px">Estatus</th>
                <th style="width:220px">Comentarios Compras</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $sumSub = 0.0; $sumIva = 0.0; $sumTot = 0.0;

                if (!empty($arrFacturas)):
                  foreach ($arrFacturas as $idx => $f):


                    $folio       = trim((string)($f['folio_factura'] ?? ''));
                    $proveedor   = trim((string)($f['descripcion_material'] ?? ''));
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
                    $comentario = $f['comentarios'];

                    $estatus     = $f['estatus'] ?? 1;

                    $idMaterial = (int)($f['idmaterial'] ?? 0);
              ?>
              <tr data-idmaterial="<?= $idMaterial ?>">
                <td><?= ($idx+1) ?></td>
          
                <td><?= htmlspecialchars($proveedor ?: '—') ?></td>
                <td class="text-end"><span><?= money_mx($subtotal) ?></span></td>
                <td class="text-end"><span><?= money_mx($iva) ?></span></td>
                <td class="text-end"><strong class="text-dark"><?= money_mx($total) ?></strong></td>
          

                <!-- Evidencias -->
<td class="text-center">
  <?php 
    $sinComprobantes = (empty($rutapdf) && empty($rutaxml));

    if ($sinComprobantes): 
  ?>
      <span class="text-muted fw-semibold">Sin comprobantes</span>

  <?php elseif ($tipo === 'ticket'): ?>
      <?php if ($pdfUrl): ?>
        <a href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">TICKET</a>
      <?php else: ?>
        <span class="text-muted">Sin ticket</span>
      <?php endif; ?>

  <?php else: /* factura (u otros) */ ?>
      <?php if ($pdfUrl): ?>
        <a href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">PDF</a>
      <?php else: ?>
        <span class="text-muted">Sin PDF</span>
      <?php endif; ?>

      <?php if ($xmlUrl): ?>
        <a href="<?= htmlspecialchars($xmlUrl) ?>" target="_blank" class="btn btn-sm btn-outline-secondary ms-1">XML</a>
      <?php else: ?>
        <span class="text-muted ms-1">Sin XML</span>
      <?php endif; ?>
  <?php endif; ?>
</td>




                 <td>
                  <?php
                    $cls = 'pendiente'; $txt = 'Pendiente';
                    if ($estatus == 2 || $estatus == 4) { $cls = 'rechazado'; $txt = 'Rechazado'; }
                    elseif ($estatus == 3) { $cls = 'aprobado'; $txt = 'Aprobado'; }
                  ?>
                  <span class="badge badge-status <?= $cls ?>"><?= $txt ?></span>
                </td>

                          <td>
                  <textarea class="form-control form-control-sm " disabled><?= htmlspecialchars($comentario) ?></textarea>
                </td>






              </tr>
              <?php
                  endforeach;
                else:
              ?>
              <tr><td colspan="10" class="text-center text-muted">Sin facturas cargadas.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
   
        </div>

        <!-- Totales -->
        <div class="totales">
          <div class="box">
            <div class="label">Total comprobado de la solicitud</div>
            <div class="val"><?= money_mx($sumTot) ?></div>
          </div>
        </div>
      </section>
      <br>
 

                  <div class="text-center mt-4">
        <button class="btn btn-primary px-4 py-2" onclick="openModalUpdate(<?= (int)($sol['idsolicitud'] ?? 0) ?>,'<?= $codigoSolicitud ?>');">
          <i class="fa fa-upload me-2"></i> Cargar comprobantes
        </button>
    
      <?php }else{ ?>
      

        Tus comprobantes han sido reenviados al área de Compras. Por favor, espera mientras el área correspondiente revisa y valida tus documentos.

      <?php   }  ?>


              
  <a class="btn btn-secondary me-3" style="width: 300px;" href="javascript:void(0);" onclick="window.history.back();">
    <i class="fa fa-arrow-left"></i> REGRESAR
  </a>
</div>





    </div>
  </div>
</main>

<?php footerAdmin($data); ?>
