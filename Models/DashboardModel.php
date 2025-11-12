<?php
class DashboardModel extends Mysql
{
	public function __construct()
	{
		parent::__construct();
	}

	public function cantGenerales()
	{
		$sql = "SELECT COUNT(*) as total FROM viaticos_generales WHERE estado >= 8 AND conciliacion = 'Conciliado'";
		$request = $this->select($sql);
		$total = $request['total'];
		return $total;
	}
	public function cantVuelosHoteles()
	{
		$sql = "SELECT COUNT(*) as total FROM viaticos_vuelos_hoteles WHERE estado_viatico =10";
		$request = $this->select($sql);
		$total = $request['total'];
		return $total;
	}

	public function cantSolRetraso()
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
      AND DATE(vg.fecha_regreso) <= CURDATE()
    ORDER BY vg.fecha_regreso ASC;";

		$viaticos = $this->select_all($sql);

		$totalConRetraso = 0;

		foreach ($viaticos as &$viatico) {
			$idViatico = $viatico['idviatico'];

			$sqlComprobantes = "SELECT * FROM comprobantes_viaticos_generales WHERE viaticoid = $idViatico";
			$comprobantes = $this->select_all($sqlComprobantes);
			$viatico['comprobantes'] = $comprobantes;

			$sqlConceptos = "SELECT * FROM viaticos_conceptos WHERE viaticoid = $idViatico";
			$conceptos = $this->select_all($sqlConceptos);
			$viatico['conceptos'] = $conceptos;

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

			$diasRetraso = 0;
			if ($faltan) {
				$fechaHoy = new DateTime();
				$fechaRegreso = new DateTime($viatico['fecha_regreso']);

				if ($fechaRegreso < $fechaHoy) {
					$intervalo = $fechaRegreso->diff($fechaHoy);
					$diasRetraso = $intervalo->days;
				}

				$totalConRetraso++;
			}

			$viatico['dias_retraso'] = $diasRetraso;
		}

		return [
			'viaticos' => $viaticos,
			'total_con_retraso' => $totalConRetraso
		];
	}


	public function cantSolPendientesEvaluar()
	{
		$sql = "SELECT COUNT(DISTINCT vg.idviatico) AS total_pendientes
            FROM viaticos_generales vg
            INNER JOIN comprobantes_viaticos_generales c 
                ON vg.idviatico = c.viaticoid
            WHERE vg.estado = 10
              AND DATE(vg.fecha_regreso) <= CURDATE()
              AND c.estado_documento = 1";

		return $this->select($sql); // Esto devuelve un array asociativo: ['total_pendientes' => X]
	}




	public function solicitudesPendientesGerentesGenerales()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es GERENTE (rol 3)
		if ($rolid != 3) {
			return []; // No es gerente → devolver un array vacío → no muestra nada
		}

		$where = "WHERE vg.idjefedirecto = $idUser AND vg.estado = 2";

		$sql = "SELECT 
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.nombreusuario,
				vg.centrocostoid,
				vg.fecha_salida,
				vg.fecha_regreso,
				vg.motivo,
				vg.descripcion,
				vg.lugar_destino,
				vg.fechacreacion,
				vg.estado,
				vg.actualizado_por,
				vg.fechaactualizacion,
				vg.total,
				vg.dias,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				c.id_colaborador,
				c.nombre_1,
				c.apellido_paterno,
				c.apellido_materno,
                
				us.id_usuario ,
				us.correo 
			FROM viaticos_generales AS vg
			INNER JOIN colaboradores AS c ON vg.idjefedirecto = c.id_colaborador
			INNER JOIN usuarios as us on vg.usuarioid = us.id_usuario 
			$where
			ORDER BY vg.fechacreacion DESC";

		$request = $this->select_all($sql);
		return $request;
	}

	public function solicitudesPendientesDirectores()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		if ($rolid != 4) {
			return []; // No es director → devolver un array vacío → no muestra nada
		}


		$where = "WHERE 
		(vg.idjefedirectosuperior = $idUser AND vg.estado IN (5, 2))
		OR
		(vg.idjefedirecto = $idUser AND vg.estado = 2)";

		$sql = "SELECT DISTINCT
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.nombreusuario,
				vg.centrocostoid,
				vg.fecha_salida,
				vg.fecha_regreso,
				vg.motivo,
				vg.descripcion,
				vg.lugar_destino,
				vg.fechacreacion,
				vg.estado,
				vg.actualizado_por,
				vg.fechaactualizacion,
				vg.total,
				vg.dias,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo 
			FROM viaticos_generales AS vg
			LEFT JOIN colaboradores AS csup ON vg.idjefedirectosuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vg.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vg.usuarioid = us.id_usuario
			$where
			ORDER BY vg.fechacreacion DESC";

		$request = $this->select_all($sql);
		return $request;
	}



	public function solicitudesPendientesCobranza()
	{


		$sql = "SELECT DISTINCT
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.nombreusuario,
				vg.centrocostoid,
				vg.fecha_salida,
				vg.fecha_regreso,
				vg.motivo,
				vg.descripcion,
				vg.lugar_destino,
				vg.fechacreacion,
				vg.estado,
				vg.actualizado_por,
				vg.fechaactualizacion,
				vg.total,
				vg.dias,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				us.correo
			FROM viaticos_generales AS vg
			INNER JOIN usuarios AS us ON vg.usuarioid = us.id_usuario
			WHERE vg.estado = 8
			ORDER BY vg.fechacreacion DESC";

		$request = $this->select_all($sql);
		return $request;
	}


	public function solicitudesPorArea()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		// if ($rolid != 4) {
		// 	return []; // No es director → devolver un array vacío → no muestra nada
		// }

		$where = "WHERE 
		((vg.idjefedirectosuperior = $idUser) AND (vg.estado = 9 OR vg.estado = 10))
		OR
		((vg.idjefedirecto = $idUser) AND (vg.estado = 9 OR vg.estado = 10))";

		$sql = "SELECT DISTINCT
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.nombreusuario,
				vg.centrocostoid,
				vg.fecha_salida,
				vg.fecha_regreso,
				vg.motivo,
				vg.descripcion,
				vg.lugar_destino,
				vg.fechacreacion,
				vg.estado,
				vg.actualizado_por,
				vg.fechaactualizacion,
				vg.total,
				vg.dias,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo 
			FROM viaticos_generales AS vg
			LEFT JOIN colaboradores AS csup ON vg.idjefedirectosuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vg.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vg.usuarioid = us.id_usuario
			$where
			ORDER BY vg.fechacreacion DESC
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}




	public function solicitudesPendientesDierccionGral()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		// if ($rolid != 4) {
		// 	return []; // No es director → devolver un array vacío → no muestra nada
		// }



		// $where = "AND 
		// 	(vg.idjefedirectosuperior = $idUser AND vg.estado = 2)
		// 	OR
		// 	(vg.idjefedirecto = $idUser AND vg.estado = 2)";


		$where = " AND  (vg.idjefedirecto = $idUser AND vg.estado = 2)";
		// 	OR
		// 	(vg.idjefedirecto = $idUser AND vg.estado = 2)";

		// $where = "WHERE vg.estado = 2 AND csup.id_rol = 3";

		$sql = "SELECT
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.nombreusuario,
				vg.centrocostoid,
				vg.fecha_salida,
				vg.fecha_regreso,
				vg.motivo,
				vg.descripcion,
				vg.lugar_destino,
				vg.fechacreacion,
				vg.estado,
				vg.actualizado_por,
				vg.fechaactualizacion,
				vg.total,
				vg.dias,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				us.id_usuario,
				us.correo, 
				us.id_colaborador, 
				col.id_colaborador,
				col.id_rol
			FROM viaticos_generales AS vg
			INNER JOIN usuarios AS us ON vg.usuarioid = us.id_usuario
			INNER JOIN colaboradores as col ON us.id_colaborador = col.id_colaborador 
			WHERE vg.estado = 2 AND col.id_rol = 4
			$where
			ORDER BY vg.fechacreacion DESC
			
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}



	public function solicitudesPendientesSRraultelles()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		// if ($rolid != 4) {
		// 	return []; // No es director → devolver un array vacío → no muestra nada
		// }

		$where = "WHERE vr.estado = 2 AND csup.id_rol = 3";

		$sql = "SELECT
				vr.idviatico,
				vr.codigo_solicitud,
				vr.usuarioid,
				vr.idjefedirecto,
				vr.idjefedirectosuperior,
				vr.centrocostoid,
				vr.fecha_salida,
				vr.fecha_regreso,
				vr.motivo,
				vr.descripcion,
				vr.lugar_destino,
				vr.fechacreacion,
				vr.estado,
				vr.subtotal,
				vr.iva,
				vr.total,
				vr.comentariosjefatura,
				vr.fechajefatura,
				vr.comentariosjefaturasup,
				vr.fechajefaturasup,
				vr.comentarioscompras,
				vr.fechacompras,
				us.id_usuario,
				us.correo as email_coporativo, 
				us.id_colaborador, 
				col.id_colaborador,
				col.id_rol,
				col.email_corporativo
			FROM viaticos_reembolsos AS vr
			INNER JOIN usuarios AS us ON vr.usuarioid = us.id_usuario
			INNER JOIN colaboradores as col ON us.id_colaborador = col.id_colaborador 
			WHERE vr.estado = 2 AND col.id_rol = 4
			ORDER BY vr.fechacreacion DESC
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}


	public function solicitudesPendientesClaraRaul()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		// if ($rolid != 4) {
		// 	return []; // No es director → devolver un array vacío → no muestra nada
		// }

		// $where = "WHERE vr.estado = 2 AND csup.id_rol = 3";


		$where = " AND  (vr.idjefedirecto = $idUser AND vr.estado = 2)";

		$sql = "SELECT
				vr.idviatico,
				vr.codigo_solicitud,
				vr.usuarioid,
				vr.idjefedirecto,
				vr.idjefedirectosuperior,
				vr.centrocostoid,
				vr.fecha_salida,
				vr.fecha_regreso,
				vr.motivo,
				vr.descripcion,
				vr.lugar_destino,
				vr.fechacreacion,
				vr.estado,
				vr.subtotal,
				vr.iva,
				vr.total,
				vr.comentariosjefatura,
				vr.fechajefatura,
				vr.comentariosjefaturasup,
				vr.fechajefaturasup,
				vr.comentarioscompras,
				vr.fechacompras,
				us.id_usuario,
				us.correo as email_coporativo, 
				us.id_colaborador, 
				col.id_colaborador,
				col.id_rol,
				col.email_corporativo
			FROM viaticos_comprobaciones_clara AS vr
			INNER JOIN usuarios AS us ON vr.usuarioid = us.id_usuario
			INNER JOIN colaboradores as col ON us.id_colaborador = col.id_colaborador 
			-- WHERE vr.estado = 2 AND col.id_rol = 4
			 $where
			ORDER BY vr.fechacreacion DESC
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}


	public function mostrarTodasSolicitudes()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		// if ($rolid != 4) {
		// 	return []; // No es director → devolver un array vacío → no muestra nada
		// }

		$where = "WHERE vg.estado = 10";

		$sql = "SELECT
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.nombreusuario,
				vg.centrocostoid,
				vg.fecha_salida,
				vg.fecha_regreso,
				vg.motivo,
				vg.descripcion,
				vg.lugar_destino,
				vg.fechacreacion,
				vg.estado,
				vg.actualizado_por,
				vg.fechaactualizacion,
				vg.total,
				vg.dias,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				us.id_usuario,
				us.correo, 
				us.id_colaborador, 
				col.id_colaborador,
				col.id_rol
			FROM viaticos_generales AS vg
			INNER JOIN usuarios AS us ON vg.usuarioid = us.id_usuario
			INNER JOIN colaboradores as col ON us.id_colaborador = col.id_colaborador 
			WHERE vg.estado = 10
			ORDER BY vg.fechacreacion DESC
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}



	/////////////////////////////////////////////////////////////////////////////
	/////////////////////// VUELOS MAS HOTEL/////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////


	public function solicitudesPendientesVHGerentesGenerales()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es GERENTE (rol 3)
		if ($rolid != 3) {
			return []; // No es gerente → devolver un array vacío → no muestra nada
		}

		$where = "WHERE vg.idjefedirecto = $idUser AND vg.estado_viatico = 2";

		$sql = "SELECT 
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.centrocostoid,
				vg.motivo,
				vg.descripcion,
				vg.fecha_registro,
				vg.estado_viatico,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				c.id_colaborador,
				c.nombre_1,
				c.apellido_paterno,
				c.apellido_materno,
                
				us.id_usuario ,
				us.correo 
			FROM viaticos_vuelos_hoteles AS vg
			INNER JOIN colaboradores AS c ON vg.idjefedirecto = c.id_colaborador
			INNER JOIN usuarios as us on vg.usuarioid = us.id_usuario 
			$where
			ORDER BY vg.fecha_registro DESC
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}


	public function solicitudesPendientesVRGerentesGenerales()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es GERENTE (rol 3)
		if ($rolid != 3) {
			return []; // No es gerente → devolver un array vacío → no muestra nada
		}

		$where = "WHERE vr.idjefedirecto = $idUser AND vr.estado = 2";

		$sql = "SELECT vr.idviatico,
            vr.codigo_solicitud,
			vr.fecha_salida,
			vr.fecha_regreso,
			vr.motivo,
			vr.lugar_destino,
			vr.fechacreacion,
			vr.estado,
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
            u.id_colaborador,
			u.correo as email_corporativo,
            c.id_colaborador,
			c.nombre_1,
			c.apellido_paterno,
			c.apellido_materno,
			c.telefono_personal,
			c.id_rol,
			c.biaticos_id_banco,
			c.biaticos_nombre_titular,
			c.biaticos_numero_cuenta,
			c.biaticos_clabe_interbancaria,
			ban.id_banco,
			ban.nombre_banco
			
			FROM viaticos_reembolsos as vr
			INNER JOIN usuarios AS u 
			ON vr.usuarioid = u.id_usuario
			INNER JOIN colaboradores as c
			ON u.id_colaborador = c.id_colaborador
			INNER JOIN bancos as ban 
			ON vr.bancoid = ban.id_banco
			$where
			ORDER BY vr.fechacreacion DESC
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}


	public function solicitudesPendientesClaraGerentesGenerales()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es GERENTE (rol 3)
		if ($rolid != 3) {
			return []; // No es gerente → devolver un array vacío → no muestra nada
		}

		$where = "WHERE vr.idjefedirecto = $idUser AND vr.estado = 2";

		$sql = "SELECT vr.idviatico,
            vr.codigo_solicitud,
			vr.fecha_salida,
			vr.fecha_regreso,
			vr.motivo,
			vr.lugar_destino,
			vr.fechacreacion,
			vr.estado,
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
            u.id_colaborador,
			u.correo as email_corporativo,
            c.id_colaborador,
			c.nombre_1,
			c.apellido_paterno,
			c.apellido_materno,
			c.telefono_personal,
			c.id_rol,
			c.biaticos_id_banco,
			c.biaticos_nombre_titular,
			c.biaticos_numero_cuenta,
			c.biaticos_clabe_interbancaria
			-- ban.id_banco,
			-- ban.nombre_banco
			
			FROM viaticos_comprobaciones_clara as vr
			INNER JOIN usuarios AS u 
			ON vr.usuarioid = u.id_usuario
			INNER JOIN colaboradores as c
			ON u.id_colaborador = c.id_colaborador
			-- INNER JOIN bancos as ban 
			-- ON vr.bancoid = ban.id_banco
			$where
			ORDER BY vr.fechacreacion DESC
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}



	public function solicitudesPendientesVHAsistenteRaul()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es GERENTE (rol 3)
		if ($rolid != 5) {
			return []; // No es gerente → devolver un array vacío → no muestra nada
		}

		// $where = "WHERE vg.idjefedirecto = $idUser AND vg.estado_viatico = 2";



		//    $where = " WHERE (vg.idjefedirectosuperior = $idUser AND vg.estado_viatico = 2)
		//       OR
		//       (vg.idjefedirecto = $idUser AND vg.estado_viatico = 2) ";



		$where = " WHERE (vg.idjefedirecto = $idUser AND vg.estado_viatico = 2) ";


		$sql = "SELECT 
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.centrocostoid,
				vg.motivo,
				vg.descripcion,
				vg.fecha_registro,
				vg.estado_viatico,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				c.id_colaborador,
				c.nombre_1,
				c.apellido_paterno,
				c.apellido_materno,
                
				us.id_usuario ,
				us.correo 
			FROM viaticos_vuelos_hoteles AS vg
			INNER JOIN colaboradores AS c ON vg.idjefedirecto = c.id_colaborador
			INNER JOIN usuarios as us on vg.usuarioid = us.id_usuario 
			$where
			ORDER BY vg.fecha_registro DESC
			LIMIT 5";

		$request = $this->select_all($sql);
		return $request;
	}
	public function solicitudesPendientesVHDirectores()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		if ($rolid != 4) {
			return []; // No es director → devolver un array vacío → no muestra nada
		}

		$where = "WHERE 
		(vg.idjefedirectosuperior = $idUser AND vg.estado_viatico = 5) 
		OR
		(vg.idjefedirecto = $idUser AND vg.estado_viatico = 2)";

		$sql = "SELECT DISTINCT
				vg.idviatico,
				vg.codigo_solicitud,
				vg.usuarioid,
				vg.idjefedirecto,
				vg.idjefedirectosuperior,
				vg.centrocostoid,
				vg.motivo,
				vg.descripcion,
				vg.fecha_registro,
				vg.estado_viatico,
				vg.comentariosjefatura,
				vg.fechajefatura,
				vg.comentariosjefaturasup,
				vg.fechajefaturasup,
				vg.comentarioscompras,
				vg.fechacompras,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo 
			FROM viaticos_vuelos_hoteles AS vg
			LEFT JOIN colaboradores AS csup ON vg.idjefedirectosuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vg.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vg.usuarioid = us.id_usuario
			$where
			ORDER BY vg.fecha_registro DESC";

		$request = $this->select_all($sql);
		return $request;
	}


	public function solicitudesPendientesVRDirectores()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		if ($rolid != 4) {
			return []; // No es director → devolver un array vacío → no muestra nada
		}

		$where = "WHERE 
		(vr.idjefedirectosuperior = $idUser AND vr.estado = 5)
		OR
		(vr.idjefedirecto = $idUser AND vr.estado = 2)";

		$sql = "SELECT DISTINCT
				vr.idviatico,
            vr.codigo_solicitud,
			vr.usuarioid,
			vr.idjefedirecto,
			vr.idjefedirectosuperior,
			vr.fecha_salida,
			vr.fecha_regreso,
			vr.motivo,
			vr.lugar_destino,
			vr.bancoid,
			vr.titular,
			vr.nocuenta,
			vr.nocuentaclave,
			vr.fechacreacion,
			vr.estado,
			vr.subtotal,
			vr.iva,
			vr.total,
			vr.descripcion,
			vr.comentariosjefatura,
			vr.fechajefatura,
			vr.comentariosjefaturasup,
			vr.fechajefaturasup,
			vr.comentarioscompras,
			vr.fechacompras,
			vr.conciliacion,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo as email_corporativo,
				ban.nombre_banco
				

			FROM viaticos_reembolsos AS vr
			LEFT JOIN colaboradores AS csup ON vr.idjefedirectosuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vr.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vr.usuarioid = us.id_usuario
			INNER JOIN bancos as ban ON ban.id_banco = vr.bancoid
			$where
			ORDER BY vr.fechacreacion DESC";

		$request = $this->select_all($sql);
		return $request;
	}


	public function solicitudesPendientesClaraDirectores()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		if ($rolid != 4) {
			return []; // No es director → devolver un array vacío → no muestra nada
		}

		$where = "WHERE 
		(vr.idjefedirectosuperior = $idUser AND vr.estado = 5)
		OR
		(vr.idjefedirecto = $idUser AND vr.estado = 2)";

		$sql = "SELECT DISTINCT
				vr.idviatico,
            vr.codigo_solicitud,
			vr.usuarioid,
			vr.idjefedirecto,
			vr.idjefedirectosuperior,
			vr.fecha_salida,
			vr.fecha_regreso,
			vr.motivo,
			vr.lugar_destino,
			-- vr.bancoid,
			-- vr.titular,
			-- vr.nocuenta,
			-- vr.nocuentaclave,
			vr.fechacreacion,
			vr.estado,
			vr.subtotal,
			vr.iva,
			vr.total,
			vr.descripcion,
			vr.comentariosjefatura,
			vr.fechajefatura,
			vr.comentariosjefaturasup,
			vr.fechajefaturasup,
			vr.comentarioscompras,
			vr.fechacompras,
			vr.conciliacion,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo as email_corporativo
				-- ban.nombre_banco
				

			FROM viaticos_comprobaciones_clara AS vr
			LEFT JOIN colaboradores AS csup ON vr.idjefedirectosuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vr.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vr.usuarioid = us.id_usuario
			-- INNER JOIN bancos as ban ON ban.id_banco = vr.bancoid
			$where
			ORDER BY vr.fechacreacion DESC";

		$request = $this->select_all($sql);
		return $request;
	}


		public function solicitudesPendientesPosventaGerentes()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		// if ($rolid != 4) {
		// 	return []; // No es director → devolver un array vacío → no muestra nada
		// }

		$where = "WHERE 
            	(vr.idjefedirecto = $idUser AND vr.estado = 2)";

		$sql = "SELECT DISTINCT
				vr.idsolicitud,
            vr.codigo_solicitud,
			vr.idusuario,
			vr.idjefedirecto,
			vr.	idjefesuperior,
			vr.lugar_compra,
			-- vr.bancoid,
			-- vr.titular,
			-- vr.nocuenta,
			-- vr.nocuentaclave,
			vr.fecharegistro,
			vr.estado,
			vr.total,
			vr.descripcion,
            vr.facturas_subtotal,
            vr.facturas_iva,
            vr.facturas_total,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo as email_corporativo
				-- ban.nombre_banco
				

			FROM solicitud_posventa AS vr
			LEFT JOIN colaboradores AS csup ON vr.idjefesuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vr.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vr.idusuario = us.id_usuario
			-- INNER JOIN bancos as ban ON ban.id_banco = vr.bancoid
			$where
			ORDER BY vr.fecharegistro DESC";

		$request = $this->select_all($sql);
		return $request;
	}



	public function solicitudesPendientesPosventa()
	{
		$rolid = $_SESSION['userData']['id_rol'];
		$idUser = $_SESSION['userData']['id_colaborador'];

		// Solo ejecutamos la consulta SI el usuario es DIRECTOR (rol 4)
		// if ($rolid != 4) {
		// 	return []; // No es director → devolver un array vacío → no muestra nada
		// }

		$where = "WHERE 
            	(vr.idjefedirecto = $idUser AND vr.estado = 2)
		        OR
        		(vr.idjefesuperior = $idUser AND vr.estado = 2 OR vr.estado = 5)";




		$sql = "SELECT DISTINCT
				vr.idsolicitud,
            vr.codigo_solicitud,
			vr.idusuario,
			vr.idjefedirecto,
			vr.	idjefesuperior,
			vr.lugar_compra,
			-- vr.bancoid,
			-- vr.titular,
			-- vr.nocuenta,
			-- vr.nocuentaclave,
			vr.fecharegistro,
			vr.estado,
			vr.total,
			vr.descripcion,
            vr.facturas_subtotal,
            vr.facturas_iva,
            vr.facturas_total,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo as email_corporativo
				-- ban.nombre_banco
				

			FROM solicitud_posventa AS vr
			LEFT JOIN colaboradores AS csup ON vr.idjefesuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vr.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vr.idusuario = us.id_usuario
			-- INNER JOIN bancos as ban ON ban.id_banco = vr.bancoid
			$where
			ORDER BY vr.fecharegistro DESC";

		$request = $this->select_all($sql);
		return $request;
	}



	public function solicitudesPendientesPosventaCompras()
	{


		$sql = "SELECT DISTINCT
				vr.idsolicitud,
            vr.codigo_solicitud,
			vr.idusuario,
			vr.idjefedirecto,
			vr.	idjefesuperior,
			vr.lugar_compra,
			-- vr.bancoid,
			-- vr.titular,
			-- vr.nocuenta,
			-- vr.nocuentaclave,
			vr.fecharegistro,
			vr.estado,
			vr.total,
			vr.descripcion,
            vr.facturas_subtotal,
            vr.facturas_iva,
            vr.facturas_total,
			vr.adjunto_facturas,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo as email_corporativo
				-- ban.nombre_banco
				

			FROM solicitud_posventa AS vr
			LEFT JOIN colaboradores AS csup ON vr.idjefesuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vr.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vr.idusuario = us.id_usuario
			-- INNER JOIN bancos as ban ON ban.id_banco = vr.bancoid
			WHERE vr.estado >=8 AND vr.adjunto_facturas ='SI'
			ORDER BY vr.fecharegistro DESC";

		$request = $this->select_all($sql);
		return $request;
	}




	// public function solicitudesPendientesVHCobranza()
	// {
	//     $sql = "SELECT 
	//         vg.idviatico,
	//         vg.codigo_solicitud,
	//         vg.usuarioid,
	//         vg.idjefedirecto,
	//         vg.idjefedirectosuperior,
	//         vg.centrocostoid,
	//         vg.motivo,
	//         vg.descripcion,
	//         vg.tipo_solicitud,
	//         vg.fecha_registro,
	//         vg.estado_viatico,
	//         vg.comentariosjefatura,
	//         vg.fechajefatura,
	//         vg.comentariosjefaturasup,
	//         vg.fechajefaturasup,
	//         vg.comentarioscompras,
	//         vg.fechacompras,
	//         us.correo
	//     FROM viaticos_vuelos_hoteles AS vg
	//     INNER JOIN usuarios AS us 
	//         ON vg.usuarioid = us.id_usuario
	//     WHERE vg.estado_viatico = 8
	//     ORDER BY vg.fecha_registro DESC;";

	//     $request = $this->select_all($sql);

	//     $resultadoFinal = [];

	//     foreach ($request as &$solicitud) {
	//         $faltanFacturas = 'NO';
	//         $cumpleHotel = false;

	//         // 🔹 Verificar condición de hotel
	//         $sqlHotel = "SELECT 1 FROM solicitud_hoteles AS sh
	//                      WHERE sh.solicitudid = {$solicitud['idviatico']} 
	//                        AND sh.nombrexml IS NULL
	//                        AND ('{$solicitud['tipo_solicitud']}' = 'hotel' OR '{$solicitud['tipo_solicitud']}' = 'ambos')
	//                      LIMIT 1";
	//         $hotelExiste = $this->select_all($sqlHotel);
	//         if (!empty($hotelExiste)) {
	//             $cumpleHotel = true;
	//         }

	//         // 🔹 Verificar facturas por tramos si es vuelo o ambos
	//         if ($solicitud['tipo_solicitud'] === 'vuelo' || $solicitud['tipo_solicitud'] === 'ambos') {
	//             $sqlTramos = "SELECT idsolicitud 
	//                           FROM solicitudes_tramos_vuelo 
	//                           WHERE solicitudid = {$solicitud['idviatico']}";
	//             $tramos = $this->select_all($sqlTramos);

	//             if (!empty($tramos)) {
	//                 foreach ($tramos as $tramo) {
	//                     $idTramo = intval($tramo['idsolicitud']);
	//                     $sqlFacturas = "SELECT idfactura 
	//                                     FROM facturas_vuelos 
	//                                     WHERE tramoid = $idTramo";
	//                     $facturas = $this->select_all($sqlFacturas);

	//                     if (empty($facturas)) {
	//                         $faltanFacturas = 'SI';
	//                         break;
	//                     }
	//                 }
	//             } else {
	//                 $faltanFacturas = 'SI';
	//             }
	//         }

	//         $solicitud['faltan_facturas'] = $faltanFacturas;

	//         // ✅ Filtrar: solo agregar si cumple hotel o faltan facturas
	//         if ($cumpleHotel || $faltanFacturas === 'SI') {
	//             $resultadoFinal[] = $solicitud;
	//         }
	//     }

	//     return $resultadoFinal;
	// }



	// public function solicitudesPendientesVHCobranza()
	// {
	//     $sql = "SELECT 
	//         vg.idviatico,
	//         vg.codigo_solicitud,
	//         vg.usuarioid,
	//         vg.idjefedirecto,
	//         vg.idjefedirectosuperior,
	//         vg.centrocostoid,
	//         vg.motivo,
	//         vg.descripcion,
	//         vg.tipo_solicitud,
	// 		vg.tipo_vuelo,
	//         vg.fecha_registro,
	//         vg.estado_viatico,
	//         vg.comentariosjefatura,
	//         vg.fechajefatura,
	//         vg.comentariosjefaturasup,
	//         vg.fechajefaturasup,
	//         vg.comentarioscompras,
	//         vg.fechacompras,
	//         us.correo
	//     FROM viaticos_vuelos_hoteles AS vg
	//     INNER JOIN usuarios AS us 
	//         ON vg.usuarioid = us.id_usuario
	//     WHERE vg.estado_viatico = 8
	//     ORDER BY vg.fecha_registro DESC;";

	//     $request = $this->select_all($sql);

	//     $resultadoFinal = [];

	//     foreach ($request as &$solicitud) {
	//         $faltanFacturas = 'NO';
	//         $cumpleHotel = false;

	//         // 🔹 Verificar condición de hotel
	//         $sqlHotel = "SELECT 1 FROM solicitud_hoteles AS sh
	//                      WHERE sh.solicitudid = {$solicitud['idviatico']} 
	//                        AND sh.nombrexml IS NULL
	//                        AND ('{$solicitud['tipo_solicitud']}' = 'hotel' OR '{$solicitud['tipo_solicitud']}' = 'ambos')
	//                      LIMIT 1";
	//         $hotelExiste = $this->select_all($sqlHotel);
	//         if (!empty($hotelExiste)) {
	//             $cumpleHotel = true;
	//         }

	//         // 🔹 Verificar facturas por tramos si es vuelo o ambos
	//         if ($solicitud['tipo_solicitud'] == 'vuelo' || $solicitud['tipo_solicitud'] == 'ambos') {
	//             $sqlTramos = "SELECT idsolicitud 
	//                           FROM solicitudes_tramos_vuelo 
	//                           WHERE solicitudid = {$solicitud['idviatico']}";
	//             $tramos = $this->select_all($sqlTramos);

	//             if (!empty($tramos)) {
	//                 foreach ($tramos as $tramo) {
	//                     $idTramo = intval($tramo['idsolicitud']);
	//                     $sqlFacturas = "SELECT idfactura 
	//                                     FROM facturas_vuelos 
	//                                     WHERE tramoid = $idTramo";
	//                     $facturas = $this->select_all($sqlFacturas);

	// 					            // 🔹 Si tipo_vuelo es 'redondo', basta con que exista al menos una factura
	//             if ($solicitud['tipo_vuelo'] == 'redondo') {
	//                 if (!empty($facturas)) {
	//                     $faltanFacturas = 'NO';
	//                     break; // ya no seguimos revisando
	//                 }
	//             } else {
	//                 if (empty($facturas)) {
	//                     $faltanFacturas = 'SI';
	//                     break;
	//                 } else {
	//                     $faltanFacturas = 'NO';
	//                 }
	//             }

	//                     // if (empty($facturas)) {
	//                     //     $faltanFacturas = 'SI';
	//                     //     break;
	//                     // }
	//                 }
	//             } else {
	//                 $faltanFacturas = 'SI';
	//             }
	//         }

	//         $solicitud['faltan_facturas'] = $faltanFacturas;

	//         // ✅ Filtrar: solo agregar si cumple hotel o faltan facturas
	//         if ($cumpleHotel || $faltanFacturas === 'SI') {
	//             $resultadoFinal[] = $solicitud;
	//         }
	//     }

	//     return $resultadoFinal;
	// }


	public function solicitudesPendientesVHCobranza()
	{
		$sql = "SELECT 
        vg.idviatico,
        vg.codigo_solicitud,
        vg.usuarioid,
        vg.idjefedirecto,
        vg.idjefedirectosuperior,
        vg.centrocostoid,
        vg.motivo,
        vg.descripcion,
        vg.tipo_solicitud,
		vg.tipo_vuelo,
        vg.fecha_registro,
        vg.estado_viatico,
        vg.comentariosjefatura,
        vg.fechajefatura,
        vg.comentariosjefaturasup,
        vg.fechajefaturasup,
        vg.comentarioscompras,
        vg.fechacompras,
        us.correo
    FROM viaticos_vuelos_hoteles AS vg
    INNER JOIN usuarios AS us 
        ON vg.usuarioid = us.id_usuario
    WHERE vg.estado_viatico = 8
    ORDER BY vg.fecha_registro DESC;";

		return $request = $this->select_all($sql);
	}





	public function solicitudesPendientesVRDCobranza()
	{
		$sql = "SELECT 
				vr.idviatico,
            vr.codigo_solicitud,
			vr.usuarioid,
			vr.idjefedirecto,
			vr.idjefedirectosuperior,
			vr.fecha_salida,
			vr.fecha_regreso,
			vr.motivo,
			vr.lugar_destino,
			vr.bancoid,
			vr.titular,
			vr.nocuenta,
			vr.nocuentaclave,
			vr.fechacreacion,
			vr.estado,
			vr.subtotal,
			vr.iva,
			vr.total,
			vr.descripcion,
			vr.comentariosjefatura,
			vr.fechajefatura,
			vr.comentariosjefaturasup,
			vr.fechajefaturasup,
			vr.comentarioscompras,
			vr.fechacompras,
			vr.conciliacion,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo as email_corporativo,
				ban.nombre_banco

			FROM viaticos_reembolsos AS vr
			LEFT JOIN colaboradores AS csup ON vr.idjefedirectosuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vr.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vr.usuarioid = us.id_usuario
			INNER JOIN bancos as ban ON ban.id_banco = vr.bancoid
	        WHERE vr.estado = 8
			ORDER BY vr.fechacreacion DESC";

		$request = $this->select_all($sql);
		return $request;
	}

	public function solicitudesPendientesClaraCobranza()
	{
		$sql = "SELECT 
				vr.idviatico,
            vr.codigo_solicitud,
			vr.usuarioid,
			vr.idjefedirecto,
			vr.idjefedirectosuperior,
			vr.fecha_salida,
			vr.fecha_regreso,
			vr.motivo,
			vr.lugar_destino,
			-- vr.bancoid,
			-- vr.titular,
			-- vr.nocuenta,
			-- vr.nocuentaclave,
			vr.fechacreacion,
			vr.estado,
			vr.subtotal,
			vr.iva,
			vr.total,
			vr.descripcion,
			vr.comentariosjefatura,
			vr.fechajefatura,
			vr.comentariosjefaturasup,
			vr.fechajefaturasup,
			vr.comentarioscompras,
			vr.fechacompras,
			vr.conciliacion,
				csup.nombre_1 as nombre_sup,
				csup.apellido_paterno as apellido_paterno_sup,
				csup.apellido_materno as apellido_materno_sup,
				cdir.nombre_1 as nombre_dir,
				cdir.apellido_paterno as apellido_paterno_dir,
				cdir.apellido_materno as apellido_materno_dir,
				us.id_usuario,
				us.correo as email_corporativo
				-- ban.nombre_banco

			FROM viaticos_comprobaciones_clara AS vr
			LEFT JOIN colaboradores AS csup ON vr.idjefedirectosuperior = csup.id_colaborador
			LEFT JOIN colaboradores AS cdir ON vr.idjefedirecto = cdir.id_colaborador
			INNER JOIN usuarios AS us ON vr.usuarioid = us.id_usuario
			-- INNER JOIN bancos as ban ON ban.id_banco = vr.bancoid
	        WHERE vr.estado = 8
			ORDER BY vr.fechacreacion DESC";
		$request = $this->select_all($sql);
		return $request;
	}




	// public function selectGastosPorCentroCosto(int $anio, int $mes)
	// {
	//     $sql = "SELECT 
	//               vg.centrocostoid,
	//               cc.nombre_centro,
	//               SUM(vg.total) AS total
	//             FROM viaticos_generales vg
	//             INNER JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro 
	//             WHERE MONTH(vg.fechacreacion) = $mes AND YEAR(vg.fechacreacion) = $anio
	//             GROUP BY vg.centrocostoid";

	//     $gastos = $this->select_all($sql);
	//     $meses = Meses(); // Función que devuelve los nombres de los meses
	//     $arrData = array(
	//         'anio' => $anio,
	//         'mes' => $meses[intval($mes - 1)],
	//         'centros' => $gastos
	//     );
	//     return $arrData;
	// }

	// public function selectGastosPorCentroCosto(int $anio, int $mes)
	// {
	//     $sql = "SELECT 
	//                 cc.nombre AS centro_costo,
	//                 SUM(vg.total) AS total_gasto
	//             FROM viaticos_generales vg
	//             INNER JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro
	//             WHERE MONTH(vg.fechacreacion) = $mes AND YEAR(vg.fechacreacion) = $anio  AND vg.estado = 10 
	//             GROUP BY vg.centrocostoid";

	//     $data = $this->select_all($sql);
	//     $meses = Meses(); // función auxiliar que te devuelve array con nombres de meses
	//     return ['anio' => $anio, 'mes' => $meses[$mes - 1], 'centros' => $data];
	// }
	public function selectGastosPorCentroCosto(int $anio, int $mes)
	{
		$anio = (int)$anio;
		$mes  = (int)$mes;

		$sql = "SELECT 
            dcc.nombre_direccion_centro_costo AS centro_costo,
            SUM(vg.total) AS total_gasto
        FROM viaticos_generales vg
        INNER JOIN areas_centro_costos acc 
            ON acc.id_area_centro_costos = vg.idcc_area_final
        INNER JOIN direcciones_centro_costos dcc 
            ON dcc.id_direccion_centro_costo = acc.id_direccion_centro_costo
        WHERE MONTH(vg.fechacreacion) = {$mes}
          AND YEAR(vg.fechacreacion)  = {$anio}
       AND vg.estado = 10
        GROUP BY dcc.id_direccion_centro_costo, dcc.nombre_direccion_centro_costo
        ORDER BY total_gasto DESC
    ";

		$data  = $this->select_all($sql);
		$meses = Meses();
		return ['anio' => $anio, 'mes' => $meses[$mes - 1], 'centros' => $data];
	}



	// public function selectGastosPorCentroCostoVuelos(int $anio, int $mes)
	// {
	//     $sql = "SELECT 
	//                 cc.nombre AS centro_costo,
	//                 SUM(vvh.total_comprobado_vuelos) AS total_gasto
	//             FROM viaticos_vuelos_hoteles vvh
	//             INNER JOIN centros_costo cc ON vvh.centrocostoid = cc.idcentro
	//             WHERE MONTH(vvh.fecha_registro) = $mes AND YEAR(vvh.fecha_registro) = $anio AND vvh.estado_viatico = 8
	//                GROUP BY vvh.centrocostoid";

	//     $data = $this->select_all($sql);
	//     $meses = Meses(); 
	//     return ['anio' => $anio, 'mes' => $meses[$mes - 1], 'centros' => $data];
	// }

	public function selectGastosPorCentroCostoVuelos(int $anio, int $mes)
	{
		$anio = (int)$anio;
		$mes  = (int)$mes;

		$sql = "
        SELECT 
            dcc.nombre_direccion_centro_costo AS centro_costo,
            SUM(vvh.total_comprobado_vuelos) AS total_gasto
        FROM viaticos_vuelos_hoteles vvh
        INNER JOIN areas_centro_costos acc 
            ON acc.id_area_centro_costos = vvh.idcc_area_final
        INNER JOIN direcciones_centro_costos dcc 
            ON dcc.id_direccion_centro_costo = acc.id_direccion_centro_costo
        WHERE MONTH(vvh.fecha_registro) = {$mes}
          AND YEAR(vvh.fecha_registro)  = {$anio}
          AND vvh.estado_viatico = 10
        GROUP BY dcc.id_direccion_centro_costo, dcc.nombre_direccion_centro_costo
        ORDER BY total_gasto DESC
    ";

		$data  = $this->select_all($sql);
		$meses = Meses(); // función auxiliar que devuelve nombres de meses
		return ['anio' => $anio, 'mes' => $meses[$mes - 1], 'centros' => $data];
	}


	// public function selectGastosPorCentroCostoHotel(int $anio, int $mes)
	// {
	//     $sql = "SELECT 
	//                 cc.nombre AS centro_costo,
	//                 SUM(vvh.total_comprobado_hoteles) AS total_gasto
	//             FROM viaticos_vuelos_hoteles vvh
	//             INNER JOIN centros_costo cc ON vvh.centrocostoid = cc.idcentro
	//             WHERE MONTH(vvh.fecha_registro) = $mes AND YEAR(vvh.fecha_registro) = $anio AND vvh.estado_viatico = 8
	//             GROUP BY vvh.centrocostoid";

	//     $data = $this->select_all($sql);
	//     $meses = Meses(); // función auxiliar que te devuelve array con nombres de meses
	//     return ['anio' => $anio, 'mes' => $meses[$mes - 1], 'centros' => $data];
	// }

	public function selectGastosPorCentroCostoHotel(int $anio, int $mes)
	{
		$anio = (int)$anio;
		$mes  = (int)$mes;

		$sql = "
        SELECT 
            dcc.nombre_direccion_centro_costo AS centro_costo,
            SUM(vvh.total_comprobado_hoteles) AS total_gasto
        FROM viaticos_vuelos_hoteles vvh
        INNER JOIN areas_centro_costos acc 
            ON acc.id_area_centro_costos = vvh.idcc_area_final
        INNER JOIN direcciones_centro_costos dcc 
            ON dcc.id_direccion_centro_costo = acc.id_direccion_centro_costo
        WHERE MONTH(vvh.fecha_registro) = {$mes}
          AND YEAR(vvh.fecha_registro)  = {$anio}
          AND vvh.estado_viatico = 10
        GROUP BY dcc.id_direccion_centro_costo, dcc.nombre_direccion_centro_costo
        ORDER BY total_gasto DESC
    ";

		$data  = $this->select_all($sql);
		$meses = Meses(); // función auxiliar que devuelve nombres de meses
		return ['anio' => $anio, 'mes' => $meses[$mes - 1], 'centros' => $data];
	}



	public function selectGastoGenerales(int $anio)
	{
		$arrMGastos = [];
		$arrMeses = Meses();

		// Obtener gastos por mes en una sola consulta
		$sql = "SELECT MONTH(fechacreacion) AS mes, SUM(total) AS gasto
            FROM viaticos_generales
            WHERE YEAR(fechacreacion) = $anio AND estado = 10
            GROUP BY MONTH(fechacreacion)";
		$result = $this->select_all($sql); // Usa select_all para obtener varios resultados

		// Indexar resultados por número de mes
		$gastosPorMes = [];
		foreach ($result as $row) {
			$gastosPorMes[(int)$row['mes']] = $row['gasto'];
		}

		// Completar los 12 meses
		for ($i = 1; $i <= 12; $i++) {
			$arrData = [
				'anio'    => $anio,
				'no_mes'  => $i,
				'mes'     => $arrMeses[$i - 1],
				'gasto'   => isset($gastosPorMes[$i]) ? $gastosPorMes[$i] : 0
			];
			$arrMGastos[] = $arrData;
		}

		return ['anio' => $anio, 'meses' => $arrMGastos];
	}


	public function selectGastoVuelos(int $anio)
	{
		$arrMGastos = [];
		$arrMeses = Meses();

		// Obtener gastos por mes en una sola consulta
		$sql = "SELECT MONTH(fecha_registro) AS mes, SUM(total_comprobado_vuelos) AS gasto
            FROM viaticos_vuelos_hoteles
            WHERE YEAR(fecha_registro) = $anio AND estado_viatico = 10
            GROUP BY MONTH(fecha_registro)";
		$result = $this->select_all($sql); // Usa select_all para obtener varios resultados

		// Indexar resultados por número de mes
		$gastosPorMes = [];
		foreach ($result as $row) {
			$gastosPorMes[(int)$row['mes']] = $row['gasto'];
		}

		// Completar los 12 meses
		for ($i = 1; $i <= 12; $i++) {
			$arrData = [
				'anio'    => $anio,
				'no_mes'  => $i,
				'mes'     => $arrMeses[$i - 1],
				'gasto'   => isset($gastosPorMes[$i]) ? $gastosPorMes[$i] : 0
			];
			$arrMGastos[] = $arrData;
		}

		return ['anio' => $anio, 'meses' => $arrMGastos];
	}

	public function selectGastoHoteles(int $anio)
	{
		$arrMGastos = [];
		$arrMeses = Meses();

		// Obtener gastos por mes en una sola consulta
		$sql = "SELECT MONTH(fecha_registro) AS mes, SUM(total_comprobado_hoteles) AS gasto
            FROM viaticos_vuelos_hoteles
            WHERE YEAR(fecha_registro) = $anio AND estado_viatico = 10
            GROUP BY MONTH(fecha_registro)";
		$result = $this->select_all($sql); // Usa select_all para obtener varios resultados

		// Indexar resultados por número de mes
		$gastosPorMes = [];
		foreach ($result as $row) {
			$gastosPorMes[(int)$row['mes']] = $row['gasto'];
		}

		// Completar los 12 meses
		for ($i = 1; $i <= 12; $i++) {
			$arrData = [
				'anio'    => $anio,
				'no_mes'  => $i,
				'mes'     => $arrMeses[$i - 1],
				'gasto'   => isset($gastosPorMes[$i]) ? $gastosPorMes[$i] : 0
			];
			$arrMGastos[] = $arrData;
		}

		return ['anio' => $anio, 'meses' => $arrMGastos];
	}




	public function selectGastoMesvGenerales(int $anio, int $mes)
	{
		$totalGeneralesMes = 0;
		$totalVHotelMes = 0;
		$arrGeneralesDias = array();
		$arrVHotelDias = array();

		$dias = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);

		for ($n_dia = 1; $n_dia <= $dias; $n_dia++) {
			$date = date_create("{$anio}-{$mes}-{$n_dia}");
			$fechaVenta = date_format($date, "Y-m-d");

			// --- Viáticos Generales ---
			$sqlGenerales = "SELECT 
                            DAY(fechacreacion) AS dia, 
                            COUNT(idviatico) AS cantidad, 
                            SUM(total) AS total 
                        FROM viaticos_generales 
                        WHERE DATE(fechacreacion) = '$fechaVenta' 
                          AND conciliacion = 'Conciliado'";

			$ventaGeneralesDia = $this->select($sqlGenerales);
			$ventaGeneralesDia['dia'] = $n_dia;
			$ventaGeneralesDia['total'] = $ventaGeneralesDia['total'] == "" ? 0 : $ventaGeneralesDia['total'];
			$totalGeneralesMes += $ventaGeneralesDia['total'];
			array_push($arrGeneralesDias, $ventaGeneralesDia);

			// --- Viáticos Vuelos + Hoteles ---
			$sqlVHotel = "SELECT 
                        DAY(fecha_registro) AS dia, 
                        COUNT(idviatico) AS cantidad, 
                        SUM(total_comprobado_hoteles + total_comprobado_vuelos) AS total 
                    FROM viaticos_vuelos_hoteles 
                    WHERE DATE(fecha_registro) = '$fechaVenta' 
                      AND conciliacion = 'Conciliado'";

			$ventaVHotelDia = $this->select($sqlVHotel);
			$ventaVHotelDia['dia'] = $n_dia;
			$ventaVHotelDia['total'] = $ventaVHotelDia['total'] == "" ? 0 : $ventaVHotelDia['total'];
			$totalVHotelMes += $ventaVHotelDia['total'];
			array_push($arrVHotelDias, $ventaVHotelDia);
		}

		$meses = Meses();
		return array(
			'anio' => $anio,
			'mes' => $meses[intval($mes - 1)],
			'total_generales' => $totalGeneralesMes,
			'total_vhotel' => $totalVHotelMes,
			'generales' => $arrGeneralesDias,
			'vhotel' => $arrVHotelDias
		);
	}


	// public function solicitudesPendientesVHCobranzadesarrollo()
	// {
	// 	$sql = "SELECT DISTINCT
	// 				vg.idviatico,
	// 				vg.codigo_solicitud,
	// 				vg.usuarioid,
	// 				vg.idjefedirecto,
	// 				vg.idjefedirectosuperior,
	// 				vg.centrocostoid,
	// 				vg.motivo,
	// 				vg.descripcion,
	// 				vg.tipo_solicitud,
	// 				vg.fecha_registro,
	// 				vg.estado_viatico,
	// 				vg.comentariosjefatura,
	// 				vg.fechajefatura,
	// 				vg.comentariosjefaturasup,
	// 				vg.fechajefaturasup,
	// 				vg.comentarioscompras,
	// 				vg.fechacompras,
	// 				us.correo,

	// 				sh.idsolicitud AS hotel_id,
	// 				sv.idsolicitud AS vuelo_id

	// 			FROM viaticos_vuelos_hoteles AS vg

	// 			INNER JOIN usuarios AS us 
	// 				ON vg.usuarioid = us.id_usuario

	// 			-- Relación con hoteles si aplica
	// 			LEFT JOIN solicitud_hoteles AS sh 
	// 				ON sh.solicitudid = vg.idviatico 
	// 				AND (vg.tipo_solicitud = 'hotel' OR vg.tipo_solicitud = 'ambos')

	// 			-- Relación con tramos de vuelo si aplica
	// 			LEFT JOIN solicitudes_tramos_vuelo AS sv 
	// 				ON sv.solicitudid = vg.idviatico 
	// 				AND (vg.tipo_solicitud = 'vuelo' OR vg.tipo_solicitud = 'ambos')

	// 			WHERE vg.estado_viatico = 8

	// 			ORDER BY vg.fecha_registro DESC";

	// 	$request = $this->select_all($sql);
	// 	return $request;
	// }


	// public function solicitudesPendientesVHCobranza()
	// {
	// 	$sql = "SELECT DISTINCT
	// 				vg.idviatico,
	// 				vg.codigo_solicitud,
	// 				vg.usuarioid,
	// 				vg.idjefedirecto,
	// 				vg.idjefedirectosuperior,
	// 				vg.centrocostoid,
	// 				vg.motivo,
	// 				vg.descripcion,
	// 				vg.tipo_solicitud,
	// 				vg.fecha_registro,
	// 				vg.estado_viatico,
	// 				vg.comentariosjefatura,
	// 				vg.fechajefatura,
	// 				vg.comentariosjefaturasup,
	// 				vg.fechajefaturasup,
	// 				vg.comentarioscompras,
	// 				vg.fechacompras,
	// 				us.correo,

	// 				sh.idsolicitud AS hotel_id,


	// 				sh.idsolicitud AS hotel_id,
	// 				sh.nombrepdf AS hotel_pdf,
	// 				sv.idsolicitud AS vuelo_id,
	// 				sv.nombrepdf AS vuelo_pdf

	// 			FROM viaticos_vuelos_hoteles AS vg

	// 			INNER JOIN usuarios AS us 
	// 				ON vg.usuarioid = us.id_usuario

	// 			LEFT JOIN solicitud_hoteles AS sh 
	// 				ON sh.solicitudid = vg.idviatico 
	// 				AND (vg.tipo_solicitud = 'hotel' OR vg.tipo_solicitud = 'ambos')

	// 			LEFT JOIN solicitudes_tramos_vuelo AS sv 
	// 				ON sv.solicitudid = vg.idviatico 
	// 				AND (vg.tipo_solicitud = 'vuelo' OR vg.tipo_solicitud = 'ambos')

	// 			WHERE vg.estado_viatico = 8
	// 			  AND (
	// 					sh.nombrepdf IS NOT NULL
	// 					OR sv.nombrepdf IS NOT NULL
	// 			  )

	// 			ORDER BY vg.fecha_registro DESC";

	// 	$request = $this->select_all($sql);
	// 	return $request;
	// }



	// public function solicitudesPendientesVHCobranza()
	// {
	// 	$sql = "SELECT 
	// 				vg.idviatico,
	// 				vg.codigo_solicitud,
	// 				vg.usuarioid,
	// 				vg.idjefedirecto,
	// 				vg.idjefedirectosuperior,
	// 				vg.centrocostoid,
	// 				vg.motivo,
	// 				vg.descripcion,
	// 				vg.tipo_solicitud,
	// 				vg.fecha_registro,
	// 				vg.estado_viatico,
	// 				vg.comentariosjefatura,
	// 				vg.fechajefatura,
	// 				vg.comentariosjefaturasup,
	// 				vg.fechajefaturasup,
	// 				vg.comentarioscompras,
	// 				vg.fechacompras,
	// 				us.correo
	// 			FROM viaticos_vuelos_hoteles AS vg
	// 			INNER JOIN usuarios AS us 
	// 				ON vg.usuarioid = us.id_usuario
	// 			LEFT JOIN solicitud_hoteles AS sh 
	// 				ON sh.solicitudid = vg.idviatico 
	// 				AND (vg.tipo_solicitud = 'hotel' OR vg.tipo_solicitud = 'ambos')
	// 			LEFT JOIN solicitudes_tramos_vuelo AS sv 
	// 				ON sv.solicitudid = vg.idviatico 
	// 				AND (vg.tipo_solicitud = 'vuelo' OR vg.tipo_solicitud = 'ambos')
	// 			WHERE vg.estado_viatico = 8
	// 			  AND sh.nombrepdf IS NULL
	// 			  AND sv.nombrepdf IS NULL
	// 			GROUP BY vg.idviatico
	// 			ORDER BY vg.fecha_registro DESC
	// 			";  // solo un resultado, si deseas todos, quita esta línea

	// 	$request = $this->select_all($sql);
	// 	return $request;
	// }


	// public function solicitudesPendientesVHCobranza()
	// {
	// 	$sql = "SELECT 
	// 				vg.idviatico,
	// 				vg.codigo_solicitud,
	// 				vg.usuarioid,
	// 				vg.idjefedirecto,
	// 				vg.idjefedirectosuperior,
	// 				vg.centrocostoid,
	// 				vg.motivo,
	// 				vg.descripcion,
	// 				vg.tipo_solicitud,
	// 				vg.fecha_registro,
	// 				vg.estado_viatico,
	// 				vg.comentariosjefatura,
	// 				vg.fechajefatura,
	// 				vg.comentariosjefaturasup,
	// 				vg.fechajefaturasup,
	// 				vg.comentarioscompras,
	// 				vg.fechacompras,
	// 				us.correo
	// 			FROM viaticos_vuelos_hoteles AS vg
	// 			INNER JOIN usuarios AS us 
	// 				ON vg.usuarioid = us.id_usuario
	// 			WHERE vg.estado_viatico = 8
	// 				AND NOT EXISTS (
	// 					SELECT 1 FROM solicitud_hoteles AS sh
	// 					WHERE sh.solicitudid = vg.idviatico 
	// 					  AND sh.nombrepdf IS NOT NULL
	// 					  AND (vg.tipo_solicitud = 'hotel' OR vg.tipo_solicitud = 'ambos')
	// 				)
	// 				AND NOT EXISTS (
	// 					SELECT 1 FROM solicitudes_tramos_vuelo AS sv
	// 					WHERE sv.solicitudid = vg.idviatico 
	// 					  AND sv.nombrepdf IS NOT NULL
	// 					  AND (vg.tipo_solicitud = 'vuelo' OR vg.tipo_solicitud = 'ambos')
	// 				)
	// 			ORDER BY vg.fecha_registro DESC";

	// 	$request = $this->select_all($sql);
	// 	return $request;
	// }





	public function selectGenerales()
	{
		$idUser = $_SESSION['userData']['id_colaborador'];
		$sql = "SELECT vg.*, vg.fechacreacion as fecha_registro, us.correo FROM viaticos_generales AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.usuarioid WHERE  vg.estado >=10 AND vg.idjefedirecto = $idUser OR vg.estado >=10 AND vg.idjefedirectosuperior = $idUser";
		$request = $this->select_all($sql);
		return $request;
	}

	public function selectVuelosHoteles()
	{

		$correoLogin = $_SESSION['userData']['email_usuario'];

		if($correoLogin=='astrid.sebastian@ldrsolutions.com.mx'){

		$idUser = $_SESSION['userData']['id_colaborador'];
		$sql = "SELECT vg.*, vg.fecha_registro as fecha_registro, us.correo FROM viaticos_vuelos_hoteles AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.usuarioid WHERE vg.estado_viatico >=10";
		$request = $this->select_all($sql);
		return $request;

		}else{
		$idUser = $_SESSION['userData']['id_colaborador'];
		$sql = "SELECT vg.*, vg.fecha_registro as fecha_registro, us.correo FROM viaticos_vuelos_hoteles AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.usuarioid WHERE  vg.estado_viatico >=10 AND vg.idjefedirecto = $idUser OR vg.estado_viatico >=10 AND vg.idjefedirectosuperior = $idUser";
		$request = $this->select_all($sql);
		return $request;

		}

	}

	public function selectReembolsos()
	{

				$correoLogin = $_SESSION['userData']['email_usuario'];

		if($correoLogin=='astrid.sebastian@ldrsolutions.com.mx'){

				
		$sql = "SELECT vg.*, vg.fechacreacion as fecha_registro, us.correo FROM viaticos_reembolsos	 AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.usuarioid WHERE  vg.estado >=10";
		$request = $this->select_all($sql);
		return $request;

			}else{

		$idUser = $_SESSION['userData']['id_colaborador'];
		$sql = "SELECT vg.*, vg.fechacreacion as fecha_registro, us.correo FROM viaticos_reembolsos	 AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.usuarioid WHERE  vg.estado >=10 AND vg.idjefedirecto = $idUser OR vg.estado >=10 AND vg.idjefedirectosuperior = $idUser";
		$request = $this->select_all($sql);
		return $request;

				}

	
	}

	public function selectClara()
	{

		
				$correoLogin = $_SESSION['userData']['email_usuario'];

		if($correoLogin=='astrid.sebastian@ldrsolutions.com.mx'){

			
		$sql = "SELECT vg.*, vg.fechacreacion as fecha_registro, us.correo FROM viaticos_comprobaciones_clara AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.usuarioid WHERE  vg.estado >=10";
		$request = $this->select_all($sql);
		return $request;

			}else{

						$idUser = $_SESSION['userData']['id_colaborador'];
		$sql = "SELECT vg.*, vg.fechacreacion as fecha_registro, us.correo FROM viaticos_comprobaciones_clara AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.usuarioid WHERE  vg.estado >=10 AND vg.idjefedirecto = $idUser OR vg.estado >=10 AND vg.idjefedirectosuperior = $idUser";
		$request = $this->select_all($sql);
		return $request;

				}


	}

	public function selectPosventa()
	{

						$correoLogin = $_SESSION['userData']['email_usuario'];

		if($correoLogin=='astrid.sebastian@ldrsolutions.com.mx'){

			
		$sql = "SELECT vg.*, vg.fecharegistro as fecha_registro, us.correo FROM solicitud_posventa AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.idusuario WHERE  vg.estado >=10";
		$request = $this->select_all($sql);
		return $request;

			}else{

						$idUser = $_SESSION['userData']['id_colaborador'];
		$sql = "SELECT vg.*, vg.fecharegistro as fecha_registro, us.correo FROM solicitud_posventa AS vg INNER JOIN usuarios AS us ON us.id_usuario = vg.idusuario WHERE  vg.estado >=10 AND vg.idjefedirecto = $idUser OR vg.estado >=10 AND vg.idjefesuperior = $idUser";
		$request = $this->select_all($sql);
		return $request;

					}


	}



	///////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////
	//                CONFIGURACION DE REPORTES
	///////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////

	public function mdlGenerarReporte($tipo_reporte, $colaborador, $desde, $hasta)
	{
		$generales = [];
		$vuelos = [];
		$hoteles = [];
		$reembolsos = [];
		$tarjetas = [];
		$posventa = [];


		// $usuario = ($colaborador !== '' && is_numeric($colaborador)) ? intval($colaborador) : null;
		// $centro_costo = ($centro_costo !== '' && is_numeric($centro_costo)) ? intval($centro_costo) : null;
		$desde = addslashes($desde);
		$hasta = addslashes($hasta);

		// ----------------- 1) Consulta VIÁTICOS GENERALES -----------------

		$sqlGenerales = "SELECT 
            vg.idviatico,
            vg.codigo_solicitud,
			vg.idjefedirecto,
            vg.idjefedirectosuperior,
            vg.nombreusuario,
            vg.centrocostoid,
            vg.centrocostofinalid,
            vg.fecha_salida,
            vg.fecha_regreso,
            vg.motivo,
            vg.lugar_destino,
            vg.fechacreacion,
            vg.estado AS estado_viatico,
            vg.actualizado_por AS actualizado_por_viatico,
            vg.fechaactualizacion,
            vg.total,
            vg.comprobado_total as total_comprobado,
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
            banco.id_banco,
            banco.nombre_banco,
            -- ccosto.nombre as centro_costo,
            ccostofinal.nombre as centro_costo_final,

              area.id_area_centro_costos,
               area.nombre_area_centro_costos,
               dir.id_direccion_centro_costo,
               dir.nombre_direccion_centro_costo,
              CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,

              CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final



        FROM viaticos_generales AS vg 
        INNER JOIN usuarios AS u ON vg.usuarioid = u.id_usuario
        INNER JOIN colaboradores AS c ON u.id_colaborador = c.id_colaborador
        INNER JOIN bancos as banco ON c.biaticos_id_banco = banco.id_banco
        INNER JOIN centros_costo as ccosto ON vg.centrocostoid = ccosto.idcentro
        INNER JOIN centros_costo as ccostofinal ON vg.centrocostofinalid  = ccostofinal.idcentro

      LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = vg.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo

      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = vg.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo



        WHERE 1=1  AND vg.estado =10";

		if (!empty($desde) && !empty($hasta)) {
			$sqlGenerales .= " AND DATE(vg.fechacreacion) BETWEEN '$desde' AND '$hasta'";
		}

		if (!empty($colaborador)) {
			$sqlGenerales .= " AND (vg.idjefedirecto = $colaborador OR vg.idjefedirectosuperior = $colaborador);";
		}


		$generales = $this->select_all($sqlGenerales);

		// 🔹 Buscar facturas para cada viático general
		foreach ($generales as &$gen) {
			$idViatico = intval($gen['idviatico']);
			$sqlFacturas = "SELECT 
                    cvg.*,
                    vc.idconcepto,
                    vc.concepto,
                    vc.solicituddiaria as monto_asignado,
                    vc.subtotal as subtotal_facturas,
                    vc.dias
                FROM comprobantes_viaticos_generales AS cvg
                INNER JOIN viaticos_conceptos AS vc 
                    ON cvg.conceptoid = vc.idconcepto
                WHERE cvg.viaticoid = $idViatico";
			$gen['facturas_cargadas'] = $this->select_all($sqlFacturas);
		}



		// ----------------- 2) Consulta VUELOS -----------------
		$sqlVuelosHoteles = "SELECT
    vvh.usuarioid, 
	vvh.idjefedirecto,
	vvh.idjefedirectosuperior,
    vvh.idviatico,
    vvh.centrocostoid,
    vvh.idcc_area_inicial,
    vvh.codigo_solicitud,
    vvh.descripcion,
    vvh.motivo, 
    vvh.tipo_solicitud,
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
    vvh.conciliacion,
    us.id_usuario as id_usu,
    us.id_colaborador as usuario_id_colaborador,
    us.correo as correo_solicitante,
    col.id_colaborador as colaborador_id,
    col.nombre_1,
    col.apellido_paterno,
    col.apellido_materno,
    col.id_rol,
    -- cc.nombre as centro_costo,
    -- ccostofinal.nombre as centro_costo_final,

              area.id_area_centro_costos,
               area.nombre_area_centro_costos,
               dir.id_direccion_centro_costo,
               dir.nombre_direccion_centro_costo,

               CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,
               CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final




FROM viaticos_vuelos_hoteles AS vvh
INNER JOIN usuarios as us
    ON vvh.usuarioid = us.id_usuario
INNER JOIN colaboradores as col
    ON us.id_colaborador = col.id_colaborador

    
    INNER JOIN centros_costo as cc 
    ON vvh.centrocostoid = cc.idcentro
    INNER JOIN centros_costo as ccostofinal ON vvh.centrocostofinalid  = ccostofinal.idcentro

        LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = vvh.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo

      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = vvh.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo

    

WHERE 1=1 AND vvh.estado_viatico = 10";

		if (!empty($desde) && !empty($hasta)) {
			$sqlVuelosHoteles .= " AND DATE(vvh.fecha_registro) BETWEEN '$desde' AND '$hasta'";
		}

		if (!empty($colaborador)) {
			$sqlVuelosHoteles .= " AND (vvh.idjefedirecto = $colaborador OR vvh.idjefedirectosuperior = $colaborador);";
		}


		$vuelosHoteles = $this->select_all($sqlVuelosHoteles);

		foreach ($vuelosHoteles as $vh) {
			if ($vh['tipo_solicitud'] === 'ambos' || $vh['tipo_solicitud'] === 'vuelo') {
				// Buscar tramos de vuelo
				// $sqlTramos = "SELECT * FROM solicitudes_tramos_vuelo WHERE solicitudid = {$vh['idviatico']}";

				$sqlTramos = "SELECT 
                stv.idsolicitud,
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

                ceorigen.id_estado     AS id_estado_origen,
                ceorigen.nombre        AS estado_origen,
                caorigen.id_aeropuerto AS id_aeropuerto_origen,
                caorigen.iata    AS aeropuerto_origen,

                cedestino.id_estado     AS id_estado_destino,
                cedestino.nombre        AS estado_destino,
                cadestino.id_aeropuerto AS id_aeropuerto_destino,
                cadestino.iata    AS aeropuerto_destino,

                cat_pais_origen.id      AS id_pais_origen,
                cat_pais_origen.nombre  AS pais_origen,
                cat_pais_destino.id     AS id_pais_destino,
                cat_pais_destino.nombre AS pais_destino
            FROM solicitudes_tramos_vuelo stv
            INNER JOIN cat_estados     AS ceorigen   ON stv.origen_estadoid       = ceorigen.id_estado
            INNER JOIN cat_aeropuertos AS caorigen   ON stv.origen_aeropuertoid   = caorigen.id_aeropuerto
            INNER JOIN cat_estados     AS cedestino  ON stv.destino_estadoid      = cedestino.id_estado
            INNER JOIN cat_aeropuertos AS cadestino  ON stv.destino_aeropuertoid  = cadestino.id_aeropuerto
            INNER JOIN cat_paises      AS cat_pais_origen  ON cat_pais_origen.id  = stv.origen_paisid
            INNER JOIN cat_paises      AS cat_pais_destino ON cat_pais_destino.id = stv.destino_paisid

            WHERE  solicitudid = {$vh['idviatico']}";



				$tramos = $this->select_all($sqlTramos);

				foreach ($tramos as &$tramo) {
					// Buscar facturas por tramo
					$sqlFacturas = "SELECT * FROM facturas_vuelos WHERE tramoid = {$tramo['idsolicitud']}";
					$tramo['facturas_cargadas'] = $this->select_all($sqlFacturas);
				}

				$vh['tramos_vuelo'] = $tramos;
				$vuelos[] = $vh;
			}
		}

		// ----------------- 3) Consulta HOTELES -----------------
		foreach ($vuelosHoteles as $vh) {
			if ($vh['tipo_solicitud'] === 'hotel' || $vh['tipo_solicitud'] === 'ambos') {
				$sqlHoteles = "SELECT * FROM solicitud_hoteles WHERE solicitudid = {$vh['idviatico']}";
				$hotelesRelacionados = $this->select_all($sqlHoteles);
				$vh['hoteles_relacionados'] = $hotelesRelacionados;
				$hoteles[] = $vh;
			}
		}







		
		$sqlReembolsosFacturas = "SELECT
    vr.usuarioid, 
	vr.idjefedirecto,
	vr.idjefedirectosuperior,
    vr.idviatico,
    vr.centrocostoid,
     vr.centrocostofinalid,
    vr.codigo_solicitud,
    vr.descripcion,
    vr.motivo,
    vr.fechacreacion,
    vr.estado,
    vr.comentariosjefatura,
    vr.fechajefatura,
    vr.comentariosjefaturasup,
    vr.fechajefaturasup,
    vr.comentarioscompras,
    vr.fechacompras,
    vr.subtotal,
    vr.iva,
    vr.total,
    vr.conciliacion,
    us.id_usuario as id_usu,
    us.id_colaborador as usuario_id_colaborador,
    us.correo as correo_solicitante,
    col.id_colaborador as colaborador_id,
    col.nombre_1,
    col.apellido_paterno,
    col.apellido_materno,
    col.id_rol,

                  area.id_area_centro_costos,
               area.nombre_area_centro_costos,
               dir.id_direccion_centro_costo,
               dir.nombre_direccion_centro_costo,

               CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,
               CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final




FROM viaticos_reembolsos vr
INNER JOIN usuarios as us
    ON vr.usuarioid = us.id_usuario
INNER JOIN colaboradores as col
    ON us.id_colaborador = col.id_colaborador
    INNER JOIN centros_costo as cc 
    ON vr.centrocostoid = cc.idcentro
    INNER JOIN centros_costo as ccostofinal ON vr.centrocostofinalid  = ccostofinal.idcentro

            LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = vr.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo


      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = vr.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo

WHERE 1=1 AND vr.estado = 10";

		if (!empty($desde) && !empty($hasta)) {
			$sqlReembolsosFacturas .= " AND DATE(vr.fechacreacion) BETWEEN '$desde' AND '$hasta'";
		}
		if (!empty($colaborador)) {
			$sqlReembolsosFacturas .= " AND (vr.idjefedirecto = $colaborador OR vr.idjefedirectosuperior = $colaborador);";
		}

		$reembolsos = $this->select_all($sqlReembolsosFacturas);

		// recorrer por referencia para modificar el arreglo original
		foreach ($reembolsos as &$vh) {
			$sqlFacturas = "SELECT * 
                    FROM facturas_reembolsos 
                    WHERE idviatico = {$vh['idviatico']}";
			$facturas = $this->select_all($sqlFacturas);

			$vh['facturas_reembolsos'] = $facturas; // se agrega al arreglo
		}








		$sqlSolicitudesPosventa = "SELECT
    sp.idsolicitud, 
	sp.idjefedirecto,
	sp.idjefesuperior,
    sp.codigo_solicitud,
    sp.idusuario,
    sp.idjefedirecto,
    sp.idjefesuperior,
    sp.idcc_area_inicial,
    sp.idcc_area_final,
    sp.lugar_compra,
    sp.fecharegistro,
    sp.descripcion,
    sp.estado,
    sp.evaluacion_completa_at,
    sp.estatus_global,
    sp.total,
    sp.usuario_aprobo,
    sp.fecha_horajefeuno,
    sp.adjunto_facturas,
    sp.date_invoice_upload,
    sp.facturas_subtotal,
    sp.facturas_iva,
    sp.facturas_total,
    sp.usuario_aprobo_compras,

    us.id_usuario as id_usu,
    us.id_colaborador as usuario_id_colaborador,
    us.correo as correo_solicitante,
    col.id_colaborador as colaborador_id,
    col.nombre_1,
    col.apellido_paterno,
    col.apellido_materno,
    col.id_rol,

    area.id_area_centro_costos,
    area.nombre_area_centro_costos,
    dir.id_direccion_centro_costo,
    dir.nombre_direccion_centro_costo,

    CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,
    CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final




FROM solicitud_posventa sp
INNER JOIN usuarios as us
ON sp.idusuario = us.id_usuario
INNER JOIN colaboradores as col
ON us.id_colaborador = col.id_colaborador


LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = sp.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo


      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = sp.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo

WHERE 1=1 AND sp.estado = 10";

		if (!empty($desde) && !empty($hasta)) {
			$sqlSolicitudesPosventa .= " AND DATE(sp.fecharegistro) BETWEEN '$desde' AND '$hasta'";
		}

		if (!empty($colaborador)) {
			$sqlSolicitudesPosventa .= " AND (sp.idjefedirecto = $colaborador OR sp.idjefesuperior = $colaborador);";
		}

		$posventa = $this->select_all($sqlSolicitudesPosventa);

		// recorrer por referencia para modificar el arreglo original
		foreach ($posventa as &$sp) {
			$sqlFacturas = "SELECT 
                    fcp.*,
                    ms.idmaterial,
                    ms.descripcion as concepto
                FROM facturas_conceptos_posventa AS fcp
                INNER JOIN materiales_solicitados AS ms 
                    ON fcp.idmaterial = ms.idmaterial
                    WHERE fcp.idsolicitud = {$sp['idsolicitud']} ";






			$facturas = $this->select_all($sqlFacturas);

			$sp['facturas_posventa'] = $facturas; // se agrega al arreglo
		}







		$sqlTarjetasClaraFacturas = "SELECT
    vr.usuarioid, 
	vr.idjefedirecto,
	vr.idjefedirectosuperior,
    vr.idviatico,
    vr.centrocostoid,
    vr.centrocostofinalid,
    vr.codigo_solicitud,
    vr.descripcion,
    vr.motivo,
    vr.fechacreacion,
    vr.estado,
    vr.comentariosjefatura,
    vr.fechajefatura,
    vr.comentariosjefaturasup,
    vr.fechajefaturasup,
    vr.comentarioscompras,
    vr.fechacompras,
    vr.subtotal,
    vr.iva,
    vr.total,
    vr.conciliacion,
    us.id_usuario as id_usu,
    us.id_colaborador as usuario_id_colaborador,
    us.correo as correo_solicitante,
    col.id_colaborador as colaborador_id,
    col.nombre_1,
    col.apellido_paterno,
    col.apellido_materno,
    col.id_rol,

    vr.masivo,
    vr.fecha_compra,
    vr.aerolinea,
    vr.lugar_destino,
    vr.fecha_salida,
    vr.horario_salida,
    vr.fecha_regreso,
    vr.horario_regreso,
    vr.deducible,
    vr.observaciones,
    vr.aprobado_por,





    -- cc.nombre as centro_costo,
    -- ccostofinal.nombre as centro_costo_final,

                      area.id_area_centro_costos,
               area.nombre_area_centro_costos,
               dir.id_direccion_centro_costo,
               dir.nombre_direccion_centro_costo,

                              CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,
               CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final




FROM viaticos_comprobaciones_clara vr
INNER JOIN usuarios as us
    ON vr.usuarioid = us.id_usuario
INNER JOIN colaboradores as col
    ON us.id_colaborador = col.id_colaborador
    INNER JOIN centros_costo as cc 
    ON vr.centrocostoid = cc.idcentro
     INNER JOIN centros_costo as ccostofinal ON vr.centrocostofinalid  = ccostofinal.idcentro

             LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = vr.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo

      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = vr.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo



WHERE 1=1 AND vr.estado =10";

		if (!empty($desde) && !empty($hasta)) {
			$sqlTarjetasClaraFacturas .= " AND DATE(vr.fechacreacion) BETWEEN '$desde' AND '$hasta'";
		}

		if (!empty($colaborador)) {
			$sqlTarjetasClaraFacturas .= " AND (vr.idjefedirecto = $colaborador OR vr.idjefedirectosuperior = $colaborador);";
		}


		$tarjetas = $this->select_all($sqlTarjetasClaraFacturas);

		// recorrer por referencia para modificar el arreglo original
		foreach ($tarjetas as &$vh) {
			$sqlFacturasClara = "SELECT * 
                    FROM facturas_comprobaciones_clara 
                    WHERE idviatico = {$vh['idviatico']}";
			$facturasClara = $this->select_all($sqlFacturasClara);

			$vh['facturas_comprobaciones_clara'] = $facturasClara; // se agrega al arreglo
		}


		return [
			'generales' => $generales,
			'vuelos' => $vuelos,
			'hoteles' => $hoteles,
			'reembolsos' => $reembolsos,
			'tarjetas' => $tarjetas,
			'posventa' => $posventa
		];
	}
}
