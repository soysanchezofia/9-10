<?php
class ENTRADA_PRODUCTO {
    public function Consultar_entrada_producto() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_ENTRADA_PRODUCTO()";
        $resultado = $conexion->query($sql);
        
        $entrada_producto = [];
        while ($row = $resultado->fetch_assoc()) {
             $entrada_producto[] = $row;        
        }
        return $entrada_producto;
    }

    public function Insertar_entrada_producto($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_entrada_producto(?,?,?,?,?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("isiiiiis", $datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5],$datos[6],$datos[7]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_entrada_producto($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_entrada_producto(?,?,?,?,?,?,?,?)");
        $stmt->bind_param('isiiisis',$datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5],$datos[6],$datos[7]);

        return $stmt->execute();
    }

    public function Eliminar_entrada_producto($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_entrada_producto(?)");
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    public function ConsultarEntradaProPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarEntradaProPorID(?)";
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
