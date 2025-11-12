<?php

class SolicitudesvhModel extends Mysql
{


	public function __construct()
	{
		parent::__construct();
	}


public function solicitudesvueloshoteles()
{
    $sql = "SELECT * FROM viaticos_vuelos_hoteles AS vg
            INNER JOIN usuarios AS us ON vg.usuarioid = us.id_usuario WHERE vg.estado_viatico = '10'";
    $request = $this->select_all($sql);
    return $request;
}











}
