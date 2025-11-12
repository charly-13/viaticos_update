<?php
class Vueloshoteles extends Controllers
{
    public function __construct()
    {
        parent::__construct();
        session_start();

        if (empty($_SESSION['login'])) {
            header('Location: ' . base_url() . '/login');
            die();
        }
    }
    public function Vueloshoteles()
    {


        if (empty($_SESSION['login'])) {
            header("Location: " . base_url() . "/logout");
            exit();
        }
        $data['page_tag'] = "Vuelos & hoteles";
        $data['page_title'] = "Solicitudes  <small>Vuelos & hoteles</small>";
        $data['page_name'] = "Vuelos & hoteles";
        $data['page_functions_js'] = "functions_vueloshoteles.js";
        $this->views->getView($this, "vueloshoteles", $data);
    }
    public function getVueloshoteles()
    {

        //Se muestran las solicitudes según el usuario que las ha generado.
        $id_usuario = $_SESSION['userData']['id_usuario'];
        $arrData = $this->model->selectViaticosvueloshoteles($id_usuario);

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
            $btnView = '<a title="Ver Detalle" href="' . base_url() . '/vueloshoteles/solicitud/' . $arrData[$i]['idviatico'] . '"  class="btn btn-info btn-sm"> <i class="far fa-eye"></i> </a>';
            $btnViwSolicitud = '<a href="' . base_url() . '/vueloshoteles/solicitud/' . $arrData[$i]['idviatico'] . '" class="btn-action solicitud" title="Ver Solicitud">
  <i class="fa fa-file-text"></i> Solicitud
</a>';
            // $btnViwDeposito = '<a href="#" class="btn-action deposito" title="Ver Depósito">
            //   <i class="fa fa-credit-card"></i> Ver Depósito
            // </a>';


//             $btnAdjuntarComprobantes = '<a href="' . base_url() . '/vueloshoteles/comprobantes/' . $arrData[$i]['idviatico'] . '" class="btn-action comprobante" title="Adjuntar Comprobantes">
//   <i class="fa fa-paperclip"></i> Comprobantes
// </a>';

            $btnComprobante = '<a title="Comprobantes" href="' . base_url() . '/vueloshoteles/comprobantes/' . $arrData[$i]['idviatico'] . '"  class="btn btn-danger btn-sm"> <i class="fas fa-file-pdf"></i> </a>';

            // ✅ Ahora haces la validación usando la variable **numérica**
            if ((int)$estadoViaticoNum === 10) {
                $arrData[$i]['options'] = '<div class="d-flex flex-column flex-sm-row gap-1">' . $btnViwSolicitud . '</div>';
            } else {
                $arrData[$i]['options'] = '<div class="d-flex flex-column flex-sm-row gap-1">' . $btnViwSolicitud . '</div>';
            }
        }
        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);

        die();
    }

    // public function solicitud($idviatico)
    // {

    //     if (!is_numeric($idviatico)) {
    //         header("Location:" . base_url() . '/viaticosgenerales');
    //         exit;
    //     }

    //     $idpersona = $_SESSION['userData']['id_usuario'];

    //     $data['page_tag'] = "Solicitud - viáticos";
    //     $data['page_title'] = "SOLICITUD <small>Viáticos</small>";
    //     $data['page_name'] = "solicitud";
    //     $data['page_functions_js'] = "functions_aprobaciones_vh.js";
    //     // Obtener la solicitud general
    //     $solicitudRaw = $this->model->selectSolicitud($idviatico);
    //     $solicitud = $solicitudRaw['viaticos'][0] ?? null;

    //     if (!$solicitud) {
    //         header("Location:" . base_url() . '/viaticosgenerales');
    //         exit;
    //     }

    //     $tipo = strtolower($solicitud['tipo_solicitud']);
    //     $idSolicitud = $solicitud['solicitud_id'];

    //     // Iniciar estructura
    //     $solicitudEstructurada = $solicitud;

    //     // Obtener tramos y hoteles si aplica
    //     $tramos = [];
    //     $hoteles = [];

    //     if ($tipo === 'vuelo' || $tipo === 'ambos') {
    //         $tramos = $this->model->selectTramosVuelo($idSolicitud);
           
    //     }

    //     if ($tipo === 'hotel' || $tipo === 'ambos') {
    //         $hoteles = $this->model->selectHotelesSol($idSolicitud);
    //     }

    //     // Si hay tramos y hoteles, relacionar hotel dentro de cada tramo (por tramoid) esta fuynción queda pendiente de revisar y realizar pruebas
    //     if ($tipo === 'ambos' && !empty($tramos) && !empty($hoteles)) {
    //         foreach ($tramos as &$tramo) {
    //             if ($tramo['desea_hotel'] == 1) {
    //                 $hotelRelacionado = null;
    //                 foreach ($hoteles as $hotel) {
    //                     if ($hotel['tramoid'] == $tramo['idsolicitud']) {
    //                         $hotelRelacionado = $hotel;
    //                         break;
    //                     }
    //                 }
    //                 $tramo['hotel'] = $hotelRelacionado;
    //             } else {
    //                 $tramo['hotel'] = null;
    //             }
    //         }
    //         $solicitudEstructurada['hoteles'] = []; // ya no se muestran por separado
    //     } else {
    //         $solicitudEstructurada['hoteles'] = $hoteles; // si es solo hotel, sí van aparte
    //     }

    //     // Agregar tramos a la estructura final
    //     $solicitudEstructurada['tramos'] = $tramos;

 

    //     // Pasar estructura a la vista
    //     $data['solicitud'] = $solicitudEstructurada;

    //     $this->views->getView($this, "solicitud", $data);
    // }


    public function solicitud($idviatico)
{
    if (!is_numeric($idviatico)) {
        header("Location:" . base_url() . '/viaticosgenerales');
        exit;
    }

    $idpersona = $_SESSION['userData']['id_usuario'];

    $data['page_tag'] = "Solicitud - viáticos";
    $data['page_title'] = "SOLICITUD <small>Viáticos</small>";
    $data['page_name'] = "solicitud";
    $data['page_functions_js'] = "functions_aprobaciones_vh.js?v=20251103";

    // Obtener la solicitud general
    $solicitudRaw = $this->model->selectSolicitud($idviatico);
    $solicitud = $solicitudRaw['viaticos'][0] ?? null;

    if (!$solicitud) {
        header("Location:" . base_url() . '/viaticosgenerales');
        exit;
    }

    $tipo = strtolower($solicitud['tipo_solicitud']);
    $idSolicitud = $solicitud['solicitud_id'];

    // Estructura base
    $solicitudEstructurada = $solicitud;

    // Obtener tramos y hoteles
    $tramos = [];
    $hoteles = [];

    if ($tipo === 'vuelo' || $tipo === 'ambos') {
        $tramos = $this->model->selectTramosVuelo($idSolicitud);
    }

    if ($tipo === 'hotel' || $tipo === 'ambos') {
        $hoteles = $this->model->selectHotelesSol($idSolicitud);
    }

    // Si es tipo 'ambos', vincula los hoteles al tramo correspondiente
    if ($tipo === 'ambos' && !empty($tramos) && !empty($hoteles)) {
        foreach ($tramos as &$tramo) {
            // Asignar hotel al tramo si desea uno
            if ($tramo['desea_hotel'] == 1) {
                $hotelRelacionado = null;
                foreach ($hoteles as $hotel) {
                    if ($hotel['tramoid'] == $tramo['idsolicitud']) {
                        $hotelRelacionado = $hotel;
                        break;
                    }
                }
                $tramo['hotel'] = $hotelRelacionado;
            } else {
                $tramo['hotel'] = null;
            }

            // 🔄 Cargar facturas si aplica
            if (intval($tramo['cargo_facturas']) === 1) {
                $facturas = $this->model->selectFacturasByTramo($tramo['idsolicitud']);
                $tramo['facturas_cargadas'] = is_array($facturas) ? $facturas : [];
            } else {
                $tramo['facturas_cargadas'] = [];
            }
        }
        $solicitudEstructurada['hoteles'] = []; // hoteles ya están dentro de tramos
    } else {
        // Si es solo hotel, se asignan directamente
        $solicitudEstructurada['hoteles'] = $hoteles;
    }

    // Para cada tramo (en cualquier caso), si hay facturas se integran
    if (!empty($tramos)) {
        foreach ($tramos as &$tramo) {
            if (!isset($tramo['facturas_cargadas'])) {
                if (intval($tramo['cargo_facturas']) === 1) {
                    $facturas = $this->model->selectFacturasByTramo($tramo['idsolicitud']);
                    $tramo['facturas_cargadas'] = is_array($facturas) ? $facturas : [];
                } else {
                    $tramo['facturas_cargadas'] = [];
                }
            }
        }
    }

    // Agregar tramos finalizados
    $solicitudEstructurada['tramos'] = $tramos;

    // 👉 Puedes quitar este dep si ya validaste
    // dep($solicitudEstructurada);

    // Pasar a vista
    $data['solicitud'] = $solicitudEstructurada;

    $this->views->getView($this, "solicitud", $data);
}






    public function getSelectAeropuertos()
    {
        $htmlOptions = ''; // opción por defecto
        $arrData = $this->model->selectAeropuertos();
        if (count($arrData) > 0) {
            for ($i = 0; $i < count($arrData); $i++) {
                $htmlOptions .= '<option value="' . $arrData[$i]['id_aeropuerto'] . '">' . $arrData[$i]['iata'] . ' - ' . $arrData[$i]['aeropuerto'] . '</option>';
            }
        }
        echo $htmlOptions;
        die();
    }

    public function getSelectEstados()
    {
        $htmlOptions = '<option value="0">-- Seleccione --</option>'; // opción por defecto
        $arrData = $this->model->selectEstados();
        if (count($arrData) > 0) {
            for ($i = 0; $i < count($arrData); $i++) {
                $htmlOptions .= '<option value="' . $arrData[$i]['id_estado'] . '">' . $arrData[$i]['nombre'] . '</option>';
            }
        }
        echo $htmlOptions;
        die();
    }

    public function getSelectPaises()
    {
        $htmlOptions = '<option value="">-- Seleccione --</option>'; // opción por defecto
        $arrData = $this->model->selectPaises();
        if (count($arrData) > 0) {
            for ($i = 0; $i < count($arrData); $i++) {
                $htmlOptions .= '<option value="' . $arrData[$i]['id'] . '">' . $arrData[$i]['nombre'] . '</option>';
            }
        }
        echo $htmlOptions;
        die();
    }


    public function getAeropuertosByEstado($idestado)
    {
        $arrData = $this->model->selectAeropuertos($idestado);
        $htmlOptions = '';

        if (count($arrData) > 0) {
            foreach ($arrData as $aeropuerto) {
                $htmlOptions .= '<option value="' . $aeropuerto['id_aeropuerto'] . '">' . $aeropuerto['iata'] . ' - ' . $aeropuerto['aeropuerto'] . '</option>';
            }
        }

        echo $htmlOptions;
        die();
    }

    public function getHotelesByEstado($idestado)
    {
        $arrData = $this->model->selectHoteles($idestado);
        $htmlOptions = '';

        if (count($arrData) > 0) {
            foreach ($arrData as $hotel) {
                $htmlOptions .= '<option value="' . $hotel['id_hotel'] . '">' . $hotel['hotel'] . '</option>';
            }
        }

        echo $htmlOptions;
        die();
    }


    // public function setSolicitudVuelosHoteldd() {
    //     $json = file_get_contents('php://input');
    //     $data = json_decode($json, true);

    //     if (!$data) {
    //         echo json_encode(['status' => false, 'message' => 'JSON inválido']);
    //         return;
    //     }

    //     $usuarioid = intval($data['usuarioid'] ?? 0);
    //     $centrocostoid = intval($data['centrocostoid'] ?? 0);
    //     $motivo = trim($data['motivo'] ?? '');
    //     $descripcion = trim($data['descripcion'] ?? '');
    //     $solicitud = $data['solicitud'] ?? [];

    //     // Datos de la solicitud
    //     $tipo_solicitud = $solicitud['tipo_solicitud'] ?? '';
    //     $ambito = $solicitud['ambito'] ?? '';
    //     $tipo_vuelo = $solicitud['tipo_vuelo'] ?? null;
    //     $tramos = $solicitud['tramos'] ?? [];
    //     $hoteles = $solicitud['hoteles'] ?? [];

    //     $codigoSolicitud = $this->model->generarCodigoSolicitud();

    //     // Insertar solicitud principal
    //     $idSolicitud = $this->model->insertSolicitudViaticos(
    //         $usuarioid,
    //         $centrocostoid,
    //         $codigoSolicitud,
    //         $motivo,
    //         $descripcion,
    //         $tipo_solicitud,
    //         $ambito,
    //         $tipo_vuelo
    //     );

    //     if (is_numeric($idSolicitud)) {
    //         // Insertar tramos si existen
    //         foreach ($tramos as $t) {
    //             $this->model->insertTramoSolicitud(
    //                 $idSolicitud,
    //                 $t['origen_estado'],
    //                 $t['origen_aeropuerto'],
    //                 $t['destino_estado'],
    //                 $t['destino_aeropuerto'],
    //                 $t['salida_estimada'],
    //                 $t['llegada_estimada'],
    //                 $t['desea_hotel'] ? 1 : 0,
    //                 $t['id_hotel'] ?? null,
    //                 $t['hotel_otro'] ?? null
    //             );
    //         }

    //         // Insertar hoteles independientes si existen
    //         foreach ($hoteles as $h) {
    //             $this->model->insertHotelSolicitud(
    //                 $idSolicitud,
    //                 $h['estado'],
    //                 $h['id_hotel'] ?? null,
    //                 $h['hotel_otro'] ?? null,
    //                 $h['fecha_entrada'],
    //                 $h['fecha_salida']
    //             );
    //         }

    //         echo json_encode(['status' => true, 'message' => 'Solicitud guardada correctamente.']);
    //     } else {
    //         echo json_encode(['status' => false, 'message' => 'Error al guardar la solicitud.']);
    //     }
    // }

    // public function setSolicitudVuelosHotel()
    // {
    //     $json = file_get_contents('php://input');
    //     $data = json_decode($json, true);

    //     if (!$data) {
    //         echo json_encode(['status' => false, 'message' => 'JSON inválido']);
    //         return;
    //     }




    
      

    //     $usuarioid = intval($data['usuarioid'] ?? 0);
    //     $intIdjefedirecto = intval($data['idjefedirecto'] ?? 0);
    //     $intIdjefedirectosuperior = intval($data['idjefedirectosuperior'] ?? 0);
    //     $centrocostoid = intval($data['centrocostoid'] ?? 0);
    //     $motivo = trim($data['motivo'] ?? '');
    //     $descripcion = trim($data['descripcion'] ?? '');
    //     $solicitud = $data['solicitud'] ?? [];

    //     $tipo_solicitud = $solicitud['tipo_solicitud'] ?? '';
    //     $ambito = $solicitud['ambito'] ?? '';
    //     $tipo_vuelo = $solicitud['tipo_vuelo'] ?? null;
    //     $tramos = $solicitud['tramos'] ?? [];
    //     $hoteles = $solicitud['hoteles'] ?? [];


    //     //$strEmailJfDirecto = strClean($_POST['email_jefe_directo']); //En productivo de descomenta 
    //    $strEmailJfDirecto = 'carloscc_1997@outlook.com';

    //     $codigoSolicitud = $this->model->generarCodigoSolicitud();

    //     // Insertar solicitud principal
    //     $idSolicitud = $this->model->insertSolicitudViaticos(
    //         $usuarioid,
    //         $intIdjefedirecto,
    //         $intIdjefedirectosuperior,
    //         $centrocostoid,
    //         $codigoSolicitud,
    //         $motivo,
    //         $descripcion,
    //         $tipo_solicitud,
    //         $ambito,
    //         $tipo_vuelo
    //     );

    //     if (is_numeric($idSolicitud)) {
    //         // Insertar tramos y hoteles asociados a tramos
    //         foreach ($tramos as $key => $t) {


    //                         // === 📂 Manejo de imágenes ===
    //         $imagenesGuardadas = [];

    //         foreach (['imguno','imgdos','imgtres'] as $imgKey) {
    
    //             if (!empty($_FILES[$imgKey]['name'][$key])) {

    //                 $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
    //                 $fechaHora = date('Ymd_His');

    //                 $fileName = $_FILES[$imgKey]['name'][$key];
    //                 $tmpName  = $_FILES[$imgKey]['tmp_name'][$key];

    //                 if ($tmpName && is_uploaded_file($tmpName)) {
    //                     $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    //                     $nuevoNombre = "VH_" . $fechaHora . "_" . $codigoAleatorio . "." . $extension;
    //                     $rutaDestino = 'Assets/uploads/propuestas_vuelos/' . $nuevoNombre;

    //                     if (move_uploaded_file($tmpName, $rutaDestino)) {
    //                         $imagenesGuardadas[$imgKey] = $nuevoNombre;
    //                     } else {
    //                         echo json_encode(['status' => false, 'msg' => "Error al mover archivo $imgKey en tramo $key"]);
    //                         return;
    //                     }
    //                 }
    //             }
    //         }







    //             if ($ambito == 'nacional') {
    //                 // Nacional: se usa estado y aeropuerto nacional directamente
    //                 $origen_estado       = $t['origen_estado'] ?? null;
    //                 $destino_estado      = $t['destino_estado'] ?? null;
    //                 $origen_aeropuerto   = $t['origen_aeropuerto'] ?? null;
    //                 $destino_aeropuerto  = $t['destino_aeropuerto'] ?? null;

    //                 $origen_paisid       = '241'; // México
    //                 $destino_paisid      = '241';

    //                 $origen_paisaeropuerto  = '';
    //                 $destino_paisaeropuerto = '';
    //             } else {
    //                 // Internacional: los datos vienen en las mismas variables, pero cambian de propósito
    //                 $origen_estado       = '33'; // valor fijo para "estado extranjero"
    //                 $destino_estado      = '33';
    //                 $origen_aeropuerto   = '48'; // valor fijo para "aeropuerto extranjero"
    //                 $destino_aeropuerto  = '48';

    //                 $origen_paisid       = $t['origen_estado'] ?? null; // aquí "estado" actúa como país
    //                 $destino_paisid      = $t['destino_estado'] ?? null;

    //                 $origen_paisaeropuerto  = $t['origen_aeropuerto'] ?? null;
    //                 $destino_paisaeropuerto = $t['destino_aeropuerto'] ?? null;
    //             }


    //             $idTramo = $this->model->insertTramoSolicitud(
    //                 $idSolicitud,
    //                 $origen_estado,
    //                 $origen_aeropuerto,
    //                 $destino_estado,
    //                 $destino_aeropuerto,
    //                 $origen_paisid,
    //                 $origen_paisaeropuerto,
    //                 $destino_paisid,
    //                 $destino_paisaeropuerto,
    //                 $t['salida_estimada'],
    //                 $t['llegada_estimada'],
    //                 $t['desea_hotel'] ? 1 : 0,
    //                 null,
    //                 null,
    //                 $t['monto_disponible']
                    
    //             );

    //             // dep($idTramo);
    //             // Insertar hotel asociado al tramo si corresponde
    //             if ($t['desea_hotel'] && ($t['id_hotel'] ?? null || $t['hotel_otro'] ?? null)) {

    //                 if ($ambito == 'nacional') {
    //                     // Nacional: se usa estado y aeropuerto nacional directamente

    //                     $destino_estado      = $t['destino_estado'] ?? null;
    //                     $hotelid      = $t['id_hotel'] ?? 1;
    //                     $destino_paisid      = '33';
    //                     $hotel_otro = $t['hotel_otro'] ?? null;
    //                 } else {
    //                     // Internacional: los datos vienen en las mismas variables, pero cambian de propósito

    //                     $destino_estado_pais      = '33';
    //                     $hotelid      = '1';
    //                     $destino_paisid      = $t['destino_estado'] ?? null;
    //                     $pais_hotel = $t['hotel_otro'] ?? null;
    //                 }



    //                 $this->model->insertHotelSolicitud(
    //                     $idSolicitud,
    //                     $destino_estado,
    //                     $hotelid,
    //                     // isset($t['id_hotel']) && $t['id_hotel'] !== null && $t['id_hotel'] !== '' ? $t['id_hotel'] : 1,
    //                     // $t['hotel_otro'] ?? null,
    //                     $hotel_otro,
    //                     $destino_paisid,
    //                     $pais_hotel,
    //                     $t['hotel_checkin'] ?? null,
    //                     $t['hotel_checkout'] ?? null,
    //                     $idTramo, // asociar al tramo,
    //                     $t['monto_disponible']
    //                 );
    //             }
    //         }

    //         // dep($hoteles);

    //         // solicitudid, estadoid, hotelid, hotel_otro, destino_paisid, pais_hotel, fecha_entrada, fecha_salida, tramoid

    //         // Insertar hoteles independientes (no ligados a tramo)
    //         foreach ($hoteles as $h) {
    //             $this->model->insertHotelSolicitud(
    //                 $idSolicitud,
    //                 $h['estado'],
    //                 $h['id_hotel'] ?? null,
    //                 $h['hotel_otro'] ?? null,
    //                 241,
    //                 null,
    //                 $h['fecha_entrada'],
    //                 $h['fecha_salida'],
    //                 null, // sin tramo asociado,
    //                 $h['monto_disponible']
    //             );
    //         }

    //         $correos_copias = "carlos.cruz@ldrsolutions.com.mx";
    //         $url_recovery = base_url() . '/vueloshoteles/solicitud/' . $idSolicitud;

    //         $dataUsuario = array(
    //             'email' => $strEmailJfDirecto,
    //             'asunto' => 'Nueva Solicitud de Viáticos',
    //             'url_recovery' => $url_recovery
    //         );


    //         $sendEmail = sendMailLocal($dataUsuario, 'mail_vh_nuevasolicitud', $correos_copias);




    //         echo json_encode(['status' => true, 'message' => 'Solicitud guardada correctamente.']);
    //     } else {
    //         echo json_encode(['status' => false, 'message' => 'Error al guardar la solicitud.']);
    //     }
    // }


    
public function setSolicitudVuelosHotel()
{

        $usuariologin = $_SESSION['userData']['email_usuario'];
    date_default_timezone_set('America/Mexico_City'); // Zona horaria CDMX
     $fechaHoraCorreo = date('Y-m-d H:i:s');
    // -------------------------------------------------------------
    // 0. Guardado de documentos personales (acta, pasaporte, visa)
    //    - actaNacimiento y passaporte => /uploads/documentos_personales/actas_passaportes
    //    - visa                         => /uploads/documentos_personales/visas
    //    Se generan nombres únicos y se pasan a insertSolicitudViaticos

    // dep($_POST);
    // exit;
    // -------------------------------------------------------------

    // Utilidad local para guardar 1 archivo (no múltiple) con nombre único
    $guardarDocumento = function (string $fieldName, string $destinoDir, ?int $prefijoId = null) {
        if (empty($_FILES[$fieldName]['name'])) {
            return null; // no se envió archivo en este campo
        }

        // Crear directorio si no existe (ruta relativa similar a tu uso actual "Assets/uploads/...")
        $rutaBase = 'Assets' . $destinoDir; // p. ej. 'Assets/uploads/documentos_personales/actas_passaportes'
        if (!is_dir($rutaBase)) {
            @mkdir($rutaBase, 0777, true);
        }

        $fileName = $_FILES[$fieldName]['name'];
        $tmpName  = $_FILES[$fieldName]['tmp_name'];

        if (!$tmpName || !is_uploaded_file($tmpName)) {
            return null; // no es un upload válido
        }

        // Generar nombre único (prefijo opcional con id de usuario), timestamp y aleatorio
        $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        $fechaHora       = date('Ymd_His');
        $extension       = pathinfo($fileName, PATHINFO_EXTENSION);
        $prefijo         = $prefijoId ? ($prefijoId . '_') : '';
        $nuevoNombre     = $prefijo . $fechaHora . '_' . $codigoAleatorio . '.' . $extension;

        $rutaDestino = rtrim($rutaBase, '/').'/'.$nuevoNombre;

        if (move_uploaded_file($tmpName, $rutaDestino)) {
            return $nuevoNombre; // devolvemos solo el nombre, tal cual haces con propuestas_vuelos
        } else {
            // si falla, devolvemos null (podrías optar por cortar flujo con error si lo prefieres)
            return null;
        }
    };

    //  1. Leer datos de $_POST
    $usuarioid                = intval($_POST['usuarioid'] ?? 0);
    $intIdjefedirecto         = intval($_POST['idjefedirecto'] ?? 0);
    $intIdjefedirectosuperior = intval($_POST['idjefedirectosuperior'] ?? 0);
    // $centrocostoid            = intval($_POST['centrocostoid'] ?? 0);
    $centrocostoid='1001';
    $idcc_area_inicial            = intval($_POST['idcc_area_inicial'] ?? 0);
    $idcc_area_final            = intval($_POST['idcc_area_inicial'] ?? 0);
    $motivo                   = trim($_POST['motivo'] ?? '');
    $descripcion              = trim($_POST['descripcion'] ?? '');
    // $strEmailJfDirecto      = $_POST['email_jefe_directo'] ?? '';

    	$strEmailJefeDirecto = $_POST['email_jefe_directo'] ?? '';
//         $strEmailJefeDirecto      = 'carlosbunti97@gmail.com';
// 				if ($strEmailJefeDirecto === 'raul.tellez@ldrsolutions.com.mx') {
//     $emailDestino = 'isaura.hernandez@ldrsolutions.com.mx';
// } else {
//     $emailDestino = $strEmailJefeDirecto;
// }




    //$strEmailJfDirecto      = 'carlosbunti97@gmail.com';

    //$strEmailJfDirecto = 'carlosbunti97@gmail.com';

    // -------------------------------------------------------------
    // Guardar documentos personales ANTES de insertar la solicitud
    // -------------------------------------------------------------
    // Nota: El usuario pidió los nombres como últimos parámetros de insertSolicitudViaticos.
    // Campos esperados en $_FILES: 'actaNacimiento', 'passaporte' (o 'pasaporte'), 'visa'
    // Ajusta el nombre del campo si en tu formulario es distinto.
    $nombreActaNacimiento = $guardarDocumento('actaNacimiento', '/uploads/documentos_personales/actas_passaportes', $usuarioid);

    // Soportar ambos nombres por si hay variación: 'passaporte' y 'pasaporte'
    $nombrePasaporte = null;
    if (!empty($_FILES['passaporte']['name'])) {
        $nombrePasaporte = $guardarDocumento('passaporte', '/uploads/documentos_personales/actas_passaportes', $usuarioid);
    } elseif (!empty($_FILES['pasaporte']['name'])) {
        $nombrePasaporte = $guardarDocumento('pasaporte', '/uploads/documentos_personales/actas_passaportes', $usuarioid);
    }

    $nombreVisa = $guardarDocumento('visa', '/uploads/documentos_personales/visas', $usuarioid);

    //  2. Decodificar la solicitud JSON
    $solicitud = json_decode($_POST['solicitud'] ?? "{}", true);
    if (!$solicitud) {
        echo json_encode(['status' => false, 'message' => 'Solicitud inválida']);
        return;
    }

    $tipo_solicitud = $solicitud['tipo_solicitud'] ?? '';
    $ambito         = $solicitud['ambito'] ?? '';
    $tipo_vuelo     = $solicitud['tipo_vuelo'] ?? null;
    $tramos         = $solicitud['tramos'] ?? [];
    $hoteles        = $solicitud['hoteles'] ?? [];



    //  Código único de solicitud
    $codigoSolicitud = $this->model->generarCodigoSolicitud();

    //  3. Insertar solicitud principal
    //     Agregamos los 3 NUEVOS parámetros al final:
    //     ($nombreActaNacimiento, $nombrePasaporte, $nombreVisa)
    $idSolicitud = $this->model->insertSolicitudViaticos(
        $usuarioid,
        $intIdjefedirecto,
        $intIdjefedirectosuperior,
        $centrocostoid,
        $idcc_area_inicial,
        $idcc_area_final,
        $codigoSolicitud,
        $motivo,
        $descripcion,
        $tipo_solicitud,
        $ambito,
        $tipo_vuelo,
        $nombreActaNacimiento,
        $nombrePasaporte,
        $nombreVisa
    );



    if (!is_numeric($idSolicitud)) {
        echo json_encode(['status' => false, 'message' => 'Error al guardar la solicitud.']);
        return;
    }

    // 📂 4. Recorrer tramos
    foreach ($tramos as $key => $t) {
        $imagenesGuardadas = [];

        //  Manejo de imágenes de cada tramo (imguno, imgdos, imgtres)
        foreach (['imguno', 'imgdos', 'imgtres'] as $imgKey) {
            if (!empty($_FILES[$imgKey]['name'][$key])) {
                $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
                $fechaHora       = date('Ymd_His');

                $fileName = $_FILES[$imgKey]['name'][$key];
                $tmpName  = $_FILES[$imgKey]['tmp_name'][$key];

                if ($tmpName && is_uploaded_file($tmpName)) {
                    $extension   = pathinfo($fileName, PATHINFO_EXTENSION);
                    $nuevoNombre = $idSolicitud . "_" . $fechaHora . "_" . $codigoAleatorio . "." . $extension;
                    $rutaDestino = 'Assets/uploads/propuestas_vuelos/' . $nuevoNombre;

                    if (move_uploaded_file($tmpName, $rutaDestino)) {
                        $imagenesGuardadas[$imgKey] = $nuevoNombre;
                    } else {
                        echo json_encode(['status' => false, 'msg' => "Error al mover archivo $imgKey en tramo $key"]);
                        return;
                    }
                }
            }
        }

        // Datos de tramo (nacional o internacional)
        if ($ambito == 'nacional') {
            $origen_estado          = $t['origen_estado'] ?? null;
            $destino_estado         = $t['destino_estado'] ?? null;
            $origen_aeropuerto      = $t['origen_aeropuerto'] ?? null;
            $destino_aeropuerto     = $t['destino_aeropuerto'] ?? null;
            $origen_paisid          = '241';
            $destino_paisid         = '241';
            $origen_paisaeropuerto  = '';
            $destino_paisaeropuerto = '';
        } else {
            $origen_estado          = '33';
            $destino_estado         = '33';
            $origen_aeropuerto      = '48';
            $destino_aeropuerto     = '48';
            $origen_paisid          = $t['origen_estado'] ?? null;
            $destino_paisid         = $t['destino_estado'] ?? null;
            $origen_paisaeropuerto  = $t['origen_aeropuerto'] ?? null;
            $destino_paisaeropuerto = $t['destino_aeropuerto'] ?? null;
        }

        // olicitudid, 
        // origen_estadoid, 
        // origen_aeropuertoid,
        //  destino_estadoid, 
        //  destino_aeropuertoid, 
        //  origen_paisid,
        //   origen_paisaeropuerto, 
        //   destino_paisid,
        //    destino_paisaeropuerto,
        //     salida_estimada, 
        //     llegada_estimada, 
        //     desea_hotel,
        //      id_hotel, 
        //      hotel_otro, 
        //      monto_disponible,
        //       imgpropuestauno,
        //        imgpropuestados,
        //         imgpropuestatres

        //  Insertar tramo
        $idTramo = $this->model->insertTramoSolicitud(
            $idSolicitud,
            $origen_estado,
            $origen_aeropuerto,
            $destino_estado,
            $destino_aeropuerto,
            $origen_paisid,
            $origen_paisaeropuerto,
            $destino_paisid,
            $destino_paisaeropuerto,
            $t['salida_estimada'],
            $t['llegada_estimada'],
            $t['desea_hotel'] ? 1 : 0,
            null,
            null,
            $t['monto_disponible'],
            $imagenesGuardadas['imguno'] ?? null, // Guardamos el nombre en DB
            $imagenesGuardadas['imgdos'] ?? null, // Guardamos el nombre en DB
            $imagenesGuardadas['imgtres'] ?? null  // Guardamos el nombre en DB
        );

        //  Insertar hotel ligado al tramo (si aplica)
        if ($t['desea_hotel'] && ($t['id_hotel'] ?? null || $t['hotel_otro'] ?? null)) {
            $hotelid    = $t['id_hotel'] ?? 1;
            $hotel_otro = $t['hotel_otro'] ?? null;
            $destino_estado_hotel = $ambito == 'nacional' ? $t['destino_estado'] : '33';
            $destino_paisid_hotel = $ambito == 'nacional' ? '33' : ($t['destino_estado'] ?? null);
            $pais_hotel           = $ambito == 'nacional' ? null : ($t['hotel_otro'] ?? null);

            $this->model->insertHotelSolicitud(
                $idSolicitud,
                $destino_estado_hotel,
                $hotelid,
                $hotel_otro,
                $destino_paisid_hotel,
                $pais_hotel,
                $t['hotel_checkin'] ?? null,
                $t['hotel_checkout'] ?? null,
                $idTramo,
                $t['monto_disponible']
            );
        }
    }

    //  5. Hoteles independientes
    foreach ($hoteles as $h) {
        $this->model->insertHotelSolicitud(
            $idSolicitud,
            $h['estado'],
            $h['id_hotel'] ?? null,
            $h['hotel_otro'] ?? null,
            241,
            null,
            $h['fecha_entrada'],
            $h['fecha_salida'],
            null,
            $h['monto_disponible']
        );
    }

    //  6. Enviar notificación
    $correos_copias = "carlos.cruz@ldrsolutions.com.mx";
    $url_recovery   = base_url() . '/vueloshoteles/solicitud/' . $idSolicitud;
    $dataUsuario    = [
        'email'       => $strEmailJefeDirecto,
        'asunto'      => 'Nueva Solicitud de Vuelos y/o Hospedaje',
        'url_recovery'=> $url_recovery,
        'codigoSolicitud'   => $codigoSolicitud,
        'fechaHora' =>  $fechaHoraCorreo,
        'emailAprobo' => $usuariologin
    ];



    $sendEmail = sendMailLocalV2($dataUsuario, 'mail_vh_nuevasolicitud', $correos_copias);

    echo json_encode(['status' => true, 'message' => 'Solicitud guardada correctamente.']);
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
                $codigo_solicitud = strClean($_POST['codigo_solicitud']);
                $intEstatus = intval(value: $_POST['listStatus']);
                $strComentarios = strClean($_POST['txtComentarios']);
                $correo_solicitante = strClean($_POST['correo_solicitante']);
                //$correo_solicitante = strClean('webmaster.ccc@hotmail.com');
                $email_jefe_superior = strClean($_POST['email_jefe_superior']);

              // $email_jefe_superior = strClean('ringkentaurus@gmail.com');

                $request_viaticos_jefatura = "";

                //Actualizar

                $request_viaticos_jefatura = $this->model->gestionJefatura($intIdviatico, $intEstatus, $strComentarios);


                $url_recovery_jefatura = base_url() . '/vueloshoteles/solicitud/' . $intIdviatico;
                $respuestaJefe = "";
                $asunto = "";
                if ($intEstatus == 5) {
                    $asunto = "Avance en el proceso de tu solicitud de viáticos";
                    $respuestaJefe = "Te informamos que tu solicitud de viáticos ha sido aprobada por tu jefe directo y ha sido enviada al jefe superior para su validación final.";
                } else if ($intEstatus == 4) {
                    $asunto = "Solicitud de viáticos rechazada";
                    $respuestaJefe = "Lamentamos informarte que tu solicitud de viáticos ha sido rechazada durante el proceso de revisión.";
                }

                if ($request_viaticos_jefatura > 0) {

                    $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

                    // $dataSolicitante = array(
                    //     'email' => $correo_solicitante,
                    //     'asunto' => $asunto,
                    //     'respuesta' => $respuestaJefe,
                    //     'area' => 'Jefe Directo',
                    //     'url_recovery' => $url_recovery_jefatura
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
                            //     'email' => $email_jefe_superior,
                            //     'asunto' => 'Solicitud de aprobación de viáticos',
                            //     'area' => 'Jefe Superior',
                            //     'url_recovery' => $url_recovery_jefatura
                            // );

                            	 $dataSolicitudU = array(
                                'email' => $email_jefe_superior,
                                'asunto'       => 'Solicitud de vuelos/hospedaje aprobados',
                                'codigoSolicitud'   => $codigo_solicitud,
                                'url_recovery' => $url_recovery_jefatura,
                                'emailAprobo' => $usuarioAprobo,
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

                $email_jefe_superior = strClean('carlosbunti97@gmail.com');
                //$email_compras = strClean("carlosbunti97@gmail.com");
                $email_compras = strClean("astrid.sebastian@ldrsolutions.com.mx");
                //$email_compras = strClean("carloscc_1997@outlook.com");
                $request_viaticos_jsuperior = "";

                //Actualizar

                $request_viaticos_jsuperior = $this->model->gestionJefaturaSuperior($intIdviatico, $intEstatus, $strComentarios);


                $url_recovery_jsuperior = base_url() . '/vueloshoteles/solicitud/' . $intIdviatico;
                $respuestaJefe = "";
                $asunto = "";
                if ($intEstatus == 8) {
                    $asunto = "Solicitud de vuelos/hospedaje aprobada";
                    //$respuestaJefe = "Te informamos que tu solicitud de viáticos ha sido aprobada por tu jefe superior y ha sido enviada al área de compras para finalizar el proceso correspondiente.Te pedimos estar atento(a) a cualquier notificación adicional por parte del área encargada.";
               		$respuestaJefe = "Tu solicitud de viáticos ha sido <strong>aprobada</strong> por tu jefe superior y enviada al área de compras para su proceso final. Mantente atento(a) a próximas notificaciones.";

               
                } else if ($intEstatus == 7) {
                    $asunto = "Solicitud de vuelos/hospedaje rechazada";
                    $respuestaJefe = "Te informamos que tu solicitud de viáticos no fue aprobada por tu jefe superior, por lo que el proceso ha sido detenido.";
                }

                if ($request_viaticos_jsuperior > 0) {

                    $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

                    // $dataSolicitante = array(
                    //     'email' => $correo_solicitante,
                    //     'asunto' => $asunto,
                    //     'respuesta' => $respuestaJefe,
                    //     'area' => 'Jefe Directo',
                    //     'url_recovery' => $url_recovery_jsuperior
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
                            //     'email' => $email_compras,
                            //     'asunto' => 'Aprobación completada: vuelos y hoteles',
                            //     'area' => 'compas',
                            //     'url_recovery' => $url_recovery_jsuperior,
                            //     'fechaHora' => $fechaHoraCorreo,
                            //     'emailSolicitante' => $usuarioAprobo,
                            // );

                            	$dataSolicituCompras = array(
                                'email' => $email_compras,
                                'asunto' => 'Aprobación completada: vuelos y hoteles',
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













public function respuestaPorComprasVuelos()
{
    $usuariologin = $_SESSION['userData']['email_usuario'] ?? '';

    // 1) Valida método
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(["status" => false, "msg" => "Petición inválida."], JSON_UNESCAPED_UNICODE);
        die();
    }

    // 2) Lee POST con nombres correctos
    $idviatico_comp     = $_POST['idviatico_comp']    ?? null;
    $listStatus_comp    = $_POST['listStatus_comp']   ?? null;
    $email_solicitante  = $_POST['email_solicitante'] ?? '';
    $codigo_solicitud   = $_POST['codigo_solicitud']  ?? '';
    $txtComentarios     = $_POST['txtComentarios_comp'] ?? '';

    if (empty($idviatico_comp) || empty($listStatus_comp)) {
        echo json_encode(["status" => false, "msg" => "Datos incorrectos."], JSON_UNESCAPED_UNICODE);
        die();
    }

    // 3) Limpieza / casting
    $intIdviatico   = intval($idviatico_comp);
    $intEstatus     = intval($listStatus_comp);
    $strComentarios = strClean($txtComentarios);
    $correo_solicitante = strClean($email_solicitante);
    // $codigo_solicitud  = strClean($codigo_solicitud);


// $correo_solicitante="carlosbunti97@gmail.com";
    // 4) Valida estatus permitido
    if (!in_array($intEstatus, [9,10], true)) {
        echo json_encode(["status" => false, "msg" => "Estatus no permitido."], JSON_UNESCAPED_UNICODE);
        die();
    }

    // 5) Actualiza en DB
    $request = $this->model->gestionCompras($intIdviatico, $intEstatus, $strComentarios);
    if (!$request) {
        echo json_encode(["status" => false, "msg" => "No es posible enviar tu información."], JSON_UNESCAPED_UNICODE);
        die();
    }

    // 6) Armado de mensaje
    if ($intEstatus === 10) {
        $asunto = "Solicitud finalizada";
        $respuesta = "Le informamos que su solicitud de vuelos y/o hospedaje ha sido finalizada por el área de Compras.";
    } else { // 9
        $asunto = "Solicitud rechazada";
        $respuesta = "Le informamos que su solicitud de vuelos y/o hospedaje ha sido rechazada por el área de Compras.";
    }

    // 7) Email
    $url_recovery = base_url() . '/vueloshoteles/solicitud/' . $intIdviatico;
    $copias = "carlos.cruz@ldrsolutions.com.mx";

    // OJO: usa las CLAVES que tu plantilla espera.
    $dataSolicitante = [
        'email'             => $correo_solicitante,
        'codigoSolicitud'  => $codigo_solicitud,   // <-- si tu plantilla usa snake_case
        // 'codigoSolicitud' => $codigo_solicitud,   // <-- si usa camelCase, cambia esta en la plantilla o aquí
        'asunto'            => $asunto,
        'respuesta'         => $respuesta,
        'url_recovery'      => $url_recovery,
        'email_responsable' => $usuariologin,
    ];

    $okMail = sendMailLocalV2($dataSolicitante, 'mail_respuestavueloshoteles_compras', $copias);

    if ($okMail) {
        echo json_encode([
            'status' => true,
            'msg'    => ($intEstatus === 10)
                ? 'El solicitante ha sido notificado sobre la finalización de su solicitud. ¡Gracias!'
                : 'El solicitante ha sido notificado por correo sobre el rechazo de su solicitud.'
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            'status' => true,
            'msg'    => 'La actualización se registró, pero no fue posible enviar el correo de notificación.'
        ], JSON_UNESCAPED_UNICODE);
    }

    die();
}






























    public function setComprobanteVuelo()
    {
        $intIdTramo = intval($_POST['tramo_id']);
        $strComentario = strClean($_POST['comentario']);
        $strFolio = strClean($_POST['folio']);
        $emailsolicitante = $_POST['emailsolicitante'];
        $idviativo = intval($_POST['idviatico']);

        if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] == 0) {
            $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
            $fechaHora = date('Ymd_His');
            $extensionArchivo = pathinfo($_FILES['comprobante']['name'], PATHINFO_EXTENSION);

            // Usa el ID del tramo como parte del nombre
            $nombreNuevoArchivo = 'comprobantevuelo_' . $intIdTramo . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;

            $directorio = 'Assets/uploads/comprobantes_vuelos/';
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
            $insert = $this->model->insertComprobanteVuelo($intIdTramo, $strComentario, $nombreNuevoArchivo, $strFolio);

             $url_recovery = base_url() . '/vueloshoteles/solicitud/' . $idviativo;
             $correos_copias='carlos.cruz@ldrsolutions.com.mx';


					

            if ($insert) {
                $arrResponse = array("status" => true, "msg" => "Comprobante de vuelo guardado.");
                            	$dataUsuario = array(
							'email' => $emailsolicitante,
							'asunto' => 'Pase de abordar disponible – Solicitud de vuelo',
							'url_recovery' => $url_recovery
						);
                	$sendEmail = sendMailLocal($dataUsuario, 'email_vuelos_solicitante', $correos_copias);
            } else {
                $arrResponse = array("status" => false, "msg" => "Error al guardar en BD.");
            }
        } else {
            $arrResponse = array("status" => false, "msg" => "No se recibió ningún archivo.");
        }

        echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
    }


    public function setComprobanteHotel()
    {
        $intIdTramo = intval($_POST['tramo_id']);
        $strComentario = strClean($_POST['comentario']);
        $strFolio = strClean($_POST['folio']);
        $emailsolicitante = $_POST['emailsolicitante'];
        $idviativo = intval($_POST['idviatico']);

        if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] == 0) {
            $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
            $fechaHora = date('Ymd_His');
            $extensionArchivo = pathinfo($_FILES['comprobante']['name'], PATHINFO_EXTENSION);

            // Usa el ID del tramo como parte del nombre
            // $nombreNuevoArchivo = 'hotel_' . $intIdTramo . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;
          $nombreNuevoArchivo = 'comprobantehotel_' . $intIdTramo . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionArchivo;
            $directorio = 'Assets/uploads/comprobantes_hoteles/';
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
            $insert = $this->model->insertComprobanteHotel($intIdTramo, $strComentario, $nombreNuevoArchivo, $strFolio);
            $url_recovery = base_url() . '/vueloshoteles/solicitud/' . $idviativo;
             $correos_copias='carlos.cruz@ldrsolutions.com.mx';


            if ($insert) {
                $arrResponse = array("status" => true, "msg" => "Comprobante de hotel guardado.");

                      $arrResponse = array("status" => true, "msg" => "Comprobante de vuelo guardado.");
                            	$dataUsuario = array(
							'email' => $emailsolicitante,
							'asunto' => 'Pase de reservación disponible – Solicitud de Hotel',
							'url_recovery' => $url_recovery
						);
                	$sendEmail = sendMailLocal($dataUsuario, 'email_hoteles_solicitante', $correos_copias);
            } else {
                $arrResponse = array("status" => false, "msg" => "Error al guardar en BD.");
            }
        } else {
            $arrResponse = array("status" => false, "msg" => "No se recibió ningún archivo.");
        }

        echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
    }

public function procesarXMLHotel()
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




    // UUID del timbre fiscal digital
    $timbre = $xml->xpath('//cfdi:Complemento/tfd:TimbreFiscalDigital')[0] ?? null;
    $uuid = $timbre ? (string) $timbre['UUID'] : '';

        $existe = $this->model->verificarUUID($uuid);
    if ($existe) {
        echo json_encode([
            'success' => false,
            'message' => 'Esta factura ya fue registrada anteriormente.',
            'uuid'    => $uuid
        ]);
        exit;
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
        'total' => number_format((float)$total, 2),
        'subtotal' => number_format((float)$subtotal, 2),
        'iva' => number_format($iva, 2),
        'descripcion' => $descripcion,
        'rfc_proveedor' => $rfcProveedor,
        'proveedor' => $nombreProveedor,
        'tiporelacion' => $tipoRelacion, // <-- agregado
        'cfdirelacionado' => $cfdirelacionadoUuid,  // <-- agregado
        'lugarexpedicion' => $lugarExpedicion 
    ]);
}



public function procesarXMLHotelNuevo()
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

        $existe = $this->model->verificarUUIDHotel($uuid);
    if ($existe) {
        echo json_encode([
            'success' => false,
            'message' => 'Esta factura ya fue registrada anteriormente.',
            'uuid'    => $uuid
        ]);
        exit;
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
        'total' => number_format((float)$total, 2),
        'subtotal' => number_format((float)$subtotal, 2),
        'iva' => number_format($iva, 2),
        'descripcion' => $descripcion,
        'rfc_proveedor' => $rfcProveedor,
        'proveedor' => $nombreProveedor,
        'tiporelacion' => $tipoRelacion, // <-- agregado
                'cfdirelacionado' => $cfdirelacionadoUuid  // <-- agregado
    ]);
}


    // echo json_encode([
    //     'success' => true,
    //     'total' => number_format((float)$total, 2),
    //     'subtotal' => number_format((float)$subtotal, 2),
    //     'iva' => number_format($iva, 2),
    //     'descripcion' => $descripcion,
    //     'rfc_emisor' => $rfcEmisor,
    //     'razon_social' => $nombreEmisor,
    //     'fecha' => $fecha
    // ]);


// public function procesarXML()
// {
//     header('Content-Type: application/json');

//     if (!isset($_FILES['archivoXML']) || $_FILES['archivoXML']['error'] != 0) {
//         echo json_encode(['success' => false, 'message' => 'Archivo no válido']);
//         exit;
//     }

//     $xml = simplexml_load_file($_FILES['archivoXML']['tmp_name']);
//     if (!$xml) {
//         echo json_encode(['success' => false, 'message' => 'Error al leer el archivo XML']);
//         exit;
//     }

//     $namespaces = $xml->getNamespaces(true);
//     $xml->registerXPathNamespace('cfdi', $namespaces['cfdi'] ?? '');

//     // Registrar namespace tfd (TimbreFiscalDigital)
//     $tfdNamespace = $namespaces['tfd'] ?? 'http://www.sat.gob.mx/TimbreFiscalDigital';
//     $xml->registerXPathNamespace('tfd', $tfdNamespace);

//     // Extraer UUID (Folio Fiscal)
//     $timbres = $xml->xpath('//cfdi:Complemento/tfd:TimbreFiscalDigital');
//     $uuid = '';
//     if ($timbres && isset($timbres[0])) {
//         $uuid = (string) $timbres[0]['UUID'];
//     }

//     // Datos del comprobante
//     $folioFactura = (string) ($xml['Folio'] ?? ''); // Folio de factura
//     $fechaComprobante = (string) ($xml['Fecha'] ?? $xml['fecha']); // Fecha del comprobante
//     $total = (string) ($xml['Total'] ?? $xml['total']);
//     $subtotal = (string) ($xml['SubTotal'] ?? $xml['subTotal']);

//     // Emisor (Proveedor)
//     $emisor = $xml->xpath('//cfdi:Emisor')[0] ?? null;
//     $rfcProveedor = (string) ($emisor['Rfc'] ?? '');
//     $nombreProveedor = strtoupper(trim((string) ($emisor['Nombre'] ?? '')));

//     // Receptor (Empresa)
//     $receptor = $xml->xpath('//cfdi:Receptor')[0] ?? null;
//     $rfcReceptor = (string) ($receptor['Rfc'] ?? '');
//     $nombreReceptor = strtoupper(trim((string) ($receptor['Nombre'] ?? '')));

//     $RFC_EMPRESA = "LSO171005E72";
//     $RAZON_SOCIAL_EMPRESA = "LDR SOLUTIONS";

//     if ($rfcReceptor !== $RFC_EMPRESA || $nombreReceptor !== $RAZON_SOCIAL_EMPRESA) {
//         echo json_encode([
//             'success' => false,
//             'message' => 'Necesitas adjuntar una factura dirigida a LDR SOLUTIONS con RFC LSO171005E72.'
//         ]);
//         exit;
//     }

//     // Concepto
//     $concepto = $xml->xpath('//cfdi:Conceptos/cfdi:Concepto')[0] ?? null;
//     $descripcion = $concepto ? (string) $concepto['Descripcion'] : '';

//     // IVA
//     $iva = 0.00;
//     $traslados = $xml->xpath('//cfdi:Conceptos/cfdi:Concepto/cfdi:Impuestos/cfdi:Traslados/cfdi:Traslado');
//     foreach ($traslados as $traslado) {
//         $impuesto = (string) $traslado['Impuesto'];
//         if ($impuesto === '002') { // IVA
//             $importe = (float) $traslado['Importe'];
//             $iva += $importe;
//         }
//     }

//     echo json_encode([
//         'success' => true,
//         'uuid' => $uuid, // Folio fiscal (UUID)
//         'folio_factura' => $folioFactura, // Folio de factura
//         'fecha_comprobante' => $fechaComprobante, // Fecha del comprobante
//         'total' => number_format((float)$total, 2),
//         'subtotal' => number_format((float)$subtotal, 2),
//         'iva' => number_format($iva, 2),
//         'descripcion' => $descripcion,
//         'rfc_proveedor' => $rfcProveedor,
//         'proveedor' => $nombreProveedor,
//     ]);
// }




    public function procesarXMLVuelo()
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

        // Espacios de nombres (CFDI)
        $namespaces = $xml->getNamespaces(true);
        $xml->registerXPathNamespace('cfdi', $namespaces['cfdi'] ?? '');

        // Extraer datos
        $emisor = $xml->xpath('//cfdi:Emisor')[0] ?? null;
        $total = (string) ($xml['Total'] ?? $xml['total']);
        $subtotal = (string) ($xml['SubTotal'] ?? $xml['subTotal']);
        $fecha = (string) ($xml['Fecha'] ?? $xml['fecha']);

        // Validación del emisor
        $rfcEmisor = (string) ($emisor['Rfc'] ?? '');
        $nombreEmisor = strtoupper(trim((string) ($emisor['Nombre'] ?? '')));

        // Validar RFC y razón social correctos
        $RFC_EMPRESA = "LSO171005E72";
        $RAZON_SOCIAL_EMPRESA = "LDR SOLUTIONS";



        $receptor = $xml->xpath('//cfdi:Receptor')[0] ?? null;
        // ...
        $rfcReceptor = (string) ($receptor['Rfc'] ?? '');
        $nombreReceptor = strtoupper(trim((string) ($receptor['Nombre'] ?? '')));

        if ($rfcReceptor !== $RFC_EMPRESA || $nombreReceptor !== $RAZON_SOCIAL_EMPRESA) {
            echo json_encode([
                'success' => false,
                'message' => 'Necesitas adjuntar una factura dirigida a LDR SOLUTIONS con RFC LSO171005E72.'
            ]);
            exit;
        }



        // Todo correcto
        echo json_encode([
            'success' => true,
            'total' => number_format((float)$total, 2),
            'subtotal' => number_format((float)$subtotal, 2),
            'rfc_emisor' => $rfcEmisor,
            'razon_social' => $nombreEmisor,
            'fecha' => $fecha
        ]);
    }


    public function setFacturasHotel()
    {
        // Validar archivo XML
        if (isset($_FILES['xml']) && $_FILES['xml']['error'] == 0) {

            $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
            $fechaHora = date('Ymd_His');
            $directorio = 'Assets/uploads/facturas_vuelos_hotel/';
            $intIdSolicitud = intval($_POST['tramo_id']); // Ahora sí el ID correcto

            $intIdViatico = intval($_POST['idviatico']); // Ahora sí el ID correcto
            $totalComprobado = $_POST['totalComprobado']; // Ahora sí el ID correcto

            if (!file_exists($directorio)) {
                mkdir($directorio, 0777, true);
            }

            // ---- Guardar XML ----
            $extensionXml = pathinfo($_FILES['xml']['name'], PATHINFO_EXTENSION);
            $nombreXml = 'hotel_' . $intIdSolicitud . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionXml;
            $rutaXml = $directorio . $nombreXml;
            $tmpXml = $_FILES['xml']['tmp_name'];

            if (!move_uploaded_file($tmpXml, $rutaXml)) {
                echo json_encode(["status" => false, "msg" => "Error al mover el archivo XML."], JSON_UNESCAPED_UNICODE);
                return;
            }

            // ---- Guardar PDF (opcional) ----
            $nombrePdf = null;

            if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] == 0) {
                $extensionPdf = pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION);
                $nombrePdf = 'hotel_' . $intIdSolicitud . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionPdf;
                $rutaPdf = $directorio . $nombrePdf;
                $tmpPdf = $_FILES['pdf']['tmp_name'];

                if (!move_uploaded_file($tmpPdf, $rutaPdf)) {
                    echo json_encode(["status" => false, "msg" => "Error al mover el archivo PDF."], JSON_UNESCAPED_UNICODE);
                    return;
                }
            }

            // ---- Obtener otros datos enviados ----


            // $fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : '';

            $proveedor = isset($_POST['proveedor']) ? trim($_POST['proveedor']) : '';
            $rfc = isset($_POST['rfc']) ? trim($_POST['rfc']) : '';
            $concepto = isset($_POST['concepto']) ? trim($_POST['concepto']) : '';
            $subtotal = isset($_POST['subtotal']) ? floatval($_POST['subtotal']) : 0;
            $iva = isset($_POST['iva']) ? floatval($_POST['iva']) : 0;
            $total = isset($_POST['total']) ? floatval($_POST['total']) : 0;
            $uuid = isset($_POST['uuid']) ? trim($_POST['uuid']) : '';
            $folio = isset($_POST['folio']) ? trim($_POST['folio']) : '';
            // $fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : '';


            $fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : '';
             $tiporelacion = isset($_POST['tiporelacion']) ? trim($_POST['tiporelacion']) : '';
              $cfdirelacionado = isset($_POST['cfdirelacionado']) ? trim($_POST['cfdirelacionado']) : '';

if (!empty($fecha)) {
    // Convertir "2025-07-07T11:40:53" → "2025-07-07 11:40:53"
    $fechaFormateada = str_replace("T", " ", $fecha);
} else {
    $fechaFormateada = null; // o la fecha actual con date("Y-m-d H:i:s")
}

    


            // ---- Guardar en base de datos ----
            $insertC = $this->model->insertComprobanteXmlHotel(
                $intIdSolicitud,
                $nombreXml,
                $nombrePdf,
                $proveedor,
                $rfc,
                $concepto,
                $subtotal,
                $iva,
                $total,
                $uuid,
                $folio,
                $fechaFormateada,
                $tiporelacion,
                $cfdirelacionado
            );


            $update = $this->model->updateTotalComprobadoHotel(
                $intIdViatico,
                $totalComprobado
            );

            if ($insertC) {
                $arrResponse = ["status" => true, "msg" => "Comprobante de hotel guardado."];
            } else {
                $arrResponse = ["status" => false, "msg" => "Error al guardar en la base de datos."];
            }
        } else {
            $arrResponse = ["status" => false, "msg" => "No se recibió ningún archivo XML."];
        }

        echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
    }


    public function setFacturasVuelo()
    {
        // Validar archivo XML
        if (isset($_FILES['xml']) && $_FILES['xml']['error'] == 0) {

            $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
            $fechaHora = date('Ymd_His');
            $directorio = 'Assets/uploads/facturas_vuelos_hotel/';
            $intIdSolicitud = intval($_POST['tramo_id']); // Ahora sí el ID correcto

            $intIdViatico = intval($_POST['idviatico']); // Ahora sí el ID correcto
            $totalComprobado = $_POST['totalComprobado']; // Ahora sí el ID correcto

            $idSolicitudTramo = $_POST['idsolicitud']; // Ahora sí el ID correcto


            if (!file_exists($directorio)) {
                mkdir($directorio, 0777, true);
            }

            // ---- Guardar XML ----
            $extensionXml = pathinfo($_FILES['xml']['name'], PATHINFO_EXTENSION);
            $nombreXml = 'vuelo_' . $$intIdViatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionXml;
            $rutaXml = $directorio . $nombreXml;
            $tmpXml = $_FILES['xml']['tmp_name'];

            if (!move_uploaded_file($tmpXml, $rutaXml)) {
                echo json_encode(["status" => false, "msg" => "Error al mover el archivo XML."], JSON_UNESCAPED_UNICODE);
                return;
            }

            // ---- Guardar PDF (opcional) ----
            $nombrePdf = null;

            if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] == 0) {
                $extensionPdf = pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION);
                $nombrePdf = 'vuelo_' . $$intIdViatico . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extensionPdf;
                $rutaPdf = $directorio . $nombrePdf;
                $tmpPdf = $_FILES['pdf']['tmp_name'];

                if (!move_uploaded_file($tmpPdf, $rutaPdf)) {
                    echo json_encode(["status" => false, "msg" => "Error al mover el archivo PDF."], JSON_UNESCAPED_UNICODE);
                    return;
                }
            }

            // ---- Obtener otros datos enviados ----
            $total = isset($_POST['total']) ? floatval($_POST['total']) : 0;
            $subtotal = isset($_POST['subtotal']) ? floatval($_POST['subtotal']) : 0;
            $fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : '';
            $rfc = isset($_POST['rfc_emisor']) ? trim($_POST['rfc_emisor']) : '';

            // ---- Guardar en base de datos ----
            $insertC = $this->model->insertComprobanteXmlVuelo(
                $idSolicitudTramo,
                $nombreXml,
                $nombrePdf,
                $total,
                $subtotal,
                $fecha,
                $rfc
            );


            $update = $this->model->updateTotalComprobadoVuelo(
                $intIdViatico,
                $totalComprobado
            );

            if ($insertC) {
                $arrResponse = ["status" => true, "msg" => "Comprobante de hotel guardado."];
            } else {
                $arrResponse = ["status" => false, "msg" => "Error al guardar en la base de datos."];
            }
        } else {
            $arrResponse = ["status" => false, "msg" => "No se recibió ningún archivo XML."];
        }

        echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
    }




    public function downloadZipAmbos()
{
    $idviatico = intval($_POST['idviatico'] ?? 0);
    if ($idviatico <= 0) {
        http_response_code(400);
        exit('ID inválido');
    }

    $comprobantes = $this->model->descargarDocumentosAmbos($idviatico);

    if (empty($comprobantes)) {
        http_response_code(404);
        exit('No se encontraron comprobantes');
    }

    $zip = new ZipArchive();
    $nombreZip = tempnam(sys_get_temp_dir(), 'viatico_') . '.zip';

    if ($zip->open($nombreZip, ZipArchive::CREATE) !== TRUE) {
        http_response_code(500);
        exit('Error al crear el archivo ZIP');
    }

    foreach ($comprobantes as $solicitud) {
        $folio = $solicitud['folio'] ?: 'sin_folio_' . $solicitud['idsolicitud'];
        $baseFolder = $folio . '/';

        /** ===== HOTEL ===== */
        if (!empty($solicitud['hoteles']) && is_array($solicitud['hoteles'])) {
            $hotelFolder = $baseFolder . 'hotel/';
            foreach ($solicitud['hoteles'] as $hotel) {
                // Comprobante de hotel
                if (!empty($hotel['comprobante'])) {
                    $rutaHotel = 'Assets/uploads/comprobantes_hoteles/' . $hotel['comprobante'];
                    if (file_exists($rutaHotel)) {
                        $zip->addFile($rutaHotel, $hotelFolder . basename($rutaHotel));
                    }
                }
                // XML del hotel
                if (!empty($hotel['nombrexml'])) {
                    $rutaXml = 'Assets/uploads/facturas_vuelos_hotel/' . $hotel['nombrexml'];
                    if (file_exists($rutaXml)) {
                        $zip->addFile($rutaXml, $hotelFolder . basename($rutaXml));
                    }
                }
                // PDF del hotel
                if (!empty($hotel['nombrepdf'])) {
                    $rutaPdf = 'Assets/uploads/facturas_vuelos_hotel/' . $hotel['nombrepdf'];
                    if (file_exists($rutaPdf)) {
                        $zip->addFile($rutaPdf, $hotelFolder . basename($rutaPdf));
                    }
                }
            }
        }

        /** ===== VUELOS ===== */
        $vueloFolder = $baseFolder . 'vuelos/';

        // Comprobante de vuelo principal
        if (!empty($solicitud['comprobante'])) {
            $rutaComprobanteVuelo = 'Assets/uploads/comprobantes_vuelos/' . $solicitud['comprobante'];
            if (file_exists($rutaComprobanteVuelo)) {
                $zip->addFile($rutaComprobanteVuelo, $vueloFolder . basename($rutaComprobanteVuelo));
            }
        }

        // Facturas de vuelo
        if (!empty($solicitud['facturas']) && is_array($solicitud['facturas'])) {
            $facturasFolder = $vueloFolder . 'facturas_cargadas/';
            foreach ($solicitud['facturas'] as $factura) {
                if (!empty($factura['rutaxml'])) {
                    $rutaXml = 'Assets/uploads/facturas_vuelos/' . $factura['rutaxml'];
                    if (file_exists($rutaXml)) {
                        $zip->addFile($rutaXml, $facturasFolder . basename($rutaXml));
                    }
                }
                if (!empty($factura['rutapdf'])) {
                    $rutaPdf = 'Assets/uploads/facturas_vuelos/' . $factura['rutapdf'];
                    if (file_exists($rutaPdf)) {
                        $zip->addFile($rutaPdf, $facturasFolder . basename($rutaPdf));
                    }
                }
            }
        }
    }

    $zip->close();

    // Descargar
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="viatico_' . $idviatico . '.zip"');
    header('Content-Length: ' . filesize($nombreZip));
    ob_clean();
    flush();
    readfile($nombreZip);
    unlink($nombreZip);
    exit;
}



public function downloadZipVuelo()
{
    $idviatico = intval($_POST['idviatico'] ?? 0);
    if ($idviatico <= 0) {
        http_response_code(400);
        exit('ID inválido');
    }

    $comprobantes = $this->model->descargarDocumentosVuelo($idviatico);
    if (empty($comprobantes)) {
        http_response_code(404);
        exit('No se encontraron comprobantes');
    }

    $zip = new ZipArchive();
    $nombreZip = tempnam(sys_get_temp_dir(), 'viatico_') . '.zip';

    if ($zip->open($nombreZip, ZipArchive::CREATE) !== TRUE) {
        http_response_code(500);
        exit('Error al crear el archivo ZIP');
    }

    foreach ($comprobantes as $comp) {
        $folio = $comp['folio'] ?: 'sin_folio_' . $comp['idsolicitud'];
        $baseFolder = $folio . '/';

        // ✅ Agregar comprobante de vuelo a la raíz de la carpeta del folio
        if (!empty($comp['comprobante'])) {
            $rutaComprobante = 'Assets/uploads/comprobantes_vuelos/' . $comp['comprobante'];
            if (file_exists($rutaComprobante)) {
                $zip->addFile($rutaComprobante, $baseFolder . basename($rutaComprobante));
            }
        }

        // ✅ Agregar facturas dentro de facturas_cargadas/
        if (!empty($comp['facturas']) && is_array($comp['facturas'])) {
            $facturasFolder = $baseFolder . 'facturas_cargadas/';
            foreach ($comp['facturas'] as $factura) {
                if (!empty($factura['rutaxml'])) {
                    $rutaXML = 'Assets/uploads/facturas_vuelos/' . $factura['rutaxml'];
                    if (file_exists($rutaXML)) {
                        $zip->addFile($rutaXML, $facturasFolder . basename($rutaXML));
                    }
                }
                if (!empty($factura['rutapdf'])) {
                    $rutaPDF = 'Assets/uploads/facturas_vuelos/' . $factura['rutapdf'];
                    if (file_exists($rutaPDF)) {
                        $zip->addFile($rutaPDF, $facturasFolder . basename($rutaPDF));
                    }
                }
            }
        }
    }

    $zip->close();

    // Descargar
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="viatico_' . $idviatico . '.zip"');
    header('Content-Length: ' . filesize($nombreZip));
    ob_clean();
    flush();
    readfile($nombreZip);
    unlink($nombreZip);
    exit;
}




public function downloadZipHotel()
{
    $idviatico = intval($_POST['idviatico'] ?? 0);
    if ($idviatico <= 0) {
        http_response_code(400);
        exit('ID inválido');
    }

    $comprobantes = $this->model->descargarDocumentosHotel($idviatico);
    if (empty($comprobantes)) {
        http_response_code(404);
        exit('No se encontraron comprobantes');
    }

    $zip = new ZipArchive();
    $nombreZip = tempnam(sys_get_temp_dir(), 'viatico_') . '.zip';

    if ($zip->open($nombreZip, ZipArchive::CREATE) !== TRUE) {
        http_response_code(500);
        exit('Error al crear el archivo ZIP');
    }

    foreach ($comprobantes as $comp) {
        // ✅ Si no hay folio pero sí comprobante, generar folio aleatorio
        $folio = !empty($comp['folio']) ? $comp['folio'] : (!empty($comp['comprobante']) ? 'HOTEL-' . strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6)) : 'sin_folio_' . $comp['idsolicitud']);
        $baseFolder = $folio . '/';

        // ✅ Agregar comprobante si existe
        if (!empty($comp['comprobante'])) {
            $rutaComprobante = 'Assets/uploads/comprobantes_hoteles/' . $comp['comprobante'];
            if (file_exists($rutaComprobante)) {
                $zip->addFile($rutaComprobante, $baseFolder . basename($rutaComprobante));
            }
        }

        // ✅ Agregar XML si existe
        if (!empty($comp['nombrexml'])) {
            $rutaXML = 'Assets/uploads/facturas_vuelos_hotel/' . $comp['nombrexml'];
            if (file_exists($rutaXML)) {
                $zip->addFile($rutaXML, $baseFolder . basename($rutaXML));
            }
        }

        // ✅ Agregar PDF si existe
        if (!empty($comp['nombrepdf'])) {
            $rutaPDF = 'Assets/uploads/facturas_vuelos_hotel/' . $comp['nombrepdf'];
            if (file_exists($rutaPDF)) {
                $zip->addFile($rutaPDF, $baseFolder . basename($rutaPDF));
            }
        }
    }

    $zip->close();

    // Descargar el ZIP
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="viatico_' . $idviatico . '_hoteles.zip"');
    header('Content-Length: ' . filesize($nombreZip));
    ob_clean();
    flush();
    readfile($nombreZip);
    unlink($nombreZip);
    exit;
}












    // public function guardarFacturasTramo(){
    //     dep($_POST);
    // }


    public function guardarFacturasTramo()
{



 
    if ($_POST['accion'] !== 'guardarFacturas') {
        echo json_encode(['status' => false, 'msg' => 'Acción no válida']);
        return;
    }

       $idvitico = intval($_POST['idvitico'] ?? 0);
    $tramoid = intval($_POST['tramoid'] ?? 0);
    $subtotal = floatval($_POST['subtotal'] ?? 0);
    $iva = floatval($_POST['iva'] ?? 0);
    $total = floatval($_POST['total'] ?? 0);

        $tcGlobal = floatval($_POST['tcGlobal'] ?? 0);

        


$updateTtales = $this->model->updateTotales($tramoid, $subtotal, $iva, $total);

$updateTtalesss = $this->model->updateTotalesPrincipal($idvitico, $tcGlobal);//Se actualiza a la tabla principal total comprobado

    $facturas = [];

    // Cantidad de facturas (basado en archivos subidos)
    $cantidad = count($_POST['facturas']);



    for ($i = 0; $i < $cantidad; $i++) {
        $descripcion = $_POST['facturas'][$i]['descripcion'] ?? '';
        $s = floatval($_POST['facturas'][$i]['subtotal'] ?? 0);
        $i_ = floatval($_POST['facturas'][$i]['iva'] ?? 0);
        $t = floatval($_POST['facturas'][$i]['total'] ?? 0);




          
            $fecha_comprobante =  $_POST['facturas'][$i]['fecha_comprobante'] ?? '';

if (!empty($fecha_comprobante)) {
    // Convertir "2025-07-07T11:40:53" → "2025-07-07 11:40:53"
    $fechaFormateada = str_replace("T", " ", $fecha_comprobante);
} else {
    $fechaFormateada = null; // o la fecha actual con date("Y-m-d H:i:s")
}




            $folio_factura = $_POST['facturas'][$i]['folio_factura'] ?? '';
              $proveedor = $_POST['facturas'][$i]['proveedor'] ?? '';
                $rfc_proveedor = $_POST['facturas'][$i]['rfc_proveedor'] ?? '';
                  $uuid = $_POST['facturas'][$i]['uuid'] ?? '';
                       $tiporelacion = $_POST['facturas'][$i]['tiporelacion'] ?? '';
                       $cfdirelacionado = $_POST['facturas'][$i]['cfdirelacionado'] ?? '';

        

        // Archivos
        $xmlFile = $_FILES['facturas']['name'][$i]['xml'] ?? null;
        $xmlTmp = $_FILES['facturas']['tmp_name'][$i]['xml'] ?? null;

        $pdfFile = $_FILES['facturas']['name'][$i]['pdf'] ?? null;
        $pdfTmp = $_FILES['facturas']['tmp_name'][$i]['pdf'] ?? null;

        $directorio = 'Assets/uploads/facturas_vuelos/';
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }


        $xmlNombreFinal = null;
        $pdfNombreFinal = null;
        $codigoAleatorio = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        $fechaHora = date('Ymd_His');

        // Guardar XML
        if ($xmlTmp && $xmlFile) {
            $extXml = pathinfo($xmlFile, PATHINFO_EXTENSION);
            $xmlNombreFinal = 'vueloxml_' . $tramoid . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extXml;
            $rutaXmlDestino = $directorio . $xmlNombreFinal;

            if (!move_uploaded_file($xmlTmp, $rutaXmlDestino)) {
                echo json_encode(['status' => false, 'msg' => 'Error al mover archivo XML.']);
                return;
            }
        }

        // Guardar PDF
        if ($pdfTmp && $pdfFile) {
            $extPdf = pathinfo($pdfFile, PATHINFO_EXTENSION);
            $pdfNombreFinal = 'vuelopdf_' . $tramoid . '_' . $fechaHora . '_' . $codigoAleatorio . '.' . $extPdf;
            $rutaPdfDestino = $directorio . $pdfNombreFinal;

            if (!move_uploaded_file($pdfTmp, $rutaPdfDestino)) {
                echo json_encode(['status' => false, 'msg' => 'Error al mover archivo PDF.']);
                return;
            }
        }


        // Guarda la factura en arreglo para insertar en base de datos después
        $facturas[] = [
            'tramoid' => $tramoid,
            'descripcion' => $descripcion,
            'subtotal' => $s,
            'iva' => $i_,
            'total' => $t,
            'xml' => $xmlNombreFinal,
            'pdf' => $pdfNombreFinal,
            'fecha_comprobante' => $fechaFormateada,
            'folio_factura' => $folio_factura,
            'proveedor' => $proveedor,
            'rfc_proveedor' => $rfc_proveedor,
            'uuid' => $uuid,
            'tiporelacion' => $tiporelacion,
            'cfdirelacionado' => $cfdirelacionado
        ];
    }



    // Aquí puedes hacer un insert en lote o uno por uno:
foreach ($facturas as $factura) {
    $this->model->insertFacturasVuelos(
        $factura['tramoid'],
        $factura['descripcion'],
        $factura['subtotal'],
        $factura['iva'],
        $factura['total'],
        $factura['xml'],
        $factura['pdf'],
        $factura['fecha_comprobante'],
        $factura['folio_factura'],
        $factura['proveedor'],
        $factura['rfc_proveedor'],
        $factura['uuid'],
        $factura['tiporelacion'],
        $factura['cfdirelacionado']

    );
}

    echo json_encode(['status' => true, 'msg' => 'Facturas guardadas correctamente']);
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




}
