<?php
// Inicializa la conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "negocio_9_10");

// Verifica la conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");

if (!empty($_POST["boton"])) {
    if (empty($_POST["txt_correo"]) || empty($_POST["txt_password"])) {
        echo '<div>LOS CAMPOS ESTÁN VACÍOS</div>';
    } else {
        $usu =$_POST["txt_correo"];
        $passw = $_POST["txt_password"];

        // Usar consulta preparada para evitar inyecciones SQL
        $stmt = $conexion->prepare("SELECT * FROM USUARIO WHERE Usuario = ? AND contraseña_usu = ?");
        $stmt->bind_param("ss", $usu, $passw);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Usuario autenticado
            header("Location: ../Centro_de_control/index.html");
            exit();
        } else {
            echo "ACCESO DENEGADO";
        }

        // Cierra la declaración
        $stmt->close();
    }
}

// Cierra la conexión
$conexion->close();
?>