<?php
  class conectar{ 
    private $servidor="localhost";
    private $usuario="root";
    private $passawor="sofia0306";
    private $basedatos="negocio_9_10";

    public function conexion ()
    {
        $conexion=mysqli_connect($this->servidor,$this->usuario,$this->passawor,$this->basedatos);
        return $conexion;
    }
}

?> 

