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
    <title>Centro Deportivo Pink Contacto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php include "header.php"; ?>

    <main id="main-contact">
        
        <section id="datos_desarrolladora">
            <h1>Datos desarroladora</h1>
            <p>Nombre: María Auxiliadora Martínez Gamarro</p>
            <p>DNI: 45926734N</p>
            <p>Correo: auximartinez31@correo.ugr.es</p>
            <p>Teléfono: 658 123 456</p>
            <!--El teléfono no es real, es un ejemplo-->
            <p class="direccion">Dirección: </p><address class="direccion"> C/ Periodista Daniel Saucedo Aranda, s/n, 18071, Granada </address>
            <p>Descripción: Desarrolladora web sin experiencia, con ganas de aprender.</p>
            <p>Descripción del proyecto: Este proyecto es un sitio web para el Centro Deportivo Pink, diseñado para ofrecer información sobre actividades, eventos y servicios del Centro.</p>
            <p>Herramientas utilizadas: HTML y CSS</p>
            <p>Descripción de las herramientas: HTML se utilizó para la estructura del sitio y CSS para el diseño y estilo.</p>
            <p>Fecha de entrega: 24/04/2025</p>
        </section>

        <section id="contacto">
            <h1>Contacto</h1>
            <p>Si tienes alguna pregunta o necesitas más información, no dudes en ponerte en contacto</p>
            <form action="enviar_contacto.php" method="post" id="form-contacto">

                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
            
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            
                <label>¿Por qué nos contacta?:</label>
            
                <!-- radio buttons en línea -->
                <article class="radio-linea">
                    <label for="actividades">Actividades</label>
                    <input type="radio" id="actividades" name="contacto" value="actividades" required>
            
                    <label for="eventos">Eventos</label>
                    <input type="radio" id="eventos" name="contacto" value="eventos" required>
            
                    <label for="informacion">Información</label>
                    <input type="radio" id="informacion" name="contacto" value="informacion" required>
            
                    <label for="pago">Pago</label>
                    <input type="radio" id="pago" name="contacto" value="pago" required>
            
                    <label for="otro">Otro</label>
                    <input type="radio" id="otro" name="contacto" value="otro" required checked>
                </article>
            
                <label for="mensaje">Mensaje:</label>
                <textarea id="mensaje" name="mensaje" rows="4" cols="50" required></textarea>
            
                <input type="submit" value="Enviar">
            </form>
            
        </section>
    </main>

    <?php include "footer.html"; ?>
    
</body>
</html>