<?php headerAdmin($data);
getModal('modalValidacionJefeDirectovh', $data);
getModal('modalValidacionJefaturaSuperior', $data);
getModal('modalValidacionCompras', $data);
getModal('modalValidacionVuelosCompras', $data);
// echo '<pre>';
// print_r($_SESSION['userData']);
// echo '</pre>';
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
  <?php

  $solicitud = $data['solicitud'] ?? null;
  $solicitudViajes = $data['solicitud'] ?? null;

  if (empty($solicitud)) {

  ?>
    <p class="text-danger">⚠ No se encontró la información de la solicitud.</p>
  <?php
  } else {

    // $usuarioSolicitaEstado = $data['arrSolicitud']['viaticos'];
    // dep($usuarioSolicitaEstado);

    //dep($solicitudViajes);

  ?>

    <div class="container-fluid px-lg-5 px-3">
      <!-- <div class="container-fluid py-4 px-3"> -->
      <div class="card shadow-sm border-0">
        <div class="card-body">

          <!-- TÍTULO -->
          <!-- <h2 class="text-center mb-4 text-primario">
            <i class="bi bi-clipboard-check"></i> Detalle de Solicitud de Viáticos
          </h2> -->

          <div class="mb-5 p-3 rounded text-white" style="background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1350&q=80'), linear-gradient(90deg, #e97e2e, #212529); background-size: cover;">
            <h4 class="mb-0"><i class="fas fa-plane"></i> Detalle de Solicitud de Vuelos & hoteles</h4>
          </div>


          <!-- DATOS PRINCIPALES -->
          <div class="card shadow-sm mb-4 border-0" style="background: linear-gradient(135deg, #fff6f0, #fefefe); border-left: 6px solid var(--color-primario); border-radius: 1rem;">
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-4">
                  <strong class="info-label"><i class="fas fa-file-alt me-1 text-primario"></i> N.º de solicitud:</strong> 
                  <span id="codigo_solicitud_span"><?= $solicitud['codigo_solicitud'] ?></span>

         


                </div>
                <input type="hidden" id="totalComprobado" name="totalComprobado" value="<?= $solicitud['total_comprobado_hoteles'] ?>">
                <input type="hidden" id="idviatico" name="idviatico" value="<?= $solicitud['solicitud_id'] ?>">
                <div class="col-md-4">
                  <strong class="info-label"><i class="fas fa-user me-1 text-primario"></i> Solicitante:</strong> <?= $solicitud['nombre_1'] . ' ' . $solicitud['apellido_paterno'] . ' ' . $solicitud['apellido_materno'] ?>
                </div>
                <div class="col-md-4">
                  <strong class="info-label"><i class="fas fa-sitemap me-1 text-primario"></i> Correo:</strong> <span id="email_solicitante"><?= $solicitud['correo_solicitante'] ?></span>
                </div>
                Tengo este html 
              </div>

              <div class="row mb-3">
                <div class="col-md-4">
                  <strong class="info-label"><i class="fas fa-calendar-alt me-1 text-primario"></i> Fecha de solicitud:</strong> <?= $solicitud['fecha_registro'] ?>
                </div>
                <div class="col-md-4">
                  <?php
                  $tipo = strtolower($solicitud['tipo_solicitud']);
                  $ambito = strtolower($solicitud['tipo_vuelo']);
                  $icono = '';
                  $texto = '';
                  $ambito_vuelo = '';

                  if ($tipo === 'hotel') {
                    $icono = 'fa fa-hotel';
                    $texto = 'Hotel';
                  } elseif ($tipo === 'vuelo') {
                    $icono = 'fa fa-plane';
                    $texto = 'Vuelo';
                  } elseif ($tipo === 'vuelo + hotel' || $tipo === 'hotel + vuelo' || $tipo === 'ambos') {
                    $icono = 'fa fa-suitcase-rolling';
                    $texto = 'Vuelo + Hotel';
                  } else {
                    $icono = 'fa fa-question-circle';
                    $texto = ucfirst($solicitud['tipo_solicitud']);
                  }
                  ?>
                  <strong class="info-label">
                    <i class="<?= $icono ?> me-1 text-primario"></i> Tipo de solicitud:
                  </strong> <?= $texto  ?> 
                </div>
                <div class="col-md-4">


                  <strong class="info-label">
                    <i class="fas fa-calendar-alt me-1 text-primario"></i> Fecha de Nacimiento:
                  </strong>
                  <?= !empty($solicitud['fecha_nacimiento']) ? $solicitud['fecha_nacimiento'] : '' ?>

                </div>
              </div>




              <div class="row mb-3">


              
  <?php if ($solicitud['tipo_solicitud'] === 'vuelo' || $solicitud['tipo_solicitud'] === 'ambos'): ?>

    <div class="col-md-4">
      <strong class="info-label">
        <i class="fas fa-file-alt me-1 text-primario"></i> Ámbito:
      </strong> <?= $ambito ?>
    </div>

<?php endif; ?>





  <?php if (!empty($solicitud['file_visa'])): ?>
    <div class="col-md-4">
      <strong class="info-label">
        <i class="fas fa-file-alt me-1 text-primario"></i> Visa:
      </strong>
      <a href="<?=  base_url() . '/Assets/uploads/documentos_personales/visas/' . $solicitud['file_visa']  ?>" target="_blank">Ver documento</a>
    </div>



  <?php endif; ?>

  <?php if (!empty($solicitud['file_actanacimiento'])): ?>
    <div class="col-md-4">
      <strong class="info-label">
        <i class="fas fa-file-alt me-1 text-primario"></i> Acta de Nacimiento:
      </strong>
      <a href="<?= base_url() . '/Assets/uploads/documentos_personales/actas_passaportes/' . $solicitud['file_actanacimiento'] ?>" target="_blank">Ver documento</a>
    </div>
  <?php endif; ?>

  <?php if (!empty($solicitud['file_pasaporte'])): ?>
    <div class="col-md-4">
      <strong class="info-label">
        <i class="fas fa-file-alt me-1 text-primario"></i> Pasaporte:
      </strong>
      <a href="<?= base_url() . '/Assets/uploads/documentos_personales/actas_passaportes/' . $solicitud['file_pasaporte'] ?>" target="_blank">Ver documento</a>
    </div>
  <?php endif; ?>
</div>




              <!-- <div class="text-end">
                <button class="btn bg-primario text-white">
                  <i class="fas fa-ticket-alt me-1"></i> Consultar pase de abordar
                </button>
              </div> -->
            </div>
          </div>

          <div class="row">
            <!-- Columna 1: Motivo -->

            <!-- Columna 2: Descripción / Actividades -->
            <div class="col-md-12">
              <div class="card shadow-sm mb-4">
                <div class="card-body">

                  <label class="form-label fw-semibold">
                    <i class="bi bi-flag-fill"></i> Motivo del viaje: <?= $solicitud['motivo'] ?>
                  </label>
                  <br>


                  <label class="form-label fw-semibold">
                    <i class="bi bi-person-fill"></i> Actividades o descripción del viaje:
                  </label>
                  <div><?= $solicitud['descripcion'] ?></div>
                </div>
              </div>
            </div>
          </div>


          <!-- COMENTARIOS DE JEFATURAS -->
          <?php if ($solicitud['estado_viatico'] >= '4') { ?>
            <div class="card shadow-sm mb-4">
              <div class="card-body">
                <h5 class="text-primario"><i class="bi bi-chat-left-dots-fill"></i> Observaciones</h5>

                <div class="mb-3">
                  <label class="form-label fw-semibold"><i class="bi bi-person-fill"></i> Jefe Directo:</label>
                  <div class="border p-3 rounded bg-light text-secondary">
                    <?= $solicitud['comentariosjefatura'] ?>
                  </div>
                </div>



                  <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-person-fill"></i> Jefe Superior:</label>
                    <div class="border p-3 rounded bg-light text-secondary">
                      <?= $solicitud['comentariosjefaturasup'] ?>
                    </div>
                  </div>

                                    <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-person-fill"></i> Compras:</label>
                    <div class="border p-3 rounded bg-light text-secondary">
                      <?= $solicitud['comentarioscompras'] ?>
                    </div>
                  </div>
            


















                <?php if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx') {   ?>

                                     <div class="d-flex align-items-center gap-2 w-100">
                         
    <!-- Inputs dinámicos -->
<div class="d-flex flex-column" style="min-width: 260px;">
    <label for="">Centro de Costo Inicial:</label>
  <label for="">DIRECCIÓN</label>
  <input type="hidden" id="ccSeleccionado" name="ccSeleccionado" value="">

<input type="text" class="form-control" value="<?= $solicitud['nombre_direccion_inicial'] ?>" readonly>
  <br>
  <label for="">ÁREA</label>
  <!-- Te recomiendo también selectpicker aquí para uniformidad -->

<input type="text" class="form-control" value="<?= $solicitud['numero_area_centro_costos_inicial'] . '- ' . $solicitud['nombre_centro_inicial'] ?>" readonly>
       
</div>
  </div>
  <br>

                  <!-- <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-person-fill"></i> Centro de costo inicial:</label>
                    <div class="border p-3 rounded bg-light text-secondary" style="min-width: 260px;">
                        <label for="">DIRECCIÓN</label>
                      <input type="text" class="form-control">

                         <label for="">ÁREA</label>
                      <input type="text" class="form-control">
                    
                    </div>
                  </div> -->

                  <!-- <div class="d-flex align-items-center gap-2">
                    <input type="hidden" id="centroCostoSeleccionado" value="<?= $solicitud['centrocostofinalid'] ?>">
                    <input type="hidden" id="idviaticodos" name="idviaticodos" value="<?= $solicitud['solicitud_id'] ?>">
                    <div class="flex-grow-1" style="max-width: 50%;">
                      <select class="form-control selectpicker" data-live-search="true"
                        id="listCentrosCosto" name="listCentrosCosto" required></select>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" id="btnActualizarCC" style="margin: 20px;">
                      <i class="fas fa-sync-alt" aria-hidden="true"></i> Actualizar
                    </button>
                  </div> -->

                    <div class="d-flex align-items-center gap-2 w-100">
                         
    <!-- valores guardados -->
    <input type="hidden" id="centroCostoSeleccionado" value="<?= $solicitud['idcc_area_final'] ?>">
      <input type="hidden" id="direccionescentroCostoSeleccionado" value="<?= $solicitud['id_area_centro_costos'] ?>">
    <input type="hidden" id="idviaticodos" name="idviaticodos" value="<?= $solicitud['solicitud_id'] ?>">
    <!-- Inputs dinámicos -->
<div class="d-flex flex-column" style="min-width: 260px;">
    <label for="">Centro de Costo Final:</label>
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



                <?php }  ?>





              </div>
            </div>
          <?php } ?>



<?php
/* =========================
   PROGRESO DE LA SOLICITUD
   ========================= */

$rolUsuario      = (string)($_SESSION['userData']['id_rol'] ?? '');
$idUsuario       = (string)($_SESSION['userData']['id_usuario'] ?? '');
$estado          = (int)($solicitud['estado_viatico'] ?? 0);
$usuarioSolId    = (string)($solicitud['usuario_id'] ?? '');
$rolSolicitante  = (string)($solicitud['id_rol'] ?? '1'); // MUY IMPORTANTE: rol del dueño de la solicitud

// ¿El que ve la página es el dueño?
$esPropia = ($idUsuario === $usuarioSolId);

// REGLA PRINCIPAL: La timeline SIEMPRE se pinta con base en el ROL DEL SOLICITANTE.
// Esto soluciona el caso: un director viendo solicitud de gerente -> ve 4 pasos.
$rolParaDibujar = $rolSolicitante;

// ====== Helpers de UI (clases e iconos) ======
function render_step($label, $status) {
  // $status: pending | active | done | bad
  $icon = [
    'done'    => '<i class="fa fa-check"></i>',
    'active'  => '<i class="fa fa-spinner fa-spin"></i>',
    'bad'     => '<i class="fa fa-times"></i>',
    'pending' => '<i class="fa fa-file"></i>',
  ][$status] ?? '<i class="fa fa-file"></i>';

  echo '<div class="step '.$status.'">
          <div class="circle">'.$icon.'</div>
          <div class="label">'.htmlspecialchars($label).'</div>
        </div>';
}

/**
 * Devuelve el arreglo de pasos (etiquetas) según el ROL DEL SOLICITANTE
 */
function get_steps_by_role($rol) {
  // Operativo (1) y Gerente (3): 4 pasos (incluye Jefe directo)
  if ($rol === '1' || $rol === '3') {
    return [
      'Enviado',
      'Revisión (Jefe directo)',
      'Validación (Jefe superior)',
      'Autorización (Compras)',
    ];
  }
  // Director (4): 3 pasos (sin Jefe directo)
  if ($rol === '4') {
    return [
      'Enviado',
      'Validación (Jefe superior)',
      'Autorización (Compras)',
    ];
  }
  // Por defecto, usar 4 pasos
  return [
    'Enviado',
    'Revisión (Jefe directo)',
    'Validación (Jefe superior)',
    'Autorización (Compras)',
  ];
}

/**
 * Calcula el estado visual de cada paso según ROL DEL SOLICITANTE y estado_viatico
 * Retorna un arreglo paralelo a las etiquetas: each in {pending, active, done, bad}.
 */
function get_statuses($rol, $estado) {

  // === LÓGICA DE 4 PASOS (Operativos y Gerentes) ===
  if ($rol === '1' || $rol === '3') {
    // [0] Enviado, [1] JD, [2] JSup, [3] Compras
    $s = ['pending','pending','pending','pending'];

    switch ($estado) {
      case 2: // Enviado, JD revisando
        $s[0]='done';
        $s[1]='active';
        break;

      case 4: // Rechazo de JD
        $s[0]='done';
        $s[1]='bad';
        break;

      case 5: // JD aprobado, JSup revisando
        $s[0]='done';
        $s[1]='done';
        $s[2]='active';
        break;

      case 7: // Rechazo de JSup
        $s[0]='done';
        $s[1]='done';
        $s[2]='bad';
        break;

      case 8: // JSup aprobado, Compras revisando
        $s[0]='done';
        $s[1]='done';
        $s[2]='done';
        $s[3]='active';
        break;

      case 9: // Compras rechazó
        $s[0]='done';
        $s[1]='done';
        $s[2]='done';
        $s[3]='bad';
        break;

      case 10: // Todo aprobado
        $s = ['done','done','done','done'];
        break;

      default:
        // Si lo prefieres, puedes marcar "Enviado" como done por defecto si existe solicitud
        // $s[0]='done';
        break;
    }
    return $s;
  }

  // === LÓGICA DE 3 PASOS (Directores) ===
  if ($rol === '4') {
    // [0] Enviado, [1] JSup, [2] Compras
    $s = ['pending','pending','pending'];

    switch ($estado) {
      case 2: // Enviado → JSup gira
      case 5: // Validación superior en curso
        $s[0]='done';
        $s[1]='active';
        break;

      case 7: // Rechazo de JSup
        $s[0]='done';
        $s[1]='bad';
        break;

      case 8: // JSup aprobado → Compras girando
        $s[0]='done';
        $s[1]='done';
        $s[2]='active';
        break;

      case 9: // Compras rechazó
        $s[0]='done';
        $s[1]='done';
        $s[2]='bad';
        break;

      case 10: // Todo aprobado
        $s = ['done','done','done'];
        break;

      default:
        // $s[0]='done';
        break;
    }
    return $s;
  }

  // Fallback: usa la lógica de 4 pasos
  return get_statuses('1', $estado);
}

$labels   = get_steps_by_role($rolParaDibujar);
$statuses = get_statuses($rolParaDibujar, $estado);
?>








          <!-- PROGRESO DE LA SOLICITUD -->
          <h5 class="mb-4 text-primario"><i class="bi bi-graph-up-arrow"></i> Progreso de la Solicitud</h5>


          <!-- TRACK -->
<div class="progress-track">
  <?php foreach ($labels as $i => $lbl) {
    render_step($lbl, $statuses[$i] ?? 'pending');
  } ?>
</div>






























































          <div class="separador"></div>
          <?php if ($solicitud['tipo_solicitud'] == 'hotel') { ?>
            <!-- ITINERARIO -->
            <h5 class="mb-4 text-primario"><i class="fas fa-map-marker-alt"></i> Itinerario de Estancia</h5>
          <?php } else { ?>
            <!-- ITINERARIO -->
            <h5 class="mb-4 text-primario"><i class="fas fa-map-marker-alt"></i> Itinerario del Viaje</h5>
          <?php

          } ?>



          <div class="timeline">

            <?php
            // dep($solicitud);
            if ($solicitud['tipo_solicitud'] == 'ambos') {  
              
                $ambitoVueloHotel = strtolower($solicitud['tipo_vuelo']);
              ?>

              <?php foreach ($solicitud['tramos'] as $index => $tramo): ?>
                <?php

                if ($solicitudViajes['ambito'] == 'internacional') {
                  $origen = ($tramo['pais_origen']);
                  $destino = ($tramo['pais_destino']);
                  $origenAeropuerto = ($tramo['origen_paisaeropuerto']);
                  $origenDestino = ($tramo['destino_paisaeropuerto']);
                } else {
                  $origen = ($tramo['estado_origen']);
                  $destino = ($tramo['estado_destino']);
                  $origenAeropuerto = ($tramo['aeropuerto_origen']);
                  $origenDestino = ($tramo['aeropuerto_destino']);
                }

                // Obtener nombres con funciones auxiliares
                // $origen = ($tramo['estado_origen']);
                // $destino = ($tramo['estado_destino']);

                //   $destino = ($tramo['destino_estadoid']);
                $salida = date('d/m/Y — h:i A', strtotime($tramo['salida_estimada']));
                $llegada = date('d/m/Y — h:i A', strtotime($tramo['llegada_estimada']));
                $hotel = $tramo['hotel'] ?? null;
                $tramoId = $tramo['idsolicitud'];
                ?>

                <div class="timeline-item">
                  <div class="card card-vuelo shadow-sm mb-3">
                    <div class="card-body">
                      <h5><i class="fas fa-plane-departure timeline-icon"></i>
                        <strong>Vuelo <?= $index + 1 ?> : <?= $origen ?> ➝ <?= $destino ?></strong>
                      </h5>

                      <p><span class="text-white-50"><i class="fas fa-clock me-1"></i> Salida estimada:</span> <?= $salida ?></p>
                      <p><span class="text-white-50"><i class="fas fa-clock me-1"></i> Llegada estimada:</span> <?= $llegada ?></p>

                      <p>
                        <span class="text-white-50"><i class="fas fa-plane me-1"></i> Aeropuerto de origen:</span> <?= $origenAeropuerto ?>
                        ➡️
                        <span class="text-white-50"><i class="fas fa-map-marker-alt ms-2 me-1"></i> Aeropuerto de destino:</span> <?= $origenDestino ?>
                      </p>

                      <div class="contenedor-imagenes-propuestas">
                        <?php if (!empty($tramo['imgpropuestauno'])): ?>
                          <a href="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestauno'] ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#modalImagenUno">
                            <img src="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestauno'] ?>"
                              class="img-thumbnail shadow-sm" />
                          </a>
                        <?php endif; ?>

                        <?php if (!empty($tramo['imgpropuestados'])): ?>
                          <a href="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestados'] ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#modalImagenDos">
                            <img src="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestados'] ?>"
                              class="img-thumbnail shadow-sm" />
                          </a>
                        <?php endif; ?>

                        <?php if (!empty($tramo['imgpropuestatres'])): ?>
                          <a href="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestatres'] ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#modalImagenTres">
                            <img src="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestatres'] ?>"
                              class="img-thumbnail shadow-sm" />
                          </a>
                        <?php endif; ?>
                      </div>









                      <hr class="text-white-50">

                      <?php if (empty($tramo['comprobante']) && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx'):


                      ?>


                        <!-- COMPROBANTE VUELO -->
                        <input type="file" id="comprobante_vuelo_<?= $index ?>" class="d-none" accept=".pdf,image/*"
                          onchange="mostrarPreview('comprobante_vuelo_<?= $index ?>', 'preview_vuelo_<?= $index ?>')">
                        <div id="preview_vuelo_<?= $index ?>" class="mt-2"></div>

                        <input type="text" class="form-control my-2" id="folio_vuelo_<?= $index ?>" autocomplete="off" placeholder="Clave Reservación">
                        <textarea class="form-control my-2" id="comentario_vuelo_<?= $index ?>" rows="2"
                          placeholder="Comentarios del vuelo..."></textarea>

                        <button type="button" class="btn btn-adjuntar mb-2"
                          onclick="document.getElementById('comprobante_vuelo_<?= $index ?>').click()">
                          <i class="fa fa-paperclip"></i> Adjuntar comprobante del vuelo
                        </button>

                        <button class="btn btn-success btn-save-vuelo w-100"
                          onclick="guardarComprobanteVuelo(<?= $tramoId ?>, <?= $index ?>, <?= $solicitud['solicitud_id'] ?>, '<?= $solicitud['correo_solicitante'] ?>')">
                          <i class="bi bi-save"></i> Guardar Vuelo
                        </button>

                        <!-- codigo para cobranza adjunte comprobanjtes  -->

                      <?php else:  ?>
                        <!-- Si YA existe un comprobante -->
                        <?php if (!empty($tramo['comprobante'])): ?>
                          <div class="alert alert-secondary">
                            <strong>Pase de Abordar Disponible:</strong>
                            <br>
                            <a href="<?= base_url() . '/Assets/uploads/comprobantes_vuelos/' . $tramo['comprobante'] ?>" target="_blank" class="btn bg-primario text-white btn-sm mt-2">
                              <i class="fa fa-eye"></i> Ver Comprobante
                            </a>


                            <?php if (!empty($tramo['folio'])): ?>
                              <p><strong>Clave Reservación: </strong> <?= htmlspecialchars($tramo['folio']) ?></p>
                            <?php endif; ?>

                            <?php if (!empty($tramo['comentarios'])): ?>


                              <p><strong>Observaciones del área de Compras: </strong><?= nl2br(htmlspecialchars($tramo['comentarios'])) ?></p>

                            <?php endif; ?>


                          </div>


                          <!-- Adjuntos -->
                          <div class="mt-3 p-3 rounded shadow-sm bg-light border border-danger position-relative ">


                            <?php if ($tramo['cargo_facturas'] == '0' && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' && !($ambitoVueloHotel == 'redondo' && $index == 0)) { ?>


                              <h6 class="mb-3 text-danger">
                                <i class="fa fa-file-upload me-1"></i> Adjuntar comprobantes (XML y PDF) correspondientes al vuelo con la clave de reservación: <?= htmlspecialchars($tramo['folio']) ?>
                              </h6>
                              <table class="table table-bordered text-center align-middle" id="tablaFacturas<?= $index + 1 ?>">
                                <thead class="table-light">
                                  <tr>
                                    <th>#</th>
                                    <th>XML</th>
                                    <th>PDF</th>
                                    <th>Descripción</th>
                                    <th>Subtotal</th>
                                    <th>IVA</th>
                                    <th>Total</th>
                                    <th>Acciones</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <!-- Las filas se agregarán dinámicamente -->
                                </tbody>
                                <tfoot>
                                  <tr class="table-secondary">
                                    <th colspan="4">Totales
                                      <input type="hidden" name="tramoid" class="tramoid" value="<?= $tramo['idsolicitud'] ?>">
                                      <input type="hidden" class="sumatoriaTotal" id="sumatoriaTotal">
                                      <input type="hidden" class="totalComprobado" id="totalComprobado" value="<?= $solicitud['total_comprobado_vuelos'] ?>">
                                      <input type="hidden" class="viaticoid" id="viaticoid" value="<?= $solicitud['solicitud_id'] ?>">
                                    </th>
                                    <th class="subtotalGeneral">$0.00</th>
                                    <th class="ivaGeneral">$0.00</th>
                                    <th class="totalGeneral">$0.00 </th>
                                    <th></th>
                                  </tr>
                                </tfoot>
                              </table>


                              <button class="btn btn-sm btn-outline-danger mb-3" onclick="agregarFila(<?= $index + 1 ?>)">
                                <i class="fa fa-plus"></i> Agregar factura
                              </button>

                              <div class="d-flex justify-content-end">
                                <!-- <button class="btn btn-success mt-2" onclick="guardarFacturas(<?= $tramo['idsolicitud'] ?>)">
        <i class="fa fa-save"></i> Guardar Facturas
      </button> -->
                                <button class="btn btn-primary guardar-facturas" data-index="<?= $index + 1 ?>">Guardar facturas</button>
                              </div>


                            <?php  } else if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' && !($ambitoVueloHotel == 'redondo' && $index == 0)) { ?>

                              <h6 class="mb-3 text-danger">
                                <i class="fas fa-paperclip me-1"></i> Comprobantes (XML y PDF) correspondientes al vuelo con la clave de resrvación: <?= htmlspecialchars($tramo['folio']) ?>
                              </h6>
                              <table class="table table-bordered text-center align-middle" id="tablaFacturas<?= $index + 1 ?>">
                                <thead class="table-light">
                                  <tr>
                                    <th>#</th>
                                    <th>XML</th>
                                    <th>PDF</th>
                                    <th>Descripción</th>
                                    <th>Subtotal</th>
                                    <th>IVA</th>
                                    <th>Total</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                  $sumaSubtotal = 0;
                                  $sumaIva = 0;
                                  $sumaTotal = 0;
                                  ?>
                                  <?php if (!empty($tramo['facturas_cargadas'])): ?>
                                    <?php foreach ($tramo['facturas_cargadas'] as $i => $factura): ?>
                                      <?php
                                      $sumaSubtotal += floatval($factura['subtotal']);
                                      $sumaIva += floatval($factura['iva']);
                                      $sumaTotal += floatval($factura['total']);
                                      ?>
                                      <tr data-id="<?= $i + 1 ?>">
                                        <td><?= $i + 1 ?></td>
                                        <td>
                                          <?php if (!empty($factura['rutaxml'])): ?>
                                            <a href="<?= base_url() ?>/Assets/uploads/facturas_vuelos/<?= $factura['rutaxml'] ?>" target="_blank">Ver XML</a>
                                          <?php else: ?>
                                            No adjunto
                                          <?php endif; ?>
                                        </td>
                                        <td>
                                          <?php if (!empty($factura['rutapdf'])): ?>
                                            <a href="<?= base_url() ?>/Assets/uploads/facturas_vuelos/<?= $factura['rutapdf'] ?>" target="_blank">Ver PDF</a>
                                          <?php else: ?>
                                            No adjunto
                                          <?php endif; ?>
                                        </td>
                                        <td><?= $factura['descripcion'] ?? '' ?></td>
                                        <td class="text-end">$<?= number_format($factura['subtotal'], 2) ?></td>
                                        <td class="text-end">$<?= number_format($factura['iva'], 2) ?></td>
                                        <td class="text-end">$<?= number_format($factura['total'], 2) ?></td>
                                      </tr>
                                    <?php endforeach; ?>
                                  <?php endif; ?>
                                </tbody>
                                <tfoot>
                                  <tr class="table-secondary">
                                    <th colspan="4">
                                      Totales
                                      <input type="hidden" name="tramoid" class="tramoid" value="<?= $tramo['idsolicitud'] ?>">
                                    </th>
                                    <th class="subtotalGeneral">$<?= number_format($sumaSubtotal, 2) ?></th>
                                    <th class="ivaGeneral">$<?= number_format($sumaIva, 2) ?></th>
                                    <th class="totalGeneral">$<?= number_format($sumaTotal, 2) ?></th>
                                  </tr>
                                </tfoot>
                              </table>


                            <?php } ?>


                          </div>




                          <?php if ($tramo['nombrexml'] != null) { ?>
                            <div class="mt-2 text-dark small">
                              <div class="card border-success bg-white shadow-sm">
                                <div class="card-body p-2">
                                  <h6 class="text-success mb-2">
                                    <i class="fa fa-check-circle me-1" aria-hidden="true"></i> Datos extraídos del XML
                                  </h6>
                                  <ul class="mb-0 small">
                                    <li><strong>Total:</strong> <?= formatMoney($tramo['total']) ?></li>
                                    <li><strong>Subtotal:</strong> <?= formatMoney($tramo['subtotal']) ?></li>
                                    <li><strong>RFC Emisor:</strong> <?= $tramo['rfc'] ?></li>
                                    <li><strong>Fecha:</strong> <?= $tramo['fecha'] ?></li>
                                  </ul>
                                </div>
                              </div>
                            </div>

                          <?php  } ?>




                          <!-- Resultado del análisis XML -->
                          <div id="xmlInfoVuelo_<?= $index ?>" class="mt-2 text-dark small"></div>






                        <?php endif; ?>

                      <?php endif; ?>





                      <?php if ($tramo['desea_hotel'] && $hotel):


                        if ($solicitudViajes['ambito'] == 'internacional') {
                          $nombreHotel =  $hotel['pais_hotel'];
                        } else {


                          // $nombreHotel = !empty($hotel['hotel']) ? $hotel['hotel'] : (!empty($hotel['hotel_otro']) ? $hotel['hotel_otro'] : 'Verificar el nombre del hotel capturado');

                          $nombreHotel = (isset($hotel['hotel']) && $hotel['hotel'] == 'Sin asignar') ? (!empty($hotel['hotel_otro']) ? $hotel['hotel_otro'] : 'Verificar el nombre del hotel capturado') : (!empty($hotel['hotel']) ? $hotel['hotel'] : 'Verificar el nombre del hotel capturado');
                        }




                        $hotelDestino = '';

                        // Verifica primero si hay algo en 'estado_hotel'
                        if (isset($hotel['estado_hotel']) && trim($hotel['estado_hotel']) !== '') {
                          $hotelDestino = trim($hotel['estado_hotel']);
                        }
                        // Si no, intenta con 'estado_destino'
                        elseif (isset($hotel['estado_destino']) && trim($hotel['estado_destino']) !== '') {
                          $hotelDestino = trim($hotel['estado_destino']);
                        }
                        // Si ninguno tiene valor, muestra mensaje de advertencia
                        else {
                          $hotelDestino = 'Verificar el Estado del hotel capturado';
                        }

                      ?>
                        <div class="hotel-info mt-3 ">

                          <div class="text-center mb-3 p-2 bg-warning bg-opacity-25 border-start border-4 border-warning rounded shadow-sm">
                            <strong><i class="fas fa-exclamation-circle me-2 text-warning"></i>El usuario ha solicitado servicio de hospedaje para este tramo.</strong>
                          </div>



                          <p><strong><i class="fas fa-building me-1"></i> Hotel:</strong> <?= $nombreHotel ?></p>
                          <p>
                            <strong><i class="fas fa-sign-in-alt me-1"> </i> Check-in:</strong> <?= date('d/m/Y — h:i A', strtotime($hotel['fecha_entrada'])) ?> |
                            <strong><i class="fas fa-sign-out-alt me-1"> </i> Check-out:</strong> <?= date('d/m/Y — h:i A', strtotime($hotel['fecha_salida'])) ?>
                          </p>
                          <p><strong><i class="fas fa-coins me-1"> </i> Monto Asignado por la empresa:</strong> <?= formatMoney($hotel['monto_disponible']) ?></p>
                          <!-- <p><strong><i class="fas fa-map-marker-alt me-1"> </i> Estado del Hotel:</strong> <?= $hotelDestino ?></p> -->

                          <?php if (!empty($hotel['folio'])): ?>
                            <p><strong>Folio o número de reservación:</strong> <?= htmlspecialchars($hotel['folio']) ?></p>
                          <?php endif; ?>


                          <?php if (empty($hotel['comprobante']) && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx'):  ?>

                            <input type="file" id="comprobante_hotel_<?= $index ?>" class="d-none" accept=".pdf,image/*"
                              onchange="mostrarPreview('comprobante_hotel_<?= $index ?>', 'preview_hotel_<?= $index ?>')">
                            <div id="preview_hotel_<?= $index ?>" class="mt-2"></div>

                            <input type="text" class="form-control my-2" id="folio_hotel_<?= $index ?>" placeholder="Folio o número de reservación">
                            <textarea class="form-control my-2" id="comentario_hotel_<?= $index ?>" rows="2"
                              placeholder="Comentarios del hotel..."></textarea>

                            <button type="button" class="btn btn-adjuntar mb-2 bg-black"
                              onclick="document.getElementById('comprobante_hotel_<?= $index ?>').click()">
                              <i class="fa fa-paperclip"></i> Adjuntar comprobante de hotel
                            </button>

                            <button class="btn btn-success w-100"
                              onclick="guardarHotel(<?= $hotel['idsolicitud'] ?>, <?= $index ?>,  <?= $solicitud['solicitud_id'] ?>, '<?= $solicitud['correo_solicitante'] ?>')">
                              <i class="bi bi-save"></i> Guardar hotel
                            </button>

                          <?php else:  ?>
                            <!-- Si YA existe un comprobante -->
                            <?php if (!empty($hotel['comprobante'])): ?>
                              <div class="alert alert-secondary">
                                <strong>Pase de reservación Disponible:</strong>


                                <br>



                                <a href="<?= base_url() . '/Assets/uploads/comprobantes_hoteles/' . $hotel['comprobante'] ?>" target="_blank" class="btn bg-primario text-white btn-sm mt-2">
                                  <i class="fa fa-eye"></i> Ver Comprobante
                                </a>
                                <?php if ($hotel['nombrexml'] != null) { ?>

                                  <a href="<?= base_url() . '/Assets/uploads/facturas_vuelos_hotel/' . $hotel['nombrexml'] ?>" target="_blank" class="btn bg-danger text-white btn-sm mt-2">
                                    <i class="fa fa-eye"></i> Ver Factura (XML)
                                  </a>

                                <?php   } ?>

                                <?php if ($hotel['nombrepdf'] != null) { ?>


                                  <a href="<?= base_url() . '/Assets/uploads/facturas_vuelos_hotel/' . $hotel['nombrepdf'] ?>" target="_blank" class="btn bg-secondary text-white btn-sm mt-2">
                                    <i class="fa fa-eye"></i> Ver Factura
                                  </a>

                                <?php   } ?>

                                <!-- Inputs de XML y PDF -->

                                <?php if ($hotel['nombrexml'] == null && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' || $hotel['total'] == null && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx') { ?>
                                  <!-- Adjuntos -->
                                  <div class="mt-3 p-3 rounded shadow-sm bg-light border border-danger position-relative">
                                    <h6 class="mb-3 text-danger">
                                      <i class="fa fa-file-upload me-1"></i> Adjuntar Facturas (XML y PDF)
                                    </h6>

                                    <input type="hidden" id="totalComprobadoHotel_<?= $index ?>" name="totalComprobadoHotel_<?= $index ?>" value="<?= $solicitud['total_comprobado_hoteles'] ?>">

                                    <label class="form-label">Adjuntar XML:</label>
                                    <input type="file" class="form-control form-control-sm mb-2 input-xml-hotel" id="comprobante_xml_<?= $index ?>" data-hotel-id="<?= $index ?>" accept=".xml">

                                    <label class="form-label">Adjuntar PDF:</label>
                                    <input type="file" class="form-control form-control-sm mb-2" accept=".pdf" id="comprobante_pdf_<?= $index ?>">

                                    <button type="button" class="btn btn-danger btn-sm" onclick="guardarXMLHotel(<?= $hotel['idsolicitud'] ?>, <?= $index ?>, <?= $solicitud['solicitud_id'] ?>)">
                                      <i class="fa fa-upload" aria-hidden="true"></i> Adjuntar Documentos
                                    </button>
                                  </div>

                                <?php   } ?>


                                <?php if ($hotel['nombrexml'] != null) { ?>
                                  <div class="mt-2 text-dark small">
                                    <div class="card border-success bg-white shadow-sm">
                                      <div class="card-body p-2">
                                        <h6 class="text-success mb-2">
                                          <i class="fa fa-check-circle me-1" aria-hidden="true"></i> Datos extraídos del XML
                                        </h6>
                                        <ul class="mb-0 small">
                                          <li><strong>Total:</strong> <?= formatMoney($hotel['total']) ?></li>
                                          <li><strong>Subtotal:</strong> <?= formatMoney($hotel['subtotal']) ?></li>
                                          <li><strong>RFC Emisor:</strong> <?= $hotel['rfc'] ?></li>
                                          <li><strong>Fecha:</strong> <?= $hotel['fecha'] ?></li>
                                        </ul>
                                      </div>
                                    </div>
                                  </div>

                                <?php   } ?>
                                <!-- Resultado del análisis XML -->
                                <div id="xmlInfo_<?= $index ?>" class="mt-2 text-dark small"></div>





                              </div>
                            <?php endif; ?>



                            <?php if (!empty($hotel['comentarios'])): ?>
                              <div class=" p-2 rounded border">
                                <strong>Observaciones del área de Compras</strong>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($hotel['comentarios'])) ?></p>
                              </div>
                            <?php endif; ?>
                          <?php endif; ?>




                        </div>
                      <?php else: ?>
                        <div class="text-white-50 fst-italic mt-2">
                          <i class="fas fa-info-circle"></i> No se requiere hospedaje para este tramo.
                        </div>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>



              <?php endforeach; ?>

            <?php } else if ($solicitud['tipo_solicitud'] == 'hotel') { ?>


              <?php
              // dep($solicitud['hoteles']);
              foreach ($solicitud['hoteles'] as $index => $hotel):

                $hotelDestino = '';

                // Verifica primero si hay algo en 'estado_hotel'
                if (isset($hotel['estado_hotel']) && trim($hotel['estado_hotel']) !== '') {
                  $hotelDestino = trim($hotel['estado_hotel']);
                }
                // Si no, intenta con 'estado_destino'
                elseif (isset($hotel['estado_destino']) && trim($hotel['estado_destino']) !== '') {
                  $hotelDestino = trim($hotel['estado_destino']);
                }
                // Si ninguno tiene valor, muestra mensaje de advertencia
                else {
                  $hotelDestino = 'Verificar el Estado del hotel capturado';
                }




                $hotelCapturado = '';


                // Verifica primero si hay algo en 'estado_hotel'
                if (isset($hotel['hotel']) && trim($hotel['hotel']) !== '') {
                  $hotelCapturado = trim($hotel['hotel']);
                }
                // Si no, intenta con 'estado_destino'
                elseif (isset($hotel['hotel_otro']) && trim($hotel['hotel_otro']) !== '') {
                  $hotelCapturado = trim($hotel['hotel_otro']);
                }
                // Si ninguno tiene valor, muestra mensaje de advertencia
                else {
                  $hotelCapturado = 'Verificar el hotel capturado';
                }
              ?>





                <div class="timeline-item">
                  <div class="card card-solo-hotel shadow-sm mb-3">
                    <div class="card-body">
                      <h5><i class="fas fa-hotel timeline-icon"></i>
                        <strong><?= $hotelDestino ?></strong>
                      </h5>
                      <!-- <h5><i class="bi bi-geo-alt-fill"></i> <?= $hotel ?></h5> -->
                      <p><span class="text-white-50">Hotel:</span> <?= $hotelCapturado ?></p>
                      <p><span class="text-white-50">Check-in:</span> <?= date('d/m/Y — h:i A', strtotime($hotel['fecha_entrada'])) ?> | <span class="text-white-50">Check-out:</span> <?= date('d/m/Y — h:i A', strtotime($hotel['fecha_salida'])) ?></p>
                      <!-- <p><span class="text-white-50">Estado:</span> <?= $hotelDestino ?></p> -->


                      <p><strong><i class="fas fa-coins me-1"> </i> Monto Asignado por la empresa:</strong> <?= formatMoney($hotel['monto_disponible']) ?></p>









                      <?php if (empty($hotel['comprobante']) && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx'):  ?>

                        <input type="file" id="comprobante_hotel_<?= $index ?>" class="d-none" accept=".pdf,image/*"
                          onchange="mostrarPreview('comprobante_hotel_<?= $index ?>', 'preview_hotel_<?= $index ?>')">
                        <div id="preview_hotel_<?= $index ?>" class="mt-2"></div>

                        <input type="text" class="form-control my-2" id="folio_hotel_<?= $index ?>" autocomplete="off" placeholder="Folio o número de reservación">
                        <textarea class="form-control my-2" id="comentario_hotel_<?= $index ?>" rows="2"
                          placeholder="Comentarios del hotel..."></textarea>

                        <button type="button" class="btn btn-adjuntar mb-2 bg-black"
                          onclick="document.getElementById('comprobante_hotel_<?= $index ?>').click()">
                          <i class="fa fa-paperclip"></i> Adjuntar comprobante de hotel
                        </button>

                        <button class="btn btn-success w-100"
                          onclick="guardarHotel(<?= $hotel['idsolicitud'] ?>, <?= $index ?>,  <?= $solicitud['solicitud_id'] ?>, '<?= $solicitud['correo_solicitante'] ?>')">
                          <i class="bi bi-save"></i> Guardar hotel
                        </button>

                      <?php else: ?>
                        <!-- Si YA existe un comprobante -->
                        <!-- Si YA existe un comprobante -->
                        <?php if (!empty($hotel['comprobante'])): ?>
                          <div class="alert alert-secondary">
                            <strong>Pase de Abordar Disponible:</strong>
                            <br>
                            <a href="<?= base_url() . '/Assets/uploads/comprobantes_hoteles/' . $hotel['comprobante'] ?>" target="_blank" class="btn bg-primario text-white btn-sm mt-2">
                              <i class="fa fa-eye"></i> Ver Comprobante
                            </a>


                            <?php if ($hotel['nombrexml'] != null) { ?>

                              <a href="<?= base_url() . '/Assets/uploads/facturas_vuelos_hotel/' . $hotel['nombrexml'] ?>" target="_blank" class="btn bg-danger text-white btn-sm mt-2">
                                <i class="fa fa-eye"></i> Ver Factura (XML)
                              </a>

                            <?php   } ?>

                            <?php if ($hotel['nombrepdf'] != null) { ?>


                              <a href="<?= base_url() . '/Assets/uploads/facturas_vuelos_hotel/' . $hotel['nombrepdf'] ?>" target="_blank" class="btn bg-secondary text-white btn-sm mt-2">
                                <i class="fa fa-eye"></i> Ver Factura
                              </a>

                            <?php   } ?>

                            <?php if (!empty($hotel['folio'])): ?>
                              <p><strong>Folio o número de reservación:</strong> <?= htmlspecialchars($hotel['folio']) ?></p>
                            <?php endif; ?>

                            <?php if (!empty($hotel['comentarios'])): ?>
                              <p><strong>Comentarios:</strong> <?= htmlspecialchars($hotel['comentarios']) ?></p>
                            <?php endif; ?>

                          </div>


                          <?php if ($hotel['nombrexml'] == null && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx') { ?>
                            <!-- Adjuntos -->
                            <div class="mt-3 p-3 rounded shadow-sm bg-light border border-danger position-relative">
                              <h6 class="mb-3 text-danger">
                                <i class="fa fa-file-upload me-1"></i> Adjuntar Facturas (XML y PDF)
                              </h6>

                              <input type="hidden" id="totalComprobadoHotel_<?= $index ?>" name="totalComprobadoHotel_<?= $index ?>" value="<?= $solicitud['total_comprobado_hoteles'] ?>">

                              <label class="form-label">Adjuntar XML:</label>
                              <input type="file" class="form-control form-control-sm mb-2 input-xml-hotel" id="comprobante_xml_<?= $index ?>" data-hotel-id="<?= $index ?>" accept=".xml">

                              <label class="form-label">Adjuntar PDF:</label>
                              <input type="file" class="form-control form-control-sm mb-2" accept=".pdf" id="comprobante_pdf_<?= $index ?>">

                              <button type="button" class="btn btn-danger btn-sm" onclick="guardarXMLHotel(<?= $hotel['idsolicitud'] ?>, <?= $index ?>, <?= $solicitud['solicitud_id'] ?>)">
                                <i class="fa fa-upload" aria-hidden="true"></i> Adjuntar Documentos
                              </button>
                            </div>

                          <?php  } ?>

                          <?php if ($hotel['nombrexml'] != null) { ?>
                            <div class="mt-2 text-dark small">
                              <div class="card border-success bg-white shadow-sm">
                                <div class="card-body p-2">
                                  <h6 class="text-success mb-2">
                                    <i class="fa fa-check-circle me-1" aria-hidden="true"></i> Datos extraídos del XML
                                  </h6>
                                  <ul class="mb-0 small">
                                    <li><strong>Total:</strong> <?= formatMoney($hotel['total']) ?></li>
                                    <li><strong>Subtotal:</strong> <?= formatMoney($hotel['subtotal']) ?></li>
                                    <li><strong>RFC Emisor:</strong> <?= $hotel['rfc'] ?></li>
                                    <li><strong>Fecha:</strong> <?= $hotel['fecha'] ?></li>
                                  </ul>
                                </div>
                              </div>
                            </div>

                          <?php   } ?>
                          <!-- Resultado del análisis XML -->
                          <div id="xmlInfo_<?= $index ?>" class="mt-2 text-dark small"></div>






                        <?php endif; ?>

                        <?php if (!empty($tramo['folio'])): ?>
                          <p><strong>Folio o número de reservación:</strong> <?= htmlspecialchars($tramo['folio']) ?></p>
                        <?php endif; ?>

                        <?php if (!empty($tramo['comentarios'])): ?>
                          <div class=" p-2 rounded border">
                            <strong>Observaciones del área de Compras</strong>
                            <p class="mb-0"><?= nl2br(htmlspecialchars($tramo['comentarios'])) ?></p>
                          </div>
                        <?php endif; ?>
                      <?php endif; ?>









                    </div>
                  </div>
                </div>

              <?php endforeach; ?>

            <?php } else if ($solicitud['tipo_solicitud'] == 'vuelo') { ?>


              <?php foreach ($solicitud['tramos'] as $index => $tramo): ?>
               
                
                <?php
                $ambitoVuelo = strtolower($solicitud['tipo_vuelo']);
                // Obtener nombres con funciones auxiliares
                // $origen = ($tramo['estado_origen']);
                // $destino = ($tramo['estado_destino']);
                // $origenAeropuerto = ($tramo['aeropuerto_origen']);
                // $origenDestino = ($tramo['aeropuerto_destino']);

                if ($solicitudViajes['ambito'] == 'internacional') {
                  $origen = ($tramo['pais_origen']);
                  $destino = ($tramo['pais_destino']);
                  $origenAeropuerto = ($tramo['origen_paisaeropuerto']);
                  $origenDestino = ($tramo['destino_paisaeropuerto']);
                } else {
                  $origen = ($tramo['estado_origen']);
                  $destino = ($tramo['estado_destino']);
                  $origenAeropuerto = ($tramo['aeropuerto_origen']);
                  $origenDestino = ($tramo['aeropuerto_destino']);
                }

                //   $destino = ($tramo['destino_estadoid']);
                $salida = date('d/m/Y — h:i A', strtotime($tramo['salida_estimada']));
                $llegada = date('d/m/Y — h:i A', strtotime($tramo['llegada_estimada']));
                $hotel = $tramo['hotel'] ?? null;
                $tramoId = $tramo['idsolicitud'];
                ?>
                  <div class="timeline-item">
                  <div class="card card-vuelo shadow-sm mb-3">
                    <div class="card-body">
                      <h5><i class="fas fa-plane-departure timeline-icon"></i>
                        <strong>Vuelo <?= $index + 1 ?> : <?= $origen ?> ➝ <?= $destino ?></strong>
                      </h5>

                      <p><span class="text-white-50"><i class="fas fa-clock me-1"></i> Salida estimada:</span> <?= $salida ?></p>
                      <p><span class="text-white-50"><i class="fas fa-clock me-1"></i> Llegada estimada:</span> <?= $llegada ?></p>

                      <p>
                        <span class="text-white-50"><i class="fas fa-plane me-1"></i> Aeropuerto de origen:</span> <?= $origenAeropuerto ?>
                        ➡️
                        <span class="text-white-50"><i class="fas fa-map-marker-alt ms-2 me-1"></i> Aeropuerto de destino:</span> <?= $origenDestino ?>
                      </p>
                      <div class="contenedor-imagenes-propuestas">
                        <?php if (!empty($tramo['imgpropuestauno'])): ?>
                          <a href="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestauno'] ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#modalImagenUno">
                            <img src="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestauno'] ?>"
                              class="img-thumbnail shadow-sm" />
                          </a>
                        <?php endif; ?>

                        <?php if (!empty($tramo['imgpropuestados'])): ?>
                          <a href="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestados'] ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#modalImagenDos">
                            <img src="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestados'] ?>"
                              class="img-thumbnail shadow-sm" />
                          </a>
                        <?php endif; ?>

                        <?php if (!empty($tramo['imgpropuestatres'])): ?>
                          <a href="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestatres'] ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#modalImagenTres">
                            <img src="<?= base_url() . '/Assets/uploads/propuestas_vuelos/' . $tramo['imgpropuestatres'] ?>"
                              class="img-thumbnail shadow-sm" />
                          </a>
                        <?php endif; ?>
                      </div>
                      <!-- codigo para cobranza adjunte comprobanjtes  -->

                      <hr class="text-white-50">

                      <?php if (empty($tramo['comprobante']) && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx'):?>

                        <!-- COMPROBANTE VUELO -->
                        <input type="file" id="comprobante_vuelo_<?= $index ?>" class="d-none" accept=".pdf,image/*"
                          onchange="mostrarPreview('comprobante_vuelo_<?= $index ?>', 'preview_vuelo_<?= $index ?>')">
                        <div id="preview_vuelo_<?= $index ?>" class="mt-2"></div>

                        <input type="text" class="form-control my-2" id="folio_vuelo_<?= $index ?>" autocomplete="off" placeholder="Clave Reservación">
                        <textarea class="form-control my-2" id="comentario_vuelo_<?= $index ?>" rows="2"
                          placeholder="Comentarios del vuelo..."></textarea>

                        <button type="button" class="btn btn-adjuntar mb-2"
                          onclick="document.getElementById('comprobante_vuelo_<?= $index ?>').click()">
                          <i class="fa fa-paperclip"></i> Adjuntar comprobante de Vuelo
                        </button>

                        <button class="btn btn-success btn-save-vuelo w-100"
                          onclick="guardarComprobanteVuelo(<?= $tramoId ?>, <?= $index ?>, <?= $solicitud['solicitud_id'] ?>, '<?= $solicitud['correo_solicitante'] ?>')">
                          <i class="bi bi-save"></i> Guardar Vuelo
                        </button>

                        <!-- codigo para cobranza adjunte comprobanjtes  -->

                      <?php else:  ?>
                        <!-- Si YA existe un comprobante -->
                        <?php if (!empty($tramo['comprobante'])): ?>
                          <div class="alert alert-secondary">
                            <strong>Pase de Abordar Disponible:</strong>
                            <br>
                            <a href="<?= base_url() . '/Assets/uploads/comprobantes_vuelos/' . $tramo['comprobante'] ?>" target="_blank" class="btn bg-primario text-white btn-sm mt-2">
                              <i class="fa fa-eye"></i> Ver Comprobante
                            </a>


                            <?php if (!empty($tramo['folio'])): ?>
                              <p><strong>Clave Reservación:</strong> <?= htmlspecialchars($tramo['folio']) ?></p>
                            <?php endif; ?>

                            <?php if (!empty($tramo['comentarios'])): ?>
                              <div class=" p-2 rounded border">
                                <strong>Observaciones del área de Compras</strong>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($tramo['comentarios'])) ?></p>
                              </div>
                            <?php endif; ?>
                          </div>
                          <!-- Adjuntos -->
                          <div class="mt-3 p-3 rounded shadow-sm bg-light border border-danger position-relative ">


                            <?php if ($tramo['cargo_facturas'] == '0' && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' ) { ?>


                              <h6 class="mb-3 text-danger">
                                <i class="fa fa-file-upload me-1"></i> Adjuntar comprobantes (XML y PDF) correspondientes al vuelo con la clave de reservaciónNN: <?= htmlspecialchars($tramo['folio']) ?>
                              </h6>
                              <table class="table table-bordered text-center align-middle" id="tablaFacturas<?= $index + 1 ?>">
                                <thead class="table-light">
                                  <tr>
                                    <th>#</th>
                                    <th>XML</th>
                                    <th>PDF</th>
                                    <th>Descripción</th>
                                    <th>Subtotal</th>
                                    <th>IVA</th>
                                    <th>Total</th>
                                    <th>Acciones</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <!-- Las filas se agregarán dinámicamente -->
                                </tbody>
                                <tfoot>
                                  <tr class="table-secondary">
                                    <th colspan="4">Totales
                                      <input type="hidden" name="tramoid" class="tramoid" value="<?= $tramo['idsolicitud'] ?>">
                                      <input type="hidden" class="sumatoriaTotal" id="sumatoriaTotal">
                                      <input type="hidden" class="totalComprobado" id="totalComprobado" value="<?= $solicitud['total_comprobado_vuelos'] ?>">
                                      <input type="hidden" class="viaticoid" id="viaticoid" value="<?= $solicitud['solicitud_id'] ?>">
                                    </th>
                                    <th class="subtotalGeneral">$0.00</th>
                                    <th class="ivaGeneral">$0.00</th>
                                    <th class="totalGeneral">$0.00 ></th>
                                    <th></th>
                                  </tr>
                                </tfoot>
                              </table>


                              <button class="btn btn-sm btn-outline-danger mb-3" onclick="agregarFila(<?= $index + 1 ?>)">
                                <i class="fa fa-plus"></i> Agregar factura
                              </button>

                              <div class="d-flex justify-content-end">
                                <button class="btn btn-primary guardar-facturas" data-index="<?= $index + 1 ?>">Guardar facturas</button>
                              </div>


                            <?php  } else if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx') { ?>

                              <h6 class="mb-3 text-danger">
                                <i class="fas fa-paperclip me-1"></i> Comprobantes (XML y PDF) correspondientes al vuelo con la clave de resrvación: <?= htmlspecialchars($tramo['folio']) ?>
                              </h6>
                              <table class="table table-bordered text-center align-middle" id="tablaFacturas<?= $index + 1 ?>">
                                <thead class="table-light">
                                  <tr>
                                    <th>#</th>
                                    <th>XML</th>
                                    <th>PDF</th>
                                    <th>Descripción</th>
                                    <th>Subtotal</th>
                                    <th>IVA</th>
                                    <th>Total</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                  $sumaSubtotal = 0;
                                  $sumaIva = 0;
                                  $sumaTotal = 0;
                                  ?>
                                  <?php if (!empty($tramo['facturas_cargadas'])): ?>
                                    <?php foreach ($tramo['facturas_cargadas'] as $i => $factura): ?>
                                      <?php
                                      $sumaSubtotal += floatval($factura['subtotal']);
                                      $sumaIva += floatval($factura['iva']);
                                      $sumaTotal += floatval($factura['total']);
                                      ?>
                                      <tr data-id="<?= $i + 1 ?>">
                                        <td><?= $i + 1 ?></td>
                                        <td>
                                          <?php if (!empty($factura['rutaxml'])): ?>
                                            <a href="<?= base_url() ?>/Assets/uploads/facturas_vuelos/<?= $factura['rutaxml'] ?>" target="_blank">Ver XML</a>
                                          <?php else: ?>
                                            No adjunto
                                          <?php endif; ?>
                                        </td>
                                        <td>
                                          <?php if (!empty($factura['rutapdf'])): ?>
                                            <a href="<?= base_url() ?>/Assets/uploads/facturas_vuelos/<?= $factura['rutapdf'] ?>" target="_blank">Ver PDF</a>
                                          <?php else: ?>
                                            No adjunto
                                          <?php endif; ?>
                                        </td>
                                        <td><?= $factura['descripcion'] ?? '' ?></td>
                                        <td class="text-end">$<?= number_format($factura['subtotal'], 2) ?></td>
                                        <td class="text-end">$<?= number_format($factura['iva'], 2) ?></td>
                                        <td class="text-end">$<?= number_format($factura['total'], 2) ?></td>
                                      </tr>
                                    <?php endforeach; ?>
                                  <?php endif; ?>
                                </tbody>
                                <tfoot>
                                  <tr class="table-secondary">
                                    <th colspan="4">
                                      Totales
                                      <input type="hidden" name="tramoid" class="tramoid" value="<?= $tramo['idsolicitud'] ?>">
                                    </th>
                                    <th class="subtotalGeneral">$<?= number_format($sumaSubtotal, 2) ?></th>
                                    <th class="ivaGeneral">$<?= number_format($sumaIva, 2) ?></th>
                                    <th class="totalGeneral">$<?= number_format($sumaTotal, 2) ?></th>
                                  </tr>
                                </tfoot>
                              </table>


                            <?php } ?>


                          </div>






                        <?php endif; ?>


                      <?php endif; ?>
                      <!-- <div class="text-white-50 fst-italic mt-2">
                          <i class="fas fa-info-circle"></i> No se requiere hospedaje para este tramo.
                        </div> -->

                    </div>
                  </div>
                </div>



              <?php endforeach; ?>

            <?php }  ?>

          </div>

          <!-- BOTONES -->
          <!-- <div class="text-center mt-5">
        <button class="btn btn-outline-secondary me-2"><i class="bi bi-arrow-left"></i> Regresar</button>
        <button class="btn bg-primario text-white"><i class="bi bi-download"></i> Gestgionar</button>
      </div> -->


          <div class="row d-print-none mt-2">
            <div class="col-12 d-flex justify-content-center btn-spacing-sol">

              <?php
              if ($_SESSION['userData']['id_usuario'] != $solicitud['usuario_id'] && $_SESSION['userData']['id_rol'] == '3') {
                if ($solicitud['estado_viatico'] == 2) { ?>
                  <button class="btn btn-success" style="width: 300px;" type="button" onclick="openModal(<?php echo $solicitud['solicitud_id'] ?>, '<?= $solicitud['correo_solicitante'] ?>','<?= $solicitud['codigo_solicitud'] ?>')">
                    <i class="fa fa-tasks"></i> Gestionar
                  </button>
              <?php }
              } ?>

              <?php

              // echo $_SESSION['userData']['id_rol'] ; 
              // echo 'usuario: '. $solicitud['usuario_id'];
              if ($_SESSION['userData']['id_usuario'] != $solicitud['usuario_id'] && $_SESSION['userData']['id_rol'] == '4' && $solicitud['estado_viatico'] < 7) {
              ?>
                <button class="btn btn-info" style="width: 300px;" type="button" onclick="openModalValidatejefeSuperior(<?php echo $solicitud['solicitud_id'] ?>, '<?= $solicitud['correo_solicitante'] ?>','<?= $solicitud['codigo_solicitud'] ?>')">
                  <i class="fa fa-tasks"></i> Gestionar
                </button>
              <?php } else if ($_SESSION['userData']['email_usuario'] == 'raul.tellez@ldrsolutions.com.mx' && $solicitud['estado_viatico'] < 8) {  ?>
                <button class="btn btn-info" style="width: 300px;" type="button" onclick="openModalValidatejefeSuperior(<?php echo $solicitud['solicitud_id'] ?>, '<?= $solicitud['correo_solicitante'] ?>','<?= $solicitud['codigo_solicitud'] ?>')">
                  <i class="fa fa-tasks"></i> Gestionar
                </button>
              <?php }  ?>


              <?php

                              if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' && $solicitud['estado_viatico'] == 8) {
                ?>
                <!-- <button class="btn btn-success" style="width: 300px;" type="button" onclick="finalizarSolicitud(<?php echo $solicitud['solicitud_id'] ?>)">
                    <i class="fa fa-tasks"></i> Finalizar Solicitud
                  </button> -->
                <?php } ?> 



  <?php

               if ($_SESSION['userData']['id_colaborador'] != $solicitud['usuario_id'] && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' && $solicitud['estado_viatico'] == 8) {
                ?>
                  <button class="btn btn-success" style="width: 300px;" type="button" onclick="openModalValidateComprasv2(<?= $solicitud['solicitud_id'] ?>,'<?= $solicitud['correo_solicitante'] ?>',
    '<?= $solicitud['codigo_solicitud'] ?>')">
                    <i class="fa fa-tasks"></i> Finalizar Solicitud
                  </button>
                <?php }  ?>



              <!-- <a class="btn btn-primary" style="width: 300px;" href="javascript:window.print('#sPedido');">
                  <i class="fa fa-print"></i> Imprimir
                </a> -->

            </div>
          </div>


          <!-- <div class="row d-print-none mt-2">
              <div class="col-12 d-flex justify-content-center btn-spacing-sol">



          <a class="btn btn-secondary" style="width: 300px;" href="javascript:void(0);" onclick="window.history.back();">
  <i class="fa fa-arrow-left"></i> REGRESAR
</a>

              </div>
            </div><BR></BR> -->

          <?php



          $mostrarBotonzipHotel = false;

          foreach ($solicitud['hoteles'] as $hotel) {
            if (!empty($hotel['comprobante'])) {
              $mostrarBotonzipHotel = true;
              break; // Ya no es necesario seguir revisando
            }
          }
          ?>

          <?php
          $mostrarBotonAmbos = false;

          // Verifica comprobantes en tramos de vuelo
          foreach ($solicitud['tramos'] as $tramo) {
            if (!empty($tramo['comprobante'])) {
              $mostrarBotonAmbos = true;
              break;
            }

            // Verifica comprobante dentro del hotel del tramo (si existe)
            if (isset($tramo['hotel']) && is_array($tramo['hotel']) && !empty($tramo['hotel']['comprobante'])) {
              $mostrarBotonAmbos = true;
              break;
            }
          }
          ?>



          <div class="row d-print-none mt-2">
            <div class="col-12 d-flex justify-content-center btn-spacing-sol">

              <a class="btn btn-secondary" style="width: 300px;" href="javascript:void(0);" onclick="window.history.back();">
                <i class="fa fa-arrow-left"></i> REGRESAR
              </a>
              <?php
              if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx') { ?>
                <?php if ($solicitud['tipo_solicitud'] == 'ambos') { ?>
                  <?php if ($mostrarBotonAmbos): ?>
                    <button class="btn btn-info" style="width: 300px;" type="button" onclick="descargarZipAmbos(<?php echo $solicitud['solicitud_id'] ?>, '<?php echo $solicitud['codigo_solicitud'] ?>')">
                      <i class="fa fa-tasks"></i> DESCARGAR DOCUMENTOS (ZIP)
                    </button>
                  <?php endif; ?>

                <?php } ?>

                <?php if ($solicitud['tipo_solicitud'] == 'vuelo') { ?>

                  <?php if ($mostrarBotonAmbos): ?>

                    <button class="btn btn-info" style="width: 300px;" type="button" onclick="descargarZipVuelo(<?php echo $solicitud['solicitud_id'] ?>, '<?php echo $solicitud['codigo_solicitud'] ?>')">
                      <i class="fa fa-tasks"></i> DESCARGAR DOCUMENTOS (ZIP)
                    </button>
                  <?php endif; ?>

                <?php } ?>


                <?php if ($solicitud['tipo_solicitud'] == 'hotel') { ?>

                  <?php if ($mostrarBotonzipHotel): ?>

                    <button class="btn btn-info" style="width: 300px;" type="button" onclick="descargarZipHotel(<?php echo $solicitud['solicitud_id'] ?>, '<?php echo $solicitud['codigo_solicitud'] ?>')">
                      <i class="fa fa-tasks"></i> DESCARGAR DOCUMENTOS (ZIP)
                    </button>
                  <?php endif; ?>

                <?php } ?>



              <?php } ?>
            </div>
          </div>

        </div>
      </div>
    </div>
  <?php

  }
  ?>








</main>
<?php footerAdmin($data); ?>