<?php
class DETALLE_FACTURA {
    public function Consultar_detalle_factura() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_DETALLE_FACTURA()";
        $resultado = $conexion->query($sql);
        
        $detalle_factura = [];
        while ($row = $resultado->fetch_assoc()) {
             $detalle_factura[] = $row;        
        }
        return $detalle_factura;
    }

    public function Insertar_detalle_factura($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_detalle_factura(?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("isii", $datos[0],$datos[1],$datos[2],$datos[3]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_detalle_factura($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_detalle_factura(?,?,?,?)");
        $stmt->bind_param('isii',$datos[0],$datos[1],$datos[2],$datos[3]);

        return $stmt->execute();
    }

    public function Eliminar_detalle_factura($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_detalle_factura(?)");
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    public function ConsultarDetalleFactuPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarDetalleFactuPorID(?)";
        $stmt = $conexion->prepare($sql);
        
        if ($stmt === false) {
            die('Error en la consulta: '.$conexion->error);
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $agenda = [];
        while ($row = $resultado->fetch_assoc()) {
            $cargo[] = $row;
        }

        $stmt->close();
        return $cargo;
    }
}
?>
