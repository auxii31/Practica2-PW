<!--Los eventos deportivos que tendrán lugar próximamente serán listados en el documento 
eventos.html, donde aparecerán todos ellos. De cada evento, al menos, se deberá indicar 
una imagen representativa del mismo (por ejemplo, una imagen de ediciones pasadas, o 
al menos, una imagen consistente con el deporte del evento), el/los nombre/s del 
organizador/es, el deporte del evento, la fecha, hora y lugar del mismo y un resumen con 
las bases del evento (número de jugadores, número de rondas, etc)-->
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
    <title>Centro Deportivo Pink</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php include "header.php"; ?>

    <main id="main-eventos">
        <section id="ProximosEventos">
            
            <h1>Proximos Eventos Deportivos</h1>
    
            <article class="evento">
                <img src="imagenes/torneo_futbol.jpg" alt="Imagen del Torneo de Fútbol" width="300">
                <h2>Torneo de Fútbol 7</h2>
                <p class="rotulo">Organiza:</p> <p>Dirección Deportiva Centro Deportivo Pink</p>
                <p class="rotulo">Deporte:</p> <p>Fútbol 7</p>
                <p class="rotulo">Fecha y Hora:</p> <p>Sábado 10 de mayo, 10:00 h</p>
                <p class="rotulo">Lugar:</p> <p>Campo Principal, Centro Deportivo Pink</p>
                <p class="rotulo">Bases del evento:</p>
                <p> 
                    Participación por equipos de 7 jugadores, 
                    formato de eliminatoria directa con rondas de 20 minutos.
                </p>
            </article>

            <article class="evento">
                <img src="imagenes/competencia_natacion.jpg" alt="Imagen Competencia de Natación" width="300">
                <h2>Competencia Interna de Natación</h2>
                <p class="rotulo">Organiza:</p> <p>Área de Natación Centro Deportivo Pink</p>
                <p class="rotulo">Deporte:</p> <p>Natación estilo libre</p>
                <p class="rotulo">Fecha y Hora:</p> <p>Domingo 18 de mayo, 9:30 h</p>
                <p class="rotulo">Lugar:</p> <p>Piscina Olímpica, Centro Deportivo Pink</p>
                <p class="rotulo">Bases del evento:</p>
                <p> 
                    Categorías por edades (infantil, juvenil y adultos), 
                    pruebas de 50m y 100m, eliminatorias + final.
                </p>
            </article>

            <article class="evento">
                <img src="imagenes/torneo_padel.jpg" alt="Imagen Torneo Padel" width="300">
                <h2>Torneo de Pádel por Parejas</h2>
                <p class="rotulo">Organiza:</p> <p>Coordinación de Raqueta Centro Deportivo Pink</p>
                <p class="rotulo">Deporte:</p> <p>Pádel</p>
                <p class="rotulo">Fecha y Hora:</p> <p>Viernes 24 de mayo, 17:00 h</p>
                <p class="rotulo">Lugar:</p> <p>Pistas 1 y 2 de Pádel, Centro Deportivo Pink</p>
                <p class="rotulo">Bases del evento:</p>
                <p> 
                    Competencia por parejas, 
                    formato liga con fase final, 
                    mínimo 3 partidos garantizados por pareja.
                </p>
            </article>

            <article class="evento">
                <img src="imagenes/evento-gimnasia-ritmica.jpg" alt="Imagen exhibición de gimnasia rítmica" width="300">
                <h2>Exhibición de Gimnasia Rítmica</h2>
                <p class="rotulo">Organiza:</p> <p>Escuela de Gimnasia Centro Deportivo Pink</p>
                <p class="rotulo">Deporte:</p> <p>Gimnasia Rítmica</p>
                <p class="rotulo">Fecha y Hora:</p> <p>Sábado 11 de mayo, 11:30 h</p>
                <p class="rotulo">Lugar:</p> <p>Gimnasio Principal, Centro Deportivo Pink</p>
                <p class="rotulo">Duración estimada:</p> <p>1 hora y media</p>
                <p class="rotulo">Bases del evento:</p>
                <p>
                    Exhibición abierta al público, 
                    participación de alumnas de todos los niveles, 
                    rutina individual y grupal.
                </p>
            </article>
            
            <article class="evento">
                <img src="imagenes/curso_alimentacion.jpg" alt="Imagen curso de alimentación saludable" width="300">
                <h2>Curso de Alimentación Saludable</h2>
                <p class="rotulo">Organiza:</p> <p>Departamento de Salud y Bienestar Centro Deportivo Pink</p>
                <p class="rotulo">Deporte:</p> <p>Bienestar / Nutrición</p>
                <p class="rotulo">Fecha y Hora:</p> <p>Miércoles 15 de mayo, 18:00 h</p>
                <p class="rotulo">Lugar:</p> <p>Sala Polivalente, Centro Deportivo Pink</p>
                <p class="rotulo">Aforo:</p> <p>40 personas</p>
                <p class="rotulo">Duración estimada:</p> <p>2 horas</p>
                <p class="rotulo">Bases del evento:</p>
                <p>
                    Curso gratuito con inscripción previa, 
                    incluye guía práctica, 
                    orientado a deportistas de todos los niveles.
                </p>
            </article>
            
            <article class="evento">
                <img src="imagenes/encuentro_yoga.jpg" alt="Imagen de un grupo practicando yoga" width="300">
                <h2>Encuentro de Yoga al Aire Libre</h2>
                <p class="rotulo">Organiza:</p> <p>Monitores de Yoga Centro Deportivo Pink</p>
                <p class="rotulo">Deporte:</p> <p>Yoga</p>
                <p class="rotulo">Fecha y Hora:</p> <p>Domingo 19 de mayo, 9:00 h</p>
                <p class="rotulo">Lugar:</p> <p>Zona verde, exterior del Centro Deportivo Pink</p>
                <p class="rotulo">Duración estimada:</p> <p>1 hora y 15 minutos</p>
                <p class="rotulo">Bases del evento:</p>
                <p>
                    Sesión grupal para todos los niveles, 
                    se recomienda traer esterilla propia,
                    asistencia libre sin inscripción.
                </p>
            </article>
    
        </section>
    </main>

    <?php include "footer.html"; ?>
    
</body>
</html>