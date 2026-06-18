<?php
class PAGO {
    public function Consultar_pago() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_pago()";
        $resultado = $conexion->query($sql);
        
        $pago = [];
        while ($row = $resultado->fetch_assoc()) {
             $pago[] = $row;        
        }
        return $pago;
    }

    public function Insertar_pago($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_pago(?,?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("issis", $datos[0],$datos[1],$datos[2],$datos[3],$datos[4]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_pago($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_pago(?,?,?,?,?)");
        $stmt->bind_param('issis',$datos[0],$datos[1],$datos[2],$datos[3],$datos[4]);

        return $stmt->execute();
    }

    public function Eliminar_pago($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_cliente(?)");
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    public function ConsultarPagoPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarPagoPorID(?)";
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
