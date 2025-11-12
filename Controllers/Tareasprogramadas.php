<?php
class Tareasprogramadas extends Controllers
{
    public function __construct()
    {
        parent::__construct();
        session_start();
    }



//     public function solicitudes_retrasadas()
// {
//     $result = $this->model->cantSolRetraso();

//     if (!empty($result['viaticos'])) {
//         foreach ($result['viaticos'] as $viatico) {

       
//             if ($viatico['faltan_comprobantes'] == 'SI' && $viatico['dias_retraso'] > 0) {

//                 $idviatico = $viatico['idviatico'];
//                 $nombreUsuario = $viatico['nombreusuario'];
//                 $emailUsuario  = $viatico['correo'];
//                 $url_recovery = base_url() . '/viaticosgenerales/comprobantes/' . $idviatico;

//                 $dataUsuario = array(
//                     'url' => $url_recovery,
//                     'nombreUsuario' => $nombreUsuario,
//                     'email'         => $emailUsuario,
//                     'asunto'        => 'Aviso: Solicitud de viáticos con retraso',
//                     'diasRetraso'   => $viatico['dias_retraso'],
//                     'codigoSolicitud' => $viatico['codigo_solicitud']
//                 );
  


//       				// $correos_copias = "carloscc_1997@outlook.com,uriel.cabello@ldrsolutions.com.mx";
//                     $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

//                     // dep($dataUsuario);

//                 // función de envío
//                 $sendEmail = sendMailLocalCron(
//                     $dataUsuario,
//                     'mail_aviso_retraso', // plantilla de correo
//                     $correos_copias
//                 );
//             }
//         }
//     }
// }


public function solicitudes_retrasadas()
{
    $result = $this->model->cantSolRetraso();

    if (!empty($result['viaticos'])) {
        foreach ($result['viaticos'] as $viatico) {

            // Enviar SOLO si: faltan comprobantes y está dentro de 1–5 días después de la fecha_regreso
            if ($viatico['faltan_comprobantes'] === 'SI' && $viatico['dentro_ventana_aviso'] === 'SI') {

                $idviatico     = (int)$viatico['idviatico'];
                $nombreUsuario = $viatico['nombreusuario'];
                $emailUsuario  = $viatico['correo'];
                $url_recovery  = base_url() . '/viaticosgenerales/comprobantes/' . $idviatico;

                $dataUsuario = [
                    'url'             => $url_recovery,
                    'nombreUsuario'   => $nombreUsuario,
                    'email'           => $emailUsuario,
                    'asunto'          => 'Aviso: Solicitud de viáticos con retraso',
                    'diasRetraso'     => (int)$viatico['dias_retraso'],
                    'codigoSolicitud' => $viatico['codigo_solicitud']
                ];

                $correos_copias = "carlos.cruz@ldrsolutions.com.mx";

                // Envío
                $sendEmail = sendMailLocalCron(
                    $dataUsuario,
                    'mail_aviso_retraso',
                    $correos_copias
                );
            }

            // (Opcional) Si quieres registrar por qué NO se envió:
            // else if ($viatico['faltan_comprobantes'] === 'SI' && $viatico['fuera_ventana_por_exceso'] === 'SI') {
            //     $this->model->logNoEnvioAviso($viatico['idviatico'], 'Fuera de ventana (>5 días)');
            // }
        }
    }
}




}
