
<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

// Obtener todos los productos
$sql = $con->prepare("SELECT * FROM user");
$sql->execute();
$productos = $sql->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                            <tr>
                                <th>Documento</th>
                                <th>Nombres</th>
                                <th>Usuario</th>
                                <th>id_tip_user</th>
                                <th></th>
                                
                                </tr>
                                <?php
                                $sql = $con->prepare(query: "SELECT * FROM user
                                INNER JOIN id_tip_user 
                                ON user.id_tip_user = id_tip_user.id_tip_user 
                                WHERE user.documento");
                                $sql->execute();
                                $resultado1= ($sql->fetchAll(mode: PDO::FETCH_ASSOC));
                                foreach($resultado1 as $resul){
                                ?>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input  name="documento" readonly type="text" value="<?php echo $resul['documento']?>">
                            </td>
                            <td><input  name="documento" readonly type="text" value="<?php echo $resul['nombres']?>">
                            </td>
                            <td><input  name="documento" readonly type="text" value="<?php echo $resul['user']?>">
                            </td>
                            <td><input  name="documento" readonly type="text" value="<?php echo $resul['tip_user']?>">
                            </td>
                            <td> 
                                <a href="" 
                                onclick="window.open 
                                ('update.php?id=<?php echo $resul['documento'] ?>', '', 'width=500, height=500, toolbar=no'); void(null);" class="btn btn-sm btn-success">Actualizar/borrar</a>
                            </td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</body>
</html>
