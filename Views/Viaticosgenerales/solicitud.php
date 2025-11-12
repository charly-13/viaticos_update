<?php headerAdmin($data);
getModal('modalValidacionuno', $data);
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

    //  dep($estado);

    if ($estado['tipo_conciliacion'] != 1 || $estado['conciliacion'] == 'Conciliado') {
    ?>

      <div class="row">
        <div class="col-md-12">
          <div class="tile card-conciliacion">
            <section id="sSolRembolso" class="invoice">

              <h4 class="text-center text-white py-3">
                <i class="fa fa-balance-scale text-info me-2"></i>Conciliación
              </h4>


              <?php

              if ($estado['conciliacion'] == 'Pendiente') {
                if ($estado['tipo_conciliacion'] == '2') {

              ?>
                  <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                      <tbody>
                        <tr>
                          <th scope="row" class="w-25 bg-light">
                            <i class="fas fa-info-circle me-2 text-primary"></i> Motivo
                          </th>
                          <td>Reembolso de viáticos</td>
                        </tr>
                        <tr>
                          <th scope="row" class="bg-light">
                            <i class="fas fa-comments me-2 text-success"></i> Comentarios
                          </th>
                          <td><?= $estado['comentarios_conciliacion'] ?></td>
                        </tr>
                        <tr>
                          <th scope="row" class="bg-light">
                            <i class="fas fa-dollar-sign me-2 text-warning"></i> Cantidad de Reembolso
                          </th>
                          <td><?= formatMoney($estado['total_conciliacion']) ?> MXN</td>
                        </tr>
                        <tr>
                          <th scope="row" class="bg-light">
                            <i class="fas fa-file-invoice-dollar me-2 text-danger"></i> Comprobante
                          </th>
                          <td>

                            <a href="<?= media(); ?>/uploads/comprobantes_reembolsos/<?= $estado['docruta_conciliacion'] ?>" class="btn btn-primary btn-sm" title="Ver Comprobantes">
                              <i class="fas fa-eye"></i> Ver comprobante
                            </a>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <?php } else if ($estado['tipo_conciliacion'] == '3') {

                  if ($estado['docruta_conciliacion'] != '') {  ?>

                    <div class="text-center mb-4">
                      <h5 class="text-white fw-bold">
                        <i class="fa fa-check-circle text-success me-2"></i>
                        Muchas gracias por realizar la devolución de los viáticos.
                      </h5>
                      <p class="text-white">
                        Tus datos serán verificados por el área correspondiente en breve.
                      </p>
                    </div>

                  <?php } else {


                    $total = $estado['total'];
                    $totalComprobado = $estado['comprobado_total'];

                    $totalConciliar = bcsub($total, $totalComprobado, 2);

                  ?>

                    <div class="p-4">
                      <h4 class="text-center text-white py-3">
                        <i class="fa fa-undo text-warning me-2"></i> Solicitud de devolución de viáticos
                      </h4>

                      <form id="formDevolucion">
                        <div class="mb-3">
                          <label for="cantidadTransferir" class="form-label text-white">
                            <i class="fa fa-money text-success me-1"></i> Cantidad a transferir
                          </label>
                          <input type="text" class="form-control" id="cantidadTransferir" name="cantidadTransferir" value="<?= formatMoney($totalConciliar) ?>" readonly>
                          <input type="hidden" class="form-control" id="total_conciliacion" name="total_conciliacion" value="<?= $totalConciliar ?>" readonly>
                          <input type="hidden" class="form-control" id="idviatico" name="idviatico" value="<?php echo $estado['idviatico'] ?>" readonly>
                          <input type="hidden" class="form-control" id="email" name="email" value="<?php echo $estado['email_corporativo'] ?>" readonly>
                        </div>

                        <div class="mb-3">
                          <label for="comentarios" class="form-label text-white">
                            <i class="fa fa-comments me-1 text-info"></i> Comentarios
                          </label>
                          <textarea class="form-control" id="comentarios" name="comentarios" rows="3" placeholder="Agrega tus comentarios..."></textarea>
                        </div>

                        <div class="mb-3">
                          <label for="comprobante" class="form-label text-white">
                            <i class="fa fa-paperclip me-1 text-danger"></i> Adjuntar comprobante de pago
                          </label>
                          <!-- <input class="form-control" type="file" id="comprobante" name="comprobante" accept=".pdf,.xml,.jpg,.png"> -->
                          <input type="file" name="comprobante" class="form-control" accept=".pdf,image/*">
                        </div>

                        <div class="text-end">
                          <button type="submit" class="btn btn-success">
                            <i class="fa fa-paper-plane me-1"></i> Enviar solicitud
                          </button>
                        </div>
                      </form>
                    </div>

                  <?php  } ?>

                <?php
                }
              } else if ($estado['conciliacion'] == 'Conciliado') {
                $concepto = '';
                $comprobante = '';
                if ($estado['tipo_conciliacion'] == 2) {
                  $concepto = '<span class="badge bg-warning">Reembolso</span>';
                  $comprobante = '
<tr>
  <th class="bg-light">
    <i class="fa fa-exchange text-secondary me-2"></i> Comprobante
  </th>
  <td>
    <a href="' . media() . '/uploads/comprobantes_reembolsos/' . $estado['docruta_conciliacion'] . '" class="btn btn-primary btn-sm" target="_blank" title="Ver Comprobante">
      <i class="fas fa-eye"></i> Ver comprobante
    </a>
  </td>
</tr>';
                } else if ($estado['tipo_conciliacion'] == 3) {
                  $concepto = '<span class="badge bg-primary">Devolución</span>';

                  $comprobante = '
<tr>
  <th class="bg-light">
    <i class="fa fa-exchange text-secondary me-2"></i> Comprobante
  </th>
  <td>
    <a href="' . media() . '/uploads/comprobantes_devoluciones/' . $estado['docruta_conciliacion'] . '" class="btn btn-primary btn-sm" target="_blank" title="Ver Comprobante">
      <i class="fas fa-eye"></i> Ver comprobante
    </a>
  </td>
</tr>';
                } else {
                  $concepto = '<span class="badge bg-success">Conciliado</span>';
                }

                ?>

                <!-- RESUMEN FINALIZADO -->



                <div class="mb-3 d-flex flex-column align-items-center justify-content-center" style="min-height: 200px;">
                  <i class="fa fa-check-circle text-success" style="font-size: 4rem;"></i>
                  <h4 class="mt-2 text-success text-center">¡Conciliación Finalizada Correctamente!</h4>
                  <p class="text-white text-center">Tu solicitud fue consolidada con éxito.</p>
                </div>

                <div class="row justify-content-center mt-4">
                  <div class="col-md-6">
                    <table class="table table-bordered">
                      <tbody>
                        <tr>
                          <th class="bg-light">
                            <i class="fa fa-money text-primary me-2"></i> Monto Solicitado
                          </th>
                          <td><?= formatMoney($estado['total']) ?> MXN</td>
                        </tr>
                        <tr>
                          <th class="bg-light">
                            <i class="fa fa-file-invoice text-warning me-2"></i> Monto Comprobado
                          </th>
                          <td><?= formatMoney($estado['comprobado_total']) ?> MXN</td>
                        </tr>
                        <tr>
                          <th class="bg-light">
                            <i class="fa fa-balance-scale text-info me-2"></i> Diferencia
                          </th>
                          <td><?= formatMoney($estado['total_conciliacion']) ?> MXN</td>
                        </tr>


                        <tr>
                          <th class="bg-light">
                            <i class="fa fa-exchange text-secondary me-2"></i> Tipo de Conciliación
                          </th>
                          <td> <?= $concepto ?></td>
                        </tr>

                        <?= $comprobante ?>


                        <tr>
                          <th class="bg-light">
                            <i class="fa fa-flag-checkered text-success me-2"></i> Estatus
                          </th>
                          <td><span class="badge bg-success">Finalizado</span></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              <?php

              } ?>
            </section>


          </div>
        </div>
      </div>

    <?php

    } ?>











    <?php
    //       echo '<pre>';
    // print_r($_SESSION['userData']);
    // echo '</pre>';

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

                  <?php if ($estado['estado_viatico'] == 5) { ?>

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
              <h4 class="mb-0"><i class="fas fa-briefcase me-2"></i> Viáticos Generales</h4>
            </div>


            <div class="row invoice-info">
              <div class="col-4">
                <address><strong><i class="fas fa-building text-primary"></i><?= NOMBRE_EMPESA; ?></strong><br>
                  <?= DIRECCION ?><br>

                  <a href="<?= WEB_EMPRESA ?>" target="_blank">www.ldrsolutions.mx</a>
                </address>
              </div>
              <div class="col-4">
                <address><strong><i class="fas fa-user text-primary"></i>Solicitante: <?= $usuarioSolicita['nombreusuario'] ?></strong><br>
                  <i class="fas fa-phone-alt"></i> Tel: <?= $usuarioSolicita['telefono_personal'] ?><br>
                  <i class="fas fa-envelope email_solicitante"></i> Email: <span id="email_solicitante"><?= $usuarioSolicita['email_corporativo'] ?></span><br>
                  <i class="fas fa-calendar-alt"></i> Fecha Solicitud: <span id="email_solicitante"><?= $usuarioSolicita['fechacreacion'] ?></span>

                </address>
              </div>
              <div class="col-4">
                <b class="folio_solicitud"><i class="fas fa-user text-primary"></i> Titular: <?= $usuarioSolicita['biaticos_nombre_titular'] ?></b><br>
                <b class="folio_solicitud"><i class="fas fa-university text-primary"></i> Banco: <?= $usuarioSolicita['nombre_banco'] ?></b><br>
                <b class="folio_solicitud"><i class="fas fa-credit-card text-primary"></i> No. Cuenta: <?= $usuarioSolicita['biaticos_numero_cuenta'] ?></b><br>
                <b class="folio_solicitud"><i class="fas fa-key text-primary"></i> CLABE: <?= $usuarioSolicita['biaticos_clabe_interbancaria'] ?></b><br



                  <?php
                  /*         $estado = $usuarioSolicita['estado_viatico'] ?? '';
                                switch ($estado) {
                                  case 2:
                                    echo '<span style="background-color: #FFA500; color: #fff; padding: 4px 8px; border-radius: 5px; font-weight: bold;">En Revisión</span>';
                                    break;
                                  case 4:
                                    echo '<span style="background-color: #dc3545; color: #fff; padding: 4px 8px; border-radius: 5px; font-weight: bold;">Rechazada por Jefatura</span>';
                                    break;
                                  case 5:
                                    echo '<span style="background-color: #28a745; color: #fff; padding: 4px 8px; border-radius: 5px; font-weight: bold;">Aprobado por Jefatura</span>';
                                    break;
                                  case 7:
                                    echo '<span style="background-color: #dc3545; color: #fff; padding: 4px 8px; border-radius: 5px; font-weight: bold;">Rechazado por Finanzas</span>';
                                    break;
                                  case 8:
                                    echo '<span style="background-color: #28a745; color: #fff; padding: 4px 8px; border-radius: 5px; font-weight: bold;">Solicitud Aprobada</span>';
                                    break;
                                  default:
                                    echo '<span style="background-color: #6c757d; color: #fff; padding: 4px 8px; border-radius: 5px;">Sin definir</span>';
                                    break;
                                }
                    */
                  ?>
                  <br>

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

<?php if($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx'){  ?>
                    <tr>
                      <th><i class="fas fa-align-left"></i> Centro de Costo Inicial</th>
                      <td>

                        <?= $usuarioSolicita['nombre_centro'] ?>


                      </td>
                    </tr>

                    <tr>
                      <th><i class="fas fa-align-left"></i> Centro de Costo Final</th>


                      <!-- <td>
  <div class="d-flex align-items-center gap-2">
    <input type="hidden" id="centroCostoSeleccionado" value="<?= $usuarioSolicita['idcc_area_final'] ?>">
    <input type="hidden" id="idviaticodos" name="idviaticodos" value="<?= $usuarioSolicita['idviatico'] ?>">
    <div class="flex-grow-1" style="max-width: 50%;">
<select class="form-control selectpicker" data-live-search="true"
                          id="listCentrosCosto" name="listCentrosCosto" required></select>

                          <select class="form-control selectpicker mt-2" data-live-search="true"
        id="listDirecciones" name="listDirecciones" disabled>
  <option value="">Seleccione una dirección</option>
</select>
    </div>
    <button type="button" class="btn btn-primary btn-sm" id="btnActualizarCC">
      <i class="fas fa-sync-alt" aria-hidden="true"></i> Actualizar
    </button>
  </div>
</td> -->








<td>
  <div class="d-flex align-items-center gap-2 w-100">
    <!-- valores guardados -->
    <input type="hidden" id="centroCostoSeleccionado" value="<?= $usuarioSolicita['idcc_area_final'] ?>">
      <input type="hidden" id="direccionescentroCostoSeleccionado" value="<?= $usuarioSolicita['id_area_centro_costos'] ?>">
    <input type="hidden" id="idviaticodos" name="idviaticodos" value="<?= $usuarioSolicita['idviatico'] ?>">

    <!-- Select CC (mitad del ancho) -->
    <!-- <div class="flex-grow-1" style="max-width: 50%;">
      <select class="form-control selectpicker" data-live-search="true"
              id="listCentrosCosto" name="listCentrosCosto" required></select>
    </div> -->

    <!-- Inputs dinámicos -->
<div class="d-flex flex-column" style="min-width: 260px;">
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


    <!-- Botón -->

  </div>
</td>















                    </tr>

<?php }  ?>



                  </tbody>
                </table>
              </div>
            </div>







            <div class="row">
              <div class="col-12 table-responsive">
                <table class="table table-striped">
                  <thead class="thead-dark">
                    <tr>
                      <th>Concepto</th>
                      <th class="text-center">Comentarios</th>
                      <th class="text-center">Días</th>
                      <th class="text-center">Monto Diario</th>
                      <th class="text-right">Subtotal</th>

                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $subtotal = 0;
                    if (count($detalle) > 0) {
                      foreach ($detalle as $producto) {

                    ?>
                        <tr>
                          <td><?= $producto['concepto'] ?></td>
                          <td class="text-center"><?= $producto['comentario'] ?></td>
                          <td class="text-center"><?= $producto['dias'] ?></td>
                          <td class="text-center"><?= formatMoney($producto['solicituddiaria']) ?></td>
                          <td class="text-right"><?= formatMoney($producto['subtotal']) ?></td>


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




            <?php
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


    <?php
            if ($usuarioSolicita['estado_viatico'] == 10) {
            ?>
                      <tr>
                        <th><i class="fas fa-comment-alt"></i> Comprobante de pago (Adelanto)</th>
                        <td><a href="<?= media(); ?>/uploads/comprobantes/<?= $usuarioSolicita['rutadestino'] ?>" class="btn btn-info btn-sm" title="Ver Comprobantes">
                            <i class="fas fa-eye"></i> Ver comprobante
                          </a></td>
                      </tr>

                         <?php
            }
            ?>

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
                    <button class="btn btn-success" style="width: 300px;" type="button" onclick="openModal(<?php echo $usuarioSolicita['idviatico'] ?>,'<?= $usuarioSolicita['codigo_solicitud'] ?>')">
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


                if ($_SESSION['userData']['id_colaborador'] != $usuarioSolicitaEstado['id_colaborador'] && $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' && $usuarioSolicita['estado_viatico'] < 9) {
                ?>
                  <button class="btn btn-success" style="width: 300px;" type="button" onclick="openModalValidateCompras(<?php echo $usuarioSolicita['idviatico'] ?>,'<?= $usuarioSolicita['codigo_solicitud'] ?>')">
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