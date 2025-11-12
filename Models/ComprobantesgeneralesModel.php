<?php

class ComprobantesgeneralesModel extends Mysql
{
	public $intIdcategoria;
	public $strCategoria;
	//public $strDescripcion;
	public $intStatus;
	public $strPortada;
	public $strRuta;
	public $intViaticoid;

	public $strCodigosolicitud;
	public $intUsuarioid;
	public $strNombreusuario;
	public $intlistCentrosCosto;
	public $strFecha_salida;
	public $strFecha_regreso;
	public $strMotivo;
	public $strDescripcion;
	public $strLugardestino;
	public $strFechacreacion;
	public $intEstado;
	public $intActualizadopor;
	public $strTotal;
	public $intDias;
	public $strComentarios;
	public $intConcepto;
	public $intConceptoid;
	public $strRutaxml;
	public $stRrutapdf;
	public $strUuid;
	public $strFoliofical;
	public $strFechacomprobante;
	public $strRfcproveedor;
	public $strProveedor;
	public $strRfcemisor;
	public $strSubtotal;
	public $strFechafactura;
	public $intIdComprobante;
	public $strComentario;
	public $strTipo;
	public $strsubTotal;
	public $strIva;
	public $strDia;
	public $strConceptoTexto;
	public $uuid;
	public $strTiporelacion;
	public $strCfdirelacionado;
	public $strTipo_comprobante;
	public $strLugarexpedicion;

	public function __construct()
	{
		parent::__construct();
	}

	public function insertViaticosgeneral(string $codigo_solicitud, int $usuarioid, string $nombreusuario, int $centrocostoid, string $fecha_salida, string $fecha_regreso, string $motivo, string $descripcion, string $lugar_destino, string $fechacreacion, int $estado, string $actualizado_por, string $total, int $dias)
	{

		$return = 0;
		$this->strCodigosolicitud = $codigo_solicitud;
		$this->intUsuarioid = $usuarioid;
		$this->strNombreusuario = $nombreusuario;
		$this->intlistCentrosCosto = $centrocostoid;
		$this->strFecha_salida = $fecha_salida;
		$this->strFecha_regreso = $fecha_regreso;
		$this->strMotivo = $motivo;
		$this->strDescripcion = $descripcion;
		$this->strLugardestino = $lugar_destino;
		$this->strFechacreacion = $fechacreacion;
		$this->intEstado = $estado;
		$this->intActualizadopor = $actualizado_por;
		$this->strTotal = $total;
		$this->intDias = $dias;

		// $sql = "SELECT * FROM  viaticos_generales WHERE usuarioid = '{$this->intUsuarioid}' ";
		// $request = $this->select_all($sql);

		// if(empty($request))
		// {
		$query_insert  = "INSERT INTO viaticos_generales(codigo_solicitud,usuarioid,nombreusuario,centrocostoid,fecha_salida,fecha_regreso,motivo,descripcion,lugar_destino,fechacreacion,estado,actualizado_por,total,dias) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$arrData = array(
			$this->strCodigosolicitud,
			$this->intUsuarioid,
			$this->strNombreusuario,
			$this->intlistCentrosCosto,
			$this->strFecha_salida,
			$this->strFecha_regreso,
			$this->strMotivo,
			$this->strDescripcion,
			$this->strLugardestino,
			$this->strFechacreacion,
			$this->intEstado,
			$this->intActualizadopor,
			$this->strTotal,
			$this->intDias
		);
		$request_insert = $this->insert($query_insert, $arrData);
		$return = $request_insert;
		// }else{
		// 	$return = "exist";
		// }
		return $return;
	}

	public function generarCodigoSolicitud()
	{
		$fecha = date('Ymd'); // 20250606
		$prefijo = 'SOL-VG' . $fecha . '-';

		$sql = "SELECT codigo_solicitud FROM viaticos_generales 
            WHERE codigo_solicitud LIKE '$prefijo%' 
            ORDER BY codigo_solicitud DESC 
            LIMIT 1";

		$result = $this->select($sql);
		$numero = 1;

		if (!empty($result)) {
			$ultimoCodigo = $result['codigo_solicitud'];
			$ultimoNumero = (int)substr($ultimoCodigo, -4);
			$numero = $ultimoNumero + 1;
		}

		return $prefijo . str_pad($numero, 4, '0', STR_PAD_LEFT); // VIA-20250606-0004

	}


// 	public function verificarUUID($uuid) {
//     $this->uuid = $uuid;

// 	$sql = "SELECT * FROM comprobantes_viaticos_generales WHERE uuid = '{$this->uuid}' ";

// 	$request = $this->select_all($sql);
//     return $request ? true : false;
// }


// public function verificarUUIDyFecha($uuid, $fechaComprobante, $idviatico)
// {
//     // 0) Normalizar fecha del XML a 'Y-m-d'
//     $fechaFactura = $this->normalizarFecha($fechaComprobante);
//     if ($fechaFactura === null) {
//         return [
//             'ok' => false,
//             'code' => 'INVALID_INVOICE_DATE',
//             'message' => 'La fecha del comprobante no es válida.',
//         ];
//     }

//     // 1) UUID duplicado
//     $uuidEsc = $uuid ;
//     $sqlDup = "SELECT 1 FROM comprobantes_viaticos_generales WHERE uuid = '{$uuidEsc}' LIMIT 1";
//     $dup = $this->select_all($sqlDup);
//     if (!empty($dup)) {
//         return [
//             'ok' => false,
//             'code' => 'DUPLICATE_UUID',
//             'message' => 'Esta factura ya fue registrada en nuestra base de datos.',
//             'uuid' => $uuid,
//             'fechaFactura' => $fechaFactura,
//         ];
//     }

//     // 2) Fechas del viático + bandera subir_facturas
//     $id = (int)$idviatico;
//     $sqlV = "SELECT fecha_salida, fecha_regreso, subir_facturas 
//              FROM viaticos_generales 
//              WHERE idviatico = {$id} 
//              LIMIT 1";
//     $rowV = $this->select_all($sqlV);

//     if (empty($rowV) || empty($rowV[0]['fecha_salida']) || empty($rowV[0]['fecha_regreso'])) {
//         return [
//             'ok' => false,
//             'code' => 'MISSING_TRIP_DATES',
//             'message' => 'No se encontraron las fechas de salida y/o regreso del viático.',
//         ];
//     }

//     $fechaSalida   = $rowV[0]['fecha_salida'];   // 'YYYY-MM-DD'
//     $fechaRegreso  = $rowV[0]['fecha_regreso'];  // 'YYYY-MM-DD'
//     $subirFacturas = strtoupper(trim((string)($rowV[0]['subir_facturas'] ?? ''))); // 'SI' / 'NO' / null
//     $bypassFechas  = ($subirFacturas === 'SI');

//     try {
//         $dtSalida   = new DateTime($fechaSalida);
//         $dtRegreso  = new DateTime($fechaRegreso);
//         $dtFactura  = new DateTime($fechaFactura);
//         $hoy        = new DateTime('today');

//         // Límites
//         $limiteSubidaNatural  = (clone $dtRegreso)->modify('+5 days');           // 5 días NATURALES p/subir (hoy)
//         $limiteFacturaHabiles = $this->addBusinessDays($dtRegreso, 5);           // 5 días HÁBILES p/fecha de factura

//         // Meses permitidos por política
//         $mesRegreso          = $dtRegreso->format('Y-m');
//         $mesSiguienteRegreso = (clone $dtRegreso)->modify('first day of next month')->format('Y-m');
//         $mesFactura          = $dtFactura->format('Y-m');
//     } catch (Exception $e) {
//         return [
//             'ok' => false,
//             'code' => 'INVALID_DATES',
//             'message' => 'No fue posible interpretar las fechas para validación.',
//         ];
//     }

//     // 3) Siempre: no permitir antes de la salida
//     if ($dtFactura < $dtSalida) {
//         return [
//             'ok' => false,
//             'code' => 'INVOICE_BEFORE_START',
//             'message' => 'La fecha del comprobante es anterior a la fecha de salida del viaje.',
//             'fechaFactura' => $dtFactura->format('Y-m-d'),
//             'fecha_salida' => $dtSalida->format('Y-m-d'),
//             'bypass'       => $bypassFechas,
//         ];
//     }

//     // 4) Si la factura está dentro del periodo del viaje -> OK
//     if ($dtFactura >= $dtSalida && $dtFactura <= $dtRegreso) {
//         // Si NO hay bypass, validar además la ventana de subida (hoy)
//         if (!$bypassFechas && $hoy > $limiteSubidaNatural) {
//             return [
//                 'ok' => false,
//                 'code' => 'WINDOW_EXPIRED',
//                 'message' => 'Has superado 5 días naturales después de la fecha de regreso; ya no puedes subir comprobantes.',
//                 'fechaRegreso' => $dtRegreso->format('Y-m-d'),
//                 'limite'       => $limiteSubidaNatural->format('Y-m-d'),
//                 'hoy'          => $hoy->format('Y-m-d'),
//             ];
//         }

//         return [
//             'ok' => true,
//             'code' => 'OK',
//             'message' => 'Validación exitosa (dentro del periodo del viaje).',
//             'uuid' => $uuid,
//             'fechaFactura' => $dtFactura->format('Y-m-d'),
//             'fecha_salida' => $dtSalida->format('Y-m-d'),
//             'fecha_regreso' => $dtRegreso->format('Y-m-d'),
//             'limiteSubida' => $limiteSubidaNatural->format('Y-m-d'),
//             'bypass'       => $bypassFechas,
//         ];
//     }

//     // 5) Fuera del viaje: aplicar reglas según bypass
//     if ($bypassFechas) {
//         // Con bypass: NO checar 5 días (ni naturales ni hábiles).
//         // Solo validar mes permitido (mismo mes del regreso o mes siguiente).
//         if ($mesFactura === $mesRegreso || $mesFactura === $mesSiguienteRegreso) {
//             return [
//                 'ok' => true,
//                 'code' => 'OK',
//                 'message' => 'Validación exitosa (bypass activo: mes del regreso o mes siguiente).',
//                 'uuid' => $uuid,
//                 'fechaFactura' => $dtFactura->format('Y-m-d'),
//                 'mes_regreso'  => $mesRegreso,
//                 'mes_siguiente_permitido' => $mesSiguienteRegreso,
//                 'bypass'       => true,
//             ];
//         }

//         return [
//             'ok' => false,
//             'code' => 'MONTH_OUT_OF_RANGE',
//             'message' => 'Con permiso de subir facturas activo, solo se aceptan comprobantes del mismo mes de la fecha de regreso o del mes siguiente.',
//             'fechaFactura' => $dtFactura->format('Y-m-d'),
//             'mesesPermitidos' => [
//                 'mismoMes'     => $mesRegreso,
//                 'mesSiguiente' => $mesSiguienteRegreso,
//             ],
//             'bypass'       => true,
//         ];
//     } else {
//         // Sin bypass: validar ventana de subida por política (hoy)
//         if ($hoy > $limiteSubidaNatural) {
//             return [
//                 'ok' => false,
//                 'code' => 'WINDOW_EXPIRED',
//                 'message' => 'Has superado 5 días naturales después de la fecha de regreso; ya no puedes subir comprobantes.',
//                 'fechaRegreso' => $dtRegreso->format('Y-m-d'),
//                 'limite'       => $limiteSubidaNatural->format('Y-m-d'),
//                 'hoy'          => $hoy->format('Y-m-d'),
//             ];
//         }

//         // Aceptar si está dentro de 5 días HÁBILES posteriores al regreso
//         if ($dtFactura > $dtRegreso && $dtFactura <= $limiteFacturaHabiles) {
//             return [
//                 'ok' => true,
//                 'code' => 'OK',
//                 'message' => 'Validación exitosa (dentro de 5 días hábiles posteriores a la fecha de regreso).',
//                 'uuid' => $uuid,
//                 'fechaFactura' => $dtFactura->format('Y-m-d'),
//                 'fecha_regreso' => $dtRegreso->format('Y-m-d'),
//                 'limiteFacturaHabiles' => $limiteFacturaHabiles->format('Y-m-d'),
//                 'limiteSubida' => $limiteSubidaNatural->format('Y-m-d'),
//                 'bypass'       => false,
//             ];
//         }

//         // Si no está en 5 hábiles, permitir por mes del regreso o mes siguiente
//         if ($mesFactura === $mesRegreso || $mesFactura === $mesSiguienteRegreso) {
//             return [
//                 'ok' => true,
//                 'code' => 'OK',
//                 'message' => 'Validación exitosa (mismo mes de la fecha de regreso o mes siguiente).',
//                 'uuid' => $uuid,
//                 'fechaFactura' => $dtFactura->format('Y-m-d'),
//                 'mes_regreso'  => $mesRegreso,
//                 'mes_siguiente_permitido' => $mesSiguienteRegreso,
//                 'limiteSubida' => $limiteSubidaNatural->format('Y-m-d'),
//                 'bypass'       => false,
//             ];
//         }

//         // Fuera de todo
//         return [
//             'ok' => false,
//             'code' => 'INVOICE_OUT_OF_ALLOWED_RANGE',
//             'message' => 'Solo se aceptan comprobantes dentro del periodo del viaje, dentro de 5 días hábiles posteriores al regreso, o del mismo mes del regreso / mes siguiente.',
//             'fechaFactura' => $dtFactura->format('Y-m-d'),
//             'fecha_salida' => $dtSalida->format('Y-m-d'),
//             'fecha_regreso' => $dtRegreso->format('Y-m-d'),
//             'limiteFacturaHabiles' => $limiteFacturaHabiles->format('Y-m-d'),
//             'mesesPermitidos' => [
//                 'mismoMes'     => $mesRegreso,
//                 'mesSiguiente' => $mesSiguienteRegreso,
//             ],
//             'limiteSubida' => $limiteSubidaNatural->format('Y-m-d'),
//             'bypass'       => false,
//         ];
//     }
// }


public function verificarUUIDyFecha($uuid, $fechaComprobante, $idviatico)
{
    // 0) Normalizar fecha del XML a 'Y-m-d'
    $fechaFactura = $this->normalizarFecha($fechaComprobante);
    if ($fechaFactura === null) {
        return [
            'ok'      => false,
            'code'    => 'INVALID_INVOICE_DATE',
            'message' => 'La fecha del comprobante no es válida.',
        ];
    }

    // 1) UUID duplicado
    $uuidEsc = $uuid;
    $sqlDup  = "SELECT 1 FROM comprobantes_viaticos_generales WHERE uuid = '{$uuidEsc}' LIMIT 1";
    $dup     = $this->select_all($sqlDup);

    if (!empty($dup)) {
        return [
            'ok'           => false,
            'code'         => 'DUPLICATE_UUID',
            'message'      => 'Esta factura ya fue registrada en nuestra base de datos.',
            'uuid'         => $uuid,
            'fechaFactura' => $fechaFactura,
        ];
    }

    // 2) Fechas del viático + bandera subir_facturas + fechacompras
    $id    = (int)$idviatico;
    $sqlV  = "SELECT fecha_salida, fecha_regreso, subir_facturas, fechacompras
              FROM viaticos_generales 
              WHERE idviatico = {$id} 
              LIMIT 1";
    $rowV  = $this->select_all($sqlV);

    if (
        empty($rowV) || 
        empty($rowV[0]['fecha_salida']) || 
        empty($rowV[0]['fecha_regreso'])
    ) {
        return [
            'ok'      => false,
            'code'    => 'MISSING_TRIP_DATES',
            'message' => 'No se encontraron las fechas de salida y/o regreso del viático.',
        ];
    }

    $fechaSalida    = $rowV[0]['fecha_salida'];                // 'YYYY-MM-DD'
    $fechaRegreso   = $rowV[0]['fecha_regreso'];               // 'YYYY-MM-DD'
    $subirFacturas  = strtoupper(trim((string)($rowV[0]['subir_facturas'] ?? ''))); // 'SI' / 'NO' / null
    $fechaComprasDb = $rowV[0]['fechacompras'] ?? null;        // 'YYYY-MM-DD HH:ii:ss' o null
    $bypassFechas   = ($subirFacturas === 'SI');

    try {
        $dtSalida   = new DateTime($fechaSalida);
        $dtRegreso  = new DateTime($fechaRegreso);
        $dtFactura  = new DateTime($fechaFactura);
        $hoy        = new DateTime('today');

        // === Límites basados en FECHA_REGRESO ===
        $limiteSubidaNaturalRegreso = (clone $dtRegreso)->modify('+5 days');      // 5 días NATURALES p/subir (hoy)
        $limiteFacturaHabiles       = $this->addBusinessDays($dtRegreso, 5);      // 5 días HÁBILES p/fecha de factura

        // === Límites basados en FECHACOMPRAS (si existe) ===
        $dtCompras                  = null;
        $limiteSubidaComprasHabiles = null;

        if (!empty($fechaComprasDb)) {
            $dtCompras = new DateTime($fechaComprasDb);                          // 'YYYY-MM-DD HH:ii:ss'
            $limiteSubidaComprasHabiles = $this->addBusinessDays(
                clone $dtCompras,
                5
            );                                                                    // 5 días HÁBILES desde fechacompras
        }

        // Meses permitidos por política:
        // - mes anterior
        // - mes de la fecha de regreso
        // - mes posterior
        $mesRegreso           = $dtRegreso->format('Y-m');
        $mesSiguienteRegreso  = (clone $dtRegreso)->modify('first day of next month')->format('Y-m');
        $mesAnteriorRegreso   = (clone $dtRegreso)->modify('first day of last month')->format('Y-m');
        $mesFactura           = $dtFactura->format('Y-m');
    } catch (Exception $e) {
        return [
            'ok'      => false,
            'code'    => 'INVALID_DATES',
            'message' => 'No fue posible interpretar las fechas para validación.',
        ];
    }

    // Helper local para saber si la VENTANA para subir comprobantes ya venció
    $ventanaVencida = function() use (
        $bypassFechas, 
        $hoy, 
        $limiteSubidaNaturalRegreso, 
        $limiteSubidaComprasHabiles
    ) {
        if ($bypassFechas) {
            return false; // con bypass no aplican ventanas
        }

        // Bloquea SOLO si:
        // - Ya pasaron los 5 días naturales después de fecha_regreso, Y
        // - (no hay fechacompras) O ya pasaron los 5 días hábiles después de fechacompras
        if (
            $hoy > $limiteSubidaNaturalRegreso &&
            (
                $limiteSubidaComprasHabiles === null ||
                $hoy > $limiteSubidaComprasHabiles
            )
        ) {
            return true;
        }

        return false;
    };

    // 3) (opcional) No permitir antes de la salida
    // Lo dejaste comentado; si quieres seguir permitiendo mes anterior aunque sea antes de la salida, déjalo así.
    /*
    if ($dtFactura < $dtSalida) {
        return [
            'ok'           => false,
            'code'         => 'INVOICE_BEFORE_START',
            'message'      => 'La fecha del comprobante es anterior a la fecha de salida del viaje.',
            'fechaFactura' => $dtFactura->format('Y-m-d'),
            'fecha_salida' => $dtSalida->format('Y-m-d'),
            'bypass'       => $bypassFechas,
        ];
    }
    */

    // 4) Si la factura está dentro del periodo del viaje -> OK (pero revisamos ventana de subida)
    if ($dtFactura >= $dtSalida && $dtFactura <= $dtRegreso) {

        if ($ventanaVencida()) {
            return [
                'ok'      => false,
                'code'    => 'WINDOW_EXPIRED',
                'message' => 'Has superado el plazo permitido para subir comprobantes (después de la fecha de regreso y de la fecha de compras).',
                'fechaRegreso'            => $dtRegreso->format('Y-m-d'),
                'limite_regreso_natural'  => $limiteSubidaNaturalRegreso->format('Y-m-d'),
                'fechacompras'            => $dtCompras ? $dtCompras->format('Y-m-d') : null,
                'limite_compras_habiles'  => $limiteSubidaComprasHabiles ? $limiteSubidaComprasHabiles->format('Y-m-d') : null,
                'hoy'                     => $hoy->format('Y-m-d'),
            ];
        }

        return [
            'ok'             => true,
            'code'           => 'OK',
            'message'        => 'Validación exitosa (dentro del periodo del viaje).',
            'uuid'           => $uuid,
            'fechaFactura'   => $dtFactura->format('Y-m-d'),
            'fecha_salida'   => $dtSalida->format('Y-m-d'),
            'fecha_regreso'  => $dtRegreso->format('Y-m-d'),
            'limiteSubida'   => $limiteSubidaNaturalRegreso->format('Y-m-d'),
            'fechacompras'   => $dtCompras ? $dtCompras->format('Y-m-d') : null,
            'bypass'         => $bypassFechas,
        ];
    }

    // 5) Fuera del viaje: aplicar reglas según bypass
    if ($bypassFechas) {
        // Con bypass: NO checar 5 días (ni naturales ni hábiles).
        // Solo validar mes permitido:
        //   mes anterior, mes del regreso, mes siguiente.
        if (in_array($mesFactura, [$mesAnteriorRegreso, $mesRegreso, $mesSiguienteRegreso], true)) {
            return [
                'ok'      => true,
                'code'    => 'OK',
                'message' => 'Validación exitosa (bypass activo: mes anterior, mes del regreso o mes siguiente).',
                'uuid'    => $uuid,
                'fechaFactura'            => $dtFactura->format('Y-m-d'),
                'mes_anterior'            => $mesAnteriorRegreso,
                'mes_regreso'             => $mesRegreso,
                'mes_siguiente_permitido' => $mesSiguienteRegreso,
                'bypass'                  => true,
            ];
        }

        return [
            'ok'      => false,
            'code'    => 'MONTH_OUT_OF_RANGE',
            'message' => 'Con permiso de subir facturas activo, solo se aceptan comprobantes del mes anterior, del mismo mes de la fecha de regreso o del mes siguiente.',
            'fechaFactura'  => $dtFactura->format('Y-m-d'),
            'mesesPermitidos' => [
                'mesAnterior'  => $mesAnteriorRegreso,
                'mismoMes'     => $mesRegreso,
                'mesSiguiente' => $mesSiguienteRegreso,
            ],
            'bypass' => true,
        ];
    } else {
        // Sin bypass: validar ventana de subida por política (hoy) usando regreso + compras
        if ($ventanaVencida()) {
            return [
                'ok'      => false,
                'code'    => 'WINDOW_EXPIRED',
                'message' => 'Has superado el plazo permitido para subir comprobantes (después de la fecha de regreso y de la fecha de compras).',
                'fechaRegreso'            => $dtRegreso->format('Y-m-d'),
                'limite_regreso_natural'  => $limiteSubidaNaturalRegreso->format('Y-m-d'),
                'fechacompras'            => $dtCompras ? $dtCompras->format('Y-m-d') : null,
                'limite_compras_habiles'  => $limiteSubidaComprasHabiles ? $limiteSubidaComprasHabiles->format('Y-m-d') : null,
                'hoy'                     => $hoy->format('Y-m-d'),
            ];
        }

        // Aceptar si está dentro de 5 días HÁBILES posteriores al regreso
        if ($dtFactura > $dtRegreso && $dtFactura <= $limiteFacturaHabiles) {
            return [
                'ok'                    => true,
                'code'                  => 'OK',
                'message'               => 'Validación exitosa (dentro de 5 días hábiles posteriores a la fecha de regreso).',
                'uuid'                  => $uuid,
                'fechaFactura'          => $dtFactura->format('Y-m-d'),
                'fecha_regreso'         => $dtRegreso->format('Y-m-d'),
                'limiteFacturaHabiles'  => $limiteFacturaHabiles->format('Y-m-d'),
                'limiteSubidaRegreso'   => $limiteSubidaNaturalRegreso->format('Y-m-d'),
                'fechacompras'          => $dtCompras ? $dtCompras->format('Y-m-d') : null,
                'limite_compras_habiles'=> $limiteSubidaComprasHabiles ? $limiteSubidaComprasHabiles->format('Y-m-d') : null,
                'bypass'                => false,
            ];
        }

        // Si no está en 5 hábiles, pero sigue en mes anterior / regreso / siguiente -> OK
        if (in_array($mesFactura, [$mesAnteriorRegreso, $mesRegreso, $mesSiguienteRegreso], true)) {
            return [
                'ok'      => true,
                'code'    => 'OK',
                'message' => 'Validación exitosa (mes anterior, mismo mes de la fecha de regreso o mes siguiente).',
                'uuid'    => $uuid,
                'fechaFactura'            => $dtFactura->format('Y-m-d'),
                'mes_anterior'            => $mesAnteriorRegreso,
                'mes_regreso'             => $mesRegreso,
                'mes_siguiente_permitido' => $mesSiguienteRegreso,
                'limiteSubidaRegreso'     => $limiteSubidaNaturalRegreso->format('Y-m-d'),
                'fechacompras'            => $dtCompras ? $dtCompras->format('Y-m-d') : null,
                'limite_compras_habiles'  => $limiteSubidaComprasHabiles ? $limiteSubidaComprasHabiles->format('Y-m-d') : null,
                'bypass'                  => false,
            ];
        }

        // Fuera de todo
        return [
            'ok'      => false,
            'code'    => 'INVOICE_OUT_OF_ALLOWED_RANGE',
            'message' => 'Solo se aceptan comprobantes dentro del periodo del viaje, dentro de 5 días hábiles posteriores a la fecha de regreso, o dentro del mes anterior, del mismo mes de la fecha de regreso o del mes siguiente. También se considera el plazo posterior a la fecha de compras cuando aplique.',
            'fechaFactura'         => $dtFactura->format('Y-m-d'),
            'fecha_salida'         => $dtSalida->format('Y-m-d'),
            'fecha_regreso'        => $dtRegreso->format('Y-m-d'),
            'limiteFacturaHabiles' => $limiteFacturaHabiles->format('Y-m-d'),
            'mesesPermitidos'      => [
                'mesAnterior'  => $mesAnteriorRegreso,
                'mismoMes'     => $mesRegreso,
                'mesSiguiente' => $mesSiguienteRegreso,
            ],
            'limiteSubidaRegreso'   => $limiteSubidaNaturalRegreso->format('Y-m-d'),
            'fechacompras'          => $dtCompras ? $dtCompras->format('Y-m-d') : null,
            'limite_compras_habiles'=> $limiteSubidaComprasHabiles ? $limiteSubidaComprasHabiles->format('Y-m-d') : null,
            'bypass'                => false,
        ];
    }
}



/**
 * Suma días HÁBILES (L-V). No considera feriados.
 */
private function addBusinessDays(DateTime $date, int $days): DateTime
{
    $d = clone $date;
    $step = $days >= 0 ? 1 : -1;
    $remaining = abs($days);
    while ($remaining > 0) {
        $d->modify(($step > 0) ? '+1 day' : '-1 day');
        $w = (int)$d->format('N'); // 1=L, 7=D
        if ($w < 6) { // L-V
            $remaining--;
        }
    }
    return $d;
}

/**
 * Normaliza fecha de XML (e.g. '2025-09-18T09:24:49' -> '2025-09-18').
 */
private function normalizarFecha($fechaRaw)
{
    if (!$fechaRaw) return null;
    $soloFecha = substr((string)$fechaRaw, 0, 10);
    try {
        $dt = new DateTime($soloFecha);
        return $dt->format('Y-m-d');
    } catch (Exception $e) {
        return null;
    }
}





	public function insertDetalleViaticosgeneral(int $viaticoid, string $conceptosJson,int $dias)
	{

		$return = 0;
		$this->intViaticoid = $viaticoid;

		// Decodificamos los conceptos desde JSON a array PHP
		$conceptos = json_decode($conceptosJson, true);
		$this->intDias = $dias;

		if (!is_array($conceptos)) {
			return 0; // Error si el JSON no es válido
		}

		// Preparamos query
		$query_insert = "INSERT INTO viaticos_conceptos (viaticoid, concepto, solicituddiaria, subtotal, comentario, dias) VALUES (?, ?, ?, ?, ?, ?)";

		foreach ($conceptos as $item) {	
			$concepto = $item['concepto'] ?? '';
			$solicituddiaria = $item['solicituddiaria'] ?? 0;
			$subtotal = $item['subTotal'] ?? 0;
			$comentario = $item['comentario'] ?? '';

			$arrData = array(
				$this->intViaticoid,
				$concepto,
				$solicituddiaria,
				$subtotal,
				$comentario,
				$this->intDias,
			);

			$request_insert = $this->insert($query_insert, $arrData);
		}

		return 1; // O podrías retornar el total insertado si deseas

	}


    	/*public function selectViaticosAll()
	{
		

		$sql = "SELECT 
    vg.idviatico,
    vg.codigo_solicitud,
    vg.usuarioid,
    vg.nombreusuario,
    vg.fecha_salida,
    vg.fecha_regreso,
    vg.motivo,
    vg.lugar_destino,
    vg.fechacreacion,
    vg.estado AS estado_viatico,
    vg.actualizado_por AS actualizado_por_viatico,
    vg.fechaactualizacion,
    vg.total,
    vg.comprobado_subtotal,
    vg.comprobado_iva,
    vg.comprobado_total AS total_comprobado,
    cc.estado AS estado_centro,
    cc.nombre AS nombre_centro
FROM viaticos_generales vg
LEFT JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro
WHERE vg.estado = 10
  AND DATE(vg.fecha_regreso) <= CURDATE()  Con esta condicion mostrtraremos los registros de aquellos que ya tuvieron que haber regresado 
ORDER BY vg.fecha_regreso ASC;";
		$request = $this->select_all($sql);
		return $request;
	}*/

public function selectViaticosAll()
{
    // Consulta principal: traer todos los viáticos ya concluidos
    $sql = "SELECT 
        vg.idviatico,
        vg.codigo_solicitud,
        vg.usuarioid,
        vg.nombreusuario,
        vg.fecha_salida,
        vg.fecha_regreso,
        vg.motivo,
        vg.lugar_destino,
        vg.fechacreacion,
        vg.estado AS estado_viatico,
        vg.actualizado_por AS actualizado_por_viatico,
        vg.fechaactualizacion,
        vg.total,
        vg.comprobado_subtotal,
        vg.comprobado_iva,
        vg.comprobado_total AS total_comprobado,
        cc.estado AS estado_centro,
        cc.nombre AS nombre_centro
    FROM viaticos_generales vg
    LEFT JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro
    WHERE vg.estado = 10
      AND DATE(vg.fecha_regreso) <= CURDATE()
    ORDER BY vg.fecha_regreso ASC;";

    $viaticos = $this->select_all($sql);

    foreach ($viaticos as &$viatico) {
        $idViatico = $viatico['idviatico'];

        // Obtener comprobantes
        $sqlComprobantes = "SELECT * FROM comprobantes_viaticos_generales WHERE viaticoid = $idViatico";
        $comprobantes = $this->select_all($sqlComprobantes);
        $viatico['comprobantes'] = $comprobantes;

        // Obtener conceptos
        $sqlConceptos = "SELECT * FROM viaticos_conceptos WHERE viaticoid = $idViatico";
        $conceptos = $this->select_all($sqlConceptos);
        $viatico['conceptos'] = $conceptos;

        // Validar si faltan comprobantes
        $faltan = false;
        foreach ($conceptos as $concepto) {
            $solicitudDiaria = floatval($concepto['solicituddiaria']);
            $tieneComprobante = intval($concepto['tiene_comprobante']);

            if ($solicitudDiaria != 0.00 && $tieneComprobante != 2) {
                $faltan = true;
                break;
            }
        }

        $viatico['faltan_comprobantes'] = $faltan ? 'SI' : 'NO';

        // Calcular días de retraso si faltan comprobantes
        $diasRetraso = 0;
        if ($faltan) {
            $fechaHoy = new DateTime(); // hoy
            $fechaRegreso = new DateTime($viatico['fecha_regreso']);

            if ($fechaRegreso < $fechaHoy) {
                $intervalo = $fechaRegreso->diff($fechaHoy);
                $diasRetraso = $intervalo->days;
            }
        }

        $viatico['dias_retraso'] = $diasRetraso;
    }

    return $viaticos;
}





	public function selectViaticos(int $id_usuario)
	{
		
		$this->intUsuarioid = $id_usuario;
		$sql = "SELECT 
            vg.idviatico,
            vg.codigo_solicitud,
			 vg.usuarioid,
            vg.nombreusuario,
			vg.fecha_salida,
			vg.fecha_regreso,
			vg.motivo,
			vg.lugar_destino,
			vg.fechacreacion,
			vg.estado  AS estado_viatico,
            vg.actualizado_por AS actualizado_por_viatico,
			vg.fechaactualizacion,
			vg.total,
			vg.comprobado_subtotal,
			vg.comprobado_iva,
			vg.comprobado_total as total_comprobado,
            cc.estado AS estado_centro,
			cc.nombre AS nombre_centro
        FROM viaticos_generales vg
        LEFT JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro
        WHERE vg.estado == '10' AND  vg.usuarioid = $this->intUsuarioid";
		$request = $this->select_all($sql);
		return $request;
	}

	public function selectCategoria(int $idcategoria)
	{
		$this->intIdcategoria = $idcategoria;
		$sql = "SELECT * FROM categoria
					WHERE idcategoria = $this->intIdcategoria";
		$request = $this->select($sql);
		return $request;
	}

public function selectSolicitudComprobante(int $viaticoid)
{
	$this->intViaticoid = $viaticoid;

	$sql = "SELECT 
				cvg.idcomprobante,
				cvg.conceptoid,
				cvg.viaticoid,
				cvg.conceptotexto,
				cvg.tipo_comprobante,
				cvg.rutaxml,
				cvg.rutapdf,
				cvg.fecha,
				cvg.dia,
				cvg.comentarios,
				cvg.uuid,
				cvg.rfcemisor,
				cvg.subtotal,
				cvg.iva,
				cvg.total,
				cvg.fechafactura,
				cvg.estado_documento,
				cvg.comentario_compras,
				cvg.tipo,
				cvg.descripcion,
				vc.idconcepto,
				vc.concepto,
				vc.solicituddiaria,
				vc.subtotal AS subtotal_concepto,
				vc.comentario AS comentario_concepto,
				vc.dias,
				vg.idviatico,
				vg.comprobado_subtotal,
				vg.comprobado_iva,
				vg.comprobado_total as total_comprobado,
				vg.codigo_solicitud
			FROM comprobantes_viaticos_generales AS cvg
			INNER JOIN viaticos_conceptos AS vc
				ON cvg.conceptoid = vc.idconcepto
			INNER JOIN viaticos_generales AS vg
				ON cvg.viaticoid = vg.idviatico
			WHERE cvg.viaticoid = $this->intViaticoid";

	$requestComprobantes = $this->select_all($sql);

	return array(
		'viaticosComprobantes' => $requestComprobantes
	);
}


	public function gestionJefatura(int $dviatico , int $estado, string $comentariosjefatura)
	{
		$this->intViaticoid = $dviatico ;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosjefatura;


			$sql = "UPDATE viaticos_generales SET estado = ?, comentariosjefatura = ?,  fechajefatura = NOW() WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intEstado,
				$this->strComentarios
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}

	

		public function gestionJefaturaSuperior(int $dviatico , int $estado, string $comentariosjefatura)
	{
		$this->intViaticoid = $dviatico ;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosjefatura;


			$sql = "UPDATE viaticos_generales SET estado = ?, comentariosjefaturasup = ?,  fechajefaturasup = NOW() WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intEstado,
				$this->strComentarios
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}

		

			public function gestionCompras(int $dviatico , int $estado, string $comentariosCompras)
	{
		$this->intViaticoid = $dviatico ;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosCompras;


			$sql = "UPDATE viaticos_generales SET estado = ?, comentarioscompras = ?,  fechacompras = NOW() WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intEstado,
				$this->strComentarios
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}

	

	
	public function inserComprobantesViaticos(int $concepto,  $viaticoid,  $conceptotexto, $tipo_comprobante,  $rutaxml,  $rutapdf,  $dia, $subtotal, $iva, $total, $descripcion, $uuid, $folio_factura, $fecha_comprobante, $rfc_proveedor, $proveedor, $tiporelacion, $cfdirelacionado, $lugarexpedicion)
	{


		$return = 0;
		$this->intConcepto = $concepto;
		$this->intViaticoid = $viaticoid;
			$this->strConceptoTexto = $conceptotexto;
				$this->strTipo_comprobante = $tipo_comprobante;
		$this->strRutaxml = $rutaxml;
		$this->stRrutapdf = $rutapdf;
		$this->strDia = $dia;
		// $this->strComentarios = $comentarios;
		// $this->strUuid = $uuid;
		// $this->strRfcemisor = $rfcemisor;
		$this->strSubtotal = $subtotal;
			$this->strIva = $iva;
		$this->strTotal = $total;
		$this->strDescripcion = $descripcion;

		$this->strUuid = $uuid;
		$this->strFoliofical = $folio_factura;
		$this->strFechacomprobante = $fecha_comprobante;
		$this->strRfcproveedor = $rfc_proveedor;
		$this->strProveedor = $proveedor;
		$this->strTiporelacion = $tiporelacion;
				$this->strCfdirelacionado = $cfdirelacionado;
				$this->strLugarexpedicion = $lugarexpedicion;

				



		// $sql = "SELECT * FROM  viaticos_generales WHERE usuarioid = '{$this->intUsuarioid}' ";
		// $request = $this->select_all($sql);

		// if(empty($request))
		// {
	$query_insert  = "INSERT INTO comprobantes_viaticos_generales(conceptoid,viaticoid,conceptotexto,tipo_comprobante,rutaxml,rutapdf,dia,subtotal,iva,total,descripcion, uuid, folio_factura, fechafactura, rfcproveedor, proveedor, tiporelacion,cfdirelacionado, lugarexpedicion) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$arrData = array(
			$this->intConcepto,
			$this->intViaticoid,
			$this->strConceptoTexto,
			$this->strTipo_comprobante,
			$this->strRutaxml,
			$this->stRrutapdf,
			$this->strDia,
			// $this->strComentarios,
			// $this->strUuid,
			// $this->strRfcemisor,
			$this->strSubtotal,
			$this->strIva,
			$this->strTotal,
			$this->strDescripcion,
			$this->strUuid,
		   $this->strFoliofical,
		   $this->strFechacomprobante,
		    $this->strRfcproveedor,
		   $this->strProveedor,
		     $this->strTiporelacion,
			 $this->strCfdirelacionado,
			 $this->strLugarexpedicion
		);

			

		$request_insert = $this->insert($query_insert, $arrData);

		
		$return = $request_insert;
		// }else{
		// 	$return = "exist";
		// }
		return $return;
	}


			public function insertTotalesFactura(int $concepto, int $viaticoid, string $total)
	{

		$return = 0;
		$this->intConcepto = $concepto;
		$this->intViaticoid = $viaticoid;
		$this->strTotal = $total;



		// $sql = "SELECT * FROM  viaticos_generales WHERE usuarioid = '{$this->intUsuarioid}' ";
		// $request = $this->select_all($sql);

		// if(empty($request))
		// {
		$query_insert  = "INSERT INTO totales_vgfacturas_conceptos(conceptoid,viaticoid,total,fecha_subida) VALUES(?,?,?, NOW())";
		$arrData = array(
			$this->intConcepto,
			$this->intViaticoid,
	        $this->strTotal,
		);
		$request_insert = $this->insert($query_insert, $arrData);
		$return = $request_insert;
		// }else{
		// 	$return = "exist";
		// }
		return $return;
	}

	
		public function updateConceptoComprobante(int $idconcepto)
	{
		$this->intConceptoid = $idconcepto ;
	


			$sql = "UPDATE viaticos_conceptos SET tiene_comprobante	 = ? WHERE idconcepto = $this->intConceptoid ";
			$arrData = array(2);
			$request = $this->update($sql, $arrData);

		return $request;
	}

			public function updateTotalComprobado(int $idviatico, $subtotal, $iva, $total)
	{
				$this->intViaticoid = $idviatico;
		$this->strsubTotal = $subtotal;
			$this->strIva = $iva;
				$this->strTotal = $total;
	
			$sql = "UPDATE viaticos_generales SET comprobado_subtotal = ?, comprobado_iva = ?, comprobado_total = ?  WHERE idviatico  = $this->intViaticoid ";
			$arrData = array($this->strsubTotal, $this->strIva, $this->strTotal );
			$request = $this->update($sql, $arrData);

		return $request;
	}
	
	
	public function evaluarComprobante(int $idcomprobante, int $estado_documento, string $comentario_compras)
	{

	
		$this->intIdComprobante = $idcomprobante;
		$this->intEstado = $estado_documento;
		$this->strComentario = $comentario_compras;
		
			$sql = "UPDATE comprobantes_viaticos_generales SET estado_documento = ?, comentario_compras = ?, fecha_evaluacion = NOW()  WHERE idcomprobante  = $this->intIdComprobante ";
			$arrData = array($this->intEstado, 
								 $this->strComentario);
			$request = $this->update($sql, $arrData);
			if ($request) {
				$request = 'ok';
			} else {
				$request = 'error';
			}

		return $request;
	}



		public function descargarDocumentos(int $idviatico){

				$this->intViaticoid = $idviatico;
		$sql = "SELECT * FROM comprobantes_viaticos_generales
        WHERE viaticoid = $this->intViaticoid";
		$request = $this->select_all($sql);
		return $request;

	}








}
