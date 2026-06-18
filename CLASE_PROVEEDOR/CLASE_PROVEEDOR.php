<?php
class PROVEEDOR {
    public function Consultar_proveedor() 
    {
        $con= new CONECTAR();
        $conexion=$con->conexion();
        
        $sql = "CALL procedimiento_consultar_PROVEEDOR()";
        $resultado = $conexion->query($sql);
        
        $proveedor = [];
        while ($row = $resultado->fetch_assoc()) {
             $proveedor[] = $row;        
        }
        return $proveedor;
    }

    public function Insertar_proveedor($datos) 
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL Insertar_proveedor(?,?,?,?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("isisiis", $datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5],$datos[6]);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    public function Actualizar_proveedor($datos) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL actualizar_proveedor(?,?,?,?,?,?,?)");
        $stmt->bind_param('isisiis',$datos[0],$datos[1],$datos[2],$datos[3],$datos[4],$datos[5],$datos[6]);

        return $stmt->execute();
    }

    public function Eliminar_proveedor($id) {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $stmt = $conexion->prepare("CALL procedimiento_eliminar_prveedor(?)");
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }


    public function ConsultarProveedoroPorID($id)
    {
        $con = new CONECTAR();
        $conexion = $con->conexion();

        $sql = "CALL ConsultarProveedoroPorID(?)";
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
