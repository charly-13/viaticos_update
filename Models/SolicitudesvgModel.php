<?php

class SolicitudesvgModel extends Mysql
{


	public function __construct()
	{
		parent::__construct();
	}


public function solicitudesViaticosGenerales()
{
    $sql = "SELECT * FROM viaticos_generales AS vg
            INNER JOIN usuarios AS us ON vg.usuarioid = us.id_usuario WHERE vg.estado = '10' AND vg.conciliacion = 'Conciliado'";
    $request = $this->select_all($sql);
    return $request;
}











}
