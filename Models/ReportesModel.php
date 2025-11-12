<?php

class ReportesModel extends Mysql
{


    public function __construct()
    {
        parent::__construct();
    }

    public function selectUsuarios()
    {
        $sql = "SELECT * FROM usuarios";
        $request = $this->select_all($sql);
        return $request;
    }

    // public function selectCentros()
    // {
    //     $sql = "SELECT * FROM centros_costo";
    //     $request = $this->select_all($sql);
    //     return $request;
    // }

        public function selectDireccionesCentros()
    {
        $sql = "SELECT * FROM direcciones_centro_costos";
        $request = $this->select_all($sql);
        return $request;
    }


    public function mdlGenerarReporte($tipo_usuario, $usuario, $tipo_costo, $centro_costo, $desde, $hasta, $concepto)
{
    $generales = [];
    $vuelos = [];
    $hoteles = [];
    $reembolsos = [];
    $tarjetas = [];
    $posventa = [];


    $usuario = ($usuario !== '' && is_numeric($usuario)) ? intval($usuario) : null;
    $centro_costo = ($centro_costo !== '' && is_numeric($centro_costo)) ? intval($centro_costo) : null;
    $desde = addslashes($desde);
    $hasta = addslashes($hasta);

    // ----------------- 1) Consulta VIÁTICOS GENERALES -----------------
    if ($concepto == 'ambos') {
        $sqlGenerales = "SELECT 
            vg.idviatico,
            vg.codigo_solicitud,
            vg.nombreusuario,
            vg.centrocostoid,
            vg.centrocostofinalid,
            vg.fecha_salida,
            vg.fecha_regreso,
            vg.motivo,
            vg.lugar_destino,
            vg.fechacreacion,
            vg.estado AS estado_viatico,
            vg.actualizado_por AS actualizado_por_viatico,
            vg.fechaactualizacion,
            vg.total,
            vg.comprobado_total as total_comprobado,
            vg.total_conciliacion,
            vg.descripcion,
            vg.usuarioid,
            vg.comentariosjefatura,
            vg.fechajefatura,
            vg.comentariosjefaturasup,
            vg.fechajefaturasup,
            vg.comentarioscompras,
            vg.fechacompras,
            vg.rutadestino,
            vg.conciliacion,
            vg.docruta_conciliacion,
            vg.tipo_conciliacion,
            u.id_colaborador,
            c.id_colaborador,
            c.nombre_1,
            c.apellido_paterno,
            c.apellido_materno,
            c.telefono_personal,
            c.email_corporativo,
            c.id_rol,
            c.biaticos_id_banco,
            c.biaticos_nombre_titular,
            c.biaticos_numero_cuenta,
            c.biaticos_clabe_interbancaria,
            banco.id_banco,
            banco.nombre_banco,
            -- ccosto.nombre as centro_costo,
            ccostofinal.nombre as centro_costo_final,

              area.id_area_centro_costos,
               area.nombre_area_centro_costos,
               dir.id_direccion_centro_costo,
               dir.nombre_direccion_centro_costo,
              CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,

              CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final



        FROM viaticos_generales AS vg 
        INNER JOIN usuarios AS u ON vg.usuarioid = u.id_usuario
        INNER JOIN colaboradores AS c ON u.id_colaborador = c.id_colaborador
        INNER JOIN bancos as banco ON c.biaticos_id_banco = banco.id_banco
        INNER JOIN centros_costo as ccosto ON vg.centrocostoid = ccosto.idcentro
        INNER JOIN centros_costo as ccostofinal ON vg.centrocostofinalid  = ccostofinal.idcentro

      LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = vg.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo

      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = vg.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo



        WHERE 1=1  AND vg.estado =8";

        if (!empty($desde) && !empty($hasta)) {
            $sqlGenerales .= " AND DATE(vg.fechacreacion) BETWEEN '$desde' AND '$hasta'";
        }
        if ($tipo_usuario != 'todos' && !empty($usuario)) {
            $sqlGenerales .= " AND vg.usuarioid = $usuario";
        }
        if ($tipo_costo != 'general' && !empty($centro_costo)) {
                    //   $sqlGenerales .= " AND vg.centrocostoid = $centro_costo";
         $idDireccion = intval($centro_costo);
        $sqlGenerales .= " AND dir.id_direccion_centro_costo = $idDireccion";
        }

        $generales = $this->select_all($sqlGenerales);

                // 🔹 Buscar facturas para cada viático general
        foreach ($generales as &$gen) {
            $idViatico = intval($gen['idviatico']);
            $sqlFacturas = "SELECT 
                    cvg.*,
                    vc.idconcepto,
                    vc.concepto,
                    vc.solicituddiaria as monto_asignado,
                    vc.subtotal as subtotal_facturas,
                    vc.dias
                FROM comprobantes_viaticos_generales AS cvg
                INNER JOIN viaticos_conceptos AS vc 
                    ON cvg.conceptoid = vc.idconcepto
                WHERE cvg.viaticoid = $idViatico";
            $gen['facturas_cargadas'] = $this->select_all($sqlFacturas);
        }
       
    }

    // ----------------- 2) Consulta VUELOS -----------------
    $sqlVuelosHoteles = "SELECT
    vvh.usuarioid, 
    vvh.idviatico,
    vvh.centrocostoid,
    vvh.idcc_area_inicial,
    vvh.codigo_solicitud,
    vvh.descripcion,
    vvh.motivo, 
    vvh.tipo_solicitud,
    vvh.ambito,
    vvh.tipo_vuelo,
    vvh.fecha_registro,
    vvh.estado_viatico,
    vvh.comentariosjefatura,
    vvh.fechajefatura,
    vvh.comentariosjefaturasup,
    vvh.fechajefaturasup,
    vvh.comentarioscompras,
    vvh.fechacompras,
    vvh.total,
    vvh.total_comprobado_hoteles,
    vvh.total_comprobado_vuelos,
    vvh.total_conciliado,
    vvh.conciliacion,
    us.id_usuario as id_usu,
    us.id_colaborador as usuario_id_colaborador,
    us.correo as correo_solicitante,
    col.id_colaborador as colaborador_id,
    col.nombre_1,
    col.apellido_paterno,
    col.apellido_materno,
    col.id_rol,
    -- cc.nombre as centro_costo,
    -- ccostofinal.nombre as centro_costo_final,

              area.id_area_centro_costos,
               area.nombre_area_centro_costos,
               dir.id_direccion_centro_costo,
               dir.nombre_direccion_centro_costo,

               CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,
               CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final




FROM viaticos_vuelos_hoteles vvh
INNER JOIN usuarios as us
    ON vvh.usuarioid = us.id_usuario
INNER JOIN colaboradores as col
    ON us.id_colaborador = col.id_colaborador

    
    INNER JOIN centros_costo as cc 
    ON vvh.centrocostoid = cc.idcentro
    INNER JOIN centros_costo as ccostofinal ON vvh.centrocostofinalid  = ccostofinal.idcentro

        LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = vvh.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo

      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = vvh.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo

    

WHERE 1=1 AND vvh.estado_viatico = '10'";

    if (!empty($desde) && !empty($hasta)) {
        $sqlVuelosHoteles .= " AND DATE(vvh.fecha_registro) BETWEEN '$desde' AND '$hasta'";
    }
    if ($tipo_usuario != 'todos' && !empty($usuario)) {
        $sqlVuelosHoteles .= " AND vvh.usuarioid = $usuario";
    }
    if ($tipo_costo != 'general' && !empty($centro_costo)) {
        // $sqlVuelosHoteles .= " AND vvh.centrocostoid = $centro_costo";
            $idDireccion = intval($centro_costo);
        $sqlVuelosHoteles .= " AND dir.id_direccion_centro_costo = $idDireccion";
    }

    $vuelosHoteles = $this->select_all($sqlVuelosHoteles);

    foreach ($vuelosHoteles as $vh) {
        if ($vh['tipo_solicitud'] === 'ambos' || $vh['tipo_solicitud'] === 'vuelo') {
            // Buscar tramos de vuelo
            // $sqlTramos = "SELECT * FROM solicitudes_tramos_vuelo WHERE solicitudid = {$vh['idviatico']}";

                    $sqlTramos = "SELECT 
                stv.idsolicitud,
                stv.solicitudid,
                stv.origen_estadoid,
                stv.origen_aeropuertoid,
                stv.destino_estadoid,
                stv.destino_aeropuertoid,
                stv.origen_paisid,
                stv.origen_paisaeropuerto,
                stv.destino_paisid,
                stv.destino_paisaeropuerto,
                stv.salida_estimada,
                stv.llegada_estimada,
                stv.desea_hotel,
                stv.monto_disponible,
                stv.id_hotel,
                stv.hotel_otro,
                stv.comentarios,
                stv.comprobante,
                stv.folio,
                stv.nombrexml,
                stv.nombrepdf,
                stv.total,
                stv.subtotal,
                stv.fecha,
                stv.rfc,
                stv.cargo_facturas,
                stv.imgpropuestauno,
                stv.imgpropuestados,
                stv.imgpropuestatres,

                ceorigen.id_estado     AS id_estado_origen,
                ceorigen.nombre        AS estado_origen,
                caorigen.id_aeropuerto AS id_aeropuerto_origen,
                caorigen.iata    AS aeropuerto_origen,

                cedestino.id_estado     AS id_estado_destino,
                cedestino.nombre        AS estado_destino,
                cadestino.id_aeropuerto AS id_aeropuerto_destino,
                cadestino.iata    AS aeropuerto_destino,

                cat_pais_origen.id      AS id_pais_origen,
                cat_pais_origen.nombre  AS pais_origen,
                cat_pais_destino.id     AS id_pais_destino,
                cat_pais_destino.nombre AS pais_destino
            FROM solicitudes_tramos_vuelo stv
            INNER JOIN cat_estados     AS ceorigen   ON stv.origen_estadoid       = ceorigen.id_estado
            INNER JOIN cat_aeropuertos AS caorigen   ON stv.origen_aeropuertoid   = caorigen.id_aeropuerto
            INNER JOIN cat_estados     AS cedestino  ON stv.destino_estadoid      = cedestino.id_estado
            INNER JOIN cat_aeropuertos AS cadestino  ON stv.destino_aeropuertoid  = cadestino.id_aeropuerto
            INNER JOIN cat_paises      AS cat_pais_origen  ON cat_pais_origen.id  = stv.origen_paisid
            INNER JOIN cat_paises      AS cat_pais_destino ON cat_pais_destino.id = stv.destino_paisid

            WHERE  solicitudid = {$vh['idviatico']}";



            $tramos = $this->select_all($sqlTramos);

            foreach ($tramos as &$tramo) {
                // Buscar facturas por tramo
                $sqlFacturas = "SELECT * FROM facturas_vuelos WHERE tramoid = {$tramo['idsolicitud']}";
                $tramo['facturas_cargadas'] = $this->select_all($sqlFacturas);
            }

            $vh['tramos_vuelo'] = $tramos;
            $vuelos[] = $vh;
        }
    }

    // ----------------- 3) Consulta HOTELES -----------------
    foreach ($vuelosHoteles as $vh) {
        if ($vh['tipo_solicitud'] === 'hotel' || $vh['tipo_solicitud'] === 'ambos') {
            $sqlHoteles = "SELECT * FROM solicitud_hoteles WHERE solicitudid = {$vh['idviatico']}";
            $hotelesRelacionados = $this->select_all($sqlHoteles);
            $vh['hoteles_relacionados'] = $hotelesRelacionados;
            $hoteles[] = $vh;
        }
    }



        $sqlReembolsosFacturas = "SELECT
    vr.usuarioid, 
    vr.idviatico,
    vr.centrocostoid,
     vr.centrocostofinalid,
    vr.codigo_solicitud,
    vr.descripcion,
    vr.motivo,
    vr.fechacreacion,
    vr.estado,
    vr.comentariosjefatura,
    vr.fechajefatura,
    vr.comentariosjefaturasup,
    vr.fechajefaturasup,
    vr.comentarioscompras,
    vr.fechacompras,
    vr.subtotal,
    vr.iva,
    vr.total,
    vr.conciliacion,
    us.id_usuario as id_usu,
    us.id_colaborador as usuario_id_colaborador,
    us.correo as correo_solicitante,
    col.id_colaborador as colaborador_id,
    col.nombre_1,
    col.apellido_paterno,
    col.apellido_materno,
    col.id_rol,

         banco.id_banco,
     banco.nombre_banco,
          col.cuenta_bancaria,
     col.clabe_interbancaria,

                  area.id_area_centro_costos,
               area.nombre_area_centro_costos,
               dir.id_direccion_centro_costo,
               dir.nombre_direccion_centro_costo,

               CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,
               CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final




FROM viaticos_reembolsos vr
INNER JOIN usuarios as us
    ON vr.usuarioid = us.id_usuario
INNER JOIN colaboradores as col
    ON us.id_colaborador = col.id_colaborador
    INNER JOIN centros_costo as cc 
    ON vr.centrocostoid = cc.idcentro
    INNER JOIN centros_costo as ccostofinal ON vr.centrocostofinalid  = ccostofinal.idcentro

            LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = vr.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo


      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = vr.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo

INNER JOIN bancos as banco ON col.id_banco = banco.id_banco

WHERE 1=1 AND vr.estado = 10";

    if (!empty($desde) && !empty($hasta)) {
        $sqlReembolsosFacturas .= " AND DATE(vr.fechacreacion) BETWEEN '$desde' AND '$hasta'";
    }
    if ($tipo_usuario != 'todos' && !empty($usuario)) {
        $sqlReembolsosFacturas .= " AND vr.usuarioid = $usuario";
    }
    if ($tipo_costo != 'general' && !empty($centro_costo)) {
        // $sqlReembolsosFacturas .= " AND vr.centrocostoid = $centro_costo";
            $idDireccion = intval($centro_costo);
        $sqlReembolsosFacturas .= " AND dir.id_direccion_centro_costo = $idDireccion";
    }

   $reembolsos = $this->select_all($sqlReembolsosFacturas);

// recorrer por referencia para modificar el arreglo original
foreach ($reembolsos as &$vh) {
    $sqlFacturas = "SELECT * 
                    FROM facturas_reembolsos 
                    WHERE idviatico = {$vh['idviatico']}";
    $facturas = $this->select_all($sqlFacturas);

    $vh['facturas_reembolsos'] = $facturas; // se agrega al arreglo
}








        $sqlSolicitudesPosventa = "SELECT
    sp.idsolicitud , 
    sp.codigo_solicitud,
    sp.idusuario,
    sp.idjefedirecto,
    sp.idjefesuperior,
    sp.idcc_area_inicial,
    sp.idcc_area_final,
    sp.lugar_compra,
    sp.fecharegistro,
    sp.motivo,
    sp.descripcion,
    sp.estado,
    sp.evaluacion_completa_at,
    sp.estatus_global,
    sp.total,
    sp.usuario_aprobo,
    sp.fecha_horajefeuno,
    sp.adjunto_facturas,
    sp.date_invoice_upload,
    sp.facturas_subtotal,
    sp.facturas_iva,
    sp.facturas_total,
    sp.usuario_aprobo_compras,

    us.id_usuario as id_usu,
    us.id_colaborador as usuario_id_colaborador,
    us.correo as correo_solicitante,
    col.id_colaborador as colaborador_id,
    col.nombre_1,
    col.apellido_paterno,
    col.apellido_materno,
    col.id_rol,

    area.id_area_centro_costos,
    area.nombre_area_centro_costos,
    dir.id_direccion_centro_costo,
    dir.nombre_direccion_centro_costo,

    CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,
    CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final




FROM solicitud_posventa sp
INNER JOIN usuarios as us
ON sp.idusuario = us.id_usuario
INNER JOIN colaboradores as col
ON us.id_colaborador = col.id_colaborador


LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = sp.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo


      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = sp.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo

WHERE 1=1 AND sp.estado = 10";

    if (!empty($desde) && !empty($hasta)) {
        $sqlSolicitudesPosventa .= " AND DATE(sp.fecharegistro) BETWEEN '$desde' AND '$hasta'";
    }
    if ($tipo_usuario != 'todos' && !empty($usuario)) {
        $sqlSolicitudesPosventa .= " AND sp.idusuario = $usuario";
    }
    if ($tipo_costo != 'general' && !empty($centro_costo)) {
        // $sqlSolicitudesPosventa .= " AND sp.centrocostoid = $centro_costo";
            $idDireccion = intval($centro_costo);
        $sqlSolicitudesPosventa .= " AND dir.id_direccion_centro_costo = $idDireccion";
    }

   $posventa = $this->select_all($sqlSolicitudesPosventa);

// recorrer por referencia para modificar el arreglo original
foreach ($posventa as &$sp) {
    $sqlFacturas = "SELECT 
                    fcp.*,
                    ms.idmaterial,
                    ms.descripcion as concepto
                FROM facturas_conceptos_posventa AS fcp
                INNER JOIN materiales_solicitados AS ms 
                    ON fcp.idmaterial = ms.idmaterial
                    WHERE fcp.idsolicitud = {$sp['idsolicitud']} ";






    $facturas = $this->select_all($sqlFacturas);

    $sp['facturas_posventa'] = $facturas; // se agrega al arreglo
}







    $sqlTarjetasClaraFacturas = "SELECT
    vr.usuarioid, 
    vr.idviatico,
    vr.centrocostoid,
    vr.centrocostofinalid,
    vr.codigo_solicitud,
    vr.descripcion,
    vr.motivo,
    vr.fechacreacion,
    vr.estado,
    vr.comentariosjefatura,
    vr.fechajefatura,
    vr.comentariosjefaturasup,
    vr.fechajefaturasup,
    vr.comentarioscompras,
    vr.fechacompras,
    vr.subtotal,
    vr.iva,
    vr.total,
    vr.conciliacion,
    us.id_usuario as id_usu,
    us.id_colaborador as usuario_id_colaborador,
    us.correo as correo_solicitante,
    col.id_colaborador as colaborador_id,
    col.nombre_1,
    col.apellido_paterno,
    col.apellido_materno,
    col.id_rol,

    vr.masivo,
    vr.fecha_compra,
    vr.aerolinea,
    vr.lugar_destino,
    vr.fecha_salida,
    vr.horario_salida,
    vr.fecha_regreso,
    vr.horario_regreso,
    vr.deducible,
    vr.observaciones,
    vr.aprobado_por,





    -- cc.nombre as centro_costo,
    -- ccostofinal.nombre as centro_costo_final,

                      area.id_area_centro_costos,
               area.nombre_area_centro_costos,
               dir.id_direccion_centro_costo,
               dir.nombre_direccion_centro_costo,

                              CONCAT(area.numero_area_centro_costos, ' - ', area.nombre_area_centro_costos) AS centro_costo,
               CONCAT(areaf.numero_area_centro_costos, ' - ', areaf.nombre_area_centro_costos) AS centro_costo_final




FROM viaticos_comprobaciones_clara vr
INNER JOIN usuarios as us
    ON vr.usuarioid = us.id_usuario
INNER JOIN colaboradores as col
    ON us.id_colaborador = col.id_colaborador
    INNER JOIN centros_costo as cc 
    ON vr.centrocostoid = cc.idcentro
     INNER JOIN centros_costo as ccostofinal ON vr.centrocostofinalid  = ccostofinal.idcentro

             LEFT JOIN areas_centro_costos AS area ON area.id_area_centro_costos = vr.idcc_area_inicial
LEFT JOIN direcciones_centro_costos AS dir ON dir.id_direccion_centro_costo = area.id_direccion_centro_costo

      LEFT JOIN areas_centro_costos AS areaf ON areaf.id_area_centro_costos = vr.idcc_area_final
LEFT JOIN direcciones_centro_costos AS dirf ON dirf.id_direccion_centro_costo = areaf.id_direccion_centro_costo



WHERE 1=1 AND vr.estado =10";

    if (!empty($desde) && !empty($hasta)) {
        $sqlTarjetasClaraFacturas .= " AND DATE(vr.fechacreacion) BETWEEN '$desde' AND '$hasta'";
    }
    if ($tipo_usuario != 'todos' && !empty($usuario)) {
        $sqlTarjetasClaraFacturas .= " AND vr.usuarioid = $usuario";
    }
    if ($tipo_costo != 'general' && !empty($centro_costo)) {
        // $sqlTarjetasClaraFacturas .= " AND vr.centrocostoid = $centro_costo";
                // $sqlTarjetasClaraFacturas .= " AND vr.centrocostoid = $centro_costo";

                     $idDireccion = intval($centro_costo);
        $sqlTarjetasClaraFacturas .= " AND dir.id_direccion_centro_costo = $idDireccion";

    }

   $tarjetas = $this->select_all($sqlTarjetasClaraFacturas);

// recorrer por referencia para modificar el arreglo original
foreach ($tarjetas as &$vh) {
    $sqlFacturasClara = "SELECT * 
                    FROM facturas_comprobaciones_clara 
                    WHERE idviatico = {$vh['idviatico']}";
    $facturasClara = $this->select_all($sqlFacturasClara);

    $vh['facturas_comprobaciones_clara'] = $facturasClara; // se agrega al arreglo
}


    return [
        'generales' => $generales,
        'vuelos' => $vuelos,
        'hoteles' => $hoteles,
        'reembolsos' => $reembolsos,
        'tarjetas' => $tarjetas,
        'posventa' => $posventa
    ];
}




    // public function mdlGenerarReporte($tipo_usuario, $usuario, $tipo_costo, $centro_costo, $desde, $hasta, $concepto)
    // {
    //     $generales = [];
    //     $vuelos = [];

    //     $usuario = ($usuario !== '' && is_numeric($usuario)) ? intval($usuario) : null;
    //     $centro_costo = ($centro_costo !== '' && is_numeric($centro_costo)) ? intval($centro_costo) : null;
    //     $desde = addslashes($desde);
    //     $hasta = addslashes($hasta);

    //     if ($concepto == 'ambos') {
    //         $sqlGenerales = "SELECT 
    //     vg.idviatico,
    //     vg.codigo_solicitud,
    //     vg.nombreusuario,
    //     vg.centrocostoid,
    //     vg.fecha_salida,
    //     vg.fecha_regreso,
    //     vg.motivo,
    //     vg.lugar_destino,
    //     vg.fechacreacion,
    //     vg.estado  AS estado_viatico,
    //     vg.actualizado_por AS actualizado_por_viatico,
    //     vg.fechaactualizacion,
    //     vg.total,
    //     vg.comprobado_total as total_comprobado,
    //     vg.total_conciliacion,
    //     vg.descripcion,
    //     vg.usuarioid,
    //     vg.comentariosjefatura,
    //     vg.fechajefatura,
    //     vg.comentariosjefaturasup,
    //     vg.fechajefaturasup,
    //     vg.comentarioscompras,
    //     vg.fechacompras,
    //     vg.rutadestino,
    //     vg.conciliacion,
    //     vg.docruta_conciliacion,
    //     vg.tipo_conciliacion,
    //     u.id_colaborador,
    //     c.id_colaborador,
    //     c.nombre_1,
    //     c.apellido_paterno,
    //     c.apellido_materno,
    //     c.telefono_personal,
    //     c.email_corporativo,
    //     c.id_rol,
    //     c.biaticos_id_banco,
    //     c.biaticos_nombre_titular,
    //     c.biaticos_numero_cuenta,
    //     c.biaticos_clabe_interbancaria,
    //     banco.id_banco,
    //     banco.nombre_banco,
    //     ccosto.nombre as centro_costo

    //     FROM viaticos_generales AS vg
    //     INNER JOIN usuarios AS u ON vg.usuarioid = u.id_usuario
    //     INNER JOIN colaboradores AS c ON u.id_colaborador = c.id_colaborador
    //     INNER JOIN bancos as banco ON c.biaticos_id_banco = banco.id_banco
    //     INNER JOIN centros_costo as ccosto ON vg.centrocostoid = ccosto.idcentro
    //     --  LEFT JOIN viaticos_conceptos AS vc ON vc.viaticoid = vg.idviatico
    //     WHERE  1=1 ";
    //         //WHERE  vg.total_comprobado != '0.0' AND 1=1 ";

    //         if (!empty($desde) && !empty($hasta)) {
    //             $sqlGenerales .= " AND DATE(vg.fechacreacion) BETWEEN '$desde' AND '$hasta'";
    //         }

    //         // Si no es "todos", aplicar filtro por usuario
    //         if ($tipo_usuario != 'todos' && !empty($usuario)) {
    //             $sqlGenerales .= " AND vg.usuarioid = $usuario";
    //         }

    //         // Si no es "general", aplicar filtro por centro de costo
    //         if ($tipo_costo != 'general' && !empty($centro_costo)) {
    //             $sqlGenerales .= " AND vg.centrocostoid = $centro_costo";
    //         }

    //         $generales = $this->select_all($sqlGenerales);

    //     }



    //     return [
    //         'generales' => $generales
    //     ];
    // }


    // public  function getVuelos($usuario, $centro_costo, $desde, $hasta) {
    //     $sql = "SELECT * FROM viaticos_vuelos_hoteles WHERE 1=1";
    //     $params = [];

    //     if (!empty($desde) && !empty($hasta)) {
    //         $sql .= " AND DATE(fecha_registro) BETWEEN ? AND ?";
    //         $params[] = $desde;
    //         $params[] = $hasta;
    //     }

    //     if (!empty($usuario)) {
    //         $sql .= " AND usuarioid = ?";
    //         $params[] = $usuario;
    //     }

    //     if (!empty($centro_costo)) {
    //         $sql .= " AND centrocostoid = ?";
    //         $params[] = $centro_costo;
    //     }

    //     return $this->select_all($sql, $params);
    // }

    // public  function getGenerales($usuario, $centro_costo, $desde, $hasta) {
    //     $sql = "SELECT * FROM  viaticos_generales WHERE 1=1";
    //     $params = [];

    //     if (!empty($desde) && !empty($hasta)) {
    //         $sql .= " AND DATE(fechacreacion) BETWEEN ? AND ?";
    //         $params[] = $desde;
    //         $params[] = $hasta;
    //     }

    //     if (!empty($usuario)) {
    //         $sql .= " AND usuarioid = ?";
    //         $params[] = $usuario;
    //     }

    //     if (!empty($centro_costo)) {
    //         $sql .= " AND centrocostoid = ?";
    //         $params[] = $centro_costo;
    //     }

    //     return $this->select_all($sql, $params);
    // }



    public function selectGastoMesvGenerales(int $anio, int $mes)
    {
        $totalGeneralesMes = 0;
        $totalVHotelMes = 0;
        $arrGeneralesDias = array();
        $arrVHotelDias = array();

        $dias = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);

        for ($n_dia = 1; $n_dia <= $dias; $n_dia++) {
            $date = date_create("{$anio}-{$mes}-{$n_dia}");
            $fechaVenta = date_format($date, "Y-m-d");

            // --- Viáticos Generales ---
            $sqlGenerales = "SELECT 
                            DAY(fechacreacion) AS dia, 
                            COUNT(idviatico) AS cantidad, 
                            SUM(total) AS total 
                        FROM viaticos_generales 
                        WHERE DATE(fechacreacion) = '$fechaVenta' 
                          AND conciliacion = 'Conciliado'";

            $ventaGeneralesDia = $this->select($sqlGenerales);
            $ventaGeneralesDia['dia'] = $n_dia;
            $ventaGeneralesDia['total'] = $ventaGeneralesDia['total'] == "" ? 0 : $ventaGeneralesDia['total'];
            $totalGeneralesMes += $ventaGeneralesDia['total'];
            array_push($arrGeneralesDias, $ventaGeneralesDia);

            // --- Viáticos Vuelos + Hoteles ---
            $sqlVHotel = "SELECT 
                        DAY(fecha_registro) AS dia, 
                        COUNT(idviatico) AS cantidad, 
                        SUM(total_comprobado_hoteles + total_comprobado_vuelos) AS total 
                    FROM viaticos_vuelos_hoteles 
                    WHERE DATE(fecha_registro) = '$fechaVenta' 
                      AND conciliacion = 'Conciliado'";

            $ventaVHotelDia = $this->select($sqlVHotel);
            $ventaVHotelDia['dia'] = $n_dia;
            $ventaVHotelDia['total'] = $ventaVHotelDia['total'] == "" ? 0 : $ventaVHotelDia['total'];
            $totalVHotelMes += $ventaVHotelDia['total'];
            array_push($arrVHotelDias, $ventaVHotelDia);
        }

        $meses = Meses();
        return array(
            'anio' => $anio,
            'mes' => $meses[intval($mes - 1)],
            'total_generales' => $totalGeneralesMes,
            'total_vhotel' => $totalVHotelMes,
            'generales' => $arrGeneralesDias,
            'vhotel' => $arrVHotelDias
        );
    }


    // 		public function selectGastoMesvVuelosHotel(int $anio, int $mes){


    // 	$totalVentasMes = 0;
    // 	$arrVentaDias = array();
    // 	$dias = cal_days_in_month(CAL_GREGORIAN,$mes, $anio);
    // 	$n_dia = 1;
    // 	for ($i=0; $i < $dias ; $i++) { 
    // 		$date = date_create($anio."-".$mes."-".$n_dia);
    // 		$fechaVenta = date_format($date,"Y-m-d");
    // 	$sql = "SELECT 
    //     DAY(fecha_registro) AS dia, 
    //     COUNT(idviatico) AS cantidad, 
    //     SUM(total_comprobado_hoteles + total_comprobado_vuelos) AS total
    // FROM viaticos_vuelos_hoteles 
    // WHERE DATE(fecha_registro) = '$fechaVenta' 
    //   AND conciliacion = 'Conciliado'";
    // 		$ventaDia = $this->select($sql);
    // 		$ventaDia['dia'] = $n_dia;
    // 		$ventaDia['total'] = $ventaDia['total'] == "" ? 0 : $ventaDia['total'];
    // 		$totalVentasMes += $ventaDia['total'];
    // 		array_push($arrVentaDias, $ventaDia);
    // 		$n_dia++;
    // 	}
    // 	$meses = Meses();
    // 	$arrData = array('anio' => $anio, 'mes' => $meses[intval($mes-1)], 'total' => $totalVentasMes,'vhotel' => $arrVentaDias );
    // 	return $arrData;
    // }






}
