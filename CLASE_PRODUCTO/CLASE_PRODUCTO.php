<?php
class PRODUCTO {
    public function Consultar_producto() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_PRODUCTO()";
        $resultado = $conexion->query($sql);
        
        $producto = [];
        while ($row = $resultado->fetch_assoc()) {
             $producto[] = $row;        
        }
        return $producto;
    }

    public function Insertar_producto($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_producto(?,?,?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iisiis",$datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_producto($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_producto(?,?,?,?,?,?)");
        $stmt->bind_param('iisiis', $datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5]);

        return $stmt->execute();
    }

    public function Eliminar_producto($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_producto(?)");
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }


        public function ConsultarProductoPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarProductoPorID(?)";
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
