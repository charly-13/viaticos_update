
<?php
class Masivotarjetaclara extends Controllers
{
    public function __construct()
    {
        parent::__construct();
        session_start();
        //session_regenerate_id(true);
        if (empty($_SESSION['login'])) {
            header('Location: ' . base_url() . '/login');
            die();
        }
        //getPermisos(MCATEGORIAS);
    }

    public function Masivotarjetaclara()
    {
        if (empty($_SESSION['login'])) {
            header("Location: " . base_url() . "/logout");
            exit();
        }
        $data['page_tag'] = "Masivo tarjeta clara";
        $data['page_title'] = "Masivo tarjeta clara";
        $data['page_name'] = "Masivo tarjeta clara";
        $data['page_functions_js'] = "functions_masivotarjetaclara.js";
        $this->views->getView($this, "masivotarjetaclara", $data);
    }







}


?>