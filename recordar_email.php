<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

require_once("db/conection.php");
$db = new Database();
$con = $db->conectar();
session_start();

if (isset($_POST['enviar'])) {
    $elEmail = $_POST['input_correo'];

    if (empty($elEmail)) {
        echo "<script>alert('El campo correo está vacío');</script>";
        die();
    }

    // Consultar si el correo existe
    $Cemail = $con->prepare("SELECT correo FROM user WHERE correo = :correo");
    $Cemail->bindParam(":correo", $elEmail);

    $Cemail->execute();
    $Cenviar = $Cemail->fetchColumn();

    // Obtener datos del usuario
    $user = $con->prepare("SELECT * FROM user WHERE correo = :correo");
    $user->bindParam(":correo", $elEmail);
    $user->execute();
    $usuario = $user->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Generar un código aleatorio
        $numero_aleatorio = rand(1000, 9999);

        $_SESSION['user'] = $usuario['documento'];
        $_SESSION['code'] = $numero_aleatorio;

        if ($Cenviar) {
            // Configuración de PHPMailer
            $mail = new PHPMailer(true);

            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'dilansantiortizm@gmail.com'; // tu correo
                $mail->Password   = 'xczhjfwwlklrbemb'; // usa contraseña de aplicación
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Recipientes
                $mail->setFrom('dilansantiortizm@gmail.com', 'Dilan');
                $mail->addAddress($Cenviar);

                // Contenido
                $mail->isHTML(true);
                $mail->Subject = 'CLASH ROYALE - Reestablecer contraseña';
                $mail->Body    = "Su código para restablecer la contraseña es el siguiente: <b>" . $_SESSION['code'] . "</b>";
                $mail->AltBody = "Su código para restablecer la contraseña es: " . $_SESSION['code'];

                $mail->send();

                header("Location: verify_code.php");
                exit();
            } catch (Exception $e) {
                echo "El mensaje no pudo ser enviado. Error: {$mail->ErrorInfo}";
            }
        }
    } else {
        echo "<script>alert('Correo no encontrado');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="controller/css/style.css">
  <title>Recuperar Contraseña</title>
</head>
<body>
  <div class="login-box">
    <img src="controller/image/logo1.png" class="avatar" alt="Logo">
    <h1>Recuperar Contraseña</h1>
    <form action="" method="POST" enctype="multipart/form-data" class="formulario">
      <label for="input_correo">Correo:</label>
      <input type="email" name="input_correo" id="input_correo" class="datos" required>
      <span></span>
      <div class="botones">
        <button type="submit" name="enviar" id="enviar">Enviar Código</button>
        <button type="button" onclick="window.location.href='index.html'" class="volver">Volver</button>
      </div>
    </form>
  </div>
</body>
</html>