
<?php
class Comprobaciontarjetas extends Controllers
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

    public function comprobaciontarjetas()
    {
        if (empty($_SESSION['login'])) {
            header("Location: " . base_url() . "/logout");
            exit();
        }

        // $idpersona = $_SESSION['userData']['id_usuario'];
        // dep($_SESSION['userData']['id_usuario']);
        $data['page_tag'] = "Comprobaciones Tarjetas Clara";
        $data['page_title'] = "Comprobaciones Tarjetas Clara";
        $data['page_name'] = "Comprobaciones Tarjetas Clara";
        $data['page_functions_js'] = "functions_comprobaciontarjetas.js";
        $this->views->getView($this, "comprobaciontarjetas", $data);
    }

    public function getComprobaciones()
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


            $btnViwSolicitud = '<a href="' . base_url() . '/comprobaciontarjetas/solicitud/' . $arrData[$i]['idviatico'] . '" class="btn-action solicitud" title="Ver Solicitud">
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




//         if (!$this->model->validarMesFactura($fechaComprobante)) {
//     echo json_encode([
//         'success' => false,
//         'message' => 'La factura está fuera del rango de aceptación por política (solo se aceptan facturas del mes actual o del mes anterior).'
//     ]);
//     exit;
// }

$usuariosExentos = [147, 5, 233];//PARA EL USUARIO JENNY Y EDUARDO SE OMITE ESTA VALIDACIÓN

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
    'tiporelacion' => $tipoRelacion,
    'cfdirelacionado' => $cfdirelacionadoUuid,  // <-- agregado
    'lugarexpedicion' => $lugarExpedicion 
]);



}







  public function extraerXML_Hospedaje()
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




//         if (!$this->model->validarMesFactura($fechaComprobante)) {
//     echo json_encode([
//         'success' => false,
//         'message' => 'La factura está fuera del rango de aceptación por política (solo se aceptan facturas del mes actual o del mes anterior).'
//     ]);
//     exit;
// }

$usuariosExentos = [147, 5, 233];//PARA EL USUARIO JENNY Y EDUARDO SE OMITE ESTA VALIDACIÓN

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
    'tiporelacion' => $tipoRelacion,
    'cfdirelacionado' => $cfdirelacionadoUuid,  // <-- agregado
    'lugarexpedicion' => $lugarExpedicion 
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
    //     $url_recovery = base_url() . '/comprobaciontarjetas/solicitud/' . $idInsertado;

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

        
        
        date_default_timezone_set('America/Mexico_City');
        $fechaSolicitud = date('Y-m-d H:i:s');


           $emailLogin = $_SESSION['userData']['email_usuario'];

        // dep($_POST);
        // exit;
        // Validar que se recibieron datos
        if (empty($_POST)) {
            echo json_encode(['status' => false, 'msg' => 'No se recibió información'], JSON_UNESCAPED_UNICODE);
            die();
        }


        // ================== Datos generales ==================
        $usuarioid       = $_POST['usuarioid'] ?? null;
        //$email_jefe_directo = 'carlos.cruz@ldrsolutions.com.mx'; // fijo


        $email_jefe_directo = $_POST['email_jefe_directo'] ?? null;


//         			if ($email_jefe_directo === 'raul.tellez@ldrsolutions.com.mx') {
//     $emailDestino = 'isaura.hernandez@ldrsolutions.com.mx';
// } else {
//     $emailDestino = $email_jefe_directo;
// }


        // $email_jefe_directo = $_POST['email_jefe_directo'] ?? null; 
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
        // $idbanco         = $_POST['idbanco'] ?? null;
        // $titular         = $_POST['titular'] ?? null;
        // $nocuenta        = $_POST['nocuenta'] ?? null;
        // $nocuentaclave   = $_POST['nocuentaclave'] ?? null;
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
            // $idbanco,
            // $titular,
            // $nocuenta,
            // $nocuentaclave,
            $fechacreacion,
            $subtotal,
            $iva,
            $total
        );

        $idInsertado = $request_insert['idviatico'];
        $codigoSolicitudInsertado = $request_insert['codigo_solicitud'];
        $fecha_creacion = $request_insert['fechacreacion'];
        $url_recovery = base_url() . '/comprobaciontarjetas/solicitud/' . $idInsertado;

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
                    $rutaXML = "Assets/uploads/comprobantes_clara/{$nombreArchivoXML}";

                    if (!move_uploaded_file($_FILES["xmlFile_{$i}"]['tmp_name'], $rutaXML)) {
                        echo json_encode(['status' => false, 'msg' => "Error al mover el archivo XML {$i}"]);
                        exit;
                    }
                }

                // Guardar PDF
                if (!empty($_FILES["pdfFile_{$i}"]['tmp_name'])) {
                    $extensionPDF = pathinfo($_FILES["pdfFile_{$i}"]['name'], PATHINFO_EXTENSION);
                    $nombreArchivoPDF = "{$idInsertado}_{$fechaHora}_{$codigoAleatorio}.{$extensionPDF}";
                    $rutaPDF = "Assets/uploads/comprobantes_clara/{$nombreArchivoPDF}";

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
        $dataSolicitante = array(
            'email' => $email_jefe_directo,
            'asunto' => 'Solicitud de Comprobación Clara',
            'codigoSolicitud' => $codigoSolicitudInsertado,
            'fechaHora' => $fechaSolicitud,
            'url_recovery' => $url_recovery,
            'emailSolicitud'  => $emailLogin
        );
        sendMailLocalV2($dataSolicitante, 'comprobacionclara_jdirecto', $correos_copias);

        echo json_encode(['status' => true, 'msg' => 'Solicitud registrada correctamente'], JSON_UNESCAPED_UNICODE);
        die();
    }


    	public function solicitud($idviatico)
	{
		if (!is_numeric($idviatico)) {
			header("Location:" . base_url() . '/');
		}
		$idpersona = $_SESSION['userData']['id_usuario'];
		// dep($idpersona);
		// if( $_SESSION['userData']['idrol'] == RCLIENTES ){
		// 	$idpersona = $_SESSION['userData']['idpersona'];
		// }
		$data['page_tag'] = "Solicitud - viáticos";
		$data['page_title'] = "SOLICITUD <small>Viáticos</small>";
		$data['page_name'] = "solicitud";
		$data['page_functions_js'] = "functions_comprobaciontarjetas.js?v=20251105";
		$data['arrSolicitud'] = $this->model->selectSolicitud($idviatico, $idpersona);
		//dep($data['arrSolicitud']);
		$this->views->getView($this, "solicitud", $data);
	}

    	public function respuestaPorJefatura()
	{
      $emaillogin = $_SESSION['userData']['email_usuario'];
            date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
     $fechaHora = date('Y-m-d H:i:s'); 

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


				$url_recovery_jefatura = base_url() . '/comprobaciontarjetas/solicitud/' . $intIdviatico;
				$respuestaJefe = "";
				$asunto = "";
				if ($intEstatus == 5) {
					$asunto = "Avance en la solicitud de comprobación clara";
					$respuestaJefe = "Te informamos que tu solicitud de Comprobación Clara ha sido <strong> aprobada  por tu jefe directo </strong> y ha sido enviada al jefe superior para su validación final.";
				} else if ($intEstatus == 4) {
					$asunto = "Solicitud comprobación Clara Rechazada";
					$respuestaJefe = "Lamentamos informarte que tu solicitud de Comprobación Clara ha sido <strong> rechazada </strong> durante el proceso de revisión.";
				}

				if ($request_viaticos_jefatura > 0) {

					$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

					$dataSolicitante = array(
						'email' => $correo_solicitante,
						'asunto' => $asunto,
						'respuesta' => $respuestaJefe,
						'area' => 'Jefe Directo',
						'url_recovery' => $url_recovery_jefatura,
                        'fechacreacion' => $fechaHora,
                        'emailSolicitud' => $emaillogin,
                        'codigoSolicitud'   => $codigo_solicitud,
					);


					$sendEmail = sendMailLocalV2($dataSolicitante, 'comprobacionclara_solicitante', $correos_copias);

					if ($sendEmail) {
						if ($intEstatus == 5) {
							$arrResponse = array('status' => true, 'msg' => 'Se ha enviado una notificación al jefe superior para su validación final!');

							$dataSolicitudU = array(
								'email' => $email_jefe_superior,
								'asunto' => 'Solicitud de Comprobación Clara',
								'area' => 'Jefe Superior',
								'url_recovery' => $url_recovery_jefatura,
                                'fechacreacion' => $fechaHora,
                                'emailSolicitud' => $emaillogin,
                                'codigoSolicitud'   => $codigo_solicitud,
							);
							$sendEmail = sendMailLocalV2($dataSolicitudU, 'comprobacionclara_jsuperior', $correos_copias);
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
				//$email_jefe_superior = strClean($_POST['email_jefe_superior']);


			    //$email_compras = strClean("carlosbunti97@gmail.com");
				$email_compras = strClean("astrid.sebastian@ldrsolutions.com.mx");

				$request_viaticos_jsuperior = "";

				//Actualizar

				$request_viaticos_jsuperior = $this->model->gestionJefaturaSuperior($intIdviatico, $intEstatus, $strComentarios);


				$url_recovery_jsuperior = base_url() . '/comprobaciontarjetas/solicitud/' . $intIdviatico;
				$respuestaJefe = "";
				$asunto = "";
				if ($intEstatus == 8) {
					$asunto = "Comprobación Clara Aprobada";
					$respuestaJefe = "Te informamos que tu solicitud de Comprobación Clara ha sido aprobada por tu jefe superior y ha sido enviada al área de compras para finalizar el proceso correspondiente.Te pedimos estar atento(a) a cualquier notificación adicional por parte del área encargada.";
				} else if ($intEstatus == 7) {
					$asunto = "Comprobación Clara Rechazada";
					$respuestaJefe = "Te informamos que tu solicitud de Comprobación Clara fue Rechazada por tu jefe superior, por lo que el proceso ha sido detenido.";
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
							// 	'asunto' => 'Comprobación Clara',
							// 	'area' => 'compas',
							// 	'url_recovery' => $url_recovery_jsuperior,
                            //     'fechaHora' => $fechaHoraCorreo,
                            //     'emailSolicitud' => $usuariologin
							// );

            $dataSolicituCompras = array(
            'email' => $email_compras,
            'asunto' => 'Solicitud de Comprobación Clara completada ',
            'codigoSolicitud' => $codigo_solicitud,
            'fechaHora' => $fechaHoraCorreo,
            'url_recovery' => $url_recovery_jsuperior,
            'emailAprobo'  => $usuariologin,
            'emailSolicitante'        => $correo_solicitante,
        );


							$sendEmail = sendMailLocalV2($dataSolicituCompras, 'comprobacionclara_jdirecto_compras', $correos_copias);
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

				$request_viaticos_compras = "";

				//Actualizar


				if (isset($_FILES['comprobante_pago']) && $_FILES['comprobante_pago']['error'] == 0) {

					$codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
					$fechaHora = date('Ymd_His');

					$extensionArchivo = pathinfo($_FILES['comprobante_pago']['name'], PATHINFO_EXTENSION);
					$nombreNuevoArchivo = $intIdviatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

					$directorio = 'Assets/uploads/comprobantes_clara/';
					if (!file_exists($directorio)) {
						mkdir($directorio, 0777, true);
					}

                    

					$rutaDestino = $directorio . $nombreNuevoArchivo;
					$tmpArchivo = $_FILES['comprobante_pago']['tmp_name'];

					if (is_uploaded_file($tmpArchivo)) {
						if (!move_uploaded_file($tmpArchivo, $rutaDestino)) {
							$arrResponse = array("status" => false, "msg" => "Error al mover el comprobante de pago.");
							echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
					return;
						}

						// Guardar en base de datos la ruta del archivo
						//$this->model->guardarRutaComprobante($intIdviatico, $rutaDestino);

						$request_viaticos_compras = $this->model->gestionCompras($intIdviatico, $intEstatus, $strComentarios, $nombreNuevoArchivo);


						$url_recovery_compras = base_url() . '/comprobaciontarjetas/solicitud/' . $intIdviatico;
						$respuestaCompras = "";
						$asunto = "";
						if ($intEstatus == 10) {
							$asunto = "Solicitud Finalizada";
							$respuestaCompras = "El área de compras ha concluido el proceso de tu <strong>solicitud de reembolso</strong> y ya se encuentra disponible el comprobante de pago correspondiente.";
						} else if ($intEstatus == 9) {
							$asunto = "Solicitud de reemboloso no aprobada";
							$respuestaCompras = "Te informamos que tu solicitud de rembolso  no fue aprobada por tu jefe superior, por lo que el proceso ha sido detenido.";
						}

						if ($request_viaticos_compras > 0) {

							$correos_copias = "carlos.cruz@ldrsolutions.com.mx";

							$dataSolicitante = array(
								'email' => $correo_solicitante,
								'asunto' => $asunto,
								'respuesta' => $respuestaCompras,
								'area' => 'Solicitante',
								'url_recovery' => $url_recovery_compras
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
					} else {
						$arrResponse = array("status" => false, "msg" => "Archivo no válido o no subido correctamente.");
						echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
						die();
					}
				}
			}
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}


        public function evaluarComprobante()
    {

        if ($_POST) {

            $intIdcomprobante = intval($_POST['idcomprobante']);
            $intEstado = intval($_POST['estado']);
             $strComentario = strClean($_POST['comentario']);

            $requestUpdate = $this->model->evaluarComprobante($intIdcomprobante, $intEstado, $strComentario);
            if ($requestUpdate == 'ok') {
                $arrResponse = array('status' => true, 'msg' => 'Comprobante calificado correctamente!');
            } else {
                $arrResponse = array('status' => false, 'msg' => 'Ocurrió un error al evaluar el comprobante.');
            }
            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        }
        
    }

    

          public function finalizarSolicitud()
    {

        if ($_POST) {
           $intIdcomprobante = intval($_POST['idviatico']);
           $intEstado = 10;

            $requestUpdate = $this->model->finalizarSolicitudModel($intIdcomprobante, $intEstado);
            if ($requestUpdate == 'ok') {
                $arrResponse = array('status' => true, 'msg' => 'Solicitud finalizada correctamente!');
            } else {
                $arrResponse = array('status' => false, 'msg' => 'Ocurrió un error al evaluar el comprobante.');
            }
            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        }
        
        
   
    }

    // 	public function updateCentroViatico()
	// {
	// 	$intIdviatico = intval($_POST['idviatico']);
	// 	$intIdCentrocosto = intval($_POST['centroCostoId']);
	// 	$updateCentroCosto = $this->model->updateCcosto($intIdviatico, $intIdCentrocosto);

	// 	if ($updateCentroCosto) {
	// 		$arrResponse = array('status' => true, 'msg' => 'Datos guardados correctamente.');
	// 	}
	// 	echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
	// }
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




    public function nombresPorNumero()
{
    // Leer JSON
    $payload = json_decode(file_get_contents('php://input'), true);
    $numeros = isset($payload['numeros']) && is_array($payload['numeros']) ? $payload['numeros'] : [];

    // Sanitizar (ajusta si tus números pueden ser alfanuméricos)
    $numeros = array_values(array_unique(array_filter($numeros, function($n){
        return preg_match('/^\d+$/', (string)$n);
    })));

    if (empty($numeros)) {
        $this->output->set_content_type('application/json')
                     ->set_output(json_encode(['success' => false, 'message' => 'Sin números de empleado.']));
        return;
    }

    // === Aquí va tu "for/foreach" para mandar uno por uno ===
    $map = []; // { numero => nombre_1 }
    foreach ($numeros as $num) {
        // Tu método actual del modelo:
        // Debe devolver row_array() con al menos numero_colaborador y nombre_1
        $row = $this->model->buscarNumEmpleado($num);

        // Si buscarNumEmpleado devuelve un array de filas, toma la primera:
        if (is_array($row) && isset($row[0])) {
            $row = $row[0];
        }

        if (!empty($row) && isset($row['nombre_1'])) {
               $map[(string)$num] = [
            'nombre'     => $row['nombre_1'].' '.$row['apellido_paterno'].' '.$row['apellido_materno'],
            'id_usuario' => $row['id_usuario'],
            'correo'     => $row['correo'],
            'id_area_centro_costos'     => $row['id_area_centro_costos'],
            'numero_area_centro_costos'     => $row['numero_area_centro_costos'],
            'nombre_direccion_centro_costo'     => $row['nombre_direccion_centro_costo'],
             'nombre_area_centro_costos'     => $row['nombre_area_centro_costos'],
            'id_direccion_centro_costo' => $row['id_direccion_centro_costo']
        ];
            
        } else {
            // Si no lo encuentras, puedes decidir devolver vacío o un texto
              $map[(string)$num] = [
            'nombre'     => '',
            'id_usuario' => null,
            'correo'     => '',
             'id_area_centro_costos'     => '',
            'numero_area_centro_costos'     => '',
            'nombre_direccion_centro_costo'     => '',
            'nombre_area_centro_costos'     => '',
            'id_direccion_centro_costo' => ''

        ];
        }
    }

    // $this->output->set_content_type('application/json')
    //              ->set_output(json_encode(['success' => true, 'data' => $map]));

                 		echo json_encode(['success' => true, 'data' => $map], JSON_UNESCAPED_UNICODE);
}






public function guardarVuelos()
{


    // === RUTA ÚNICA PARA XML Y PDF ===
    $uploadDir = "Assets/uploads/comprobantes_clara/";
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }
    if (!is_writable($uploadDir)) {
        echo json_encode(['success' => false, 'message' => "Directorio no escribible: {$uploadDir}"]);
        return;
    }

    // ---- Helpers ----
    $toFloat = function($v) {
        if ($v === null || $v === '') return 0.0;
        if (is_numeric($v)) return (float)$v;
        $s = str_replace([' ', ','], ['', ''], (string)$v);
        return is_numeric($s) ? (float)$s : 0.0;
    };

    // Acepta dd/mm/aaaa, mm/dd/aaaa, dd/mm/aa, mm/dd/aa
    $parseDateFlexible = function($s) {
        $s = trim((string)$s);
        if ($s === '') return null;
        $fmts = ['d/m/Y','m/d/Y','d/m/y','m/d/y','d/n/Y','n/d/Y','d/n/y','n/d/y'];
        foreach ($fmts as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $s);
            if ($dt && $dt->format($fmt) === $s) {
                return $dt->format('Y-m-d');
            }
        }
        // último recurso: strtotime
        $t = strtotime($s);
        return $t ? date('Y-m-d', $t) : null;
    };

    $fechaSolicitudToNoon = function($s) use ($parseDateFlexible) {
        $ymd = $parseDateFlexible($s);
        return $ymd ? ($ymd . ' 12:00:00') : null;
    };

    $isoToYmd = function($iso) {
        if (!$iso) return null;
        $t = strtotime($iso);
        return $t ? date('Y-m-d', $t) : null;
    };

    // ---- Entrada principal: JSON puro o { "payload": [...] } ----
    $payloadRaw = $_POST['payload'] ?? file_get_contents('php://input');
    $decoded    = json_decode($payloadRaw, true);

    if (!is_array($decoded)) {
        echo json_encode(['success' => false, 'message' => 'Payload inválido o no es JSON']);
        return;
    }
    $rows = [];
    if (isset($decoded[0])) {
        $rows = $decoded; // arreglo puro
    } elseif (isset($decoded['payload']) && is_array($decoded['payload'])) {
        $rows = $decoded['payload']; // dentro de 'payload'
    } else {
        echo json_encode(['success' => false, 'message' => 'No se encontraron filas en el payload']);
        return;
    }

    $resumen = [];
    $errores = [];
    $i = 0; // índice global de archivos (xmlFile_i / pdfFile_i)

    foreach (array_values($rows) as $filaIndex => $fila) {
        try {
            $rowId  = $fila['rowId'] ?? null;
            if (!$rowId) { $errores[] = "Fila #{$filaIndex}: sin rowId"; continue; }

            // ---- Mapear campos solicitud ----
            $codigoSolicitud   = $this->model->generarCodigoSolicitud();

            // IdUsuario directo del payload
            $usuarioid         = isset($fila['IdUsuario']) ? (int)$fila['IdUsuario'] : 0;

            // CC área inicial/final según reglas pedidas
            $idcc_area_inicial = $fila['idCCinicial_']         ?? $fila['id_area_centro_costos'] ?? null;
            $idcc_area_final   = $fila['listDirecciones']      ?? $fila['idCCfinail_']           ?? $fila['id_area_centro_costos'] ?? null;

            $idjefedirecto   = 0;
            $idjefesuperior  = 0;
            $idccosto        = 1001;

            $fecha_salida    = $parseDateFlexible($fila['Fecha de Viaje']   ?? '');
            $fecha_regreso   = $parseDateFlexible($fila['Fecha de Regreso'] ?? '');
            $horario_salida  = $fila['Horario de Salida']  ?? '';
            $horario_regreso = $fila['Horario de Regreso'] ?? '';
            $motivo          = $fila['Motivo'] ?? '';
            $destino         = $fila['Ruta'] ?? '';
            $descripcion     = $fila['Observaciones'] ?? '';
            $fechacreacion   = $fechaSolicitudToNoon($fila['Fecha de Solicitud'] ?? '');
            $fechaCompra   = $fechaSolicitudToNoon($fila['Fecha Compra'] ?? '');

            $aerolinea             = $fila['Aerolínea'] ?? '';
            $clave_reservacion     = $fila['Clave Reservación'] ?? '';
            $deducible             = $fila['Deducible Factura'] ?? 0.00;
            $factura               = $fila['Factura'] ?? '';
            $motivo_no_deducible   = $fila['Motivo no Deducible'] ?? '';
            $monto_no_deducible    = $fila['Monto no Deducible'] ?? 0.00;
            $observaciones         = $fila['Observaciones'] ?? '';
            $aprobar_por           = $fila['Aprobación'] ?? '';
            $masivo                = 'SI';
            $estado                = 10;

            // ---- Totales por fila (desde facturas en payload) ----
            $subtotal = 0.0; $iva = 0.0; $total = 0.0;
            $facturas = isset($fila['facturas']) && is_array($fila['facturas']) ? $fila['facturas'] : [];
            foreach ($facturas as $fx) {
                $subtotal += $toFloat($fx['subtotal'] ?? 0);
                $iva      += $toFloat($fx['iva'] ?? 0);
                $total    += $toFloat($fx['total'] ?? 0);
            }

            // ---- Insertar solicitud principal ----
            $idInsertado = $this->model->insertSolicitudReembolsoMasivo(
                $codigoSolicitud,
                $usuarioid,
                $idjefedirecto,
                $idjefesuperior,
                $idccosto,
                $idcc_area_inicial,
                $idcc_area_final,
                $fecha_salida,
                $fecha_regreso,
                $horario_salida,
                $horario_regreso,
                $motivo,
                $destino,
                $descripcion,
                $estado,
                $fechacreacion,
                $fechaCompra,
                $subtotal,
                $iva,
                $total,
                $aerolinea,
                $clave_reservacion,
                $deducible,
                $factura,
                $motivo_no_deducible,
                $monto_no_deducible,
                $observaciones,
                $aprobar_por,
                $masivo
            );

            $concepto = 'Vuelo';
            $tipo     = 'factura';

            // Soporta retorno int o ['idviatico'=>...]
            $idInsertadoF = is_array($idInsertado) && isset($idInsertado['idviatico'])
                ? (int)$idInsertado['idviatico']
                : (int)$idInsertado;

            if (!$idInsertadoF) {
                $errores[] = "Fila {$rowId}: no se pudo insertar la solicitud principal";
                continue;
            }

            // ---- Insertar facturas y mover archivos (orden 1:1 con xmlFile_i/pdfFile_i) ----
            foreach (array_values($facturas) as $idx => $fx) {

                $idFactura = $this->model->insertFacturaReembolsoMasivo(
                    $idInsertadoF,
                    $concepto,
                    $tipo,
                    $fx['uuid'] ?? '',
                    $fx['folio'] ?? ($fx['folio_factura'] ?? ''),
                    $fx['descripcion'] ?? '',
                    $fx['proveedor'] ?? '',
                    $fx['rfc'] ?? ($fx['rfc_proveedor'] ?? ''),
                    ($isoToYmd($fx['fecha'] ?? '') ?: null),
                    $fx['tiporelacion'] ?? '',
                    $fx['cfdirelacionado'] ?? '',
                    $fx['lugarexpedicion'] ?? '',
                    $toFloat($fx['subtotal'] ?? 0),
                    $toFloat($fx['iva'] ?? 0),
                    $toFloat($fx['total'] ?? 0),
                    $fx['comentarios'] ?? '',
                    '', // xml (se actualiza debajo)
                    ''  // pdf (se actualiza debajo)
                );

                if (!$idFactura) {
                    $errores[] = "Fila {$rowId}: no se pudo insertar la factura idx {$idx}";
                    $i++; // avanzamos índice de archivos para no desalinear
                    continue;
                }

                // Renombres definitivos
                $codigoAleatorioXML = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $codigoAleatorioPDF = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $fechaHora          = date('Ymd_His');

                $nombreArchivoXML = '';
                $nombreArchivoPDF = '';

                // === XML ===
                if (!empty($_FILES["xmlFile_{$i}"]['tmp_name'])) {
                    $extensionXML    = pathinfo($_FILES["xmlFile_{$i}"]['name'], PATHINFO_EXTENSION);
                    $nombreArchivoXML = "XMLVUELO_{$idFactura}_{$fechaHora}_{$codigoAleatorioXML}.{$extensionXML}";
                    $rutaXML          = $uploadDir . $nombreArchivoXML;

                    if (!@move_uploaded_file($_FILES["xmlFile_{$i}"]['tmp_name'], $rutaXML)) {
                        $errores[] = "Fila {$rowId}: Error al mover XML índice {$i}";
                        $nombreArchivoXML = '';
                    }
                }

                // === PDF ===
                if (!empty($_FILES["pdfFile_{$i}"]['tmp_name'])) {
                    $extensionPDF     = pathinfo($_FILES["pdfFile_{$i}"]['name'], PATHINFO_EXTENSION);
                    $nombreArchivoPDF = "PDFVUELO_{$idFactura}_{$fechaHora}_{$codigoAleatorioPDF}.{$extensionPDF}";
                    $rutaPDF          = $uploadDir . $nombreArchivoPDF;

                    if (!@move_uploaded_file($_FILES["pdfFile_{$i}"]['tmp_name'], $rutaPDF)) {
                        $errores[] = "Fila {$rowId}: Error al mover PDF índice {$i}";
                        $nombreArchivoPDF = '';
                    }
                }

                // Actualiza nombres en BD si hubo al menos uno
                if ($nombreArchivoXML !== '' || $nombreArchivoPDF !== '') {
                    $this->model->updateFacturaArchivos($idFactura, $nombreArchivoXML, $nombreArchivoPDF);
                }

                // Avanzamos índice global de archivos (siguiente par)
                $i++;
            }

            $resumen[] = [
                'codigoSolicitud' => $codigoSolicitud,
                'idSolicitud'     => $idInsertadoF,
                'subtotal'        => $subtotal,
                'iva'             => $iva,
                'total'           => $total
            ];

        } catch (\Throwable $ex) {
            $errores[] = "Fila #{$filaIndex}: " . $ex->getMessage();
            continue;
        }
    }

    echo json_encode([
        'success' => empty($errores),
        'message' => empty($errores) ? 'Guardado correctamente' : 'Guardado con errores',
        'data'    => $resumen,
        'errores' => $errores
    ]);
}




public function guardarHoteles()
{



    // === RUTA ÚNICA PARA XML Y PDF ===
    $uploadDir = "Assets/uploads/comprobantes_clara/";
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }
    if (!is_writable($uploadDir)) {
        echo json_encode(['success' => false, 'message' => "Directorio no escribible: {$uploadDir}"]);
        return;
    }

    // ---- Helpers ----
    $toFloat = function($v) {
        if ($v === null || $v === '') return 0.0;
        if (is_numeric($v)) return (float)$v;
        $s = str_replace([' ', ','], ['', ''], (string)$v);
        return is_numeric($s) ? (float)$s : 0.0;
    };

    // Acepta dd/mm/aaaa, mm/dd/aaaa, dd/mm/aa, mm/dd/aa
    $parseDateFlexible = function($s) {
        $s = trim((string)$s);
        if ($s === '') return null;
        $fmts = ['d/m/Y','m/d/Y','d/m/y','m/d/y','d/n/Y','n/d/Y','d/n/y','n/d/y'];
        foreach ($fmts as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $s);
            if ($dt && $dt->format($fmt) === $s) {
                return $dt->format('Y-m-d');
            }
        }
        // último recurso: strtotime
        $t = strtotime($s);
        return $t ? date('Y-m-d', $t) : null;
    };

    $fechaSolicitudToNoon = function($s) use ($parseDateFlexible) {
        $ymd = $parseDateFlexible($s);
        return $ymd ? ($ymd . ' 12:00:00') : null;
    };

    $isoToYmd = function($iso) {
        if (!$iso) return null;
        $t = strtotime($iso);
        return $t ? date('Y-m-d', $t) : null;
    };

    // ---- Entrada principal: JSON puro o { "payload": [...] } ----
    $payloadRaw = $_POST['payload'] ?? file_get_contents('php://input');
    $decoded    = json_decode($payloadRaw, true);

    if (!is_array($decoded)) {
        echo json_encode(['success' => false, 'message' => 'Payload inválido o no es JSON']);
        return;
    }
    $rows = [];
    if (isset($decoded[0])) {
        $rows = $decoded; // arreglo puro
    } elseif (isset($decoded['payload']) && is_array($decoded['payload'])) {
        $rows = $decoded['payload']; // dentro de 'payload'
    } else {
        echo json_encode(['success' => false, 'message' => 'No se encontraron filas en el payload']);
        return;
    }

    $resumen = [];
    $errores = [];
    $i = 0; // índice global de archivos (xmlFile_i / pdfFile_i)

    foreach (array_values($rows) as $filaIndex => $fila) {
        try {
            $rowId  = $fila['rowId'] ?? null;
            if (!$rowId) { $errores[] = "Fila #{$filaIndex}: sin rowId"; continue; }

            // ---- Mapear campos solicitud ----
            $codigoSolicitud   = $this->model->generarCodigoSolicitud();

            // IdUsuario directo del payload
            $usuarioid         = isset($fila['IdUsuario']) ? (int)$fila['IdUsuario'] : 0;

            // CC área inicial/final según reglas pedidas
            $idcc_area_inicial = $fila['idCCinicial_']         ?? $fila['id_area_centro_costos'] ?? null;
            $idcc_area_final   = $fila['listDirecciones']      ?? $fila['idCCfinail_']           ?? $fila['id_area_centro_costos'] ?? null;

            $idjefedirecto   = 0;
            $idjefesuperior  = 0;
            $idccosto        = 1001;

            $fecha_salida    =  '';
            $fecha_regreso   =  '';
            $horario_salida  =  '';
            $horario_regreso =  '';
            $motivo          = $fila['Motivo'] ?? '';
            $destino         = '';
            $descripcion     = $fila['Observaciones'] ?? '';
            $fechacreacion   = $fechaSolicitudToNoon($fila['Fecha de Solicitud'] ?? '');
            $fechaCompra   = $fechaSolicitudToNoon($fila['Fecha Compra'] ?? '');

            $aerolinea             = '';
            $clave_reservacion     = $fila['Clave Reservación'] ?? '';
            $deducible             = $fila['Deducible Factura'] ?? 0.00;
            $factura               = $fila['Factura'] ?? '';
            $motivo_no_deducible   = $fila['Motivo no Deducible'] ?? '';
            $monto_no_deducible    = $fila['Monto no Deducible'] ?? 0.00;
            $observaciones         = $fila['Observaciones'] ?? '';
            $aprobar_por           = $fila['Aprobación'] ?? '';
            $masivo                = 'SI';
            $estado                = 10;

            // ---- Totales por fila (desde facturas en payload) ----
            $subtotal = 0.0; $iva = 0.0; $total = 0.0;
            $facturas = isset($fila['facturas']) && is_array($fila['facturas']) ? $fila['facturas'] : [];
            foreach ($facturas as $fx) {
                $subtotal += $toFloat($fx['subtotal'] ?? 0);
                $iva      += $toFloat($fx['iva'] ?? 0);
                $total    += $toFloat($fx['total'] ?? 0);
            }

            // ---- Insertar solicitud principal ----
            $idInsertado = $this->model->insertSolicitudReembolsoMasivo(
                $codigoSolicitud,
                $usuarioid,
                $idjefedirecto,
                $idjefesuperior,
                $idccosto,
                $idcc_area_inicial,
                $idcc_area_final,
                $fecha_salida,
                $fecha_regreso,
                $horario_salida,
                $horario_regreso,
                $motivo,
                $destino,
                $descripcion,
                $estado,
                $fechacreacion,
                $fechaCompra,
                $subtotal,
                $iva,
                $total,
                $aerolinea,
                $clave_reservacion,
                $deducible,
                $factura,
                $motivo_no_deducible,
                $monto_no_deducible,
                $observaciones,
                $aprobar_por,
                $masivo
            );

            $concepto = 'Hospedaje';
            $tipo     = 'factura';

            // Soporta retorno int o ['idviatico'=>...]
            $idInsertadoF = is_array($idInsertado) && isset($idInsertado['idviatico'])
                ? (int)$idInsertado['idviatico']
                : (int)$idInsertado;

            if (!$idInsertadoF) {
                $errores[] = "Fila {$rowId}: no se pudo insertar la solicitud principal";
                continue;
            }

            // ---- Insertar facturas y mover archivos (orden 1:1 con xmlFile_i/pdfFile_i) ----
            foreach (array_values($facturas) as $idx => $fx) {

                $idFactura = $this->model->insertFacturaReembolsoMasivo(
                    $idInsertadoF,
                    $concepto,
                    $tipo,
                    $fx['uuid'] ?? '',
                    $fx['folio'] ?? ($fx['folio_factura'] ?? ''),
                    $fx['descripcion'] ?? '',
                    $fx['proveedor'] ?? '',
                    $fx['rfc'] ?? ($fx['rfc_proveedor'] ?? ''),
                    ($isoToYmd($fx['fecha'] ?? '') ?: null),
                    $fx['tiporelacion'] ?? '',
                    $fx['cfdirelacionado'] ?? '',
                    $fx['lugarexpedicion'] ?? '',
                    $toFloat($fx['subtotal'] ?? 0),
                    $toFloat($fx['iva'] ?? 0),
                    $toFloat($fx['total'] ?? 0),
                    $fx['comentarios'] ?? '',
                    '', // xml (se actualiza debajo)
                    ''  // pdf (se actualiza debajo)
                );

                if (!$idFactura) {
                    $errores[] = "Fila {$rowId}: no se pudo insertar la factura idx {$idx}";
                    $i++; // avanzamos índice de archivos para no desalinear
                    continue;
                }

                // Renombres definitivos
                $codigoAleatorioXML = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $codigoAleatorioPDF = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $fechaHora          = date('Ymd_His');

                $nombreArchivoXML = '';
                $nombreArchivoPDF = '';

                // === XML ===
                if (!empty($_FILES["xmlFile_{$i}"]['tmp_name'])) {
                    $extensionXML    = pathinfo($_FILES["xmlFile_{$i}"]['name'], PATHINFO_EXTENSION);
                    $nombreArchivoXML = "XMLHOTEL_{$idFactura}_{$fechaHora}_{$codigoAleatorioXML}.{$extensionXML}";
                    $rutaXML          = $uploadDir . $nombreArchivoXML;

                    if (!@move_uploaded_file($_FILES["xmlFile_{$i}"]['tmp_name'], $rutaXML)) {
                        $errores[] = "Fila {$rowId}: Error al mover XML índice {$i}";
                        $nombreArchivoXML = '';
                    }
                }

                // === PDF ===
                if (!empty($_FILES["pdfFile_{$i}"]['tmp_name'])) {
                    $extensionPDF     = pathinfo($_FILES["pdfFile_{$i}"]['name'], PATHINFO_EXTENSION);
                    $nombreArchivoPDF = "PDFHOTEL_{$idFactura}_{$fechaHora}_{$codigoAleatorioPDF}.{$extensionPDF}";
                    $rutaPDF          = $uploadDir . $nombreArchivoPDF;

                    if (!@move_uploaded_file($_FILES["pdfFile_{$i}"]['tmp_name'], $rutaPDF)) {
                        $errores[] = "Fila {$rowId}: Error al mover PDF índice {$i}";
                        $nombreArchivoPDF = '';
                    }
                }

                // Actualiza nombres en BD si hubo al menos uno
                if ($nombreArchivoXML !== '' || $nombreArchivoPDF !== '') {
                    $this->model->updateFacturaArchivos($idFactura, $nombreArchivoXML, $nombreArchivoPDF);
                }

                // Avanzamos índice global de archivos (siguiente par)
                $i++;
            }

            $resumen[] = [
                'codigoSolicitud' => $codigoSolicitud,
                'idSolicitud'     => $idInsertadoF,
                'subtotal'        => $subtotal,
                'iva'             => $iva,
                'total'           => $total
            ];

        } catch (\Throwable $ex) {
            $errores[] = "Fila #{$filaIndex}: " . $ex->getMessage();
            continue;
        }
    }

    echo json_encode([
        'success' => empty($errores),
        'message' => empty($errores) ? 'Guardado correctamente' : 'Guardado con errores',
        'data'    => $resumen,
        'errores' => $errores
    ]);
}


// public function guardarHospedaje()
// {


//     $toFloat = function($v) {
//         if ($v === null || $v === '') return 0.0;
//         if (is_numeric($v)) return floatval($v);
//         $s = str_replace([' ', ','], ['', ''], (string)$v);
//         return is_numeric($s) ? floatval($s) : 0.0;
//     };
//     $dmyToYmd = function($dmy) {
//         $dmy = trim((string)$dmy);
//         if (!$dmy) return null;
//         if (!preg_match('~^(\d{1,2})/(\d{1,2})/(\d{4})$~', $dmy, $m)) return null;
//         $dd = str_pad($m[1], 2, '0', STR_PAD_LEFT);
//         $mm = str_pad($m[2], 2, '0', STR_PAD_LEFT);
//         $yy = $m[3];
//         return "$yy-$mm-$dd";
//     };
//     $fechaSolicitudToNoon = function($dmy) use ($dmyToYmd) {
//         $ymd = $dmyToYmd($dmy);
//         return $ymd ? ($ymd . ' 12:00:00') : null;
//     };
//     $isoToYmd = function($iso) {
//         if (!$iso) return null;
//         $t = strtotime($iso);
//         return $t ? date('Y-m-d', $t) : null;
//     };
//     $randCode = function($len = 5) {
//         return substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, $len);
//     };

//     // ---- Entrada principal: JSON puro o { "payload": [...] } ----
//     $payloadRaw = $_POST['payload'] ?? file_get_contents('php://input');
//     $decoded    = json_decode($payloadRaw, true);

//     if (!is_array($decoded)) {
//         echo json_encode(['success' => false, 'message' => 'Payload inválido o no es JSON']);
//         return;
//     }
//     $rows = [];
//     if (isset($decoded[0])) {
//         $rows = $decoded; // arreglo puro
//     } elseif (isset($decoded['payload']) && is_array($decoded['payload'])) {
//         $rows = $decoded['payload']; // dentro de 'payload'
//     } else {
//         echo json_encode(['success' => false, 'message' => 'No se encontraron filas en el payload']);
//         return;
//     }

//     $resumen = [];
//     $errores = [];
//     $i = 0;

//     foreach (array_values($rows) as $filaIndex => $fila) {
//         try {
//             $rowId  = $fila['rowId'] ?? null;
//             if (!$rowId) { $errores[] = "Fila #{$filaIndex}: sin rowId"; continue; }

//             // ---- Mapear campos solicitud ----
//             $codigoSolicitud   = $this->model->generarCodigoSolicitud();
//             $usuarioid         = isset($fila['IdUsuario']) ? (int)$fila['IdUsuario'] : 0;  // IdUsuario
//             $idjefedirecto     = 0;
//             $idjefesuperior    = 0;
//             $idccosto          = 1001;
//             $idcc_area_inicial = $fila['id_area_centro_costos'] ?? null;
//             $idcc_area_final   = $fila['id_area_centro_costos'] ?? null;

//             $fecha_salida   =  '';
//             $fecha_regreso  = '';
//             $horario_salida         = '';
//             $horario_regreso         =  '';
//             $motivo         = $fila['Motivo'] ?? '';
//             $destino        = '';
//             $descripcion    = $fila['Observaciones'] ?? '';
//             $fechacreacion  = $fechaSolicitudToNoon($fila['Fecha de Solicitud'] ?? '');

//             $aerolinea         = $fila['Aerolínea'] ?? '';
//             $clave_reservacion         = $fila['Clave Reservación'] ?? '';
//             $deducible         = $fila['Deducible Factura'] ?? '';
//             $factura         = $fila['Factura'] ?? '';
//             $motivo_no_deducible         = $fila['Motivo no Deducible'] ?? '';
//             $monto_no_deducible         = $fila['Monto no Deducible'] ?? '';
//             $observaciones         = $fila['Observaciones'] ?? '';
//             $aprobar_por         = $fila['Aprobación'] ?? '';
//             $masivo         =  'SI';
//             $estado =10;


//             // ---- Totales por fila (desde facturas) ----
//             $subtotal = 0.0; $iva = 0.0; $total = 0.0;
//             $facturas = isset($fila['facturas']) && is_array($fila['facturas']) ? $fila['facturas'] : [];
//             foreach ($facturas as $fx) {
//                 $subtotal += $toFloat($fx['subtotal'] ?? 0);
//                 $iva      += $toFloat($fx['iva'] ?? 0);
//                 $total    += $toFloat($fx['total'] ?? 0);
//             }

//             // ---- Insertar solicitud principal ----
//             $idInsertado = $this->model->insertSolicitudReembolsoMasivo(
//                 $codigoSolicitud,
//                 $usuarioid,
//                 $idjefedirecto,
//                 $idjefesuperior,
//                 $idccosto,
//                 $idcc_area_inicial,
//                 $idcc_area_final,
//                 $fecha_salida,
//                 $fecha_regreso,
//                 $horario_salida,
//                 $horario_regreso,
//                 $motivo,
//                 $destino,
//                 $descripcion,
//                     $estado,
//                 $fechacreacion,
//                 $subtotal,
//                 $iva,
//                 $total,
//                 $aerolinea,
//                 $clave_reservacion,
//                 $deducible,
//                 $factura,
//                 $motivo_no_deducible,
//                 $monto_no_deducible,
//                 $observaciones,
//                 $aprobar_por,
//                 $masivo,

//             );

//             $concepto = 'Hospedaje';
//             $tipo = 'factura';

//             // Soporta retorno int o ['idviatico'=>...]
//             $idInsertadoF = is_array($idInsertado) && isset($idInsertado['idviatico'])
//                 ? (int)$idInsertado['idviatico']
//                 : (int)$idInsertado;

//             if (!$idInsertadoF) {
//                 $errores[] = "Fila {$rowId}: no se pudo insertar la solicitud principal";
//                 continue;
//             }
//             foreach (array_values($facturas) as $idx => $fx) {

//                 $idFactura = $this->model->insertFacturaReembolsoMasivo(
//                     $idInsertadoF,
//                     $concepto,
//                     $tipo,
//                     $fx['uuid'] ?? '',
//                     $fx['folio'] ?? ($fx['folio_factura'] ?? ''),
//                     $fx['descripcion'] ?? '',
//                     $fx['proveedor'] ?? '',
//                     $fx['rfc'] ?? ($fx['rfc_proveedor'] ?? ''),
//                     ($isoToYmd($fx['fecha'] ?? '') ?: null),
//                     $fx['tiporelacion'] ?? '',
//                     $fx['cfdirelacionado'] ?? '',
//                     $fx['lugarexpedicion'] ?? '',
//                     $toFloat($fx['subtotal'] ?? 0),
//                     $toFloat($fx['iva'] ?? 0),
//                     $toFloat($fx['total'] ?? 0),
//                     $fx['comentarios'] ?? '',
//                     '', // xml
//                     ''  // pdf
//                 );

//                 if (!$idFactura) {
//                     $errores[] = "Fila {$rowId}: no se pudo insertar la factura idx {$idx}";
//                     $i++;
//                     continue;
//                 }


// $codigoAleatorioXML = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
// $codigoAleatorioPDF = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
// $fechaHora       = date('Ymd_His');

// $nombreArchivoXML = '';


// // === XML ===
// if (!empty($_FILES["xmlFile_{$i}"]['tmp_name'])) {
//     $extensionXML    = pathinfo($_FILES["xmlFile_{$i}"]['name'], PATHINFO_EXTENSION);
//     $nombreArchivoXML = "XML_{$idFactura}_{$fechaHora}_{$codigoAleatorioXML}.{$extensionXML}";
//     $rutaXML          = "Assets/uploads/comprobantes_clara/{$nombreArchivoXML}";

//     if (!move_uploaded_file($_FILES["xmlFile_{$i}"]['tmp_name'], $rutaXML)) {
//         $errores[] = "Fila {$rowId}: Error al mover XML índice {$i}";
//     }
// }

// // === PDF ===
// if (!empty($_FILES["pdfFile_{$i}"]['tmp_name'])) {
//     $extensionPDF    = pathinfo($_FILES["pdfFile_{$i}"]['name'], PATHINFO_EXTENSION);
//     $nombreArchivoPDF = "PDF_{$idFactura}_{$fechaHora}_{$codigoAleatorioPDF}.{$extensionPDF}";
//     $rutaPDF          = "Assets/uploads/comprobantes_clara/{$nombreArchivoPDF}";

//     if (!move_uploaded_file($_FILES["pdfFile_{$i}"]['tmp_name'], $rutaPDF)) {
//         $errores[] = "Fila {$rowId}: Error al mover PDF índice {$i}";
//     }
// }


// if ($nombreArchivoXML !== '' || $nombreArchivoPDF !== '') {
//     $this->model->updateFacturaArchivos($idFactura, $nombreArchivoXML, $nombreArchivoPDF);
// }


//                 $i++;
//             }

//             $resumen[] = [
//                 'codigoSolicitud' => $codigoSolicitud,
//                 'idSolicitud'     => $idInsertadoF,
//                 'subtotal'        => $subtotal,
//                 'iva'             => $iva,
//                 'total'           => $total
//             ];
//         } catch (\Throwable $ex) {
//             $errores[] = "Fila #{$filaIndex}: " . $ex->getMessage();
//             continue;
//         }
//     }

//     echo json_encode([
//         'success' => empty($errores),
//         'message' => empty($errores) ? 'Guardado correctamente' : 'Guardado con errores',
//         'data'    => $resumen,
//         'errores' => $errores
//     ]);
// }







}


?>