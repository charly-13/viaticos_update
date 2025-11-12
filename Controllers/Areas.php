<?php
	class Areas extends Controllers{
		public function __construct()
		{
			parent::__construct();

		}




        
        		public function getSelectAreas(){
                
			//$htmlOptions = "";
			//$htmlOptionsA = '<option value="0">-- Seleccione --</option>';
			$htmlOptionsA = '';
			$arrData = $this->model->selectAreas();
			if(count($arrData) > 0 ){
				for ($i=0; $i < count($arrData); $i++) { 
					
					$htmlOptionsA .= '<option value="'.$arrData[$i]['id_area'].'">'.$arrData[$i]['nombre_area'].'</option>';
					
				}
			}
			echo $htmlOptionsA;
			die();	
		}

	}


 ?>