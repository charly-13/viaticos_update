<?php
class Solicitudesvh extends Controllers
{
    public function __construct()
    {
        parent::__construct();
        session_start();
        //session_regenerate_id(true);
        // if (empty($_SESSION['login'])) {
        //     header('Location: ' . base_url() . '/login');
        //     die();
        // }
    }

    public function solicitudesvh()
    {
  
        // if (empty($_SESSION['login'])) {
        //     header("Location: " . base_url() . "/logout");
        //     exit();
        // }
        $data['page_tag'] = "Solicitudes de Vuelos y hoteles";
        $data['page_title'] = "Viáticos  <small>Solicitudes de Vuelos y hoteles</small>";
        $data['page_name'] = "Solicitudes de Vuelos y hoteles";
        $data['page_functions_js'] = "functions_solicitudesvh.js";
        $this->views->getView($this, "solicitudesvh", $data);
    }

   

    public function getsolicitudesvueloshoteles()
    {

        $arrData = $this->model->solicitudesvueloshoteles();
    
        for ($i = 0; $i < count($arrData); $i++) {
            // $btnView = '';
            // $btnComprobante = '';
$baseUrl = base_url();
$idViatico = $arrData[$i]['idviatico'];

$tipo = $arrData[$i]['tipo_solicitud'];

$tipoSol ='';
if($tipo=='ambos'){
$arrData[$i]['tipo'] = 'Vuelo más Hotel';
}else if($tipo=='hotel'){
$arrData[$i]['tipo'] = 'Solo Hotel';
}else{
    $arrData[$i]['tipo'] = 'Solo Vuelo';
}




$btnVerSolicitud = '
<a 
  href="' . $baseUrl . '/vueloshoteles/solicitud/' . $idViatico . '" 
  class="btn-via-custom btn-via-solicitud"
  title="Ver solicitud completa"
>
  <i class="fas fa-eye"></i> Ver solicitud
</a>';

// $btnViewComprobantes = '
// <a 
//   href="' . $baseUrl . '/comprobantesgenerales/solicitud/' . $idViatico . '" 
//   class="btn-via-custom btn-via-comprobantes"
//   title="Ver comprobantes de viáticos"
// >
//   <i class="fas fa-file-invoice-dollar"></i> Ver comprobantes
// </a>';

// $btnEnviarCorreo = '
// <a 
//   href="javascript:void(0);" 
//   onclick="enviarCorreoComprobantes(' . $idViatico . ')" 
//   class="btn-via-custom btn-via-correo"
//   title="Enviar correo para solicitar comprobantes"
// >
//   <i class="fas fa-envelope"></i> Enviar correo
// </a>';

$arrData[$i]['options'] = '
<div class="via-btn-row">
  ' . $btnVerSolicitud . '
</div>';

    
        }
        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);

        die();
    }




}
