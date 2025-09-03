<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="../../controller/css/stilo.css" >
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</head>
    <nav class="navbar bg-primary" data-bs-theme="dark">
        <div class="container-fluid" >
            <span class="navbar-text">ELIJA QUE QUIERE HACER COMO ADMINISTRADOR
            </span>
        </div>
    </nav>
    
<div class="container">
        <!-- Fila superior con dos cartas centradas -->
        <div class="row justify-content-center g-4 mb-4">
            <div class="col-12 col-md-3">
                <div class="card">
                    <img src="../../controller/image/images.png" height="200px" class="card-img-top" alt="Imagen de fondo">
                    <div class="card-body">
                        <h5 class="card-title">Card 1</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                        <a href="#" class="btn btn-primary">Go somewhere</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card">
                    <img src="../../controller/image/download.png" height="200px" class="card-img-top" alt="Logo">
                    <div class="card-body">
                        <h5 class="card-title">Card 2</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                        <a href="#" class="btn btn-primary">Go somewhere</a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    
<body>
</body>
</html>