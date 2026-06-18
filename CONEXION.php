<?php
  class conectar{ 
    private $servidor="localhost";
    private $usuario="root";
    private $password="";
    private $basedatos="negocio_9_10";

    public function conexion ()
    {
        $conexion=mysqli_connect($this->servidor,$this->usuario,$this->password,$this->basedatos);
        return $conexion;
    }
}

?> 

