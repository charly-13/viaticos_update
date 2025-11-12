<?php

class SolicitudesretrasadasModel extends Mysql
{


	public function __construct()
	{
		parent::__construct();
	}


public function solicitudesRetrasadas()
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
        cc.nombre AS nombre_centro,
        us.correo 
    FROM viaticos_generales vg
    LEFT JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro
    INNER JOIN usuarios as us ON vg.usuarioid = us.id_usuario
    WHERE vg.estado = 10
      AND DATE(vg.fecha_regreso) <= CURDATE()
    ORDER BY vg.fecha_regreso ASC;";

    $viaticos = $this->select_all($sql);
    $viaticosFiltrados = [];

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

        // Agregar solo si hay retraso o faltan comprobantes
        if ($faltan || $diasRetraso > 0) {
            $viaticosFiltrados[] = $viatico;
        }
    }

    return $viaticosFiltrados;
}











}
