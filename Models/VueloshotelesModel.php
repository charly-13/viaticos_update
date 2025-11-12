<?php

class VueloshotelesModel extends Mysql
{
	public $strTipoSolicitud;
	public $intUsuarioid;
	public $strAmbito;
	//public $strDescripcion;
	public $intStatus;
	public $strTipoVuelo;
	public $strRuta;
	public $intViaticoid;

	public $strCodigosolicitud;
	public $intUsuario;
	public $intCentroCosto;
	public $intIdjefedirecto;
	public $intIdjefedirectosuperior;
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
	public $strRutaDestino;
	public $intConcepto;
	public $intConceptoid;
	public $strRutaxml;
	public $stRrutapdf;
	public $strUuid;
	public $strRfcemisor;
	public $strSubtotal;
	public $strFechafactura;
	public $strTipo;
	public $intIdcolaborador;
	public $strBanco;
	public $strTitular;
	public $strNumCuenta;
	public $strClave;
	public $intIdEstado;
	public $intSolicitudId;
	public $strFolio;
	// public $strtipo;
	public $strnombrexml;
	public $strtipo;
	public $strnombrepdf;
	public $strtotal;
	public $strsubtotal;
	public $strfecha;
	public $strrfc;
	public $strTotalComprobado;
	public $strIva;
	public $strConcepto;
	public $strProveedor;
	public $uuid;
	public $strTiporelacion;
	public $strActaNacimiento;
	public $strPasaporte;
	public $strnombreVisa;
	public $intIdComprobante;
	public $strCfdirelacionado;
	public $intidcc_area_inicial;
	public $intidcc_area_final;
	public $intintgIddireccion;



	public function __construct()
	{
		parent::__construct();
	}

	public function generarCodigoSolicitud()
	{
		$fecha = date('Ymd'); // 20250606
		$prefijo = 'SOL-VH' . $fecha . '-';

		$sql = "SELECT codigo_solicitud FROM viaticos_vuelos_hoteles 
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

	public function selectViaticosvueloshoteles(int $id_usuario)
	{

		$this->intUsuarioid = $id_usuario;
		$sql = "SELECT 
            vvh.idviatico,
			 vvh.centrocostoid,
			  vvh.centrocostofinalid,
            vvh.codigo_solicitud,
			 vvh.usuarioid,
            -- vvh.nombreusuario,
			-- vvh.fecha_salida,
			-- vvh.fecha_regreso,
			vvh.motivo,
			vvh.descripcion,
			vvh.tipo_solicitud,
			-- vvh.lugar_destino,
			vvh.fecha_registro,
			vvh.estado_viatico  AS estado_viatico,
            -- vvh.actualizado_por AS actualizado_por_viatico,
			-- vvh.fechaactualizacion,
			-- vvh.total,

					vvh.total,
				vvh.total_comprobado_hoteles,
				vvh.total_comprobado_vuelos,
					vvh.total_conciliado,
            cc.estado AS estado_centro,
			cc.nombre AS nombre_centro,
			u.id_usuario,
			u.id_colaborador,
			u.correo AS correo_solicitante,
			cc.nombre as centro_costo_inicial,
		    ccf.nombre as centro_costo_final
        FROM viaticos_vuelos_hoteles AS  vvh
        LEFT JOIN centros_costo cc ON vvh.centrocostoid = cc.idcentro
		INNER JOIN usuarios as u 
		ON vvh.usuarioid = u.id_usuario


	LEFT JOIN centros_costo as ccf ON vvh.centrocostofinalid = ccf.idcentro


        WHERE vvh.estado_viatico != 0 AND  vvh.usuarioid = $this->intUsuarioid";
		$request = $this->select_all($sql);
		return $request;
	}

	public function selectSolicitud(int $viaticoid)
	{
		$this->intViaticoid = $viaticoid;
		$sql = "SELECT
	    vvh.usuarioid AS usuario_id, 
		vvh.idviatico AS solicitud_id,
		-- vvh.centrocostoid,
		-- vvh.centrocostofinalid,
		vvh.idcc_area_inicial,
		vvh.idcc_area_final,
		vvh.codigo_solicitud,
		vvh.descripcion,
		vvh.motivo,
		vvh.tipo_solicitud,
			vvh.tipo_vuelo,
		vvh.ambito,
		vvh.tipo_vuelo,
		vvh.fecha_registro,
		vvh.estado_viatico,
		vvh.comentariosjefatura,
		vvh.fechajefatura,
		vvh.comentariosjefaturasup,
		vvh.fechajefaturasup,
		vvh.comentarioscompras,
		vvh.fechacompras,
		vvh.total,
		vvh.total_comprobado_hoteles,
		vvh.total_comprobado_vuelos,
		vvh.total_conciliado,
		vvh.file_actanacimiento,
		vvh.file_pasaporte,
		vvh.file_visa,

		us.id_usuario as id_usu,
		us.id_colaborador,
		us.correo as correo_solicitante,
		col.id_colaborador,
		col.nombre_1,
		col.apellido_paterno,
		col.apellido_materno,
		col.fecha_nacimiento,
		col.id_rol,
			cf.	id_area_centro_costos,
			cf.numero_area_centro_costos,
			cf.nombre_area_centro_costos AS nombre_centro_final,
			cf.id_direccion_centro_costo,
			dcc.id_direccion_centro_costo as idcc_area_final,
			dcc.nombre_direccion_centro_costo  AS nombre_direccion,
            ci.numero_area_centro_costos as numero_area_centro_costos_inicial,
			ci.nombre_area_centro_costos AS nombre_centro_inicial,
           dcci.id_direccion_centro_costo as idcc_area_inicial,
		   dcci.nombre_direccion_centro_costo  AS nombre_direccion_inicial
		-- cc.nombre as centro_costo_inicial,
		-- ccf.nombre as centro_costo_final
	FROM viaticos_vuelos_hoteles vvh
	INNER JOIN usuarios as us
	ON vvh.usuarioid = us.id_usuario
	INNER JOIN colaboradores as col
	ON us.id_colaborador = col.id_colaborador
	-- INNER JOIN centros_costo as cc ON vvh.centrocostoid = cc.idcentro
	-- LEFT JOIN centros_costo as ccf ON vvh.centrocostofinalid = ccf.idcentro
		LEFT JOIN areas_centro_costos ci ON vvh.idcc_area_inicial = ci.id_area_centro_costos
		LEFT JOIN direcciones_centro_costos AS dcci      
    ON ci.id_direccion_centro_costo = dcci.id_direccion_centro_costo

	LEFT JOIN areas_centro_costos cf ON vvh.idcc_area_final = cf.id_area_centro_costos
	LEFT JOIN direcciones_centro_costos AS dcc      
    ON cf.id_direccion_centro_costo = dcc.id_direccion_centro_costo



	WHERE vvh.idviatico = $this->intViaticoid";

		$requestProductos = $this->select_all($sql);
		return ['viaticos' => $requestProductos];
	}


	public function selectTramosVuelo(int $solicitudid)
	{
		//$this->intIdcategoria = $idcategoria;
		$this->intSolicitudId = $solicitudid;
		$sql = "SELECT 
    stv.idsolicitud ,
    stv.solicitudid,
    stv.origen_estadoid,
    stv.origen_aeropuertoid,
    stv.destino_estadoid,
    stv.destino_aeropuertoid,
	stv.origen_paisid,
	stv.origen_paisaeropuerto,
	stv.destino_paisid,
	stv.destino_paisaeropuerto,
    stv.salida_estimada,
	stv.llegada_estimada,
	stv.desea_hotel,
	stv.monto_disponible,
	stv.id_hotel,
	stv.hotel_otro,
	stv.comentarios,
	stv.comprobante,
	stv.folio,
	stv.nombrexml,
	stv.nombrepdf,
	stv.total,
	stv.subtotal,
	stv.fecha,
	stv.rfc,
	stv.cargo_facturas,
	stv.imgpropuestauno,
	stv.imgpropuestados,
	stv.imgpropuestatres,
	ceorigen.id_estado,
	ceorigen.nombre as estado_origen,
	caorigen.id_aeropuerto,
	caorigen.aeropuerto as aeropuerto_origen,
	cedestino.id_estado,
	cedestino.nombre as estado_destino,
	cadestino.id_aeropuerto,
	cadestino.aeropuerto as aeropuerto_destino,

	cat_pais_origen.id,
	cat_pais_origen.nombre as pais_origen,
	cat_pais_destino.id,
	cat_pais_destino.nombre as pais_destino	

FROM solicitudes_tramos_vuelo stv
INNER JOIN cat_estados as ceorigen
ON stv.origen_estadoid = ceorigen.id_estado
INNER JOIN cat_aeropuertos as caorigen
ON stv.origen_aeropuertoid = caorigen.id_aeropuerto
INNER JOIN cat_estados as cedestino
ON stv.destino_estadoid = cedestino.id_estado
INNER JOIN cat_aeropuertos as cadestino
ON stv.destino_aeropuertoid = cadestino.id_aeropuerto
INNER JOIN cat_paises as cat_pais_origen
ON cat_pais_origen.id = stv.origen_paisid
INNER JOIN cat_paises as cat_pais_destino
ON cat_pais_destino.id = stv.destino_paisid
WHERE stv.solicitudid = $this->intSolicitudId";
		$requestProductos = $this->select_all($sql);

		// $request = array(
		// 	'viaticos' => $requestProductos,
		// );

		return $requestProductos;
	}


	public function selectFacturasByTramo(int $tramoId)
	{
		$sql = "SELECT * FROM facturas_vuelos WHERE tramoid = $tramoId";
		return $this->select_all($sql);
	}



	public function selectHotelesSol(int $solicitudid)
	{
		//$this->intIdcategoria = $idcategoria;
		$this->intSolicitudId = $solicitudid;
		$sql = "SELECT 
    sh.idsolicitud ,
    sh.solicitudid,
    sh.estadoid,
    sh.hotelid,
    sh.hotel_otro,
	 sh.destino_paisid,
	 sh.pais_hotel,
    sh.fecha_entrada,
    sh.fecha_salida,
	sh.tramoid,
	sh.monto_disponible,
	sh.comentarios,
	sh.comprobante,
	sh.folio,
	sh.nombrexml,
	sh.nombrepdf,
	sh.total,
	sh.subtotal,
	sh.fecha,
	sh.rfc,
	ce.id_estado,
	ce.nombre as estado_destino,
	ch.id_hotel,
	ch.estado_id,
	ch.hotel,
	chs.id_estado,
	chs.nombre as estado_hotel
FROM  solicitud_hoteles sh
LEFT JOIN cat_estados AS ce
ON  sh.estadoid = ce.id_estado
LEFT JOIN cat_hoteles AS ch
ON  sh.hotelid = ch.id_hotel 
LEFT JOIN cat_estados AS chs
ON  ch.estado_id = chs.id_estado

WHERE sh.solicitudid = $this->intSolicitudId";
		$requestProductos = $this->select_all($sql);

		// $request = array(
		// 	'viaticos' => $requestProductos,
		// );

		return $requestProductos;
	}





	public function selectEstados()
	{
		$sql = "SELECT * FROM cat_estados";
		$request = $this->select_all($sql);
		return $request;
	}

	public function selectPaises()
	{
		$sql = "SELECT * FROM cat_paises";
		$request = $this->select_all($sql);
		return $request;
	}

	public function selectAeropuertos(int $idestado)
	{
		$this->intIdEstado = $idestado;
		$sql = "SELECT * FROM cat_aeropuertos WHERE estado_id = $this->intIdEstado";
		$request = $this->select_all($sql);
		return $request;
	}

	public function selectHoteles(int $idestado)
	{
		$this->intIdEstado = $idestado;
		$sql = "SELECT * FROM cat_hoteles WHERE estado_id = $this->intIdEstado";
		$request = $this->select_all($sql);
		return $request;
	}

	public function insertSolicitudViaticos(
		int $usuarioid,
		int $idjefedirecto,
		int $idjefedirectosuperior,
		int $centrocostoid,
		int $idcc_area_inicial,
        int $idcc_area_final,
		string $codigo_solicitud,
		string $motivo,
		string $descripcion,
		string $tipo_solicitud,
		string $ambito,
		string $tipo_vuelo,
        ?string $nombreActaNacimiento = null,
        ?string $nombrePasaporte = null,
         ?string $nombreVisa = null
	) {
		$this->intUsuario = $usuarioid;
		$this->intIdjefedirecto = $idjefedirecto;
		$this->intIdjefedirectosuperior = $idjefedirectosuperior;
		$this->intCentroCosto = $centrocostoid;
		$this->intidcc_area_inicial = $idcc_area_inicial;
		$this->intidcc_area_final = $idcc_area_final;
		$this->strCodigosolicitud = $codigo_solicitud;
		$this->strMotivo = $motivo;
		$this->strDescripcion = $descripcion;
		$this->strTipoSolicitud = $tipo_solicitud;
		$this->strAmbito = $ambito;
		$this->strTipoVuelo = $tipo_vuelo;
		$this->strActaNacimiento = $nombreActaNacimiento;
		$this->strPasaporte = $nombrePasaporte;
		$this->strnombreVisa = $nombreVisa;

		date_default_timezone_set('America/Mexico_City');
$fechaRegistro = date('Y-m-d H:i:s');

		$query = "INSERT INTO viaticos_vuelos_hoteles(usuarioid, idjefedirecto, idjefedirectosuperior, centrocostoid, centrocostofinalid, idcc_area_inicial, idcc_area_final, codigo_solicitud, motivo, descripcion, tipo_solicitud, ambito, tipo_vuelo, file_actanacimiento, file_pasaporte, file_visa, fecha_registro)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$arrData = array(
			$this->intUsuario,
			$this->intIdjefedirecto,
			$this->intIdjefedirectosuperior,
			$this->intCentroCosto,
			$this->intCentroCosto,
			$this->intidcc_area_inicial,
			$this->intidcc_area_final,
			$this->strCodigosolicitud,
			$this->strMotivo,
			$this->strDescripcion,
			$this->strTipoSolicitud,
			$this->strAmbito,
			$this->strTipoVuelo,
			$this->strActaNacimiento,
			$this->strPasaporte,
			$this->strnombreVisa,
			$fechaRegistro
		);
		$request_insert = $this->insert($query, $arrData);

		return $request_insert;
	}

	public function insertTramoSolicitud(int $idSolicitud, $origen_estado, $origen_aeropuerto, $destino_estado, $destino_aeropuerto,  $origen_paisid, $origen_paisaeropuerto, $destino_paisid, $destino_paisaeropuerto, $salida_estimada, $llegada_estimada, $desea_hotel, $id_hotel, $hotel_otro, $monto_disponible, $imguno, $imgdos, $imgtres)
	{
		$query = "INSERT INTO solicitudes_tramos_vuelo(solicitudid, origen_estadoid, origen_aeropuertoid, destino_estadoid, destino_aeropuertoid, origen_paisid, origen_paisaeropuerto, destino_paisid, destino_paisaeropuerto, salida_estimada, llegada_estimada, desea_hotel, id_hotel, hotel_otro, monto_disponible, imgpropuestauno, imgpropuestados, imgpropuestatres)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$arrData = array(
			$idSolicitud,
			$origen_estado,
			$origen_aeropuerto,
			$destino_estado,
			$destino_aeropuerto,
			$origen_paisid,
			$origen_paisaeropuerto,
			$destino_paisid,
			$destino_paisaeropuerto,
			$salida_estimada,
			$llegada_estimada,
			$desea_hotel,
			$id_hotel,
			$hotel_otro,
			$monto_disponible,
			$imguno,
			$imgdos,
            $imgtres
		);
		$request_insert = $this->insert($query, $arrData);

		return $request_insert;
	}

	public function insertHotelSolicitud(int $idSolicitud, $estado_id, $id_hotel, $hotel_otro, $destino_paisid, $pais_hotel, $fecha_entrada, $fecha_salida, $tramoid, $monto_disponible)
	{



		$query = "INSERT INTO solicitud_hoteles(solicitudid, estadoid, hotelid, hotel_otro, destino_paisid, pais_hotel, fecha_entrada, fecha_salida, tramoid, monto_disponible)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
		$arrData = array(
			$idSolicitud,
			$estado_id,
			$id_hotel,
			$hotel_otro,
			$destino_paisid,
			$pais_hotel,
			$fecha_entrada,
			$fecha_salida,
			$tramoid,
			$monto_disponible
		);
		$request_insert = $this->insert($query, $arrData);

		return $request_insert;
	}



	public function gestionJefatura(int $dviatico, int $estado, string $comentariosjefatura)
	{
		$this->intViaticoid = $dviatico;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosjefatura;


		$sql = "UPDATE viaticos_vuelos_hoteles SET estado_viatico = ?, comentariosjefatura = ?,  fechajefatura = NOW() WHERE idviatico = $this->intViaticoid ";
		$arrData = array(
			$this->intEstado,
			$this->strComentarios
		);
		$request = $this->update($sql, $arrData);

		return $request;
	}


	public function gestionJefaturaSuperior(int $dviatico, int $estado, string $comentariosjefatura)
	{
		$this->intViaticoid = $dviatico;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosjefatura;


		$sql = "UPDATE viaticos_vuelos_hoteles SET estado_viatico = ?, comentariosjefaturasup = ?,  fechajefaturasup = NOW() WHERE idviatico = $this->intViaticoid ";
		$arrData = array(
			$this->intEstado,
			$this->strComentarios
		);
		$request = $this->update($sql, $arrData);

		return $request;
	}



	public function gestionCompras(int $dviatico, int $estado, string $comentariosCompras)
	{
		$this->intViaticoid = $dviatico;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosCompras;
	


		$sql = "UPDATE viaticos_vuelos_hoteles SET estado_viatico = ?, comentarioscompras = ?,  fechacompras = NOW()  WHERE idviatico = $this->intViaticoid ";
		$arrData = array(
			$this->intEstado,
			$this->strComentarios
		);
		$request = $this->update($sql, $arrData);

		return $request;
	}

	public function insertComprobanteVuelo(int $idsolicitud, string $comentariosCompras, string $rutadestino, string $folio)
	{
		$this->intSolicitudId = $idsolicitud;
		$this->strComentarios = $comentariosCompras;
		$this->strRutaDestino = $rutadestino;
		$this->strFolio = $folio;


		$sql = "UPDATE solicitudes_tramos_vuelo SET comentarios = ?, comprobante = ?, folio = ? WHERE idsolicitud  = $this->intSolicitudId ";
		$arrData = array(
			$this->strComentarios,
			$this->strRutaDestino,
			$this->strFolio
		);
		$request = $this->update($sql, $arrData);

		return $request;
	}

	public function insertComprobanteHotel(int $idsolicitud, string $comentariosCompras, string $rutadestino, string $folio)
	{
		$this->intSolicitudId = $idsolicitud;
		$this->strComentarios = $comentariosCompras;
		$this->strRutaDestino = $rutadestino;
		$this->strFolio = $folio;


		$sql = "UPDATE solicitud_hoteles SET comentarios = ?, comprobante = ?, folio = ? WHERE idsolicitud  = $this->intSolicitudId ";
		$arrData = array(
			$this->strComentarios,
			$this->strRutaDestino,
			$this->strFolio
		);
		$request = $this->update($sql, $arrData);

		return $request;
	}



	public function insertComprobanteXmlHotel(
		int $viaticoid,
		$nombrexml,
		$nombrepdf,
		$proveedor,
		$rfc,
		$concepto,
		$subtotal,
		$iva,
		$total,
		$uuid,
		$folio,
		$fecha,
		$tiporelacion,
		$cfdirelacionado
	) {



		$this->intViaticoid = $viaticoid;
		$this->strnombrexml = $nombrexml;
		$this->strnombrepdf = $nombrepdf;
		$this->strtotal = $total;
		$this->strIva = $iva;
		$this->strsubtotal = $subtotal;
		$this->strfecha = $fecha;
		$this->strrfc = $rfc;

			$this->strProveedor = $proveedor;
				$this->strConcepto = $concepto;
					$this->strUuid = $uuid;
						$this->strFolio = $folio;
						$this->strTiporelacion = $tiporelacion;
						$this->strCfdirelacionado = $cfdirelacionado;
				

		$query = "UPDATE solicitud_hoteles SET nombrexml = ?, nombrepdf = ?, subtotal = ?,	iva = ?,  total = ?, fecha = ?, rfc = ?, descripcion = ? , proveedor = ?,  uuid = ?, folio_factura = ?, tiporelacion = ?, cfdirelacionado = ?  WHERE idsolicitud  = $this->intViaticoid ";

		$return = '';
		$arrData = array(
			$this->strnombrexml,
			$this->strnombrepdf,
			$this->strsubtotal,
			$this->strIva,
			$this->strtotal,
			$this->strfecha,
			$this->strrfc,
			$this->strConcepto,
			$this->strProveedor,
			$this->strUuid,
			$this->strFolio,
            $this->strTiporelacion,
			$this->strCfdirelacionado
		);
		$request_insert = $this->update($query, $arrData);


		return $request_insert;
	}

	public function updateTotalComprobadoHotel(
		int $viaticoid,
		$total_comprobado
	) {
		$this->intViaticoid = $viaticoid;
		$this->strTotalComprobado = $total_comprobado;

		$query = "UPDATE viaticos_vuelos_hoteles SET total_comprobado_hoteles = ? WHERE idviatico   = $this->intViaticoid ";


		$arrData = array(
			$this->strTotalComprobado
		);
		$request_update = $this->insert($query, $arrData);

		return $request_update;
	}

	public function insertComprobanteXmlVuelo(
		int $viaticoid,
		$nombrexml,
		$nombrepdf,
		$total,
		$subtotal,
		$fecha,
		$rfc
	) {
		$this->intViaticoid = $viaticoid;
		$this->strnombrexml = $nombrexml;
		$this->strnombrepdf = $nombrepdf;
		$this->strtotal = $total;
		$this->strsubtotal = $subtotal;
		$this->strfecha = $fecha;
		$this->strrfc = $rfc;

		$query = "UPDATE solicitudes_tramos_vuelo SET nombrexml = ?, nombrepdf = ?, total = ?, 	subtotal = ?, 	fecha = ?, 	rfc = ? WHERE idsolicitud  = $this->intViaticoid ";

		$return = '';
		$arrData = array(
			$this->strnombrexml,
			$this->strnombrepdf,
			$this->strtotal,
			$this->strsubtotal,
			$this->strfecha,
			$this->strrfc
		);
		$request_insert = $this->update($query, $arrData);


		return $request_insert;
	}

	public function updateTotalComprobadoVuelo(
		int $viaticoid,
		$total_comprobado
	) {
		$this->intViaticoid = $viaticoid;
		$this->strTotalComprobado = $total_comprobado;

		$query = "UPDATE viaticos_vuelos_hoteles SET total_comprobado_vuelos = ? WHERE idviatico   = $this->intViaticoid ";


		$arrData = array(
			$this->strTotalComprobado
		);
		$request_update = $this->insert($query, $arrData);

		return $request_update;
	}

	// public function descargarDocumentosHotel(int $idviatico){
	// 					$this->intViaticoid = $idviatico;
	// 	$sql = "SELECT * FROM solicitud_hoteles
	//     WHERE solicitudid = $this->intViaticoid";
	// 	$request = $this->select_all($sql);
	// 	return $request;

	// }

	public function descargarDocumentosVuelo(int $idviatico)
	{
		$this->intViaticoid = $idviatico;

		// Obtener los tramos de vuelo relacionados con el viático
		$sqlTramos = "SELECT * FROM solicitudes_tramos_vuelo WHERE solicitudid = $this->intViaticoid";
		$tramos = $this->select_all($sqlTramos);

		foreach ($tramos as &$tramo) {
			$idTramo = intval($tramo['idsolicitud'] ?? 0);

			// Obtener las facturas asociadas a este tramo de vuelo
			$sqlFacturas = "SELECT * FROM facturas_vuelos WHERE tramoid = $idTramo";
			$facturas = $this->select_all($sqlFacturas);

			// Agregar al tramo como subarray
			$tramo['facturas'] = $facturas ?: [];
		}

		return $tramos;
	}

	public function descargarDocumentosHotel(int $idviatico)
	{
		$this->intViaticoid = $idviatico;
		$sql = "SELECT * FROM solicitud_hoteles
        WHERE solicitudid = $this->intViaticoid";
		$request = $this->select_all($sql);
		return $request;
	}




	// public function descargarDocumentosAmbos(int $idviatico)
	// {
	//     $this->intViaticoid = $idviatico;

	//     // Obtener los tramos de vuelo (base principal)
	//     $sqlVuelos = "SELECT 
	// 	                 idsolicitud,
	//                      folio,
	//                      comprobante
	//                   FROM solicitudes_tramos_vuelo 
	//                   WHERE solicitudid = $this->intViaticoid";
	//     $tramos = $this->select_all($sqlVuelos);
	//     $tramos = is_array($tramos) ? $tramos : [];

	//     $resultado = [];

	//     foreach ($tramos as $tramo) {
	//         $tramoId = intval($tramo['idsolicitud']);

	//         // Obtener facturas del tramo
	//         $sqlFacturas = "SELECT 
	//                            idfactura, 
	//                            rutaxml, 
	//                            rutapdf, 
	//                            descripcion, 
	//                            subtotal, 
	//                            iva, 
	//                            total 
	//                         FROM facturas_vuelos 
	//                         WHERE tramoid = $tramoId";
	//         $facturas = $this->select_all($sqlFacturas);

	//         // Obtener hoteles relacionados a este tramo
	//         $sqlHoteles = "SELECT 
	//                           idsolicitud,
	//                           comprobante, 
	//                           nombrexml, 
	//                           nombrepdf 
	//                        FROM solicitud_hoteles 
	//                        WHERE tramoid = $tramoId";
	//         $hoteles = $this->select_all($sqlHoteles);

	//         // Construir el bloque del tramo con sus hoteles y facturas
	//         $resultado[] = [
	//             'tramo'     => $tramo,
	//             'facturas'  => is_array($facturas) ? $facturas : [],
	//             'hoteles'   => is_array($hoteles) ? $hoteles : []
	//         ];
	//     }

	//     return $resultado;
	// }

	public function descargarDocumentosAmbos(int $idviatico)
	{
		$this->intViaticoid = $idviatico;

		// Obtener los tramos de vuelo (base principal)
		$sqlVuelos = "SELECT 
	                 idsolicitud,
                     folio,
                     comprobante
                  FROM solicitudes_tramos_vuelo 
                  WHERE solicitudid = $this->intViaticoid";
		$tramos = $this->select_all($sqlVuelos);
		$tramos = is_array($tramos) ? $tramos : [];

		$resultado = [];

		foreach ($tramos as $tramo) {
			$tramoId = intval($tramo['idsolicitud']);

			// Obtener facturas del tramo
			$sqlFacturas = "SELECT 
                           idfactura, 
                           rutaxml, 
                           rutapdf, 
                           descripcion, 
                           subtotal, 
                           iva, 
                           total 
                        FROM facturas_vuelos 
                        WHERE tramoid = $tramoId";
			$facturas = $this->select_all($sqlFacturas);

			// Obtener hoteles relacionados a este tramo
			$sqlHoteles = "SELECT 
                          idsolicitud,
                          comprobante, 
                          nombrexml, 
                          nombrepdf 
                       FROM solicitud_hoteles 
                       WHERE tramoid = $tramoId";
			$hoteles = $this->select_all($sqlHoteles);

			// Inyectar directamente en el array del tramo
			$tramo['facturas'] = is_array($facturas) ? $facturas : [];
			$tramo['hoteles']  = is_array($hoteles) ? $hoteles : [];

			// Agregar tramo completo al resultado
			$resultado[] = $tramo;
		}

		return $resultado;
	}





	public function updateTotales(int $tramoid, $subtotal, $iva, $total)
	{
		$this->intViaticoid = $tramoid;
		$this->strSubtotal = $subtotal;
		$this->strIva = $iva;
		$this->strTotal = $total;
		$query = "UPDATE solicitudes_tramos_vuelo SET subtotal = ?, iva = ?, total = ?, cargo_facturas = 1   WHERE idsolicitud    = $this->intViaticoid ";


		$arrData = array(
			$this->strSubtotal,
			$this->strIva,
			$this->strTotal
		);
		$request_update = $this->insert($query, $arrData);

		return $request_update;
	}


		public function updateTotalesPrincipal(int $idvitico, $tcGlobal)
	{
		$this->intViaticoid = $idvitico;
		$this->strTotal = $tcGlobal;
		$query = "UPDATE  viaticos_vuelos_hoteles SET total_comprobado_vuelos = ?  WHERE idviatico = $this->intViaticoid ";


		$arrData = array(
			$this->strTotal
		);
		$request_update = $this->insert($query, $arrData);

		return $request_update;
	}

	public function insertFacturasVuelos(int $tramoid, $descripcion, $subtotal,  $iva, $total, $xml, $pdf, $fechafactura, $folio_factura, $proveedor, $rfcproveedor, $uuid, $tiporelacion, $cfdirelacionado)
	{

		$query = "INSERT INTO facturas_vuelos(tramoid, descripcion, subtotal, iva, total, rutaxml, rutapdf, fechafactura, folio_factura, proveedor, rfcproveedor, uuid, tiporelacion, cfdirelacionado)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$arrData = array(
			$tramoid,
			$descripcion,
			$subtotal,
			$iva,
			$total,
			$xml,
			$pdf,
			$fechafactura,
			$folio_factura,
			$proveedor,
			$rfcproveedor,
			$uuid,
			$tiporelacion,
			$cfdirelacionado
		);
		$request_insert = $this->insert($query, $arrData);

		return $request_insert;
	}


	public function verificarUUID($uuid) {
    $this->uuid = $uuid;

			$sql = "SELECT * FROM facturas_vuelos WHERE uuid = '{$this->uuid}' ";

	$request = $this->select_all($sql);
    return $request ? true : false;
}

	public function verificarUUIDHotel($uuid) {
    $this->uuid = $uuid;

			$sql = "SELECT * FROM solicitud_hoteles WHERE uuid = '{$this->uuid}' ";

	$request = $this->select_all($sql);
    return $request ? true : false;
}

	// public function updateCcosto(int $intIdviatico, int $intIdCentrocosto)
	// {
	// 	$this->intViaticoid = $intIdviatico ;
	// 	$this->intCentroCosto = $intIdCentrocosto;
	


	// 		$sql = "UPDATE viaticos_vuelos_hoteles SET centrocostofinalid = ? WHERE idviatico = $this->intViaticoid ";
	// 		$arrData = array(
	// 			$this->intCentroCosto
	// 		);
	// 		$request = $this->update($sql, $arrData);

	// 	return $request;
	// }

		public function updateCcosto(int $intIdviatico, int $intIdCentrocosto, int $intgIddireccion)
	{
		$this->intViaticoid = $intIdviatico ;
		$this->intCentroCosto = $intIdCentrocosto;
		$this->intintgIddireccion = $intgIddireccion;
	


			$sql = "UPDATE viaticos_vuelos_hoteles SET idcc_area_final = ? WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intintgIddireccion
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}






				public function finalizarSolicitudModel(int $idcomprobante, int $estado_documento)
	{
	
		$this->intIdComprobante = $idcomprobante;
		$this->intEstado = $estado_documento;

		
			$sql = "UPDATE viaticos_vuelos_hoteles SET estado_viatico= ?  WHERE idviatico  = $this->intIdComprobante ";
			$arrData = array($this->intEstado);
			$request = $this->update($sql, $arrData);
			if ($request) {
				$request = 'ok';
			} else {
				$request = 'error';
			}

		return $request;
	}




}
