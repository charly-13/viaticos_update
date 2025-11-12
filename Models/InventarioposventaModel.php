<?php

class InventarioposventaModel extends Mysql
{


	public function __construct()
	{
		parent::__construct();
	}



	public function selectMateriales()
{
    $sql = "SELECT 
                ip.idinventario,
                ip.fecha_asignacion,
                ip.tipo,
                ip.cliente_proyecto,

                CONCAT(col.nombre_1, ' ', col.apellido_paterno, ' ', col.apellido_materno) AS nombre_completo,
                col.email_corporativo,

                ms.cantidad,
                ms.unidad,
                ms.descripcion,
                ms.proveedor
            FROM posventa_inventario ip
            INNER JOIN colaboradores AS col 
                ON ip.colaborador_id = col.id_colaborador
            INNER JOIN materiales_solicitados AS ms 
                ON ip.material_id = ms.idmaterial
             WHERE ms.estatus != 0
            ";

    $request = $this->select_all($sql);
    return $request;
}





}
