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
    <main id="main-sugerencias">
        <section id="EOS">
            <article id="Experiencias">
                <h1>Experiencias</h1>
                <h2>Sergio M.</h2>
                <p>Participé en el evento de torneo de Futbol 7 y lo pasé en grande, iba solo y me aisgnaaron un equipo del que me llevé grandes amistades y buenos momentos, hasta llegamos a la final.</p>
                <h2>Lucia A.</h2>
                <p>Hace meses que no me pierdo ningún encuentro de yoga, en todos aprendo algo nuevo y nunca me canso de conocer nuevas técnicas y nuevas personas con las que compartir mi pasión.</p>
            </article>
            <article id="Opiniones">
                <h1>Opiniones</h1>
                <h2>Pedro L.</h2>
                <p>LLevo ya dos años practicando deporte en este gran centro, todo lo que tengo que decir es positivo, no solo tienen unas instalaciones impecables, si no 
                    que también tienen un gran servicio personal ayudando en todo lo que puedan para hacerte sentir mejor contigo mismo
                </p>
                <h2>Manuel O.</h2>
                <p>Me apunté hace unas semanas por consejo de un amigo y todo correcto</p>
            </article>
            <article id="Sugerencias">
                <h1>Sugerencias</h1>
                <h2>Alicia P.</h2>
                <p>Me gustaría que en el vestuario de chicas hubiese material de higiene íntima a disposición, ya sea de forma gratuita o pagando,para emergencias</p>
                <h2>Jesús M.</h2>
                <p>Algo a mejorar sin duda es la zona de pesas libres, creo que deberían tener más variedad de pesos tanto con mayor pesaje como con menor</p>
                <h2>Carmen Y.</h2>
                <p>Estaría genial que abriesen los domingo por la mañana para los que trabajamos entre semana tengamos un horario más extendido</p>
            </article>
        </section>
        <section id="Formulario">
            <h1>Formulario</h1>
            <form action="sugerencias.php" method="post">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required>

                <label for="añoiniciosocio">¿Desde qué año es socio?</label>
                <input type="number" id="añoiniciosocio" name="añoiniciosocio" required>

                <label for="tipoSugerencia">¿Qué tipo de comentario va a realizar?</label>
                <select id = "tipoSugerencia" name="tipoSugerencia" >
                    <option value = "experiencia">Experiencia</option>
                    <option value = "opinion">Opinión</option>
                    <option value = "sugerencia">Sugerencia</option>
                </select>

                <label for="comentario" name="comentario">Escribe tu comentario: </label>
                <textarea id = "comentario" rows="5" cols="80">Escribe aquí</textarea>
               
                <input type = "reset" value = "Reiniciar formulario" /> 
                <input type="submit" value = "Enviar" />
            </form>
        </section>
    </main>

    <?php include "footer.html"; ?>
    
</body>
</html>