<?php
    include 'conexion.php';
    $con= new database();
    $conexion= $con->conectar();

    $id= $_POST['ID'];
    $nombre= $_POST['nombre'];
    $apellido= $_POST['apellido'];
    $correo= $_POST['email'];
    $contrasena= $_POST['contrasena'];
    $telefono= $_POST['telefono'];
    $address= $_POST['direccion'];
    //encriptar contraseña
    //$contrasenna= hash('sha512', $contrasena);

    //insertar los datos del formulario a la tabla mysql
    $registro= "INSERT INTO cliente(cedula, nombre_user,apellido_user, correo, contrasena, telefono, direccion) VALUES('$id', '$nombre', '$apellido', '$correo', '$contrasena', '$telefono', '$address')";

    
    //filtro cedula y nombre repetidos
    $v_usuario= mysqli_query($conexion, "SELECT * FROM cliente WHERE cedula='$id' AND nombre_user='$nombre' ");
    //filtro correos repetidos
    $v_correo= mysqli_query($conexion, "SELECT * FROM cliente WHERE correo='$correo' ");
    if (mysqli_num_rows($v_usuario)>0) {
        echo '
            <script>
                alert("Usuario ya existente");
                window.location= "../html/index.html";
            </script>
        ';
        exit();
    }else {
        if (mysqli_num_rows($v_correo)>0) {
            echo '
                <script>
                    alert("correo ya registrado");
                    window.location= "../html/index.html";
                </script>
            ';
            exit();
        }   
    }

    //mensaje usuario registrado
    $ejecutar= mysqli_query($conexion, $registro);
    if($ejecutar){
        echo '
            <script>
                alert("usuario Registrado Exitosamente");
                window.location= "../html/index.html";
            </script>
        ';  
    }else{
        echo '
        <script>
            alert("Usuario no registrado");
            window.location= "../html/index.html";
        </script>
        ';
    }
    mysqli_close($registro);

?>