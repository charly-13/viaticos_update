<?php headerAdmin($data);
  getModal('modalCargaMasiva',$data);
    getModal('modalParametrosRptDirectores',$data);

//             ECHO '<PRE>';
// PRINT_R($_SESSION['USERDATA']);
// ECHO '</PRE>';

?>


<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-dashboard"></i><?= $data['page_title'] ?></h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?= base_url(); ?>/dashboard">Dashboard - Solicitudes</a></li>
    </ul>
  </div>


  <div class="row">
  <div class="col-md-12">
    <div class="alert alert-info d-flex align-items-center shadow-sm" role="alert" style="border-radius: 12px;">
      <i class="bi bi-info-circle-fill me-2 fs-4 text-primary"></i>
      <p class="mb-0" style="font-size: 15px;">
        Si cuentas con alguna duda o requieres apoyo, favor de comunicarte con el área de soporte a través del correo: 
        <a href="mailto:servicedeskit@ldrsolutions.com.mx" class="fw-bold text-decoration-none text-primary">
          servicedeskit@ldrsolutions.com.mx
        </a>
      </p>
    </div>
  </div>
</div>


  <div class="row">
    <div class="col-md-6">
      <div class="tile" style="height: 380px; display: flex; flex-direction: column;" >
        <h4 class="tile-title">Pendientes generales</h4>
         <?php if (count($data['solicitudesPendientes']) > 0) { ?>
        <div style="overflow-x:auto; width:100%;">
        <table class="table table-striped table-sm" style="min-width:600px;">
          <thead>
            <tr>
              <th>FOLIO</th>
              <th>Solicita</th>
              <th>Total</th>

              <th></th>

            </tr>
          </thead>
          <tbody>
            <?php

            if (count($data['solicitudesPendientes']) > 0) {
              foreach ($data['solicitudesPendientes'] as $solicitud) {
            ?>
                <tr>
                  <td><?= $solicitud['codigo_solicitud'] ?></td>
                  <td><?= $solicitud['correo'] ?></td>
                  <td><?= formatMoney($solicitud['total']) ?></td>
                 <td>
  <a href="<?= base_url() ?>/viaticosgenerales/solicitud/<?= $solicitud['idviatico'] ?>">
    <i class="fa fa-eye" aria-hidden="true" style="color: #e97e2e!important; margin-right: 4px;"></i>
   
  </a>
</td>
                </tr>
              <?php
              }
            } else {
              ?>
              <tr>
                <td colspan="4" class="text-center">No hay solicitudes pendientes.</td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
        </div>
                    <?php } else { ?>
      <!-- Mensaje sin estilos extra -->
      <div class="text-center p-3">
        No hay solicitudes pendientes.
      </div>
    <?php } ?>
      </div>
    </div>


    <div class="col-md-6">
      <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
        <h4 class="tile-title">Pendientes vuelos y hoteles</h4>
        
    <?php if (count($data['solicitudesPendientesVuelosHoteles']) > 0) { ?>
         <div style="overflow-x:auto; width:100%;">
        <table class="table table-striped table-sm" style="min-width:600px;">
          <thead>
            <tr>
              <th>FOLIO</th>
              <th>Solicita</th>
              <th>Fecha</th>

              <th></th>

            </tr>
          </thead>
          <tbody>
            <?php

         

            if (count($data['solicitudesPendientesVuelosHoteles']) > 0) {

             
              foreach ($data['solicitudesPendientesVuelosHoteles'] as $solicitud) {
            ?>
                <tr>
                  <td><?= $solicitud['codigo_solicitud'] ?></td>
                  <td><?= $solicitud['correo'] ?></td>
                  <td><?= $solicitud['fecha_registro'] ?></td>
                  <td><a href="<?= base_url() ?>/vueloshoteles/solicitud/<?= $solicitud['idviatico'] ?>"><i class="fa fa-eye" aria-hidden="true" style="color: #e97e2e!important; margin-right: 4px;"></i></a></td>
                </tr>
              <?php
              }
            } else {
              ?>
              <tr>
                <td colspan="4" class="text-center">No hay solicitudes pendientes.</td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
        </div>
            <?php } else { ?>
      <!-- Mensaje sin estilos extra -->
      <div class="text-center p-3">
        No hay solicitudes pendientes.
      </div>
    <?php } ?>
      </div>
    </div>

  </div>




    <div class="row">
    <div class="col-md-6">
      <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
        <h4 class="tile-title">Pendientes reembolsos</h4>
        <?php if (count($data['solicitudesPendientesReembolso']) > 0) { ?>
        <div style="overflow-x:auto; width:100%;">
        <table class="table table-striped table-sm" style="min-width:600px;">
          <thead>
            <tr>
              <th>FOLIO</th>
              <th>Solicita</th>
              <th>Total</th>

              <th></th>

            </tr>
          </thead>
          <tbody>
            <?php

            if (count($data['solicitudesPendientesReembolso']) > 0) {
              foreach ($data['solicitudesPendientesReembolso'] as $solicitud) {
            ?>
                <tr>
                  <td><?= $solicitud['codigo_solicitud'] ?></td>
                  <td><?= $solicitud['email_corporativo'] ?></td>
                  <td><?= formatMoney($solicitud['total']) ?></td>
                 <td>
  <a href="<?= base_url() ?>/reembolsos/solicitud/<?= $solicitud['idviatico'] ?>">
    <i class="fa fa-eye" aria-hidden="true" style="color: #e97e2e!important; margin-right: 4px;"></i>
   
  </a>
</td>
                </tr>
              <?php
              }
            } else {
              ?>
              <tr>
                <td colspan="4" class="text-center">No hay solicitudes pendientes.</td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
        </div>
                    <?php } else { ?>
      <!-- Mensaje sin estilos extra -->
      <div class="text-center p-3">
        No hay solicitudes pendientes.
      </div>
    <?php } ?>
      </div>
    </div>

        <div class="col-md-6">
      <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
        <h4 class="tile-title">Pendientes comprobación Clara</h4>
        <?php if (count($data['solicitudesPendientesClara']) > 0) { ?>
        <div style="overflow-x:auto; width:100%;">
        <table class="table table-striped table-sm" style="min-width:600px;">
          <thead>
            <tr>
              <th>FOLIO</th>
              <th>Solicita</th>
              <th>Total</th>

              <th></th>

            </tr>
          </thead>
          <tbody>
            <?php

            if (count($data['solicitudesPendientesClara']) > 0) {
              foreach ($data['solicitudesPendientesClara'] as $solicitud) {
            ?>
                <tr>
                  <td><?= $solicitud['codigo_solicitud'] ?></td>
                  <td><?= $solicitud['email_corporativo'] ?></td>
                  <td><?= formatMoney($solicitud['total']) ?></td>
                 <td>
  <a href="<?= base_url() ?>/comprobaciontarjetas/solicitud/<?= $solicitud['idviatico'] ?>">
    <i class="fa fa-eye" aria-hidden="true" style="color: #e97e2e!important; margin-right: 4px;"></i>
   
  </a>
</td>
                </tr>
              <?php
              }
            } else {
              ?>
              <tr>
                <td colspan="4" class="text-center">No hay solicitudes pendientes.</td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
        </div>
                            <?php } else { ?>
      <!-- Mensaje sin estilos extra -->
      <div class="text-center p-3">
        No hay solicitudes pendientes.
      </div>
    <?php } ?>
      </div>
    </div>

















      <?php //if ($_SESSION['userData']['email_usuario'] === 'sergio.chavarria@ldrsolutions.com.mx' || $_SESSION['userData']['email_usuario'] === 'carlos.cruz@ldrsolutions.com.mx') { 
      if ($_SESSION['userData']['email_usuario'] === 'carlos.cruz@ldrsolutions.com.mx' || $_SESSION['userData']['email_usuario'] === 'ever.hernandez@ldrsolutions.com.mx' || $_SESSION['userData']['email_usuario'] === 'sergio.chavarria@ldrsolutions.com.mx' || $_SESSION['userData']['email_usuario'] === 'astrid.sebastian@ldrsolutions.com.mx') {?>
        <div class="col-md-12">
      <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
        <h4 class="tile-title">Estatus pendiente — Adquisición de materiales</h4>
        <?php if (count($data['solicitudesPendientesPosventa']) > 0) { ?>
        <div style="overflow-x:auto; width:100%;">
        <table class="table table-striped table-sm" style="min-width:600px;">
          <thead>
            <tr>
              <th>FOLIO</th>
              <th>Solicita</th>
              <th>Total</th>

              <th></th>

            </tr>
          </thead>
          <tbody>
            <?php

            if (count($data['solicitudesPendientesPosventa']) > 0) {
              foreach ($data['solicitudesPendientesPosventa'] as $solicitud) {
            ?>
                <tr>
                  <td><?= $solicitud['codigo_solicitud'] ?></td>
                  <td><?= $solicitud['email_corporativo'] ?></td>
                  <td><?= formatMoney($solicitud['total']) ?></td>
                 <td>
  <a href="<?= base_url() ?>/posventa/solicitud/<?= $solicitud['idsolicitud'] ?>">
    <i class="fa fa-eye" aria-hidden="true" style="color: #e97e2e!important; margin-right: 4px;"></i>
   
  </a>
</td>
                </tr>
              <?php
              }
            } else {
              ?>
              <tr>
                <td colspan="4" class="text-center">No hay solicitudes pendientes.</td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
        </div>
                            <?php } else { ?>
      <!-- Mensaje sin estilos extra -->
      <div class="text-center p-3">
        No hay solicitudes pendientes.
      </div>
    <?php } ?>
      </div>
    </div>
    <?php } ?>







    <!-- ============ SOLICITUDES APROBADAS (TILE + TABS) ============ -->
<div class="col-md-12" >
  <div class="tile" >
    <h4 class="tile-title">
      <i class="fa fa-check-circle-o mr-2" aria-hidden="true"></i>
      SOLICITUDES APROBADAS Y FINALIZADAS
    </h4>

     <div class="mb-3">

     
      <?php if ($_SESSION['userData']['email_usuario'] != 'astrid.sebastian@ldrsolutions.com.mx') {?>
      <button 
        type="button"
        class="btn btn-primary btn-sm d-flex align-items-center"
        onclick="mdlReporteGeneral(<?= $_SESSION['userData']['id_colaborador'] ?>)">
        <i class="fa fa-file-excel-o mr-2"></i> 
        Extraer reporte general
      </button>

          <?php } ?>
    </div>

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs" role="tablist" style="margin-bottom: 12px;">
      <li class="nav-item">
        <a class="nav-link active" id="tab-generales" data-toggle="tab" href="#pane-generales" role="tab"
           aria-controls="pane-generales" aria-selected="true">GENERALES</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="tab-vh" data-toggle="tab" href="#pane-vh" role="tab"
           aria-controls="pane-vh" aria-selected="false">VUELOS &amp; HOTELES</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="tab-reembolsos" data-toggle="tab" href="#pane-reembolsos" role="tab"
           aria-controls="pane-reembolsos" aria-selected="false">REEMBOLSOS</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="tab-clara" data-toggle="tab" href="#pane-clara" role="tab"
           aria-controls="pane-clara" aria-selected="false">COMPROBACIÓN CLARA</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="tab-posventa" data-toggle="tab" href="#pane-posventa" role="tab"
           aria-controls="pane-posventa" aria-selected="false">POSVENTA</a>
      </li>
    </ul>

    <!-- Contenido de las pestañas -->
    <div class="tab-content">
      <!-- Generales -->
      <div class="tab-pane fade show active" id="pane-generales" role="tabpanel" aria-labelledby="tab-generales">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="tablaAprobadasGenerales">
            <thead class="table-light">
              <tr>
                <th style="width:160px">FOLIO</th>
                <th>SOLICITANTE</th>
                <th>FECHA DE REGISTRO</th>
                <th style="width:120px" class="text-center">ACCIÓN</th>
              </tr>
            </thead>
            <tbody>
              <tr class="text-center text-muted">
                <td colspan="4">No hay solicitudes finalizadas.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Vuelos & Hoteles -->
      <div class="tab-pane fade" id="pane-vh" role="tabpanel" aria-labelledby="tab-vh">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="tablaAprobadasVH">
            <thead class="table-light">
              <tr>
                <th style="width:160px">FOLIO</th>
                <th>SOLICITANTE</th>
                 <th>TIPO</th>
                <th>FECHA DE REGISTRO</th>
                <th style="width:120px" class="text-center">ACCIÓN</th>
              </tr>
            </thead>
            <tbody>
              <tr class="text-center text-muted">
                <td colspan="4">No hay solicitudes finalizadas.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Reembolsos -->
      <div class="tab-pane fade" id="pane-reembolsos" role="tabpanel" aria-labelledby="tab-reembolsos">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="tablaAprobadasReembolsos">
            <thead class="table-light">
              <tr>
                <th style="width:160px">FOLIO</th>
                <th>SOLICITANTE</th>
                <th>FECHA DE REGISTRO</th>
                <th style="width:120px" class="text-center">ACCIÓN</th>
              </tr>
            </thead>
            <tbody>
              <tr class="text-center text-muted">
                <td colspan="3">No hay solicitudes finalizadas.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Comprobación Clara -->
      <div class="tab-pane fade" id="pane-clara" role="tabpanel" aria-labelledby="tab-clara">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="tablaAprobadasClara">
            <thead class="table-light">
              <tr>
                <th style="width:160px">FOLIO</th>
                <th>SOLICITANTE</th>
                <th>FECHA DE REGISTRO</th>
                <th style="width:120px" class="text-center">ACCIÓN</th>
              </tr>
            </thead>
            <tbody>
              <tr class="text-center text-muted">
                <td colspan="3">No hay solicitudes finalizadas.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Posventa -->
      <div class="tab-pane fade" id="pane-posventa" role="tabpanel" aria-labelledby="tab-posventa">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="tablaAprobadasPosventa">
            <thead class="table-light">
              <tr>
                <th style="width:160px">FOLIO</th>
                <th>SOLICITANTE</th>
                <th>FECHA DE REGISTRO</th>
                <th style="width:120px" class="text-center">ACCIÓN</th>
              </tr>
            </thead>
            <tbody>
              <tr class="text-center text-muted">
                <td colspan="3">No hay solicitudes finalizadas.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div><!-- /.tab-content -->
  </div>
</div>
<!-- ============ /SOLICITUDES APROBADAS (TILE) ============ -->





  </div>



  




  




      <?php if ($_SESSION['userData']['email_usuario'] === 'astrid.sebastian@ldrsolutions.com.mx') {?>

<div class="row">

  <div class="col-md-6 col-lg-3">
    <a href="<?= base_url() ?>/solicitudesretrasadas" class="linkw">
      <div class="widget-small danger coloured-icon">
        <i class="icon fa fa-exclamation-triangle fa-3x"></i> <!-- Icono de advertencia/retraso -->
        <div class="info">
          <h6>Documentos con retraso</h6>
          <p><b><?= $data['solretraso']['total_con_retraso'] ?></b></p>
        </div>
      </div>
    </a>
  </div>

  <div class="col-md-6 col-lg-3">
    <a href="<?= base_url() ?>/solicitudespendientesevaluar" class="linkw">
      <div class="widget-small info coloured-icon">
        <i class="icon fa fa-tasks fa-3x"></i> 
        <div class="info">
          <h6>Pendientes de Evaluar</h6>
          <p><b><?= $data['pendientes_evaluar']['total_pendientes'] ?? 0 ?></b></p>
        </div>
      </div>
    </a>
  </div>

  <!-- <div class="col-md-6 col-lg-3">
    <a href="<?= base_url() ?>/solicitudesvg" class="linkw">
      <div class="widget-small primary coloured-icon">
        <i class="icon fa fa-file-alt fa-3x"></i> 
        <div class="info">
          <h6>Generales</h6>
          <p><b><?= $data['generales'] ?></b></p>
        </div>
      </div>
    </a>
  </div>

  <div class="col-md-6 col-lg-3">
    <a href="<?= base_url() ?>/solicitudesvh" class="linkw">
      <div class="widget-small warning coloured-icon">
        <i class="icon fa fa-plane fa-3x"></i> 
        <div class="info">
          <h6>Vuelos y hoteles</h6>
          <p><b><?= $data['vueloshoteles'] ?></b></p>
        </div>
      </div>
    </a>
  </div> -->
</div>


      <?php } ?>


  <!-- <div class="row">
    <div class="col-md-6">
      <div class="tile" style="height: 380px; display: flex; flex-direction: column;" onclick="abrirModalYRedirigir()">

        <div class="image-container">
          <img src="<?= media() ?>/images/ViaticosGenerales.png" alt="Imagen 2">
        </div>
      </div>
    </div>


    <div class="col-md-6">
      <div class="tile" style="height: 380px; display: flex; flex-direction: column;" onclick="abrirModalYRedirigirVH()">

        <div class="image-container">
          <img src="<?= media() ?>/images/VuelosyHoteles.png" alt="Imagen 2">
        </div>
      </div>
    </div>
  </div> -->



    <div class="row">
<!-- <div class="col-md-3">
  <div class="tile" style="height: 380px; display: flex; flex-direction: column;" onclick="abrirModalYRedirigir()">
    <h3 class="tile-title">Viáticos Generales</h3> 
    <div class="image-container" style="display: flex; justify-content: center; align-items: center;">
      <img src="<?= media() ?>/images/viaticos_general_01.png" 
           alt="Imagen 2" 
           style="max-width: 80%; height: auto; display: block;">
    </div>
  </div>
</div> -->

        <div class="col-md-3">
  <div class="card shadow-sm border-0 h-100 text-center">
    <div class="card-body p-3">
      <h5 class="card-title mb-3 text-primary fw-bold">Viáticos Generales</h5>
      <div 
        class="image-container mx-auto" 
        style="cursor: pointer; overflow: hidden; border-radius: 12px;" 
        onclick="abrirModalYRedirigir()"
      >
        <img 
          src="<?= media() ?>/images/viaticos_general_01.png" 
          alt="Viáticos Generales" 
          class="img-fluid w-100" 
          style="object-fit: cover; transition: transform 0.3s ease;"
          onmouseover="this.style.transform='scale(1.05)'" 
          onmouseout="this.style.transform='scale(1)'"
        >
         <i class="fa fa-hand-pointer-o overlay-icon"></i>
      </div>
    </div>
  </div>
</div>



  <!-- <div class="col-md-3">
    <div class="tile" style="height: 380px; display: flex; flex-direction: column;" onclick="abrirModalYRedirigirVH()">
   <h3 class="tile-title">Vuelos y Hoteles</h3>
      <div class="image-container" style="display: flex; justify-content: center; align-items: center;">
                <img src="<?= media() ?>/images/vuelos_01.png" alt="Imagen 2" style="max-width: 80%; height: auto; display: block;" >
      </div>
    </div>
  </div> -->

          <div class="col-md-3">
  <div class="card shadow-sm border-0 h-100 text-center">
    <div class="card-body p-3">
      <h5 class="card-title mb-3 text-primary fw-bold">Vuelos y Hoteles</h5>
      <div 
        class="image-container mx-auto" 
        style="cursor: pointer; overflow: hidden; border-radius: 12px;" 
        onclick="abrirModalYRedirigirVH()"
      >
        <img 
          src="<?= media() ?>/images/vuelos_01.png" 
          alt="Vuelos y hoteles" 
          class="img-fluid w-100" 
          style="object-fit: cover; transition: transform 0.3s ease;"
          onmouseover="this.style.transform='scale(1.05)'" 
          onmouseout="this.style.transform='scale(1)'"
        >
           <i class="fa fa-hand-pointer-o overlay-icon"></i>
      </div>
    </div>
  </div>
</div>

    <!-- <div class="col-md-3">
    <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
   <h3 class="tile-title">Solicitud de Reembolsos</h3> 
      <div class="image-container" style="display: flex; justify-content: center; align-items: center;" onclick="abrirModalYRedirigirReembolsos()">
                <img src="<?= media() ?>/images/reembolso_01.png" alt="Imagen 2"   style="max-width: 80%; height: auto; display: block;">
      </div>
    </div>
  </div> -->

<div class="col-md-3">
      <div class="card shadow-sm border-0 h-100 text-center">
        <div class="card-body p-3">
          <h5 class="card-title mb-3 text-primary fw-bold">Solicitud de Reembolsos</h5>
          <div class="image-container mx-auto" onclick="abrirModalYRedirigirReembolsos()">
            <img 
              src="<?= media() ?>/images/reembolso_01.png" 
              alt="Reembolsos" 
              class="img-fluid w-100">
            <!-- Ícono centrado -->
          <i class="fa fa-hand-pointer-o overlay-icon"></i>
          </div>
        </div>
      </div>
    </div>

      <?php if ($_SESSION['userData']['tarjeta_clara'] == 1) {?>
      <!-- <div class="col-md-3">
    <div class="tile" style="height: 380px; display: flex; flex-direction: column;" >
   <h3 class="tile-title">Comprobación Clara</h3> 
      <div class="image-container" style="display: flex; justify-content: center; align-items: center;" onclick="abrirModalYRedirigirComprobacionesClara()"> 
                <img src="<?= media() ?>/images/comprobacion_01.png" alt="Imagen 2"   style="max-width: 80%; height: auto; display: block;">
      </div>
    </div>
  </div> -->

  
    <div class="col-md-3"> 
  <div class="card shadow-sm border-0 h-100 text-center">
    <div class="card-body p-3">
      <h5 class="card-title mb-3 text-primary fw-bold">Comprobación Clara</h5>
      <div 
        class="image-container mx-auto" 
        style="cursor: pointer; overflow: hidden; border-radius: 12px;" 
        onclick="abrirModalYRedirigirComprobacionesClara()"
      >
        <img 
          src="<?= media() ?>/images/comprobacion_01.png" 
          alt="Comprobación Clara" 
          class="img-fluid w-100" 
          style="object-fit: cover; transition: transform 0.3s ease;"
          onmouseover="this.style.transform='scale(1.05)'" 
          onmouseout="this.style.transform='scale(1)'"
        >
         <i class="fa fa-hand-pointer-o overlay-icon"></i>
      </div>

            <?php if ($_SESSION['userData']['email_usuario'] === 'astrid.sebastian@ldrsolutions.com.mx') {?>
<br>
            <button class="btn btn-carga mt-auto" onclick="abrirModal()">
              <i class="fa fa-upload me-1"></i> Carga Masiva
            </button>
                <?php } else if($_SESSION['userData']['email_usuario'] === 'carlos.cruz@ldrsolutions.com.mx') { ?>

<br>
      <a href="<?= base_url(); ?>/masivotarjetaclara" class="text-decoration-none">
  <button class="btn btn-carga mt-auto">
    <i class="fa fa-upload me-1"></i> Carga Masiva Desarrollo
  </button>
</a>

   
                   <?php } ?>



    </div>
  </div>
</div>
       <?php } ?>


</div>

  <?php  if($_SESSION['userData']['usuario_posventa'] == 'SI') { ?>
<br>
 <div class="row">
<div class="col-md-3">
      <div class="card shadow-sm border-0 h-100 text-center">
        <div class="card-body p-3">
          <h5 class="card-title mb-3 text-primary fw-bold">POSVENTA</h5>
          <div class="image-container mx-auto" onclick="abrirModalYRedirigirPosventa()">
            <img 
              src="<?= media() ?>/images/Posventa01.png" 
              alt="Posventa" 
              class="img-fluid w-100">
            <!-- Ícono centrado -->
          <i class="fa fa-hand-pointer-o overlay-icon"></i>
          </div>
        </div>
      </div>
    </div>
 </div>

        <?php } ?>

           <br><br>
    <?php if ($_SESSION['userData']['email_usuario'] === 'astrid.sebastian@ldrsolutions.com.mx') {?>
        <!-- <div class="row">
        <div class="col-md-12">
          <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
            <div class="container-title">
              <h3 class="tile-title">Gasto por mes</h3>
              <div class="dflex">
                <input class="date-picker gastoMes" name="gastoMes" placeholder="Mes y Año">
                <button type="button" class="btngastoMes btn btn-info btn-sm" onclick="fntSearchVMes()"> <i class="fas fa-search"></i> </button>
              </div>
            </div>
            <div id="graficaMes"></div>
          </div>
        </div>

         </div> -->



 <div class="row">
          <div class="col-md-6">
          <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
            <div class="container-title">
              <h3 class="tile-title"><i class="fas fa-plane-departure"></i> Vuelos</h3>
              <div class="dflex">
                <input class="date-picker pagoMesVuelos" name="pagoMesVuelos" placeholder="Mes y Año" autocomplete="off">
                <button type="button" class="btnTipoVentaMes btn btn-info btn-sm" onclick="fntSearchGastosCcostoVuelos()"> <i class="fas fa-search"></i> </button>
              </div>
            </div>
            <div id="pagosMesAnioVuelos"></div>
          </div>
        </div>

                  <div class="col-md-6">
          <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
            <div class="container-title">
              <h3 class="tile-title">  <i class="fas fa-hotel"></i> Hoteles</h3>
              <div class="dflex">
                <input class="date-picker pagoMesHotel" name="pagoMesHotel" placeholder="Mes y Año" autocomplete="off">
                <button type="button" class="btnTipoVentaMes btn btn-info btn-sm" onclick="fntSearchGastosCcostoHotel()"> <i class="fas fa-search"></i> </button>
              </div>
            </div>
            <div id="pagosMesAnioHotel"></div>
          </div>
        </div>
 </div>


 <div class="row">
          <div class="col-md-12">
          <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
            <div class="container-title">
              <h3 class="tile-title"><i class="fas fa-briefcase"></i> Viáticos Generales</h3>
              <div class="dflex">
                <input class="date-picker pagoMes" name="pagoMes" placeholder="Mes y Año" autocomplete="off">
                <button type="button" class="btnTipoVentaMes btn btn-info btn-sm" onclick="fntSearchGastosCcostoGenerales()"> <i class="fas fa-search"></i> </button>
              </div>
            </div>
            <div id="pagosMesAnio"></div>
          </div>
        </div>
 </div>





      <div class="row">
        <div class="col-md-12">
          <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
            <div class="container-title">
              <h3 class="tile-title"> <i class="fas fa-plane-departure"></i> Gasto anual en transporte aéreo</h3>
              <div class="dflex">
                <input class="gastoAnioVuelos" name="gastoAnioVuelos" placeholder="Año" minlength="4" maxlength="4" onkeypress="return controlTag(event);">
                <button type="button" class="btnVentasAnio btn btn-info btn-sm" onclick="fntSearchAnioVuelos()"> <i class="fas fa-search"></i> </button>
              </div>
            </div>
            <div id="graficaAnioVuelos"></div>
          </div>
        </div>
      </div>

            <div class="row">
        <div class="col-md-12">
          <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
            <div class="container-title">
              <h3 class="tile-title"><i class="fas fa-hotel"></i> Gasto anual en hospedaje</h3>
              <div class="dflex">
                <input class="gastoAnioHoteles" name="gastoAnioHoteles" placeholder="Año" minlength="4" maxlength="4" onkeypress="return controlTag(event);">
                <button type="button" class="btnVentasAnio btn btn-info btn-sm" onclick="fntSearchAnioHoteles()"> <i class="fas fa-search"></i> </button>
              </div>
            </div>
            <div id="graficaAnioHoteles"></div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="tile" style="height: 380px; display: flex; flex-direction: column;">
            <div class="container-title">
              <h3 class="tile-title"><i class="fas fa-briefcase"></i> Gasto anual en viáticos generales</h3>
              <div class="dflex">
                <input class="gastoAnioGenerales" name="gastoAnioGenerales" placeholder="Año" minlength="4" maxlength="4" onkeypress="return controlTag(event);">
                <button type="button" class="btnVentasAnio btn btn-info btn-sm" onclick="fntSearchAnioGenerales()"> <i class="fas fa-search"></i> </button>
              </div>
            </div>
            <div id="graficaAnioGenerales"></div>
          </div>
        </div>
      </div>




      <?php } ?>



</main>
<?php footerAdmin($data); ?>

<script>

  /* =========================================================== */
/* =========================================================== */
/* ======== INICIO GRAFICAS DE POR CENTRO DE COSTO =========== */
/* =========================================================== */
/* =========================================================== */

Highcharts.chart('pagosMesAnio', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Distribución de Viáticos por Centro de Costo, <?= $data['gastocentroscosto']['mes'] . ' ' . $data['gastocentroscosto']['anio'] ?>'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>${point.y:.2f} MXN</b>'
    },
    accessibility: {
        point: {
            valueSuffix: 'MXN'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: ${point.y:.2f}'
            }
        }
    },
    series: [{
        name: 'Gasto',
        colorByPoint: true,
        data: [
            <?php foreach ($data['gastocentroscosto']['centros'] as $costo) {
                echo "{name:'" . $costo['centro_costo'] . "', y:" . floatval($costo['total_gasto']) . "},";
            } ?>
        ]
    }]
});



Highcharts.chart('pagosMesAnioVuelos', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Distribución de Gastos Aéreos por Centro de Costo, <?= $data['gastocentroscostovuelos']['mes'] . ' ' . $data['gastocentroscostovuelos']['anio'] ?>'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>${point.y:.2f} MXN</b>'
    },
    accessibility: {
        point: {
            valueSuffix: 'MXN'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: ${point.y:.2f}'
            }
        }
    },
    series: [{
        name: 'Gasto',
        colorByPoint: true,
        data: [
            <?php foreach ($data['gastocentroscostovuelos']['centros'] as $costo) {
                echo "{name:'" . $costo['centro_costo'] . "', y:" . floatval($costo['total_gasto']) . "},";
            } ?>
        ]
    }]
});


Highcharts.chart('pagosMesAnioHotel', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Distribución de Gastos en Hoteles por Centro de Costo, <?= $data['gastocentroscostohotel']['mes'] . ' ' . $data['gastocentroscostohotel']['anio'] ?>'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>${point.y:.2f} MXN</b>'
    },
    accessibility: {
        point: {
            valueSuffix: 'MXN'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: ${point.y:.2f}'
            }
        }
    },
    series: [{
        name: 'Gasto',
        colorByPoint: true,
        data: [
            <?php foreach ($data['gastocentroscostohotel']['centros'] as $costo) {
                echo "{name:'" . $costo['centro_costo'] . "', y:" . floatval($costo['total_gasto']) . "},";
            } ?>
        ]
    }]
});

<?php 

/* =========================================================== */
/* =========================================================== */
/* ======== FIN GRAFICAS DE POR CENTRO DE COSTO =========== */
/* =========================================================== */
/* =========================================================== */
	
?>



<?php 

/* =========================================================== */
/* =========================================================== */
/* ======== INICIO GRAFICAS POR AÑO TOTALES ================= */
/* =========================================================== */
/* =========================================================== */
	
?>


  Highcharts.chart('graficaAnioGenerales', {
      chart: {
          type: 'column'
      },
      title: {
          text: 'Gasto del año <?= $data['gastoaniogeneral']['anio'] ?> '
      },
      subtitle: {
          text: 'Esdística de Gasto por mes'
      },
      xAxis: {
          type: 'category',
          labels: {
              rotation: -45,
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: ''
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Gasto en <?= $data['gastoaniogeneral']['anio'] ?>: <b>{point.y:.1f} MXN</b>'
      },
      series: [{
          name: 'Gasto',
            color: '#1E76C0', // Aquí defines el color de todas las columnas
          data: [
            <?php 
              foreach ($data['gastoaniogeneral']['meses'] as $mes) {
                echo "['".$mes['mes']."',".$mes['gasto']."],";
              }
             ?>                 
          ],
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              align: 'right',
              format: '{point.y:.1f}', // one decimal
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      }]
  });



  
  Highcharts.chart('graficaAnioVuelos', {
      chart: {
          type: 'column'
      },
      title: {
          text: 'Gasto del año <?= $data['gastoaniovuelo']['anio'] ?> '
      },
      subtitle: {
          text: 'Esdística de Gasto por mes'
      },
      xAxis: {
          type: 'category',
          labels: {
              rotation: -45,
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: ''
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Gasto en <?= $data['gastoaniovuelo']['anio'] ?>: <b>{point.y:.1f} MXN</b>'
      },
      series: [{
          name: 'Gasto',
            color: '#e97e2e', // Aquí defines el color de todas las columnas
          data: [
            <?php 
              foreach ($data['gastoaniovuelo']['meses'] as $mes) {
                echo "['".$mes['mes']."',".$mes['gasto']."],";
              }
             ?>                 
          ],
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              align: 'right',
              format: '{point.y:.1f}', // one decimal
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      }]
  });

  

    
  Highcharts.chart('graficaAnioHoteles', {
      chart: {
          type: 'column'
      },
      title: {
          text: 'Gasto del año <?= $data['gastoaniohotel']['anio'] ?> '
      },
      subtitle: {
          text: 'Esdística de Gasto por mes'
      },
      xAxis: {
          type: 'category',
          labels: {
              rotation: -45,
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: ''
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Gasto en <?= $data['gastoaniohotel']['anio'] ?>: <b>{point.y:.1f} MXN</b>'
      },
      series: [{
          name: 'Gasto',
            color: '#CA504C', // Aquí defines el color de todas las columnas
          data: [
            <?php 
              foreach ($data['gastoaniohotel']['meses'] as $mes) {
                echo "['".$mes['mes']."',".$mes['gasto']."],";
              }
             ?>                 
          ],
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              align: 'right',
              format: '{point.y:.1f}', // one decimal
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      }]
  });


<?php 

/* =========================================================== */
/* =========================================================== */
/* ============ FIN GRAFICAS POR AÑO TOTALES ================= */
/* =========================================================== */
/* =========================================================== */
	
?>









  Highcharts.chart('graficaMes', {
      chart: {
          type: 'line'
      },
      title: {
          text: 'Gasto de <?= $data['gastoMDiavGenerales']['mes'].' del '.$data['gastoMDiavGenerales']['anio'] ?>'
      },
      subtitle: {
          text: 'Total de Gasto <?= SMONEY.'. '.formatMoney($data['gastoMDiavGenerales']['total']) ?> '
      },
      xAxis: {
          // categories: [
          //   <?php 
          //       foreach ($data['gastoMDiavGenerales']['ventas'] as $dia) {
          //         echo $dia['dia'].",";
          //       }
          //   ?>
          // ]
      },
      yAxis: {
          title: {
              text: ''
          }
      },
      plotOptions: {
          line: {
              dataLabels: {
                  enabled: true
              },
              enableMouseTracking: false
          }
      },
      series: [{
          name: 'Viáticos Generales',
          data: [
            <?php 
                foreach ($data['gastoMDiavGenerales']['generales'] as $dia) {
                  echo $dia['total'].",";
                }
            ?>
          ]
      },
    {
          name: 'Vuelos más hotel',
          data: [
            <?php 
                foreach ($data['gastoMDiavGenerales']['vhotel'] as $dia) {
                  echo $dia['total'].",";
                }
            ?>
          ]
      },]
  });
  


</script>
    


