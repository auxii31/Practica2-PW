<?php
try {
    /*Data source name, informacion para conectarnos*/
    $dsn = "mysql:host=localhost;dbname=dbauximartinez31_pw2425;charset=utf8mb4";
    /*Credenciales*/
    $usuario = "pwauximartinez31";
    $password = "24auximartinez3125";
    /*Creamos un ojeto conexion con los datos dados*/
    $conexion = new PDO($dsn, $usuario, $password);

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Conexioón fallida: " . $e->getMessage());
}
/*Probar:
$dsn = "mysql:host=localhost;dbname=dbauximartinez31_pw2425"; */
?>