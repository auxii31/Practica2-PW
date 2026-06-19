<?php
require_once "conexion.php";

// Manejo de formularios (crear, eliminar, actualizar)
if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $categoria = $_POST['categoria'];
    $imagen = $_POST['imagen'];

    $consultaSQL = "INSERT INTO actividades (nombre, descripcion, categoria, imagen) VALUES (:nombre, :descripcion, :categoria, :imagen)";
    $sentenciaSQL = $conexion->prepare($consultaSQL);            
    try {
        $sentenciaSQL->bindValue(':nombre', $nombre, PDO::PARAM_STR);
        $sentenciaSQL->bindValue(':descripcion', $descripcion, PDO::PARAM_STR);
        $sentenciaSQL->bindValue(':categoria', $categoria, PDO::PARAM_STR);
        $sentenciaSQL->bindValue(':imagen', $imagen, PDO::PARAM_STR);

        $sentenciaSQL ->execute();

        echo "<p style='color: green;'>Actividad creada correctamente.</p>";
    } catch (PDOException $e) {
            echo "<p style='color: red;'>Error al crear la actividad: " . $e->getMessage() . "</p>";
    }
}

if (isset($_POST['eliminar'])) {
    $id = $_POST['id'];

    $consultaSQL = "DELETE FROM actividades WHERE id = :id";
    $sentenciaSQL = $conexion->prepare($consultaSQL);
    try {
        $sentenciaSQL->bindValue(':id', $id, PDO::PARAM_STR);

        $sentenciaSQL ->execute();

        echo "<p style='color: green;'>Actividad eliminada correctamente.</p>";
    } catch (PDOException $e) {
            echo "<p style='color: red;'>Error al eliminar la actividad: " . $e->getMessage() . "</p>";
    }
}

if (isset($_POST['guardar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $categoria = $_POST['categoria'];
    $imagen = $_POST['imagen'];

    $consultaSQL = "UPDATE actividades SET nombre=:nombre, descripcion=:descripcion, categoria=:categoria, imagen=:imagen WHERE id=:id";
    $sentenciaSQL = $conexion->prepare($consultaSQL);
    try {
        $sentenciaSQL->bindValue(':id', $id, PDO::PARAM_INT);
        $sentenciaSQL->bindValue(':nombre', $nombre, PDO::PARAM_STR);
        $sentenciaSQL->bindValue(':descripcion', $descripcion, PDO::PARAM_STR);
        $sentenciaSQL->bindValue(':categoria', $categoria, PDO::PARAM_STR);
        $sentenciaSQL->bindValue(':imagen', $imagen, PDO::PARAM_STR);

        $sentenciaSQL ->execute();

        echo "<p style='color: green;'>Actividad editada correctamente.</p>";
    } catch (PDOException $e) {
            echo "<p style='color: red;'>Error al editar la actividad: " . $e->getMessage() . "</p>";
    }
}

// Seleccionar actividad para editar
$actividad_editar = null;
if (isset($_POST['editar'])) {
    $id = $_POST['id'];
    $consultaSQL = "SELECT * FROM actividades WHERE id = :id";
    $sentenciaSQL = $conexion->prepare($consultaSQL);
        try {
        $sentenciaSQL->bindValue(':id', $id, PDO::PARAM_STR);

        $sentenciaSQL ->execute();

        $actividad_editar = $sentenciaSQL->fetch(PDO::FETCH_ASSOC);

        echo "<p style='color: green;'>Actividad seleccionada correctamente.</p>";
    } catch (PDOException $e) {
            echo "<p style='color: red;'>Error al seleccionar la actividad: " . $e->getMessage() . "</p>";
    }
    
}

// Leer imágenes disponibles en carpeta "imagenes"
$imagenesDisponibles = [];
$rutaCarpeta = "imagenes";
if (is_dir($rutaCarpeta)) {
    if ($dh = opendir($rutaCarpeta)) {
        while (($archivo = readdir($dh)) !== false) {
            // Solo archivos que no sean el directorio actual ni el padre (. o ..)
            if ($archivo != "." && $archivo != "..") {
                    $imagenesDisponibles[] = $archivo;
            }
        }
        closedir($dh);
    }
}

// Categorías para menú lateral
$consultaSQL = "SELECT DISTINCT categoria FROM actividades ORDER BY categoria";
$sentenciaSQL = $conexion->query($consultaSQL);
$sentenciaSQL->setFetchMode(PDO::FETCH_ASSOC);
//extraigo todas las categorías y las almaceno
$categorias = $sentenciaSQL->fetchAll();

/***************************************** PAGINACION y ACTIVIDADES ****************************************/
// Cantidad de actividades por página, igual que en la general de actividades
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

// Consulta paginada para obtener actividades
$consultaSQL = "SELECT * FROM actividades LIMIT :inicio, :por_pagina";
$sentenciaSQL = $conexion->prepare($consultaSQL);
$sentenciaSQL->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$sentenciaSQL->bindValue(':por_pagina', $por_pagina, PDO::PARAM_INT);
$sentenciaSQL->execute();
$sentenciaSQL->setFetchMode(PDO::FETCH_ASSOC);
$actividades = $sentenciaSQL->fetchAll();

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
    <title>Centro Deportivo Pink Administrar Actividades</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php include "header.php"; ?>

<main id="main-admin">
    <aside id="menu-categorias">
        <h2>Categorías Actuales</h2>
        <ul>
            <?php foreach ($categorias as $cat): ?>
                <li><?php echo htmlspecialchars($cat['categoria']); ?></li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <section id="zona-principal">
        <h2><?php echo $actividad_editar ? "Editar Actividad" : "Crear Nueva Actividad"; ?></h2>
        <form method="post" class="formulario-crud" onsubmit="return validarFormulario()">
            <?php if ($actividad_editar): ?>
                <input type="hidden" name="id" value="<?php echo $actividad_editar['id']; ?>">
            <?php endif; ?>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($actividad_editar['nombre'] ?? ''); ?>"  >

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion"  ><?php echo htmlspecialchars($actividad_editar['descripcion'] ?? ''); ?></textarea>

            <label for="categoria">Categoría:</label>
            <input type="text" id="categoria" name="categoria" value="<?php echo htmlspecialchars($actividad_editar['categoria'] ?? ''); ?>"  >

            <label for="imagen">Imagen:</label>
            <select id="imagen" name="imagen"  >
                <option value="">-- Selecciona una imagen --</option>
                <?php foreach ($imagenesDisponibles as $imagen): ?>
                    <option value="<?php echo htmlspecialchars($rutaCarpeta . '/' . $imagen); ?>" 
                        <?php 
                            if (isset($actividad_editar['imagen']) && $actividad_editar['imagen'] === $rutaCarpeta . '/' . $imagen) {
                                echo "selected"; 
                            }
                        ?>>
                        <?php echo htmlspecialchars($imagen); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div id="errores" style="color: red;"></div>

            <input type="submit" name="<?php echo $actividad_editar ? 'guardar' : 'crear'; ?>" 
                value="<?php echo $actividad_editar ? 'Guardar Cambios' : 'Crear Actividad'; ?>">
        </form>

        <h2>Lista de Actividades</h2>
        <table class="tabla-actividades">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Categoría</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($actividades as $fila): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($fila['descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($fila['categoria']); ?></td>
                        <td><img src="<?php echo htmlspecialchars($fila['imagen']); ?>"  width="100"></td>
                        <td>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                                <input type="submit" name="editar" value="Editar">
                            </form>
                            <form method="post" style="display:inline;" onsubmit="return confirm('¿Seguro que quieres eliminar esta actividad?');">
                                <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                                <input type="submit" name="eliminar" value="Eliminar">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <nav id="paginacion">
            <p>
                <?php if($pagina > 1): ?>
                    <a href="?pagina=<?php echo $pagina - 1; ?>">Anterior</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                    <a href="?pagina=<?php echo $i; ?>" <?php if($i == $pagina) echo 'class="activo"'; ?>><?php echo $i; ?></a>
                <?php endfor; ?>

                <?php if($pagina < $total_paginas): ?>
                    <a href="?pagina=<?php echo $pagina + 1; ?>">Siguiente</a>
                <?php endif; ?>
            </p>
        </nav>
    </section>
</main>

<?php include "footer.html"; ?>

<script>

    function validarFormulario() {
        let errores = [];

        let nombre = document.getElementById("nombre").value.trim();
        let descripcion = document.getElementById("descripcion").value.trim();
        let categoria = document.getElementById("categoria").value.trim();
        let imagen = document.getElementById("imagen").value.trim();

        if (nombre === "") errores.push("El campo Nombre es obligatorio.");
        if (descripcion === "") errores.push("El campo Descripcion es obligatorio.");
        if (categoria === "") errores.push("El campo Categoria es obligatorio.");
        if (imagen === "") errores.push("Debes seleccionar una imagen.");


        let contenedorErrores = document.getElementById("errores");
        //limpiamos el contenedor por si hay algún mensaje anterior
        contenedorErrores.innerHTML = "";

        // Si hay errores en el array los añado al doumento cada uno en un párrafo
        if (errores.length > 0) {
            for (let i = 0; i < errores.length; i++) {
                let parrafo = document.createElement("p");
                parrafo.textContent = errores[i];
                contenedorErrores.appendChild(parrafo);
            }
            return false;
        }

        return true;
    }
</script>

</body>
</html>
