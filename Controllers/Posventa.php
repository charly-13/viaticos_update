
<?php
class Posventa extends Controllers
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

    public function Posventa()
    {
        if (empty($_SESSION['login'])) {
            header("Location: " . base_url() . "/logout");
            exit();
        }
        $data['page_tag'] = "Posventa";
        $data['page_title'] = "Posventa";
        $data['page_name'] = "Posventa";
        $data['page_functions_js'] = "functions_posventa.js";
        $this->views->getView($this, "posventa", $data);
    }


    public function setSolicitudPosventa() 
    {

        // dep($_FILES);
        // exit;

        try {

            $usuariologin = $_SESSION['userData']['email_usuario'];
            // 1) Leer payload
            $raw = isset($_POST['solicitud_materiales']) ? $_POST['solicitud_materiales'] : '';
            $arr = json_decode($raw, true);

            if (!is_array($arr) || empty($arr)) {
                echo json_encode(['status' => false, 'msg' => 'Payload vacío o inválido', 'raw' => $raw], JSON_UNESCAPED_UNICODE);
                return;
            }

            $data = $arr[0];
            $toInt = function ($v) {
                return (int)($v ?? 0);
            };
            $toStr = function ($v) {
                return trim((string)($v ?? ''));
            };
            $toFloat = function ($v) {
                if ($v === null || $v === '') return 0.0;
                $s = str_replace([',', '$', ' '], '', (string)$v);
                return (float)$s;
            };

            // 3) Campos del header (primer nivel)
            $usuarioid                 = $toInt($data['usuarioid'] ?? null);
            $idcc_area_inicial         = $toInt($data['idcc_area_inicial'] ?? null);
            // $idjefedirecto             = $toInt($data['idjefedirecto'] ?? null);
            // $idjefesuperior            = $toInt($data['idjefedirectosuperior'] ?? null);
            // $email_jefe_directo        = $toStr($data['email_jefe_directo'] ?? '');
            // $email_jefe_directo_sup    = $toStr($data['email_jefe_directo_superior'] ?? '');

            $idjefedirecto             = 282; //IDCOLABORADOR EVER 
            $idjefesuperior            = 95; //IDCOLABORADOR SERGIO
            $email_jefe_directo        = 'carlosbunti97@gmail.com';
            $email_jefe_directo_sup    = 'carloscc_1997@outlook.com';


            $descripcion               = $toStr($data['descripcion'] ?? '');
            $lugar_compra              = $toStr($data['lugar_compra'] ?? '');
            $motivo              = $toStr($data['motivo'] ?? '');
            $totalMateriales           = $toFloat($data['totalMateriales'] ?? 0);

            // 4) Fecha/hora CDMX
            date_default_timezone_set('America/Mexico_City');
            $fechacreacion = date('Y-m-d H:i:s');

            // 5) Generar código (si no lo recibes del front)
            $codigoSolicitud = $this->model->generarCodigoSolicitud();

            // 6) Campos que tu modelo espera pero no vienen en el payload (ajústalos si los tienes)
            $idccosto       = null;                    // si tu modelo lo requiere, pásalo null o calcula
            $idcc_area_final = $idcc_area_inicial;      // mismo CC si no hay "final"
            $fecha_salida   = null;
            $fecha_regreso  = null;
            //$motivo         = 'POSVENTA MATERIALES';   // etiqueta estándar (o null)

            // Totales legacy (si tu tabla los exige): usamos totalMateriales
            $subtotal = 0.00;
            $iva      = 0.00;
            $total    = $totalMateriales; 

            // 7) Inserción "header" / solicitud principal
            $request_insert = $this->model->insertSolicitudPosventa(
                $codigoSolicitud,
                $usuarioid,
                $idjefedirecto,
                $idjefesuperior,
                $idcc_area_inicial,
                $idcc_area_final,
                $lugar_compra,
                $motivo,
                $descripcion,
                // $idbanco,
                // $titular,
                // $nocuenta,
                // $nocuentaclave,
                $fechacreacion,
                $total
            );

            $request_insert = $request_insert['idsolicitud'];

            // Se espera que $request_insert sea el ID insertado (numérico)
            if (!is_numeric($request_insert) || intval($request_insert) <= 0) {
                echo json_encode(['status' => false, 'msg' => 'No se pudo insertar la solicitud.'], JSON_UNESCAPED_UNICODE);
                return;
            }
            $idSolicitud = (int)$request_insert;

            // (Opcional) si quieres persistir los correos/lugar_compra en otra tabla/campos:
            // $this->model->updateCorreosYLugarCompra($idSolicitud, $email_jefe_directo, $email_jefe_directo_sup, $lugar_compra);

            // 8) Insertar DETALLE de materiales
$materiales = isset($data['materiales']) && is_array($data['materiales']) ? $data['materiales'] : [];
foreach ($materiales as $index => $m) {
    $cantidad           = $toFloat($m['cantidad'] ?? 1);
    $unidad             = $toStr($m['unidad'] ?? '');
    $descMat            = $toStr($m['descripcion'] ?? '');
    $precio_estimado    = $toFloat($m['precio_estimado'] ?? 0.00);
    $proveedor_sugerido = $toStr($m['proveedor_sugerido'] ?? '');
    $totalLinea         = $toFloat($m['total'] ?? ($cantidad * $precio_estimado));

    // Índice de fila (por si lo mandamos en el JSON)
    $idxFila = isset($m['row_index']) ? (int)$m['row_index'] : $index;

    // Nombre del input file que usamos en el JS: cotizacion_0, cotizacion_1, etc.
    $fileKey = 'cotizacion_' . $idxFila;

    $nombreArchivoCotizacion = null;

    if (isset($_FILES[$fileKey]) && isset($_FILES[$fileKey]['tmp_name']) && $_FILES[$fileKey]['tmp_name'] !== '') {
        // === Generar nombre aleatorio y mover archivo ===
        $codigoAleatorio   = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        $fechaHora         = date('Ymd_His');
        $extensionArchivo  = pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION);

        // Puedes ajustar el prefijo y la carpeta según tu gusto
        $nombreNuevoArchivo = 'cotizacion_posventa_' . $idSolicitud . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

        // Carpeta destino (ajusta si quieres otra ruta)
        $directorio = 'Assets/uploads/cotizaciones_posventa/'; 
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $rutaDestino = $directorio . $nombreNuevoArchivo;
        $tmpArchivo  = $_FILES[$fileKey]['tmp_name'];

        if (!move_uploaded_file($tmpArchivo, $rutaDestino)) {
            echo json_encode([
                "status" => false,
                "msg"    => "Error al mover el archivo de cotización para el material: " . $descMat
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Guarda solo el nombre o la ruta completa, como prefieras
        $nombreArchivoCotizacion = $nombreNuevoArchivo;
    }

    $this->model->insertSolicitudPosventaMaterial(
        $idSolicitud,
        $cantidad,
        $unidad,
        $descMat,
        $precio_estimado,
        $proveedor_sugerido,
        $totalLinea,
        $nombreArchivoCotizacion 
    );
}


            $emails = 'carlosbunti97@gmail.com,carloscc_1997@outlook.com';

            $url_recovery   = base_url() . '/posventa/solicitud/' . $request_insert;
            $correos_copias = 'carlos.cruz@ldrsolutions.com.mx';

            // base común para el template
            $mailBase = [
                'asunto'       => 'Solicitud de materiales (Posventa)',
                'codigoSolicitud' => $codigoSolicitud,
                'fecha'        => $fechacreacion,
                'url_recovery' => $url_recovery,
                'emailSolicitud'  => $usuariologin
            ];

            $results = [];
            // admite separadores , ; o espacios
            $toList = preg_split('/[;,]+/', $emails);
            foreach ($toList as $to) {
                $to = trim($to);
                if (!$to) continue;

                if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
                    $results[] = ['email' => $to, 'status' => false, 'error' => 'Email inválido'];
                    continue;
                }

                $data = $mailBase;
                $data['email'] = $to;

                // Llamada por destinatario
                $ok = sendMailLocalCron($data, 'mail_solicitud_posventa', $correos_copias);

                // Si tu helper devuelve true/false, guarda eso; si devuelve ErrorInfo en false, guárdalo
                $results[] = [
                    'email'  => $to,
                    'status' => ($ok === true),
                    'error'  => ($ok === true ? null : (is_string($ok) ? $ok : 'Fallo al enviar'))
                ];
            }

            // 9) Respuesta
            echo json_encode([
                'status'        => true,
                'msg'           => 'Solicitud registrada correctamente.',
                'id_solicitud'  => $idSolicitud,
                'fechacreacion' => $fechacreacion,
                'codigo'        => $codigoSolicitud,
                'echo'          => $data // útil para depurar
            ], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            echo json_encode([
                'status' => false,
                'msg'    => 'Excepción no controlada.',
                'error'  => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }


        public function setSolicitudPosventaUpdate()
    {



        try {

             $usuariologin = $_SESSION['userData']['email_usuario'];
            // 1) Leer payload
            $raw = isset($_POST['solicitud_materiales']) ? $_POST['solicitud_materiales'] : '';
            $arr = json_decode($raw, true);

            if (!is_array($arr) || empty($arr)) {
                echo json_encode(['status' => false, 'msg' => 'Payload vacío o inválido', 'raw' => $raw], JSON_UNESCAPED_UNICODE);
                return;
            }

            // Tu arreglo tiene UN solo objeto dentro
            $data = $arr[0];

            // 2) Helpers de saneo rápido
            $toInt = function ($v) {
                return (int)($v ?? 0);
            };
            $toStr = function ($v) {
                return trim((string)($v ?? ''));
            };
            $toFloat = function ($v) {
                if ($v === null || $v === '') return 0.0;
                $s = str_replace([',', '$', ' '], '', (string)$v);
                return (float)$s;
            };

            // 3) Campos del header (primer nivel)
            $usuarioid                 = $toInt($data['usuarioid'] ?? null);
            $idcc_area_inicial         = $toInt($data['idcc_area_inicial'] ?? null);
            // $idjefedirecto             = $toInt($data['idjefedirecto'] ?? null);
            // $idjefesuperior            = $toInt($data['idjefedirectosuperior'] ?? null);
            // $email_jefe_directo        = $toStr($data['email_jefe_directo'] ?? '');
            // $email_jefe_directo_sup    = $toStr($data['email_jefe_directo_superior'] ?? '');

            $idjefedirecto             = 282; //IDCOLABORADOR EVER 
            $idjefesuperior            = 95; //IDCOLABORADOR SERGIO
            $email_jefe_directo        = 'carlosbunti97@gmail.com';
            $email_jefe_directo_sup    = 'carloscc_1997@outlook.com';

            $idSolicitud               = $toInt($data['idviatico'] ?? null);
            $codigoSolicitud               = $toStr($data['codigo_solicitud'] ?? '');
            $descripcion               = $toStr($data['descripcion'] ?? '');
            $lugar_compra              = $toStr($data['lugar_compra'] ?? '');
            $motivo              = $toStr($data['motivo'] ?? '');
            $totalMateriales           = $toFloat($data['totalMateriales'] ?? 0);

            // 4) Fecha/hora CDMX
            date_default_timezone_set('America/Mexico_City');
            $fechacreacion = date('Y-m-d H:i:s');
            $total    = $totalMateriales; 
            $estado =2;

            // 7) Inserción "header" / solicitud principal
            $request_insert = $this->model->updateSolicitudPosventa(
                $idSolicitud,
                $lugar_compra,
                $motivo,
                $descripcion,
                $estado,
                $fechacreacion,
                $total
            );

            if ($request_insert == "ok") {
                $materiales = isset($data['materiales']) && is_array($data['materiales']) ? $data['materiales'] : [];
               foreach ($materiales as $index => $m) {
                    $idmaterial           = $toInt($m['idmaterial'] ?? 1);
                    $cantidad           = $toFloat($m['cantidad'] ?? 1);
                    $unidad             = $toStr($m['unidad'] ?? '');
                    $descMat            = $toStr($m['descripcion'] ?? '');
                    $precio_estimado    = $toFloat($m['precio_estimado'] ?? 0.00);
                    $proveedor_sugerido = $toStr($m['proveedor_sugerido'] ?? '');
                    $totalLinea         = $toFloat($m['total'] ?? ($cantidad * $precio_estimado));
                    $estatus           = $toInt($m['estatus'] ?? 1);
                    $estatusMandatorio="";
                    if($estatus==0){ 
                        $estatusMandatorio=0; 
                    }else{ 
                        $estatusMandatorio=1;
                    }


                        $idxFila = isset($m['row_index']) ? (int)$m['row_index'] : $index;

    // Nombre del input file que usamos en el JS: cotizacion_0, cotizacion_1, etc.
    $fileKey = 'cotizacion_' . $idxFila;

    $nombreArchivoCotizacion = null;

    if (isset($_FILES[$fileKey]) && isset($_FILES[$fileKey]['tmp_name']) && $_FILES[$fileKey]['tmp_name'] !== '') {
        // === Generar nombre aleatorio y mover archivo ===
        $codigoAleatorio   = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        $fechaHora         = date('Ymd_His');
        $extensionArchivo  = pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION);

        // Puedes ajustar el prefijo y la carpeta según tu gusto
        $nombreNuevoArchivo = 'cotizacion_posventa_' . $idSolicitud . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

        // Carpeta destino (ajusta si quieres otra ruta)
        $directorio = 'Assets/uploads/cotizaciones_posventa/'; 
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $rutaDestino = $directorio . $nombreNuevoArchivo;
        $tmpArchivo  = $_FILES[$fileKey]['tmp_name'];

        if (!move_uploaded_file($tmpArchivo, $rutaDestino)) {
            echo json_encode([
                "status" => false,
                "msg"    => "Error al mover el archivo de cotización para el material: " . $descMat
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        // Guarda solo el nombre o la ruta completa, como prefieras
        $nombreArchivoCotizacion = $nombreNuevoArchivo;
    }
                    





                    $this->model->updateSolicitudPosventaMaterial(
                    $idSolicitud,
                    $idmaterial,
                    $cantidad,
                    $unidad,
                    $descMat,
                    $precio_estimado,
                    $proveedor_sugerido,
                    $totalLinea,
                    $estatusMandatorio,
                    $nombreArchivoCotizacion,
                    $usuariologin
                );
                
                }


                ///////////////////////////////////////////
                
            $emails = 'carlosbunti97@gmail.com,carloscc_1997@outlook.com';

            $url_recovery   = base_url() . '/posventa/solicitud/' . $idSolicitud;
            $correos_copias = 'carlos.cruz@ldrsolutions.com.mx';

            // base común para el template
            $mailBase = [
                'asunto'       => 'Solicitud de materiales corregida (Posventa)', 
                'codigoSolicitud' => $codigoSolicitud,
                'fecha'        => $fechacreacion,
                'url_recovery' => $url_recovery,
                'emailSolicitud'  => $usuariologin
            ];

            $results = [];
            // admite separadores , ; o espacios
            $toList = preg_split('/[;,]+/', $emails);
            foreach ($toList as $to) {
                $to = trim($to);
                if (!$to) continue;

                if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
                    $results[] = ['email' => $to, 'status' => false, 'error' => 'Email inválido'];
                    continue;
                }

                $data = $mailBase;
                $data['email'] = $to;

                // Llamada por destinatario
                $ok = sendMailLocalCron($data, 'mail_solicitud_posventa', $correos_copias);

                // Si tu helper devuelve true/false, guarda eso; si devuelve ErrorInfo en false, guárdalo
                $results[] = [
                    'email'  => $to,
                    'status' => ($ok === true),
                    'error'  => ($ok === true ? null : (is_string($ok) ? $ok : 'Fallo al enviar'))
                ];
            }



                //////////////////////////////////////////



            } else {
            }

            // $request_insert = $request_insert['idsolicitud'];

            // Se espera que $request_insert sea el ID insertado (numérico)
            // if (!is_numeric($request_insert) || intval($request_insert) <= 0) {
            //     echo json_encode(['status' => false, 'msg' => 'No se pudo insertar la solicitud.'], JSON_UNESCAPED_UNICODE);
            //     return;
            // }
            // $idSolicitud = (int)$request_insert;

            // $materiales = isset($data['materiales']) && is_array($data['materiales']) ? $data['materiales'] : [];
            // foreach ($materiales as $m) {
            //     $cantidad           = $toFloat($m['cantidad'] ?? 1);
            //     $unidad             = $toStr($m['unidad'] ?? '');
            //     $descMat            = $toStr($m['descripcion'] ?? '');
            //     $precio_estimado    = $toFloat($m['precio_estimado'] ?? 0.00);
            //     $proveedor_sugerido = $toStr($m['proveedor_sugerido'] ?? '');
            //     $totalLinea         = $toFloat($m['total'] ?? ($cantidad * $precio_estimado));

            //     // SUGERENCIA DE FIRMA DE MODELO (ver más abajo)
            //     $this->model->insertSolicitudPosventaMaterial(
            //         $idSolicitud,
            //         $cantidad,
            //         $unidad,
            //         $descMat,
            //         $precio_estimado,
            //         $proveedor_sugerido,
            //         $totalLinea
            //     );
            // }

            // $emails = 'carlosbunti97@gmail.com,carloscc_1997@outlook.com';

            // $url_recovery   = base_url() . '/posventa/solicitud/' . $request_insert;
            // $correos_copias = 'carlos.cruz@ldrsolutions.com.mx';

            // // base común para el template
            // $mailBase = [
            //     'asunto'       => 'Solicitud de materiales (Posventa)',
            //     'codigoSolicitud' => $codigoSolicitud,
            //     'fecha'        => $fechacreacion,
            //     'url_recovery' => $url_recovery,
            //     'emailSolicitud'  => $usuariologin
            // ];

            // $results = [];
            // // admite separadores , ; o espacios
            // $toList = preg_split('/[;,]+/', $emails);
            // foreach ($toList as $to) {
            //     $to = trim($to);
            //     if (!$to) continue;

            //     if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            //         $results[] = ['email' => $to, 'status' => false, 'error' => 'Email inválido'];
            //         continue;
            //     }

            //     $data = $mailBase;
            //     $data['email'] = $to;

            //     // Llamada por destinatario
            //     $ok = sendMailLocalCron($data, 'mail_solicitud_posventa', $correos_copias);

            //     // Si tu helper devuelve true/false, guarda eso; si devuelve ErrorInfo en false, guárdalo
            //     $results[] = [
            //         'email'  => $to,
            //         'status' => ($ok === true),
            //         'error'  => ($ok === true ? null : (is_string($ok) ? $ok : 'Fallo al enviar'))
            //     ];
            // }




            // (Opcional) incluir $results en tu JSON de respuesta para depurar

            // 9) Respuesta
            echo json_encode([
                'status'        => true,
                'msg'           => 'Solicitud registrada correctamente.',
                'id_solicitud'  => $idSolicitud,
                'fechacreacion' => $fechacreacion,
                'codigo'        => $codigoSolicitud,
                // 'echo'          => $data // útil para depurar
            ], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            echo json_encode([
                'status' => false,
                'msg'    => 'Excepción no controlada.',
                'error'  => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }



    public function getSolicitudes()
    {

        $id_usuario = $_SESSION['userData']['id_usuario'];
        $arrData = $this->model->selectSolicitudesPosventa($id_usuario);

        for ($i = 0; $i < count($arrData); $i++) {
            $estadoViaticoNum = $arrData[$i]['estado'];

            $comprobanteRechazado = $arrData[$i]['comprobante_rechazado'];



            if ($estadoViaticoNum == 2) {
                $arrData[$i]['estado'] = '<span class="badge badge-warning">En revisión jefe directo</span>';
            } else if ($estadoViaticoNum == 4) {
                $arrData[$i]['estado'] = '<span class="badge badge-danger">Rechazada por Jefe Directo</span>';
            } else if ($estadoViaticoNum == 5) {
                $arrData[$i]['estado'] = '<span class="badge badge-success">Aprobado por Jefe Directo</span>';
            } else if ($estadoViaticoNum == 7) {
                $arrData[$i]['estado'] = '<span class="badge badge-danger">Rechazada por Jefe Superior</span>';
            } else if ($estadoViaticoNum == 8) {
                $arrData[$i]['estado'] = '<span class="badge badge-success">Aprobado por Director</span>';
            } else if ($estadoViaticoNum == 9) {
                $arrData[$i]['estado'] = '<span class="badge badge-success">Rechazada por Compras</span>';
            } else if ($estadoViaticoNum == 10) {
                $arrData[$i]['estado'] = '<span class="badge badge-success">Solicitud Finalizada</span>';
            }


            $btnViwSolicitud = '<a href="' . base_url() . '/posventa/solicitud/' . $arrData[$i]['idsolicitud'] . '" class="btn-action solicitud" title="Ver Solicitud">
  <i class="fa fa-file-text"></i> Solicitud
</a>';

        // Si el comprobante fue rechazado → cambiar ruta
        if ((int)$estadoViaticoNum === 8) {
            if ($comprobanteRechazado === 'SI') {
                $btnViwComprobantes = '<a href="' . base_url() . '/posventa/actualizarcomprobantes/' . $arrData[$i]['idsolicitud'] . '" class="btn-action solicitud" title="Actualizar Comprobantes">
                    <i class="fa fa-file-text"></i> Adjuntar Comprobantes
                </a>';
            } else {
                $btnViwComprobantes = '<a href="' . base_url() . '/posventa/solicitud/' . $arrData[$i]['idsolicitud'] . '" class="btn-action solicitud" title="Adjuntar Comprobantes">
                    <i class="fa fa-file-text"></i> Solicitud
                </a>';
            }

            $arrData[$i]['options'] = '<div class="d-flex flex-column flex-sm-row gap-1">' . $btnViwComprobantes . '</div>';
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
            header("Location:" . base_url() . '/');
        }
        $idpersona = $_SESSION['userData']['id_usuario'];
        $data['page_tag'] = "Solicitud - POSVENTA";
        $data['page_title'] = "SOLICITUD <small>POSVENTA</small>";
        $data['page_name'] = "solicitud";
        $data['page_functions_js'] = "functions_detalleposventa.js";
        $data['arrSolicitud'] = $this->model->selectSolicitudPosventa($idviatico);
        $data['arrFacturas'] = $this->model->selectSolicitudFacturas($idviatico);
        $this->views->getView($this, "solicitud", $data);
    }


    public function actualizarcomprobantes($idviatico)
    {
        if (!is_numeric($idviatico)) {
            header("Location:" . base_url() . '/');
        }
        $idpersona = $_SESSION['userData']['id_usuario'];
        $data['page_tag'] = "Solicitud - POSVENTA";
        $data['page_title'] = "SOLICITUD <small>POSVENTA</small>";
        $data['page_name'] = "solicitud";
        $data['page_functions_js'] = "functions_detalleposventa.js";
        $data['arrSolicitud'] = $this->model->selectSolicitudPosventa($idviatico);
        $data['arrFacturas'] = $this->model->selectSolicitudFacturas($idviatico);
        //dep($data['arrSolicitud']);
        $this->views->getView($this, "actualizarcomprobantes", $data);
    }






    //         public function evaluarMaterial()
    // {

    //     if ($_POST) {

    //         $intIdmaterial = intval($_POST['idmaterial']);
    //                     $intIdsolicitud = intval($_POST['idsolicitud']);
    //         $intEstado = intval($_POST['estado']);
    //          $strComentario = strClean($_POST['comentario']);

    //         $requestUpdate = $this->model->evaluarMaterial($intIdmaterial, $intEstado, $strComentario);
    //         if ($requestUpdate == 'ok') {
    //             $arrResponse = array('status' => true, 'msg' => 'Material calificado correctamente!');
    //         } else {
    //             $arrResponse = array('status' => false, 'msg' => 'Ocurrió un error al evaluar el Material.');
    //         }
    //         echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
    //     }

    // }


    public function evaluarMaterial()
    {
        $usuariologin = $_SESSION['userData']['email_usuario'];
        date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
        $fechaHora = date('Y-m-d H:i:s');
        header('Content-Type: application/json; charset=utf-8');
        if (function_exists('ob_get_level')) {
            while (ob_get_level()) {
                ob_end_clean();
            }
        }

        try {
            if ($_POST) {
                $intIdmaterial  = intval($_POST['idmaterial'] ?? 0);
                $intIdsolicitud = intval($_POST['idsolicitud'] ?? 0);
                $intEstado      = intval($_POST['estado'] ?? 0);
                $strComentario  = strClean($_POST['comentario'] ?? '');

                // 1) Actualiza el renglón
                $requestUpdate = $this->model->evaluarMaterial($intIdmaterial, $intEstado, $strComentario, $usuariologin);

                if ($requestUpdate == 'ok') {
                    $pendientes = $this->model->countPendientes($intIdsolicitud); // int
                    $completado = ($pendientes['c'] == 0);
                    $notificado = false;
                    $legend     = null;

                    if ($completado) {

                            
                            $datos = $this->model->getDatosCorreoSolicitud($intIdsolicitud);
                            $codigoSolicitudInsertado = $datos['codigo_solicitud'] ?? '';
                            $url_recovery_posventa    = base_url() . '/posventa/solicitud/' . $intIdsolicitud;
                            $correos_copias           = 'carlos.cruz@ldrsolutions.com.mx';

                        //VERIFICAR SI ES QUE EXISTE ALGUNA FACTURA RECHAZADA

                        $verificarRechazada = $this->model->verificarRechazadas($intIdsolicitud);

                        if ($verificarRechazada == 'rechazada') {
                            //TENEMOS QUE RECHAZAR ESTA SOLICITUD AL SOLICTNATE 

                            $estado = 4;
                            //ACTUALIZAMOS A 5 PARA AVANZAR LA SOLICITUD
                             $this->model->updateEstadoSolicitud($intIdsolicitud, $usuariologin, $fechaHora, $estado);


                            if (!empty($datos)) {
                            // Normaliza y valida el correo entrante
                            $rawEmail      = trim($datos['emailSolicitante'] ?? '');
                            $emailSolicitante  = (filter_var($rawEmail, FILTER_VALIDATE_EMAIL))
                                ? $rawEmail
                                : 'carloscc_1997@outlook.com';

                        $msgRechazada = "Le informamos que su <strong>solicitud de materiales Posventa</strong> ha sido <strong>rechazada</strong> durante el proceso de revisión por parte de su jefe directo. Le sugerimos revisar los comentarios proporcionados para realizar las correcciones necesarias.";

                            // Datos para la plantilla
                            $dataSolicitante = array(
                                'email'        => $emailSolicitante,
                                'emailSolicitante' => $usuariologin,
                                'asunto'       => 'Solicitud de materiales rechazada (Posventa)',
                                'codigoSolicitud'   => $codigoSolicitudInsertado,
                                'url_recovery' => $url_recovery_posventa,
                                'emailAprobo' => $usuariologin,
                                'fechaHora' =>  $fechaHora,
                                'estatus' => 'Rechazada',
                                'respuesta' => $msgRechazada
                            );
 

                            // Envío
                            try {
                                sendMailLocalV2($dataSolicitante, 'email_solicitante_posventa_jdirecto', $correos_copias);
                                $notificado = true;
                                $legend = 'Se ha notificado al solicitante para que realice las correcciones correspondientes en los materiales rechazados.';

                            } catch (\Throwable $e) {
                                $notificado = false;
                                $legend = 'Se evaluaron todos los materiales, pero no se pudo enviar el correo.';
                                // error_log($e->getMessage());
                            }
                        } else {
                            $legend = 'La gestión ha sido completada y se ha notificado al solicitante sobre el resultado correspondiente.';
                        }



                        } else {
                            $estado = 5;
                            //ACTUALIZAMOS A 5 PARA AVANZAR LA SOLICITUD
                             $this->model->updateEstadoSolicitud($intIdsolicitud, $usuariologin, $fechaHora, $estado);
                            // APROVAMOS Y MANDAMOS AL DIRECTOR DE ÁREA (SERGIO )
                            $msgAprobada = "Le informamos que su <strong>solicitud de materiales del área Posventa</strong> ha sido <strong>revisada por su jefe directo</strong> y se ha <strong>remitido al director correspondiente</strong> para continuar con el proceso de gestión.";

                        
                        if (!empty($datos)) {
                            // Normaliza y valida el correo entrante
                            $rawEmail      = trim($datos['emailSolicitante'] ?? '');
                            $emailSolicitante  = (filter_var($rawEmail, FILTER_VALIDATE_EMAIL))
                                ? $rawEmail
                                : 'carloscc_1997@outlook.com';

                            // Datos para la plantilla
                            $dataSolicitante = array(
                                'email'        => $emailSolicitante,
                                'emailSolicitante' => $usuariologin,
                                'asunto'       => 'Solicitud de materiales aprobada (Posventa)',
                                'codigoSolicitud'   => $codigoSolicitudInsertado,
                                'url_recovery' => $url_recovery_posventa,
                                'emailAprobo' => $usuariologin,
                                'fechaHora' =>  $fechaHora,
                                'respuesta' => $msgAprobada,
                                'estatus' => 'Aprobada'
                            );
 

                            //CORREO DE SERGIO CHAVARRÍA
                            $emailDirector ="carlosbunti97@gmail.com";
                                $dataSolicitanteDirector = array(
                                'email'        => $emailDirector,
                                'emailAutorizo' => $usuariologin,
                                'asunto'       => 'Solicitud de materiales (Posventa)',
                                'codigoSolicitud'   => $codigoSolicitudInsertado,
                                'url_recovery' => $url_recovery_posventa,
                                'emailAprobo' => $usuariologin,
                                'fechaHora' =>  $fechaHora,
                                'emailSolicitante' => $emailSolicitante,
                          
                                
                                
                            );

                            // Envío
                            try {
                                sendMailLocalV2($dataSolicitante, 'email_solicitante_posventa_jdirecto', $correos_copias);
                                $notificado = true;
                                $legend = 'La gestión ha sido completada y se ha notificado al solicitante sobre el resultado correspondiente.';

                                      //NOTIFICAMOS A SEGIO QUE TIENE UNS SOLICITUD PENDIENTE POR APROBAR 
                                    sendMailLocalV2($dataSolicitanteDirector , 'email_solicitante_posventa_director', $correos_copias);
                            } catch (\Throwable $e) {
                                $notificado = false;
                                $legend = 'Se evaluaron todos los materiales, pero no se pudo enviar el correo.';
                                // error_log($e->getMessage());
                            }
                        } else {
                            $legend = 'La gestión ha sido completada y se ha notificado al solicitante sobre el resultado correspondiente.';
                        }

                        }

                    }

                    $arrResponse = [
                        'status'       => true,
                        'msg'          => 'Material calificado correctamente!',
                        'id_solicitud' => $intIdsolicitud,
                        'pendientes'   => $pendientes,
                        'completado'   => $completado,
                        'notificado'   => $notificado,
                        'legend'       => $legend
                    ];
                } else {
                    $arrResponse = ['status' => false, 'msg' => 'Ocurrió un error al evaluar el Material.'];
                }

                echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            } else {
                http_response_code(405);
                echo json_encode(['status' => false, 'msg' => 'Método no permitido'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'msg' => 'Excepción: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            exit;
        }
    }





    public function evaluarMaterialDirector()
    {
        $usuariologin = $_SESSION['userData']['email_usuario'];
        date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
        $fechaHora = date('Y-m-d H:i:s');
        header('Content-Type: application/json; charset=utf-8');
        if (function_exists('ob_get_level')) {
            while (ob_get_level()) {
                ob_end_clean();
            }
        }

        try {
            if ($_POST) {
                $intIdmaterial  = intval($_POST['idmaterial'] ?? 0);
                $intIdsolicitud = intval($_POST['idsolicitud'] ?? 0);
                $intEstado      = intval($_POST['estado'] ?? 0);
                $strComentario  = strClean($_POST['comentario'] ?? '');

                // 1) Actualiza el renglón
                $requestUpdate = $this->model->evaluarMaterialDirector($intIdmaterial, $intEstado, $strComentario, $usuariologin);

                if ($requestUpdate == 'ok') {

                    // 2) Verifica pendientes en ESA solicitud
$pendientesRow = $this->model->countPendientesDirector($intIdsolicitud);
// Si tu método regresa un array tipo ['c' => 3]
$pendientes = (int)($pendientesRow['c'] ?? 0);
$completado = ($pendientes === 0);

                    // 3) Si ya no hay pendientes, arma y envía el correo
                    $notificado = false;
                    $legend     = null;

                    if ($completado) {


                        $datos = $this->model->getDatosCorreoSolicitud($intIdsolicitud);
                        $codigoSolicitudInsertado = $datos['codigo_solicitud'] ?? '';
                        $url_recovery_posventa    = base_url() . '/posventa/solicitud/' . $intIdsolicitud;
                        $correos_copias           = 'carlos.cruz@ldrsolutions.com.mx';

                        //ACTUALIZAMOS LA SOLICITUD A ESTATUS 8 COMO FINALIZADA POR PARTE DE GERENTE U DIRECTOR

                        // $update = $this->model->updateEstadoSolicitudDirector($intIdsolicitud, $usuariologin, $fechaHora); 

                        $verificarRechazada = $this->model->verificarRechazadasDirector($intIdsolicitud);

                        if ($verificarRechazada == 'rechazada') {

                            $estado = 7;
                            //ACTUALIZAMOS A 5 PARA AVANZAR LA SOLICITUD
                            $this->model->updateEstadoSolicitudDirector($intIdsolicitud, $usuariologin, $fechaHora, $estado);


                            if (!empty($datos)) {
                                // Normaliza y valida el correo entrante
                                $rawEmail      = trim($datos['emailSolicitante'] ?? '');
                                $emailSolicitante  = (filter_var($rawEmail, FILTER_VALIDATE_EMAIL))
                                    ? $rawEmail
                                    : 'carloscc_1997@outlook.com';

                                $msgRechazada = "Le informamos que su <strong>solicitud de materiales Posventa</strong> ha sido <strong>rechazada</strong> durante el proceso de revisión por parte del director. Le sugerimos revisar los comentarios proporcionados para realizar las correcciones necesarias.";

                                // Datos para la plantilla
                                $dataSolicitante = array(
                                    'email'        => $emailSolicitante,
                                    // 'emailSolicitante' => $usuariologin,
                                    'asunto' => 'Solicitud rechazada por director (Posventa)',
                                    'codigoSolicitud'   => $codigoSolicitudInsertado,
                                    'url_recovery' => $url_recovery_posventa,
                                    'emailAprobo' => $usuariologin,
                                    'fechaHora' =>  $fechaHora,
                                    'estatus' => 'Rechazada',
                                    'respuesta' => $msgRechazada
                                );


                                // Envío
                                try {
                                    sendMailLocalV2($dataSolicitante, 'email_solicitante_posventa_jdirecto', $correos_copias);
                                    $notificado = true;
                                    $legend = 'Se ha notificado al solicitante para que realice las correcciones correspondientes en los materiales rechazados.';
                                } catch (\Throwable $e) {
                                    $notificado = false;
                                    $legend = 'Se evaluaron todos los materiales, pero no se pudo enviar el correo.';
                                    // error_log($e->getMessage());
                                }
                            } else {
                                $legend = 'La gestión ha sido completada y se ha notificado al solicitante sobre el resultado correspondiente.';
                            }
                        } else {


                            $estado = 8;
                            //ACTUALIZAMOS A 5 PARA AVANZAR LA SOLICITUD
                            $this->model->updateEstadoSolicitudDirector($intIdsolicitud, $usuariologin, $fechaHora, $estado);
                            // APROVAMOS Y MANDAMOS AL DIRECTOR DE ÁREA (SERGIO )
                            $msgAprobada = "Le informamos que su <strong>solicitud de materiales del área Posventa</strong> ha sido <strong>aprobada por el director</strong>. 
                        Le recordamos <strong>adjuntar los comprobantes correspondientes</strong> (facturas o tickets) relacionados con esta solicitud para completar el proceso.";


                            if (!empty($datos)) {
                                // Normaliza y valida el correo entrante
                                $rawEmail      = trim($datos['emailSolicitante'] ?? '');
                                $emailSolicitante  = (filter_var($rawEmail, FILTER_VALIDATE_EMAIL))
                                    ? $rawEmail
                                    : 'carloscc_1997@outlook.com';

                                // Datos para la plantilla
                                $dataSolicitante = array(
                                    'email'        => $emailSolicitante,
                                    'emailSolicitante' => $usuariologin,
                                    'asunto'       => 'Solicitud de materiales aprobada (Posventa)',
                                    'codigoSolicitud'   => $codigoSolicitudInsertado,
                                    'url_recovery' => $url_recovery_posventa,
                                    'emailAprobo' => $usuariologin,
                                    'fechaHora' =>  $fechaHora,
                                    'respuesta' => $msgAprobada,
                                    'estatus' => 'Aprobada'
                                );

                                try {
                                    sendMailLocalV2($dataSolicitante, 'email_solicitante_posventa_jdirecto', $correos_copias);
                                    $notificado = true;
                                    $legend = 'La gestión ha sido completada y se ha notificado al solicitante sobre el resultado correspondiente.';

                                } catch (\Throwable $e) {
                                    $notificado = false;
                                    $legend = 'Se evaluaron todos los materiales, pero no se pudo enviar el correo.';
                                    // error_log($e->getMessage());
                                }
                            } else {
                                $legend = 'La gestión ha sido completada y se ha notificado al solicitante sobre el resultado correspondiente.';
                            }
                        }
                    }

$arrResponse = [
    'status'       => true,
    'msg'          => 'Material calificado correctamente!',
    'id_solicitud' => $intIdsolicitud,
    'pendientes'   => $pendientes,
    'completado'   => $completado, // boolean puro
    'notificado'   => $notificado,
    'legend'       => $legend
];
                } else {
                    $arrResponse = ['status' => false, 'msg' => 'Ocurrió un error al evaluar el Material.'];
                }

                echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            } else {
                http_response_code(405);
                echo json_encode(['status' => false, 'msg' => 'Método no permitido'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'msg' => 'Excepción: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            exit;
        }
    }






    public function evaluarFactura()
    {


        $usuariologin = $_SESSION['userData']['email_usuario'];
        date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
        $fechaHora = date('Y-m-d H:i:s');
        header('Content-Type: application/json; charset=utf-8');
        if (function_exists('ob_get_level')) {
            while (ob_get_level()) {
                ob_end_clean();
            }
        }

        try {
            if ($_POST) {
                $intIdfactura  = intval($_POST['idfactura'] ?? 0);
                $intIdsolicitud = intval($_POST['idsolicitud'] ?? 0);
                $intEstado      = intval($_POST['estado'] ?? 0);
                $strComentario  = strClean($_POST['comentario'] ?? '');
                $strcodigoSolicitud  = strClean($_POST['codigoSolicitud'] ?? '');
                $strsolicitar_reenvio  = strClean($_POST['solicitar_reenvio'] ?? '');
                $emailSolicitante  = strClean($_POST['emailSolicitante'] ?? '');

                $adjunto_facturas = "NO";


                if ($strsolicitar_reenvio == "1") {
                    $intEstado = 4;
                }


                // 1) Actualiza el renglón
                $requestUpdate = $this->model->evaluarFactura($intIdfactura, $intEstado, $strComentario, $intIdsolicitud, $usuariologin);

                $this->model->updateEstadoComprasSolicitud($intIdsolicitud, $usuariologin, $fechaHora);

                if ($requestUpdate == 'ok') {

                    $arrResponse = ['status' => true, 'msg' => 'Información guardada correctamente.'];

                    if ($strsolicitar_reenvio == "1") {


                        $this->model->updateAdjuntoFacturas($intIdsolicitud, $adjunto_facturas);


                        $url_recovery_posventa    = base_url() . '/posventa/actualizarcomprobantes/' . $intIdsolicitud;
                        $correos_copias           = 'carlos.cruz@ldrsolutions.com.mx';

                        $usuariologin = $_SESSION['userData']['email_usuario'];

                        // Datos para la plantilla
                        $dataSolicitante = array(
                            'email'        => $emailSolicitante,
                            'emailSolicitante' => $usuariologin,
                            'asunto'       => 'Revisión de comprobantes POSVENTA',
                            'url_recovery' => $url_recovery_posventa,
                            'codigoSolicitud' => $strcodigoSolicitud,
                            'fechaHora' => $fechaHora
                        );
                        sendMailLocalV2($dataSolicitante, 'email_comprobantesupdate_posventa', $correos_copias);
                    }
                } else {
                    $arrResponse = ['status' => false, 'msg' => 'Ocurrió un error al evaluar el Material.'];
                }

                echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            } else {
                http_response_code(405);
                echo json_encode(['status' => false, 'msg' => 'Método no permitido'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'msg' => 'Excepción: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            exit;
        }
    }



    public function conceptosListar()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            // 1) Validación básica
            $idsolicitud = isset($_POST['idsolicitud']) ? (int)$_POST['idsolicitud'] : 0;
            if ($idsolicitud <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'idsolicitud requerido']);
                return;
            }

            // 2) Trae datos
            $arr = $this->model->selectSolicitudPosventaAprobados($idsolicitud);
            $materiales = $arr['materiales'] ?? [];

            // 3) Normaliza tipos para el JS (números como números, strings como strings)
            $data = array_map(function ($m) {
                return [
                    'idmaterial'     => (int)($m['idmaterial'] ?? 0),
                    'id_solicitud'   => (int)($m['id_solicitud'] ?? 0),
                    'cantidad'       => (float)($m['cantidad'] ?? 0),
                    'unidad'         => (string)($m['unidad'] ?? ''),
                    'descripcion'    => (string)($m['descripcion'] ?? ''),
                    'precioestimado' => (float)($m['precioestimado'] ?? 0),
                    'proveedor'      => (string)($m['proveedor'] ?? ''),
                    'total'          => (float)($m['total'] ?? 0),
                    'comentario'     => (string)($m['comentario'] ?? ''),
                    'estatus'        => (int)($m['estatus'] ?? 0),
                    'agrego_detalle'        => (string)($m['agrego_detalle'] ?? 0),
                    'estatus_director'        => (int)($m['estatus_director'] ?? 0),
                     'comentario_director'        => (string)($m['comentario_director'] ?? 0),
                ];
            }, $materiales);

            echo json_encode([
                'success' => true,
                'data'    => $data,
                'count'   => count($data),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener conceptos',
                'error'   => $e->getMessage(),
            ]);
        }
    }



    public function conceptosListarUpdate()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            // 1) Validación básica
            $idsolicitud = isset($_POST['idsolicitud']) ? (int)$_POST['idsolicitud'] : 0;
            if ($idsolicitud <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'idsolicitud requerido']);
                return;
            }

            // 2) Trae datos
            $arr = $this->model->selectSolicitudFacturasRechazadas($idsolicitud);
            $materiales = $arr['facturas'] ?? [];

            // 3) Normaliza tipos para el JS (números como números, strings como strings)
            $data = array_map(function ($m) {
                return [
                    'idmaterial'     => (int)($m['idmaterial'] ?? 0),
                    'id_solicitud'   => (int)($m['id_solicitud'] ?? 0),
                    'cantidad'       => (float)($m['cantidad'] ?? 0),
                    'unidad'         => (string)($m['unidad'] ?? ''),
                    'descripcion'    => (string)($m['descripcion'] ?? ''),
                    'precioestimado' => (float)($m['precioestimado'] ?? 0),
                    'proveedor'      => (string)($m['proveedor'] ?? ''),
                    'total'          => (float)($m['total'] ?? 0),
                    'comentario'     => (string)($m['comentario'] ?? ''),
                    'comentarios'     => (string)($m['comentarios'] ?? ''),
                    'estatus'        => (int)($m['estatus'] ?? 0),
                    'decripcion_material' => (string)($m['decripcion_material'] ?? '')

                ];
            }, $materiales);

            echo json_encode([
                'success' => true,
                'data'    => $data,
                'count'   => count($data),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener conceptos',
                'error'   => $e->getMessage(),
            ]);
        }
    }


public function getMaterialesRechazados()
{
    header('Content-Type: application/json; charset=utf-8');

    try {
        // 1) Validación básica
        $idsolicitud = isset($_POST['idsolicitud']) ? (int)$_POST['idsolicitud'] : 0;
        if ($idsolicitud <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'idsolicitud requerido']);
            return;
        }

        // 2) Trae datos (solicitud + materiales)
        $arr = $this->model->selectSolicitudMaterialesRechazados($idsolicitud);

        $solicitud  = $arr['solicitud']  ?? null;
        $materiales = $arr['materiales'] ?? [];

        $estado = 0; // valor por defecto

        // (Opcional) Normalizar solicitud
        $solicitudData = null;
        if (!empty($solicitud)) {
            $nombreCompleto = trim(
                ($solicitud['nombre_1'] ?? '') . ' ' .
                ($solicitud['nombre_2'] ?? '') . ' ' .
                ($solicitud['apellido_paterno'] ?? '') . ' ' .
                ($solicitud['apellido_materno'] ?? '')
            );
            $estado = (int)($solicitud['estado'] ?? 0);
    

            $solicitudData = [
                'idsolicitud'    => (int)($solicitud['idsolicitud'] ?? 0),
                'codigo'         => (string)($solicitud['codigo'] ?? ($solicitud['codigo_solicitud'] ?? '')),
                'correo'         => (string)($solicitud['correo'] ?? ''),
                'nombre_1'       => (string)($solicitud['nombre_1'] ?? ''),
                'nombre_2'       => (string)($solicitud['nombre_2'] ?? ''),
                'apellido_paterno'  => (string)($solicitud['apellido_paterno'] ?? ''),
                'apellido_materno'  => (string)($solicitud['apellido_materno'] ?? ''),
                'motivo'  => (string)($solicitud['motivo'] ?? ''),
                'descripcion'  => $solicitud['descripcion'] ?? '',
                'lugar_compra'  => (string)($solicitud['lugar_compra'] ?? ''),
                'nombre_completo'   => $nombreCompleto,
                // aquí puedes agregar más campos de sp.* si los necesitas
            ];

            // if($estado==4){ //MOSTRAR EL COMENTARIO DE JEFE DIRECTO

            // }else if($estado==7){ //MOSTRAR EL COMENTARIO DE DIRECTOR

            // }
        }

$comentarioField = ($estado == 7) ? 'comentario_director' : 'comentario';
        // 3) Normaliza tipos para el JS (materiales)
       $data = array_map(function ($m) use ($comentarioField) {
            
       
            return [
                'idmaterial'          => (int)($m['idmaterial'] ?? 0),
                'id_solicitud'        => (int)($m['id_solicitud'] ?? 0),
                'cantidad'            => (float)($m['cantidad'] ?? 0),
                'unidad'              => (string)($m['unidad'] ?? ''),
                'descripcion'         => (string)($m['descripcion'] ?? ''),
                'precioestimado'      => (float)($m['precioestimado'] ?? 0),
                'proveedor'           => (string)($m['proveedor'] ?? ''),
                'total'               => (float)($m['total'] ?? 0),
                 'comentario'          => (string)($m[$comentarioField] ?? ''),
                'comentarios'         => (string)($m['comentarios'] ?? ''),
                'comentario_director'         => (string)($m['comentario_director'] ?? ''),
                'estatus'             => (int)($m['estatus'] ?? 0),
                'decripcion_material' => (string)($m['decripcion_material'] ?? ''),
            ];
        }, $materiales);



        // 4) Respuesta JSON con solicitud + materiales
        echo json_encode([
            'success'   => true,
            'solicitud' => $solicitudData, // o $solicitud si no quieres normalizar
            'data'      => $data,
            'count'     => count($data),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    } catch (\Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener conceptos',
            'error'   => $e->getMessage(),
        ]);
    }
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

    public function guardarComprobantesSS()
    {
        // ===== 1) Validación mínima del FormData =====
        if (empty($_POST) && empty($_FILES)) {
            echo json_encode(['success' => false, 'message' => 'No se recibió información'], JSON_UNESCAPED_UNICODE);
            die();
        }

        // Desde el front mandamos el JSON en FormData como 'payload'
        $payloadJson = $_POST['payload'] ?? '';
        $payload = json_decode($payloadJson, true);

        if (!$payload || !is_array($payload)) {
            echo json_encode(['success' => false, 'message' => 'Payload inválido'], JSON_UNESCAPED_UNICODE);
            die();
        }



        // ===== 2) Datos del payload (exacto al contrato del front) =====
        $idsolicitud = $payload['idsolicitud'] ?? '';
        $subtotal    = (float)($payload['subtotal'] ?? 0);
        $iva         = (float)($payload['iva'] ?? 0);
        $total       = (float)($payload['total'] ?? 0);
        $facturas    = $payload['facturas'] ?? [];



        // if ($idsolicitud === '' || !is_array($facturas)) {
        //     echo json_encode(['success' => false, 'message' => 'Faltan datos (idsolicitud o facturas)'], JSON_UNESCAPED_UNICODE);
        //     die();
        // }

        // ===== 3) Preparar carpetas destino =====
        $baseFolder = FCPATH . 'Assets/uploads/posventa/' . preg_replace('/\W+/', '_', $idsolicitud) . '/';
        $dirXml  = $baseFolder . 'xml/';
        $dirPdf  = $baseFolder . 'pdf/';

        if (!is_dir($dirXml)) @mkdir($dirXml, 0775, true);
        if (!is_dir($dirPdf)) @mkdir($dirPdf, 0775, true);

        // Helper para nombre seguro
        $safeName = function (string $name) {
            $name = preg_replace('/[^\w\.-]+/u', '_', $name);
            return trim($name, '_');
        };

        // ===== 4) Guardar encabezado/totales (si procede) =====
        // Si tu modelo actualiza los totales de la solicitud existente:
        // if (method_exists($this->model, 'posventaGuardarTotales')) {
        //     $this->model->posventaGuardarTotales($idsolicitud, $subtotal, $iva, $total);
        // }

        // ===== 5) Iterar facturas del payload y alinear con $_FILES =====
        // Desde el front, los archivos van como:
        // facturas[i][pdf] y opcionalmente facturas[i][xml]
        $files = $_FILES['facturas'] ?? null;

        // Estructura de retorno para diagnosticar lo movido
        $moved = [];

        foreach ($facturas as $i => $f) {
            // Campos esperados en cada factura
            $tipo   = $f['tipo'] ?? ''; // "ticket" o "xml"
            $idc    = $f['idconcepto'] ?? 12;
            $uuid   = $f['uuid'] ?? '';
            $folio  = $f['folio_factura'] ?? '';
            $fcomp  = $f['fecha_comprobante'] ?? '';
            $ftotal = (float)($f['total'] ?? 0.00);
            $fsub   = (float)($f['subtotal'] ?? 0.00);
            $fiva   = (float)($f['iva'] ?? 0.00);
            $desc   = $f['descripcion'] ?? '';
            $rfc    = $f['rfc_proveedor'] ?? '';
            $prov   = $f['proveedor'] ?? '';
            $trel   = $f['tiporelacion'] ?? '';
            $cfdirel = $f['cfdirelacionado'] ?? '';
            $lugar  = $f['lugarexpedicion'] ?? '';

            // Rutas resultantes (si se suben)
            $savedXml = '';
            $savedPdf = '';

            // === 5.1) Mover PDF/Ticket si existe ===
            if (!empty($files['name'][$i]['pdf']) && !empty($files['tmp_name'][$i]['pdf'])) {
                $origName = $safeName($files['name'][$i]['pdf']);
                $ext = pathinfo($origName, PATHINFO_EXTENSION);
                // prefijo por índice y timestamp para evitar colisiones
                $finalName = 'pdf_' . $i . '_' . date('Ymd_His') . '.' . strtolower($ext);
                $dest = $dirPdf . $finalName;

                if (!move_uploaded_file($files['tmp_name'][$i]['pdf'], $dest)) {
                    echo json_encode(['success' => false, 'message' => "Error al mover el PDF/ticket de la fila {$i}"], JSON_UNESCAPED_UNICODE);
                    die();
                }
                // Ruta relativa para BD
                $savedPdf = 'Assets/uploads/posventa/' . preg_replace('/\W+/', '_', $idsolicitud) . '/pdf/' . $finalName;
            }

            // === 5.2) Mover XML si existe y si la factura es de tipo XML ===
            if ($tipo === 'xml' && !empty($files['name'][$i]['xml']) && !empty($files['tmp_name'][$i]['xml'])) {
                $origName = $safeName($files['name'][$i]['xml']);
                $ext = pathinfo($origName, PATHINFO_EXTENSION);
                $finalName = 'xml_' . $i . '_' . date('Ymd_His') . '.' . strtolower($ext);
                $dest = $dirXml . $finalName;

                if (!move_uploaded_file($files['tmp_name'][$i]['xml'], $dest)) {
                    echo json_encode(['success' => false, 'message' => "Error al mover el XML de la fila {$i}"], JSON_UNESCAPED_UNICODE);
                    die();
                }
                $savedXml = 'Assets/uploads/posventa/' . preg_replace('/\W+/', '_', $idsolicitud) . '/xml/' . $finalName;
            }

            $idconcepto = 12;

            // Guarda detalle en BD
            // if (method_exists($this->model, 'posventaInsertDetalle')) {
            $this->model->posventaInsertDetalle([
                'idsolicitud'       => $idsolicitud,
                'idconcepto'        => $idconcepto,
                'tipo'              => $tipo,           // 'ticket' | 'xml'
                'uuid'              => $uuid,
                'folio_factura'     => $folio,
                'fecha_comprobante' => $fcomp,
                'descripcion'       => $desc,
                'proveedor'         => $prov,
                'rfc_proveedor'     => $rfc,
                'tiporelacion'      => $trel,
                'cfdirelacionado'   => $cfdirel,
                'lugarexpedicion'   => $lugar,
                'subtotal'          => $fsub,
                'iva'               => $fiva,
                'total'             => $ftotal,
                'ruta_xml'          => $savedXml,       // vacío si ticket
                'ruta_pdf'          => $savedPdf        // foto o pdf
            ]);
            // }

            // $moved[] = [
            //     'i'        => $i,
            //     'tipo'     => $tipo,
            //     'xml'      => $savedXml,
            //     'pdf'      => $savedPdf,
            //     'idconcepto' => $idc,
            //     'total'    => $ftotal
            // ];
        }

        // (Opcional) Enviar correo / notificación aquí…

        echo json_encode([
            'success' => true,
            'message' => 'Comprobantes guardados correctamente',
            'idsolicitud' => $idsolicitud,
            'totales' => ['subtotal' => $subtotal, 'iva' => $iva, 'total' => $total],
            'moved' => $moved
        ], JSON_UNESCAPED_UNICODE);
        die();
    }











    public function guardarComprobantes()
    {



        date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
        $fechaHoraCorreo = date('Y-m-d H:i:s');


        header('Content-Type: application/json; charset=utf-8');

        // ===== 1) Validación mínima =====
        if (empty($_POST) && empty($_FILES)) {
            echo json_encode(['success' => false, 'message' => 'No se recibió información']);
            return;
        }

        // ===== 2) Leer payload desde FormData =====
        // DEL FRONT: fd.append('payload', JSON.stringify(payload));
        $payload = null;
        if (!empty($_POST['payload'])) {
            $payload = json_decode($_POST['payload'], true);
        } elseif (!empty($_FILES['payload']['tmp_name'])) {
            // fallback si lo mandaron como Blob por error
            $raw = file_get_contents($_FILES['payload']['tmp_name']);
            $payload = json_decode($raw, true);
        }

        if (!$payload || !is_array($payload)) {
            echo json_encode(['success' => false, 'message' => 'Payload inválido']);
            return;
        }

        $codigoSolicitud = $_POST['codigo_solicitud'];

        // ===== 3) Datos del payload =====
        $idsolicitud = $payload['idsolicitud'] ?? '';
        $subtotal    = (float)($payload['subtotal'] ?? 0);
        $iva         = (float)($payload['iva'] ?? 0);
        $total       = (float)($payload['total'] ?? 0);
        $facturas    = $payload['facturas'] ?? [];

        if ($idsolicitud === '' || !is_array($facturas)) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos (idsolicitud o facturas)']);
            return;
        }

        // ===== 4) Carpeta de destino ÚNICA (relativa, como tu ejemplo) =====
        $uploadDirRel = 'Assets/uploads/posventa/'; // <— misma para PDF y XML
        if (!is_dir($uploadDirRel)) {
            @mkdir($uploadDirRel, 0775, true);
        }
        if (!is_dir($uploadDirRel) || !is_writable($uploadDirRel)) {
            echo json_encode([
                'success' => false,
                'message' => 'Carpeta de destino no escribible',
                'debug'   => ['folder' => $uploadDirRel]
            ]);
            return;
        }

        // Normaliza nombres de archivo
        $safeName = function (string $name) {
            $name = preg_replace('/[^\w\.-]+/u', '_', $name);
            return trim($name, '_');
        };

        // (Opcional) guardar totales en encabezado si aplica a tu modelo
        // if (method_exists($this->model, 'posventaGuardarTotales')) {
        $this->model->actualizarsolicitudInicial($idsolicitud, $subtotal, $iva, $total, $fechaHoraCorreo);
        // }

        // Archivos vienen como facturas[i][pdf] y facturas[i][xml]
        $files = $_FILES['facturas'] ?? null;

        $moved   = [];
        $errores = [];
        $fechaHora = date('Ymd_His');

        foreach ($facturas as $i => $f) {
            $tipo    = $f['tipo'] ?? ''; // 'ticket' | 'xml'
            $idc     = $f['idconcepto'] ?? ''; // úsalo tal cual te llega (si tu BD requiere INT, castea)
            $uuid    = $f['uuid'] ?? '';
            $folio   = $f['folio_factura'] ?? '';
            $fcomp   = $f['fecha_comprobante'] ?? '';
            $ftotal  = (float)($f['total'] ?? 0);
            $fsub    = (float)($f['subtotal'] ?? 0);
            $fiva    = (float)($f['iva'] ?? 0);
            $desc    = $f['descripcion'] ?? '';
            $rfc     = $f['rfc_proveedor'] ?? '';
            $prov    = $f['proveedor'] ?? '';
            $trel    = $f['tiporelacion'] ?? '';
            $cfdirel = $f['cfdirelacionado'] ?? '';
            $lugar   = $f['lugarexpedicion'] ?? '';

            // Si tu BD exige INT para idconcepto, castea aquí:
            // $idc = is_numeric($idc) ? (int)$idc : null;

            $savedXml = '';
            $savedPdf = '';

            // === PDF / FOTO (ticket o PDF normal) ===
            if (!empty($files['name'][$i]['pdf']) && !empty($files['tmp_name'][$i]['pdf'])) {
                $rand      = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $origName  = $safeName($files['name'][$i]['pdf']);
                $ext       = pathinfo($origName, PATHINFO_EXTENSION);
                $nombrePDF = "PDF_{$idsolicitud}_{$fechaHora}_{$rand}." . strtolower($ext);
                $rutaPDF   = $uploadDirRel . $nombrePDF; // relativa para guardar y mover

                if (!@move_uploaded_file($files['tmp_name'][$i]['pdf'], $rutaPDF)) {
                    $errores[] = "Fila {$i}: Error al mover PDF/ticket";
                    // si quieres abortar en el primer fallo, haz return aquí con JSON
                } else {
                    $savedPdf = $rutaPDF; // guarda ruta relativa (como en tu ejemplo)
                }
            }

            // === XML (solo si tipo es xml y viene archivo) ===
            if ($tipo === 'xml' && !empty($files['name'][$i]['xml']) && !empty($files['tmp_name'][$i]['xml'])) {
                $rand      = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $origName  = $safeName($files['name'][$i]['xml']);
                $ext       = pathinfo($origName, PATHINFO_EXTENSION);
                $nombreXML = "XML_{$idsolicitud}_{$fechaHora}_{$rand}." . strtolower($ext);
                $rutaXML   = $uploadDirRel . $nombreXML;

                if (!@move_uploaded_file($files['tmp_name'][$i]['xml'], $rutaXML)) {
                    $errores[] = "Fila {$i}: Error al mover XML";
                } else {
                    $savedXml = $rutaXML;
                }
            }

            // === Insert en BD (detalle) ===
            try {

                $ok = $this->model->posventaInsertDetalle(
                    $idsolicitud,
                    $idc,
                    $tipo,
                    $uuid,
                    $folio,
                    $fcomp,
                    $desc,
                    $prov,
                    $rfc,
                    $trel,
                    $cfdirel,
                    $lugar,
                    $fsub,
                    $fiva,
                    $ftotal,
                    $nombreXML,  // vacío si ticket
                    $nombrePDF   // foto o pdf
                );

                if ($ok === false) {
                    $errores[] = "Fila {$i}: posventaInsertDetalle devolvió false";
                }
            } catch (\Throwable $e) {
                $errores[] = "Fila {$i}: " . $e->getMessage();
            }

            // $moved[] = [
            //     'i'          => $i,
            //     'tipo'       => $tipo,
            //     'xml'        => $savedXml,
            //     'pdf'        => $savedPdf,
            //     'idconcepto' => $idc,
            //     'total'      => $ftotal
            // ];


            $url_recovery_posventa    = base_url() . '/posventa/solicitud/' . $idsolicitud;
            $correos_copias           = 'carlos.cruz@ldrsolutions.com.mx';
            $emailDestino = "carloscc_1997@outlook.com"; // AQUÍ SE TENDRÁ QUE COLOCAR EL CORREO DE JENNY ASTRID
            $usuariologin = $_SESSION['userData']['email_usuario'];

            // Datos para la plantilla
            $dataSolicitante = array(
                'email'        => $emailDestino,
                'emailSolicitante' => $usuariologin,
                'asunto'       => 'Comprobantes Cargados Solicitud POSVENTA',
                'url_recovery' => $url_recovery_posventa,
                'codigoSolicitud' => $codigoSolicitud,
                'fechaHora' => $fechaHoraCorreo
            );
            sendMailLocalV2($dataSolicitante, 'email_comprobantesadjuntos_posventa', $correos_copias);
        }

        if (!empty($errores)) {
            echo json_encode([
                'success' => false,
                'message' => 'Se encontraron errores en el guardado',
                'errors'  => $errores
            ]);
            return;
        }

        echo json_encode([
            'success' => true,
            'message' => 'Comprobantes guardados correctamente',
            'idsolicitud' => $idsolicitud,
            'totales' => ['subtotal' => $subtotal, 'iva' => $iva, 'total' => $total],
            'moved' => $moved
        ]);
    }




    public function actualizarComprobantesRechazados()
    {






        date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
        $fechaHoraCorreo = date('Y-m-d H:i:s');


        header('Content-Type: application/json; charset=utf-8');

        // ===== 1) Validación mínima =====
        if (empty($_POST) && empty($_FILES)) {
            echo json_encode(['success' => false, 'message' => 'No se recibió información']);
            return;
        }

        // ===== 2) Leer payload desde FormData =====
        // DEL FRONT: fd.append('payload', JSON.stringify(payload));
        $payload = null;
        if (!empty($_POST['payload'])) {
            $payload = json_decode($_POST['payload'], true);
        } elseif (!empty($_FILES['payload']['tmp_name'])) {
            // fallback si lo mandaron como Blob por error
            $raw = file_get_contents($_FILES['payload']['tmp_name']);
            $payload = json_decode($raw, true);
        }

        if (!$payload || !is_array($payload)) {
            echo json_encode(['success' => false, 'message' => 'Payload inválido']);
            return;
        }

        $codigoSolicitud = $_POST['codigo_solicitud'];

        // ===== 3) Datos del payload =====
        $idsolicitud = $payload['idsolicitud'] ?? '';
        $subtotal    = (float)($payload['subtotal'] ?? 0);
        $iva         = (float)($payload['iva'] ?? 0);
        $total       = (float)($payload['total'] ?? 0);
        $facturas    = $payload['facturas'] ?? [];

        if ($idsolicitud === '' || !is_array($facturas)) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos (idsolicitud o facturas)']);
            return;
        }

        // ===== 4) Carpeta de destino ÚNICA (relativa, como tu ejemplo) =====
        $uploadDirRel = 'Assets/uploads/posventa/'; // <— misma para PDF y XML
        if (!is_dir($uploadDirRel)) {
            @mkdir($uploadDirRel, 0775, true);
        }
        if (!is_dir($uploadDirRel) || !is_writable($uploadDirRel)) {
            echo json_encode([
                'success' => false,
                'message' => 'Carpeta de destino no escribible',
                'debug'   => ['folder' => $uploadDirRel]
            ]);
            return;
        }

        // Normaliza nombres de archivo
        $safeName = function (string $name) {
            $name = preg_replace('/[^\w\.-]+/u', '_', $name);
            return trim($name, '_');
        };

        // (Opcional) guardar totales en encabezado si aplica a tu modelo
        // if (method_exists($this->model, 'posventaGuardarTotales')) {
        $this->model->actualizarsolicitudInicial($idsolicitud, $subtotal, $iva, $total, $fechaHoraCorreo);
        // }

        // Archivos vienen como facturas[i][pdf] y facturas[i][xml]
        $files = $_FILES['facturas'] ?? null;

        $moved   = [];
        $errores = [];
        $fechaHora = date('Ymd_His');

        foreach ($facturas as $i => $f) {
            $tipo    = $f['tipo'] ?? ''; // 'ticket' | 'xml'
            $idc     = $f['idconcepto'] ?? ''; // úsalo tal cual te llega (si tu BD requiere INT, castea)
            $uuid    = $f['uuid'] ?? '';
            $folio   = $f['folio_factura'] ?? '';
            $fcomp   = $f['fecha_comprobante'] ?? '';
            $ftotal  = (float)($f['total'] ?? 0);
            $fsub    = (float)($f['subtotal'] ?? 0);
            $fiva    = (float)($f['iva'] ?? 0);
            $desc    = $f['descripcion'] ?? '';
            $rfc     = $f['rfc_proveedor'] ?? '';
            $prov    = $f['proveedor'] ?? '';
            $trel    = $f['tiporelacion'] ?? '';
            $cfdirel = $f['cfdirelacionado'] ?? '';
            $lugar   = $f['lugarexpedicion'] ?? '';

            // Si tu BD exige INT para idconcepto, castea aquí:
            // $idc = is_numeric($idc) ? (int)$idc : null;

            $savedXml = '';
            $savedPdf = '';

            // === PDF / FOTO (ticket o PDF normal) ===
            if (!empty($files['name'][$i]['pdf']) && !empty($files['tmp_name'][$i]['pdf'])) {
                $rand      = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $origName  = $safeName($files['name'][$i]['pdf']);
                $ext       = pathinfo($origName, PATHINFO_EXTENSION);
                $nombrePDF = "PDF_{$idsolicitud}_{$fechaHora}_{$rand}." . strtolower($ext);
                $rutaPDF   = $uploadDirRel . $nombrePDF; // relativa para guardar y mover

                if (!@move_uploaded_file($files['tmp_name'][$i]['pdf'], $rutaPDF)) {
                    $errores[] = "Fila {$i}: Error al mover PDF/ticket";
                    // si quieres abortar en el primer fallo, haz return aquí con JSON
                } else {
                    $savedPdf = $rutaPDF; // guarda ruta relativa (como en tu ejemplo)
                }
            }

            // === XML (solo si tipo es xml y viene archivo) ===
            if ($tipo === 'xml' && !empty($files['name'][$i]['xml']) && !empty($files['tmp_name'][$i]['xml'])) {
                $rand      = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $origName  = $safeName($files['name'][$i]['xml']);
                $ext       = pathinfo($origName, PATHINFO_EXTENSION);
                $nombreXML = "XML_{$idsolicitud}_{$fechaHora}_{$rand}." . strtolower($ext);
                $rutaXML   = $uploadDirRel . $nombreXML;

                if (!@move_uploaded_file($files['tmp_name'][$i]['xml'], $rutaXML)) {
                    $errores[] = "Fila {$i}: Error al mover XML";
                } else {
                    $savedXml = $rutaXML;
                }
            }

            // === Insert en BD (detalle) ===
            try {

                $ok = $this->model->posventaupdateDetalle(
                    $idsolicitud,
                    $idc,
                    $tipo,
                    $uuid,
                    $folio,
                    $fcomp,
                    $desc,
                    $prov,
                    $rfc,
                    $trel,
                    $cfdirel,
                    $lugar,
                    $fsub,
                    $fiva,
                    $ftotal,
                    $nombreXML,  // vacío si ticket
                    $nombrePDF   // foto o pdf
                );

                if ($ok === false) {
                    $errores[] = "Fila {$i}: posventaInsertDetalle devolvió false";
                }
            } catch (\Throwable $e) {
                $errores[] = "Fila {$i}: " . $e->getMessage();
            }

            // $moved[] = [
            //     'i'          => $i,
            //     'tipo'       => $tipo,
            //     'xml'        => $savedXml,
            //     'pdf'        => $savedPdf,
            //     'idconcepto' => $idc,
            //     'total'      => $ftotal
            // ];


            $url_recovery_posventa    = base_url() . '/posventa/solicitud/' . $idsolicitud;
            $correos_copias           = 'carlos.cruz@ldrsolutions.com.mx';
            $emailDestino = "carloscc_1997@outlook.com"; // AQUÍ SE TENDRÁ QUE COLOCAR EL CORREO DE JENNY ASTRID
            $usuariologin = $_SESSION['userData']['email_usuario'];

            // Datos para la plantilla
            $dataSolicitante = array(
                'email'        => $emailDestino,
                'emailSolicitante' => $usuariologin,
                'asunto'       => 'Comprobantes cargados – Solicitud de materiales',
                'url_recovery' => $url_recovery_posventa,
                'codigoSolicitud' => $codigoSolicitud,
                'fechaHora' => $fechaHoraCorreo
            );
            sendMailLocalV2($dataSolicitante, 'email_comprobantesadjuntos_posventa', $correos_copias);
        }

        if (!empty($errores)) {
            echo json_encode([
                'success' => false,
                'message' => 'Se encontraron errores en el guardado',
                'errors'  => $errores
            ]);
            return;
        }

        echo json_encode([
            'success' => true,
            'message' => 'Comprobantes guardados correctamente',
            'idsolicitud' => $idsolicitud,
            'totales' => ['subtotal' => $subtotal, 'iva' => $iva, 'total' => $total],
            'moved' => $moved
        ]);
    }




    public function finalizarSolicitud()
    {
        $usuarioemail = $_SESSION['userData']['email_usuario'];
        date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
        $fechaHora = date('Y-m-d H:i:s');

        if ($_POST) {
            $intidsolicitud = intval($_POST['idsolicitud']);
            $codigoSolicitud = $_POST['codigoSolicitud'];
            $emailSolicitante = $_POST['emailSolicitante'];
            $intEstado = 10;
            $adjunto_facturas = 'FINALIZADO';

            $requestUpdate = $this->model->finalizarSolicitudModel($intidsolicitud, $intEstado, $adjunto_facturas);
            if ($requestUpdate == 'ok') {
                $arrResponse = array('status' => true, 'msg' => 'Solicitud finalizada correctamente!');

                $url_recovery_posventa    = base_url() . '/posventa/solicitud/' . $intidsolicitud;
                $correos_copias           = 'carlos.cruz@ldrsolutions.com.mx';

                // Datos para la plantilla
                $dataSolicitante = array(
                    'email'        => $emailSolicitante,
                    'asunto'       => 'Solicitud POSVENTA finalizada',
                    'codigoSolicitud'   => $codigoSolicitud,
                    'url_recovery' => $url_recovery_posventa,
                    'emailAprobo' => $usuarioemail,
                    'fechaHora' =>  $fechaHora
                );

                sendMailLocalV2($dataSolicitante, 'email_solicitudfinlizada_posventa', $correos_copias);
            } else {
                $arrResponse = array('status' => false, 'msg' => 'Ocurrió un error al evaluar el comprobante.');
            }
            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        }
    }

    public function getSolicitantesPosventa()
    {
        $htmlOptions = '<option value="0">-- Seleccione --</option>';
        $arrDataD = $this->model->selectSolicitantes();
        if (count($arrDataD) > 0) {
            for ($i = 0; $i < count($arrDataD); $i++) {

                $htmlOptions .= '<option value="' . $arrDataD[$i]['id_colaborador'] . '">' . $arrDataD[$i]['nombre_completo'] . '</option>';
            }
        }
        echo $htmlOptions;
        die();
    }

public function guardarDetalleMaterial()
{
    // Quita dep/exit para que se ejecute el insert


    // Requeridos
    $material_id        = isset($_POST['idmaterial_detalle']) ? intval($_POST['idmaterial_detalle']) : 0;
    $colaborador_id     = isset($_POST['responsable_id']) ? intval($_POST['responsable_id']) : 0;
    $responsable_nombre = isset($_POST['responsable_nombre']) ? strClean($_POST['responsable_nombre']) : '';
    $cliente_proyecto   = isset($_POST['destino_material']) ? strClean($_POST['destino_material']) : '';

    $tipo_producto   = isset($_POST['tipo_producto']) ? strClean($_POST['tipo_producto']) : '';
    $vin_trabajado   = isset($_POST['vin_trabajado']) ? strClean($_POST['vin_trabajado']) : '';

    // Opcionales (normaliza '' a NULL)
    $unidad_id        = (isset($_POST['unidad_id'])        && $_POST['unidad_id']        !== '') ? intval($_POST['unidad_id'])        : null;
    $unidad_texto     = (isset($_POST['unidad_texto'])     && $_POST['unidad_texto']     !== '') ? strClean($_POST['unidad_texto'])   : null;

    $unidad_otro   = isset($_POST['unidad_otro']) ? strClean($_POST['unidad_otro']) : '';

    $cliente_id       = (isset($_POST['cliente_value'])    && $_POST['cliente_value']    !== '') ? strClean($_POST['cliente_value'])  : null;
    // $cliente_texto    = (isset($_POST['cliente_texto'])    && $_POST['cliente_texto']    !== '') ? strClean($_POST['cliente_texto'])  : null;

    $nombre_proyecto  = (isset($_POST['nombre_proyecto'])  && $_POST['nombre_proyecto']  !== '') ? strClean($_POST['nombre_proyecto']): null;

    // Validaciones por destino
    if ($colaborador_id <= 0 || $responsable_nombre === '') {
        echo json_encode(['status'=>false,'msg'=>'Responsable obligatorio.']); return;
    }
    if (!in_array($cliente_proyecto, ['cliente','proyecto'], true)) {
        echo json_encode(['status'=>false,'msg'=>'Destino inválido (cliente/proyecto).']); return;
    }
    if ($cliente_proyecto === 'cliente') {
        // if ($cliente_id === null || $cliente_texto === null) {
        //     echo json_encode(['status'=>false,'msg'=>'Cliente obligatorio.']); return;
        // }
        // Si en DB cliente_id es INT/FK, aquí fuerzalo a int y valida:
        // if (!ctype_digit((string)$cliente_id)) { echo json_encode(['status'=>false,'msg'=>'El cliente debe ser ID numérico.']); return; }
        // $cliente_id = intval($cliente_id);
        // Y nombre_proyecto debe ir NULL en este caso:
   




        $nombre_proyecto = null;
    } else { // proyecto
        if ($nombre_proyecto === null) {
            echo json_encode(['status'=>false,'msg'=>'Nombre de proyecto obligatorio.']); return;
        }
        // Y cliente_* deben ir NULL:
        $cliente_id = null;
        $cliente_texto = null;
    }

    date_default_timezone_set('America/Mexico_City');
    $fechahora = date('Y-m-d H:i:s');

    // Ejecuta insert
    $insertDetalle = $this->model->inserDetalleInventario(
        $colaborador_id, $responsable_nombre, $material_id,
        $unidad_id, $unidad_texto, $unidad_otro, $cliente_id, $cliente_texto,
        $cliente_proyecto, $nombre_proyecto, $fechahora, $tipo_producto, $vin_trabajado
    );

    if ($insertDetalle > 0) {
        echo json_encode(['status'=>true,'msg'=>'Datos guardados correctamente.'], JSON_UNESCAPED_UNICODE);
             $this->model->actualizasEstatusMaterial($material_id);
    } else {
        echo json_encode(['status'=>false,'msg'=>'No es posible almacenar los datos.'], JSON_UNESCAPED_UNICODE);
    }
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




}


?>