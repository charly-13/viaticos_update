<?php
class Comprobantesgenerales extends Controllers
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

    public function Comprobantesgenerales()
    {
  
        // if (empty($_SESSION['login'])) {
        //     header("Location: " . base_url() . "/logout");
        //     exit();
        // }
        $data['page_tag'] = "Comprobantes Generales";
        $data['page_title'] = "Viáticos  <small>Comprobantes Generales</small>";
        $data['page_name'] = "Comprobantes Generales";
        $data['page_functions_js'] = "functions_comprobantesgenerales.js";
        $this->views->getView($this, "comprobantesgenerales", $data);
    }

    public function setViaticogeneral()
    {

        $fecha = date('Ymd'); // 20250606
        $prefijo = 'SOL-' . $fecha . '-';

        if ($_POST) {
            if (empty($_POST['usuarioid']) || empty($_POST['nombreusuario']) || empty($_POST['listCentrosCosto']) || empty($_POST['motivo']) || empty($_POST['fecha_salida']) || empty($_POST['fecha_salida']) || empty($_POST['fecha_regreso']) || empty($_POST['lugar_destino'])) {
                $arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
            } else {

                $intIdviatico = intval($_POST['idviatico']);
                $intUsuarioid = intval($_POST['usuarioid']);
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
                $strEmailJefeDirecto = strClean($_POST['email_jefe_directo']);//En productivo de descomenta 
                //$strEmailJefeDirecto = strClean('carlosbunti97@gmail.com');
                $dias = intval($_POST['inputDias']);



                $conceptosJson = $_POST['conceptos'];

                $request_viaticos = "";
                $request_detalle_viaticos = "";


                if ($intIdviatico == 0) {

                    $codigoSolicitud = $this->model->generarCodigoSolicitud();

                    //Crear Viaticos
                    $request_viaticos = $this->model->insertViaticosgeneral($codigoSolicitud, $intUsuarioid, $strNombreusuario, $intlistCentrosCosto, $strFecha_salida, $strFecha_regreso, $strMotivo, $strDescripcion, $strLugardestino, $strFechacreacion, $intEstado, $intActualizadopor, $strTotal, $dias);
                    //Crear detalle Viaticos
                    if ($request_viaticos) {
                        $request_detalle_viaticos = $this->model->insertDetalleViaticosgeneral($request_viaticos, $conceptosJson, $dias);
                        $option = 1;
                        $nombreUsuario = "Carlos Cruz";
                        $url_recovery = base_url() . '/viaticosgenerales/solicitud/' . $request_viaticos;
                        $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

                        $dataUsuario = array(
                            'nombreUsuario' => $nombreUsuario,
                            'email' => $strEmailJefeDirecto,
                            'asunto' => 'Nueva Solicitud de Viáticos',
                            'url_recovery' => $url_recovery
                        );


                        $sendEmail = sendMailLocal($dataUsuario, 'mail_new_general_request', $correos_copias);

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
                }  else {
                    $arrResponse = array("status" => false, "msg" => 'No es posible almacenar los datos.');
                }
            }
            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        }
        die();
    }

    public function getViaticosAll()
    {


        $arrData = $this->model->selectViaticosAll();


    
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


            // Botones
            $btnViewComprobantes = '
<a 
  href="' . base_url() . '/comprobantesgenerales/solicitud/' . $arrData[$i]['idviatico'] . '" 
  class="btn-comprobantes"
  title="Ver comprobantes de viáticos"
>
  <i class="fas fa-file-invoice-dollar"></i> comprobantes
</a>';

            $btnComprobante = '<a title="Comprobantes" href="' . base_url() . '/comprobantesgenerales/solicitud/' . $arrData[$i]['idviatico'] . '"  class="btn btn-danger btn-sm"> <i class="fas fa-file-pdf"></i> </a>';

            // ✅ Ahora haces la validación usando la variable **numérica**
            // if ((int)$estadoViaticoNum === 10) {
            // 	$arrData[$i]['options'] = '<div class="text-center">' . $btnViewComprobantes . ' ' . $btnComprobante . '</div>';
            // } else {
            $arrData[$i]['options'] = '<div class="text-center">' . $btnViewComprobantes . '</div>';
            // }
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


        $data['page_tag'] = "Comprobantes - viáticos";
        $data['page_title'] = "COMPROBANTES <small>Viáticos</small>";
        $data['page_name'] = "comprobantes";
        $data['page_functions_js'] = "functions_comprobantesgenerales.js";
        $data['arrSolicitudComprobantes'] = $this->model->selectSolicitudComprobante($idviatico);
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
        $data['arrSolicitud'] = $this->model->selectSolicitud($idviatico, $idpersona);
        // dep($data['arrSolicitud']);
        $this->views->getView($this, "comprobantes", $data);
    }

    public function respuestaPorJefatura()
    {

        if ($_POST) {
            if (empty($_POST['idviatico'])  || empty($_POST['listStatus']) || empty($_POST['txtComentarios'])) {
                $arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
            } else {

                $intIdviatico = intval($_POST['idviatico']);
                $intEstatus = intval($_POST['listStatus']);
                $strComentarios = strClean($_POST['txtComentarios']);
                $correo_solicitante = strClean($_POST['correo_solicitante']);
                $email_jefe_superior = strClean($_POST['email_jefe_superior']);

                //$email_jefe_superior = strClean('carlosbunti97@gmail.com');

                $request_viaticos = "";

                //Actualizar

                $request_viaticos = $this->model->gestionJefatura($intIdviatico, $intEstatus, $strComentarios);


                $url_recovery = base_url() . '/viaticosgenerales/solicitud/' . $request_viaticos;
                $respuestaJefe = "";
                $asunto = "";
                if ($intEstatus == 5) {
                    $asunto = "Avance en el proceso de tu solicitud de viáticos";
                    $respuestaJefe = "Te informamos que tu solicitud de viáticos ha sido aprobada por tu jefe directo y ha sido enviada al jefe superior para su validación final.";
                } else if ($intEstatus == 4) {
                    $asunto = "Solicitud de viáticos rechazada";
                    $respuestaJefe = "Lamentamos informarte que tu solicitud de viáticos ha sido rechazada durante el proceso de revisión.";
                }

                if ($request_viaticos > 0) {

                    $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

                    $dataSolicitante = array(
                        'email' => $correo_solicitante,
                        'asunto' => $asunto,
                        'respuesta' => $respuestaJefe,
                        'area' => 'Jefe Directo',
                        'url_recovery' => $url_recovery
                    );


                    $sendEmail = sendMailLocal($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

                    if ($sendEmail) {
                        if ($intEstatus == 5) {
                            $arrResponse = array('status' => true, 'msg' => 'Se ha enviado una notificación al jefe superior para su validación final!');

                            $dataSolicitudU = array(
                                'email' => $email_jefe_superior,
                                'asunto' => 'Solicitud de aprobación de viáticos',
                                'area' => 'Jefe Superior',
                                'url_recovery' => $url_recovery
                            );
                            $sendEmail = sendMailLocal($dataSolicitudU, 'mail_sol_jefe_superior', $correos_copias);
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

        if ($_POST) {
            if (empty($_POST['idviaticoap'])  || empty($_POST['listStatusap']) || empty($_POST['txtComentariosap'])) {
                $arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
            } else {

                $intIdviatico = intval($_POST['idviaticoap']);
                $intEstatus = intval($_POST['listStatusap']);
                $strComentarios = strClean($_POST['txtComentariosap']);
                $correo_solicitante = strClean($_POST['correo_solicitante_aprob_final']);
                //$email_jefe_superior = strClean($_POST['email_jefe_superior']);

                $email_jefe_superior = strClean('carlosbunti97@gmail.com');
                $email_compras = strClean("astrid.sebastian@ldrsolutions.com.mx");

                $request_viaticos = "";

                //Actualizar

                $request_viaticos = $this->model->gestionJefaturaSuperior($intIdviatico, $intEstatus, $strComentarios);


                $url_recovery = base_url() . '/viaticosgenerales/solicitud/' . $request_viaticos;
                $respuestaJefe = "";
                $asunto = "";
                if ($intEstatus == 8) {
                    $asunto = "Solicitud de viáticos aprobada";
                    $respuestaJefe = "Te informamos que tu solicitud de viáticos ha sido aprobada por tu jefe superior y ha sido enviada al área de compras para finalizar el proceso correspondiente.Te pedimos estar atento(a) a cualquier notificación adicional por parte del área encargada.";
                } else if ($intEstatus == 7) {
                    $asunto = "Solicitud de viáticos no aprobada";
                    $respuestaJefe = "Te informamos que tu solicitud de viáticos no fue aprobada por tu jefe superior, por lo que el proceso ha sido detenido.";
                }

                if ($request_viaticos > 0) {

                    $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

                    $dataSolicitante = array(
                        'email' => $correo_solicitante,
                        'asunto' => $asunto,
                        'respuesta' => $respuestaJefe,
                        'area' => 'Jefe Directo',
                        'url_recovery' => $url_recovery
                    );


                    $sendEmail = sendMailLocal($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

                    if ($sendEmail) {
                        if ($intEstatus == 8) {
                            $arrResponse = array('status' => true, 'msg' => '¡Tu solicitud ha sido remitida al área de compras para su gestión y cierre final!');

                            $dataSolicituCompras = array(
                                'email' => $email_compras,
                                'asunto' => 'Solicitud de aprobación de viáticos aprobada',
                                'area' => 'compas',
                                'url_recovery' => $url_recovery
                            );
                            $sendEmail = sendMailLocal($dataSolicituCompras, 'mail_solicitud_compras', $correos_copias);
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

        if ($_POST) {
            if (empty($_POST['idviatico_comp'])  || empty($_POST['listStatus_comp'])) {
                $arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
            } else {

                $intIdviatico = intval($_POST['idviatico_comp']);
                $intEstatus = intval($_POST['listStatus_comp']);
                $strComentarios = strClean($_POST['txtComentarios_comp']);
                $correo_solicitante = strClean($_POST['correo_solicitante_comp']);
                //$email_jefe_superior = strClean($_POST['email_jefe_superior']);

                $email_jefe_superior = strClean('carlosbunti97@gmail.com');
                $email_compras = strClean("carlosbunti97@gmail.com");

                $request_viaticos = "";

                //Actualizar

                $request_viaticos = $this->model->gestionCompras($intIdviatico, $intEstatus, $strComentarios);


                $url_recovery = base_url() . '/viaticosgenerales/solicitud/' . $request_viaticos;
                $respuestaCompras = "";
                $asunto = "";
                if ($intEstatus == 10) {
                    $asunto = "Solicitud Finalizada";
                    $respuestaCompras = "Te informamos que tu <strong>solicitud de viáticos</strong> ha sido gestionada por el área de compras.</p> <p>¡Te deseamos un excelente viaje! Recuerda que al regresar deberás adjuntar las facturas correspondientes a cada rubro solicitado.";
                } else if ($intEstatus == 9) {
                    $asunto = "Solicitud de viáticos no aprobada";
                    $respuestaCompras = "Te informamos que tu solicitud de viáticos no fue aprobada por tu jefe superior, por lo que el proceso ha sido detenido.";
                }

                if ($request_viaticos > 0) {

                    $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

                    $dataSolicitante = array(
                        'email' => $correo_solicitante,
                        'asunto' => $asunto,
                        'respuesta' => $respuestaCompras,
                        'area' => 'Solicitante',
                        'url_recovery' => $url_recovery
                    );


                    $sendEmail = sendMailLocal($dataSolicitante, 'mail_respuesta_solicitud_usuario', $correos_copias);

                    if ($sendEmail) {
                        if ($intEstatus == 10) {
                            $arrResponse = array('status' => true, 'msg' => 'El solicitante ha sido notificado sobre la aprobación de su solicitud. ¡Gracias!');

                            // 	$dataSolicituCompras = array(
                            // 	'email' => $email_compras,
                            // 	'asunto' => 'Solicitud de aprobación de viáticos aprobada',
                            // 	'area' => 'compas',
                            // 	'url_recovery' => $url_recovery
                            // );
                            // 		 $sendEmail = sendMailLocal($dataSolicituCompras, 'mail_solicitud_compras', $correos_copias);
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



public function procesarXML()
{
    header('Content-Type: application/json');

    if (!isset($_FILES['archivoXML']) || $_FILES['archivoXML']['error'] != 0) {
        echo json_encode(['success' => false, 'message' => 'Archivo no válido']);
        exit;
    }

    $xml = simplexml_load_file($_FILES['archivoXML']['tmp_name']);
    if (!$xml) {
        echo json_encode(['success' => false, 'message' => 'Error al leer el archivo XML']);
        exit;
    }

    $namespaces = $xml->getNamespaces(true);
    $xml->registerXPathNamespace('cfdi', $namespaces['cfdi'] ?? '');

    // Registrar namespace tfd (TimbreFiscalDigital)
    $tfdNamespace = $namespaces['tfd'] ?? 'http://www.sat.gob.mx/TimbreFiscalDigital';
    $xml->registerXPathNamespace('tfd', $tfdNamespace);

    // Extraer UUID (Folio Fiscal)
    $timbres = $xml->xpath('//cfdi:Complemento/tfd:TimbreFiscalDigital');

        $fechaComprobante = (string) ($xml['Fecha'] ?? $xml['fecha']); // Fecha del comprobante

        $idviatico = (int) ($_POST['idviatico'] ?? 0); // Asegúrate de enviarlo desde el front

        // ...después de obtener $fechaComprobante, $idviatico, etc.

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



    $uuid = '';
    if ($timbres && isset($timbres[0])) {
        $uuid = (string) $timbres[0]['UUID'];
    }

        // 🔹 Validación en BD
    // $existe = $this->model->verificarUUID($uuid, $fechaComprobante);
    // if ($existe) {
    //     echo json_encode([
    //         'success' => false,
    //         'message' => 'Esta factura ya fue registrada en nuestra base de datos.',
    //         'uuid'    => $uuid
    //     ]);
    //     exit;
    // }


$result = $this->model->verificarUUIDyFecha($uuid, $fechaComprobante, $idviatico);

if (!$result['ok']) {
    echo json_encode([
        'success'       => false,
        'reason'        => $result['code'],    // DUPLICATE_UUID | WINDOW_EXPIRED | INVOICE_BEFORE_START | MONTH_OUT_OF_RANGE | ...
        'message'       => $result['message'],
        'uuid'          => $uuid,
        'fechaFactura'  => $result['fechaFactura'] ?? null,
        'fecha_salida'  => $result['fecha_salida'] ?? null,
        'fecha_regreso' => $result['fecha_regreso'] ?? null,
        'limite'        => $result['limite'] ?? null,
        'hoy'           => $result['hoy'] ?? null,
        'mesesPermitidos' => $result['mesesPermitidos'] ?? null,
    ]);
    exit;
}

//     $result = $this->model->verificarUUIDyFecha($uuid, $fechaComprobante, $idviatico);

// if (!$result['ok']) {
//     echo json_encode([
//         'success'       => false,
//         'reason'        => $result['code'],    // DUPLICATE_UUID | DATE_TOO_EARLY | DATE_TOO_LATE | ...
//         'message'       => $result['message'],
//         'uuid'          => $uuid,
//         'fechaFactura'  => $result['fechaFactura'] ?? null,
//         'fechaRegreso'  => $result['fechaRegreso'] ?? null,
//         'limite'        => $result['limite'] ?? null,
//     ]);
//     exit;
// }

    // Datos del comprobante
    $folioFactura = (string) ($xml['Folio'] ?? ''); // Folio de factura
    $total = (string) ($xml['Total'] ?? $xml['total']);
    $subtotal = (string) ($xml['SubTotal'] ?? $xml['subTotal']);

    // Emisor (Proveedor)
    $emisor = $xml->xpath('//cfdi:Emisor')[0] ?? null;
    $rfcProveedor = (string) ($emisor['Rfc'] ?? '');
    $nombreProveedor = strtoupper(trim((string) ($emisor['Nombre'] ?? '')));

    // Receptor (Empresa)
    $receptor = $xml->xpath('//cfdi:Receptor')[0] ?? null;
    $rfcReceptor = (string) ($receptor['Rfc'] ?? '');
    $nombreReceptor = strtoupper(trim((string) ($receptor['Nombre'] ?? '')));

    $RFC_EMPRESA = "LSO171005E72";
    $RAZON_SOCIAL_EMPRESA = "LDR SOLUTIONS";

    if ($rfcReceptor !== $RFC_EMPRESA || $nombreReceptor !== $RAZON_SOCIAL_EMPRESA) {
        echo json_encode([
            'success' => false,
            'message' => 'Necesitas adjuntar una factura dirigida a LDR SOLUTIONS con RFC LSO171005E72.'
        ]);
        exit;
    }

    // Concepto
    $concepto = $xml->xpath('//cfdi:Conceptos/cfdi:Concepto')[0] ?? null;
    $descripcion = $concepto ? (string) $concepto['Descripcion'] : '';

    // IVA
    $iva = 0.00;
    $traslados = $xml->xpath('//cfdi:Conceptos/cfdi:Concepto/cfdi:Impuestos/cfdi:Traslados/cfdi:Traslado');
    foreach ($traslados as $traslado) {
        $impuesto = (string) $traslado['Impuesto'];
        if ($impuesto === '002') { // IVA
            $importe = (float) $traslado['Importe'];
            $iva += $importe;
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

    echo json_encode([
        'success' => true,
        'uuid' => $uuid, // Folio fiscal (UUID)
        'folio_factura' => $folioFactura, // Folio de factura
        'fecha_comprobante' => $fechaComprobante, // Fecha del comprobante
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



public function guardarComprobantes()
{
    header('Content-Type: application/json');

    $usuariologin = $_SESSION['userData']['email_usuario'];
    date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
     $fechaHoraCorreo = date('Y-m-d H:i:s');

    // Debug opcional:
    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);

    // 1) Validación de payload
    if (!isset($_POST['arregloFacturas'])) {
        echo json_encode(['status' => false, 'msg' => 'No se recibieron datos.']);
        exit;
    }

    $arregloFacturas = json_decode($_POST['arregloFacturas'], true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode([
            'status'     => false,
            'msg'        => 'JSON inválido en arregloFacturas',
            'json_error' => json_last_error_msg()
        ]);
        exit;
    }

    // 2) Setup
    $resultados        = [];
    $emailsPendientes  = []; // viaticoid => url
    $totalInsertados   = 0;
    $totalErrores      = 0;

    // Asegurar carpetas (evita fallos por directorio inexistente)
    $dirXML = 'Assets/uploads/comprobantes_viaticos_generales/xml/';
    $dirPDF = 'Assets/uploads/comprobantes_viaticos_generales/pdf/';
    if (!is_dir($dirXML)) @mkdir($dirXML, 0775, true);
    if (!is_dir($dirPDF)) @mkdir($dirPDF, 0775, true);

    // 3) Procesar conceptos
    foreach ($arregloFacturas as $iConcepto => $concepto) {
        $viatico    = $concepto['viaticoId'] ?? null;
        $conceptoid = $concepto['conceptoid'] ?? null;

        $subtotalC  = is_numeric($concepto['subtotal'] ?? null) ? (float)$concepto['subtotal'] : 0.0;
        $ivaC       = is_numeric($concepto['iva'] ?? null)      ? (float)$concepto['iva']      : 0.0;
        $totalC     = is_numeric($concepto['total'] ?? null)    ? (float)$concepto['total']    : 0.0;

        // 3.1) Actualiza totales a nivel concepto (no detiene el flujo si falla)
        try {
            if ($viatico) {
                $this->model->updateTotalComprobado($viatico, $subtotalC, $ivaC, $totalC);
            }
        } catch (Throwable $e) {
            $resultados[] = [
                'scope' => "concepto:$iConcepto",
                'ok'    => false,
                'error' => 'updateTotalComprobado: ' . $e->getMessage()
            ];
            $totalErrores++;
        }

        // 3.2) Validar arreglo de facturas/tickets
        if (empty($concepto['facturas']) || !is_array($concepto['facturas'])) {
            $resultados[] = [
                'scope' => "concepto:$iConcepto",
                'ok'    => false,
                'error' => 'Sin arreglo de facturas/tickets'
            ];
            $totalErrores++;
            continue;
        }

        // 3.3) Iterar facturas/tickets del concepto
        foreach ($concepto['facturas'] as $k => $factura) {
            $scope = "concepto:$iConcepto-fact:$k";

            $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
            $fechaHora       = date('Ymd_His');

            $nombreArchivoXML = null;
            $nombreArchivoPDF = null;

            try {
                $tipo = strtolower(trim($factura['tipo'] ?? '')); // 'factura' | 'ticket'

                // ---- XML (solo si es factura) ----
                if ($tipo === 'factura') {
                    if (!empty($factura['indexXML']) &&
                        isset($_FILES[$factura['indexXML']]) &&
                        (($_FILES[$factura['indexXML']]['error'] ?? 4) === 0)) {

                        $xmlFileName = $_FILES[$factura['indexXML']]['name'] ?? null;
                        $xmlTmpName  = $_FILES[$factura['indexXML']]['tmp_name'] ?? null;

                        if ($xmlTmpName && is_uploaded_file($xmlTmpName)) {
                            $extensionXML     = pathinfo($xmlFileName, PATHINFO_EXTENSION);
                            $nombreArchivoXML = $viatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionXML;
                            $rutaXML          = $dirXML . $nombreArchivoXML;

                            if (!@move_uploaded_file($xmlTmpName, $rutaXML)) {
                                throw new RuntimeException("No se pudo mover XML ($scope)");
                            }
                        } else {
                            // Si es obligatorio el XML para factura, deja el throw:
                            throw new InvalidArgumentException("XML faltante o inválido ($scope)");
                            // Si fuera opcional, comenta la línea anterior.
                        }
                    } else {
                        // Mismo criterio de obligatoriedad
                        throw new InvalidArgumentException("Factura sin XML ($scope)");
                    }
                }

                // ---- PDF (opcional en factura, requerido en ticket) ----
                if (!empty($factura['indexPDF']) &&
                    isset($_FILES[$factura['indexPDF']]) &&
                    (($_FILES[$factura['indexPDF']]['error'] ?? 4) === 0)) {

                    $pdfFileName = $_FILES[$factura['indexPDF']]['name'] ?? null;
                    $pdfTmpName  = $_FILES[$factura['indexPDF']]['tmp_name'] ?? null;

                    if ($pdfTmpName && is_uploaded_file($pdfTmpName)) {
                        $extensionPDF     = pathinfo($pdfFileName, PATHINFO_EXTENSION);
                        $nombreArchivoPDF = $viatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionPDF;
                        $rutaPDF          = $dirPDF . $nombreArchivoPDF;

                        if (!@move_uploaded_file($pdfTmpName, $rutaPDF)) {
                            throw new RuntimeException("No se pudo mover PDF ($scope)");
                        }
                    } else if ($tipo === 'ticket') {
                        throw new InvalidArgumentException("Ticket sin PDF ($scope)");
                    }
                } else if ($tipo === 'ticket') {
                    throw new InvalidArgumentException("Ticket sin PDF ($scope)");
                }

                // ---- Saneo de fecha comprobante ----
                $fecha_formateada = !empty($factura['fecha_comprobante'])
                    ? str_replace('T', ' ', $factura['fecha_comprobante'])
                    : null;

                // ---- Insertar en BD ----
                $okInsert = $this->model->inserComprobantesViaticos(
                    (int)($factura['conceptoid'] ?? 0),
                    (int)($factura['viaticoid'] ?? 0),
                    $factura['conceptoTexto']   ?? null,
                    $factura['tipo']            ?? null,
                    $nombreArchivoXML,  // null si no aplica
                    $nombreArchivoPDF,  // null si no aplica
                    $factura['dia']             ?? date('Y-m-d'),
                    is_numeric($factura['subtotal'] ?? null) ? (float)$factura['subtotal'] : null,
                    is_numeric($factura['iva'] ?? null)      ? (float)$factura['iva']      : null,
                    (float)($factura['total'] ?? 0),
                    $factura['descripcion']     ?? null,
                    $factura['uuid']            ?? null,
                    $factura['folio_factura']   ?? null,
                    $fecha_formateada,
                    $factura['rfc_proveedor']   ?? null,
                    $factura['proveedor']       ?? null,
                    $factura['tiporelacion']    ?? null,
                    $factura['cfdirelacionado'] ?? null,
                    $factura['lugarexpedicion'] ?? null
                );

                $resultados[] = [
                    'scope' => $scope,
                    'ok'    => (bool)$okInsert,
                    'id'    => $okInsert
                ];

                if ($okInsert) {
                    $totalInsertados++;
                    // Marcar viático para notificar (1 correo por viático)
                    $viaticoidEmail = (int)($factura['viaticoid'] ?? 0);
                    if ($viaticoidEmail) {
                        $emailsPendientes[$viaticoidEmail] = base_url() . '/comprobantesgenerales/solicitud/' . $viaticoidEmail;
                    }
                } else {
                    $totalErrores++;
                }

            } catch (Throwable $e) {
                $resultados[] = [
                    'scope' => $scope,
                    'ok'    => false,
                    'error' => $e->getMessage()
                ];
                $totalErrores++;
                // continúa con la siguiente factura
                continue;
            }
        }

        // 3.4) Actualiza estatus del concepto
        try {
            if (!empty($conceptoid)) {
                $this->model->updateConceptoComprobante($conceptoid);
            }
        } catch (Throwable $e) {
            $resultados[] = [
                'scope' => "concepto:$iConcepto",
                'ok'    => false,
                'error' => 'updateConceptoComprobante: ' . $e->getMessage()
            ];
            $totalErrores++;
        }
    }

    // 4) Enviar correos (1 por viático con inserciones correctas)
    foreach ($emailsPendientes as $viatId => $url_recovery) {
        try {
            // Define aquí tu(s) correo(s)
            $email_compras  = "astrid.sebastian@ldrsolutions.com.mx";
            $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

            $dataSolicitante = [
                'email'        => $email_compras,
                'asunto'       => 'Viáticos – Comprobantes adjuntos pendientes de revisión',
                'url_recovery' => $url_recovery,
                'emailAprobo' => $usuariologin,
                'fechaHora' => $fechaHoraCorreo
            ];

            // Envía usando tu plantilla
            sendMailLocal($dataSolicitante, 'mail_compras_nuevoscomprobantes', $correos_copias);

            $resultados[] = [
                'scope' => "email:viatico:$viatId",
                'ok'    => true
            ];
        } catch (Throwable $e) {
            $resultados[] = [
                'scope' => "email:viatico:$viatId",
                'ok'    => false,
                'error' => 'sendMailLocal: ' . $e->getMessage()
            ];
            $totalErrores++;
        }
    }

    // 5) Respuesta final homogénea
    // Arma un mensaje útil para el front
    $msg = "¡Los comprobantes se procesaron correctamente!";
    // if ($totalErrores > 0) {
    //     $msg .= " | Con errores: {$totalErrores}";
    // }
    // if (!empty($emailsPendientes)) {
    //     $msg .= " | Notificaciones enviadas: " . count($emailsPendientes);
    // }

    echo json_encode([
        'status'     => true,
        'msg'        => $msg,
        'insertados' => $totalInsertados,
        'errores'    => $totalErrores,
        'resultados' => $resultados
    ]);
    exit;
}




// public function guardarComprobantes()
// {

//     // dep($_POST['arregloFacturas']);
//     // exit;
    
//     if (!isset($_POST['arregloFacturas'])) {
//         echo json_encode(['status' => false, 'msg' => 'No se recibieron datos.']);
//         return;
    
//     }

//     $arregloFacturas = json_decode($_POST['arregloFacturas'], true);




//     foreach ($arregloFacturas as $concepto) {
//         $viatico = $concepto['viaticoId']; // lo usamos para el nombre de archivo

//         $conceptoid = $concepto['conceptoid'];
//         $subtotal = $concepto['subtotal'];
//         $iva = $concepto['iva'];
//         $total = $concepto['total'];



//         // Actualizamos totales globales de comprobante
//         if ($viatico) {
//             $this->model->updateTotalComprobado($viatico, $subtotal, $iva, $total);
//         }

//         foreach ($concepto['facturas'] as $key => $factura) {

//             $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
//             $fechaHora = date('Ymd_His');

//             // $nombreArchivoXML = '';
//             // $nombreArchivoPDF = '';

            
//             $nombreArchivoXML = null; // ← permite null
//             $nombreArchivoPDF = null; // ← permite null

//             // ------------------ 📂 Procesar XML ------------------
//             if (!empty($factura['indexXML']) && isset($_FILES[$factura['indexXML']])) {
//                 $xmlFileName = $_FILES[$factura['indexXML']]['name'];
//                 $xmlTmpName = $_FILES[$factura['indexXML']]['tmp_name'];

//                 if ($xmlTmpName && is_uploaded_file($xmlTmpName)) {
//                     $extensionXML = pathinfo($xmlFileName, PATHINFO_EXTENSION);
//                     $nombreArchivoXML = $viatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionXML;
//                     $rutaXML = 'Assets/uploads/comprobantes_viaticos_generales/xml/' . $nombreArchivoXML;

//                     if (!move_uploaded_file($xmlTmpName, $rutaXML)) {
//                         echo json_encode(['status' => false, 'msg' => "Error al mover el archivo XML para comprobante $key"]);
//                         return;
//                     }
//                 } else {
//                     echo json_encode(['status' => false, 'msg' => "Falta o no es válido el archivo XML para comprobante $key"]);
//                     return;
//                 }
//             }

//             // ------------------ 📂 Procesar PDF ------------------
//             if (!empty($factura['indexPDF']) && isset($_FILES[$factura['indexPDF']])) {
//                 $pdfFileName = $_FILES[$factura['indexPDF']]['name'];
//                 $pdfTmpName = $_FILES[$factura['indexPDF']]['tmp_name'];

//                 if ($pdfTmpName && is_uploaded_file($pdfTmpName)) {
//                     $extensionPDF = pathinfo($pdfFileName, PATHINFO_EXTENSION);
//                     $nombreArchivoPDF = $viatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionPDF;
//                     $rutaPDF = 'Assets/uploads/comprobantes_viaticos_generales/pdf/' . $nombreArchivoPDF;

//                     if (!move_uploaded_file($pdfTmpName, $rutaPDF)) {
//                         echo json_encode(['status' => false, 'msg' => "Error al mover el archivo PDF para comprobante $key"]);
//                         return;
//                     }
//                 }
//             }


//                         $fecha_formateada = !empty($factura['fecha_comprobante'])
//                 ? str_replace('T', ' ', $factura['fecha_comprobante'])
//                 : null;

//             $this->model->inserComprobantesViaticos(
//                 (int)($factura['conceptoid'] ?? 0),
//                 (int)($factura['viaticoid'] ?? 0),
//                 $factura['conceptoTexto']      ?? null,
//                 $nombreArchivoXML,                 // puede ser null
//                 $nombreArchivoPDF,                 // puede ser null
//                 $factura['dia']                ?? date('Y-m-d'),
//                 is_numeric($factura['subtotal'] ?? null) ? (float)$factura['subtotal'] : null, // null si no hay
//                 is_numeric($factura['iva'] ?? null) ? (float)$factura['iva'] : null,           // null si no hay
//                 (float)($factura['total'] ?? 0), // total sí lo tienes
//                 $factura['descripcion']        ?? null,
//                 $factura['uuid']               ?? null,
//                 $factura['folio_factura']      ?? null,
//                 $fecha_formateada,
//                 $factura['rfc_proveedor']      ?? null,
//                 $factura['proveedor']          ?? null,
//                 $factura['tiporelacion']       ?? null,
//                 $factura['cfdirelacionado']    ?? null
//             );


//         }

//                $this->model->updateConceptoComprobante($conceptoid);
//     }

//     echo json_encode(['status' => true, 'msg' => 'Comprobantes guardados y archivos movidos.']);

// }


    public function evaluarComprobante()
    {

        if ($_POST) {

            $intIdcomprobante = intval($_POST['idcomprobante']);
            $intEstado = intval($_POST['estado']);
            // $strComentario = strClean($_POST['comentario']);
            $strComentario='';
            $requestUpdate = $this->model->evaluarComprobante($intIdcomprobante, $intEstado, $strComentario);
            if ($requestUpdate == 'ok') {
                $arrResponse = array('status' => true, 'msg' => 'Comprobante calificado correctamente!');
            } else {
                $arrResponse = array('status' => false, 'msg' => 'Ocurrió un error al evaluar el comprobante.');
            }
            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        }
        
        
   
    }

   public function downloadZip()
{
    $idviatico = intval($_POST['idviatico'] ?? 0);

    if ($idviatico <= 0) {
        http_response_code(400);
        exit('ID inválido');
    }

    $comprobantes = $this->model->descargarDocumentos($idviatico);

    if (empty($comprobantes)) {
        http_response_code(404);
        exit('No se encontraron comprobantes');
    }

    // Construimos el arreglo de rutas
    $rutas = [];

    foreach ($comprobantes as $comp) {
        // Ruta completa del XML
        if (!empty($comp['rutaxml'])) {
            $rutaXML = 'Assets/uploads/comprobantes_viaticos_generales/xml/' . $comp['rutaxml'];
            if (file_exists($rutaXML)) {
                $rutas[] = $rutaXML;
            }
        }

        // Ruta completa del PDF
        if (!empty($comp['rutapdf'])) {
            $rutaPDF = 'Assets/uploads/comprobantes_viaticos_generales/pdf/' . $comp['rutapdf'];
            if (file_exists($rutaPDF)) {
                $rutas[] = $rutaPDF;
            }
        }
    }




    if (empty($rutas)) {
        http_response_code(404);
        exit('No se encontraron archivos válidos');
    }

    // Crear ZIP
    $zip = new ZipArchive();
    $nombreZip = tempnam(sys_get_temp_dir(), 'viatico_') . '.zip';

    if ($zip->open($nombreZip, ZipArchive::CREATE) !== TRUE) {
        http_response_code(500);
        exit('Error al crear el archivo ZIP');
    }

    foreach ($rutas as $ruta) {
        $zip->addFile($ruta, basename($ruta)); // El nombre dentro del ZIP
    }

    $zip->close();

    // Forzar descarga
// Forzar descarga
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="viatico_' . $idviatico . '.zip"');
header('Content-Length: ' . filesize($nombreZip));
ob_clean(); // ✅ Limpia buffer de salida
flush();    // ✅ Fuerza el envío de headers

readfile($nombreZip);

unlink($nombreZip); // Limpiar archivo temporal
exit;
}

}
