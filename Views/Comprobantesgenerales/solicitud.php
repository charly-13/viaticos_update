<?php headerAdmin($data);
getModal('modalValidacionuno', $data);
getModal('modalValidacionJefaturaSuperior', $data);
getModal('modalValidacionCompras', $data);
?>
<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-file-text-o"></i> <?= $data['page_title'] ?></h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?= base_url(); ?>/viaticosgenerales"> Viáticos</a></li>
    </ul>
  </div>

  <div class="row"> 
    <div class="col-md-12">

<?php
if (!empty($data['arrSolicitudComprobantes']['viaticosComprobantes'])) {
  $viaticosComprobantes = $data['arrSolicitudComprobantes']['viaticosComprobantes'];

  // Agrupar por conceptoid
  $comprobantesPorConcepto = [];
  foreach ($viaticosComprobantes as $comprobante) {
    $conceptoId = $comprobante['conceptoid'] ?? 0;
    $comprobantesPorConcepto[$conceptoId]['concepto'] = $comprobante['concepto'];
    $comprobantesPorConcepto[$conceptoId]['items'][] = $comprobante;
  }

  // dep($comprobantesPorConcepto);
  // VARIABLES PARA TOTAL GENERAL
  $totalGeneral = 0;
  $contadorGeneral = 0;

  foreach ($comprobantesPorConcepto as $conceptoId => $grupo) {

    // VARIABLES PARA TOTAL POR CONCEPTO/DÍA
    $totalConcepto = 0;
    $contadorConcepto = 0;
?>
      <div class="tile shadow rounded-3 p-4 mb-4">
        <section id="sPedido" class="invoice">
          <div class="row mb-4">
            <div class="col-6">
              <h2 class="page-header">
                <img src="<?= media(); ?>/images/ldr.png" style="height: 100px;">
              </h2>
            </div>
            <div class="col-6 text-end">
              <h5>FOLIO: <?= $grupo['items'][0]['codigo_solicitud'] ?? '' ?></h5>
            </div>
          </div>

          <!-- <h6 style="background-color: #d16032; color: white; font-size: 15px; padding: 25px;">
            COMPROBANTES DE GASTOS
          </h6> -->

          <div class="mb-3 p-3 rounded text-white" style="background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1350&q=80'), linear-gradient(90deg, #e97e2e, #212529); background-size: cover;">
  <h4 class="mb-0"><i class="fas fa-briefcase me-2"></i> COMPROBANTES DE GASTOS</h4>
</div>

        <!-- <div class="mb-3 p-3 rounded text-white" style="background: url('<?= media().'/images/aviones.jpg'?>'), linear-gradient(90deg, #e97e2e, #212529); background-size: cover;">
  <h4 class="mb-0"><i class="fas fa-briefcase me-2"></i> COMPROBANTES DE GASTOS</h4>
</div> -->

          <div class="day-header fs-5 fw-bold my-3" style="background:#343a40; color:white; padding: 8px; border-radius: 4px;">
            <i class="bi bi-folder2-open"></i> <?= $grupo['concepto'] ?>
          </div>

          <div class="row g-3 mb-4">

    <div class="table-responsive">

    <?php 
$sumSubtotal = 0;
$sumIva = 0;
$sumTotal = 0;
?>
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>Día</th>
            <th>Concepto</th>
               <th>Documentos</th>
            <!-- <th>XML</th>
            <th>PDF</th> -->
            <th>Descripción</th>
            <th>Subtotal</th>
            <th>IVA</th>
            <th>Total</th>
            <th>Evaluar</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($grupo['items'] as $item): ?>
            <?php
            $sumSubtotal += $item['subtotal'];
            $sumIva += $item['iva'];
            $sumTotal += $item['total'];
            ?>
            <tr>
                <td><?= htmlspecialchars($item['dia']) ?></td>
                <td><?= htmlspecialchars($item['conceptotexto']) ?></td>

                <!-- XML -->
<td>
  <?php
    $tipo = isset($item['tipo_comprobante']) ? strtolower($item['tipo_comprobante']) : '';

    // Flags de existencia
    $tieneXml = !empty($item['rutaxml']) && $item['rutaxml'] !== 'facturas_Cargadas/undefined.xml';
    $tienePdf = !empty($item['rutapdf']);
  ?>

  <?php if ($tipo === 'factura'): ?>
      <?php if ($tieneXml): ?>
        <a href="<?= media(); ?>/uploads/comprobantes_viaticos_generales/xml/<?= htmlspecialchars($item['rutaxml'], ENT_QUOTES, 'UTF-8') ?>"
           target="_blank" class="btn btn-sm btn-primary">
          Ver XML
        </a>
      <?php else: ?>
        <span class="text-muted">XML no disponible</span>
      <?php endif; ?>

      <?php if ($tienePdf): ?>
        <a href="<?= media(); ?>/uploads/comprobantes_viaticos_generales/pdf/<?= htmlspecialchars($item['rutapdf'], ENT_QUOTES, 'UTF-8') ?>"
           target="_blank" class="btn btn-sm btn-danger">
          Ver PDF
        </a>
      <?php else: ?>
        <span class="text-muted">PDF no disponible</span>
      <?php endif; ?>

  <?php elseif ($tipo === 'ticket'): ?>
      <?php if ($tienePdf): ?>
        <a href="<?= media(); ?>/uploads/comprobantes_viaticos_generales/pdf/<?= htmlspecialchars($item['rutapdf'], ENT_QUOTES, 'UTF-8') ?>"
           target="_blank" class="btn btn-sm btn-warning">
          Ver Ticket
        </a>
      <?php else: ?>
        <span class="text-muted">Ticket no disponible</span>
      <?php endif; ?>

  <?php else: ?>
      <span class="text-muted">No disponible</span>
  <?php endif; ?>
</td>



                <!-- Descripción -->
                <td><?= htmlspecialchars($item['descripcion']) ?></td>

                <!-- Subtotal -->
                <td class="text-end"><?= formatMoney($item['subtotal'], 2) ?></td>

                <!-- IVA -->
                <td class="text-end"><?= formatMoney($item['iva'], 2) ?></td>

                <!-- Total -->
                <td class="text-end"><?= formatMoney($item['total'], 2) ?></td>

                <!-- Botones de evaluación -->
<td class="text-center">
    <?php if ($item['estado_documento'] == 1 && $_SESSION['userData']['email_usuario'] == "astrid.sebastian@ldrsolutions.com.mx") { ?>
        <!-- Mostrar botones si no está aprobado ni rechazado -->
        <button class="btn btn-success btn-sm" onclick="evaluarComprobante(this, '3', <?= $item['idcomprobante'] ?>)">
            Aprobar
        </button>
        <button class="btn btn-danger btn-sm" onclick="evaluarComprobante(this, '2', <?= $item['idcomprobante'] ?>)">
            Rechazar
        </button>
    <?php } elseif ($item['estado_documento'] == 2) { ?>
        <!-- Tache rojo -->
        <i class="fas fa-times-circle" style="font-size: 1.5rem; color: red;"></i>
    <?php } elseif ($item['estado_documento'] == 3) { ?>
        <!-- Palomita verde -->
        <i class="fas fa-check-circle" style="font-size: 1.5rem; color: green;"></i>
    <?php } ?>
</td>



            </tr>
        <?php endforeach; ?>
    </tbody>

    <tfoot class="table-light fw-bold">
        <tr>
            <td colspan="4" class="text-end">TOTAL</td>
            <td class="text-end"><?= formatMoney($sumSubtotal, 2) ?></td>
            <td class="text-end"><?= formatMoney($sumIva, 2) ?></td>
            <td class="text-end"><?= formatMoney($sumTotal, 2) ?></td>
            <td></td>
        </tr>
    </tfoot>
</table>
</div>

          
        
        </div>



        </section>
      </div>
<?php
   // foreach conceptos
}
  // TOTAL GENERAL
?>



    <div class="row d-print-none mt-2">
              <div class="col-12 d-flex justify-content-center btn-spacing-sol">



          <a class="btn btn-secondary" style="width: 300px;" href="javascript:void(0);" onclick="window.history.back();">
  <i class="fa fa-arrow-left"></i> REGRESAR
</a>

              </div>
            </div><BR></BR>










      <div class="tile shadow rounded-3 p-4 mb-4">
  <p class="fw-bold mb-3">DESCARGAR DOCUMENTOS</p>
  <button 
    class="btn btn-primary"
    onclick="descargarZip(<?= $comprobante['viaticoid'] ?>, '<?= $comprobante['codigo_solicitud'] ?>');">
    <i class="bi bi-download me-2"></i> Descargar ZIP
  </button>
</div>
<?php


} else {
?>
      <div class="tile shadow rounded-3 p-4 text-center">
        <section id="sPedido" class="invoice">
          <i class="bi bi-folder-x fs-1 text-secondary mb-3"></i>
          <h4 class="text-muted">No se encontraron comprobantes registrados.</h4>
        </section>
      </div>
<?php
}
?>
    </div>
  </div>
</main>
<?php footerAdmin($data); ?>
