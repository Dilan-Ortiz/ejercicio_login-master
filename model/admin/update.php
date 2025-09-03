<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();


$cedula = $_GET['id'];
$sql = $con -> prepare (query: "SELECT * FROM user, id_tip_user WHERE user.id_tip_user = id_tip_user.id_tip_user AND user.documento = $cedula;");
$sql -> execute();
$usua= $sql-> fetch();
?>
<?php 
if(isset($_POST['update'])){
$documento= $_POST['documento'];
$nombre= $_POST['nombre'];
$usuario= $_POST['usuario'];
$id_user= $_POST['id_user'];
$pas= $_POST['contraseña'];
$idusu= $_POST['idusu'];

$pass_actu=password_hash(password: $pas, algo: PASSWORD_DEFAULT, options: array ("contraseña"=>12));
$insertSQL = $con->prepare(query: "UPDATE user SET nombres ='$nombre', user= '$usuario',
password = '$pass_actu', id_tip_user = '$idusu' WHERE documento = $cedula ");
$insertSQL->execute();
echo '<cript>alert ("Actualizacion exitosa");</script>';
}

?>
<!DOCTYPE html>
<html lang="en">
    <script>
        function centrar(){
            iz=(screen.width-document.body.clientWidth) /2;
            de=(screen.height-document.body.clientHeight) /2;
            moveTo(iz,de);
        }
    </script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body onload="centrar();">
        <div class="justify-content-center">
                <div class=" p-2">
                    <h3 class="mb-4">Formulario</h3>
                    <form>
                        <!-- Campo de Documento -->
                        <div class="mb-3">
                            <label for="documento" class="form-label">Documento</label>
                            <input type="number" class="form-control" name="documento" id="documento" placeholder="Ingresa tu documento" required
                            value="<?php echo $usua['documento'] ?>" readonly>
                        </div>
                        <!-- Campo de Nombre -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Ingresa tu nombre" required
                            value="<?php echo $usua['nombres'] ?>">
                        </div>
                        <!-- Campo de Usuario -->
                        <div class="mb-3">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input type="text" class="form-control" name="usuario" id="usuario" placeholder="Crea un nombre de usuario" required 
                            value="<?php echo $usua['user'] ?>">
                        </div>
                        <div class="mb-3">
                            <label for="usuario" class="form-label">contraseña</label>
                            <input type="password" class="form-control" name="contraseña" id="contraseña" placeholder="Crea un nombre de usuario" required 
                            value="<?php echo $usua['contraseña'] ?>">
                        </div>
                        <!-- Campo de Tipo de Usuario -->
                        <div class="mb-3">
                            <td>tipo de usuario</td>
                            <select name="id_user" id="">
                                <option value="<?php echo ($usua['id_tip_user'])?>"><?php echo($usua['tip_user'])?></option>
                                    <?php 
                                    $control = $con ->prepare(query:"SELECT * FROM id_tip_user");
                                    $control -> execute();

                                    while ($fila = $control ->fetch(mode: PDO::FETCH_ASSOC))
                                    {
                                        echo "<option value =" .$fila['id_tip_user']. ">"
                                        .$fila['tip_user'] . "</option>";
                                    }

                                    ?>
                                
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <td><input type="submit" class="btn btn-warning" name="update" value="Actualizar"></td>
                            <td><input type="submit" class="btn btn-danger" name="delete" value=" Eliminar"></td>
                        </div>
                    </form>
                </div>
        </div>
</body>
</html>