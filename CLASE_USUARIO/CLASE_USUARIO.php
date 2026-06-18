<?php
class USUARIO {
    public function Consultar_usuario() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_USUARIO()";
        $resultado = $conexion->query($sql);
        
        $usuario = [];
        while ($row = $resultado->fetch_assoc()) {
             $usuario[] = $row;        
        }
        return $usuario;
    }

    public function Insertar_usuario($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_usuario(?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $datos[0],$datos[1]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_usuario($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_usuario(?,?)");
        $stmt->bind_param('ss',$datos[0],$datos[1]);

        return $stmt->execute();
    }

    public function Eliminar_usuario($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_usuario(?)");
        $stmt->bind_param('i', $id);
         
        return $stmt->execute();
    }

    public function ConsultarUsuarioPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarUsuarioPorID(?)";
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
