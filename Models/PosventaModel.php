<?php 

	class PosventaModel extends Mysql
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
	// public $intidbanco;
	// public $strtitular;
	// public $strnocuenta;
	public $strFechacreacion;
	// public $nocuentaclave;
	// public $strsubtotal;
	// public $striva;
	public $strtotal;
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
	public $intNumEmpleado;
	public $strhorario_salida;
	public $strhorario_regreso;
    public $strlugar_compra;
    public $intIdsolicitud;
    public $strcantidad;
    public $strunidad;
    public $intprecioestimado;
    public $strproveedor;

    public $intSolicitudId;
    public $intIdMaterial;
    public $strUsuario;
	public $intidsolicitud;
	public $intidconcepto;
	public $strsubtotal;
	public $striva;
	public $intIdFactura;
	public $stradjunto_facturas;
	public $intcolaborador_id;
	public $strresponsable_nombre;
	public $intIdmaterial_id;
	public $intIdunidad_id;
	public $strunidad_texto;
	public $strcliente_value;
	public $strcliente_texto;
	public $strcliente_proyecto;
	public $strnombre_proyecto;
	public $strfechahora;
	public $strMotivo;
	public $strNombreArchivo;
	public $strResponsable;
	public $strjefeDirecto;
	public $strvin_trabajado;

	public $strTipoProducto;

	public $strunidad_otro;
	public function __construct()
		{
			parent::__construct();
		}

	
		public function generarCodigoSolicitud()
	{
		$fecha = date('Ymd'); // 20250606
		$prefijo = 'SOL-SP' . $fecha . '-';

		$sql = "SELECT codigo_solicitud FROM solicitud_posventa 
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


    public function insertSolicitudPosventa(
    $strCodigosolicitud,
    $intusuarioid,
    $intidjefedirecto,
    $intidjefesuperior,
    $idcc_area_inicial,
    $idcc_area_final,
    $lugar_compra,
	$motivo,
    $descripcion,
    $fechacreacion,
    $total
){

    $this->strCodigosolicitud = $strCodigosolicitud;
	$this->intusuarioid = $intusuarioid;
	$this->intidjefedirecto = $intidjefedirecto;
	$this->intidjefesuperior = $intidjefesuperior;
	$this->intidcc_area_inicial = $idcc_area_inicial;
	$this->intidcc_area_final = $idcc_area_final;
	$this->strlugar_compra = $lugar_compra;
	$this->strMotivo = $motivo;
	$this->strdescripcion = $descripcion;
	$this->strFechacreacion = $fechacreacion;
	$this->strtotal = $total;


			$query_insert = "INSERT INTO solicitud_posventa(codigo_solicitud,idusuario,idjefedirecto,idjefesuperior,idcc_area_inicial,idcc_area_final,lugar_compra,motivo,fecharegistro,descripcion,total) VALUES(?,?,?,?,?,?,?,?,?,?,?)";
			$arrData = array(
				$this->strCodigosolicitud,
				$this->intusuarioid,
				$this->intidjefedirecto,
				$this->intidjefesuperior,
                $this->intidcc_area_inicial,
                $this->intidcc_area_final,
                $this->strlugar_compra,
				$this->strMotivo,
                $this->strFechacreacion,
                $this->strdescripcion,
                $this->strtotal
			);

		    $idInsertado = $this->insert($query_insert, $arrData);


    return array(
        'idsolicitud'               => $idInsertado,
        'codigo_solicitud' => $this->strCodigosolicitud,
        'usuarioid'        => $this->intusuarioid,
        'fecharegistro'     => $this->strFechacreacion,
        'total'            => $this->strtotal
    );
}


public function insertSolicitudPosventaMaterial(
    $idSolicitud,
    $cantidad,
    $unidad,
    $descripcion,
    $precio_estimado,
    $proveedor_sugerido,
    $total,
	$nombreArchivoCotizacion 
){

    $this->intIdsolicitud = $idSolicitud;
	$this->strcantidad = $cantidad;
	$this->strunidad = $unidad;
	$this->strdescripcion = $descripcion;
	$this->intprecioestimado = $precio_estimado;
	$this->strproveedor = $proveedor_sugerido;
	$this->strtotal = $total; 
	$this->strNombreArchivo = $nombreArchivoCotizacion;


			$query_insert = "INSERT INTO materiales_solicitados(id_solicitud,cantidad,unidad,descripcion,precioestimado,proveedor,total,rutacotizacion) VALUES(?,?,?,?,?,?,?,?)";
			$arrData = array(
				$this->intIdsolicitud,
				$this->strcantidad,
				$this->strunidad,
				$this->strdescripcion,
                $this->intprecioestimado,
                $this->strproveedor,
                $this->strtotal,
				$this->strNombreArchivo
			);

            		$request_insert = $this->insert($query_insert, $arrData);
			$return = $request_insert;

		return $return;

}


	// 	public function selectSolicitudesPosventa(int $id_usuario)
	// {
		
	// 	$this->intUsuarioid = $id_usuario;
	// 	$sql = "SELECT 
    //         vr.idsolicitud,
    //         vr.codigo_solicitud, 
	// 		vr.idusuario,	
	// 		vr.lugar_compra,
	// 		vr.fecharegistro,
	// 		vr.estado,
	// 		vr.total
    //     FROM solicitud_posventa vr
    //     WHERE vr.estado != 0 AND  vr.idusuario = $this->intUsuarioid";
	// 	$request = $this->select_all($sql);
	// 	return $request;
	// }

	public function selectSolicitudesPosventa(int $id_usuario)
{
    	$this->intUsuarioid = $id_usuario;
		

    $sql = "SELECT 
                vr.idsolicitud,
                vr.codigo_solicitud, 
                vr.idusuario,	
                vr.lugar_compra,
                vr.fecharegistro,
                vr.estado,
                vr.total,
                CASE 
                    WHEN EXISTS (
                        SELECT 1 
                        FROM facturas_conceptos_posventa fcp 
                        WHERE fcp.idsolicitud = vr.idsolicitud 
                          AND fcp.estatus = 4
                    ) 
                    THEN 'SI'
                    ELSE 'NO'
                END AS comprobante_rechazado
            FROM solicitud_posventa vr
            WHERE vr.estado != 0 
              AND vr.idusuario = $this->intUsuarioid";

    $request = $this->select_all($sql);
    return $request;
}





public function selectSolicitudPosventa(int $idsolicitud)
{
    // Guardamos el id para usarlo en los SQL
    $this->intSolicitudId = $idsolicitud;
    $sql = "SELECT sp.*,
	         ci.id_area_centro_costos,
			ci.numero_area_centro_costos AS numero_centro_inicial,
			ci.nombre_area_centro_costos AS nombre_centro_inicial,
			dcci.id_direccion_centro_costo as idcc_area_inicial,
			dcci.nombre_direccion_centro_costo  AS nombre_direccion_inicial, 

			cf.id_area_centro_costos as id_area_centro_costos_final,
			cf.numero_area_centro_costos AS numero_centro_final,
			cf.nombre_area_centro_costos AS nombre_centro_final,
			dccf.id_direccion_centro_costo as idcc_area_final,
			dccf.nombre_direccion_centro_costo  AS nombre_direccion_final,
	
	
	 us.correo, col.nombre_1, col.nombre_2, col.apellido_paterno, col.apellido_materno,col.email_corporativo
            FROM solicitud_posventa sp
			INNER JOIN usuarios as us
			ON sp.idusuario = us.id_usuario
			INNER JOIN colaboradores as col
			ON us.id_colaborador = col.id_colaborador


			LEFT JOIN areas_centro_costos AS ci ON sp.idcc_area_inicial = ci.id_area_centro_costos
			LEFT JOIN direcciones_centro_costos AS dcci      
            ON ci.id_direccion_centro_costo = dcci.id_direccion_centro_costo

			LEFT JOIN areas_centro_costos AS cf ON sp.idcc_area_final = cf.id_area_centro_costos
			LEFT JOIN direcciones_centro_costos AS dccf      
            ON cf.id_direccion_centro_costo = dccf.id_direccion_centro_costo



            WHERE sp.idsolicitud = $this->intSolicitudId
            LIMIT 1";
    $requestSolicitud = $this->select($sql);

    // 2) Detalle / materiales solicitados
    // Trae todos los materiales vinculados a la solicitud
    $sql_detalle = "SELECT ms.*
                    FROM materiales_solicitados ms
                    WHERE ms.estatus !=0 AND ms.id_solicitud = $this->intSolicitudId
                    ORDER BY ms.idmaterial ASC";  
    $requestMateriales = $this->select_all($sql_detalle);

    // 3) Estructura de respuesta similar a tu función original
    $response = array(
        'solicitud'  => $requestSolicitud,   // encabezado
        'materiales' => $requestMateriales   // detalle
    );

    return $response;
}

public function selectSolicitudFacturas(int $idsolicitud){

			$this->intSolicitudId = $idsolicitud;
		$sql = "SELECT  fcp.*, ms.idmaterial, ms.descripcion as descripcion_material ,ms.cantidad  FROM facturas_conceptos_posventa fcp
             INNER JOIN 
             materiales_solicitados as ms ON fcp.idmaterial = ms.idmaterial
                    WHERE fcp.idsolicitud = $this->intSolicitudId";
		$request = $this->select_all($sql);
		return $request;

}




public function selectSolicitudPosventaAprobados(int $idsolicitud)
{
    // Guardamos el id para usarlo en los SQL
    $this->intSolicitudId = $idsolicitud;
    $sql = "SELECT sp.*, us.correo, col.nombre_1, col.nombre_2, col.apellido_paterno, col.apellido_materno
            FROM solicitud_posventa sp
			INNER JOIN usuarios as us
			ON sp.idusuario = us.id_usuario
			INNER JOIN colaboradores as col
			ON us.id_colaborador = col.id_colaborador
            WHERE sp.idsolicitud = $this->intSolicitudId
            LIMIT 1";
    $requestSolicitud = $this->select($sql);

    // 2) Detalle / materiales solicitados
    // Trae todos los materiales vinculados a la solicitud
    $sql_detalle = "SELECT ms.*
                    FROM materiales_solicitados ms
                    -- WHERE ms.estatus=3   AND ms.estatus_director = 3 AND  ms.id_solicitud = $this->intSolicitudId
					WHERE ms.estatus_director = 3 AND  ms.id_solicitud = $this->intSolicitudId
                    ORDER BY ms.idmaterial ASC";  //

    $requestMateriales = $this->select_all($sql_detalle);

    // 3) Estructura de respuesta similar a tu función original
    $response = array(
        'solicitud'  => $requestSolicitud,   // encabezado
        'materiales' => $requestMateriales   // detalle
    );

    return $response;
}






// public function selectSolicitudFacturasRechazadas(int $idsolicitud)
// {
//     // Guardamos el id para usarlo en los SQL
//     $this->intSolicitudId = $idsolicitud;
//     $sql = "SELECT sp.*, us.correo, col.nombre_1, col.nombre_2, col.apellido_paterno, col.apellido_materno
//             FROM solicitud_posventa sp
// 			INNER JOIN usuarios as us
// 			ON sp.idusuario = us.id_usuario
// 			INNER JOIN colaboradores as col
// 			ON us.id_colaborador = col.id_colaborador
//             WHERE sp.idsolicitud = $this->intSolicitudId
//             LIMIT 1";
//     $requestSolicitud = $this->select($sql);

//     // 2) Detalle / materiales solicitados
//     // Trae todos los materiales vinculados a la solicitud
//     $sql_detalle = "SELECT ms.*
//                     FROM materiales_solicitados ms
//                     WHERE ms.estatus=3 AND  ms.id_solicitud = $this->intSolicitudId
//                     ORDER BY ms.idmaterial ASC";  // cambia por tu PK real si fuera distinto
//     $requestMateriales = $this->select_all($sql_detalle);

//     // 3) Estructura de respuesta similar a tu función original
//     $response = array(
//         'solicitud'  => $requestSolicitud,   // encabezado
//         'materiales' => $requestMateriales   // detalle
//     );

//     return $response;
// }

public function selectSolicitudFacturasRechazadas(int $idsolicitud)
{
    // 1) Encabezado de la solicitud
    $this->intSolicitudId = $idsolicitud;

    $sql = "SELECT 
                sp.*, 
                us.correo, 
                col.nombre_1, col.nombre_2, col.apellido_paterno, col.apellido_materno
            FROM solicitud_posventa sp
            INNER JOIN usuarios AS us
                ON sp.idusuario = us.id_usuario
            INNER JOIN colaboradores AS col
                ON us.id_colaborador = col.id_colaborador
            WHERE sp.idsolicitud = $this->intSolicitudId
            LIMIT 1";
    $requestSolicitud = $this->select($sql);

    // 2) Detalle / materiales solicitados (ej. rechazados = estatus 3)
    $sql_detalle = "SELECT 
                        ms.*,
                        ms.estatus AS estatus_material
                    FROM materiales_solicitados ms
                    WHERE ms.estatus = 3 
                      AND ms.id_solicitud = $this->intSolicitudId
                    ORDER BY ms.idmaterial ASC";
    $requestMateriales = $this->select_all($sql_detalle);

    // 3) Facturas de la solicitud (estatus = 4)
    $sql_facturas = "SELECT 
                        fcp.*,
						ms.descripcion as decripcion_material,
                        fcp.descripcion AS estatus_factura
                    FROM facturas_conceptos_posventa fcp
					INNER JOIN  materiales_solicitados as ms
					ON ms.idmaterial = fcp.idmaterial
                    WHERE fcp.estatus = 4
                      AND fcp.idsolicitud = $this->intSolicitudId
                    ORDER BY fcp.idfactura ASC";
    $requestFacturas = $this->select_all($sql_facturas);

    // 4) Estructura de respuesta
    $response = array(
        'solicitud'  => $requestSolicitud,   // encabezado
        'materiales' => $requestMateriales,  // detalle materiales
        'facturas'   => $requestFacturas     // facturas con estatus 4
    );

    return $response;
}



public function selectSolicitudMaterialesRechazados(int $idsolicitud)
{

    $this->intSolicitudId = $idsolicitud;

    $sql = "SELECT 
                sp.*, 
                us.correo, 
                col.nombre_1, col.nombre_2, col.apellido_paterno, col.apellido_materno
            FROM solicitud_posventa sp
            INNER JOIN usuarios AS us
                ON sp.idusuario = us.id_usuario
            INNER JOIN colaboradores AS col
                ON us.id_colaborador = col.id_colaborador
            WHERE sp.idsolicitud = $this->intSolicitudId
            LIMIT 1";
    $requestSolicitud = $this->select($sql);
    $sql_detalle = "SELECT 
                        ms.*,
                        ms.estatus AS estatus_material
                    FROM materiales_solicitados ms
                    WHERE ms.estatus = 2 
                      AND ms.id_solicitud = $this->intSolicitudId
                    ORDER BY ms.idmaterial ASC";
    $requestMateriales = $this->select_all($sql_detalle);
    $response = array(
        'solicitud'  => $requestSolicitud,   
        'materiales' => $requestMateriales
    );

    return $response;
}




public function verificarUUID($uuid) {
    $this->uuid = $uuid;

			$sql = "SELECT * FROM facturas_conceptos_posventa WHERE uuid = '{$this->uuid}' ";

	$request = $this->select_all($sql);
    return $request ? true : false;
}







		public function evaluarMaterial(int $idmaterial,  $estado_documento,  $comentario, $jefeDirecto)
	{

	
		$this->intIdMaterial = $idmaterial;
		$this->intEstado = $estado_documento;
		$this->strComentario = $comentario;
		$this->strjefeDirecto = $jefeDirecto;
		
			$sql = "UPDATE materiales_solicitados SET estatus = ?, comentario = ?, autorizo_jefedirecto = ?, estatus_director=1, comentario_director='', autorizo_jefesuperior=''  WHERE idmaterial  = $this->intIdMaterial ";
			$arrData = array($this->intEstado, 
								 $this->strComentario,
								$this->strjefeDirecto);
			$request = $this->update($sql, $arrData);
			if ($request) {
				$request = 'ok';
			} else {
				$request = 'error';
			}

		return $request;
	}

public function evaluarMaterialDirector(int $idmaterial, $estado_documento, $comentario, $jefeSuperior)
{
    $this->intIdMaterial   = $idmaterial;
    $this->intEstado       = $estado_documento;
    $this->strComentario   = $comentario;
    $this->strjefeDirecto  = $jefeSuperior;

    if ($this->intEstado == 2) {
        // Si el estado_documento es 2, también actualiza estatus = 1
        $sql = "UPDATE materiales_solicitados 
                SET estatus_director = ?, 
                    comentario_director = ?, 
                    autorizo_jefesuperior = ?, 
                    estatus = 2
                WHERE idmaterial = ?";
        $arrData = array(
            $this->intEstado,
            $this->strComentario,
            $this->strjefeDirecto,
            $this->intIdMaterial
        );
    } else {
        // Si es cualquier otro valor, solo actualiza estatus_director
        $sql = "UPDATE materiales_solicitados 
                SET estatus_director = ?, 
                    comentario_director = ?, 
                    autorizo_jefesuperior = ?
                WHERE idmaterial = ?";
        $arrData = array(
            $this->intEstado,
            $this->strComentario,
            $this->strjefeDirecto,
            $this->intIdMaterial
        );
    }

    $request = $this->update($sql, $arrData);
    return $request ? 'ok' : 'error';
}


	// 		public function evaluarFactura(int $idfactura,  $estado_documento,  $comentario)
	// {

	
	// 	$this->intIdFactura = $idfactura;
	// 	$this->intEstado = $estado_documento;
	// 	$this->strComentario = $comentario;

		
	// 		$sql = "UPDATE facturas_conceptos_posventa SET uuid= '', subtotal = '0.00', iva='0.00', total='0.00', estatus = ?, comentarios = ?  WHERE idfactura  = $this->intIdFactura ";
	// 		$arrData = array($this->intEstado, 
	// 							 $this->strComentario);
	// 		$request = $this->update($sql, $arrData);
	// 		if ($request) {
	// 			$request = 'ok';
	// 		} else {
	// 			$request = 'error';
	// 		}

	// 	return $request;
	// }

	

public function evaluarFactura(int $idfactura, int $estado_documento, string $comentario, int $idsolicitud)
{
    $this->intIdFactura  = $idfactura;
    $this->intEstado     = $estado_documento;
    $this->strComentario = $comentario;

    if (in_array($this->intEstado, [2, 4], true)) {
        // 2 ó 4: limpiar montos y UUID
        $sql = "UPDATE facturas_conceptos_posventa 
                   SET uuid = '',
                       subtotal = '0.00',
                       iva = '0.00',
                       total = '0.00',
                       estatus = ?,
                       comentarios = ?
                 WHERE idfactura = ?";
        $arrData = [$this->intEstado, $this->strComentario, $this->intIdFactura];
    } else {
        // 3 (y cualquier otro que quieras dejar intacto): solo estatus/comentarios
        $sql = "UPDATE facturas_conceptos_posventa 
                   SET estatus = ?,
                       comentarios = ?
                 WHERE idfactura = ?";
        $arrData = [$this->intEstado, $this->strComentario, $this->intIdFactura];
    }

    $ok = $this->update($sql, $arrData);

    if ($ok) {
        // Recalcula totales de la solicitud (con tus reglas de estatus vigentes dentro de este método)
        $this->recalcularTotalesSolicitud(idsolicitud: $idsolicitud);
        return 'ok';
    }
    return 'error';
}




private function recalcularTotalesSolicitud(int $idsolicitud): void
{
    $sql = "UPDATE solicitud_posventa sp
               SET sp.facturas_subtotal = (
                       SELECT COALESCE(SUM(f.subtotal), 0)
                       FROM facturas_conceptos_posventa f
                       WHERE f.idsolicitud = sp.idsolicitud
                         AND f.estatus NOT IN (0)
                   ),
                   sp.facturas_iva = (
                       SELECT COALESCE(SUM(f.iva), 0)
                       FROM facturas_conceptos_posventa f
                       WHERE f.idsolicitud = sp.idsolicitud
                         AND f.estatus NOT IN (0)
                   ),
                   sp.facturas_total = (
                       SELECT COALESCE(SUM(f.total), 0)
                       FROM facturas_conceptos_posventa f
                       WHERE f.idsolicitud = sp.idsolicitud
                         AND f.estatus NOT IN (0)
                   )
             WHERE sp.idsolicitud = ?";
    $this->update($sql, [$idsolicitud]);
}










public function countPendientes(int $idSolicitud) {
    $this->intIdsolicitud = $idSolicitud;
  $sql = "SELECT COUNT(*) AS c FROM materiales_solicitados WHERE id_solicitud = $this->intIdsolicitud AND estatus = 1";
  return $this->select($sql, array($idSolicitud)); // luego en el controlador haces intval($row['c'])
}

public function countPendientesDirector(int $idSolicitud) {
    $this->intIdsolicitud = $idSolicitud;
  $sql = "SELECT COUNT(*) AS c FROM materiales_solicitados WHERE id_solicitud = $this->intIdsolicitud AND estatus_director = 1";
  return $this->select($sql, array($idSolicitud)); // luego en el controlador haces intval($row['c'])
}

public function verificarRechazadas(int $idSolicitud)
{
    $this->intIdsolicitud = $idSolicitud;

    // 🔹 Corrección de doble signo de $ y consulta simplificada
    $sql = "SELECT COUNT(*) as total FROM materiales_solicitados 
            WHERE id_solicitud = $this->intIdsolicitud AND estatus = 2";

    $result = $this->select($sql);

    // 🔹 Si hay al menos 1 registro rechazado → "rechazada", si no → "aprobada"
    if (!empty($result) && $result['total'] > 0) {
        return "rechazada";
    } else {
        return "aprobada";
    }
}

public function verificarRechazadasDirector(int $idSolicitud)
{
    $this->intIdsolicitud = $idSolicitud;

    // 🔹 Corrección de doble signo de $ y consulta simplificada
    $sql = "SELECT COUNT(*) as total FROM materiales_solicitados 
            WHERE id_solicitud = $this->intIdsolicitud AND estatus_director = 2";

    $result = $this->select($sql);

    // 🔹 Si hay al menos 1 registro rechazado → "rechazada", si no → "aprobada"
    if (!empty($result) && $result['total'] > 0) {
        return "rechazada";
    } else {
        return "aprobada";
    }
}
 


public function getDatosCorreoSolicitud(int $idSolicitud): array
{
    $idSolicitud = intval($idSolicitud);
    // Ajusta nombres de tabla/columnas según tu esquema real:
    $sql = "SELECT 
                sp.codigo_solicitud,
                sp.fecharegistro,
                u.correo AS emailSolicitante
            FROM solicitud_posventa sp
            JOIN usuarios u ON u.id_usuario = sp.idusuario
            WHERE sp.idsolicitud = {$idSolicitud}
            LIMIT 1;
            
            
            ";
    $row = $this->select($sql);
    return $row ?: [];
}



		public function updateEstadoSolicitud(int $idSolicitud, $usuarioaprobo, $fechaHora,$estado)
	{
		$this->intIdsolicitud = $idSolicitud ;
        // $esstado =5;
        $this->strUsuario = $usuarioaprobo;
		$this->strFecha = $fechaHora;



			$sql = "UPDATE solicitud_posventa SET estado = ?, usuario_aprobo = ?, fecha_horajefeuno = ? WHERE idsolicitud = $this->intIdsolicitud ";
			$arrData = array(
				$estado,
				$this->strUsuario,
				$this->strFecha
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}

			public function updateEstadoSolicitudDirector(int $idSolicitud, $usuarioaprobo, $fechaHora ,$estado)
	{
		$this->intIdsolicitud = $idSolicitud ;
        // $esstado =8;
        $this->strUsuario = $usuarioaprobo;
		$this->strFecha = $fechaHora;



			$sql = "UPDATE solicitud_posventa SET estado = ?, director = ? WHERE idsolicitud = $this->intIdsolicitud ";
			$arrData = array(
				$estado,
				$this->strUsuario
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}


			public function updateEstadoComprasSolicitud(int $idSolicitud, $usuarioaprobo, $fechaHora)
	{

		
		$this->intIdsolicitud = $idSolicitud ;
        // $esstado =5;
        $this->strUsuario = $usuarioaprobo;
		$this->strFecha = $fechaHora;



			$sql = "UPDATE solicitud_posventa SET  usuario_aprobo_compras = ?, fecha_horacompras = ? WHERE idsolicitud = $this->intIdsolicitud ";
			$arrData = array(
				// $esstado,
				$this->strUsuario,
				$this->strFecha
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}


				public function updateAdjuntoFacturas(int $idSolicitud, $adjunto_facturas)
	{

		
		$this->intIdsolicitud = $idSolicitud ;
        $this->stradjunto_facturas = $adjunto_facturas;




			$sql = "UPDATE solicitud_posventa SET adjunto_facturas = ? WHERE idsolicitud = $this->intIdsolicitud ";
			$arrData = array(
				$this->stradjunto_facturas,
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}


	public function posventaInsertDetalle(
	            $idsolicitud, 
                $idconcepto,       
                $tipo,   
                $uuid,           
                $folio_factura,  
                $fecha_comprobante,
                $descripcion,      
                $proveedor,        
                $rfc_proveedor,    
                $tiporelacion,     
                $cfdirelacionado,  
                $lugarexpedicion, 
                $subtotal,         
                $iva,              
                $total,            
                $ruta_xml,         
                $ruta_pdf){

		$this->intidsolicitud = $idsolicitud;
		$this->intidconcepto = $idconcepto;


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
		$this->strXml = $ruta_xml;
		$this->strPdf = $ruta_pdf;
	    $this->strsubtotal = $subtotal;
		$this->striva = $iva;
		$this->strtotal = $total;


		$query_insert = "INSERT INTO facturas_conceptos_posventa(idmaterial,idsolicitud,tipo,uuid,folio_factura,descripcion,proveedor,rfcproveedor,fechafactura,tiporelacion,cfdirelacionado,lugarexpedicion,rutaxml,rutapdf,subtotal,iva,total) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$arrData = array(
			$this->intidconcepto,
			$this->intidsolicitud,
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
			$this->strXml,
			$this->strPdf,
			$this->strsubtotal,
			$this->striva,
			$this->strtotal,
		);
		$request_insert = $this->insert($query_insert, $arrData);
			$return = $request_insert;

		return $return;

	}




	public function posventaupdateDetalle(
	            $idsolicitud, 
                $idconcepto,       
                $tipo,   
                $uuid,           
                $folio_factura,  
                $fecha_comprobante,
                $descripcion,      
                $proveedor,        
                $rfc_proveedor,    
                $tiporelacion,     
                $cfdirelacionado,  
                $lugarexpedicion, 
                $subtotal,         
                $iva,              
                $total,            
                $ruta_xml,         
                $ruta_pdf){

		$this->intidsolicitud = $idsolicitud;
		$this->intidconcepto = $idconcepto;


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
		$this->strXml = $ruta_xml;
		$this->strPdf = $ruta_pdf;
	    $this->strsubtotal = $subtotal;
		$this->striva = $iva;
		$this->strtotal = $total;
		$estatus =1;



			$sql = "UPDATE facturas_conceptos_posventa SET idsolicitud = ?, tipo = ?, uuid = ?, folio_factura = ?, descripcion=?, proveedor=?, rfcproveedor=?, fechafactura=?, tiporelacion=?, cfdirelacionado=?, lugarexpedicion=?, rutaxml = ?,rutapdf = ?, subtotal=?, iva=?, total=?, estatus=1, comentarios ='' WHERE idmaterial = $this->intidconcepto ";
			$arrData = array(
				$this->intidsolicitud,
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
				$this->strXml,
				$this->strPdf,
				$this->strsubtotal,
				$this->striva,
				$this->strtotal
			);
		
		
	
	
		$request = $this->update($sql, $arrData);
			$return = $request;

		return $return;

	}























	public function actualizarsolicitudInicial($idsolicitud, $subtotal, $iva, $total, $fechaHora){
				
		$this->intIdsolicitud = $idsolicitud ;
		$this->strsubtotal = $subtotal;
		$this->striva = $iva;
		$this->strtotal = $total;
		$this->strFecha = $fechaHora;


			$sql = "UPDATE solicitud_posventa SET adjunto_facturas = 'SI', facturas_subtotal = ?, facturas_iva = ?, facturas_total = ?, date_invoice_upload=? WHERE idsolicitud = $this->intIdsolicitud ";
			$arrData = array(
				$this->strsubtotal,
				$this->striva,
				$this->strtotal,
				$this->strFecha
			);
			$request = $this->update($sql, $arrData);

		return $request;

	}



	public function finalizarSolicitudModel($intidsolicitud, $intEstado, $adjunto_facturas){
		$this->intIdsolicitud = $intidsolicitud ;
		$this->intEstado = $intEstado ;
		$this->stradjunto_facturas = $adjunto_facturas ;

			$sql = "UPDATE solicitud_posventa SET estado = ?, adjunto_facturas = ? WHERE idsolicitud = $this->intIdsolicitud ";
			$arrData = array(
				$this->intEstado,
				$this->stradjunto_facturas
			);
			$request = $this->update($sql, $arrData);

		return $request;

	}

public function selectSolicitantes()
{
    $sql = "SELECT 
                usp.idusuario,
                usp.colaborador_id,
                col.id_colaborador,
                CONCAT_WS(' ', col.nombre_1, col.apellido_paterno, col.apellido_materno) AS nombre_completo
            FROM usuarios_solicitudes_posventa AS usp
            INNER JOIN colaboradores AS col 
                ON usp.colaborador_id = col.id_colaborador";
                
    $request = $this->select_all($sql);
    return $request;
}

	public function inserDetalleInventario($colaborador_id, $responsable_nombre, $material_id, $unidad_id, $unidad_texto, $unidad_otro, $cliente_id, $cliente_texto, $cliente_proyecto, $nombre_proyecto, $fechahora, $tipo_producto, $vin_trabajado)
	{
		$this->intcolaborador_id = $colaborador_id;
		$this->strresponsable_nombre = $responsable_nombre;
		$this->intIdmaterial_id = $material_id;
		$this->intIdunidad_id= $unidad_id;
		$this->strunidad_texto = $unidad_texto;
		$this->strunidad_otro = $unidad_otro;
		$this->strcliente_value = $cliente_id;
		$this->strcliente_texto = $cliente_texto;
		$this->strcliente_proyecto = $cliente_proyecto;
		$this->strnombre_proyecto = $nombre_proyecto;
		$this->strfechahora = $fechahora;
		$this->strTipoProducto = $tipo_producto;
		$this->strvin_trabajado = $vin_trabajado;


		$query_insert = "INSERT INTO posventa_inventario(colaborador_id,responsable_nombre,material_id,unidad_id,unidad_texto,unidad_otro,cliente_value,cliente_texto,cliente_proyecto,nombre_proyecto,fecha_asignacion,tipo,vin_trabajado) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";
			$arrData = array(
				$this->intcolaborador_id,
				$this->strresponsable_nombre,
				$this->intIdmaterial_id,
				$this->intIdunidad_id,
                $this->strunidad_texto,
				$this->strunidad_otro,
                $this->strcliente_value,
                $this->strcliente_texto,
                $this->strcliente_proyecto,
                $this->strnombre_proyecto,
                $this->strfechahora,
				$this->strTipoProducto,
				$this->strvin_trabajado
			);


			$request_insert = $this->insert($query_insert, $arrData);
			return $request_insert;
}


public function actualizasEstatusMaterial($idmaterial){
		
		$this->intIdMaterial = $idmaterial;
		$estatus = 'SI';

			$sql = "UPDATE materiales_solicitados SET agrego_detalle = ?  WHERE idmaterial  = $this->intIdMaterial ";
			$arrData = array($estatus);
			$request = $this->update($sql, $arrData);
			if ($request) {
				$request = 'ok';
			} else {
				$request = 'error';
			}

		return $request;
}

public function updateSolicitudPosventa($idSolicitud,$lugar_compra,$motivo,$descripcion,$estado,$fechacreacion,$total){
	$this->intIdsolicitud = $idSolicitud;
	$this->strlugar_compra = $lugar_compra;
	$this->strMotivo = $motivo;
	$this->strdescripcion = $descripcion;
	$this->strFechacreacion = $fechacreacion;
	$this->strtotal = $total;
				$sql = "UPDATE solicitud_posventa SET lugar_compra = ?, motivo = ?, descripcion = ?, estado = ?, fecharegistro = ?, total = ?  WHERE idsolicitud  = $this->intIdsolicitud ";
			$arrData = array(
				$this->strlugar_compra,
				$this->strMotivo,
				$this->strdescripcion,
				$estado,
				$this->strFechacreacion,
				$this->strtotal
			);
			$request = $this->update($sql, $arrData);
			if ($request) {
				$request = 'ok';
			} else {
				$request = 'error';
			}

		return $request;

}

public function updateSolicitudPosventaMaterial(int $idsolicitud,$idmaterial,$cantidad,$unidad,$descMat,$precio_estimado,$proveedor_sugerido,$totalLinea,$estatusMandatorio,$nombreArchivoCotizacion){
	$this->intIdsolicitud = $idsolicitud;
	$this->intIdmaterial_id = $idmaterial;
	$this->strcantidad = $cantidad;
	$this->strunidad = $unidad;
	$this->strdescripcion = $descMat;
	$this->intprecioestimado = $precio_estimado;
	$this->strproveedor = $proveedor_sugerido;
	$this->strtotal = $totalLinea;
	$this->intEstado = $estatusMandatorio;
	$this->strNombreArchivo = $nombreArchivoCotizacion;
	// $this->strResponsable = $usuarioReviso;
	

		$sql = "UPDATE materiales_solicitados SET cantidad = ?, unidad = ?, descripcion = ?, precioestimado = ?, proveedor = ?, total = ?, comentario='', autorizo_jefedirecto='', estatus=?, estatus_director=?, rutacotizacion=?   WHERE idmaterial  = $this->intIdmaterial_id ";
			$arrData = array(
				$this->strcantidad,
				$this->strunidad,
				$this->strdescripcion,
				$this->intprecioestimado,
				$this->strproveedor,
				$this->strtotal,
				$this->intEstado,
				$this->intEstado,
				$this->strNombreArchivo
				// $this->strResponsable
			);
			$request = $this->update($sql, $arrData);
			if ($request) {
				$request = 'ok';

				$this->recalcularTotalesSolicitudMateriales(idsolicitud: $idsolicitud);

			} else {
				$request = 'error';
			}

		return $request;
	
}


private function recalcularTotalesSolicitudMateriales(int $idsolicitud): void
{
    $sql = "UPDATE solicitud_posventa sp
               SET sp.total = (
                       SELECT COALESCE(SUM(f.total), 0)
                       FROM materiales_solicitados f
                       WHERE f.id_solicitud  = sp.idsolicitud
                        AND f.estatus NOT IN (0)
                   )
             WHERE sp.idsolicitud = ?";
    $this->update($sql, [$idsolicitud]);
}



			public function updateCcosto(int $intIdviatico, int $intIdCentrocosto, int $intgIddireccion)
	{
		$this->intViaticoid = $intIdviatico ;
		$this->intCentroCosto = $intIdCentrocosto;
		$this->intintgIddireccion = $intgIddireccion;
	


			$sql = "UPDATE solicitud_posventa SET idcc_area_final = ? WHERE idsolicitud = $this->intViaticoid ";
			$arrData = array(
				$this->intintgIddireccion
			);
			$request = $this->update($sql, $arrData);

		return $request;
	}

   







	}
		
 ?>