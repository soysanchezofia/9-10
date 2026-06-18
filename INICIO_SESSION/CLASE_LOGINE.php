<?php
class LOGINE {
    public function Consultar_logine() {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_consultar_usuario_empleado()");
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function Insertar_logine($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL Insertar_Usuario_Empleado(?,?)");
        $stmt->bind_param('ss',$datos[0],$datos[1]);

        return $stmt->execute();
    }

    public function Actualizar_logine($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_usuario_empleado(?,?)");
        $stmt->bind_param('ss',$datos[0],$datos[1]);

        return $stmt->execute();
    }

    public function Eliminar_logine($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_usuario_empleado(?)");
        $stmt->bind_param('s', $id);

        return $stmt->execute();
    }
    public function ConsultarLoginEmpleadoPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarLoginEmpleadoPorID(?)";
        $stmt = $conexion->prepare($sql);
        
        if ($stmt === false) {
            die('Error en la consulta: ' . $conexion->error);
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $agenda = [];
        while ($row = $resultado->fetch_assoc()) {
            $agenda[] = $row;
        }

        $stmt->close();
        return $agenda;
    }

}
?>

