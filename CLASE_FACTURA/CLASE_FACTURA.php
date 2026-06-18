<?php
class FACTURA {
    public function Consultar_factura() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_FACTURA()";
        $resultado = $conexion->query($sql);
        
        $factura = [];
        while ($row = $resultado->fetch_assoc()) {
             $factura[] = $row;        
        }
        return $factura;
    }

    public function Insertar_factura($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_factura(?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("issiiiiiis", $datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5],$datos[6],$datos[7],$datos[8],$datos[9]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_factura($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_factura(?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('issiiiiiis',$datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5],$datos[6],$datos[7],$datos[8],$datos[9]);

        return $stmt->execute();
    }

    public function Eliminar_factura($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_factura(?)");
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    public function ConsultarFacturaPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarFacturaPorID(?)";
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
