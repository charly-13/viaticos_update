<?php

class SolicitudespendientesevaluarModel extends Mysql
{


	public function __construct()
	{
		parent::__construct();
	}


public function solicitudesPendientesaEvaluar()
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
        cc.nombre AS nombre_centro,
        us.correo 
    FROM viaticos_generales vg
    LEFT JOIN centros_costo cc ON vg.centrocostoid = cc.idcentro
    INNER JOIN usuarios us ON vg.usuarioid = us.id_usuario
    WHERE vg.estado = 10
      AND DATE(vg.fecha_regreso) <= CURDATE()
      AND EXISTS (
        SELECT 1 
        FROM comprobantes_viaticos_generales c 
        WHERE c.viaticoid = vg.idviatico 
          AND c.estado_documento = 1
      )
    ORDER BY vg.fecha_regreso ASC";

    return $this->select_all($sql);
}














}
