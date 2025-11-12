<?php 
    headerAdmin($data); 
//   getModal('modalSolicitarCorreoComprobantes',$data);

//     echo '<pre>';
// print_r($_SESSION['userData']);
// echo '</pre>';
    
?>
    <main class="app-content">
      <div class="app-title">
        <div>
            <h1><i class="fas fa-box-tissue"></i> <?= $data['page_title'] ?>
              
                <!-- <button class="btn btn-primary" type="button" onclick="openModal();" ><i class="fas fa-plus-circle"></i> Nuevo</button> -->
        
            </h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="<?= base_url(); ?>/solicitudesvg"><?= $data['page_title'] ?></a></li>
        </ul>
      </div>
        <div class="row">
            <div class="col-md-12">
              <div class="tile">
                <div class="tile-body">
                  <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="tablesolicitudesvh">
                      <thead>
                        <tr>
                          <th>ID SOLICITUD</th>
                          <th>Solicita</th>
                          <th>Fecha Captura</th>
                          <th>Tipo</th>
<th>Ámbito</th>
                          <th class="col-opciones">Acciones</th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
        </div>
    </main>
<?php footerAdmin($data); ?>
    