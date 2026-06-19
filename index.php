<?php
require_once "conexion.php";
$consultaSQL = "SELECT * FROM actividades";
$sentenciaSQL = $conexion->query($consultaSQL);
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
    <title>Centro Deportivo Pink Inicio</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        #carrusel-actividades {
            text-align: center;
            margin-top: 30px;
        }

        #actividad.actividad {
            display: block;
            max-width: 400px;
            margin: 0 auto;
        }

        #actividad h3 {
            font-size: 1.5em;
            margin: 10px 0;
        }

        #actividad img {
            width: 100%;
            max-width: 250px;
            height: auto;
            border-radius: 10px;
            display: block;
            margin: 0 auto;
        }

        #actividad p {
            margin: 10px 0;
        }

        .flechas {
            cursor: pointer;
            width: 120px;
            height: auto;
            margin: 10px;
        }

    </style>
</head>
<body>

<?php include "header.php"; ?>

<main id="main-index">
    <section id="Introduccion">
        <h1>Centro Deportivo Pink</h1>
        <h2>Actividades destacadas</h2>
    </section>

    <!-- Carrusel de Actividades -->
        <section id="carrusel-actividades">
        <div id="carrusel">
            <div id="actividad" class="actividad"></div>
            <!--Tuve que poner tipo button porque si no al hacer click en los botones de siguiente y anterior, se recargaba la pagina ya que le boton 
            por defecto es el submit-->
            <button type="button" class="flechas" onclick="anterior()">Anterior</button>
            <button type="button" class="flechas" onclick="siguiente()">Siguiente</button>
        </div>
        </section>

</main>

<?php include "footer.html"; ?>

<script>
    const actividades = <?php echo json_encode($actividades); ?>;
    let indice = 0;

  function mostrarActividad() {
    const actividad = actividades[indice];
    document.getElementById("actividad").innerHTML =
      "<h3>" + actividad.nombre + "</h3>" +
      "<img src='" + actividad.imagen + "'>" +
      "<p>" + actividad.descripcion + "</p>";
  }

  function siguiente() {
    indice = (indice + 1) % actividades.length;
    mostrarActividad();
  }

  function anterior() {
    indice = (indice - 1 + actividades.length) % actividades.length;
    mostrarActividad();
  }

  // Mostrar la primera actividad al cargar
  mostrarActividad();
</script>


</body>
</html>
