<?php
class Solicitudespendientesevaluar extends Controllers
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

    public function solicitudespendientesevaluar()
    {
  
        // if (empty($_SESSION['login'])) {
        //     header("Location: " . base_url() . "/logout");
        //     exit();
        // }
        $data['page_tag'] = "Solicitudes con comprobantes de evaluar";
        $data['page_title'] = "Viáticos  <small>Solicitudes con comprobantes de evaluar</small>";
        $data['page_name'] = "Solicitudes con comprobantes de evaluar";
        $data['page_functions_js'] = "functions_solicitudespendientesevaluar.js";
        $this->views->getView($this, "solicitudespendientesevaluar", $data);
    }

   

    public function getSolicitudesPendientesEvaluar()
    {


        $arrData = $this->model->solicitudesPendientesaEvaluar();


    
        for ($i = 0; $i < count($arrData); $i++) {
            // $btnView = '';
            // $btnComprobante = '';

        
$baseUrl = base_url();
$idViatico = $arrData[$i]['idviatico'];

// Botón: Ver comprobantes
$btnViewComprobantes = '
<a 
  href="' . $baseUrl . '/comprobantesgenerales/solicitud/' . $idViatico . '" 
  class="btn-comprobantes"
  title="Ver comprobantes de viáticos"
>
  <i class="fas fa-file-invoice-dollar"></i>
</a>';
// Juntamos todos los botones
$arrData[$i]['options'] = '
<div class="text-center">
  ' . $btnViewComprobantes . '
</div>'; 
        }
        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);

        die();
    }



    	public function solicitudComprobantes()
	{

	       $intIdViatico = $_POST['idviatico'] ?? '';
			$email = $_POST['emailSolicitante'] ?? '';
			$strTexto = $_POST['txtTexto'] ?? '';


				// Ahora guarda en BD
			

			$url_recovery = base_url() . '/viaticosgenerales/comprobantes/' . $intIdViatico;
			$correos_copias = "carloscc_1997@outlook.com";

			$dataUsuario = array(
				'email' => $email,
				'texto' =>$strTexto,
				'asunto' => 'Comprobación Pendiente de Viáticos ',
				'url_recovery' => $url_recovery
			);


			$sendEmail = sendMailLocal($dataUsuario, 'mail_solicitud_comprobantes', $correos_copias);
			if ($sendEmail) {
				$arrResponse = array('status' => true, 'msg' => 'El usuario ha sido notificado para realizar la carga de sus comprobantes de gastos');
			}


			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		
	}


}
