
<?php
class Conciliaciones extends Controllers
{
	public function __construct()
	{
		parent::__construct();
		session_start();
		//session_regenerate_id(true);
		if (empty($_SESSION['login'])) {
			header('Location: ' . base_url() . '/login');
			die();
		}
	}

	public function Conciliaciones()
	{
		if (empty($_SESSION['login'])) {
			header("Location: " . base_url() . "/logout");
			exit();
		}
		$data['page_tag'] = "Conciliaciones";
		$data['page_title'] = "Viáticos  <small>Conciliaciones</small>";
		$data['page_name'] = "conciliaciones";
		$data['page_functions_js'] = "functions_conciliaciones.js";
		$this->views->getView($this, "conciliaciones", $data);
	}


	public function getSelectUsuarios()
	{
		$htmlOptions = "";
		$arrData = $this->model->selectUsuarios();
		if (count($arrData) > 0) {
			for ($i = 0; $i < count($arrData); $i++) {

				$htmlOptions .= '<option value="' . $arrData[$i]['id_usuario'] . '">' . $arrData[$i]['correo'] . '</option>';
			}
		}
		echo $htmlOptions;
		die();
	}

	public function getConciliaciones()
	{


		$intUsuario = intval($_POST['listUsuarios']);
		$strDesde =  strClean($_POST['desde']);
		$strHasta = strClean($_POST['hasta']);
		$strEstado = strClean($_POST['estado']);


		$request_solicitudes = $this->model->mostrarSolicitudes($intUsuario, $strDesde, $strHasta, $strEstado);


		echo json_encode($request_solicitudes, JSON_UNESCAPED_UNICODE);

	}



	public function gestionReembolso()
	{



		if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'reembolso') {
			$idviatico = $_POST['idviaticorembolso'] ?? '';
			$comentarios = $_POST['comentarios'] ?? '';
			$montoDevolucionCrudo = $_POST['montoDevolucionCrudoReembolso'] ?? '';
			$montoReembolso = $_POST['montoReembolso'] ?? '';
			$emailReembolso = $_POST['emailReembolso'] ?? '';

			if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] == 0) {
				$codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
				$fechaHora = date('Ymd_His');
				$extensionArchivo = pathinfo($_FILES['comprobante']['name'], PATHINFO_EXTENSION);

				// Usa el ID del tramo como parte del nombre
				$nombreNuevoArchivo = 'reembolso_' . $idviatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

				$directorio = 'Assets/uploads/comprobantes_reembolsos/';
				if (!file_exists($directorio)) {
					mkdir($directorio, 0777, true);
				}

				$rutaDestino = $directorio . $nombreNuevoArchivo;
				$tmpArchivo = $_FILES['comprobante']['tmp_name'];

				if (!move_uploaded_file($tmpArchivo, $rutaDestino)) {
					$arrResponse = array("status" => false, "msg" => "Error al mover el comprobante de pago.");
					echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
					return;
				}

				// Ahora guarda en BD
				$insert = $this->model->insertReembolso($idviatico, $comentarios, $nombreNuevoArchivo, $montoDevolucionCrudo);

						if ($insert == 'ok') {
				$arrResponse = array('status' => true, 'msg' => 'El comprobante de reembolso ha sido enviado al usuario, quien ya ha sido notificado por correo electrónico!', 'idviatico' => $idviatico, 'diferencia' => $montoReembolso,'email' => $emailReembolso);
				$url_recovery = base_url() . '/viaticosgenerales/solicitud/' . $idviatico;
				$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

				$dataUsuario = array(
					'email' => $emailReembolso,
					'monto' => $montoReembolso,
					'asunto' => 'Viáticos Reembolso ',
					'url_recovery' => $url_recovery
				);

				$sendEmail = sendMailLocal($dataUsuario, 'mail_solicitante_reembolso', $correos_copias);
				if ($sendEmail) {
					$arrResponse = array('status' => true, 'msg' => 'Notificación enviada al solicitante sobre el reembolso.', 'idviatico' => $idviatico, 'diferencia' => $montoReembolso,'email' => $emailReembolso);
				}
				}
			} else {
				$arrResponse = array("status" => false, "msg" => "No se recibió ningún archivo.");
			}


			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
	}

	public function gestionDevolucion()
	{

		if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'devolucion') {
			$montoDevolucion = $_POST['montoDevolucion'] ?? '';
			$intIdViatico = $_POST['idviaticoDevolucion'] ?? '';
			$montoDevolucionCrudo = $_POST['montoDevolucionCrudo'] ?? '';
			$email = $_POST['emailSolicitante'] ?? '';
			$strTexto = $_POST['txtTexto'] ?? '';


				// Ahora guarda en BD
				$insert = $this->model->updateDevolucion($intIdViatico);

			$url_recovery = base_url() . '/viaticosgenerales/solicitud/' . $intIdViatico;
			$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

			$dataUsuario = array(
				'email' => $email,
				'monto' => $montoDevolucion,
				'texto' =>$strTexto,
				'asunto' => 'Viáticos Devolución ',
				'url_recovery' => $url_recovery
			);


			$sendEmail = sendMailLocal($dataUsuario, 'mail_conciliacion_devolucion', $correos_copias);
			if ($sendEmail) {
				$arrResponse = array('status' => true, 'msg' => 'Notificación enviada al solicitante para la devolución de viáticos. Te avisaremos cuando haya una respuesta.');
			}


			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
	}

	public function gestionConciliar()
	{
		if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'conciliar') {
			$intIdViatico = intval($_POST['idviatico']);
			$request_conciliacion = $this->model->conciliar($intIdViatico);

			if ($request_conciliacion == 'ok') {
				$arrResponse = array('status' => true, 'msg' => 'Solicitud de viáticos conciliada satisfactoriamente.');
			}

			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
	}

	

		public function gestionDevolucionSolicitante()
	{


		if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'devolucion') {
			$idviatico = $_POST['idviatico'] ?? '';
			$comentarios = $_POST['comentarios'] ?? '';
			$montoDevolucion= $_POST['total_conciliacion'] ?? '';
			$montoReembolso= $_POST['cantidadTransferir'] ?? '';
			$emailSolicitante= $_POST['email'] ?? '';

			if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] == 0) {
				$codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
				$fechaHora = date('Ymd_His');
				$extensionArchivo = pathinfo($_FILES['comprobante']['name'], PATHINFO_EXTENSION);

				// Usa el ID del tramo como parte del nombre
				$nombreNuevoArchivo = 'devolucion_' . $idviatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

				$directorio = 'Assets/uploads/comprobantes_devoluciones/';
				if (!file_exists($directorio)) {
					mkdir($directorio, 0777, true);
				}

				$rutaDestino = $directorio . $nombreNuevoArchivo;
				$tmpArchivo = $_FILES['comprobante']['tmp_name'];

				if (!move_uploaded_file($tmpArchivo, $rutaDestino)) {
					$arrResponse = array("status" => false, "msg" => "Error al mover el comprobante de pago.");
					echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
					return;
				}

				$emailReembolso ='astrid.sebastian@ldrsolutions.com.mx';//Aqui se colocara el correo al cual se le notifica al usaurio que ya realizó el reembolso 

				// Ahora guarda en BD
				$insert = $this->model->insertReembolsoSolicitante($idviatico, $comentarios, $nombreNuevoArchivo, $montoDevolucion);

						if ($insert == 'ok') {
				$arrResponse = array('status' => true, 'msg' => 'Se ha notificado al área correspondiente sobre la devolución de tus viáticos');
				$url_recovery = base_url() . '/conciliaciones';
				$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

				$dataUsuario = array(
					'email' => $emailReembolso,
					'emailSolicitante'=> $emailSolicitante,
					'monto' => $montoReembolso,
					'asunto' => 'Viáticos Reembolso ',
					'url_recovery' => $url_recovery
				);

				$sendEmail = sendMailLocal($dataUsuario, 'mail_reembolso_compras', $correos_copias);
				if ($sendEmail) {
					$arrResponse = array('status' => true, 'msg' => 'Se ha notificado al área correspondiente sobre la devolución de tus viáticos');
				}
				}
			} else {
				$arrResponse = array("status" => false, "msg" => "No se recibió ningún archivo.");
			}


			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
	}



		public function gestionConciliarVuelos()
	{
		
			$intIdViatico = intval($_POST['idviaticovuelo']);
			$request_conciliacion = $this->model->conciliarVuelos($intIdViatico);

			if ($request_conciliacion == 'ok') {
				$arrResponse = array('status' => true, 'msg' => 'Solicitud de viáticos conciliada satisfactoriamente.');
			}

			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		
	}
}

?>