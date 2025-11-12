<?php

class ViaticosgeneralesModel extends Mysql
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
	public $intCentroCosto;
	public $intidcc_area_inicial;
	public $intidcc_direccion_final;
	public $intintgIddireccion;

	public function __construct()
	{
		parent::__construct();
	}

	public function insertViaticosgeneral(string $codigo_solicitud, int $idcc_area_inicial, int $idcc_direccion_final, int $usuarioid, int $idjefedirecto, int $idjefedirectosuperior, string $nombreusuario, int $centrocostoid, string $fecha_salida, string $fecha_regreso, string $motivo, string $descripcion, string $lugar_destino, string $fechacreacion, int $estado, string $actualizado_por, string $total, int $dias)
	{

		$return = 0;
		$this->strCodigosolicitud = $codigo_solicitud;
		$this->intidcc_area_inicial = $idcc_area_inicial;
		$this->intidcc_direccion_final = $idcc_direccion_final;
		$this->intUsuarioid = $usuarioid;
		$this->intIdjefedirecto = $idjefedirecto;
		$this->intIdjefedirectosuperior = $idjefedirectosuperior;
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
		$query_insert  = "INSERT INTO viaticos_generales(codigo_solicitud,idcc_area_inicial,idcc_area_final,usuarioid,idjefedirecto,idjefedirectosuperior,nombreusuario,centrocostoid, centrocostofinalid, fecha_salida,fecha_regreso,motivo,descripcion,lugar_destino,fechacreacion,estado,actualizado_por,total,dias) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$arrData = array(
			$this->strCodigosolicitud,
			$this->intidcc_area_inicial,
			$this->intidcc_direccion_final,
			$this->intUsuarioid,
			$this->intIdjefedirecto,
			$this->intIdjefedirectosuperior,
			$this->strNombreusuario,
			$this->intlistCentrosCosto,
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
			vg.comprobado_total as total_comprobado,
            cc.estado AS estado_centro,
			cc.nombre AS nombre_centro,
			cf.nombre AS nombre_centro_final
        FROM viaticos_generales vg
        LEFT JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro
		LEFT JOIN centros_costo cf ON vg.centrocostofinalid = cf.idcentro
        WHERE vg.estado != 0 AND  vg.usuarioid = $this->intUsuarioid";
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

	public function selectSolicitud(int $viaticoid)
	{
		//$this->intIdcategoria = $idcategoria;
		$this->intViaticoid = $viaticoid;
		$sql = "SELECT vg.idviatico,
            vg.codigo_solicitud,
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
			vg.comprobado_total,
			vg.total_conciliacion,
			vg.descripcion,
			vg.usuarioid,
			vg.comentariosjefatura,
			vg.fechajefatura,
			vg.comentariosjefaturasup,
			vg.fechajefaturasup,
			vg.comentarioscompras,
			vg.fechacompras,
			vg.rutadestino,
			vg.conciliacion,
			vg.comentarios_conciliacion,
			vg.docruta_conciliacion,
			vg.tipo_conciliacion,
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
			ban.id_banco,
			ban.nombre_banco,
			vg.idcc_area_inicial,
			cf.	id_area_centro_costos,
			cf.nombre_area_centro_costos AS nombre_centro_final,
			cf.id_direccion_centro_costo,
			dcc.id_direccion_centro_costo as idcc_area_final,
			dcc.nombre_direccion_centro_costo  AS nombre_direccion  
			FROM viaticos_generales as vg
			INNER JOIN usuarios AS u 
			ON vg.usuarioid = u.id_usuario
			INNER JOIN colaboradores as c
			ON u.id_colaborador = c.id_colaborador
			INNER JOIN bancos as ban 
			ON c.biaticos_id_banco = ban.id_banco
		    LEFT JOIN areas_centro_costos cf ON vg.idcc_area_final = cf.id_area_centro_costos
			LEFT JOIN direcciones_centro_costos AS dcc      
            ON cf.id_direccion_centro_costo = dcc.id_direccion_centro_costo

			WHERE vg.idviatico = $this->intViaticoid";
		$requestViaticos = $this->select($sql);

		$sql_detalle = "SELECT vc.idconcepto,
						                    vc.viaticoid,
											vc.concepto,
											vc.solicituddiaria,
											vc.subtotal,
											vc.comentario,
											vc.dias
									FROM viaticos_conceptos vc
									WHERE vc.viaticoid = $viaticoid";
		$requestProductos = $this->select_all($sql_detalle);

		$request = array(
			'viaticos' => $requestViaticos,
			'detalle' => $requestProductos
		);

		return $request;
	}


		public function selectSolicitudComprobante(int $viaticoid)
	{
		//$this->intIdcategoria = $idcategoria;
		$this->intViaticoid = $viaticoid;
		$sql = "SELECT vg.idviatico,
            vg.codigo_solicitud,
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
			vg.comprobado_total,
			vg.descripcion,
			vg.usuarioid,
			vg.comentariosjefatura,
			vg.fechajefatura,
            u.id_colaborador,
            c.id_colaborador,
			c.nombre_1,
			c.apellido_paterno,
			c.apellido_materno,
			c.telefono_personal,
			c.email_corporativo
			FROM viaticos_generales as vg
			INNER JOIN usuarios AS u 
			ON vg.usuarioid = u.id_usuario
			INNER JOIN colaboradores as c
			ON u.id_colaborador = c.id_colaborador
					WHERE vg.idviatico = $this->intViaticoid;
";
		$requestViaticos = $this->select($sql);

		$sql_detalle = "SELECT vc.idconcepto,
						                    vc.viaticoid,
											vc.concepto,
											vc.solicituddiaria,
											vc.subtotal,
											vc.comentario,
											vc.dias,
											vc.tiene_comprobante
									FROM viaticos_conceptos vc
									WHERE vc.viaticoid = $viaticoid";
		$requestProductos = $this->select_all($sql_detalle);

		$request = array(
			'viaticos' => $requestViaticos,
			'detalle' => $requestProductos
		);

		return $request;
	}

	

	// 	public function updateConceptoComprobante(int $idconcepto)
	// {
	// 	$this->intConceptoid = $idconcepto ;
	


	// 		$sql = "UPDATE viaticos_conceptos SET tiene_comprobante	 = ? WHERE idconcepto = $this->intConceptoid ";
	// 		$arrData = array(2);
	// 		$request = $this->update($sql, $arrData);

	// 	return $request;
	// }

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

		

			public function gestionCompras(int $dviatico , int $estado,  $comentariosCompras,  $rutadestino)
	{
		$this->intViaticoid = $dviatico ;
		$this->intEstado = $estado;
		$this->strComentarios = $comentariosCompras;
		$this->strRutaDestino = $rutadestino;

		$fechaCDMX = new DateTime('now', new DateTimeZone('America/Mexico_City'));
        $fechaCompras = $fechaCDMX->format('Y-m-d H:i:s');


			$sql = "UPDATE viaticos_generales SET estado = ?, comentarioscompras = ?,  fechacompras = ?,  rutadestino = ? WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intEstado,
				$this->strComentarios,
				$fechaCompras,
				$this->strRutaDestino
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}


	

			public function selectBancos()
		{
			$sql = "SELECT * FROM bancos 
					  WHERE id_banco != 1";
			$request = $this->select_all($sql);
			return $request;
		}

		

				public function updateColaboradores(int $intIdcolaborador,string  $strlistBancos, string $strbiaticos_nombre_titular, string $strbiaticos_numero_cuenta, string   $strbiaticos_clabe_interbancaria){
			$this->intIdcolaborador = $intIdcolaborador;
			$this->strBanco = $strlistBancos;
			$this->strTitular = $strbiaticos_nombre_titular;
			$this->strNumCuenta = $strbiaticos_numero_cuenta;
			$this->strClave = $strbiaticos_clabe_interbancaria;
		

	
				$sql = "UPDATE colaboradores SET biaticos_id_banco = ?, biaticos_nombre_titular = ?, biaticos_numero_cuenta = ?, biaticos_clabe_interbancaria = ? WHERE id_colaborador = $this->intIdcolaborador ";
				$arrData = array($this->strBanco, 
								 $this->strTitular, 
								 $this->strNumCuenta,
								 $this->strClave);
				$request = $this->update($sql,$arrData);
		
		    return $request;			
		}

						public function getUusarioData(int $intIdcolaborador){
		$this->intIdcolaborador = $intIdcolaborador;
		$sql = "SELECT 
			 u.id_usuario,
            u.id_colaborador,
            c.id_colaborador,
			c.nombre_1,
			c.apellido_paterno,
			c.apellido_materno,
			c.telefono_personal,
			c.email_corporativo,
			c.id_rol,
			c.id_banco,
			c.cuenta_bancaria,
			c.clabe_interbancaria,
			c.biaticos_id_banco,
			c.biaticos_nombre_titular,
			c.biaticos_numero_cuenta,
			c.biaticos_clabe_interbancaria,
			c.id_ccdireccion,
			c.id_ccarea,
			ccarea.id_area_centro_costos,
			ccarea.numero_area_centro_costos as num_cc_area,
			ccarea.nombre_area_centro_costos,
			ccdire.id_direccion_centro_costo,
			ccdire.numero_direccion_centro_costo as num_cc_direccion,
			ccdire.nombre_direccion_centro_costo



			FROM usuarios as u
			INNER JOIN colaboradores as c
			ON u.id_colaborador = c.id_colaborador
			LEFT JOIN direcciones_centro_costos as ccdire
			ON c.id_ccdireccion = ccdire.id_direccion_centro_costo
			LEFT JOIN areas_centro_costos as ccarea
			ON c.id_ccarea = ccarea.id_area_centro_costos

			WHERE u.id_usuario = $this->intIdcolaborador";
		$request = $this->select($sql);
		return $request;		
		}
		
	

	
	// public function inserComprobantesViaticos(int $concepto, int $viaticoid, string $rutaxml, string $rutapdf, string $fecha, string $comentarios, string $uuid, string $rfcemisor , $subtotal, $total, $fechafactura,$tipo)
	// {

	// 	$return = 0;
	// 	$this->intConcepto = $concepto;
	// 	$this->intViaticoid = $viaticoid;
	// 	$this->strRutaxml = $rutaxml;
	// 	$this->stRrutapdf = $rutapdf;
	// 	$this->strFecha_salida = $fecha;
	// 	$this->strComentarios = $comentarios;
	// 	$this->strUuid = $uuid;
	// 	$this->strRfcemisor = $rfcemisor;
	// 	$this->strSubtotal = $subtotal;
	// 	$this->strTotal = $total;
	// 	$this->strFechafactura = $fechafactura;
	// 	$this->strTipo = $tipo;


	// 	// $sql = "SELECT * FROM  viaticos_generales WHERE usuarioid = '{$this->intUsuarioid}' ";
	// 	// $request = $this->select_all($sql);

	// 	// if(empty($request))
	// 	// {
	// 	$query_insert  = "INSERT INTO comprobantes_viaticos_generales(conceptoid,viaticoid,rutaxml,rutapdf,fecha,comentarios,uuid,rfcemisor,subtotal,total,fechafactura,tipo) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";
	// 	$arrData = array(
	// 		$this->intConcepto,
	// 		$this->intViaticoid,
	// 		$this->strRutaxml,
	// 		$this->stRrutapdf,
	// 		$this->strFecha_salida,
	// 		$this->strComentarios,
	// 		$this->strUuid,
	// 		$this->strRfcemisor,
	// 		$this->strSubtotal,
	// 		$this->strTotal,
	// 		$this->strFechafactura,
	// 		$this->strTipo
	// 	);
	// 	$request_insert = $this->insert($query_insert, $arrData);
	// 	$return = $request_insert;
	// 	// }else{
	// 	// 	$return = "exist";
	// 	// }
	// 	return $return;
	// }

	// 	public function insertTotalesFactura(int $concepto, int $viaticoid, string $total)
	// {

	// 	$return = 0;
	// 	$this->intConcepto = $concepto;
	// 	$this->intViaticoid = $viaticoid;
	// 	$this->strTotal = $total;



	// 	// $sql = "SELECT * FROM  viaticos_generales WHERE usuarioid = '{$this->intUsuarioid}' ";
	// 	// $request = $this->select_all($sql);

	// 	// if(empty($request))
	// 	// {
	// 	$query_insert  = "INSERT INTO totales_vgfacturas_conceptos(conceptoid,viaticoid,total,fecha_subida) VALUES(?,?,?, NOW())";
	// 	$arrData = array(
	// 		$this->intConcepto,
	// 		$this->intViaticoid,
	//         $this->strTotal,
	// 	);
	// 	$request_insert = $this->insert($query_insert, $arrData);
	// 	$return = $request_insert;
	// 	// }else{
	// 	// 	$return = "exist";
	// 	// }
	// 	return $return;
	// }
	

	
	public function updateCcosto(int $intIdviatico, int $intIdCentrocosto, int $intgIddireccion)
	{
		$this->intViaticoid = $intIdviatico ;
		$this->intCentroCosto = $intIdCentrocosto;
		$this->intintgIddireccion = $intgIddireccion;
	


			$sql = "UPDATE viaticos_generales SET idcc_area_final = ? WHERE idviatico = $this->intViaticoid ";
			$arrData = array(
				$this->intintgIddireccion
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}







}
