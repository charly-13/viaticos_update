<?php 

	class LogoutModel extends Mysql
	{


		public function __construct()
		{
			parent::__construct();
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