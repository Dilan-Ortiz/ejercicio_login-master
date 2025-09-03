<?php
require_once("db/conection.php");
$db = new Database();
$con = $db->conectar();
session_start();

if (isset($_POST['enviar'])) {
    $codigo = $_POST['codigo'];

    if (empty($codigo)) {
        echo "<script>alert('Campo vacío');</script>";
        exit();
    }

    // Verificar si el código coincide con el de la sesión
    if (isset($_SESSION['code']) && $codigo == $_SESSION['code']) {
        header("Location: changepass.php");
        exit();
    } else {
        echo "<script>alert('Código incorrecto');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="controller/css/style.css">
  <title>Verificación de Código</title>
</head>
<body>
  <div class="login-box">
    <img src="controller/image/logo1.png" class="avatar" alt="Imagen Avatar">
    <h1 class="recuperar">Código de Verificación</h1>
    <form action="" method="POST" enctype="multipart/form-data" class="formulario">
      <label for="codigo">Código:*</label>
      <input type="text" name="codigo" class="datos" required>
      <span></span>
      <div class="botones">
        <button type="submit" name="enviar">Continuar</button>
      </div>
    </form>
  </div>
</body>
</html>