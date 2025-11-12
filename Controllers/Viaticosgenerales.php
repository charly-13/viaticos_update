<?php
class Viaticosgenerales extends Controllers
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

	public function Viaticosgenerales()
	{
		if (empty($_SESSION['login'])) {
			header("Location: " . base_url() . "/logout");
			exit();
		}
		$data['page_tag'] = "Viáticos Generales";
		$data['page_title'] = "Solicitudes  <small>Viáticos Generales</small>";
		$data['page_name'] = "Viáticos Generales";
		$data['page_functions_js'] = "functions_visticosgenerales.js";
		$this->views->getView($this, "viaticosgenerales", $data);
	}

	public function setViaticogeneral()
	{


		        $usuariologin = $_SESSION['userData']['email_usuario'];
    date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
     $fechaHoraCorreo = date('Y-m-d H:i:s');


		$fecha = date('Ymd'); // 20250606
		$prefijo = 'SOL-' . $fecha . '-';
		if ($_POST) {
			if (empty($_POST['usuarioid']) || empty($_POST['nombreusuario']) || empty($_POST['motivo']) || empty($_POST['fecha_salida']) || empty($_POST['fecha_salida']) || empty($_POST['fecha_regreso']) || empty($_POST['lugar_destino'])) {
				$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
			} else {

				$intIdviatico = intval($_POST['idviatico']);

				$idcc_area_inicial = intval($_POST['idcc_area_inicial']);
				$idcc_direccion_final = intval($_POST['idcc_area_inicial']);


				$intUsuarioid = intval($_POST['usuarioid']);
				$intIdjefedirecto = intval($_POST['idjefedirecto']);
				$intIdjefedirectosuperior = intval($_POST['idjefedirectosuperior']);
				$strNombreusuario =  strClean($_POST['nombreusuario']);
				$intlistCentrosCosto = intval($_POST['listCentrosCosto']);
				$strFecha_salida =  strClean($_POST['fecha_salida']);
				$strFecha_regreso =  strClean($_POST['fecha_regreso']);
				$strMotivo =  strClean($_POST['motivo']);
				$strDescripcion =  strClean($_POST['txtDescripcion']);
				$strLugardestino =  strClean($_POST['lugar_destino']);
				$strFechacreacion = strClean($_POST['fechacreacion']);

				$intEstado = intval(2);
				$intActualizadopor = intval($_POST['usuarioid']);
				$strTotal = $_POST['total_limpio'];
				$strEmailJefeDirecto = strClean($_POST['email_jefe_directo']);
// 				$strEmailJefeDirecto = strClean('carlosbunti97@gmail.com');

// 				if ($strEmailJefeDirecto === 'raul.tellez@ldrsolutions.com.mx') {
//     $emailDestino = 'isaura.hernandez@ldrsolutions.com.mx';
// } else {
//     $emailDestino = $strEmailJefeDirecto;
// }

				//$strEmailJefeDirecto = strClean('carlosbunti97@gmail.com');
				$dias = intval($_POST['inputDias']);

				//DATOS BANCARIOS
				$intIdcolaborador = strClean($_POST['id_colaborador']);
				$strlistBancos = strClean($_POST['listBancos']);
				$strbiaticos_nombre_titular = strClean($_POST['biaticos_nombre_titular']);
				$strbiaticos_numero_cuenta = strClean($_POST['biaticos_numero_cuenta']);
				$strbiaticos_clabe_interbancaria = strClean($_POST['biaticos_clabe_interbancaria']);
$intlistCentrosCosto = '1001';


				$conceptosJson = $_POST['conceptos'];

				$request_viaticos = "";
				$request_detalle_viaticos = "";


				if ($intIdviatico == 0) {

					$codigoSolicitud = $this->model->generarCodigoSolicitud();

					//Crear Viaticos
					$request_viaticos = $this->model->insertViaticosgeneral($codigoSolicitud, $idcc_area_inicial, $idcc_direccion_final, $intUsuarioid, $intIdjefedirecto, $intIdjefedirectosuperior, $strNombreusuario, $intlistCentrosCosto, $strFecha_salida, $strFecha_regreso, $strMotivo, $strDescripcion, $strLugardestino, $strFechacreacion, $intEstado, $intActualizadopor, $strTotal, $dias);
					//Crear detalle Viaticos
					if ($request_viaticos) {
						$request_detalle_viaticos = $this->model->insertDetalleViaticosgeneral($request_viaticos, $conceptosJson, $dias);
						$option = 1;
						$nombreUsuario = "Carlos Cruz";
						$url_recovery = base_url() . '/viaticosgenerales/solicitud/' . $request_viaticos;
						$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

						// $dataUsuario = array(
						// 	'nombreUsuario' => $nombreUsuario,
						// 	'email' => $strEmailJefeDirecto,
						// 	'asunto' => 'Nueva Solicitud de Viáticos',
						// 	'url_recovery' => $url_recovery
						// );

		$dataUsuario    = [
        'email'       => $strEmailJefeDirecto,
        'asunto'      => 'Nueva Solicitud de Viáticos General',
        'url_recovery'=> $url_recovery,
        'codigoSolicitud'   => $codigoSolicitud,
        'fechaHora' =>  $fechaHoraCorreo,
        'emailAprobo' => $usuariologin
    ];


						$sendEmail = sendMailLocalV2($dataUsuario, 'mail_new_general_request', $correos_copias);

						//ACTUALIZAMOS DATOS BANCARIOS EN LA TABLA COLABORADORES
						$request_updateColaboradoeres = $this->model->updateColaboradores($intIdcolaborador, $strlistBancos, $strbiaticos_nombre_titular, $strbiaticos_numero_cuenta, $strbiaticos_clabe_interbancaria);



						if ($sendEmail) {
							$arrResponse = array(
								'status' => true,
								'msg' => 'Se ha enviado un email a el jefe de área correspondido.'
							);
						} else {
							$arrResponse = array(
								'status' => false,
								'msg' => 'No es posible realizar el proceso, intenta más tarde.'
							);
						}
					}
				}
				if ($request_viaticos > 0) {
					if ($option == 1) {
						$arrResponse = array('status' => true, 'msg' => 'Datos guardados correctamente.');
					}
				} else if ($request_viaticos == 'exist') {
					$arrResponse = array('status' => false, 'msg' => '¡Atención! La categoría ya existe.');
				} else {
					$arrResponse = array("status" => false, "msg" => 'No es posible almacenar los datos.');
				}
			}
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	public function getViaticos()
	{

		//Se muestran las solicitudes según el usuario que las ha generado.


		$id_usuario = $_SESSION['userData']['id_usuario'];
		$arrData = $this->model->selectViaticos($id_usuario);
		for ($i = 0; $i < count($arrData); $i++) {
			// $btnView = '';
			// $btnComprobante = '';
			$btnDelete = '';
			$estadoViaticoNum = $arrData[$i]['estado_viatico'];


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


			// Botones

			$btnView = '<a title="Ver Detalle" href="' . base_url() . '/viaticosgenerales/solicitud/' . $arrData[$i]['idviatico'] . '"  class="btn btn-info btn-sm"> <i class="far fa-eye"></i> </a>';

			$btnViwSolicitud = '<a href="' . base_url() . '/viaticosgenerales/solicitud/' . $arrData[$i]['idviatico'] . '" class="btn-action solicitud" title="Ver Solicitud">
  <i class="fa fa-file-text"></i> Solicitud
</a>';

			// $btnViwDeposito = '<a href="#" class="btn-action deposito" title="Ver Depósito">
			//   <i class="fa fa-credit-card"></i> Ver Depósito
			// </a>';

			$btnAdjuntarComprobantes = '<a href="' . base_url() . '/viaticosgenerales/comprobantes/' . $arrData[$i]['idviatico'] . '" class="btn-action comprobante" title="Adjuntar Comprobantes">
  <i class="fa fa-paperclip"></i> Comprobantes
</a>';







			$btnComprobante = '<a title="Comprobantes" href="' . base_url() . '/viaticosgenerales/comprobantes/' . $arrData[$i]['idviatico'] . '"  class="btn btn-danger btn-sm"> <i class="fas fa-file-pdf"></i> </a>';

			// ✅ Ahora haces la validación usando la variable **numérica**
			if ((int)$estadoViaticoNum === 10) {
				$arrData[$i]['options'] = '<div class="d-flex flex-column flex-sm-row gap-1">' . $btnViwSolicitud . ' ' . $btnAdjuntarComprobantes . '</div>';
			} else {
				$arrData[$i]['options'] = '<div class="d-flex flex-column flex-sm-row gap-1">' . $btnViwSolicitud . '</div>';
			}
		}
		echo json_encode($arrData, JSON_UNESCAPED_UNICODE);

		die();
	}


	public function solicitud($idviatico)
	{
		if (!is_numeric($idviatico)) {
			header("Location:" . base_url() . '/viaticosgenerales');
		}



		$idpersona = $_SESSION['userData']['id_usuario'];
		// dep($idpersona);
		// if( $_SESSION['userData']['idrol'] == RCLIENTES ){
		// 	$idpersona = $_SESSION['userData']['idpersona'];
		// }


		$data['page_tag'] = "Solicitud - viáticos";
		$data['page_title'] = "SOLICITUD <small>Viáticos</small>";
		$data['page_name'] = "solicitud";
		$data['page_functions_js'] = "functions_aprobaciones.js?v=20251103";
		$data['arrSolicitud'] = $this->model->selectSolicitud($idviatico, $idpersona);
		//dep($data['arrSolicitud']);
		$this->views->getView($this, "solicitud", $data);
	}

	public function comprobantes($idviatico)
	{
		if (!is_numeric($idviatico)) {
			header("Location:" . base_url() . '/viaticosgenerales');
		}



		$idpersona = $_SESSION['userData']['id_usuario'];
		// dep($idpersona);
		// if( $_SESSION['userData']['idrol'] == RCLIENTES ){
		// 	$idpersona = $_SESSION['userData']['idpersona'];
		// }


		$data['page_tag'] = "Comprobantes - viáticos";
		$data['page_title'] = "COMPROBANTES <small>Viáticos</small>";
		$data['page_name'] = "comprobantes";
		$data['page_functions_js'] = "functions_comprobantes.js";
		$data['arrSolicitud'] = $this->model->selectSolicitudComprobante($idviatico, $idpersona);
		// dep($data['arrSolicitud']);
		$this->views->getView($this, "comprobantes", $data);
	}

	public function respuestaPorJefatura()
	{

		        $usuariologin = $_SESSION['userData']['email_usuario'];
    date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
     $fechaHoraCorreo = date('Y-m-d H:i:s');

		if ($_POST) {
			if (empty($_POST['idviatico'])  || empty($_POST['listStatus']) || empty($_POST['txtComentarios'])) {
				$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
			} else {

				$intIdviatico = intval($_POST['idviatico']);
				$intEstatus = intval($_POST['listStatus']);
				$strComentarios = strClean($_POST['txtComentarios']);
				$correo_solicitante = strClean($_POST['correo_solicitante']);
				$email_jefe_superior = strClean($_POST['email_jefe_superior']);
				 $codigo_solicitud = strClean($_POST['codigo_solicitud']);
				// $codigo_solicitud = "";

				//$email_jefe_superior = strClean('carlosbunti97@gmail.com');

				$request_viaticos_jefatura = "";

				//Actualizar

				$request_viaticos_jefatura = $this->model->gestionJefatura($intIdviatico, $intEstatus, $strComentarios);


				$url_recovery_jefatura = base_url() . '/viaticosgenerales/solicitud/' . $intIdviatico;
				$respuestaJefe = "";
				$asunto = "";
				if ($intEstatus == 5) {
					$asunto = "Solicitud de viáticos aprobada";
					$respuestaJefe = "Te informamos que tu solicitud de viáticos ha sido aprobada por tu jefe directo y ha sido enviada al jefe superior para su validación final.";
				} else if ($intEstatus == 4) {
					$asunto = "Solicitud de viáticos rechazada";
					$respuestaJefe = "Lamentamos informarte que tu solicitud de viáticos ha sido rechazada durante el proceso de revisión.";
				}

	

				if ($request_viaticos_jefatura > 0) {

					$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

					// $dataSolicitante = array(
					// 	'email' => $correo_solicitante,
					// 	'asunto' => $asunto,
					// 	'respuesta' => $respuestaJefe,
					// 	'area' => 'Jefe Directo',
					// 	'url_recovery' => $url_recovery_jefatura
					// );

							$dataSolicitante = array(
                                'email'        => $correo_solicitante,
                                'asunto'       => $asunto,
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_jefatura,
                                'emailAprobo' => $usuariologin,
                                'fechaHora' =>  $fechaHoraCorreo,
								'respuesta' => $respuestaJefe,
                            );


					$sendEmail = sendMailLocalV2($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

					if ($sendEmail) {
						if ($intEstatus == 5) {
							$arrResponse = array('status' => true, 'msg' => 'Se ha enviado una notificación al jefe superior para su validación final!');

							// $dataSolicitudU = array(
							// 	'email' => $email_jefe_superior,
							// 	'asunto' => 'Solicitud de aprobación de viáticos',
							// 	'area' => 'Jefe Superior',
							// 	'url_recovery' => $url_recovery_jefatura
							// );


						         $dataSolicitudU = array(
                                'email' => $email_jefe_superior,
                                'asunto'       => 'Solicitud de viáticos en general',
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_jefatura,
                                'emailAprobo' => $usuariologin,
                                'fechaHora' =>  $fechaHoraCorreo,
								'emailSolicito' =>$correo_solicitante
                            );




							$sendEmail = sendMailLocalV2($dataSolicitudU, 'mail_sol_jefe_superior', $correos_copias);
						} else {
							$arrResponse = array('status' => true, 'msg' => 'El solicitante ha sido notificado por correo sobre el rechazo de su solicitud!');
						}
					}
				} else {
					$arrResponse = array("status" => false, "msg" => 'No es posible enviar tu información.');
				}
			}
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	public function respuestaPorJefaturaSuperior()
	{

		
        $usuariologin = $_SESSION['userData']['email_usuario'];
    date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
     $fechaHoraCorreo = date('Y-m-d H:i:s');

		if ($_POST) {
			if (empty($_POST['idviaticoap'])  || empty($_POST['listStatusap']) || empty($_POST['txtComentariosap'])) {
				$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
			} else {

				$intIdviatico = intval($_POST['idviaticoap']);
				$intEstatus = intval($_POST['listStatusap']);
				$strComentarios = strClean($_POST['txtComentariosap']);
				$correo_solicitante = strClean($_POST['correo_solicitante_aprob_final']);
				$codigo_solicitud = strClean($_POST['codigo_solicitud']);
				//$correo_solicitante = strClean('webmaster.ccc@hotmail.com');
				$email_jefe_superior = strClean($_POST['email_jefe_superior']);

				//$email_jefe_superior = strClean('carlosbunti97@gmail.com');
			//$email_compras = strClean("alejandro.hdez.campos@gmail.com");
				$email_compras = strClean("astrid.sebastian@ldrsolutions.com.mx");

				$request_viaticos_jsuperior = "";

				//Actualizar

				$request_viaticos_jsuperior = $this->model->gestionJefaturaSuperior($intIdviatico, $intEstatus, $strComentarios);


				$url_recovery_jsuperior = base_url() . '/viaticosgenerales/solicitud/' . $intIdviatico;
				$respuestaJefe = "";
				$asunto = "";
				// if ($intEstatus == 8) {
				// 	$asunto = "Solicitud de viáticos Aprobada";
				// 	$respuestaJefe = "Te informamos que tu solicitud de viáticos ha sido <strong>Aprobada</strong> por tu jefe superior y ha sido enviada al área de compras para finalizar el proceso correspondiente.Te pedimos estar atento(a) a cualquier notificación adicional por parte del área encargada.";
				// } else if ($intEstatus == 7) {
				// 	$asunto = "Solicitud de viáticos Rechazada";
				// 	$respuestaJefe = "Te informamos que tu solicitud de viáticos fue <strong>Rechazada</strong> por tu jefe superior, por lo que el proceso ha sido detenido.";
				// }

				if ($intEstatus == 8) {
					$asunto = "Solicitud de viáticos general aprobada";
					$respuestaJefe = "Tu solicitud de viáticos ha sido <strong>aprobada</strong> por tu jefe superior y enviada al área de compras para su proceso final. Mantente atento(a) a próximas notificaciones.";
				} else if ($intEstatus == 7) {
					$asunto = "Solicitud de viáticos general rechazada";
					$respuestaJefe = "Tu solicitud de viáticos fue <strong>rechazada</strong> por tu jefe superior. El proceso ha sido detenido.";
				}



				if ($request_viaticos_jsuperior > 0) {

					$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

					// $dataSolicitante = array(
					// 	'email' => $correo_solicitante,
					// 	'asunto' => $asunto,
					// 	'respuesta' => $respuestaJefe,
					// 	'url_recovery' => $url_recovery_jsuperior
					// );

					            $dataSolicitante = array(
                                'email'        => $correo_solicitante,
                                'asunto'       => $asunto,
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_jsuperior,
                                'emailAprobo' => $usuariologin,
                                'fechaHora' =>  $fechaHoraCorreo,
								'respuesta' => $respuestaJefe,
                            );


					$sendEmail = sendMailLocalV2($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

					if ($sendEmail) {
						if ($intEstatus == 8) {
							$arrResponse = array('status' => true, 'msg' => '¡Tu solicitud ha sido remitida al área de compras para su gestión y cierre final!');

							// $dataSolicituCompras = array(
							// 	'email' => $email_compras,
							// 	'asunto' => 'Solicitud de viáticos',
							// 	'area' => 'compas',
							// 	'url_recovery' => $url_recovery_jsuperior,
							// 	'fechaHora' => $fechaHoraCorreo,
							// 	'emailSolicitante' => $usuariologin
							// );

								$dataSolicituCompras = array(
                                'email' => $email_compras,
                                'asunto' => 'Solicitud de viáticos general Procesada',
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_jsuperior,
                                'emailAprobo' => $usuariologin,
								'emailSolicito' => $correo_solicitante,
                                'fechaHora' =>  $fechaHoraCorreo,
								
                            );


							$sendEmail = sendMailLocalV2($dataSolicituCompras, 'mail_solicitud_compras', $correos_copias);
						} else {
							$arrResponse = array('status' => true, 'msg' => 'El solicitante ha sido notificado por correo sobre el rechazo de su solicitud!');
						}
					}
				} else {
					$arrResponse = array("status" => false, "msg" => 'No es posible enviar tu información.');
				}
			}
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}



public function respuestaPorCompras()
{
    header('Content-Type: application/json; charset=utf-8');

			        $usuariologin = $_SESSION['userData']['email_usuario'];
    date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
     $fechaHoraCorreo = date('Y-m-d H:i:s');

    $arrResponse = ["status" => false, "msg" => "Ocurrió un error inesperado."]; // evita null

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(["status" => false, "msg" => "Método no permitido."], JSON_UNESCAPED_UNICODE);
        die();
    }

    // Validaciones básicas
    if (empty($_POST['idviatico_comp']) || empty($_POST['listStatus_comp'])) {
        echo json_encode(["status" => false, "msg" => "Datos incorrectos."], JSON_UNESCAPED_UNICODE);
        die();
    }

    $intIdviatico       = intval($_POST['idviatico_comp']);
	 $codigo_solicitud     = strClean($_POST['codigo_solicitud'] ?? '');
    $intEstatus         = intval($_POST['listStatus_comp']);   // 10 Finalizar, 9 Rechazar
    $strComentarios     = strClean($_POST['txtComentarios_comp'] ?? '');
    $correo_solicitante = strClean($_POST['correo_solicitante_comp'] ?? '');
    $email_jefe_superior= strClean($_POST['email_jefe_superior'] ?? '');
    $email_compras      = strClean("carlosbunti97@gmail.com"); // si lo usas

    // Armar asunto y mensaje segun estatus
    $url_recovery_compras = base_url() . '/viaticosgenerales/solicitud/' . $intIdviatico;
    $asunto = "";
    $respuestaCompras = "";
    if ($intEstatus === 10) {
        $asunto = "Solicitud Finalizada";
        $respuestaCompras = "Te informamos que tu <strong>solicitud de viáticos</strong> ha sido gestionada por el área de compras.</p><p>¡Te deseamos un excelente viaje! Recuerda que al regresar deberás adjuntar las facturas correspondientes a cada rubro solicitado.";
    } elseif ($intEstatus === 9) {
        $asunto = "Solicitud de viáticos no aprobada";
        $respuestaCompras = "Te informamos que tu solicitud de viáticos fue <strong>rechazada</strong> por el área de compras, por lo que el proceso ha sido detenido.";
    } else {
        echo json_encode(["status" => false, "msg" => "Estatus inválido."], JSON_UNESCAPED_UNICODE);
        die();
    }

    // Manejo de archivo (obligatorio solo si estatus = 10)
    $nombreNuevoArchivo = null;

    if ($intEstatus == 10) {
        // Debe venir archivo
        if (!isset($_FILES['comprobante_pago']) || $_FILES['comprobante_pago']['error'] !== 0) {
            echo json_encode(["status" => false, "msg" => "Debes adjuntar el comprobante de pago para finalizar."], JSON_UNESCAPED_UNICODE);
            die();
        }

        // Validar extensión (según tu <input accept>)
        $extensionArchivo = strtolower(pathinfo($_FILES['comprobante_pago']['name'], PATHINFO_EXTENSION));
        $permitidas = ['pdf','jpg','jpeg','png'];
        if (!in_array($extensionArchivo, $permitidas, true)) {
            echo json_encode(["status" => false, "msg" => "Extensión no permitida. Usa PDF/JPG/PNG."], JSON_UNESCAPED_UNICODE);
            die();
        }

        // (Opcional) validar tamaño, p. ej. máx 10 MB
        // if ($_FILES['comprobante_pago']['size'] > 10 * 1024 * 1024) { ... }

        // Construir nombre y mover
        $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        $fechaHora = date('Ymd_His');
        $nombreNuevoArchivo = $intIdviatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

        $directorio = 'Assets/uploads/comprobantes/';
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }
        $rutaDestino = $directorio . $nombreNuevoArchivo;
        $tmpArchivo  = $_FILES['comprobante_pago']['tmp_name'];

        if (!is_uploaded_file($tmpArchivo) || !move_uploaded_file($tmpArchivo, $rutaDestino)) {
            echo json_encode(["status" => false, "msg" => "Error al guardar el comprobante de pago."], JSON_UNESCAPED_UNICODE);
            die();
        }

        // Si quieres guardar ruta completa en otra tabla:
        // $this->model->guardarRutaComprobante($intIdviatico, $rutaDestino);
    } else {
        // Estatus != 10: el archivo es OPCIONAL.
        // Si llega archivo de todos modos, puedes guardarlo también:
        if (isset($_FILES['comprobante_pago']) && $_FILES['comprobante_pago']['error'] === 0) {
            $extensionArchivo = strtolower(pathinfo($_FILES['comprobante_pago']['name'], PATHINFO_EXTENSION));
            $permitidas = ['pdf','jpg','jpeg','png'];
            if (in_array($extensionArchivo, $permitidas, true)) {
                $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $fechaHora = date('Ymd_His');
                $nombreNuevoArchivo = $intIdviatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

                $directorio = 'Assets/uploads/comprobantes/';
                if (!file_exists($directorio)) {
                    mkdir($directorio, 0777, true);
                }
                $rutaDestino = $directorio . $nombreNuevoArchivo;
                $tmpArchivo  = $_FILES['comprobante_pago']['tmp_name'];
                if (!is_uploaded_file($tmpArchivo) || !move_uploaded_file($tmpArchivo, $rutaDestino)) {
                    echo json_encode(["status" => false, "msg" => "Error al guardar el comprobante de pago."], JSON_UNESCAPED_UNICODE);
                    die();
                }
            }
            // Si la extensión no es válida, simplemente ignoras el archivo en rechazo, o puedes rechazar; tú decides.
        }
    }

    // Actualizar en BD (pasa null o '' si no hubo archivo)
    $request_viaticos_compras = $this->model->gestionCompras(
        $intIdviatico,
        $intEstatus,
        $strComentarios,
        $nombreNuevoArchivo // puede ser null cuando estatus != 10 y no envían archivo
    );

    if ($request_viaticos_compras <= 0) {
        echo json_encode(["status" => false, "msg" => "No es posible enviar tu información."], JSON_UNESCAPED_UNICODE);
        die();
    }

    // Enviar correo
    $correos_copias = "carlos.cruz@ldrsolutions.com.mx";
    // $dataSolicitante = [
    //     'email'        => $correo_solicitante,
    //     'asunto'       => $asunto,
    //     'respuesta'    => $respuestaCompras,
    //     'area'         => 'Solicitante',
    //     'url_recovery' => $url_recovery_compras
    // ];


							$dataSolicitante = [
                                'email'        => $correo_solicitante,
                                'asunto'       => $asunto,
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_compras,
                                'emailAprobo' => $usuariologin,
                                'fechaHora' =>  $fechaHoraCorreo,
								'respuesta' => $respuestaCompras,
                            ];


    $sendEmail = sendMailLocalV2($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

    if ($sendEmail) {
        if ($intEstatus == 10) {
            $arrResponse = ['status' => true, 'msg' => 'El solicitante ha sido notificado sobre la aprobación de su solicitud. ¡Gracias!'];
        } else {
            $arrResponse = ['status' => true, 'msg' => 'El solicitante ha sido notificado por correo sobre el rechazo de su solicitud.'];
        }
    } else {
        $arrResponse = ["status" => false, "msg" => "No se pudo enviar el correo de notificación."];
    }

    echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
    die();
}




	public function getSelectBancos()
	{
		//$htmlOptions = "<option value="0">-- Seleccione --</option>";
		$htmlOptions = '<option value="0">-- Seleccione --</option>';
		$arrData = $this->model->selectBancos();
		if (count($arrData) > 0) {
			for ($i = 0; $i < count($arrData); $i++) {

				$htmlOptions .= '<option value="' . $arrData[$i]['id_banco'] . '">' . $arrData[$i]['nombre_banco'] . '</option>';
			}
		}
		echo $htmlOptions;
		die();
	}


	// 			public function getDataUsuario(){
	// 	//$htmlOptions = "<option value="0">-- Seleccione --</option>";

	// 	if (isset($_SESSION['userData']['id_usuario'])) {
	//  $idUsuario = $_SESSION['userData']['id_usuario'];

	// $request_viaticos = $this->model->getUusarioData($idUsuario);
	// echo json_encode($request_viaticos, JSON_UNESCAPED_UNICODE);
	// exit;
	// }


	// }

	public function getDataUsuario()
	{
		if (isset($_SESSION['userData']['id_usuario'])) {
			$idUsuario = $_SESSION['userData']['id_usuario'];

			$request_viaticos = $this->model->getUusarioData($idUsuario); // Corregí nombre del método
			if ($request_viaticos) {
				echo json_encode([
					"status" => true,
					"data" => $request_viaticos
				], JSON_UNESCAPED_UNICODE);
			} else {
				echo json_encode([
					"status" => false,
					"msg" => "No se encontraron datos del usuario."
				], JSON_UNESCAPED_UNICODE);
			}
			exit;
		}
	}

	public function updateCentroViatico()
	{
    $intIdviatico     = intval($_POST['idviatico'] ?? 0);
    $intIdCentrocosto = intval($_POST['centroCostoId'] ?? 0);
    $intIdDireccion   = intval($_POST['direccionId'] ?? 0);
		$updateCentroCosto = $this->model->updateCcosto($intIdviatico, $intIdCentrocosto, $intIdDireccion);

		if ($updateCentroCosto) {
			$arrResponse = array('status' => true, 'msg' => 'Datos guardados correctamente.');
		}
		echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
	}






	// public function procesarXML()
	// {
	// 	header('Content-Type: application/json');

	// 	if ($_FILES['archivoXML']['error'] !== UPLOAD_ERR_OK) {
	// 		echo json_encode(['status' => false, 'message' => 'Error al subir el archivo XML.']);
	// 		return;
	// 	} 

	// 	$contenido = file_get_contents($_FILES['archivoXML']['tmp_name']);
	// 	$xml = simplexml_load_string($contenido);

	// 	if (!$xml) {
	// 		echo json_encode(['status' => false, 'message' => 'Error al leer el archivo XML.']);
	// 		return;
	// 	}

	// 	$namespaces = $xml->getNamespaces(true);

	// 	if (isset($namespaces['cfdi'])) {
	// 		$xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
	// 	}
	// 	if (isset($namespaces['tfd'])) {
	// 		$xml->registerXPathNamespace('tfd', $namespaces['tfd']);
	// 	}

	// 	$comprobante = $xml->xpath('//cfdi:Comprobante')[0] ?? null;
	// 	$emisor = $xml->xpath('//cfdi:Emisor')[0] ?? null;
	// 	$receptor = $xml->xpath('//cfdi:Receptor')[0] ?? null;
	// 	$timbre = $xml->xpath('//cfdi:Complemento/tfd:TimbreFiscalDigital')[0] ?? null;

	// 	if (!$comprobante || !$emisor || !$receptor) {
	// 		echo json_encode(['status' => false, 'message' => 'No se pudo obtener toda la información del comprobante.']);
	// 		return;
	// 	}

	// 	$subtotal = (string) $comprobante['SubTotal'];
	// 	$total = (string) $comprobante['Total'];
	// 	$fecha = (string) $comprobante['Fecha'];            // 📅 Fecha de emisión
	// 	$rfcEmisor = (string) $emisor['Rfc'];               // RFC del emisor
	// 	$rfcReceptor = (string) $receptor['Rfc'];           // RFC del receptor
	// 	$uuid = $timbre ? (string) $timbre['UUID'] : '';    // UUID

	// 	echo json_encode([
	// 		'status' => true,
	// 		'subtotal' => $subtotal,
	// 		'total' => $total,
	// 		'fecha' => $fecha,
	// 		'rfcEmisor' => $rfcEmisor,
	// 		'rfcReceptor' => $rfcReceptor,
	// 		'uuid' => $uuid
	// 	]);
	// }


	// public function guardarComprobantes()
	// {
	// 	dep($_POST);
	// }


	// public function guardarComprobantess()
	// {

	// 	// dep($_POST['comprobantes']);
	// 	// die();
	// 	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	// 		$concepto = $_POST['concepto'] ?? '';
	// 		$viatico = $_POST['viatico'] ?? '';
	// 		$totalFacturas = $_POST['totalGastosFactura'] ?? '';
	// 		$comprobantes = $_POST['comprobantes'] ?? [];
	// 		$archivos = $_FILES['comprobantes'] ?? [];
	// 		$respuesta = ['status' => false, 'message' => 'Error desconocido', 'debug' => []];

	// 		if (!empty($concepto) && !empty($archivos)) {

	// 			// ✅ Recorrer cada comprobante **por clave** en lugar de índice numérico
	// 			foreach ($comprobantes as $key => $comp) {
	// 				$fecha = $comp['fecha'] ?? null;
	// 				$tipo = $comp['tipo'] ?? '';
	// 				$comentario = $comp['comentario'] ?? '';

	// 				$uuid = $comp['uuid'] ?? '';
	// 				$rfcEmisor = $comp['rfcEmisor'] ?? '';
	// 				$rfcReceptor = $comp['rfcReceptor'] ?? '';
	// 				$subtotal = $comp['subtotal'] ?? '';
	// 				$total = $comp['total'] ?? '';
	// 				$fechaFactura = $comp['fechaFactura'] ?? '';
	// 				$fechaFacturaFormateada = date('Y-m-d H:i:s', strtotime($fechaFactura));

	// 				// Archivos correspondientes
	// 				$xmlFileName = $archivos['name'][$key]['xml'] ?? null;
	// 				$xmlTmpName = $archivos['tmp_name'][$key]['xml'] ?? null;
	// 				$pdfFileName = $archivos['name'][$key]['pdf'] ?? null;
	// 				$pdfTmpName = $archivos['tmp_name'][$key]['pdf'] ?? null;

	// 				$codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
	// 				$fechaHora = date('Ymd_His');
	// 				$rutaXML = '';
	// 				$nombreArchivoXML = '';

	// 				if ($xmlTmpName && is_uploaded_file($xmlTmpName)) {
	// 					$extensionXML = pathinfo($xmlFileName, PATHINFO_EXTENSION);
	// 					$nombreArchivoXML = $viatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionXML;
	// 					$rutaXML = 'Assets/uploads/xml/' . $nombreArchivoXML;

	// 					if (!move_uploaded_file($xmlTmpName, $rutaXML)) {
	// 						$respuesta['message'] = "Error al mover el archivo XML para comprobante $key";
	// 						echo json_encode($respuesta);
	// 						exit;
	// 					}
	// 				} else {
	// 					$respuesta['message'] = "Falta o no es válido el archivo XML para comprobante $key";
	// 					echo json_encode($respuesta);
	// 					exit;
	// 				}

	// 				$rutaPDF = '';
	// 				$nombreArchivoPDF = '';
	// 				if ($pdfTmpName && is_uploaded_file($pdfTmpName)) {
	// 					$extensionPDF = pathinfo($pdfFileName, PATHINFO_EXTENSION);
	// 					$nombreArchivoPDF = $viatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionPDF;
	// 					$rutaPDF = 'Assets/uploads/pdf/' . $nombreArchivoPDF;

	// 					if (!move_uploaded_file($pdfTmpName, $rutaPDF)) {
	// 						$respuesta['message'] = "Error al mover el archivo PDF para comprobante $key";
	// 						echo json_encode($respuesta);
	// 						exit;
	// 					}
	// 				}

	// 				// Guardar en la BD
	// 				try {
	// 					$insertId = $this->model->inserComprobantesViaticos(
	// 						$concepto,
	// 						$viatico,
	// 						$nombreArchivoXML,
	// 						$nombreArchivoPDF,
	// 						$fecha,
	// 						$comentario,
	// 						$uuid,
	// 						$rfcEmisor,
	// 						$subtotal,
	// 						$total,
	// 						$fechaFacturaFormateada,
	// 						$tipo
	// 					);

	// 					if ($insertId) {
	// 						$respuesta['debug'][] = "Comprobante $key guardado en BD con ID $insertId";
	// 					} else {
	// 						$respuesta['message'] = "Error al guardar comprobante $key en BD";
	// 						echo json_encode($respuesta);
	// 						exit;
	// 					}
	// 				} catch (Exception $e) {
	// 					$respuesta['message'] = "Error al guardar comprobante $key en BD: " . $e->getMessage();
	// 					echo json_encode($respuesta);
	// 					exit;
	// 				}
	// 			}

	// 			// ✅ Guardamos los totales y actualizamos concepto solo UNA VEZ
	// 			$this->model->insertTotalesFactura($concepto, $viatico, $totalFacturas);
	// 			$this->model->updateConceptoComprobante($concepto);

	// 			echo json_encode(['status' => true, 'msg' => 'Datos guardados correctamente.']);
	// 		} else {
	// 			$respuesta['message'] = "Datos incompletos o no se enviaron archivos";
	// 			echo json_encode($respuesta);
	// 			exit;
	// 		}
	// 	}
	// }
}
