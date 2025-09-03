<?php
require_once("../db/conection.php");
$db = new Database();
$con = $db->conectar();
session_start();

if (isset($_POST["inicio"])) {
   $nombre = $_POST["usuario"];
   $contra = $_POST["clave"];

   // Buscar solo por usuario
   $sql = $con->prepare("SELECT * FROM user WHERE user = :nombre");
   $sql->bindParam(":nombre", $nombre, PDO::PARAM_STR);
   $sql->execute();
   $fila = $sql->fetch();

   if ($fila && password_verify($contra, $fila['contraseña'])) {
      $_SESSION['doc_user'] = $fila['documento'];
      $_SESSION['tipo'] = $fila['id_tip_user'];

      if ($_SESSION['tipo'] == 1) {
         header("Location: ../model/admin/index.php");
         exit();
      }
      if ($_SESSION['tipo'] == 2) {
         header("Location: ../model/user/index.php");
         exit();
      }
      if ($_SESSION['tipo'] == 3) {
         header("Location: ../model/funcionario/index.php");
         exit();
      }
   } else {
      echo ('error al ingresar la contraseña');
   }
}