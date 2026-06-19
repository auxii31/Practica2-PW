<?php
require_once "conexion.php";

/***************************************** PAGINACION y ACTIVIDADES ****************************************/
// Cantidad de actividades por página
$por_pagina = 9;

// Página actual, por defecto 1
$pagina = 1;
if (isset($_GET["pagina"])) {
    $pagina = $_GET["pagina"];
}

// Obtener el total de actividades
$consultaTotal = "SELECT COUNT(*) as total FROM actividades";
$sentenciaTotal = $conexion -> query($consultaTotal);
$total = $sentenciaTotal->fetchObject()->total;

// Calcular total de páginas
$total_paginas = ceil($total / $por_pagina);

// Calcular el índice inicial para LIMIT
$inicio = ($pagina - 1) * $por_pagina;

// Consulta paginada para obtener actividades ordenadas
$consultaSQL = "SELECT * FROM actividades ORDER BY nombre LIMIT :inicio, :por_pagina";
$sentenciaSQL = $conexion->prepare($consultaSQL);
$sentenciaSQL->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$sentenciaSQL->bindValue(':por_pagina', $por_pagina, PDO::PARAM_INT);
$sentenciaSQL->execute();
$sentenciaSQL->setFetchMode(PDO::FETCH_ASSOC);
$actividades_pagina = $sentenciaSQL->fetchAll();

/***************************************** CATEGORÍAS ****************************************/
// Obtener todas las categorías distintas ordenadas alfabéticamente
$consultaSQL = "SELECT DISTINCT categoria FROM actividades ORDER BY categoria";
$sentenciaSQL = $conexion->query($consultaSQL);
$sentenciaSQL->setFetchMode(PDO::FETCH_ASSOC);
$categorias = $sentenciaSQL->fetchAll();

// Hallo todas las actividades, porque solo he almacenado las de esta pagina, para el navegador

$consultaTodas = "SELECT * FROM actividades ORDER BY nombre";
$sentenciaTodas = $conexion->query($consultaTodas);
$sentenciaTodas->setFetchMode(PDO::FETCH_ASSOC);
$actividades = $sentenciaTodas->fetchAll();

$actividades_por_categoria = [];
foreach ($actividades as $act) {
    //Añado al final del array la actividad de esa categoría especifica
    $actividades_por_categoria[$act['categoria']][] = $act;
}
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
    <title>Centro Deportivo Pink Actividades</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php include "header.php"; ?>

<main id="main-actividades">
    <h1>Actividades Deportivas</h1>
    <aside>
        <nav id="menu">
            <h2>Categorías</h2>
            <ul>
                <?php foreach ($categorias as $cat): ?>
                    <li><?php echo htmlspecialchars($cat['categoria']); ?>
                        <ul>
                            <?php if (isset($actividades_por_categoria[$cat['categoria']])): ?>
                                <?php foreach ($actividades_por_categoria[$cat['categoria']] as $actividad): ?>
                                    <li>
                                        <a href="actividad.php?id=<?php echo $actividad['id']; ?>">
                                            <?php echo htmlspecialchars($actividad['nombre']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </aside>

    <section id="actividades">
        <?php foreach ($actividades_pagina as $actividad): ?>
            <article class="actividad">
        <!--Para enviar el id, pongo a la pagina a la que quiero enviar y digo que la variable id es igual 
        al valor del campo id d ela variable actividad y así es como s elo paso mediante la variable superglobal GET-->
                <a href="actividad.php?id=<?php echo $actividad['id']; ?>">
                    <img src="<?php echo htmlspecialchars($actividad['imagen']); ?>" height="300">
                    <h3><?php echo htmlspecialchars($actividad['nombre']); ?></h3>
                </a>
            </article>
        <?php endforeach; ?>

        <nav class="paginacion">
            <?php if ($pagina > 1): ?>
                <a href="?pagina=<?php echo $pagina - 1; ?>" class="paginaciona">Anterior</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                    <a href="?pagina=<?php echo $i; ?>" <?php if($i == $pagina) echo 'class="activo"'; ?>><?php echo $i; ?></a>
            <?php endfor; ?>

            <?php if ($pagina < $total_paginas): ?>
                <a href="?pagina=<?php echo $pagina + 1; ?>" class="paginacions">Siguiente</a>
            <?php endif; ?>
        </nav>
    </section>
</main>

<?php include "footer.html"; ?>

</body>
</html>
