
<?php
	class Inventarioposventa extends Controllers{
		public function __construct()
		{
			parent::__construct();
			session_start();
			//session_regenerate_id(true);
			if(empty($_SESSION['login']))
			{
				header('Location: '.base_url().'/login');
				die();
			}
			//getPermisos(MCATEGORIAS);
		}

		public function Inventarioposventa()
		{
			if(empty($_SESSION['login'])){
				header("Location: " . base_url() . "/logout");
            exit();
			}
			$data['page_tag'] = "Inventario de POSVENTA";
			$data['page_title'] = "Inventario  <small>Posventa general</small>";
			$data['page_name'] = "inventarioposventa";
			$data['page_functions_js'] = "functions_inventarioposventa.js";
			$this->views->getView($this,"inventarioposventa",$data);
		}


		public function getInventario()
		{
				$arrData = $this->model->selectMateriales();
				echo json_encode($arrData,JSON_UNESCAPED_UNICODE);
			
			die();
		}


	}


 ?>