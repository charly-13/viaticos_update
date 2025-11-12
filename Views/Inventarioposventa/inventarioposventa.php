<?php 
    headerAdmin($data); 

?>
    <main class="app-content">
      <div class="app-title">
        <div>
            <h1><i class="fas fa-chart-pie"></i> <?= $data['page_title'] ?>
              
                
        
            </h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="<?= base_url(); ?>/inventarioposventa"><?= $data['page_title'] ?></a></li>
        </ul>
      </div>
        <div class="row">
            <div class="col-md-12">
              <div class="tile">
                <div class="tile-body">
                  <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="tableInventario">
                      <thead>
                        <tr>
                          <th>UNIDAD</th>
                          <th>MATERIAL</th>
                          <th>PROVEEDOR</th>
                          <th>ASIGNADO</th>
                          <th>FECHA ASIGNACIÓN</th>
                          <th>TIPO</th>
                          <th>DESTINO</th>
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
    