<?php headerAdmin($data);
getModal('modalValidacionunoReembolso', $data);
getModal('modalValidacionJefaturaSuperior', $data);
getModal('modalValidacionCompras', $data);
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
  if (empty($data['arrSolicitud'])) {

  ?>
    <p>Datos no encontrados</p>
    <?php } else {

    $estado = $data['arrSolicitud']['viaticos'];
    $usuarioSolicitaEstado = $data['arrSolicitud']['viaticos'];
    $detalleEstado = $data['arrSolicitud']['detalle'];
    // $usuarioSolicita = $data['arrSolicitud']['viaticos'];

    // dep($estado);

    if ($_SESSION['userData']['id_rol'] == '1') {
      if ($_SESSION['userData']['email_usuario'] == 'raul.tellez@ldrsolutions.com.mx') {
        echo "Imprimimos esto"; ?>

        <div class="row">
          <div class="col-md-12">
            <div class="tile">
              <section id="sSol" class="invoice">
                <div class="progress-track">

                  <div class="step done">
                    <div class="circle"><i class="fa fa-check"></i></div>
                    <div class="label">Enviado</div>
                  </div>

                  <?php if ($estado['estado_viatico'] == 2) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 7) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 5 || $estado['estado_viatico'] == 7 || $estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>


                  <?php }

                  if ($estado['estado_viatico'] == 8) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 9) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>


                  <?php } ?>


                </div>

              </section>
            </div>
          </div>
        </div>

      <?php } else { ?>
        <div class="row">
          <div class="col-md-12">
            <div class="tile">
              <section id="sSol" class="invoice">
                <div class="progress-track">

                  <div class="step done">
                    <div class="circle"><i class="fa fa-check"></i></div>
                    <div class="label">Enviado</div>
                  </div>

                  <?php if ($estado['estado_viatico'] == 2) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 4) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 5 || $estado['estado_viatico'] == 7 || $estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>


                  <?php }
                  if ($estado['estado_viatico'] == 5) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 7) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>


                  <?php }

                  if ($estado['estado_viatico'] == 8) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 9) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>


                  <?php } ?>


                </div>

              </section>
            </div>
          </div>
        </div>


      <?php }  ?>



      <?php


    } else if ($_SESSION['userData']['id_rol'] == '3') {

      // echo $_SESSION['userData']['id_colaborador'];

      //  dep($usuarioSolicitaEstado['id_colaborador']);

      if ($_SESSION['userData']['id_colaborador'] == $usuarioSolicitaEstado['id_colaborador']) {
        // echo 'Deberia de mostrarse solo dos';
      ?>


        <div class="row">
          <div class="col-md-12">
            <div class="tile">
              <section id="sSol" class="invoice">
                <div class="progress-track">

                  <div class="step done">
                    <div class="circle"><i class="fa fa-check"></i></div>
                    <div class="label">Enviado</div>
                  </div>

                  <?php if ($estado['estado_viatico'] == 2) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 4) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 5 || $estado['estado_viatico'] == 7 || $estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>


                  <?php }

                  if ($estado['estado_viatico'] == 8) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 9) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>


                  <?php } ?>


                </div>

              </section>
            </div>
          </div>
        </div>

      <?php

      } else {
        // echo 'Deberia de mostrarse  tres';

      ?>
        <div class="row">
          <div class="col-md-12">
            <div class="tile">
              <section id="sSol" class="invoice">
                <div class="progress-track">

                  <div class="step done">
                    <div class="circle"><i class="fa fa-check"></i></div>
                    <div class="label">Enviado</div>
                  </div>

                  <?php if ($estado['estado_viatico'] == 2) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 4) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 5 || $estado['estado_viatico'] == 7 || $estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>


                  <?php }
                  if ($estado['estado_viatico'] == 5) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 7) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>


                  <?php }

                  if ($estado['estado_viatico'] == 8) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 9) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>


                  <?php } ?>


                </div>

              </section>
            </div>
          </div>
        </div>


      <?php





      }
    } else if ($_SESSION['userData']['id_rol'] == '4') {


      if ($_SESSION['userData']['id_colaborador'] == $usuarioSolicitaEstado['id_colaborador']) {

        //echo 'Deberia de mostrarse solo dos';
      ?>


        <div class="row">
          <div class="col-md-12">
            <div class="tile">
              <section id="sSol" class="invoice">
                <div class="progress-track">

                  <div class="step done">
                    <div class="circle"><i class="fa fa-check"></i></div>
                    <div class="label">Enviado</div>
                  </div>

                  <?php if ($estado['estado_viatico'] == 2) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 4) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 5 || $estado['estado_viatico'] == 7 || $estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>


                  <?php }

                  if ($estado['estado_viatico'] == 8) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 9) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>


                  <?php } ?>


                </div>

              </section>
            </div>
          </div>
        </div>

      <?php

      } else if ($usuarioSolicitaEstado['id_rol'] == "3") {
        //echo 'Deberia de mostrarse  dosss';

      ?>
        <div class="row">
          <div class="col-md-12">
            <div class="tile">
              <section id="sSol" class="invoice">
                <div class="progress-track">

                  <div class="step done">
                    <div class="circle"><i class="fa fa-check"></i></div>
                    <div class="label">Enviado</div>
                  </div>

                  <?php if ($estado['estado_viatico'] == 2) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 4) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 5 || $estado['estado_viatico'] == 7 || $estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>


                  <?php }

                  if ($estado['estado_viatico'] == 8) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 9) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>


                  <?php } ?>


                </div>

              </section>
            </div>
          </div>
        </div>



      <?php





      } else if ($usuarioSolicitaEstado['id_rol'] == "1") {

      ?>

        <div class="row">
          <div class="col-md-12">
            <div class="tile">
              <section id="sSol" class="invoice">
                <div class="progress-track">

                  <div class="step done">
                    <div class="circle"><i class="fa fa-check"></i></div>
                    <div class="label">Enviado</div>
                  </div>

                  <?php if ($estado['estado_viatico'] == 2) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 4) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 5 || $estado['estado_viatico'] == 7 || $estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Revisión (Jefe directo)</div>
                    </div>


                  <?php }
                  if ($estado['estado_viatico'] == 5) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 7) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 8 || $estado['estado_viatico'] == 9 || $estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Validación (Jefe superior)</div>
                    </div>


                  <?php }

                  if ($estado['estado_viatico'] == 8) { ?>

                    <div class="step active">
                      <div class="circle"><i class="fa fa-spinner fa-spin"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else if ($estado['estado_viatico'] == 9) {  ?>
                    <div class="step bad">
                      <div class="circle"><i class="fa fa-times"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>

                  <?php } else if ($estado['estado_viatico'] == 10) {  ?>
                    <div class="step done">
                      <div class="circle"><i class="fa fa-check"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>
                  <?php } else {  ?>

                    <div class="step">
                      <div class="circle"><i class="fa fa-file"></i></div>
                      <div class="label">Autorización Realizada(Compras)</div>
                    </div>


                  <?php } ?>


                </div>

              </section>
            </div>
          </div>
        </div>

  <?php

      }
    }
  } ?>



  <div class="row">

    <div class="col-md-12">

      <div class="tile">
        <?php
        if (empty($data['arrSolicitud'])) {


        ?>
          <p>Datos no encontrados</p>
        <?php } else {
          // $cliente = $data['arrSolicitud']['nombreusuario']; 
          // $orden = $data['arrSolicitud']['codigo_solicitud'];
          $usuarioSolicita = $data['arrSolicitud']['viaticos'];
          $detalle = $data['arrSolicitud']['detalle'];

          // dep($usuarioSolicita);


        ?>
          <section id="sSol" class="invoice">
            <div class="row mb-4">
              <div class="col-6">
                <h2 class="page-header"><img src="<?= media(); ?>/images/ldr.png" style="height: 100px;"></h2>
              </div>
              <div class="col-6">
                <h5 class="text-right">FOLIO: <?= $usuarioSolicita['codigo_solicitud'] ?></h5>
              </div>
            </div>



            <!-- <h6 style="background-color: #d16032; color: white; font-size: 15px; padding: 6px;"><i class="fas fa-plane-departure"></i> SOLICITUD DE VIÁTICOS</h6> -->

            <!-- TÍTULO: VIÁTICOS GENERALES -->
            <div class="mb-3 p-3 rounded text-white" style="background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1350&q=80'), linear-gradient(90deg, #007bff, #6610f2); background-size: cover;">
              <h4 class="mb-0"><i class="fas fa-briefcase me-2"></i> Solicitud de Comprobación Clara</h4>
            </div>


            <div class="row invoice-info">
              <div class="col-4">
                <address><strong><i class="fas fa-building text-primary"></i><?= NOMBRE_EMPESA; ?></strong><br>
                  <?= DIRECCION ?><br>

                  <a href="<?= WEB_EMPRESA ?>" target="_blank">www.ldrsolutions.mx</a>
                </address>
              </div>
              <div class="col-4">

              </div>
              <div class="col-4">
                <address><strong><i class="fas fa-user text-primary"></i>Solicitante: <?= $usuarioSolicita['nombre_1'] . ' ' . $usuarioSolicita['apellido_paterno'] ?> </strong><br>
                  <i class="fas fa-phone-alt"></i> Tel: <?= $usuarioSolicita['telefono_personal'] ?><br>
                  <i class="fas fa-envelope email_solicitante"></i> Email: <span id="email_solicitante"><?= $usuarioSolicita['email_corporativo'] ?></span><br>
                  <i class="fas fa-calendar-alt"></i> Fecha Solicitud: <span id="email_solicitante"><?= $usuarioSolicita['fechacreacion'] ?></span>

                </address>

              </div>
            </div>


            <!-- Información adicional del viaje -->
            <div class="row mb-4">
              <div class="col-12">

                <table class="table table-bordered">
                  <tbody>
                    <tr>
                      <th scope="row" style="width: 20%;"><i class="fas fa-calendar-day"></i> Fecha de Salida</th>
                      <td><?= $usuarioSolicita['fecha_salida'] ?></td>
                    </tr>
                    <tr>
                      <th><i class="fas fa-calendar-check"></i> Fecha de Regreso</th>
                      <td><?= $usuarioSolicita['fecha_regreso'] ?></td>
                    </tr>
                    <tr>
                      <th><i class="fas fa-map-marker-alt"></i> Destino</th>
                      <td><?= $usuarioSolicita['lugar_destino'] ?></td>
                    </tr>
                    <tr>
                      <th><i class="fas fa-briefcase"></i> Motivo</th>
                      <td><?= $usuarioSolicita['motivo'] ?></td>
                    </tr>
                    <tr>
                      <th><i class="fas fa-align-left"></i> Descripción</th>
                      <td><?= $usuarioSolicita['descripcion'] ?></td>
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


  <input type="text" class="form-control" value="<?= $usuarioSolicita['nombre_direccion_inicial'] ?>" readonly>
  <br>
  <label for="">ÁREA</label>
  <!-- Te recomiendo también selectpicker aquí para uniformidad -->

  <input type="text" class="form-control" value="<?= $usuarioSolicita['numero_centro_inicial']. ' - ' . $usuarioSolicita['nombre_centro_inicial']?>" readonly>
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
    <input type="hidden" id="centroCostoSeleccionado" value="<?= $usuarioSolicita['idcc_area_final'] ?>">
      <input type="hidden" id="direccionescentroCostoSeleccionado" value="<?= $usuarioSolicita['id_area_centro_costos_final'] ?>">
    <input type="hidden" id="idviaticodos" name="idviaticodos" value="<?= $usuarioSolicita['idviatico'] ?>">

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





            <?php if ($_SESSION['userData']['email_usuario'] == "astrid.sebastian@ldrsolutions.com.mx") { ?>

              <div class="row">
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead class="thead-dark">
                      <tr>
                        <th>Opciones</th>
                        <th>Comentarios Compras</th>
                        <th>Concepto</th>
                        <th class="text-center">Facturas</th>
                        <th class="text-center">Subtotal</th>
                        <th class="text-center">Iva</th>
                        <th class="text-right">Total</th>

                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $subtotal = 0;
                      if (count($detalle) > 0) {
                        foreach ($detalle as $detail) {

                      ?>
                          <tr>
                            <td class="text-center">
                              <?php if ($detail['estado_documento'] == 1 && $_SESSION['userData']['email_usuario'] == "astrid.sebastian@ldrsolutions.com.mx") { ?>
                                <!-- Mostrar botones si no está aprobado ni rechazado -->
                                <button class="btn btn-success btn-sm" onclick="evaluarComprobante(this, '3', <?= $detail['idfactura'] ?>)">
                                  Aprobar
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="evaluarComprobante(this, '2', <?= $detail['idfactura'] ?>)">
                                  Rechazar
                                </button>
                              <?php } elseif ($detail['estado_documento'] == 2) { ?>
                                <!-- Tache rojo -->
                                <i class="fas fa-times-circle" style="font-size: 1.5rem; color: red;"></i>
                              <?php } elseif ($detail['estado_documento'] == 3) { ?>
                                <!-- Palomita verde -->
                                <i class="fas fa-check-circle" style="font-size: 1.5rem; color: green;"></i>
                              <?php } ?>
                            </td>
                            <td><textarea name="" id="" class="comentariosCompras" rows="4"><?= $detail['comentarios_compras'] ?></textarea></td>
                            <td><?= $detail['concepto'] ?></td>
                        <td class="text-center">
          <?php if ($detail['tipo'] === 'factura') { ?>
            <a href="<?= media() . '/uploads/comprobantes_clara/' . $detail['rutaxml'] ?>" target="_blank">Ver XML</a> |
            <a href="<?= media() . '/uploads/comprobantes_clara/' . $detail['rutapdf'] ?>" target="_blank">Ver PDF</a>
          <?php } elseif ($detail['tipo'] === 'ticket') { ?>
            <a href="<?= media() . '/uploads/comprobantes_clara/' . $detail['rutapdf'] ?>" target="_blank">Ver Ticket</a>
          <?php } ?>
        </td>

                            <td class="text-center"><?= formatMoney($detail['subtotal']) ?></td>
                            <td class="text-center"><?= formatMoney($detail['iva']) ?></td>
                            <td class="text-right"><?= formatMoney($detail['total']) ?></td>

                          </tr>
                      <?php
                        }
                      }
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th colspan="6" class="text-right">TOTAL:</th>
                        <th class="text-right" style="background-color:#f2f2f2;"><?= formatMoney($usuarioSolicita['total']) ?></th>
                      </tr>

                    </tfoot>
                  </table>
                </div>
              </div>


            <?php } else {  ?>

              <div class="row">
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead class="thead-dark">
                      <tr>
                        <!-- <th>Opciones</th>
                      <th>Comentarios Compras</th> -->
                        <th>Concepto</th>
                        <th class="text-center">Facturas</th>
                        <th class="text-center">Subtotal</th>
                        <th class="text-center">Iva</th>
                        <th class="text-right">Total</th>

                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $subtotal = 0;
                      if (count($detalle) > 0) {
                        foreach ($detalle as $detail) {

                      ?>
                          <tr>

                            <td><?= $detail['concepto'] ?></td>
                    <td class="text-center">
          <?php if ($detail['tipo'] === 'factura') { ?>
            <a href="<?= media() . '/uploads/comprobantes_clara/' . $detail['rutaxml'] ?>" target="_blank">Ver XML</a> |
            <a href="<?= media() . '/uploads/comprobantes_clara/' . $detail['rutapdf'] ?>" target="_blank">Ver PDF</a>
          <?php } elseif ($detail['tipo'] === 'ticket') { ?>
            <a href="<?= media() . '/uploads/comprobantes_clara/' . $detail['rutapdf'] ?>" target="_blank">Ver Ticket</a>
          <?php } ?>
        </td>

                            <td class="text-center"><?= formatMoney($detail['subtotal']) ?></td>
                            <td class="text-center"><?= formatMoney($detail['iva']) ?></td>
                            <td class="text-right"><?= formatMoney($detail['total']) ?></td>

                          </tr>
                      <?php
                        }
                      }
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th colspan="4" class="text-right">TOTAL:</th>
                        <th class="text-right" style="background-color:#f2f2f2;"><?= formatMoney($usuarioSolicita['total']) ?></th>
                      </tr>

                    </tfoot>
                  </table>
                </div>
              </div>

            <?php }   ?>



            <?php


            if ($estado['id_rol'] != 3 && $estado['id_rol'] != 4) {

              if ($usuarioSolicita['estado_viatico'] >= 4) {
            ?>
                <h6 style="background-color: #d16032; color: white;font-size: 15px; padding: 6px;"><i class="fas fa-user-tie"></i> Observaciones y respuesta proporcionadas por el Jefe Directo</h6>
                <!-- Información adicional del viaje -->
                <div class="row mb-4">
                  <div class="col-12">

                    <table class="table table-bordered">
                      <tbody>
                        <tr>
                          <th scope="row" style="width: 20%;"><i class="fas fa-clock"></i> Fecha de respuesta</th>
                          <td><?= $usuarioSolicita['fechajefatura'] ?></td>
                        </tr>
                        <tr>
                          <th><i class="fas fa-comment-alt"></i> Comentarios u observaciones</th>
                          <td><?= $usuarioSolicita['comentariosjefatura'] ?></td>
                        </tr>



                      </tbody>
                    </table>
                  </div>
                </div>

            <?php
              }
            }
            ?>

            <?php

            if ($usuarioSolicita['estado_viatico'] >= 6) {
            ?>
              <h6 style="background-color: #d16032; color: white;font-size: 15px; padding: 6px;"><i class="fas fa-user-check"></i> Observaciones y respuesta proporcionadas por el Jefe Superior</h6>
              <!-- Información adicional del viaje -->
              <div class="row mb-4">
                <div class="col-12">

                  <table class="table table-bordered">
                    <tbody>
                      <tr>
                        <th scope="row" style="width: 20%;"><i class="fas fa-clock"></i>Fecha de respuesta</th>
                        <td><?= $usuarioSolicita['fechajefaturasup'] ?></td>
                      </tr>
                      <tr>
                        <th><i class="fas fa-comment-alt"></i> Comentarios u observaciones</th>
                        <td><?= $usuarioSolicita['comentariosjefaturasup'] ?></td>
                      </tr>

                    </tbody>
                  </table>
                </div>
              </div>

            <?php
            }
            ?>

            <?php
            if ($usuarioSolicita['estado_viatico'] >= 9) {
            ?>
              <h6 style="background-color: #d16032; color: white;font-size: 15px; padding: 6px;"><i class="fas fa-user-check"></i> Observaciones y respuesta proporcionadas por Compras</h6>
              <!-- Información adicional del viaje -->
              <div class="row mb-4">
                <div class="col-12">

                  <table class="table table-bordered">
                    <tbody>
                      <tr>
                        <th scope="row" style="width: 20%;"><i class="fas fa-clock"></i>Fecha de respuesta</th>
                        <td><?= $usuarioSolicita['fechacompras'] ?></td>
                      </tr>
                      <tr>
                        <th><i class="fas fa-comment-alt"></i> Comentarios u observaciones</th>
                        <td><?= $usuarioSolicita['comentarioscompras'] ?></td>
                      </tr>

                      <!-- <tr>
                        <th><i class="fas fa-comment-alt"></i> Comprobante de pago (Adelanto)</th>
                        <td><a href="<?= media(); ?>/uploads/comprobantes_claraprobantes/<?= $usuarioSolicita['comprobante'] ?>" class="btn btn-info btn-sm" title="Ver Comprobantes">
                            <i class="fas fa-eye"></i> Ver comprobante
                          </a></td>
                      </tr> -->

                    </tbody>
                  </table>
                </div>
              </div>

            <?php
            }
            ?>



            <div class="row d-print-none mt-2">
              <div class="col-12 d-flex justify-content-center btn-spacing-sol">

                <?php
                if ($_SESSION['userData']['id_colaborador'] != $usuarioSolicitaEstado['id_colaborador'] && $_SESSION['userData']['id_rol'] == '3') {
                  if ($usuarioSolicita['estado_viatico'] == 2) { ?>
                    <button class="btn btn-success" style="width: 300px;" type="button" onclick="openModalReembolso(<?php echo $usuarioSolicita['idviatico'] ?>,'<?= $usuarioSolicita['codigo_solicitud'] ?>')">
                      <i class="fa fa-tasks"></i> Gestionar
                    </button>
                <?php }
                } ?>

                <?php

                // echo $_SESSION['userData']['id_rol'] ; 
                // echo 'usuario: '. $usuarioSolicitaEstado['id_colaborador'];
                if ($_SESSION['userData']['id_colaborador'] != $usuarioSolicitaEstado['id_colaborador'] && $_SESSION['userData']['id_rol'] == '4' && $usuarioSolicita['estado_viatico'] < 7) {
                ?>
                  <button class="btn btn-info" style="width: 300px;" type="button" onclick="openModalValidatejefeSuperior(<?php echo $usuarioSolicita['idviatico'] ?>,'<?= $usuarioSolicita['codigo_solicitud'] ?>')">
                    <i class="fa fa-tasks"></i> Gestionar
                  </button>
                <?php } else if ($_SESSION['userData']['email_usuario'] == 'raul.tellez@ldrsolutions.com.mx' && $usuarioSolicita['estado_viatico'] < 8) {  ?>
                  <button class="btn btn-info" style="width: 300px;" type="button" onclick="openModalValidatejefeSuperior(<?php echo $usuarioSolicita['idviatico'] ?>,'<?= $usuarioSolicita['codigo_solicitud'] ?>')">
                    <i class="fa fa-tasks"></i> Gestionar
                  </button>
                <?php }  ?>

                <?php
                // echo $_SESSION['userData']['id_colaborador'] ; echo  $usuarioSolicitaEstado['id_colaborador'];


                if ($_SESSION['userData']['id_colaborador'] != $usuarioSolicitaEstado['id_colaborador'] && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' && $usuarioSolicita['estado_viatico'] >= 7) {
                ?>
                  <button class="btn btn-success" style="width: 300px;" type="button" onclick="finalizarSolicitudClara(<?php echo $usuarioSolicita['idviatico'] ?>,'<?= $usuarioSolicita['codigo_solicitud'] ?>')">
                    <i class="fa fa-tasks"></i> Finalizar Solicitud
                  </button>
                <?php } ?>

                <a class="btn btn-primary" style="width: 300px;" href="javascript:window.print('#sSol');">
                  <i class="fa fa-print"></i> Imprimir
                </a>

              </div>
            </div>
          </section>
        <?php } ?>
      </div>
    </div>
  </div>
</main>
<?php footerAdmin($data); ?>