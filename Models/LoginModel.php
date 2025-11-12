<?php 

	class LoginModel extends Mysql
	{
		private $intIdUsuario;
		private $strUsuario;
		private $strPassword;
		private $strToken;

		public function __construct()
		{
			parent::__construct();
		}	

		public function loginUser(string $usuario, string $password)
		{
			$this->strUsuario = $usuario;
			$this->strPassword = $password;
			$sql = "SELECT idpersona,status FROM persona WHERE 
					email_user = '$this->strUsuario' and 
					password = '$this->strPassword' and 
					status != 0 ";
			$request = $this->select($sql);
			return $request;
		}

		public function sessionLoginViaticos(int $iduser){
			$this->intIdUsuario = $iduser;
			//BUSCAR ROLE 

            
// 			$sql = "SELECT 
//     u.id_usuario,
//     u.id_colaborador,
//     u.avatar,
//     u.id_tipo_usuario,

//     c.id_colaborador,
//     c.numero_colaborador,
//     c.nombre_1,
//     c.nombre_2,
//     c.nombre_fav,
//     c.apellido_paterno,
//     c.apellido_materno,
//     c.fecha_nacimiento,
//     c.email_corporativo AS email_usuario,
//     c.genero,
//     c.curp,
//     c.id_area,
//     c.id_jefe_directo,
//     c.id_rol,
//     c.id_banco,
//     c.cuenta_bancaria,
//     c.clabe_interbancaria,
//     c.biaticos_id_banco,
//     c.biaticos_nombre_titular,
//     c.biaticos_numero_cuenta,
//     c.biaticos_clabe_interbancaria,
//     c.tarjeta_clara,
//     c.numtarjeta_clara,
//     c.montotarjeta_clara,
//     c.id_ccdireccion,
//     c.id_ccarea,
//     dcc.nombre_direccion_centro_costo,
//     acc.numero_area_centro_costos,
//     acc.nombre_area_centro_costos,


//     r.idrol AS rol_id,
//     r.nombre AS nombre_rol,

//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jd.id_jefe_directo END AS id_jefe_directo,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe.id_colaborador END AS id_colaborador_jefe,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe.nombre_1 END AS nombre_jefe,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe.apellido_paterno END AS apellido_paterno_jefe,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe.apellido_materno END AS apellido_materno_jefe,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe.email_corporativo END AS email_jefe,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe.id_jefe_directo END AS id_jefe_directo_jefe,

//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jd_superior.id_jefe_directo END AS id_jefe_superior,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe_superior.id_colaborador END AS id_colaborador_jefe_superior,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe_superior.nombre_1 END AS nombre_jefe_superior,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe_superior.apellido_paterno END AS apellido_paterno_jefe_superior,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe_superior.apellido_materno END AS apellido_materno_jefe_superior,
//     CASE WHEN c.id_jefe_directo = 0 THEN NULL ELSE jefe_superior.email_corporativo END AS email_jefe_superior,

//     a.nombre_area,

//     CASE 
//         WHEN jd_check.id_jefe_directo IS NOT NULL THEN 'SI'
//         ELSE 'NO'
//     END AS es_jefe_directo,


//     CASE 
//         WHEN c.id_jefe_directo = 0 THEN 'NO'
//         WHEN jefe.id_jefe_directo = 0 THEN 'NO'
//         ELSE 'SI'
//     END AS tiene_CEO

// FROM 
//     usuarios AS u
// INNER JOIN 
//     colaboradores AS c ON u.id_colaborador = c.id_colaborador
// INNER JOIN 
//     areas AS a ON c.id_area = a.id_area
// INNER JOIN 
//     roles AS r ON c.id_rol = r.idrol 

// LEFT JOIN 
//     jefes_directos AS jd ON c.id_jefe_directo = jd.id_jefe_directo
// LEFT JOIN 
//     colaboradores AS jefe ON jd.id_colaborador = jefe.id_colaborador
// LEFT JOIN 
//     jefes_directos AS jd_superior ON jefe.id_jefe_directo = jd_superior.id_jefe_directo
// LEFT JOIN 
//     colaboradores AS jefe_superior ON jd_superior.id_colaborador = jefe_superior.id_colaborador
// LEFT JOIN 
//     jefes_directos AS jd_check ON u.id_colaborador = jd_check.id_colaborador
// LEFT JOIN direcciones_centro_costos as dcc ON c.id_ccdireccion = dcc.id_direccion_centro_costo 
// LEFT JOIN areas_centro_costos as acc ON c.id_ccarea = acc.id_area_centro_costos

// WHERE  
//     u.id_usuario = $this->intIdUsuario
    
// ";



//////////////////////////// VERSION DOS /////////////////////////////////

// $sql = "WITH RECURSIVE jerarquia AS (
//   -- Ancla: colaborador base (roles 1, 3 o 4)
//   SELECT 
//     c.id_colaborador,
//     c.id_rol,
//     c.id_puesto,
//     c.id_jefe_directo,
//     0 AS lvl
//   FROM usuarios u
//   JOIN colaboradores c ON c.id_colaborador = u.id_colaborador
//   WHERE u.id_usuario = $this->intIdUsuario
//     AND c.id_rol IN (1, 3, 4)
//     AND c.id_jefe_directo IS NOT NULL

//   UNION ALL

//   -- Paso: subir por jefes_directos
//   SELECT
//     c_up.id_colaborador,
//     c_up.id_rol,
//     c_up.id_puesto,
//     c_up.id_jefe_directo,
//     j.lvl + 1 AS lvl
//   FROM jerarquia j
//   JOIN jefes_directos jd
//     ON jd.id_jefe_directo = j.id_jefe_directo
//   JOIN colaboradores c_up
//     ON c_up.id_colaborador = jd.id_colaborador
//   WHERE j.lvl < 20
//     AND c_up.id_jefe_directo IS NOT NULL
// )
// SELECT
//   -- 🔹 id_usuario primero
//   u.id_usuario,

//   base.id_colaborador  AS id_colaborador,
//   base.id_puesto,
//   base.id_rol,
//   r.nombre AS nombre_rol,

//   -- 🔹 Campos de usuarios
//   u.avatar,

//   -- 🔹 Campos de colaboradores
//   c.numero_colaborador,
//   c.nombre_1,
//   c.nombre_2,
//   c.nombre_fav,
//   c.apellido_paterno,
//   c.apellido_materno,
//   c.fecha_nacimiento,
//   c.email_corporativo AS email_usuario,
//   c.genero,
//   c.curp,
//   c.id_area,
//   c.id_banco,
//   c.cuenta_bancaria,
//   c.clabe_interbancaria,
//   c.tarjeta_clara,
//   c.numtarjeta_clara,
//   c.montotarjeta_clara,
//   c.id_ccdireccion,
//   c.id_ccarea,
//       dcc.nombre_direccion_centro_costo,
//     acc.numero_area_centro_costos,
//     acc.nombre_area_centro_costos,

//   -- 🔹 Nuevos campos desde roles (después de c.id_ccarea)
//   r.idrol  AS rol_id,
  

//   -- 🔹 id_jefe_directo (según rol)
//   CASE 
//     WHEN base.id_rol = 4 THEN 10000
//     WHEN base.id_rol = 3 THEN COALESCE((
//       SELECT j2.id_colaborador 
//       FROM jerarquia j2 
//       WHERE j2.lvl > 0 AND j2.id_rol = 4 
//       ORDER BY j2.lvl 
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       SELECT j1.id_colaborador 
//       FROM jerarquia j1 
//       WHERE j1.lvl > 0 AND j1.id_rol = 3 
//       ORDER BY j1.lvl 
//       LIMIT 1
//     ), 0)
//     ELSE 0
//   END AS id_colaborador_jefe,

//   -- 🔹 email del jefe directo
//   (
//     SELECT cdir.email_corporativo
//     FROM colaboradores cdir
//     WHERE cdir.id_colaborador = 
//       CASE 
//         WHEN base.id_rol = 4 THEN 10000
//         WHEN base.id_rol = 3 THEN COALESCE((
//           SELECT j2.id_colaborador 
//           FROM jerarquia j2 
//           WHERE j2.lvl > 0 AND j2.id_rol = 4 
//           ORDER BY j2.lvl 
//           LIMIT 1
//         ), 0)
//         WHEN base.id_rol = 1 THEN COALESCE((
//           SELECT j1.id_colaborador 
//           FROM jerarquia j1 
//           WHERE j1.lvl > 0 AND j1.id_rol = 3 
//           ORDER BY j1.lvl 
//           LIMIT 1
//         ), 0)
//         ELSE 0
//       END
//     LIMIT 1
//   ) AS email_jefe,

//   -- 🔹 id_jefe_superior (según rol)
//   CASE
//     WHEN base.id_rol = 4 THEN 0
//     WHEN base.id_rol = 3 THEN 0
//     ELSE COALESCE(( 
//       SELECT j2.id_colaborador 
//       FROM jerarquia j2 
//       WHERE j2.lvl > 0 AND j2.id_rol = 4 
//       ORDER BY j2.lvl 
//       LIMIT 1
//     ), 0)
//   END AS id_colaborador_jefe_superior,

//   -- 🔹 email del jefe superior
//   (
//     SELECT csup.email_corporativo
//     FROM colaboradores csup
//     WHERE csup.id_colaborador = 
//       CASE
//         WHEN base.id_rol = 4 THEN 0
//         WHEN base.id_rol = 3 THEN 0
//         ELSE COALESCE((
//           SELECT j2.id_colaborador 
//           FROM jerarquia j2 
//           WHERE j2.lvl > 0 AND j2.id_rol = 4 
//           ORDER BY j2.lvl 
//           LIMIT 1
//         ), 0)
//       END
//     LIMIT 1
//   ) AS email_jefe_superior

// FROM jerarquia base
// JOIN colaboradores c ON c.id_colaborador = base.id_colaborador
// JOIN usuarios u      ON u.id_colaborador = base.id_colaborador
// JOIN roles r         ON r.idrol = c.id_rol   -- 👈 INNER JOIN a roles
// LEFT JOIN direcciones_centro_costos as dcc ON c.id_ccdireccion = dcc.id_direccion_centro_costo 
// LEFT JOIN areas_centro_costos as acc ON c.id_ccarea = acc.id_area_centro_costos


// WHERE base.lvl = 0;";

//////////////////////////// VERSION TRES 10-10-2025 /////////////////////////////////


// $sql = "WITH RECURSIVE jerarquia AS (
//   -- Ancla: colaborador base (roles 1, 3, 4 o 5)
//   SELECT 
//     c.id_colaborador,
//     c.id_rol,
//     c.id_puesto,
//     c.id_jefe_directo,
//     0 AS lvl
//   FROM usuarios u
//   JOIN colaboradores c ON c.id_colaborador = u.id_colaborador
//   WHERE u.id_usuario = $this->intIdUsuario
//     AND (
//           (c.id_rol IN (1, 3, 4) AND c.id_jefe_directo IS NOT NULL)
//           OR c.id_rol = 5
//         )

//   UNION ALL

//   -- Paso: subir por jefes_directos
//   SELECT
//     c_up.id_colaborador,
//     c_up.id_rol,
//     c_up.id_puesto,
//     c_up.id_jefe_directo,
//     j.lvl + 1 AS lvl
//   FROM jerarquia j
//   JOIN jefes_directos jd
//     ON jd.id_jefe_directo = j.id_jefe_directo
//   JOIN colaboradores c_up
//     ON c_up.id_colaborador = jd.id_colaborador
//   WHERE j.lvl < 20
//     AND c_up.id_jefe_directo IS NOT NULL
// )
// SELECT
//   u.id_usuario,
//   base.id_colaborador,
//   base.id_puesto,
//   base.id_rol,
//   r.nombre AS nombre_rol,
//   u.avatar,

//   -- Datos del colaborador
//   c.numero_colaborador,
//   c.nombre_1,
//   c.nombre_2,
//   c.nombre_fav,
//   c.apellido_paterno,
//   c.apellido_materno,
//   c.fecha_nacimiento,
//   c.email_corporativo AS email_usuario,
//   c.genero,
//   c.curp,
//   c.id_area,
//   c.id_banco,
//   c.cuenta_bancaria,
//   c.clabe_interbancaria,
//   c.tarjeta_clara,
//   c.numtarjeta_clara,
//   c.montotarjeta_clara,
//   c.id_ccdireccion,
//   c.id_ccarea,
//   dcc.nombre_direccion_centro_costo,
//   acc.numero_area_centro_costos,
//   acc.nombre_area_centro_costos,
//   r.idrol AS rol_id,

//   -- id_jefe_directo (según rol)
//   CASE 
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN 10000
//     WHEN base.id_rol = 3 THEN COALESCE((
//       SELECT j2.id_colaborador 
//       FROM jerarquia j2 
//       WHERE j2.lvl > 0 AND j2.id_rol = 4 
//       ORDER BY j2.lvl 
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       SELECT j1.id_colaborador 
//       FROM jerarquia j1 
//       WHERE j1.lvl > 0 AND j1.id_rol = 3 
//       ORDER BY j1.lvl 
//       LIMIT 1
//     ), 0)
//     ELSE 0
//   END AS id_colaborador_jefe,

//   -- email del jefe directo
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     ELSE (
//       SELECT cdir.email_corporativo
//       FROM colaboradores cdir
//       WHERE cdir.id_colaborador = 
//         CASE 
//           WHEN base.id_rol = 4 THEN 10000
//           WHEN base.id_rol = 3 THEN COALESCE((
//             SELECT j2.id_colaborador 
//             FROM jerarquia j2 
//             WHERE j2.lvl > 0 AND j2.id_rol = 4 
//             ORDER BY j2.lvl 
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 1 THEN COALESCE((
//             SELECT j1.id_colaborador 
//             FROM jerarquia j1 
//             WHERE j1.lvl > 0 AND j1.id_rol = 3 
//             ORDER BY j1.lvl 
//             LIMIT 1
//           ), 0)
//           ELSE 0
//         END
//       LIMIT 1
//     )
//   END AS email_jefe,

//   -- id_jefe_superior (según rol)
//   CASE
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN 0
//     WHEN base.id_rol = 3 THEN 0
//     ELSE COALESCE(( 
//       SELECT j2.id_colaborador 
//       FROM jerarquia j2 
//       WHERE j2.lvl > 0 AND j2.id_rol = 4 
//       ORDER BY j2.lvl 
//       LIMIT 1
//     ), 0)
//   END AS id_colaborador_jefe_superior,

//   -- email del jefe superior
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     ELSE (
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = 
//         CASE
//           WHEN base.id_rol = 4 THEN 0
//           WHEN base.id_rol = 3 THEN 0
//           ELSE COALESCE(( 
//             SELECT j2.id_colaborador 
//             FROM jerarquia j2 
//             WHERE j2.lvl > 0 AND j2.id_rol = 4 
//             ORDER BY j2.lvl 
//             LIMIT 1
//           ), 0)
//         END
//       LIMIT 1
//     )
//   END AS email_jefe_superior

// FROM jerarquia base
// JOIN colaboradores c ON c.id_colaborador = base.id_colaborador
// JOIN usuarios u ON u.id_colaborador = base.id_colaborador
// JOIN roles r ON r.idrol = c.id_rol
// LEFT JOIN direcciones_centro_costos dcc ON c.id_ccdireccion = dcc.id_direccion_centro_costo 
// LEFT JOIN areas_centro_costos acc ON c.id_ccarea = acc.id_area_centro_costos
// WHERE base.lvl = 0;";


//////////////////////////// VERSION TRES 13-10-2025 /////////////////////////////////
// $sql ="WITH RECURSIVE jerarquia AS (
//   -- Ancla
//   SELECT 
//     c.id_colaborador,
//     c.id_rol,
//     c.id_puesto,
//     c.id_jefe_directo,
//     0 AS lvl
//   FROM usuarios u
//   JOIN colaboradores c ON c.id_colaborador = u.id_colaborador
//   WHERE u.id_usuario = $this->intIdUsuario
//     AND (
//           (c.id_rol IN (1, 3, 4) AND c.id_jefe_directo IS NOT NULL)
//           OR c.id_rol = 5
//         )

//   UNION ALL

//   -- Subir por jefes_directos (sin cortar a los 5)
//   SELECT
//     c_up.id_colaborador,
//     c_up.id_rol,
//     c_up.id_puesto,
//     c_up.id_jefe_directo,
//     j.lvl + 1 AS lvl
//   FROM jerarquia j
//   JOIN jefes_directos jd
//     ON jd.id_jefe_directo = j.id_jefe_directo
//   JOIN colaboradores c_up
//     ON c_up.id_colaborador = jd.id_colaborador
//   WHERE j.lvl < 20
// )
// SELECT
//   u.id_usuario,
//   base.id_colaborador,
//   base.id_puesto,
//   base.id_rol,
//   r.nombre AS nombre_rol,
//   u.avatar,

//   -- Datos del colaborador
//   c.numero_colaborador,
//   c.nombre_1,
//   c.nombre_2,
//   c.nombre_fav,
//   c.apellido_paterno,
//   c.apellido_materno,
//   c.fecha_nacimiento,
//   c.email_corporativo AS email_usuario,
//   c.genero,
//   c.curp,
//   c.id_area,
//   c.id_banco,
//   c.cuenta_bancaria,
//   c.clabe_interbancaria,
//   c.tarjeta_clara,
//   c.numtarjeta_clara,
//   c.montotarjeta_clara,
//   c.id_ccdireccion,
//   c.id_ccarea,
//   dcc.nombre_direccion_centro_costo,
//   acc.numero_area_centro_costos,
//   acc.nombre_area_centro_costos,
//   r.idrol AS rol_id,

//   /* =========================
//      JEFE DIRECTO
//      ========================= */
//   CASE 
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN COALESCE((
//       -- Jefe inmediato (cualquier rol)
//       SELECT j1.id_colaborador
//       FROM jerarquia j1
//       WHERE j1.lvl > 0
//       ORDER BY j1.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 3 THEN COALESCE((
//       -- Primer 4 hacia arriba
//       SELECT j2.id_colaborador 
//       FROM jerarquia j2 
//       WHERE j2.lvl > 0 AND j2.id_rol = 4 
//       ORDER BY j2.lvl 
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       -- Primer 3 hacia arriba (como antes)
//       SELECT j3.id_colaborador 
//       FROM jerarquia j3 
//       WHERE j3.lvl > 0 AND j3.id_rol = 3 
//       ORDER BY j3.lvl 
//       LIMIT 1
//     ), 0)
//     ELSE 0
//   END AS id_colaborador_jefe,

//   /* =========================
//      EMAIL JEFE DIRECTO
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     ELSE (
//       SELECT cdir.email_corporativo
//       FROM colaboradores cdir
//       WHERE cdir.id_colaborador = 
//         CASE 
//           WHEN base.id_rol = 4 THEN COALESCE((
//             SELECT j1.id_colaborador
//             FROM jerarquia j1
//             WHERE j1.lvl > 0
//             ORDER BY j1.lvl
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 3 THEN COALESCE((
//             SELECT j2.id_colaborador 
//             FROM jerarquia j2 
//             WHERE j2.lvl > 0 AND j2.id_rol = 4 
//             ORDER BY j2.lvl 
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 1 THEN COALESCE((
//             SELECT j3.id_colaborador 
//             FROM jerarquia j3 
//             WHERE j3.lvl > 0 AND j3.id_rol = 3 
//             ORDER BY j3.lvl 
//             LIMIT 1
//           ), 0)
//           ELSE 0
//         END
//       LIMIT 1
//     )
//   END AS email_jefe,

//   /* =========================
//      JEFE SUPERIOR
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN COALESCE((
//       -- Primer 5 con lvl >= jefe inmediato
//       SELECT j5.id_colaborador
//       FROM jerarquia j5
//       WHERE j5.id_rol = 5
//         AND j5.lvl >= COALESCE((
//               SELECT MIN(j1.lvl)
//               FROM jerarquia j1
//               WHERE j1.lvl > 0
//             ), 1)
//       ORDER BY j5.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       -- Estructura anterior: superior = primer 4 hacia arriba
//       SELECT j4.id_colaborador
//       FROM jerarquia j4
//       WHERE j4.lvl > 0 AND j4.id_rol = 4
//       ORDER BY j4.lvl
//       LIMIT 1
//     ), 0)
//     ELSE COALESCE((
//       -- Para rol 3 (como estaba): primer 5 por encima del primer 4 (si no hay 4, primer 5 con lvl>0)
//       SELECT j5.id_colaborador
//       FROM jerarquia j5
//       WHERE j5.id_rol = 5
//         AND j5.lvl > COALESCE((
//               SELECT MIN(j4.lvl)
//               FROM jerarquia j4
//               WHERE j4.lvl > 0 AND j4.id_rol = 4
//             ), 0)
//       ORDER BY j5.lvl
//       LIMIT 1
//     ), 0)
//   END AS id_colaborador_jefe_superior,

//   /* =========================
//      EMAIL JEFE SUPERIOR
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     WHEN base.id_rol = 4 THEN (
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j5.id_colaborador
//         FROM jerarquia j5
//         WHERE j5.id_rol = 5
//           AND j5.lvl >= COALESCE((
//                 SELECT MIN(j1.lvl)
//                 FROM jerarquia j1
//                 WHERE j1.lvl > 0
//               ), 1)
//         ORDER BY j5.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//     WHEN base.id_rol = 1 THEN (
//       -- Email del primer 4 (estructura anterior)
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j4.id_colaborador
//         FROM jerarquia j4
//         WHERE j4.lvl > 0 AND j4.id_rol = 4
//         ORDER BY j4.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//     ELSE (
//       -- Para rol 3 (como estaba): email del 5 por encima del 4
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j5.id_colaborador
//         FROM jerarquia j5
//         WHERE j5.id_rol = 5
//           AND j5.lvl > COALESCE((
//                 SELECT MIN(j4.lvl)
//                 FROM jerarquia j4
//                 WHERE j4.lvl > 0 AND j4.id_rol = 4
//               ), 0)
//         ORDER BY j5.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//   END AS email_jefe_superior

// FROM jerarquia base
// JOIN colaboradores c ON c.id_colaborador = base.id_colaborador
// JOIN usuarios u ON u.id_colaborador = base.id_colaborador
// JOIN roles r ON r.idrol = c.id_rol
// LEFT JOIN direcciones_centro_costos dcc ON c.id_ccdireccion = dcc.id_direccion_centro_costo 
// LEFT JOIN areas_centro_costos acc ON c.id_ccarea = acc.id_area_centro_costos
// WHERE base.lvl = 0;";






//ULTIMA ACTUALIZACIÓN miercoles POR TEMAS DE GERENTES

// $sql ="WITH RECURSIVE jerarquia AS (
//   -- Ancla
//   SELECT 
//     c.id_colaborador,
//     c.id_rol,
//     c.id_puesto,
//     c.id_jefe_directo,
//     0 AS lvl
//   FROM usuarios u
//   JOIN colaboradores c ON c.id_colaborador = u.id_colaborador
//   WHERE u.id_usuario = $this->intIdUsuario
//     AND (
//           (c.id_rol IN (1, 3, 4) AND c.id_jefe_directo IS NOT NULL)
//           OR c.id_rol = 5
//         )

//   UNION ALL

//   -- Subir por jefes_directos (sin cortar a los 5)
//   SELECT
//     c_up.id_colaborador,
//     c_up.id_rol,
//     c_up.id_puesto,
//     c_up.id_jefe_directo,
//     j.lvl + 1 AS lvl
//   FROM jerarquia j
//   JOIN jefes_directos jd
//     ON jd.id_jefe_directo = j.id_jefe_directo
//   JOIN colaboradores c_up
//     ON c_up.id_colaborador = jd.id_colaborador
//   WHERE j.lvl < 20
// )
// SELECT
//   u.id_usuario,
//   base.id_colaborador,
//   base.id_puesto,
//   base.id_rol,
//   r.nombre AS nombre_rol,
//   u.avatar,

//   -- Datos del colaborador
//   c.numero_colaborador,
//   c.nombre_1,
//   c.nombre_2,
//   c.nombre_fav,
//   c.apellido_paterno,
//   c.apellido_materno,
//   c.fecha_nacimiento,
//   c.email_corporativo AS email_usuario,
//   c.genero,
//   c.curp,
//   c.id_area,
//   c.id_banco,
//   c.cuenta_bancaria,
//   c.clabe_interbancaria,
//   c.tarjeta_clara,
//   c.numtarjeta_clara,
//   c.montotarjeta_clara,
//   c.id_ccdireccion,
//   c.id_ccarea,
//   dcc.nombre_direccion_centro_costo,
//   acc.numero_area_centro_costos,
//   acc.nombre_area_centro_costos,
//   r.idrol AS rol_id,

//   /* =========================
//      JEFE DIRECTO
//      ========================= */
//   CASE 
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN COALESCE((
//       -- Jefe inmediato (cualquier rol)
//       SELECT j1.id_colaborador
//       FROM jerarquia j1
//       WHERE j1.lvl > 0
//       ORDER BY j1.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 3 THEN COALESCE((
//       -- Para GERENTE: el inmediato superior tal cual (si es 4, va aquí)
//       SELECT j1.id_colaborador
//       FROM jerarquia j1
//       WHERE j1.lvl > 0
//       ORDER BY j1.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       -- Primer 3 hacia arriba (como antes)
//       SELECT j3.id_colaborador 
//       FROM jerarquia j3 
//       WHERE j3.lvl > 0 AND j3.id_rol = 3 
//       ORDER BY j3.lvl 
//       LIMIT 1
//     ), 0)
//     ELSE 0
//   END AS id_colaborador_jefe,

//   /* =========================
//      EMAIL JEFE DIRECTO
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     ELSE (
//       SELECT cdir.email_corporativo
//       FROM colaboradores cdir
//       WHERE cdir.id_colaborador = 
//         CASE 
//           WHEN base.id_rol = 4 THEN COALESCE((
//             SELECT j1.id_colaborador
//             FROM jerarquia j1
//             WHERE j1.lvl > 0
//             ORDER BY j1.lvl
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 3 THEN COALESCE((
//             -- Para GERENTE: email del inmediato superior (rol indiferente)
//             SELECT j1.id_colaborador
//             FROM jerarquia j1
//             WHERE j1.lvl > 0
//             ORDER BY j1.lvl
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 1 THEN COALESCE((
//             SELECT j3.id_colaborador 
//             FROM jerarquia j3 
//             WHERE j3.lvl > 0 AND j3.id_rol = 3 
//             ORDER BY j3.lvl 
//             LIMIT 1
//           ), 0)
//           ELSE 0
//         END
//       LIMIT 1
//     )
//   END AS email_jefe,

//   /* =========================
//      JEFE SUPERIOR
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN COALESCE((
//       -- Primer 5 con lvl >= jefe inmediato
//       SELECT j5.id_colaborador
//       FROM jerarquia j5
//       WHERE j5.id_rol = 5
//         AND j5.lvl >= COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 1)
//       ORDER BY j5.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       -- Estructura anterior: superior = primer 4 hacia arriba
//       SELECT j4.id_colaborador
//       FROM jerarquia j4
//       WHERE j4.lvl > 0 AND j4.id_rol = 4
//       ORDER BY j4.lvl
//       LIMIT 1
//     ), 0)
//     ELSE
//       -- GERENTE (rol 3) con lógica condicional:
//       CASE
//         WHEN COALESCE((
//                SELECT j1.id_rol
//                FROM jerarquia j1
//                WHERE j1.lvl > 0
//                ORDER BY j1.lvl
//                LIMIT 1
//              ), 0) = 4
//         THEN COALESCE((
//           -- Si el inmediato es 4, buscar el primer 5 por encima del nivel del inmediato
//           SELECT j5.id_colaborador
//           FROM jerarquia j5
//           WHERE j5.id_rol = 5
//             AND j5.lvl > COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 0)
//           ORDER BY j5.lvl
//           LIMIT 1
//         ), 0)
//         ELSE COALESCE((
//           -- Si el inmediato NO es 4, mantener: primer 4 hacia arriba
//           SELECT j4.id_colaborador
//           FROM jerarquia j4
//           WHERE j4.lvl > 0 AND j4.id_rol = 4
//           ORDER BY j4.lvl
//           LIMIT 1
//         ), 0)
//       END
//   END AS id_colaborador_jefe_superior,

//   /* =========================
//      EMAIL JEFE SUPERIOR
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     WHEN base.id_rol = 4 THEN (
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j5.id_colaborador
//         FROM jerarquia j5
//         WHERE j5.id_rol = 5
//           AND j5.lvl >= COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 1)
//         ORDER BY j5.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//     WHEN base.id_rol = 1 THEN (
//       -- Email del primer 4 (estructura anterior)
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j4.id_colaborador
//         FROM jerarquia j4
//         WHERE j4.lvl > 0 AND j4.id_rol = 4
//         ORDER BY j4.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//     ELSE
//       -- GERENTE (rol 3) en espejo con la lógica de IDs:
//       CASE
//         WHEN COALESCE((
//                SELECT j1.id_rol
//                FROM jerarquia j1
//                WHERE j1.lvl > 0
//                ORDER BY j1.lvl
//                LIMIT 1
//              ), 0) = 4
//         THEN (
//           -- Inmediato es 4: email del primer 5 por encima del nivel del inmediato
//           SELECT csup.email_corporativo
//           FROM colaboradores csup
//           WHERE csup.id_colaborador = COALESCE((
//             SELECT j5.id_colaborador
//             FROM jerarquia j5
//             WHERE j5.id_rol = 5
//               AND j5.lvl > COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 0)
//             ORDER BY j5.lvl
//             LIMIT 1
//           ), 0)
//           LIMIT 1
//         )
//         ELSE (
//           -- Inmediato NO es 4: email del primer 4 hacia arriba
//           SELECT csup.email_corporativo
//           FROM colaboradores csup
//           WHERE csup.id_colaborador = COALESCE((
//             SELECT j4.id_colaborador
//             FROM jerarquia j4
//             WHERE j4.lvl > 0 AND j4.id_rol = 4
//             ORDER BY j4.lvl
//             LIMIT 1
//           ), 0)
//           LIMIT 1
//         )
//       END
//   END AS email_jefe_superior

// FROM jerarquia base
// JOIN colaboradores c ON c.id_colaborador = base.id_colaborador
// JOIN usuarios u ON u.id_colaborador = base.id_colaborador
// JOIN roles r ON r.idrol = c.id_rol
// LEFT JOIN direcciones_centro_costos dcc ON c.id_ccdireccion = dcc.id_direccion_centro_costo 
// LEFT JOIN areas_centro_costos acc ON c.id_ccarea = acc.id_area_centro_costos
// WHERE base.lvl = 0;";

//EN ESTA PARTE SE ACTUALIZÓ Y SE AGREGO EL CAMPO SE USUARIO POSVENTA SOLO SE AGREGO ES APARTTE 



// ESTA CONSULTA SE CAMBIO SOLO POR LOS OPERATIVOS QUE NO TIENEN GERENTES Y SU JEFE DIRECTO ES SU DIRECTOR. Martes 04 de Noviembre
// $sql ="WITH RECURSIVE jerarquia AS (
//   -- Ancla
//   SELECT 
//     c.id_colaborador,
//     c.id_rol,
//     c.id_puesto,
//     c.id_jefe_directo,
//     0 AS lvl
//   FROM usuarios u
//   JOIN colaboradores c ON c.id_colaborador = u.id_colaborador
//   WHERE u.id_usuario = $this->intIdUsuario
//     AND (
//           (c.id_rol IN (1, 3, 4) AND c.id_jefe_directo IS NOT NULL)
//           OR c.id_rol = 5
//         )

//   UNION ALL

//   -- Subir por jefes_directos (sin cortar a los 5)
//   SELECT
//     c_up.id_colaborador,
//     c_up.id_rol,
//     c_up.id_puesto,
//     c_up.id_jefe_directo,
//     j.lvl + 1 AS lvl
//   FROM jerarquia j
//   JOIN jefes_directos jd
//     ON jd.id_jefe_directo = j.id_jefe_directo
//   JOIN colaboradores c_up
//     ON c_up.id_colaborador = jd.id_colaborador
//   WHERE j.lvl < 20
// )
// SELECT
//   u.id_usuario,
//   base.id_colaborador,

//   -- ¿Es usuario de posventa? (SI/NO)
//   CASE 
//     WHEN EXISTS (
//       SELECT 1 
//       FROM usuarios_solicitudes_posventa AS usp
//       WHERE usp.colaborador_id = base.id_colaborador
//     ) THEN 'SI'
//     ELSE 'NO'
//   END AS usuario_posventa,

//   base.id_puesto,
//   base.id_rol,
//   r.nombre AS nombre_rol,
//   u.avatar,

//   -- Datos del colaborador
//   c.numero_colaborador,
//   c.nombre_1,
//   c.nombre_2,
//   c.nombre_fav,
//   c.apellido_paterno,
//   c.apellido_materno,
//   c.fecha_nacimiento,
//   c.email_corporativo AS email_usuario,
//   c.genero,
//   c.curp,
//   c.id_area,
//   c.id_banco,
//   c.cuenta_bancaria,
//   c.clabe_interbancaria,
//   c.tarjeta_clara,
//   c.numtarjeta_clara,
//   c.montotarjeta_clara,
//   c.id_ccdireccion,
//   c.id_ccarea,
//   dcc.nombre_direccion_centro_costo,
//   acc.numero_area_centro_costos,
//   acc.nombre_area_centro_costos,
//   r.idrol AS rol_id,

//   /* =========================
//      JEFE DIRECTO
//      ========================= */
//   CASE 
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN COALESCE((
//       -- Jefe inmediato (cualquier rol)
//       SELECT j1.id_colaborador
//       FROM jerarquia j1
//       WHERE j1.lvl > 0
//       ORDER BY j1.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 3 THEN COALESCE((
//       -- Para GERENTE: el inmediato superior tal cual (si es 4, va aquí)
//       SELECT j1.id_colaborador
//       FROM jerarquia j1
//       WHERE j1.lvl > 0
//       ORDER BY j1.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       -- Primer 3 hacia arriba (como antes)
//       SELECT j3.id_colaborador 
//       FROM jerarquia j3 
//       WHERE j3.lvl > 0 AND j3.id_rol = 3 
//       ORDER BY j3.lvl 
//       LIMIT 1
//     ), 0)
//     ELSE 0
//   END AS id_colaborador_jefe,

//   /* =========================
//      EMAIL JEFE DIRECTO
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     ELSE (
//       SELECT cdir.email_corporativo
//       FROM colaboradores cdir
//       WHERE cdir.id_colaborador = 
//         CASE 
//           WHEN base.id_rol = 4 THEN COALESCE((
//             SELECT j1.id_colaborador
//             FROM jerarquia j1
//             WHERE j1.lvl > 0
//             ORDER BY j1.lvl
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 3 THEN COALESCE((
//             -- Para GERENTE: email del inmediato superior (rol indiferente)
//             SELECT j1.id_colaborador
//             FROM jerarquia j1
//             WHERE j1.lvl > 0
//             ORDER BY j1.lvl
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 1 THEN COALESCE((
//             SELECT j3.id_colaborador 
//             FROM jerarquia j3 
//             WHERE j3.lvl > 0 AND j3.id_rol = 3 
//             ORDER BY j3.lvl 
//             LIMIT 1
//           ), 0)
//           ELSE 0
//         END
//       LIMIT 1
//     )
//   END AS email_jefe,

//   /* =========================
//      JEFE SUPERIOR
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN COALESCE((
//       -- Primer 5 con lvl >= jefe inmediato
//       SELECT j5.id_colaborador
//       FROM jerarquia j5
//       WHERE j5.id_rol = 5
//         AND j5.lvl >= COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 1)
//       ORDER BY j5.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       -- Estructura anterior: superior = primer 4 hacia arriba
//       SELECT j4.id_colaborador
//       FROM jerarquia j4
//       WHERE j4.lvl > 0 AND j4.id_rol = 4
//       ORDER BY j4.lvl
//       LIMIT 1
//     ), 0)
//     ELSE
//       -- GERENTE (rol 3) con lógica condicional:
//       CASE
//         WHEN COALESCE((
//                SELECT j1.id_rol
//                FROM jerarquia j1
//                WHERE j1.lvl > 0
//                ORDER BY j1.lvl
//                LIMIT 1
//              ), 0) = 4
//         THEN COALESCE((
//           -- Si el inmediato es 4, buscar el primer 5 por encima del nivel del inmediato
//           SELECT j5.id_colaborador
//           FROM jerarquia j5
//           WHERE j5.id_rol = 5
//             AND j5.lvl > COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 0)
//           ORDER BY j5.lvl
//           LIMIT 1
//         ), 0)
//         ELSE COALESCE((
//           -- Si el inmediato NO es 4, mantener: primer 4 hacia arriba
//           SELECT j4.id_colaborador
//           FROM jerarquia j4
//           WHERE j4.lvl > 0 AND j4.id_rol = 4
//           ORDER BY j4.lvl
//           LIMIT 1
//         ), 0)
//       END
//   END AS id_colaborador_jefe_superior,

//   /* =========================
//      EMAIL JEFE SUPERIOR
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     WHEN base.id_rol = 4 THEN (
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j5.id_colaborador
//         FROM jerarquia j5
//         WHERE j5.id_rol = 5
//           AND j5.lvl >= COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 1)
//         ORDER BY j5.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//     WHEN base.id_rol = 1 THEN (
//       -- Email del primer 4 (estructura anterior)
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j4.id_colaborador
//         FROM jerarquia j4
//         WHERE j4.lvl > 0 AND j4.id_rol = 4
//         ORDER BY j4.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//     ELSE
//       -- GERENTE (rol 3) en espejo con la lógica de IDs:
//       CASE
//         WHEN COALESCE((
//                SELECT j1.id_rol
//                FROM jerarquia j1
//                WHERE j1.lvl > 0
//                ORDER BY j1.lvl
//                LIMIT 1
//              ), 0) = 4
//         THEN (
//           -- Inmediato es 4: email del primer 5 por encima del nivel del inmediato
//           SELECT csup.email_corporativo
//           FROM colaboradores csup
//           WHERE csup.id_colaborador = COALESCE((
//             SELECT j5.id_colaborador
//             FROM jerarquia j5
//             WHERE j5.id_rol = 5
//               AND j5.lvl > COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 0)
//             ORDER BY j5.lvl
//             LIMIT 1
//           ), 0)
//           LIMIT 1
//         )
//         ELSE (
//           -- Inmediato NO es 4: email del primer 4 hacia arriba
//           SELECT csup.email_corporativo
//           FROM colaboradores csup
//           WHERE csup.id_colaborador = COALESCE((
//             SELECT j4.id_colaborador
//             FROM jerarquia j4
//             WHERE j4.lvl > 0 AND j4.id_rol = 4
//             ORDER BY j4.lvl
//             LIMIT 1
//           ), 0)
//           LIMIT 1
//         )
//       END
//   END AS email_jefe_superior

// FROM jerarquia base
// JOIN colaboradores c ON c.id_colaborador = base.id_colaborador
// JOIN usuarios u ON u.id_colaborador = base.id_colaborador
// JOIN roles r ON r.idrol = c.id_rol
// LEFT JOIN direcciones_centro_costos dcc ON c.id_ccdireccion = dcc.id_direccion_centro_costo 
// LEFT JOIN areas_centro_costos acc ON c.id_ccarea = acc.id_area_centro_costos
// WHERE base.lvl = 0;";



//ESTA CONSULTA SE MOVIO POR QUE DANIEL JUAREZ NO LE LLEGABA CORRECTAMENTE A SU JEFE DIRECTO 10-11-1015

// $sql ="WITH RECURSIVE jerarquia AS (
//   -- Ancla
//   SELECT 
//     c.id_colaborador,
//     c.id_rol,
//     c.id_puesto,
//     c.id_jefe_directo,
//     0 AS lvl
//   FROM usuarios u
//   JOIN colaboradores c ON c.id_colaborador = u.id_colaborador
//   WHERE u.id_usuario = $this->intIdUsuario
//     AND (
//           (c.id_rol IN (1, 3, 4) AND c.id_jefe_directo IS NOT NULL)
//           OR c.id_rol = 5
//         )

//   UNION ALL

//   -- Subir por jefes_directos (sin cortar a los 5)
//   SELECT
//     c_up.id_colaborador,
//     c_up.id_rol,
//     c_up.id_puesto,
//     c_up.id_jefe_directo,
//     j.lvl + 1 AS lvl
//   FROM jerarquia j
//   JOIN jefes_directos jd
//     ON jd.id_jefe_directo = j.id_jefe_directo
//   JOIN colaboradores c_up
//     ON c_up.id_colaborador = jd.id_colaborador
//   WHERE j.lvl < 20
// )
// SELECT
//   u.id_usuario,
//   base.id_colaborador,

//   -- ¿Es usuario de posventa? (SI/NO)
//   CASE 
//     WHEN EXISTS (
//       SELECT 1 
//       FROM usuarios_solicitudes_posventa AS usp
//       WHERE usp.colaborador_id = base.id_colaborador
//     ) THEN 'SI'
//     ELSE 'NO'
//   END AS usuario_posventa,

//   base.id_puesto,
//   base.id_rol,
//   r.nombre AS nombre_rol,
//   u.avatar,

//   -- Datos del colaborador
//   c.numero_colaborador,
//   c.nombre_1,
//   c.nombre_2,
//   c.nombre_fav,
//   c.apellido_paterno,
//   c.apellido_materno,
//   c.fecha_nacimiento,
//   c.email_corporativo AS email_usuario,
//   c.genero,
//   c.curp,
//   c.id_area,
//   c.id_banco,
//   c.cuenta_bancaria,
//   c.clabe_interbancaria,
//   c.tarjeta_clara,
//   c.numtarjeta_clara,
//   c.montotarjeta_clara,
//   c.id_ccdireccion,
//   c.id_ccarea,
//   dcc.nombre_direccion_centro_costo,
//   acc.numero_area_centro_costos,
//   acc.nombre_area_centro_costos,
//   r.idrol AS rol_id,

//   /* =========================
//      JEFE DIRECTO
//      ========================= */
//   CASE 
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN COALESCE((
//       -- Jefe inmediato (cualquier rol)
//       SELECT j1.id_colaborador
//       FROM jerarquia j1
//       WHERE j1.lvl > 0
//       ORDER BY j1.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 3 THEN COALESCE((
//       -- Para GERENTE: el inmediato superior tal cual (si es 4, va aquí)
//       SELECT j1.id_colaborador
//       FROM jerarquia j1
//       WHERE j1.lvl > 0
//       ORDER BY j1.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       -- Primer 3 hacia arriba (como antes)
//       SELECT j3.id_colaborador 
//       FROM jerarquia j3 
//       WHERE j3.lvl > 0 AND j3.id_rol = 3 
//       ORDER BY j3.lvl 
//       LIMIT 1
//     ), 0)
//     ELSE 0
//   END AS id_colaborador_jefe,

//   /* =========================
//      EMAIL JEFE DIRECTO
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     ELSE (
//       SELECT cdir.email_corporativo
//       FROM colaboradores cdir
//       WHERE cdir.id_colaborador = 
//         CASE 
//           WHEN base.id_rol = 4 THEN COALESCE((
//             SELECT j1.id_colaborador
//             FROM jerarquia j1
//             WHERE j1.lvl > 0
//             ORDER BY j1.lvl
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 3 THEN COALESCE((
//             -- Para GERENTE: email del inmediato superior (rol indiferente)
//             SELECT j1.id_colaborador
//             FROM jerarquia j1
//             WHERE j1.lvl > 0
//             ORDER BY j1.lvl
//             LIMIT 1
//           ), 0)
//           WHEN base.id_rol = 1 THEN COALESCE((
//             SELECT j3.id_colaborador 
//             FROM jerarquia j3 
//             WHERE j3.lvl > 0 AND j3.id_rol = 3 
//             ORDER BY j3.lvl 
//             LIMIT 1
//           ), 0)
//           ELSE 0
//         END
//       LIMIT 1
//     )
//   END AS email_jefe,

//   /* =========================
//      JEFE SUPERIOR
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN 0
//     WHEN base.id_rol = 4 THEN COALESCE((
//       -- Primer 5 con lvl >= jefe inmediato
//       SELECT j5.id_colaborador
//       FROM jerarquia j5
//       WHERE j5.id_rol = 5
//         AND j5.lvl >= COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 1)
//       ORDER BY j5.lvl
//       LIMIT 1
//     ), 0)
//     WHEN base.id_rol = 1 THEN COALESCE((
//       -- Estructura anterior: superior = primer 4 hacia arriba
//       SELECT j4.id_colaborador
//       FROM jerarquia j4
//       WHERE j4.lvl > 0 AND j4.id_rol = 4
//       ORDER BY j4.lvl
//       LIMIT 1
//     ), 0)
//     ELSE
//       -- GERENTE (rol 3) con lógica condicional:
//       CASE
//         WHEN COALESCE((
//                SELECT j1.id_rol
//                FROM jerarquia j1
//                WHERE j1.lvl > 0
//                ORDER BY j1.lvl
//                LIMIT 1
//              ), 0) = 4
//         THEN COALESCE((
//           -- Si el inmediato es 4, buscar el primer 5 por encima del nivel del inmediato
//           SELECT j5.id_colaborador
//           FROM jerarquia j5
//           WHERE j5.id_rol = 5
//             AND j5.lvl > COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 0)
//           ORDER BY j5.lvl
//           LIMIT 1
//         ), 0)
//         ELSE COALESCE((
//           -- Si el inmediato NO es 4, mantener: primer 4 hacia arriba
//           SELECT j4.id_colaborador
//           FROM jerarquia j4
//           WHERE j4.lvl > 0 AND j4.id_rol = 4
//           ORDER BY j4.lvl
//           LIMIT 1
//         ), 0)
//       END
//   END AS id_colaborador_jefe_superior,

//   /* =========================
//      EMAIL JEFE SUPERIOR
//      ========================= */
//   CASE
//     WHEN base.id_rol = 5 THEN NULL
//     WHEN base.id_rol = 4 THEN (
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j5.id_colaborador
//         FROM jerarquia j5
//         WHERE j5.id_rol = 5
//           AND j5.lvl >= COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 1)
//         ORDER BY j5.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//     WHEN base.id_rol = 1 THEN (
//       -- Email del primer 4 (estructura anterior)
//       SELECT csup.email_corporativo
//       FROM colaboradores csup
//       WHERE csup.id_colaborador = COALESCE((
//         SELECT j4.id_colaborador
//         FROM jerarquia j4
//         WHERE j4.lvl > 0 AND j4.id_rol = 4
//         ORDER BY j4.lvl
//         LIMIT 1
//       ), 0)
//       LIMIT 1
//     )
//     ELSE
//       -- GERENTE (rol 3) en espejo con la lógica de IDs:
//       CASE
//         WHEN COALESCE((
//                SELECT j1.id_rol
//                FROM jerarquia j1
//                WHERE j1.lvl > 0
//                ORDER BY j1.lvl
//                LIMIT 1
//              ), 0) = 4
//         THEN (
//           -- Inmediato es 4: email del primer 5 por encima del nivel del inmediato
//           SELECT csup.email_corporativo
//           FROM colaboradores csup
//           WHERE csup.id_colaborador = COALESCE((
//             SELECT j5.id_colaborador
//             FROM jerarquia j5
//             WHERE j5.id_rol = 5
//               AND j5.lvl > COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 0)
//             ORDER BY j5.lvl
//             LIMIT 1
//           ), 0)
//           LIMIT 1
//         )
//         ELSE (
//           -- Inmediato NO es 4: email del primer 4 hacia arriba
//           SELECT csup.email_corporativo
//           FROM colaboradores csup
//           WHERE csup.id_colaborador = COALESCE((
//             SELECT j4.id_colaborador
//             FROM jerarquia j4
//             WHERE j4.lvl > 0 AND j4.id_rol = 4
//             ORDER BY j4.lvl
//             LIMIT 1
//           ), 0)
//           LIMIT 1
//         )
//       END
//   END AS email_jefe_superior

// FROM jerarquia base
// JOIN colaboradores c ON c.id_colaborador = base.id_colaborador
// JOIN usuarios u ON u.id_colaborador = base.id_colaborador
// JOIN roles r ON r.idrol = c.id_rol
// LEFT JOIN direcciones_centro_costos dcc ON c.id_ccdireccion = dcc.id_direccion_centro_costo 
// LEFT JOIN areas_centro_costos acc ON c.id_ccarea = acc.id_area_centro_costos
// WHERE base.lvl = 0;";


$sql ="WITH RECURSIVE jerarquia AS (
  -- Ancla
  SELECT 
    c.id_colaborador,
    c.id_rol,
    c.id_puesto,
    c.id_jefe_directo,
    0 AS lvl
  FROM usuarios u
  JOIN colaboradores c ON c.id_colaborador = u.id_colaborador
  WHERE u.id_usuario = $this->intIdUsuario
    AND (
          (c.id_rol IN (1, 3, 4) AND c.id_jefe_directo IS NOT NULL)
          OR c.id_rol = 5
        )

  UNION ALL

  -- Subir por jefes_directos (sin cortar a los 5)
  SELECT
    c_up.id_colaborador,
    c_up.id_rol,
    c_up.id_puesto,
    c_up.id_jefe_directo,
    j.lvl + 1 AS lvl
  FROM jerarquia j
  JOIN jefes_directos jd
    ON jd.id_jefe_directo = j.id_jefe_directo
  JOIN colaboradores c_up
    ON c_up.id_colaborador = jd.id_colaborador
  WHERE j.lvl < 20
)
SELECT
  u.id_usuario,
  base.id_colaborador,

  -- ¿Es usuario de posventa? (SI/NO)
  CASE 
    WHEN EXISTS (
      SELECT 1 
      FROM usuarios_solicitudes_posventa AS usp
      WHERE usp.colaborador_id = base.id_colaborador
    ) THEN 'SI'
    ELSE 'NO'
  END AS usuario_posventa,

  base.id_puesto,
  base.id_rol,
  r.nombre AS nombre_rol,
  u.avatar,

  -- Datos del colaborador
  c.numero_colaborador,
  c.nombre_1,
  c.nombre_2,
  c.nombre_fav,
  c.apellido_paterno,
  c.apellido_materno,
  c.fecha_nacimiento,
  c.email_corporativo AS email_usuario,
  c.genero,
  c.curp,
  c.id_area,
  c.id_banco,
  c.cuenta_bancaria,
  c.clabe_interbancaria,
  c.tarjeta_clara,
  c.numtarjeta_clara,
  c.montotarjeta_clara,
  c.id_ccdireccion,
  c.id_ccarea,
  dcc.nombre_direccion_centro_costo,
  acc.numero_area_centro_costos,
  acc.nombre_area_centro_costos,
  r.idrol AS rol_id,

  /* =========================
     JEFE DIRECTO
     ========================= */
  CASE 
    WHEN base.id_rol = 5 THEN 0
    WHEN base.id_rol = 4 THEN COALESCE((
      -- Jefe inmediato (cualquier rol)
      SELECT j1.id_colaborador
      FROM jerarquia j1
      WHERE j1.lvl > 0
      ORDER BY j1.lvl
      LIMIT 1
    ), 0)
    WHEN base.id_rol = 3 THEN COALESCE((
      -- Para GERENTE: el inmediato superior tal cual (si es 4, va aquí)
      SELECT j1.id_colaborador
      FROM jerarquia j1
      WHERE j1.lvl > 0
      ORDER BY j1.lvl
      LIMIT 1
    ), 0)
    WHEN base.id_rol = 1 THEN COALESCE((
      -- Primer GERENTE (rol 3)
      SELECT j3.id_colaborador 
      FROM jerarquia j3 
      WHERE j3.lvl > 0 AND j3.id_rol = 3 
      ORDER BY j3.lvl 
      LIMIT 1
    ), (
      -- NUEVO: si no hay GERENTE, usar primer DIRECTOR (rol 4)
      SELECT j4.id_colaborador
      FROM jerarquia j4
      WHERE j4.lvl > 0 AND j4.id_rol = 4
      ORDER BY j4.lvl
      LIMIT 1
    ), 0)
    ELSE 0
  END AS id_colaborador_jefe,

  /* =========================
     EMAIL JEFE DIRECTO
     ========================= */
  CASE
    WHEN base.id_rol = 5 THEN NULL
    ELSE (
      SELECT cdir.email_corporativo
      FROM colaboradores cdir
      WHERE cdir.id_colaborador = 
        CASE 
          WHEN base.id_rol = 4 THEN COALESCE((
            SELECT j1.id_colaborador
            FROM jerarquia j1
            WHERE j1.lvl > 0
            ORDER BY j1.lvl
            LIMIT 1
          ), 0)
          WHEN base.id_rol = 3 THEN COALESCE((
            -- Para GERENTE: email del inmediato superior (rol indiferente)
            SELECT j1.id_colaborador
            FROM jerarquia j1
            WHERE j1.lvl > 0
            ORDER BY j1.lvl
            LIMIT 1
          ), 0)
          WHEN base.id_rol = 1 THEN COALESCE((
            -- Email del primer GERENTE (rol 3)
            SELECT j3.id_colaborador 
            FROM jerarquia j3 
            WHERE j3.lvl > 0 AND j3.id_rol = 3 
            ORDER BY j3.lvl 
            LIMIT 1
          ), (
            -- NUEVO: si no hay GERENTE, email del primer DIRECTOR (rol 4)
            SELECT j4.id_colaborador
            FROM jerarquia j4
            WHERE j4.lvl > 0 AND j4.id_rol = 4
            ORDER BY j4.lvl
            LIMIT 1
          ), 0)
          ELSE 0
        END
      LIMIT 1
    )
  END AS email_jefe,

  /* =========================
     JEFE SUPERIOR
     ========================= */
  CASE
    WHEN base.id_rol = 5 THEN 0
    WHEN base.id_rol = 4 THEN COALESCE((
      -- Primer 5 con lvl >= jefe inmediato
      SELECT j5.id_colaborador
      FROM jerarquia j5
      WHERE j5.id_rol = 5
        AND j5.lvl >= COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 1)
      ORDER BY j5.lvl
      LIMIT 1
    ), 0)
    WHEN base.id_rol = 1 THEN COALESCE((
      -- Estructura anterior: superior = primer 4 hacia arriba
      SELECT j4.id_colaborador
      FROM jerarquia j4
      WHERE j4.lvl > 0 AND j4.id_rol = 4
      ORDER BY j4.lvl
      LIMIT 1
    ), 0)
    ELSE
      -- GERENTE (rol 3) con lógica condicional:
      CASE
        WHEN COALESCE((
               SELECT j1.id_rol
               FROM jerarquia j1
               WHERE j1.lvl > 0
               ORDER BY j1.lvl
               LIMIT 1
             ), 0) = 4
        THEN COALESCE((
          -- Si el inmediato es 4, buscar el primer 5 por encima del nivel del inmediato
          SELECT j5.id_colaborador
          FROM jerarquia j5
          WHERE j5.id_rol = 5
            AND j5.lvl > COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 0)
          ORDER BY j5.lvl
          LIMIT 1
        ), 0)
        ELSE COALESCE((
          -- Si el inmediato NO es 4, mantener: primer 4 hacia arriba
          SELECT j4.id_colaborador
          FROM jerarquia j4
          WHERE j4.lvl > 0 AND j4.id_rol = 4
          ORDER BY j4.lvl
          LIMIT 1
        ), 0)
      END
  END AS id_colaborador_jefe_superior,

  /* =========================
     EMAIL JEFE SUPERIOR
     ========================= */
  CASE
    WHEN base.id_rol = 5 THEN NULL
    WHEN base.id_rol = 4 THEN (
      SELECT csup.email_corporativo
      FROM colaboradores csup
      WHERE csup.id_colaborador = COALESCE((
        SELECT j5.id_colaborador
        FROM jerarquia j5
        WHERE j5.id_rol = 5
          AND j5.lvl >= COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 1)
        ORDER BY j5.lvl
        LIMIT 1
      ), 0)
      LIMIT 1
    )
    WHEN base.id_rol = 1 THEN (
      -- Email del primer 4 (estructura anterior)
      SELECT csup.email_corporativo
      FROM colaboradores csup
      WHERE csup.id_colaborador = COALESCE((
        SELECT j4.id_colaborador
        FROM jerarquia j4
        WHERE j4.lvl > 0 AND j4.id_rol = 4
        ORDER BY j4.lvl
        LIMIT 1
      ), 0)
      LIMIT 1
    )
    ELSE
      -- GERENTE (rol 3) en espejo con la lógica de IDs:
      CASE
        WHEN COALESCE((
               SELECT j1.id_rol
               FROM jerarquia j1
               WHERE j1.lvl > 0
               ORDER BY j1.lvl
               LIMIT 1
             ), 0) = 4
        THEN (
          -- Inmediato es 4: email del primer 5 por encima del nivel del inmediato
          SELECT csup.email_corporativo
          FROM colaboradores csup
          WHERE csup.id_colaborador = COALESCE((
            SELECT j5.id_colaborador
            FROM jerarquia j5
            WHERE j5.id_rol = 5
              AND j5.lvl > COALESCE((SELECT MIN(j1.lvl) FROM jerarquia j1 WHERE j1.lvl > 0), 0)
            ORDER BY j5.lvl
            LIMIT 1
          ), 0)
          LIMIT 1
        )
        ELSE (
          -- Inmediato NO es 4: email del primer 4 hacia arriba
          SELECT csup.email_corporativo
          FROM colaboradores csup
          WHERE csup.id_colaborador = COALESCE((
            SELECT j4.id_colaborador
            FROM jerarquia j4
            WHERE j4.lvl > 0 AND j4.id_rol = 4
            ORDER BY j4.lvl
            LIMIT 1
          ), 0)
          LIMIT 1
        )
      END
  END AS email_jefe_superior

FROM jerarquia base
JOIN colaboradores c ON c.id_colaborador = base.id_colaborador
JOIN usuarios u ON u.id_colaborador = base.id_colaborador
JOIN roles r ON r.idrol = c.id_rol
LEFT JOIN direcciones_centro_costos dcc 
  ON c.id_ccdireccion = dcc.id_direccion_centro_costo 
LEFT JOIN areas_centro_costos acc 
  ON c.id_ccarea = acc.id_area_centro_costos
WHERE base.lvl = 0;";



			$request = $this->select($sql);
			$_SESSION['userData'] = $request;
			return $request;
		}


    

            public function registrarAcceso($evento, $ip, $detalle, $email)
    {
          date_default_timezone_set('America/Mexico_City'); // zona horaria MX
    $fecha = date("Y-m-d H:i:s");
        $sql = "INSERT INTO accesos_plataformaviaticos (evento, ip, detalle, fecha, email) VALUES (?,?,?,?,?)";
        $array = array($evento, $ip, $detalle, $fecha, $email);
      $request_insert = $this->insert($sql,$array);
  

        return $request_insert;





    }








	}
 ?>