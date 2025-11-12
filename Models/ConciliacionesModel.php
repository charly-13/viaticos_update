<?php

class ConciliacionesModel extends Mysql
{
  public $intIdUsuario;
  public $intIdviatico;
  public $strComentarios;
  public $strDocumento;
  public $strMonto;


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
  public function mostrarSolicitudes(int $idusuario, $desde, $hasta, $estado)
  {
    $this->intIdUsuario = $idusuario;

    // Filtros comunes
    $filtroFechasVG = (!empty($desde) && !empty($hasta)) ? "AND DATE(vg.fechacreacion) BETWEEN '$desde' AND '$hasta'" : "";
    $filtroFechasVH = (!empty($desde) && !empty($hasta)) ? "AND DATE(vvh.fecha_registro) BETWEEN '$desde' AND '$hasta'" : "";
    //$filtroEstadoVG = (!empty($estado) && $estado != "Todos") ? "AND vg.conciliacion = '$estado'" : "";

    // Filtro estado personalizado para vg
    if (!empty($estado)) {
      if ($estado == 'Todos') {
        $filtroEstadoVG = "AND vg.conciliacion IN ('Pendiente', 'Conciliado')";
      } else {
        $filtroEstadoVG = "AND vg.conciliacion = '$estado'";
      }
    } else {
      $filtroEstadoVG = "";
    }

        // Filtro estado personalizado para vg
    if (!empty($estado)) {
      if ($estado == 'Todos') {
        $filtroEstadoVH = "AND vvh.conciliacion IN ('Pendiente', 'Conciliado')";
      } else {
        $filtroEstadoVH = "AND vvh.conciliacion = '$estado'";
      }
    } else {
      $filtroEstadoVH = "";
    }

    // Filtro estado para VH (opcionalmente puedes aplicar misma lógica si lo necesitas)
    // $filtroEstadoVH = (!empty($estado) && $estado != "Todos") ? "AND vvh.estado = '$estado'" : "";





    // $filtroEstadoVH = (!empty($estado) && $estado != "Todos") ? "AND vvh.estado = '$estado'" : "";

    $sqlVG = "SELECT 
        vg.idviatico,
        vg.codigo_solicitud,
        vg.nombreusuario,
        vg.fecha_salida,
        vg.fecha_regreso,
        vg.motivo,
        vg.lugar_destino,
        vg.fechacreacion,
        vg.estado  AS estado_viatico,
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
        c.id_rol
      FROM viaticos_generales AS vg
      INNER JOIN usuarios AS u ON vg.usuarioid = u.id_usuario
      INNER JOIN colaboradores AS c ON u.id_colaborador = c.id_colaborador
      WHERE vg.usuarioid = $this->intIdUsuario
      AND vg.comprobado_total != '0.0'
      $filtroFechasVG
      $filtroEstadoVG
      ORDER BY vg.fechacreacion DESC";


    // Consulta vuelos + hoteles
    $sqlVH = "SELECT 
                vvh.idviatico,
                vvh.codigo_solicitud,
                vvh.motivo,
                vvh.fecha_registro,
                vvh.estado_viatico,
                vvh.usuarioid,
                vvh.tipo_solicitud,
                vvh.ambito,
                vvh.tipo_vuelo,
                vvh.usuarioid,
                vvh.total_comprobado_hoteles,
                vvh.total_comprobado_vuelos,
                vvh.conciliacion,
                us.correo
            FROM viaticos_vuelos_hoteles AS vvh
            INNER JOIN usuarios as us 
            ON vvh.usuarioid = us.id_usuario
            WHERE vvh.usuarioid = $this->intIdUsuario
            AND vvh.estado_viatico =8
            $filtroFechasVH
            $filtroEstadoVH
            ORDER BY vvh.fecha_registro DESC";

    $resultVG = $this->select_all($sqlVG);
    $resultVH = $this->select_all($sqlVH);

    $request = array(
      'viaticos_generales' => $resultVG,
      'viaticos_vuelos' => $resultVH
    );

    return $request;
  }


  public function insertReembolso(int $idviatico, $comentarios, $docruta_reembolso, $montoDevolucionCrudo)
  {
    $this->intIdviatico = $idviatico;
    $this->strComentarios = $comentarios;
    $this->strDocumento = $docruta_reembolso;
    $this->strMonto = $montoDevolucionCrudo;


    $sql = "UPDATE viaticos_generales SET  comentarios_conciliacion = ?, docruta_conciliacion = ?, total_conciliacion = ?, tipo_conciliacion = ? WHERE idviatico = $this->intIdviatico";
    $arrData = array(
      $this->strComentarios,
      $this->strDocumento,
      $this->strMonto,
      '2'
    );
    $request = $this->update($sql, $arrData);
    if ($request) {
      $request = 'ok';
    } else {
      $request = 'error';
    }

    return $request;
  }

  public function insertReembolsoSolicitante(int $idviatico, $comentarios, $docruta_reembolso, $montoDevolucionCrudo)
  {
    $this->intIdviatico = $idviatico;
    $this->strComentarios = $comentarios;
    $this->strDocumento = $docruta_reembolso;
    $this->strMonto = $montoDevolucionCrudo;


    $sql = "UPDATE viaticos_generales SET  comentarios_conciliacion = ?, docruta_conciliacion = ?, total_conciliacion = ?, tipo_conciliacion = ? WHERE idviatico = $this->intIdviatico";
    $arrData = array(
      $this->strComentarios,
      $this->strDocumento,
      $this->strMonto,
      '3'
    );
    $request = $this->update($sql, $arrData);
    if ($request) {
      $request = 'ok';
    } else {
      $request = 'error';
    }

    return $request;
  }



  public function conciliar(int $idviatico)
  {
    $this->intIdviatico = $idviatico;

    $sql = "UPDATE viaticos_generales SET conciliacion = ? WHERE idviatico = $this->intIdviatico ";
    $arrData = array('Conciliado');
    $request = $this->update($sql, $arrData);
    if ($request) {
      $request = 'ok';
    } else {
      $request = 'error';
    }

    return $request;
  }



  public function updateDevolucion(int $idviatico)
  {
    $this->intIdviatico = $idviatico;

    $sql = "UPDATE viaticos_generales SET tipo_conciliacion = ? WHERE idviatico = $this->intIdviatico ";
    $arrData = array(3);
    $request = $this->update($sql, $arrData);
    if ($request) {
      $request = 'ok';
    } else {
      $request = 'error';
    }

    return $request;
  }


    public function conciliarVuelos(int $idviatico)
  {
    $this->intIdviatico = $idviatico;

    $sql = "UPDATE viaticos_vuelos_hoteles SET conciliacion = ? WHERE idviatico = $this->intIdviatico ";
    $arrData = array('Conciliado');
    $request = $this->update($sql, $arrData);
    if ($request) {
      $request = 'ok';
    } else {
      $request = 'error';
    }

    return $request;
  }
}
