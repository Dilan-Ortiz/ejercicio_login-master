<?php
require_once("db/conection.php");
$db = new Database();
$con = $db->conectar();
session_start();

if (isset($_POST["enviar"])) {
    $contrasena = $_POST["new_contrasefia"];
    $contrasena_Verify = $_POST["confirmar_con"];

    // Validación de campos vacíos
    if (empty($contrasena) || empty($contrasena_Verify)) {
        echo "<script>alert('DATOS VACÍOS');</script>";
    }
    // Validación de formato (solo letras y números)
    else if (!preg_match("/^[a-zA-Z0-9]+$/", $contrasena)) {
        echo "<script>alert('La contraseña solo puede contener letras y números.');</script>";
    }
    else {
        // Encriptar la contraseña
        $encripted = password_hash($contrasena, PASSWORD_BCRYPT, array("cost" => 12));

        // Verificar que coincidan
      if ($contrasena === $contrasena_Verify) {
    $sql = $con->prepare("UPDATE user SET contraseña = :password WHERE documento = :user");
    $sql->bindParam(":password", $encripted, PDO::PARAM_STR);
    $sql->bindParam(":user", $_SESSION['user'], PDO::PARAM_STR);
    $sql->execute();

    header("Location: destruir_contraseña.php");
    exit();
} else {
    echo "<script>alert('CONTRASEÑAS DESIGUALES');</script>";
}

    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="controller/css/style.css">
  <title>Cambiar Contraseña</title>
</head>
<body>
  <div class="login-box">
    <img src="controller/image/logo1.png" class="avatar" alt="Imagen Avatar">
    <h1>CAMBIAR CONTRASEÑA</h1>

    <form action="" method="POST" enctype="multipart/form-data" class="formulario">
      <label for="new_contrasefia">Nueva Contraseña:</label>
      <input type="password" class="datos" id="new_contrasefia" name="new_contrasefia" required>
      <span></span>

      <label for="confirmar_con">Confirmar Contraseña:</label>
      <input type="password" class="datos" id="confirmar_con" name="confirmar_con" required>
      <span></span>

      <div class="botones">
        <button type="submit" class="continuar" name="enviar">Cambiar</button>
      </div>
    </form>
  </div>
</body>
</html>