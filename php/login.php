<?php
    session_start();
    include 'conexion.php';
    $db = new database();
    $conexion= $db->conectar();
    $correo= $_POST['correo'];
    $contrasena= $_POST['contrasena'];

    //verificar los datos en la base de datos
    $v_login= mysqli_query($conexion, "SELECT * FROM cliente WHERE correo='$correo' AND contrasena='$contrasena'");
    $nombre= mysqli_query($conexion, "SELECT nombre_user FROM cliente WHERE correo='$correo'");

    /*function mostrarNombre(){
        while ($consulta= mysqli_fetch_array($this->nombre)) {
            echo $consulta[1];
        }
    }*/

    if (mysqli_num_rows($v_login)>0) {
        $_SESSION['usuario']= $correo;
        echo '
            <script>
                window.location= "../index.php";
            </script>
        ';
    }else {
        echo '
            <script>
                alert("Usuario no encontrado");
                window.location= "../html/index.html";
            </script>
        ';
        exit();
        }
?>