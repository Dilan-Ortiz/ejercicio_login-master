<?php
session_start(); //inicia la sesion y verifica los datos del usuario logueado
require_once("db/conection.php");
$db = new Database();
$con = $db->conectar();

?>
<?php
if (isset($_POST["validar"])) 
{
    $cedula= $_POST["documento"];
    $nombre= $_POST["nombres"];
    $usuario= $_POST["user"];
    $correo= $_POST["correo"];
    $clave= $_POST["contrasena"];
    $idusu= $_POST["idusu"];
    
    $sql = $con -> prepare ("SELECT * FROM user WHERE user='$usuario' OR documento='$cedula'");
    $sql -> execute();
    $fila = $sql->fetch(mode: PDO::FETCH_ASSOC);
    if($fila) {
        echo '<script>alert ("DOCUMENTO O USUARIO EXISTEN //CAMBIELOS//");</script>';
        echo '<script>window.location="index.html"</script>';
    }
    else
        if ($cedula=="" || $nombre=="" || $usuario=="" || $correo=="" ||
    $clave=="" || $idusu=="")
    {
        echo '<script>alert ("EXISTEN DATOS VACIOS");</script>';
        echo '<script>window.location="index.html"</script>';
    }
    else
        {
        $contrasena_hash = password_hash($clave, PASSWORD_DEFAULT);
        $insertSQL = $con ->prepare(query: "INSERT INTO `user` (`documento`, `nombres`, `contraseña`, `user`, `correo`, `id_tip_user`) VALUES ('$cedula', '$nombre', '$contrasena_hash', '$usuario', '$correo', '$idusu');");
        $insertSQL->execute();
        echo '<script>alert ("Registro exitoso");</script>';
        echo '<script>window.location="index.html"</script>';
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Formulario Inicio Sesion | CAEC</title>
    <link rel="stylesheet" href="controller/css/style.css">
    
</head>

<body onload="form1.usuario.focus()">
    

    <div class="login-box">
        <!--crea una caja imaginaria-->
        <img src="controller/image/logo1.png" class="avatar" alt="Avatar Image">

        <!--insertamos una imagen-->
        <h1> DE USUARIO</h1>
        <!--Inserta titulo-->
        
        <form method="POST" name="form1" id="form1" autocomplete="off">
            <!--crea formularios-->
            <input type="number" name="documento" id="documento" placeholder="Digite documento de identidad">
            <input type="text" name="nombres" id="nombres" placeholder="Digite nombres completos">
            <!-- etiqueta lo que se le muestra el usuario -->
            <input type="text" name="user" id="user" placeholder="Digite Usuario">
            <!-- etiqueta lo que se le muestra el correo -->
            <input type="email" name="correo" id="correo" placeholder="Digite su correo">
            <!-- Caja de texto donde el usuario digite texto -->
            <input type="password" name="contrasena" id="contrasena" placeholder="Ingrese Contraseña">
            <!-- caja de texto donde el usuario coloca la contraseña -->

            <select name="idusu">
                <option value="">Selecciones uno...</option>
                <?php
                $control = $con->prepare("SELECT * FROM id_tip_user");
                $control->execute();
                while ($fila = $control ->fetch(PDO::FETCH_ASSOC))
                {
                echo"<option value=" . $fila['id_tip_user'] . ">" . $fila['tip_user'] . "</option>";
                }
                ?>
            </select>

            <input type="submit" name="validar" id="validar" value="Validar">
            <!--Crear el boton-->

        </form>
    </div>
</body>

</html>