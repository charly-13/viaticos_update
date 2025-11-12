
<?php
class Reembolsos extends Controllers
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
        //getPermisos(MCATEGORIAS);
    }

    public function Reembolsos()
    {
        if (empty($_SESSION['login'])) {
            header("Location: " . base_url() . "/logout");
            exit();
        }
        $data['page_tag'] = "Reembolsos";
        $data['page_title'] = "Reembolsos";
        $data['page_name'] = "Reembolsos";
        $data['page_functions_js'] = "functions_reembolsos.js";
        $this->views->getView($this, "reembolsos", $data);
    }

    public function getReembolsos()
    {
      
        $id_usuario = $_SESSION['userData']['id_usuario'];
        $arrData = $this->model->selectReembolsos($id_usuario);

        for ($i = 0; $i < count($arrData); $i++) {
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


            $btnViwSolicitud = '<a href="' . base_url() . '/reembolsos/solicitud/' . $arrData[$i]['idviatico'] . '" class="btn-action solicitud" title="Ver Solicitud">
  <i class="fa fa-file-text"></i> Solicitud
</a>';

            $arrData[$i]['options'] = '<div class="d-flex flex-column flex-sm-row gap-1">' . $btnViwSolicitud . '</div>';
        }

        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
        die();
    }

  public function extraerXML()
{
    header('Content-Type: application/json');

    // Validaciones básicas
    if (!isset($_FILES['xmlFile']) || $_FILES['xmlFile']['error'] != 0) {
        echo json_encode(['success' => false, 'message' => 'Archivo no válido']);
        exit;
    }

    // Carga XML
    $xml = simplexml_load_file($_FILES['xmlFile']['tmp_name']);
    if (!$xml) {
        echo json_encode(['success' => false, 'message' => 'Error al leer el archivo XML']);
        exit;
    }

    // Espacios de nombres (CFDI y Timbre)
    $namespaces = $xml->getNamespaces(true);
    $xml->registerXPathNamespace('cfdi', $namespaces['cfdi'] ?? '');
    $xml->registerXPathNamespace('tfd', $namespaces['tfd'] ?? '');

    // Comprobante (totales, folio, fecha)
    $total = (string) ($xml['Total'] ?? $xml['total']);
    $subtotal = (string) ($xml['SubTotal'] ?? $xml['subTotal']);
    $folioFactura = (string) ($xml['Folio'] ?? '');
    $fechaComprobante = (string) ($xml['Fecha'] ?? $xml['fecha']);

    // Lugar de expedición (código postal del lugar donde se expide el CFDI)
$lugarExpedicion = (string) (
    $xml['LugarExpedicion'] 
    ?? $xml['lugarExpedicion'] 
    ?? $xml['Lugar_expedicion'] 
    ?? ''
);

// (Opcional) valida que sea un CP de 5 dígitos
if (!preg_match('/^\d{5}$/', $lugarExpedicion)) {
    // si no cumple el formato, lo dejamos vacío o maneja según tu regla
    $lugarExpedicion = '';
}

    // Emisor (proveedor)
    $emisor = $xml->xpath('//cfdi:Emisor')[0] ?? null;
    $rfcProveedor = (string) ($emisor['Rfc'] ?? '');
    $nombreProveedor = strtoupper(trim((string) ($emisor['Nombre'] ?? '')));

    // Receptor (empresa)
    $receptor = $xml->xpath('//cfdi:Receptor')[0] ?? null;
    $rfcReceptor = (string) ($receptor['Rfc'] ?? '');
    $nombreReceptor = strtoupper(trim((string) ($receptor['Nombre'] ?? '')));

    // Validar RFC y razón social correctos
    $RFC_EMPRESA = "LSO171005E72";
    $RAZON_SOCIAL_EMPRESA = "LDR SOLUTIONS";

    if ($rfcReceptor !== $RFC_EMPRESA || $nombreReceptor !== $RAZON_SOCIAL_EMPRESA) {
        echo json_encode([
            'success' => false,
            'message' => 'Necesitas adjuntar una factura dirigida a LDR SOLUTIONS con RFC LSO171005E72.'
        ]);
        exit;
    }

    // UUID del timbre fiscal digital
    $timbre = $xml->xpath('//cfdi:Complemento/tfd:TimbreFiscalDigital')[0] ?? null;
    $uuid = $timbre ? (string) $timbre['UUID'] : '';

    // 🔹 Validación en BD
    $existe = $this->model->verificarUUID($uuid);
    if ($existe) {
        echo json_encode([
            'success' => false,
            'message' => 'Esta factura ya fue registrada anteriormente.',
            'uuid'    => $uuid
        ]);
        exit;
    }

//     if (!$this->model->validarMesFactura($fechaComprobante)) {
//     echo json_encode([
//         'success' => false,
//         'message' => 'La factura está fuera del rango de aceptación por política (solo se aceptan facturas del mes actual o del mes anterior).'
//     ]);
//     exit;
// }

$usuariosExentos = [233];//PARA EL USUARIO JENNY Y EDUARDO SE OMITE ESTA VALIDACIÓN

if (!in_array($_SESSION['userData']['id_usuario'], $usuariosExentos)) {
    if (!$this->model->validarMesFactura($fechaComprobante)) {
        echo json_encode([
            'success' => false,
            'message' => 'La factura está fuera del rango de aceptación por política (solo se aceptan facturas del mes actual o del mes anterior).'
        ]);
        exit;
    }
}

    // Descripción del primer concepto
    $concepto = $xml->xpath('//cfdi:Conceptos/cfdi:Concepto')[0] ?? null;
    $descripcion = $concepto ? (string) $concepto['Descripcion'] : '';

    // IVA desde Traslados
    $iva = 0.00;
    $traslados = $xml->xpath('//cfdi:Conceptos/cfdi:Concepto/cfdi:Impuestos/cfdi:Traslados/cfdi:Traslado');
    foreach ($traslados as $traslado) {
        if ((string)$traslado['Impuesto'] === '002') { // IVA
            $iva += (float) $traslado['Importe'];
        }
    }

    
    // 🔹 Tipo de relación (si existe CfdiRelacionados)
    $tipoRelacion = '';
    $cfdiRelacionados = $xml->xpath('//cfdi:CfdiRelacionados');
    if ($cfdiRelacionados && isset($cfdiRelacionados[0]['TipoRelacion'])) {
        $tipoRelacion = (string) $cfdiRelacionados[0]['TipoRelacion'];
    }

        // 🔹 UUID de CfdiRelacionado (si hay TipoRelacion)
$cfdirelacionadoUuid = '';
if ($tipoRelacion !== '') {
    $relacionados = $xml->xpath('//cfdi:CfdiRelacionados/cfdi:CfdiRelacionado');
    if (!empty($relacionados) && isset($relacionados[0]['UUID'])) {
        $cfdirelacionadoUuid = (string) $relacionados[0]['UUID']; // toma el primero
    }
}

    // Respuesta final
    echo json_encode([
        'success' => true,
        'uuid' => $uuid,
        'folio_factura' => $folioFactura,
        'fecha_comprobante' => $fechaComprobante,
        // 'total' => number_format((float)$total, 2),
        // 'subtotal' => number_format((float)$subtotal, 2),
        // 'iva' => number_format($iva, 2),
                            'total'             => $total,     // <= número
        'subtotal'          => $subtotal,  // <= número
        'iva'               => round($iva, 2), // <= número
        'descripcion' => $descripcion,
        'rfc_proveedor' => $rfcProveedor,
        'proveedor' => $nombreProveedor,
          'tiporelacion' => $tipoRelacion, // <-- agregado
          'cfdirelacionado' => $cfdirelacionadoUuid,  // <-- agregado
          'lugarexpedicion' => $lugarExpedicion  // <-- agregado justo después
    ]);
}



    // public function setSolicitudReembolsoss()
    // {


    //     // Leer directamente el cuerpo crudo
    //     $rawData = file_get_contents("php://input");
    //     $data = json_decode($rawData, true);

    //     if (empty($data) || !is_array($data)) {
    //         echo json_encode(['status' => false, 'msg' => 'No se recibió información'], JSON_UNESCAPED_UNICODE);
    //         die();
    //     }



    //     // ================== Datos generales ==================
    //     $usuarioid       = $data[0]['usuarioid'] ?? null;
    //     //$email_jefe_directo       = $data[0]['email_jefe_directo'] ?? null;

    //     $email_jefe_directo       = 'carlos.cruz@ldrsolutions.com.mx';
    //     $idjefedirecto   = $data[0]['idjefedirecto'] ?? null;
    //     $idjefesuperior  = $data[0]['idjefedirectosuperior'] ?? null;
    //     $idccosto        = $data[0]['idccosto'] ?? null;
    //     $fecha_salida    = $data[0]['fecha_salida'] ?? null;
    //     $fecha_regreso   = $data[0]['fecha_regreso'] ?? null;
    //     $motivo          = $data[0]['motivo'] ?? null;
    //     $destino         = $data[0]['destino'] ?? null;
    //     $descripcion     = $data[0]['descripcion'] ?? null;
    //     $idbanco         = $data[0]['idbanco'] ?? null;
    //     $titular         = $data[0]['titular'] ?? null;
    //     $nocuenta        = $data[0]['nocuenta'] ?? null;
    //     $nocuentaclave   = $data[0]['nocuentaclave'] ?? null;
    //     $subtotal        = $data[0]['subtotal'] ?? null;
    //     $iva             = $data[0]['iva'] ?? null;
    //     $total           = $data[0]['total'] ?? null;

    //     $codigoSolicitud = $this->model->generarCodigoSolicitud();
    //     $fechacreacion   = date('Y-m-d H:i:s');

    //     //  Insertar solicitud principal
    //     $request_insert = $this->model->insertSolicitudReembolso(
    //         $codigoSolicitud,
    //         $usuarioid,
    //         $idjefedirecto,
    //         $idjefesuperior,
    //         $idccosto,
    //         $fecha_salida,
    //         $fecha_regreso,
    //         $motivo,
    //         $destino,
    //         $descripcion,
    //         $idbanco,
    //         $titular,
    //         $nocuenta,
    //         $nocuentaclave,
    //         $fechacreacion,
    //         $subtotal,
    //         $iva,
    //         $total
    //     );

    //     // Acceder al ID insertado
    //     $idInsertado = $request_insert['idviatico'];

    //     // Acceder al código de solicitud
    //     $codigoSolicitudInsertado = $request_insert['codigo_solicitud'];
    //     $fecha_creacion = $request_insert['fechacreacion'];
    //     $url_recovery = base_url() . '/reembolsos/solicitud/' . $idInsertado;

    //     // ================== Procesar facturas ==================
    //     if (!empty($data[0]['facturas_cargadas']) && is_array($data[0]['facturas_cargadas'])) {
    //         foreach ($data[0]['facturas_cargadas'] as $key => $factura) {
    //             $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
    //             $fechaHora       = date('Ymd_His');

    //             $nombreArchivoXML = '';
    //             $nombreArchivoPDF = '';

    //             // 📂 XML
    //             if (!empty($factura['indexXML']) && isset($_FILES[$factura['indexXML']])) {
    //                 $xmlFileName = $_FILES[$factura['indexXML']]['name'];
    //                 $xmlTmpName  = $_FILES[$factura['indexXML']]['tmp_name'];

    //                 if ($xmlTmpName && is_uploaded_file($xmlTmpName)) {
    //                     $extensionXML    = pathinfo($xmlFileName, PATHINFO_EXTENSION);
    //                     $nombreArchivoXML = $idInsertado . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionXML;
    //                     $rutaXML         = 'Assets/uploads/solicitudes_reembolsos/xml/' . $nombreArchivoXML;

    //                     if (!move_uploaded_file($xmlTmpName, $rutaXML)) {
    //                         echo json_encode(['status' => false, 'msg' => "Error al mover el archivo XML para comprobante {$key}"]);
    //                         return;
    //                     }
    //                 }
    //             }

    //             // 📂 PDF
    //             if (!empty($factura['indexPDF']) && isset($_FILES[$factura['indexPDF']])) {
    //                 $pdfFileName = $_FILES[$factura['indexPDF']]['name'];
    //                 $pdfTmpName  = $_FILES[$factura['indexPDF']]['tmp_name'];

    //                 if ($pdfTmpName && is_uploaded_file($pdfTmpName)) {
    //                     $extensionPDF    = pathinfo($pdfFileName, PATHINFO_EXTENSION);
    //                     $nombreArchivoPDF = $idInsertado . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionPDF;
    //                     $rutaPDF         = 'Assets/uploads/solicitudes_reembolsos/pdf/' . $nombreArchivoPDF;

    //                     if (!move_uploaded_file($pdfTmpName, $rutaPDF)) {
    //                         echo json_encode(['status' => false, 'msg' => "Error al mover el archivo PDF para comprobante {$key}"]);
    //                         return;
    //                     }
    //                 }
    //             }

    //             //  Insertar factura en BD
    //             $this->model->insertFacturaReembolso(
    //                 $idInsertado,
    //                 $factura['concepto'] ?? '',
    //                 $factura['uuid'] ?? '',
    //                 $factura['folio_factura'] ?? '',
    //                 $factura['descripcion'] ?? '',
    //                 $factura['proveedor'] ?? '',
    //                 $factura['rfc_proveedor'] ?? '',
    //                 $factura['fecha_comprobante'] ?? '',
    //                 $factura['subtotal'] ?? 0,
    //                 $factura['iva'] ?? 0,
    //                 $factura['total'] ?? 0,
    //                 $factura['comentarios'] ?? '',
    //                 $nombreArchivoXML,
    //                 $nombreArchivoPDF
    //             );


    //             $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

    //             $dataSolicitante = array(
    //                 'email' => $email_jefe_directo,
    //                 'asunto' => 'Solicitud de Reembolso',
    //                 'folio' => $codigoSolicitudInsertado,
    //                 'fecha' => $fecha_creacion,
    //                 'url_recovery' => $url_recovery
    //             );


    //             sendMailLocal($dataSolicitante, 'mail_solicitud_reembolso', $correos_copias);
    //         }
    //     }

    //     echo json_encode(['status' => true, 'msg' => 'Solicitud registrada correctamente'], JSON_UNESCAPED_UNICODE);
    //     die();
    // }


    public function setSolicitudReembolso()
    {

             $usuarioAprobo = $_SESSION['userData']['email_usuario'];
    date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
    $fechaHoraCorreo = date('Y-m-d H:i:s'); 
     
        // Validar que se recibieron datos
        if (empty($_POST)) {
            echo json_encode(['status' => false, 'msg' => 'No se recibió información'], JSON_UNESCAPED_UNICODE);
            die();
        }


        // ================== Datos generales ==================
        $usuarioid       = $_POST['usuarioid'] ?? null;
        $email_jefe_directo = $_POST['email_jefe_directo'] ?? null;
//  $email_jefe_directo = 'carlosbunti97@gmail.com';

//         			if ($email_jefe_directo === 'raul.tellez@ldrsolutions.com.mx') {
//     $emailDestino = 'isaura.hernandez@ldrsolutions.com.mx';
// } else {
//     $emailDestino = $email_jefe_directo;
// }



        //$email_jefe_directo = 'carlosbunti97@gmail.com';
        $idjefedirecto   = $_POST['idjefedirecto'] ?? null;
        $idjefesuperior  = $_POST['idjefedirectosuperior'] ?? null;
        // $idccosto        = $_POST['idccosto'] ?? null;
        $idccosto        = '1001';
        $idcc_area_inicial        = $_POST['idcc_area_inicial'] ?? null;
        $idcc_area_final        = $_POST['idcc_area_inicial'] ?? null;
        $fecha_salida    = $_POST['fecha_salida'] ?? null;
        $fecha_regreso   = $_POST['fecha_regreso'] ?? null;
        $motivo          = $_POST['motivo'] ?? null;
        $destino         = $_POST['destino'] ?? null;
        $descripcion     = $_POST['descripcion'] ?? null;
        $idbanco         = $_POST['idbanco'] ?? null;
        $titular         = $_POST['titular'] ?? null;
        $nocuenta        = $_POST['nocuenta'] ?? null;
        $nocuentaclave   = $_POST['nocuentaclave'] ?? null;
        $subtotal        = $_POST['subtotal'] ?? null;
        $iva             = $_POST['iva'] ?? null;
        $total           = $_POST['total'] ?? null;

        // Este campo vendrá como JSON string desde el FormData
        $facturas_cargadas = isset($_POST['facturas_cargadas'])
            ? json_decode($_POST['facturas_cargadas'], true)
            : [];

        $codigoSolicitud = $this->model->generarCodigoSolicitud();
        $fechacreacion   = date('Y-m-d H:i:s');

        // Insertar solicitud principal
        $request_insert = $this->model->insertSolicitudReembolso(
            $codigoSolicitud,
            $usuarioid,
            $idjefedirecto,
            $idjefesuperior,
            $idccosto,
            $idcc_area_inicial,
            $idcc_area_final,
            $fecha_salida,
            $fecha_regreso,
            $motivo,
            $destino,
            $descripcion,
            $idbanco,
            $titular,
            $nocuenta,
            $nocuentaclave,
            $fechacreacion,
            $subtotal,
            $iva,
            $total
        );

        $idInsertado = $request_insert['idviatico'];
        $codigoSolicitudInsertado = $request_insert['codigo_solicitud'];
        $fecha_creacion = $request_insert['fechacreacion'];
        $url_recovery = base_url() . '/reembolsos/solicitud/' . $idInsertado;

        // ================== Procesar facturas ==================
        if (!empty($facturas_cargadas) && is_array($facturas_cargadas)) {
            foreach ($facturas_cargadas as $i => $factura) {
                $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $fechaHora       = date('Ymd_His');

                $nombreArchivoXML = '';
                $nombreArchivoPDF = '';

                // Guardar XML
                if (!empty($_FILES["xmlFile_{$i}"]['tmp_name'])) {
                    $extensionXML = pathinfo($_FILES["xmlFile_{$i}"]['name'], PATHINFO_EXTENSION);
                    $nombreArchivoXML = "{$idInsertado}_{$fechaHora}_{$codigoAleatorio}.{$extensionXML}";
                    $rutaXML = "Assets/uploads/solicitudes_reembolsos/xml/{$nombreArchivoXML}";

                    if (!move_uploaded_file($_FILES["xmlFile_{$i}"]['tmp_name'], $rutaXML)) {
                        echo json_encode(['status' => false, 'msg' => "Error al mover el archivo XML {$i}"]);
                        exit;
                    }
                }

                // Guardar PDF
                if (!empty($_FILES["pdfFile_{$i}"]['tmp_name'])) {
                    $extensionPDF = pathinfo($_FILES["pdfFile_{$i}"]['name'], PATHINFO_EXTENSION);
                    $nombreArchivoPDF = "{$idInsertado}_{$fechaHora}_{$codigoAleatorio}.{$extensionPDF}";
                    $rutaPDF = "Assets/uploads/solicitudes_reembolsos/pdf/{$nombreArchivoPDF}";

                    if (!move_uploaded_file($_FILES["pdfFile_{$i}"]['tmp_name'], $rutaPDF)) {
                        echo json_encode(['status' => false, 'msg' => "Error al mover el archivo PDF {$i}"]);
                        exit;
                    }
                }
                // Insertar factura en BD
                $this->model->insertFacturaReembolso(
                    $idInsertado,
                    $factura['concepto'] ?? '',
                    $factura['tipo'] ?? '',
                    $factura['uuid'] ?? '',
                    $factura['folio_factura'] ?? '',
                    $factura['descripcion'] ?? '',
                    $factura['proveedor'] ?? '',
                    $factura['rfc_proveedor'] ?? '',
                    $factura['fecha_comprobante'] ?? '',
                    $factura['tiporelacion'] ?? '',
                    $factura['cfdirelacionado'] ?? '',
                    $factura['lugarexpedicion'] ?? '',
                    $factura['subtotal'] ?? 0,
                    $factura['iva'] ?? 0,
                    $factura['total'] ?? 0,
                    $factura['comentarios'] ?? '',
                    $nombreArchivoXML,
                    $nombreArchivoPDF
                );
            }
        }

        // Enviar correo
        $correos_copias = "carlos.cruz@ldrsolutions.com.mx";
        // $dataSolicitante = array(
        //     'email' => $email_jefe_directo,
        //     'asunto' => 'Solicitud de Reembolso',
        //     'folio' => $codigoSolicitudInsertado,
        //     'fecha' => $fecha_creacion,
        //     'url_recovery' => $url_recovery
        // );

                                $dataSolicitante = array(
                                'email'        => $email_jefe_directo,
                                'asunto'       => 'Solicitud de Reembolso',
                                'codigoSolicitud'   => $codigoSolicitudInsertado,
                                'url_recovery' => $url_recovery,
                                'emailSolicito' => $usuarioAprobo,
                                'fechaHora' =>  $fechaHoraCorreo
                            );



        sendMailLocalV2($dataSolicitante, 'mail_solicitud_reembolso', $correos_copias);

        echo json_encode(['status' => true, 'msg' => 'Solicitud registrada correctamente'], JSON_UNESCAPED_UNICODE);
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
		$data['page_functions_js'] = "functions_reembolsos.js?v=2025110";
		$data['arrSolicitud'] = $this->model->selectSolicitud($idviatico, $idpersona);
		//dep($data['arrSolicitud']);
		$this->views->getView($this, "solicitud", $data);
	}

    	public function respuestaPorJefatura()
	{

                 $usuarioAprobo = $_SESSION['userData']['email_usuario'];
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

				//$email_jefe_superior = strClean('carlosbunti97@gmail.com');

				$request_viaticos_jefatura = "";

				//Actualizar

				$request_viaticos_jefatura = $this->model->gestionJefatura($intIdviatico, $intEstatus, $strComentarios);


				$url_recovery_jefatura = base_url() . '/reembolsos/solicitud/' . $intIdviatico;
				$respuestaJefe = "";
				$asunto = "";
				if ($intEstatus == 5) {
					$asunto = "Avance en el proceso de tu solicitud de Reembolso";
					$respuestaJefe = "Te informamos que tu solicitud de reembolso ha sido aprobada por tu jefe directo y ha sido enviada al jefe superior para su validación final.";
				} else if ($intEstatus == 4) {
					$asunto = "Solicitud de Reembolso rechazada";
					$respuestaJefe = "Lamentamos informarte que tu solicitud de reeembolsos ha sido rechazada durante el proceso de revisión.";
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
                                'emailAprobo' => $usuarioAprobo,
                                'fechaHora' =>  $fechaHoraCorreo,
								'respuesta' => $respuestaJefe,
                            );


					$sendEmail = sendMailLocalV2($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

					if ($sendEmail) {
						if ($intEstatus == 5) {
							$arrResponse = array('status' => true, 'msg' => 'Se ha enviado una notificación al jefe superior para su validación final!');

							// $dataSolicitudU = array(
							// 	'email' => $email_jefe_superior,
							// 	'asunto' => 'Solicitud de aprobación de reemboloso',
							// 	'area' => 'Jefe Superior',
							// 	'url' => $url_recovery_jefatura
							// );


                                $dataSolicitudU = array(
                                'email'        => $email_jefe_superior,
                                'asunto'       => 'Solicitud de reemboloso pendiente',
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_jefatura,
                                'emailAprobo' => $usuarioAprobo,
                                'fechaHora' =>  $fechaHoraCorreo,
                                'emailSolicitante' => $correo_solicitante,
                            );





							$sendEmail = sendMailLocalV2($dataSolicitudU, 'mail_sol_jefe_superior_reembolso', $correos_copias);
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

                 $usuarioAprobo = $_SESSION['userData']['email_usuario'];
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
				//$email_jefe_superior = strClean($_POST['email_jefe_superior']);


			   // $email_compras = strClean("carlosbunti97@gmail.com");
				$email_compras = strClean("astrid.sebastian@ldrsolutions.com.mx");

				$request_viaticos_jsuperior = "";

				//Actualizar

				$request_viaticos_jsuperior = $this->model->gestionJefaturaSuperior($intIdviatico, $intEstatus, $strComentarios);


				$url_recovery_jsuperior = base_url() . '/reembolsos/solicitud/' . $intIdviatico;
				$respuestaJefe = "";
				$asunto = "";
				if ($intEstatus == 8) {
					$asunto = "Solicitud de reembolso aprobada";
					$respuestaJefe = "Te informamos que tu solicitud de reembolso ha sido aprobada por tu jefe superior y ha sido enviada al área de compras para finalizar el proceso correspondiente.Te pedimos estar atento(a) a cualquier notificación adicional por parte del área encargada.";
				} else if ($intEstatus == 7) {
					$asunto = "Solicitud de reembolso rechazada";
					$respuestaJefe = "Te informamos que tu solicitud de reembolso no fue aprobada por tu jefe superior, por lo que el proceso ha sido detenido.";
				}

				if ($request_viaticos_jsuperior > 0) {

					$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

					// $dataSolicitante = array(
					// 	'email' => $correo_solicitante,
					// 	'asunto' => $asunto,
					// 	'respuesta' => $respuestaJefe,
					// 	'area' => 'Jefe Directo',
					// 	'url_recovery' => $url_recovery_jsuperior
					// );

                                  $dataSolicitante = array(
                                'email'        => $correo_solicitante,
                                'asunto'       => $asunto,
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_jsuperior,
                                'emailAprobo' => $usuarioAprobo,
                                'fechaHora' =>  $fechaHoraCorreo,
								'respuesta' => $respuestaJefe,
                            );


					$sendEmail = sendMailLocalV2($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

					if ($sendEmail) {
						if ($intEstatus == 8) {
							$arrResponse = array('status' => true, 'msg' => '¡Tu solicitud ha sido remitida al área de compras para su gestión y cierre final!');

							// $dataSolicituCompras = array(
							// 	'email' => $email_compras,
							// 	'asunto' => 'Solicitud de reembolso aprobada',
							// 	'area' => 'compas',
							// 	'url_recovery' => $url_recovery_jsuperior
							// );

                                $dataSolicituCompras = array(
                                'email' => $email_compras,
                                'asunto' => 'Solicitud de reembolso completada',
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_jsuperior,
                                'emailAprobo' => $usuarioAprobo,
								'emailSolicito' => $correo_solicitante,
                                'fechaHora' =>  $fechaHoraCorreo
								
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
             $usuarioAprobo = $_SESSION['userData']['email_usuario'];
    date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
    $fechaHoraCorreo = date('Y-m-d H:i:s'); 
    if (!$_POST) {
        echo json_encode(["status" => false, "msg" => "Petición inválida."], JSON_UNESCAPED_UNICODE);
        die();
    }

    if (empty($_POST['idviatico_comp']) || empty($_POST['listStatus_comp'])) {
        echo json_encode(["status" => false, "msg" => "Datos incorrectos."], JSON_UNESCAPED_UNICODE);
        die();
    }

    $intIdviatico       = intval($_POST['idviatico_comp']);
    $intEstatus         = intval($_POST['listStatus_comp']); // 10=aprobada/finalizada, 9=no aprobada
    $strComentarios     = strClean($_POST['txtComentarios_comp'] ?? '');
    $correo_solicitante = strClean($_POST['correo_solicitante_comp'] ?? '');
    $codigo_solicitud = strClean($_POST['codigo_solicitud']);

    // (si los ocupas después, ahí están)
    $email_jefe_superior = strClean('carlosbunti97@gmail.com');
    $email_compras       = strClean('carlosbunti97@gmail.com');

    // Reglas: si estatus = 10 => comprobante obligatorio; si estatus = 9 => comprobante NO obligatorio
    $requiereComprobante = ($intEstatus === 10);
    $permiteSinComprobante = ($intEstatus === 9);

    $nombreNuevoArchivo = ''; // se enviará vacío cuando no aplique

    // --- Validación de archivo según estatus ---
    if ($requiereComprobante) {
        if (!isset($_FILES['comprobante_pago']) || $_FILES['comprobante_pago']['error'] !== 0) {
            echo json_encode(["status" => false, "msg" => "Adjunta el comprobante de pago."], JSON_UNESCAPED_UNICODE);
            die();
        }
    }

    // --- Si viene archivo y (o bien es obligatorio o el usuario lo mandó opcionalmente), lo procesamos ---
    if (isset($_FILES['comprobante_pago']) && $_FILES['comprobante_pago']['error'] === 0) {
        $tmpArchivo = $_FILES['comprobante_pago']['tmp_name'];
        if (!is_uploaded_file($tmpArchivo)) {
            echo json_encode(["status" => false, "msg" => "Archivo no válido o no subido correctamente."], JSON_UNESCAPED_UNICODE);
            die();
        }

        // Generar nombre único
        $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        $fechaHora = date('Ymd_His');
        $extensionArchivo = pathinfo($_FILES['comprobante_pago']['name'], PATHINFO_EXTENSION);
        $nombreNuevoArchivo = $intIdviatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

        // Carpeta destino
        $directorio = 'Assets/uploads/solicitudes_reembolsos/comprobantes/';
        if (!file_exists($directorio)) {
            if (!mkdir($directorio, 0777, true)) {
                echo json_encode(["status" => false, "msg" => "No se pudo crear el directorio de carga."], JSON_UNESCAPED_UNICODE);
                die();
            }
        }

        $rutaDestino = $directorio . $nombreNuevoArchivo;
        if (!move_uploaded_file($tmpArchivo, $rutaDestino)) {
            echo json_encode(["status" => false, "msg" => "Error al mover el comprobante de pago."], JSON_UNESCAPED_UNICODE);
            die();
        }
    } else {
        // No viene archivo: sólo es válido si el estatus lo permite
        if (!$permiteSinComprobante && $requiereComprobante) {
            echo json_encode(["status" => false, "msg" => "Adjunta el comprobante de pago."], JSON_UNESCAPED_UNICODE);
            die();
        }
        // Para estatus 9 (rechazo) dejamos $nombreNuevoArchivo = '' (vacío) a propósito
    }

    // --- Guardar en BD ---
    $request_viaticos_compras = $this->model->gestionCompras(
        $intIdviatico,
        $intEstatus,
        $strComentarios,
        $nombreNuevoArchivo // vacío si no aplica/si estatus=9
    );

    if (!$request_viaticos_compras) {
        echo json_encode(["status" => false, "msg" => "No es posible enviar tu información."], JSON_UNESCAPED_UNICODE);
        die();
    }

    // --- Email de notificación ---
    $url_recovery_compras = base_url() . '/reembolsos/solicitud/' . $intIdviatico;
    $asunto = "";
    $respuestaCompras = "";

    if ($intEstatus === 10) {
        $asunto = "Solicitud Finalizada";
        $respuestaCompras = "El área de compras ha concluido el proceso de tu <strong>solicitud de reembolso</strong> y ya se encuentra disponible el comprobante de pago correspondiente.";
    } elseif ($intEstatus === 9) {
        $asunto = "Solicitud de reembolso rechazada";
        $respuestaCompras = "Te informamos que tu <strong>solicitud de reembolso</strong> no fue aprobada por tu jefe superior, por lo que el proceso ha sido detenido.";
    } else {
        // En caso de que en el futuro agregues más estatus, puedes manejar un mensaje genérico
        $asunto = "Actualización de solicitud de reembolso";
        $respuestaCompras = "Tu solicitud de reembolso ha sido actualizada.";
    }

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
                                'emailAprobo' => $usuarioAprobo,
                                'fechaHora' =>  $fechaHoraCorreo,
								'respuesta' => $respuestaCompras
                          ];

    $sendEmail = sendMailLocalV2($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

    if ($sendEmail) {
        if ($intEstatus === 10) {
            echo json_encode(['status' => true, 'msg' => 'El solicitante ha sido notificado sobre la aprobación de su solicitud. ¡Gracias!'], JSON_UNESCAPED_UNICODE);
        } elseif ($intEstatus === 9) {
            echo json_encode(['status' => true, 'msg' => 'El solicitante ha sido notificado por correo sobre el rechazo de su solicitud.'], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => true, 'msg' => 'Se notificó al solicitante sobre la actualización de su solicitud.'], JSON_UNESCAPED_UNICODE);
        }
    } else {
        // La operación se guardó pero el correo falló
        echo json_encode(['status' => true, 'msg' => 'La actualización se registró, pero no fue posible enviar el correo de notificación.'], JSON_UNESCAPED_UNICODE);
    }

    die();
}


	public function updateCentroViatico()
	{
        // dep($_POST);

    $intIdviatico     = intval($_POST['idviatico'] ?? 0);
    $intIdCentrocosto = intval($_POST['centroCostoId'] ?? 0);
    $intIdDireccion   = intval($_POST['direccionId'] ?? 0);
		$updateCentroCosto = $this->model->updateCcosto($intIdviatico, $intIdCentrocosto, $intIdDireccion);

		if ($updateCentroCosto) {
			$arrResponse = array('status' => true, 'msg' => 'Datos guardados correctamente.');
		}
		echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
	}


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





}


?>