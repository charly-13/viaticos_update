<?php 

	class ComprobaciontarjetasModel extends Mysql
	{
		public $strCodigosolicitud;
	public $intusuarioid;
	public $intidjefedirecto;
	public $intidjefesuperior;
	public $intidccosto;
	public $strfecha_salida;
	public $strfecha_regreso;
	public $strmotivo;
	public $strdestino;
	public $strdescripcion;
	public $intidbanco;
	public $strtitular;
	public $strnocuenta;
		public $strFechacreacion;
		public $strFechacompra;
	public $nocuentaclave;
	public $strsubtotal;
	public $striva;
	public $strtotal;
	public $straerolinea;
	public $strclave_reservacion;
	public $strdeducible;
	public $strfactura;
	public $strmotivo_no_deducible;
	public $strmonto_no_deducible;
	public $strobservaciones;
	public $straprobar_por;
	public $strmasivo;
	public $intIdviatico;
	public $strConcepto;
	public $strTipo;
	public $struuid;
	public $strFolio;
	public $strProveedor;
	public $strRfcProveedor;
	public $strFecha;
	public $strComentarios;
	public $strXml;
	public $strPdf;   
	public $intUsuarioid;
	public $intViaticoid;
	public $intEstado;
	public $strRutaDestino;
	public $uuid;
	public $intIdComprobante;
	public $strComentario;
	public $intCentroCosto;
	public $strTiporelacion;
	public $strCfdirelacionado;
	public $intidcc_area_inicial;
	public $intidcc_area_final;
	public $strlugarexpedicion;
	public $intintgIddireccion;
	public $strhorario_salida;
	public $strhorario_regreso;

	public function __construct()
		{
			parent::__construct();
		}

	
		public function generarCodigoSolicitud()
	{
		$fecha = date('Ymd'); // 20250606
		$prefijo = 'SOL-CC' . $fecha . '-';

		$sql = "SELECT codigo_solicitud FROM viaticos_comprobaciones_clara 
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

		public function selectReembolsos(int $id_usuario)
	{
		
		$this->intUsuarioid = $id_usuario;
		$sql = "SELECT 
            vr.idviatico,
            vr.codigo_solicitud,
			vr.usuarioid,
			vr.fecha_salida,
			vr.fecha_regreso,	
			vr.motivo,
			vr.lugar_destino,
			vr.fechacreacion,
			vr.estado  AS estado_viatico,
			vr.subtotal,
			vr.iva,
			vr.total,
            cc.estado AS estado_centro,
			cc.nombre AS nombre_centro
        FROM viaticos_comprobaciones_clara vr
        INNER JOIN centros_costo cc ON vr.centrocostoid = cc.idcentro
        WHERE vr.estado != 0 AND  vr.usuarioid = $this->intUsuarioid";
		$request = $this->select_all($sql);
		return $request;
	}


public function verificarUUID($uuid) {
    $this->uuid = $uuid;

			$sql = "SELECT * FROM facturas_comprobaciones_clara WHERE uuid = '{$this->uuid}' ";

	$request = $this->select_all($sql);
    return $request ? true : false;
}

public function validarMesFactura($fechaComprobante) {
    // Normaliza la fecha a formato Y-m-d (por si viene con hora)
    $fechaFactura = new DateTime(substr($fechaComprobante, 0, 10));
    $fechaHoy     = new DateTime();

    // Mes y año actuales
    $mesActual  = (int)$fechaHoy->format('m');
    $anioActual = (int)$fechaHoy->format('Y');

    // Mes y año de la factura
    $mesFactura  = (int)$fechaFactura->format('m');
    $anioFactura = (int)$fechaFactura->format('Y');

    // ✅ Aceptar si es el mismo mes/año actual
    if ($anioFactura === $anioActual && $mesFactura === $mesActual) {
        return true;
    }

    // ✅ Aceptar si es el mes anterior del mismo año
    if ($anioFactura === $anioActual && $mesFactura === ($mesActual - 1)) {
        return true;
    }

    // ✅ Caso especial: factura de diciembre del año pasado y estamos en enero
    if ($mesActual === 1 && $anioFactura === ($anioActual - 1) && $mesFactura === 12) {
        return true;
    }

    return false;
}

	public function insertSolicitudReembolso($codigo_solicitud, $usuarioid, $idjefedirecto, $idjefesuperior, $idccosto, $idcc_area_inicial, $idcc_area_final, $fecha_salida, $fecha_regreso, $motivo, $destino, $descripcion, $fechacreacion, $subtotal, $iva, $total){
	$this->strCodigosolicitud = $codigo_solicitud;
	$this->intusuarioid = $usuarioid;
	$this->intidjefedirecto = $idjefedirecto;
	$this->intidjefesuperior = $idjefesuperior;
	$this->intidccosto = $idccosto;
		$this->intidcc_area_inicial = $idcc_area_inicial;
	$this->intidcc_area_final = $idcc_area_final;
	$this->strfecha_salida = $fecha_salida;
	$this->strfecha_regreso = $fecha_regreso;
	$this->strmotivo = $motivo;
	$this->strdescripcion = $descripcion;
	$this->strdestino = $destino;
	// $this->intidbanco = $idbanco;
	// $this->strtitular = $titular;
	// $this->strnocuenta = $nocuenta;
	// $this->nocuentaclave = $nocuentaclave;
	$this->strFechacreacion = $fechacreacion;
	$this->strsubtotal = $subtotal;
	$this->striva = $iva;
	$this->strtotal = $total;


			$query_insert = "INSERT INTO viaticos_comprobaciones_clara(codigo_solicitud,usuarioid,idjefedirecto,idjefedirectosuperior,centrocostoid,centrocostofinalid,idcc_area_inicial,idcc_area_final,fecha_salida,fecha_regreso,motivo,descripcion,lugar_destino,fechacreacion,subtotal,iva,total) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
			$arrData = array(
				$this->strCodigosolicitud,
				$this->intusuarioid,
				$this->intidjefedirecto,
				$this->intidjefesuperior,
				$this->intidccosto,
				$this->intidccosto,
				$this->intidcc_area_inicial,
				$this->intidcc_area_final,
				$this->strfecha_salida,
				$this->strfecha_regreso,
				$this->strmotivo,
				$this->strdescripcion,
				$this->strdestino,
				// $this->intidbanco,
				// $this->strtitular,
				// $this->strnocuenta,
				// $this->nocuentaclave,
				$this->strFechacreacion,
				$this->strsubtotal,
				$this->striva,
               $this->strtotal
			);
		// 	$request_insert = $this->insert($query_insert, $arrData);
		// 	$return = $request_insert;

		// return $return;

		    $idInsertado = $this->insert($query_insert, $arrData);


    return array(
        'idviatico'               => $idInsertado,
        'codigo_solicitud' => $this->strCodigosolicitud,
        'usuarioid'        => $this->intusuarioid,
        'fechacreacion'     => $this->strFechacreacion,
        'fecha_regreso'    => $this->strfecha_regreso,
        'total'            => $this->strtotal
    );

	}

	

	
	public function insertFacturaReembolso(
		                   int $idviatico,
                    $concepto,
					$tipo,
                    $uuid,
                    $folio_factura,
                    $descripcion,
                    $proveedor,
                    $rfc_proveedor,
                    $fecha_comprobante,
					$tiporelacion,
					$cfdirelacionado,
					$lugarexpedicion,
                    $subtotal,
                    $iva,
                    $total,
                    $comentarios,
					$rutaxml,
					$rutapdf
	)
	{
		$this->intIdviatico = $idviatico;
		$this->strConcepto = $concepto;
				$this->strConcepto = $concepto;
				$this->strTipo = $tipo;
		$this->struuid = $uuid;
		$this->strFolio = $folio_factura;
		$this->strdescripcion = $descripcion;
		$this->strProveedor = $proveedor;
		$this->strRfcProveedor = $rfc_proveedor;
		$this->strFecha = $fecha_comprobante;
		$this->strTiporelacion = $tiporelacion;
		$this->strCfdirelacionado = $cfdirelacionado;
		$this->strlugarexpedicion = $lugarexpedicion;
		$this->strsubtotal = $subtotal;
		$this->striva = $iva;
		$this->strtotal = $total;
		$this->strComentarios = $comentarios;
				$this->strXml = $rutaxml;
						$this->strPdf = $rutapdf;


		$query_insert = "INSERT INTO facturas_comprobaciones_clara(idviatico,concepto,tipo,uuid,folio_factura,descripcion,proveedor,rfcproveedor,fechafactura,tiporelacion,cfdirelacionado,lugarexpedicion,subtotal,iva,total,comentarios,rutaxml,rutapdf) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$arrData = array(
			$this->intIdviatico,
			$this->strConcepto,
			$this->strTipo,
			$this->struuid,
			$this->strFolio,
			$this->strdescripcion,
			$this->strProveedor,
			$this->strRfcProveedor,
			$this->strFecha,
			$this->strTiporelacion,
			$this->strCfdirelacionado,
			$this->strlugarexpedicion,
			$this->strsubtotal,
			$this->striva,
			$this->strtotal,
			$this->strComentarios,
			$this->strXml,
			$this->strPdf
		);
		$request_insert = $this->insert($query_insert, $arrData);
			$return = $request_insert;

		return $return;

	}




	


		public function insertFacturaReembolsoMasivo(
		            int $idviatico,
                    $concepto,
					$tipo,
                    $uuid,
                    $folio_factura,
                    $descripcion,
                    $proveedor,
                    $rfc_proveedor,
                    $fecha_comprobante,
					$tiporelacion,
					$cfdirelacionado,
					$lugarexpedicion,
                    $subtotal,
                    $iva,
                    $total,
                    $comentarios,
					$rutaxml,
					$rutapdf
	)
	{
		$this->intIdviatico = $idviatico;
		$this->strConcepto = $concepto;
		// $this->strConcepto = $concepto;
		$this->strTipo = $tipo;
		$this->struuid = $uuid;
		$this->strFolio = $folio_factura;
		$this->strdescripcion = $descripcion;
		$this->strProveedor = $proveedor;
		$this->strRfcProveedor = $rfc_proveedor;
		$this->strFecha = $fecha_comprobante;
		$this->strTiporelacion = $tiporelacion;
		$this->strCfdirelacionado = $cfdirelacionado;
		$this->strlugarexpedicion = $lugarexpedicion;
		$this->strsubtotal = $subtotal;
		$this->striva = $iva;
		$this->strtotal = $total;
		$this->strComentarios = $comentarios;
		$this->strXml = $rutaxml;
		$this->strPdf = $rutapdf;

		$estado_documento =3;

		// $concepto ='Vuelos';
		// $tipo = 'factura';


		$query_insert = "INSERT INTO facturas_comprobaciones_clara(idviatico,concepto,tipo,uuid,folio_factura,descripcion,proveedor,rfcproveedor,fechafactura,tiporelacion,cfdirelacionado,lugarexpedicion,subtotal,iva,total,comentarios,rutaxml,rutapdf,estado_documento) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$arrData = array(
			$this->intIdviatico,
			$this->strConcepto,
			$this->strTipo,
			$this->struuid,
			$this->strFolio,
			$this->strdescripcion,
			$this->strProveedor,
			$this->strRfcProveedor,
			$this->strFecha,
			$this->strTiporelacion,
			$this->strCfdirelacionado,
			$this->strlugarexpedicion,
			$this->strsubtotal,
			$this->striva,
			$this->strtotal,
			$this->strComentarios,
			$this->strXml,
			$this->strPdf,
			$estado_documento
		);
		$request_insert = $this->insert($query_insert, $arrData);
			$return = $request_insert;

		return $return;

	}





		public function insertSolicitudReembolsoMasivo(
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
				$fechacompra,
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
                $masivo){
	
	
	

	
	
	
	
	
	$this->strCodigosolicitud = $codigoSolicitud;
	$this->intusuarioid = $usuarioid;
	$this->intidjefedirecto = $idjefedirecto;
	$this->intidjefesuperior = $idjefesuperior;
	$this->intidccosto = $idccosto;
		$this->intidcc_area_inicial = $idcc_area_inicial;
	$this->intidcc_area_final = $idcc_area_final;
	$this->strfecha_salida = $fecha_salida;
	$this->strfecha_regreso = $fecha_regreso;

		$this->strhorario_salida = $horario_salida;
			$this->strhorario_regreso = $horario_regreso;


	$this->strmotivo = $motivo;
	$this->strdescripcion = $descripcion;
	$this->strdestino = $destino;
		// $this->intidbanco = $idbanco;
		// $this->strtitular = $titular;
		// $this->strnocuenta = $nocuenta;
		// $this->nocuentaclave = $nocuentaclave;
		$this->intEstado = $estado;
		$this->strFechacreacion = $fechacreacion;
		$this->strFechacompra = $fechacompra;
		$this->strsubtotal = $subtotal;
		$this->striva = $iva;
		$this->strtotal = $total;

		$this->straerolinea = $aerolinea;
		$this->strclave_reservacion = $clave_reservacion;
		$this->strdeducible = $deducible;
		$this->strfactura = $factura;
		$this->strmotivo_no_deducible = $motivo_no_deducible;
		$this->strmonto_no_deducible = $monto_no_deducible;
		$this->strobservaciones = $observaciones;
		$this->straprobar_por = $aprobar_por;
		$this->strmasivo = $masivo;
		


	


			$query_insert = "INSERT INTO viaticos_comprobaciones_clara(codigo_solicitud,usuarioid,idjefedirecto,idjefedirectosuperior,centrocostoid,centrocostofinalid,idcc_area_inicial,idcc_area_final,fecha_salida,fecha_regreso,horario_salida,horario_regreso,motivo,descripcion,lugar_destino,estado,fechacreacion,fecha_compra,subtotal,iva,total,aerolinea,clave_reservacion,deducible,factura,	motivo_no_deducible,monto_no_deducible,observaciones,aprobado_por,masivo) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
			$arrData = array(
				$this->strCodigosolicitud,
				$this->intusuarioid,
				$this->intidjefedirecto,
				$this->intidjefesuperior,
				$this->intidccosto,
				$this->intidccosto,
				$this->intidcc_area_inicial,
				$this->intidcc_area_final,
				$this->strfecha_salida,
				$this->strfecha_regreso,

					$this->strhorario_salida,
			$this->strhorario_regreso,



				$this->strmotivo,
				$this->strdescripcion,
				$this->strdestino,
				// $this->intidbanco,
				// $this->strtitular,
				// $this->strnocuenta,
				// $this->nocuentaclave,
				$this->intEstado,
				$this->strFechacreacion,
				$this->strFechacompra,
				$this->strsubtotal,
				$this->striva,
               $this->strtotal,
                $this->straerolinea,
		$this->strclave_reservacion,
		$this->strdeducible,
		$this->strfactura,
		$this->strmotivo_no_deducible,
		$this->strmonto_no_deducible,
		$this->strobservaciones,
		$this->straprobar_por,
		$this->strmasivo
			);
		// 	$request_insert = $this->insert($query_insert, $arrData);
		// 	$return = $request_insert;

		// return $return;

		    $idInsertado = $this->insert($query_insert, $arrData);


    return array(
        'idviatico'               => $idInsertado,
        'codigo_solicitud' => $this->strCodigosolicitud,
        'usuarioid'        => $this->intusuarioid,
        'fechacreacion'     => $this->strFechacreacion,
        'fecha_regreso'    => $this->strfecha_regreso,
        'total'            => $this->strtotal
    );

	}

			public function updateFacturaArchivos(int $idFactura, $nombreArchivoXML, $nombreArchivoPDF)
	{

		
		$this->intIDFactura = $idFactura ;
		$this->strNombrexml = $nombreArchivoXML;
		$this->strNombrePdf = $nombreArchivoPDF;


			$sql = "UPDATE facturas_comprobaciones_clara SET rutaxml = ?, rutapdf = ? WHERE idfactura = $this->intIDFactura ";
			$arrData = array(
				$this->strNombrexml,
				$this->strNombrePdf
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}



		public function selectSolicitud(int $viaticoid)
	{
		//$this->intIdcategoria = $idcategoria;
		$this->intViaticoid = $viaticoid;
		$sql = "SELECT vr.idviatico,
            vr.codigo_solicitud,
			-- vr.centrocostoid,
			-- vr.centrocostofinalid,
			vr.fecha_salida,
			vr.fecha_regreso,
			vr.motivo,
			vr.lugar_destino,
			vr.fechacreacion,
			vr.estado  AS estado_viatico,
			vr.subtotal,
			vr.iva,
			vr.total,
			vr.descripcion,
			vr.usuarioid,
			vr.comentariosjefatura,
			vr.fechajefatura,
			vr.comentariosjefaturasup,
			vr.fechajefaturasup,
			vr.comentarioscompras,
			vr.fechacompras,
			vr.conciliacion,
			-- vr.titular,
			-- vr.nocuenta,
			-- vr.nocuentaclave,
			vr.comprobante,
            u.id_colaborador,
            c.id_colaborador,
			c.nombre_1,
			c.apellido_paterno,
			c.apellido_materno,
			c.telefono_personal,
			c.email_corporativo,
			c.id_rol,
			c.biaticos_id_banco,
			c.biaticos_nombre_titular,
			c.biaticos_numero_cuenta,
			c.biaticos_clabe_interbancaria,
			-- cc.nombre as centro_costo_inicial,
			-- ccf.nombre as centro_costo_final
			-- ban.id_banco,
			-- ban.nombre_banco

			ci.id_area_centro_costos,
			ci.numero_area_centro_costos AS numero_centro_inicial,
			ci.nombre_area_centro_costos AS nombre_centro_inicial,
			dcci.id_direccion_centro_costo as idcc_area_inicial,
			dcci.nombre_direccion_centro_costo  AS nombre_direccion_inicial, 

			cf.id_area_centro_costos as id_area_centro_costos_final,
			cf.numero_area_centro_costos AS numero_centro_final,
			cf.nombre_area_centro_costos AS nombre_centro_final,
			dccf.id_direccion_centro_costo as idcc_area_final,
			dccf.nombre_direccion_centro_costo  AS nombre_direccion_final
			
			FROM viaticos_comprobaciones_clara as vr
			INNER JOIN usuarios AS u 
			ON vr.usuarioid = u.id_usuario
			INNER JOIN colaboradores as c
			ON u.id_colaborador = c.id_colaborador
			-- INNER JOIN centros_costo as cc 	ON vr.centrocostoid = cc.idcentro
			-- INNER JOIN centros_costo as ccf ON vr.centrocostoid = ccf.idcentro
			-- INNER JOIN bancos as ban 
			-- ON vr.bancoid = ban.id_banco

						LEFT JOIN areas_centro_costos AS ci ON vr.idcc_area_inicial = ci.id_area_centro_costos
			LEFT JOIN direcciones_centro_costos AS dcci      
            ON ci.id_direccion_centro_costo = dcci.id_direccion_centro_costo

			LEFT JOIN areas_centro_costos AS cf ON vr.idcc_area_final = cf.id_area_centro_costos
			LEFT JOIN direcciones_centro_costos AS dccf      
            ON cf.id_direccion_centro_costo = dccf.id_direccion_centro_costo


			WHERE vr.idviatico = $this->intViaticoid";
		$requestViaticos = $this->select($sql);

		$sql_detalle = "SELECT fr.idfactura ,
						                    fr.idviatico,
											fr.concepto,
											fr.tipo,
											fr.uuid,
											fr.folio_factura,
											fr.descripcion,
											fr.proveedor,
											fr.rfcproveedor,
											fr.fechafactura,
											fr.rutaxml,
											fr.rutapdf,
											fr.subtotal,
											fr.iva,
											fr.total,
											fr.comentarios,
											fr.estado_documento,
											fr.comentarios_compras
									FROM facturas_comprobaciones_clara fr
									WHERE fr.idviatico = $viaticoid";
		$requestFacturas = $this->select_all($sql_detalle);

		$request = array(
			'viaticos' => $requestViaticos,
			'detalle' => $requestFacturas
		);

		return $request;
	}


	public function gestionJefatura(int $dviatico , int $estado, string $comentariosjefatura)
	{
		$this->intViaticoid = $dviatico ;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosjefatura;


			$sql = "UPDATE viaticos_comprobaciones_clara SET estado = ?, comentariosjefatura = ?,  fechajefatura = NOW() WHERE idviatico = $this->intViaticoid ";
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


			$sql = "UPDATE viaticos_comprobaciones_clara SET estado = ?, comentariosjefaturasup = ?,  fechajefaturasup = NOW() WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intEstado,
				$this->strComentarios
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}

		

			public function gestionCompras(int $dviatico , int $estado, string $comentariosCompras, string $rutadestino)
	{
		$this->intViaticoid = $dviatico ;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosCompras;
		$this->strRutaDestino = $rutadestino;


			$sql = "UPDATE viaticos_comprobaciones_clara SET estado = ?, comentarioscompras = ?,  fechacompras = NOW(),  comprobante = ? WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intEstado,
				$this->strComentarios,
				$this->strRutaDestino
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}


		public function evaluarComprobante(int $idcomprobante, int $estado_documento, string $comentario_compras)
	{

	
		$this->intIdComprobante = $idcomprobante;
		$this->intEstado = $estado_documento;
		$this->strComentario = $comentario_compras;
		
			$sql = "UPDATE facturas_comprobaciones_clara SET estado_documento = ?, comentarios_compras = ?  WHERE idfactura  = $this->intIdComprobante ";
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

			public function finalizarSolicitudModel(int $idcomprobante, int $estado_documento)
	{
	
		$this->intIdComprobante = $idcomprobante;
		$this->intEstado = $estado_documento;

		
			$sql = "UPDATE viaticos_comprobaciones_clara SET estado= ?  WHERE idviatico  = $this->intIdComprobante ";
			$arrData = array($this->intEstado);
			$request = $this->update($sql, $arrData);
			if ($request) {
				$request = 'ok';
			} else {
				$request = 'error';
			}

		return $request;
	}


	// 	public function updateCcosto(int $intIdviatico, int $intIdCentrocosto)
	// {
	// 	$this->intViaticoid = $intIdviatico ;
	// 	$this->intCentroCosto = $intIdCentrocosto;
	
	// 		$sql = "UPDATE viaticos_comprobaciones_clara SET centrocostofinalid = ? WHERE idviatico = $this->intViaticoid ";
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
	


			$sql = "UPDATE viaticos_comprobaciones_clara SET idcc_area_final = ? WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intintgIddireccion
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}




					public function buscarNumEmpleado(int $numEmpleado)
	{
		$this->intNumEmpleado = $numEmpleado ;


$sql = "SELECT c.*, 
               u.id_usuario, 
               u.correo,
			   acc.id_area_centro_costos ,
			   acc.numero_area_centro_costos,
			    acc.nombre_area_centro_costos,
			   dcc.nombre_direccion_centro_costo,
			   dcc.id_direccion_centro_costo

        FROM colaboradores c
        INNER JOIN usuarios u 
            ON c.id_colaborador = u.id_colaborador
			LEFT JOIN areas_centro_costos as acc ON c.id_ccarea = acc.id_area_centro_costos
			LEFT JOIN direcciones_centro_costos as dcc ON acc.id_direccion_centro_costo  = dcc.id_direccion_centro_costo
        WHERE c.numero_colaborador = {$this->intNumEmpleado}";
			$request = $this->select_all($sql);

		return $request;
	}








	}
		
 ?>