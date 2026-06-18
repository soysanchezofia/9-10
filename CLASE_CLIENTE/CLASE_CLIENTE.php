<?php
class CLIENTE {
    public function Consultar_cliente() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_cliente()";
        $resultado = $conexion->query($sql);
        
        $cliente = [];
        while ($row = $resultado->fetch_assoc()) {
             $cliente[] = $row;        
        }
        return $cliente;
    }

    public function Insertar_cliente($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_cliente(?,?,?,?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("issisis",$datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5],$datos[6]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_cliente($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_cliente(?,?,?,?,?,?,?)");
        $stmt->bind_param('issisis', $datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5],$datos[6]);

        return $stmt->execute();
    }

    public function Eliminar_cliente($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_cliente(?)");
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    
    public function ConsultarClientePorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarClientePorID(?)";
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
