<?php
class VENTA {
    public function Consultar_venta() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_VENTA()";
        $resultado = $conexion->query($sql);
        
        $venta = [];
        while ($row = $resultado->fetch_assoc()) {
             $venta[] = $row;        
        }
        return $venta;
    }

    public function Insertar_venta($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_venta(?,?,?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iiiiis", $datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_venta($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_venta(?,?,?,?,?,?)");
        $stmt->bind_param('iiiiis',$datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5]);

        return $stmt->execute();
    }

    public function Eliminar_venta($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_venta(?)");
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    public function ConsultarVentaPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarVentaPorID(?)";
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
