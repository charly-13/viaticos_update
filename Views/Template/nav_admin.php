    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <aside class="app-sidebar">
        <div class="app-sidebar__user"><img class="app-sidebar__user-avatar" src="https://ldrhsys.ldrhumanresources.com/Cliente/img/avatars/<?= $_SESSION['userData']['avatar']; ?>.png" alt="User Image">
            <div>
                <p class="app-sidebar__user-name"><?= $_SESSION['userData']['nombre_1']; ?></p>
            </div>
        </div>
        <ul class="app-menu">
            <li>
                <a class="app-menu__item" href="https://ldrhsys.ldrhumanresources.com/Cliente/interfaces/Inicio.php?resultado=ingreso">
                    <i class="app-menu__icon fas fa-arrow-left" aria-hidden="true"></i>
                    <span class="app-menu__label">LDR Intranet</span>
                </a>
            </li>

            <li>
                <a class="app-menu__item" href="<?= base_url(); ?>/dashboard">
                    <i class="app-menu__icon fa fa-dashboard"></i>
                    <span class="app-menu__label">Dashboard</span>
                </a>
            </li>



            <li class="treeview is-expanded">
                <a class="app-menu__item" href="#" data-toggle="treeview">
                    <i class="app-menu__icon fa fa-plane-departure" aria-hidden="true"></i>
                    <span class="app-menu__label">Solicitudes de Viáticos</span>
                    <i class="treeview-indicator fa fa-angle-right"></i>
                </a>
                <ul class="treeview-menu">

                    <li><a class="treeview-item" href="<?= base_url(); ?>/viaticosgenerales"><i class="icon fa fa-circle-o"></i> Viáticos Generales</a></li>


                    <li><a class="treeview-item" href="<?= base_url(); ?>/vueloshoteles"><i class="icon fa fa-circle-o"></i> Vuelos y Hoteles</a></li>

                    <li><a class="treeview-item" href="<?= base_url(); ?>/reembolsos"><i class="icon fa fa-circle-o"></i> Reembolsos</a></li>
                    <?php if ($_SESSION['userData']['tarjeta_clara'] == 1) { ?>
                        <li><a class="treeview-item" href="<?= base_url(); ?>/comprobaciontarjetas"><i class="icon fa fa-circle-o"></i>Comprobaciones Clara</a></li>
                    <?php } ?>
                </ul>
            </li>

   <?php if ($_SESSION['userData']['email_usuario'] === 'carlos.cruz@ldrsolutions.com.mx') { ?>
                        <li>
                <a class="app-menu__item" href="<?= base_url(); ?>/inventarioposventa">
                    <i class="app-menu__icon fa fa-boxes"></i>
                    <span class="app-menu__label">Inventario Posventa</span>
                </a>
            </li>

                  <?php } ?>

            <?php if ($_SESSION['userData']['id_area'] == "132000") { ?>

                <li class="treeview is-expanded">
                    <a class="app-menu__item" href="#" data-toggle="treeview">
                        <i class="app-menu__icon fa fa-file-invoice" aria-hidden="true"></i>
                        <span class="app-menu__label">Comprobantes</span>
                        <i class="treeview-indicator fa fa-angle-right"></i>
                    </a>
                    <ul class="treeview-menu">

                        <li><a class="treeview-item" href="<?= base_url(); ?>/comprobantesgenerales"><i class="icon fa fa-circle-o"></i> Comprobantes Generales</a></li>


                        <li><a class="treeview-item" href="<?= base_url(); ?>/vueloshoteles"><i class="icon fa fa-circle-o"></i> Vuelos y Hoteles</a></li>

                    </ul>
                </li>


            <?php
            }
            ?>













            <?php if ($_SESSION['userData']['email_usuario'] === 'astrid.sebastian@ldrsolutions.com.mx') { ?>

                <!-- <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/ccostos">
                        <i class="app-menu__icon fas fa-layer-group" aria-hidden="true"></i>
                        <span class="app-menu__label">Centros de Costo</span>
                    </a>
                </li> -->



                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/conciliaciones">
                        <i class="app-menu__icon fas fa-balance-scale" aria-hidden="true"></i>
                        <span class="app-menu__label">Conciliaciones</span>
                    </a>
                </li>

            <?php } ?>

            <?php if ($_SESSION['userData']['email_usuario'] === 'astrid.sebastian@ldrsolutions.com.mx' || $_SESSION['userData']['email_usuario'] === 'alejandro.reyes@ldrsolutions.com.mx' || $_SESSION['userData']['email_usuario'] === 'alexandra.gomez@ldrsolutions.com.mx') { ?>

                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/reportes">
                        <i class="app-menu__icon fas fa-chart-line" aria-hidden="true"></i>

                        <span class="app-menu__label">Reportes</span>
                    </a>
                </li>

            <?php } ?>





<?php
$emailUser = $_SESSION['userData']['email_usuario'] ?? '';
$rol   = $_SESSION['userData']['id_rol'] ?? '';



$isJenny = strtolower(trim($emailUser)) === 'astrid.sebastian@ldrsolutions.com.mx';
?>

  <?php if ($rol == "4") { ?>
<!-- 
          <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/reportesdir">
                        <i class="app-menu__icon fas fa-chart-line" aria-hidden="true"></i>

                        <span class="app-menu__label">Reportes</span>
                    </a>
                </li> -->

                    <?php }  ?>




<li class="treeview is-expanded">
  <a class="app-menu__item" href="#" data-toggle="treeview">
    <i class="app-menu__icon fa fa fa-question-circle" aria-hidden="true"></i>
    <span class="app-menu__label">Ayuda</span>
    <i class="treeview-indicator fa fa-angle-right"></i>
  </a>
  <ul class="treeview-menu">
    <?php if ($isJenny) { ?>
      <li>
        <a class="treeview-item" target="_blank" href="<?= media(); ?>/uploads/help/manual_compras.pdf">
          <i class="icon fa fa-circle-o"></i> Manual de usuario
        </a>
      </li>
    <?php } elseif ($rol == "1") { ?>
      <li>
        <a class="treeview-item" target="_blank" href="<?= media(); ?>/uploads/help/manual_operativos.pdf">
          <i class="icon fa fa-circle-o"></i> Manual de usuario
        </a>
      </li>
    <?php } elseif ($rol == "3") { ?>
      <li>
        <a class="treeview-item" target="_blank" href="<?= media(); ?>/uploads/help/manual_gerentes.pdf">
          <i class="icon fa fa-circle-o"></i> Manual de usuario
        </a>
      </li>
    <?php } elseif ($rol == "4" || $rol == "5") { ?>
      <li>
        <a class="treeview-item" target="_blank" href="<?= media(); ?>/uploads/help/manual_directores.pdf">
          <i class="icon fa fa-circle-o"></i> Manual de usuario
        </a>
      </li>
    <?php } ?>
  </ul>
</li>




            <li>
                <a class="app-menu__item" href="<?= base_url(); ?>/logout">
                    <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                    <span class="app-menu__label">Logout</span>
                </a>
            </li>
        </ul>
    </aside>