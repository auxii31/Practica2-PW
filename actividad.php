<?php
require_once "conexion.php";

//id que nos envían al seleccionar la actividad
$id = (int)$_GET['id'];
// Obtener la actividad específica
$consultaSQL = "SELECT * FROM actividades WHERE id = :id";
$sentenciaSQL = $conexion->prepare($consultaSQL);
try{
    $sentenciaSQL->bindValue(':id', $id, PDO::PARAM_INT);
    $sentenciaSQL->execute([':id' => $id]);
    $sentenciaSQL->setFetchMode(PDO::FETCH_ASSOC);
    $actividad = $sentenciaSQL->fetch();

    if (!$actividad) {
        echo "Actividad no encontrada.";
        exit();
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error al obtener la actividad: " . $e->getMessage() . "</p>";
}

// Obtener otras actividades relacionadas por categoría (excepto la misma)
$consultaSQL = "SELECT * FROM actividades WHERE categoria = :categoria AND id != :id LIMIT 3";
$sentenciaSQL = $conexion->prepare($consultaSQL);
$sentenciaSQL->bindValue(':categoria', $actividad['categoria'], PDO::PARAM_STR);
$sentenciaSQL->bindValue(':id', $id, PDO::PARAM_INT);
$sentenciaSQL->execute();
$sentenciaSQL->setFetchMode(PDO::FETCH_ASSOC);
$relacionadas = $sentenciaSQL->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <!--viewport es la zona rectangular visible de una web-->
    <!-- name="viewport"; meta etiqueta destinada a proporcionar configuraciones del documento generales-->
    <!--content es el contenido en sí, width=device-width establece que el ancho del viewport sea igual al ancho de la pantalla del dispositivo
    initial-scale=1.0 asegura que el nivel de zoom inicial cuando se carga la página por primera vez sea nulo (por el 1.0)-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--Este título es el que aparece en las pestañas del navegador habitualmente-->
    <title>Centro Deportivo Pink Actividad</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php include "header.php"; ?>

<main id="detalle-actividad">
    <h2><?php echo htmlspecialchars($actividad['nombre']); ?></h2>
    <img src="<?php echo htmlspecialchars($actividad['imagen']); ?>" width="400">
    <p><strong>Categoría:</strong> <?php echo htmlspecialchars($actividad['categoria']); ?></p>
    <p><strong>Descripción:</strong><?php echo nl2br(htmlspecialchars($actividad['descripcion'])); ?></p>

    <?php if (!empty($relacionadas)): ?>
        <section id="relacionadas">
            <h3>Actividades Relacionadas</h3>
            <ul>
                <?php foreach ($relacionadas as $rel): ?>
                    <li>
                        <a href="actividad.php?id=<?php echo $rel['id']; ?>">
                            <img src="<?php echo htmlspecialchars($rel['imagen']); ?>" width="100">
                            <p><?php echo htmlspecialchars($rel['nombre']); ?></p>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</main>

<?php include "footer.html"; ?>

</body>
</html>
