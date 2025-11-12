<?php
// class Conexion{
// 	private $conect;

// 	public function __construct(){
// 		$connectionString = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
// 		try{
// 			$this->conect = new PDO($connectionString, DB_USER, DB_PASSWORD);
// 			$this->conect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// 		    //echo "conexión exitosa";
// 		}catch(PDOException $e){
// 			$this->conect = 'Error de conexión';
// 		    echo "ERROR: " . $e->getMessage();
// 		}
// 	}

// 	public function conect(){
// 		return $this->conect;
// 	}
// }


class Conexion{
	private $conect;

	public function __construct(){
		$connectionString = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;

		try{
			// 👇 ÚNICO punto importante: agregamos opciones al PDO
			$this->conect = new PDO(
				$connectionString,
				DB_USER,
				DB_PASSWORD,
				[
					PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
					PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
					PDO::ATTR_PERSISTENT         => true // intenta reutilizar la conexión
				]
			);

		}catch(PDOException $e){

			$this->conect = null;

			// Código de error específico de MySQL (como el 1226)
			$mysqlCode = isset($e->errorInfo[1]) ? (int)$e->errorInfo[1] : 0;

			// Si quieres que siempre responda como texto (no JSON), deja así:
			if ($mysqlCode === 1226) {
				// 🔹 Aquí YA NO sale el SQLSTATE feo
				die('Se ha alcanzado el límite de conexiones a la base de datos. Intenta nuevamente en unos minutos.');
			} else {
				die('Error al conectar con la base de datos. Intenta más tarde.');
			}
		}
	}

	public function conect(){
		return $this->conect;
	}
}

?>