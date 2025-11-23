<?php

    class database{
        private $hostname= "localhost";
        private $database= "proyectdb_1";
        private $username= "root";
        private $password= "";
        private $charset= "utf8";

        function conectar(){
            $conexion= mysqli_connect($this->hostname, $this->username, $this->password, $this->database);

            return $conexion;
        }

        function desconectar(){
            $out= mysqli_close();
            return $out;
        }
    }
/*if($conexion){
    echo "conectado exitosamente a la Base de Datos";
}
else{
    echo "No se ha podido conectar con la Base de Datos";
}*/
?>