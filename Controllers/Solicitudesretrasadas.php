<?php
class Solicitudesretrasadas extends Controllers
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

    public function Solicitudesretrasadas()
    {
  
        // if (empty($_SESSION['login'])) {
        //     header("Location: " . base_url() . "/logout");
        //     exit();
        // }
        $data['page_tag'] = "Comprobantes Retrasados";
        $data['page_title'] = "Viáticos  <small>Comprobantes Retrasados</small>";
        $data['page_name'] = "Comprobantes Retrasados";
        $data['page_functions_js'] = "functions_solicitudesretrasadas.js";
        $this->views->getView($this, "solicitudesretrasadas", $data);
    }

   

    public function getSolicitudesRetrasadas()
    {


        $arrData = $this->model->solicitudesRetrasadas();




    
        for ($i = 0; $i < count($arrData); $i++) {
            // $btnView = '';
            // $btnComprobante = '';
            $btnDelete = '';
            $estadoViaticoNum = $arrData[$i]['estado_viatico']; 
            $faltanComprobantes = $arrData[$i]['faltan_comprobantes']; 


            if ($estadoViaticoNum == 2) {
                $arrData[$i]['estado_viatico'] = '<span class="badge badge-warning">En revisión</span>';
            } else if ($estadoViaticoNum == 4) {
                $arrData[$i]['estado_viatico'] = '<span class="badge badge-danger">Rechazada por Jefe Directo</span>';
            } else if ($estadoViaticoNum == 5) {
                $arrData[$i]['estado_viatico'] = '<span class="badge badge-success">Aprobado por Jefe Directo</span>';
            } else if ($estadoViaticoNum == 7) {
                $arrData[$i]['estado_viatico'] = '<span class="badge badge-danger">Rechazada por Jefe Superior</span>';
            } else if ($estadoViaticoNum == 8) {
                $arrData[$i]['estado_viatico'] = '<span class="badge badge-success">Aprobado por Jefe Superior</span>';
            } else if ($estadoViaticoNum == 9) {
                $arrData[$i]['estado_viatico'] = '<span class="badge badge-success">Rechazada por Compras</span>';
            } else if ($estadoViaticoNum == 10) {
                $arrData[$i]['estado_viatico'] = '<span class="badge badge-success">Solicitud Aprobada</span>';
            }

            if($faltanComprobantes=='Si'){
                $arrData[$i]['comprobantes'] = '<span class="badge badge-success">Comprobantes listos</span>';
            }else{
 $arrData[$i]['comprobantes'] = '<span class="badge badge-danger">Comprobantes pendientes</span>';
            }


$baseUrl = base_url();
$idViatico = $arrData[$i]['idviatico'];
$correoSolicitante = $arrData[$i]['correo'];



// Botón: Ver comprobantes
$btnViewComprobantes = '
<a 
  href="' . $baseUrl . '/viaticosgenerales/comprobantes/' . $idViatico . '" 
  class="btn-comprobantes"
  title="Ver comprobantes de viáticos"
>
  <i class="fas fa-file-invoice-dollar"></i>
</a>';


// Botón: Enviar correo
$btnEnviarCorreo = '
<a 
  href="javascript:void(0);" 
  onclick="enviarCorreoComprobantes(' . $idViatico . ', \'' . $correoSolicitante . '\')" 
  class="btn-enviar-correo"
  title="Enviar correo para solicitar comprobantes"
>
  <i class="fas fa-envelope"></i>
</a>';

// Juntamos todos los botones
$arrData[$i]['options'] = '
<div class="text-center">
  ' . $btnViewComprobantes . '
  ' . $btnEnviarCorreo . '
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
			$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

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
