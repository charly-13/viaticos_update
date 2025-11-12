<?php

class TareasprogramadasModel extends Mysql
{


	public function __construct()
	{
		parent::__construct();
	}


// 	public function cantSolRetraso()
// {
//     $sql = "SELECT 
//         vg.idviatico,
//         vg.codigo_solicitud,
//         vg.usuarioid,
//         vg.nombreusuario,
//         vg.fecha_salida,
//         vg.fecha_regreso,
//         vg.motivo,
//         vg.lugar_destino,
//         vg.fechacreacion,
//         vg.estado AS estado_viatico,
//         vg.actualizado_por AS actualizado_por_viatico,
//         vg.fechaactualizacion,
//         vg.total,
//         vg.comprobado_subtotal,
//         vg.comprobado_iva,
//         vg.comprobado_total AS total_comprobado,
//         cc.estado AS estado_centro,
//         cc.nombre AS nombre_centro,
//         us.correo
//     FROM viaticos_generales vg
//     INNER JOIN usuarios as us 
//     ON vg.usuarioid = us.id_usuario
//     LEFT JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro
//     WHERE vg.estado = 10
//       AND DATE(vg.fecha_regreso) <= CURDATE()
//     ORDER BY vg.fecha_regreso ASC;";

//     $viaticos = $this->select_all($sql);

//     $totalConRetraso = 0;

//     foreach ($viaticos as &$viatico) {
//         $idViatico = $viatico['idviatico'];

//         $sqlComprobantes = "SELECT * FROM comprobantes_viaticos_generales WHERE viaticoid = $idViatico";
//         $comprobantes = $this->select_all($sqlComprobantes);
//         $viatico['comprobantes'] = $comprobantes;

//         $sqlConceptos = "SELECT * FROM viaticos_conceptos WHERE viaticoid = $idViatico";
//         $conceptos = $this->select_all($sqlConceptos);
//         $viatico['conceptos'] = $conceptos;

//         $faltan = false;
//         foreach ($conceptos as $concepto) {
//             $solicitudDiaria = floatval($concepto['solicituddiaria']);
//             $tieneComprobante = intval($concepto['tiene_comprobante']);

//             if ($solicitudDiaria != 0.00 && $tieneComprobante != 2) {
//                 $faltan = true;
//                 break;
//             }
//         }

//         $viatico['faltan_comprobantes'] = $faltan ? 'SI' : 'NO';

//         $diasRetraso = 0;
//         if ($faltan) {
//             $fechaHoy = new DateTime();
//             $fechaRegreso = new DateTime($viatico['fecha_regreso']);

//             if ($fechaRegreso < $fechaHoy) {
//                 $intervalo = $fechaRegreso->diff($fechaHoy);
//                 $diasRetraso = $intervalo->days;
//             }

//             $totalConRetraso++;
//         }

//         $viatico['dias_retraso'] = $diasRetraso;
//     }

//     return [
//         'viaticos' => $viaticos,
//         'total_con_retraso' => $totalConRetraso
//     ];
// }




public function cantSolRetraso()
{
    $sql = "    SELECT 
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
    vg.fechacompras, -- ✅ nueva columna
    cc.estado AS estado_centro,
    cc.nombre AS nombre_centro,
    us.correo
FROM viaticos_generales vg
INNER JOIN usuarios AS us 
    ON vg.usuarioid = us.id_usuario
LEFT JOIN centros_costo cc 
    ON vg.centrocostoid = cc.idcentro
WHERE vg.estado = 10
  AND DATE(vg.fecha_regreso) <= CURDATE()
  AND DATE(vg.fechacompras) <= CURDATE()  -- ✅ condición agregada igual que la anterior
ORDER BY vg.fecha_regreso ASC;";



    $viaticos = $this->select_all($sql);

    $totalConRetraso = 0;

    // Usa TZ de MX para evitar desfases si el server está en otra zona
    $tz = new DateTimeZone('America/Mexico_City');
    $hoy = new DateTime('today', $tz);

    foreach ($viaticos as &$viatico) {
        $idViatico = (int)$viatico['idviatico'];

        // (Opcional) podrías eliminar estas 2 consultas si no se usan afuera
        $sqlComprobantes = "SELECT * FROM comprobantes_viaticos_generales WHERE viaticoid = $idViatico";
        $comprobantes = $this->select_all($sqlComprobantes);
        $viatico['comprobantes'] = $comprobantes;

        $sqlConceptos = "SELECT * FROM viaticos_conceptos WHERE viaticoid = $idViatico";
        $conceptos = $this->select_all($sqlConceptos);
        $viatico['conceptos'] = $conceptos;

        // ¿Faltan comprobantes?
        $faltan = false;
        foreach ($conceptos as $concepto) {
            $solicitudDiaria = (float)$concepto['solicituddiaria'];
            $tieneComprobante = (int)$concepto['tiene_comprobante']; // 2 = completo (según tu lógica)
            if ($solicitudDiaria != 0.00 && $tieneComprobante != 2) {
                $faltan = true;
                break;
            }
        }
        $viatico['faltan_comprobantes'] = $faltan ? 'SI' : 'NO';

        // Días de retraso (naturales)
        $diasRetraso = 0;
        if ($faltan && !empty($viatico['fecha_regreso'])) {
            $fechaRegreso = new DateTime($viatico['fecha_regreso'], $tz);
            if ($fechaRegreso < $hoy) {
                $intervalo = $fechaRegreso->diff($hoy);
                $diasRetraso = (int)$intervalo->days;
            }
        }
        $viatico['dias_retraso'] = $diasRetraso;

        // Bandera: dentro de ventana de aviso (1 a 5 días)
        $viatico['dentro_ventana_aviso'] = ($faltan && $diasRetraso > 0 && $diasRetraso <=5) ? 'SI' : 'NO';
        // Bandera: fuera por exceso (>5)
        $viatico['fuera_ventana_por_exceso'] = ($faltan && $diasRetraso >5) ? 'SI' : 'NO';

        if ($faltan && $diasRetraso > 0) {
            $totalConRetraso++;
        }
    }

    return [
        'viaticos' => $viaticos,
        'total_con_retraso' => $totalConRetraso
    ];
}











}
