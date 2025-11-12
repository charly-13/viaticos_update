<?php headerAdmin($data);

?>
    

<main class="app-content">
      <div class="app-title">
        <div>
          <h1><i class="fa fa-dashboard"></i><?= $data['page_title'] ?></h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="<?= base_url(); ?>/dashboard">Dashboard</a></li>
        </ul>
      </div>
      <div class="row">
       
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


      <div class="col-md-3">
  <div class="card shadow-sm border-0 h-100 text-center">
    <div class="card-body p-3">
      <h5 class="card-title mb-3 text-primary fw-bold">Solicitud de Reembolso</h5>
      <div 
        class="image-container mx-auto" 
        style="cursor: pointer; overflow: hidden; border-radius: 12px;" 
        onclick="abrirModalYRedirigirReembolsos()"
      >
        <img 
          src="<?= media() ?>/images/reembolso_01.png" 
          alt="Reembolsos" 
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






    <?php if ($_SESSION['userData']['tarjeta_clara'] == 1) {?>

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
    </div>
  </div>
</div>

        <?php } ?>


</div>

<br><br>

  <?php  if($_SESSION['userData']['usuario_posventa'] == 'SI') { ?>
<br>
 <div class="row">
<div class="col-md-3">
      <div class="card shadow-sm border-0 h-100 text-center">
        <div class="card-body p-3">
          <h5 class="card-title mb-3 text-primary fw-bold">POSVENTA</h5>
          <div class="image-container mx-auto" onclick="abrirModalYRedirigirPosventa()">
            <img 
              src="<?= media() ?>/images/viaticos_general_01.png" 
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




<!--
 <div class="row g-4">

  <div class="col-12 col-lg-3">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div class="section-title">
          <i class="fa fa-coins me-2 text-primary"></i>
          <strong>Viáticos Generales</strong>
        </div>
        <span class="badge bg-light text-dark">
          <span id="badgeVuelos">0</span> solicitudes
        </span>
      </div>
      <div class="card-body">
        <div class="input-group mb-3">
          <span class="input-group-text bg-white border-end-0"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control border-start-0 search-input" placeholder="Buscar por folio, destino, estatus…" data-search-target="#listaVuelos">
        </div>
        <ul class="list-group list-group-flush list-scroll" id="listaVuelos">
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio VG-000134</strong></div>
              <div class="meta text-muted">Destino: Puebla · Fecha: 2025-09-18</div>
            </div>
            <div class="text-end">
              <span class="badge bg-warning text-dark estatus-badge">En revisión</span><br>
              <a href="#/viaticos-generales/134" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio VG-000135</strong></div>
              <div class="meta text-muted">Destino: Toluca · Fecha: 2025-09-20</div>
            </div>
            <div class="text-end">
              <span class="badge bg-success estatus-badge">Aprobada</span><br>
              <a href="#/viaticos-generales/135" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio VG-000136</strong></div>
              <div class="meta text-muted">Destino: Querétaro · Fecha: 2025-09-22</div>
            </div>
            <div class="text-end">
              <span class="badge bg-secondary estatus-badge">Cerrada</span><br>
              <a href="#/viaticos-generales/136" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
        </ul>
      </div>
      <div class="card-footer bg-white d-flex justify-content-between">
        <a class="btn btn-link p-0 btn-sm" id="verTodasVuelos" href="<?= base_url(); ?>/viaticos-generales">
          <i class="fa fa-list-ul me-1"></i> Ver todas
        </a>
        <button class="btn btn-primary btn-sm d-inline-flex align-items-center" id="nuevaVuelo"
          onclick="abrirModalYRedirigirComprobacionesClara()">
          <i class="fa fa-plus-circle me-1"></i> Nueva
        </button>
      </div>
    </div>
  </div>


  <div class="col-12 col-lg-3">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div class="section-title">
          <i class="fa fa-building me-2 text-success"></i>
          <strong>Vuelos y Hoteles</strong>
        </div>
        <span class="badge bg-light text-dark"><span id="badgeHoteles">0</span> solicitudes</span>
      </div>
      <div class="card-body">
        <div class="input-group mb-3">
          <span class="input-group-text bg-white border-end-0"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control border-start-0 search-input" placeholder="Buscar por folio, ciudad, estatus…" data-search-target="#listaHoteles">
        </div>
        <ul class="list-group list-group-flush list-scroll" id="listaHoteles">

          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio VH-001042</strong></div>
              <div class="meta text-muted">Ciudad: CDMX · Vuelo: 2025-09-19</div>
            </div>
            <div class="text-end">
              <span class="badge bg-info text-dark estatus-badge">Cotizando</span><br>
              <a href="#/vuelos-hoteles/1042" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio VH-001043</strong></div>
              <div class="meta text-muted">Ciudad: Monterrey · Hotel: 2025-09-21</div>
            </div>
            <div class="text-end">
              <span class="badge bg-success estatus-badge">Confirmada</span><br>
              <a href="#/vuelos-hoteles/1043" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio VH-001044</strong></div>
              <div class="meta text-muted">Ciudad: GDL · Vuelo: 2025-09-25</div>
            </div>
            <div class="text-end">
              <span class="badge bg-warning text-dark estatus-badge">Pendiente</span><br>
              <a href="#/vuelos-hoteles/1044" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
        </ul>
      </div>
      <div class="card-footer bg-white d-flex justify-content-between">
        <a class="btn btn-link p-0 btn-sm" id="verTodasHoteles" href="<?= base_url(); ?>/vuelos-hoteles">
          <i class="fa fa-list-ul me-1"></i> Ver todas
        </a>
        <button class="btn btn-success btn-sm d-inline-flex align-items-center" id="nuevaHotel"
          onclick="abrirModalYRedirigirComprobacionesClara()">
          <i class="fa fa-plus-circle me-1"></i> Nueva
        </button>
      </div>
    </div>
  </div>


  <div class="col-12 col-lg-3">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div class="section-title">
          <i class="fa fa-coins me-2 text-secondary"></i>
          <strong>Solicitud de Reembolso</strong>
        </div>
        <span class="badge bg-light text-dark"><span id="badgeViaticos">0</span> solicitudes</span>
      </div>
      <div class="card-body">
        <div class="input-group mb-3">
          <span class="input-group-text bg-white border-end-0"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control border-start-0 search-input" placeholder="Buscar por folio, concepto, estatus…" data-search-target="#listaViaticos">
        </div>
        <ul class="list-group list-group-flush list-scroll" id="listaViaticos">
    
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio RE-000771</strong></div>
              <div class="meta text-muted">Concepto: Gasolina · Monto: $1,250</div>
            </div>
            <div class="text-end">
              <span class="badge bg-warning text-dark estatus-badge">En revisión</span><br>
              <a href="#/reembolsos/771" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio RE-000772</strong></div>
              <div class="meta text-muted">Concepto: Casetas · Monto: $540</div>
            </div>
            <div class="text-end">
              <span class="badge bg-success estatus-badge">Aprobado</span><br>
              <a href="#/reembolsos/772" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio RE-000773</strong></div>
              <div class="meta text-muted">Concepto: Estacionamiento · Monto: $120</div>
            </div>
            <div class="text-end">
              <span class="badge bg-danger estatus-badge">Rechazado</span><br>
              <a href="#/reembolsos/773" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
        </ul>
      </div>
      <div class="card-footer bg-white d-flex justify-content-between">
        <a class="btn btn-link p-0 btn-sm" id="verTodasViaticos" href="<?= base_url(); ?>/solicitudes-reembolso">
          <i class="fa fa-list-ul me-1"></i> Ver todas
        </a>
        <button class="btn btn-secondary btn-sm d-inline-flex align-items-center" id="nuevaViatico"
          onclick="abrirModalYRedirigirComprobacionesClara()">
          <i class="fa fa-plus-circle me-1"></i> Nueva
        </button>
      </div>
    </div>
  </div>


  <div class="col-12 col-lg-3">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div class="section-title">
          <i class="fa fa-receipt me-2 text-dark"></i>
          <strong>Comprobación Clara</strong>
        </div>
        <span class="badge bg-light text-dark"><span id="badgeReembolsos">0</span> solicitudes</span>
      </div>
      <div class="card-body">
        <div class="input-group mb-3">
          <span class="input-group-text bg-white border-end-0"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control border-start-0 search-input" placeholder="Buscar por folio, concepto, estatus…" data-search-target="#listaReembolsos">
        </div>
        <ul class="list-group list-group-flush list-scroll" id="listaReembolsos">

          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio CC-002201</strong></div>
              <div class="meta text-muted">Periodo: 01–15 Sep · Total: $5,340</div>
            </div>
            <div class="text-end">
              <span class="badge bg-info text-dark estatus-badge">Pendiente comprobación</span><br>
              <a href="#/comprobacion-clara/2201" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio CC-002202</strong></div>
              <div class="meta text-muted">Periodo: 16–30 Ago · Total: $4,120</div>
            </div>
            <div class="text-end">
              <span class="badge bg-success estatus-badge">Comprobada</span><br>
              <a href="#/comprobacion-clara/2202" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div><strong>Folio CC-002203</strong></div>
              <div class="meta text-muted">Periodo: 01–15 Ago · Total: $3,980</div>
            </div>
            <div class="text-end">
              <span class="badge bg-secondary estatus-badge">Cerrada</span><br>
              <a href="#/comprobacion-clara/2203" class="acciones"><i class="fa fa-eye me-1"></i><small>Ver</small></a>
            </div>
          </li>
        </ul>
      </div>
      <div class="card-footer bg-white d-flex justify-content-between">
        <a class="btn btn-link p-0 btn-sm" id="verTodasReembolsos" href="<?= base_url(); ?>/comprobacion-clara">
          <i class="fa fa-list-ul me-1"></i> Ver todas
        </a>
        <button class="btn btn-dark btn-sm d-inline-flex align-items-center" id="nuevoReembolso"
          onclick="abrirModalYRedirigirComprobacionesClara()">
          <i class="fa fa-plus-circle me-1"></i> Nuevas
        </button>
      </div>
    </div>
  </div>
</div> -->









    </main>
<?php footerAdmin($data); ?>
