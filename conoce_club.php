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

    <main id="main-conoce">
        <h1>Conoce un poco mas la infraestructura</h1>
        <p class="especial">Tenemos muchas pistas, salas y zonas, y no te querrás perder niguna de ellas</p>
        <section id="pistas">
            <article id="pista">
                <h2>Pistas</h2>
                <h3>Pista de fútbol</h3>
                <img src="imagenes/pista_futbol.jpg" alt="Pista principal de futbol" height="300" width="auto">
                <p>
                    Esta es una de las pistas más grandes. La pista de fútbol del gimnasio es un espacio cerrado y seguro, 
                    ideal para partidos rápidos y entrenamientos. Cuenta con césped artificial de alta calidad, porterías adaptadas y 
                    señalización clara en el suelo. Está diseñada para ofrecer una experiencia dinámica, perfecta para todas las edades y niveles. 
                    Además, su tamaño compacto permite disfrutar del juego en un entorno controlado y cómodo.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_futbol7.html">Fútbol 7</a></li>
                    <li><a href="actividades/actividad_futbol11.html">Fútbol 11</a></li>
                </ul>
                <h3>Pista de fútbol de entrenamineto</h3>
                <img src="imagenes/pista_futbol_entrenamiento.jpg" alt="Pista secundaria de futbol" height="300" width="auto">
                <p>
                    La pista de fútbol de entrenamiento está especialmente diseñada para el perfeccionamiento técnico, enfocada en mejorar habilidades 
                    como el control del balón, la precisión en los pases y los regates. Es un espacio cerrado, con suelo de césped artificial y dimensiones 
                    reducidas para entrenamientos intensivos y específicos. No está destinada a partidos oficiales, sino a sesiones prácticas y ejercicios 
                    personalizados. Ideal para futbolistas de todos los niveles que buscan desarrollar su técnica en un entorno cómodo y profesional.
                </p>
                <h4>Actividad que se puede realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_futbol.html">Fútbol Entrenamiento</a></li>
                </ul>
                <h3>Pistas de padel</h3>
                <img src="imagenes/pista_padel.jpg" alt="Pistas de padel" height="300" width="auto">
                <p>
                    Contamos con dos modernas pistas de pádel, diseñadas para ofrecer la mejor experiencia tanto a jugadores principiantes como avanzados. 
                    Están completamente abiertas con una malla metálica para evitar pérdidas, y cuentan con suelo sintético de alta calidad que garantiza un 
                    excelente agarre y confort. La iluminación profesional permite jugar cómodamente en cualquier momento del día. Son el espacio ideal 
                    para entrenamientos, partidos recreativos y clases personalizadas.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_padel.html">Padel</a></li>
                </ul>
                <h3>Pistas de tenis</h3>
                <img src="imagenes/pista_tenis.jpg" alt="Pista principal de futbol" height="300" width="auto">
                <p>
                    Disponemos de dos pistas de tenis especialmente acondicionadas para distintos tipos de entrenamiento. Una está enfocada en la práctica
                    individual, ideal para perfeccionar la técnica y trabajar de forma personalizada con el entrenador. La otra está diseñada para 
                    entrenamientos en pareja, permitiendo desarrollar la coordinación y el juego en equipo. Ambas cuentan con superficie profesional, 
                    excelente iluminación y todo lo necesario para una experiencia de entrenamiento cómoda y eficiente.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_tenis.html">Tenis entrenamiento</a></li>
                    <li><a href="actividades/actividad_tenis_individual.html">Tenis individual</a></li>
                    <li><a href="actividades/actividad_tenis_pareja.html">Tenis en parejas</a></li>
                </ul>
            </article>
            <article id="interior">
                <h2>Salas y zonas interiores</h2>
                <h3>Sala de yoga</h3>
                <img src="imagenes/sala_yoga.jpg" alt="Sala de yoga" height="300" width="auto">
                <p>
                    La sala de yoga está diseñada para la práctica de disciplinas como yoga y pilates, ofreciendo un ambiente tranquilo, 
                    amplio y acogedor. Cuenta con suelo de madera, iluminación suave y temperatura regulable, creando el entorno perfecto para la 
                    concentración y el bienestar. Equipada con colchonetas, bloques, bandas y otros accesorios, se adapta fácilmente a sesiones 
                    grupales. Es el espacio ideal para conectar cuerpo y mente en un entorno relajante y armonioso.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_yoga.html">Yoga</a></li>
                    <li><a href="actividades/actividad_pilates.html">Pilates</a></li>
                </ul>
                <h3>Sala de crossfit</h3>
                <img src="imagenes/sala_crossfit.jpg" alt="Sala de crossfit" height="300" width="auto">
                <p>
                    La sala de CrossFit está completamente equipada para ofrecer entrenamientos de alta intensidad y adaptados a todos los niveles. 
                    Con un amplio espacio libre, incluye pesas, kettlebells, barras olímpicas, cuerdas para trepar, y estaciones para saltos, sprints y más.
                    El ambiente está diseñado para fomentar la motivación, con una iluminación energética y un diseño abierto que permite máxima 
                    flexibilidad en los entrenamientos. Perfecta para quienes buscan superar sus límites y mejorar fuerza, resistencia y agilidad.
                </p>
                <h4>Actividad que se puede realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_crossfit.html">Crossfit</a></li>
                </ul>
                <h3>Sala de spinning</h3>
                <img src="imagenes/sala_spinning.JPG" alt="Sala de spinning" height="300" width="auto">
                <p>
                    La sala de spinning está diseñada para ofrecer una experiencia intensa y motivadora. Equipada con bicicletas de última generación, 
                    cada sesión está pensada para desafiarte y mejorar tu resistencia cardiovascular. El espacio cuenta con una iluminación dinámica que 
                    se adapta al ritmo de la clase, creando un ambiente energizante. Con un sistema de sonido envolvente y aire acondicionado, disfrutarás 
                    de un entrenamiento cómodo y enfocado, ideal tanto para principiantes como para ciclistas más experimentados.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_spinning.html">Ciclo indor o Spinnning</a></li>
                </ul>
                <h3>Sala polivalente</h3>
                <img src="imagenes/sala_poli.jpg" alt="Sala polivalente" height="300" width="auto">
                <p>
                    La sala polivalente es un espacio versátil y acogedor, ideal para convivencias, charlas, talleres y actividades grupales. 
                    Está equipada con mesas y sillas móviles que se adaptan a diferentes configuraciones según la necesidad del evento. Cuenta con 
                    buena iluminación, ventilación y todos los recursos necesarios para garantizar comodidad y funcionalidad. Es el lugar perfecto para 
                    fomentar la interacción, el trabajo en equipo y la convivencia en un ambiente relajado y agradable.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <p>
                    Aún no hay actividades que se puedan realizar, porque esencialmente es usada para eventos o encunetros como el Curso de Alimentación Saludable
                    el Miércoles 15 de mayo
                </p>
                <h3>Sala de pesas</h3>
                <img src="imagenes/sala_pesas.jpg" alt="Sala con pesas" height="300" width="auto">
                <p>
                    La sala de pesas está especialmente diseñada para entrenamientos personales, ofreciendo un entorno privado, cómodo y 
                    totalmente equipado. Dispone de mancuernas, barras, discos, máquinas guiadas y bancos ajustables de alta calidad, ideales para 
                    trabajar fuerza, tonificación y resistencia. El espacio permite un enfoque individualizado, con la atención total del entrenador 
                    para optimizar cada sesión. Es perfecta para quienes buscan progresar de forma segura y eficiente, con un entrenamiento adaptado a 
                    sus objetivos.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <p>
                    Aún no hay actividades que se puedan realizar, porque esencialmente es usada para entrenamientos personales sin ser dirigidos
                </p>
                <h3>Ring</h3>
                <img src="imagenes/ring.jpg" alt="Ring de boxeo" height="300" width="auto">
                <p>
                    El ring de boxeo es el corazón del área de combate, diseñado para entrenamientos técnicos, tácticos y de acondicionamiento físico. 
                    Cumple con las dimensiones reglamentarias y está rodeado de cuerdas reforzadas para garantizar la seguridad durante la práctica. 
                    El espacio incluye sacos, guantes y material de protección, y está pensado tanto para sesiones individuales como para entrenamientos 
                    dirigidos. Es el lugar ideal para desarrollar fuerza, agilidad y disciplina en un entorno profesional y motivador.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_boxeo.html">Boxeo</a></li>
                </ul>
                <h3>Piscina olímpica</h3>
                <img src="imagenes/piscina_olimpica.jpg" alt="Piscina olímpica" height="300" width="auto">
                <p>
                    La piscina olímpica es un espacio de alto nivel, ideal para entrenamientos, clases y actividades acuáticas. Con sus 50 
                    metros de longitud y carriles perfectamente señalizados, cumple con las medidas oficiales para la práctica profesional de la natación. 
                    Está climatizada y equipada con sistemas de filtración avanzados, garantizando una experiencia cómoda y segura todo el año. Perfecta 
                    tanto para nadadores competitivos como para quienes buscan mejorar su técnica o mantenerse en forma en un entorno amplio y moderno
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_natacion.html">Natación</a></li>
                </ul>
            </article>
            <article id="pabellón">
                <h2>Pabellón</h2>
                <h3>Pabellón A</h3>
                <img src="imagenes/pabellon_A.jpg" alt="Pabellón zona de entrenamiento Gimnasia Ritmica" height="300" width="auto">
                <p>
                    En el pabellón A se encuentra la zona destinada a la práctica de gimnasia rítmica, un espacio amplio, luminoso y perfectamente 
                    acondicionado para el desarrollo de esta disciplina. Cuenta con suelo técnico adecuado, espejos y todo el material necesario como aros, 
                    cintas, pelotas y mazas. Es ideal para entrenamientos individuales o en grupo, enfocándose en la coordinación, la flexibilidad y la 
                    expresión corporal. Un entorno cuidado que favorece la concentración, la técnica y la elegancia en cada movimiento.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_gimnasia-ritmica.html">Gimnasia Ritmica</a></li>
                </ul>
                <h3>Pabellón B</h3>
                <img src="imagenes/pabellon_B.jpg" alt="Pabellón zona de entrenamiento Baloncesto" height="300" width="auto">
                <p>
                    El pabellón B alberga la pista de baloncesto, un espacio amplio y moderno diseñado para entrenamientos, partidos y actividades formativas. Cuenta con 
                    suelo de parqué, canastas reglamentarias ajustables y marcaje oficial, ofreciendo condiciones óptimas para la práctica del deporte. La pista está 
                    equipada con iluminación profesional y gradas para espectadores, creando un ambiente perfecto tanto para la competición como para el aprendizaje. 
                    Ideal para jugadores de todos los niveles que buscan mejorar su técnica, velocidad y trabajo en equipo.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_baloncesto.html">Baloncesto</a></li>
                </ul>
            </article>
            <article id="exterior">
                <h2>Zona exterior</h2>
                <h3>Piscina exterior</h3>
                <img src="imagenes/piscina_exterior.jpg" alt="Piscina exterior" height="300" width="auto">
                <p>
                    La piscina exterior es un espacio ideal para disfrutar del deporte y el bienestar al aire libre. Con dimensiones amplias y 
                    agua perfectamente tratada, es perfecta para natación recreativa, clases dirigidas o simplemente para relajarse. Rodeada de una cómoda 
                    zona de descanso con tumbonas y sombra, ofrece un ambiente tranquilo y agradable durante los meses más cálidos. Es el complemento 
                    perfecto para quienes buscan combinar ejercicio y desconexión en un entorno natural y cuidado.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_natacion_exterior.html">Natación exterior</a></li>
                </ul>
                <h3>Zona Verde</h3>
                <img src="imagenes/zona_verde.jpg" alt="Zona verde" height="300" width="auto">
                <p>
                    La zona verde del gimnasio es un espacio natural y sereno, ideal para actividades al aire libre como la meditación, 
                    el yoga o la relajación guiada. Rodeada de vegetación y con un ambiente tranquilo, invita a la desconexión y al equilibrio cuerpo-mente.
                    Es perfecta para sesiones grupales o individuales, aprovechando la energía del entorno y el contacto con la naturaleza. 
                    Un rincón pensado para recargar energía, respirar profundo y conectar contigo mismo.
                </p>
                <h4>Actividades que se pueden realizar</h4>
                <ul>
                    <li><a href="actividades/actividad_meditacion.html">Meditación</a></li>
                </ul>
            </article>
        </section>
        <section id="plano">
            <h2>Plano del gimnasio</h2>
            <p class="especial">Para que sea más fácil entender la distribución del gimnasio, te ofrecemos el plano del mismo</p>
            <img src="imagenes/plano.jpg" alt="Plano del gimnasio" height="300" width="auto">
        </section>
    </main>

    <?php include "footer.html"; ?>
    
</body>
</html>