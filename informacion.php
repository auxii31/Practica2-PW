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

    <main id="main-info">
       <h1>Informacion</h1>

       <h2>Precios</h2>

       <table summary="Precios de Inscripción" >
        <caption>Precios de Inscripción</caption>
        <thead>
            <tr>
                <th>Duración</th>
                <th>Precio</th>
                <th>Descuento</th>
                <th>Precio Final</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1 mes</td>
                <td>50€</td>
                <td>0%</td>
                <td>50€</td>
            </tr>
            <tr>
                <td>3 meses</td>
                <td>150€</td>
                <td>10%</td>
                <td>135€</td>
            </tr>
            <tr>
                <td>6 meses</td>
                <td>300€</td>
                <td>20%</td>
                <td>240€</td>
            </tr>
            <tr>
                <td>12 meses</td>
                <td>600€</td>
                <td>30%</td>
                <td>420€</td>
            </tr>
        </tbody>
        </table>


        <p>Además, si tan solo quieres probar cómo sería un día en nuestro gimnasio, te damos la opción de pagar entradas individuales</p>
        <table summary="Precios de Entradas" >
            <caption>Precios de Entradas</caption>
            <thead>
                <tr>
                    <th>Tipo de Entrada</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Diaria</td>
                    <td>3€</td>
                </tr>
                <tr>
                    <td>Fin de semana</td>
                    <td>10€</td>
                </tr>
                <tr>
                    <td>Semanal</td>
                    <td>18€</td>
                </tr>
            </tbody>
        </table>

        <h2>Horarios</h2>
        <table summary="Horario de Pistas" >
            <caption>Horario Pistas</caption>
            <thead>
                <tr>
                    <th></th>
                    <th>Lunes</th>
                    <th>Martes</th>
                    <th>Miercoles</th>
                    <th>Jueves</th>
                    <th>Viernes</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>15:30-16:30</th> 
                    <td rowspan="4">Pistas de Padel</td> 
                    <td rowspan="2">Pistas de Tenis</td>
                    <td rowspan="2">Pistas de Fútbol 2</td>
                    <td rowspan="2">Pistas de Tenis</td>
                    <td rowspan="4">Pabellón</td>
                </tr>
                <tr>
                    <th>16:30-17:30</th>
                    <!--Una vez que he hecho un rowspan, no tengo que poner esta fila, pues no queremos que se duplique-->
                </tr>
                <tr>
                    <th>17:30-18:30</th>
                    <td rowspan="2">Pistas de Fútbol </td>
                    <td rowspan="2">Pistas de Tenis</td>
                    <td rowspan="2">Piscina exterior</td>
                </tr>
                <tr>
                    <th>18:30-19:30</th>
                </tr>
            </tbody>
        </table>

        <h2>Calendarios</h2>
        <table summary="Calendarios Apertura por colores">
            <caption>Calendarios Apertura</caption>
            <thead>
            <tr>
                <th colspan="7">Marzo</th>
                <th colspan="7">Abril</th>
                <th colspan="7">Mayo</th>
                <th colspan="7">Junio</th>
            </tr>
            <tr id="color-dist">
                <!--Días de la semana para cada mes -->
                <th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th>
                <th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th>
                <th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th>
                <th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th>
            </tr>
            </thead>
            <tbody>
            <!--Semanas 1 de los cuatro meses-->
            <tr>
                <!--Marzo-->
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="apertura-manana">1</td>
                <td class="cierre">2</td>
                <!--Abril-->
                <td></td>
                <td class="apertura-completa">1</td>
                <td class="apertura-completa">2</td>
                <td class="apertura-completa">3</td>
                <td class="apertura-completa">4</td>
                <td class="apertura-manana">5</td>
                <td class="cierre">6</td>
                <!--Mayo-->
                <td></td>
                <td></td>
                <td></td>
                <td class="cierre">1</td>
                <td class="apertura-completa">2</td>
                <td class="apertura-manana">3</td>
                <td class="cierre">4</td>
                <!--Junio-->
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="cierre">1</td>
            </tr>
            <!--Semanas 2 de los cuatro meses-->
            <tr>
                <!--Marzo-->
                <td class="apertura-completa">3</td>
                <td class="apertura-completa">4</td>
                <td class="apertura-completa">5</td>
                <td class="apertura-completa">6</td>
                <td class="apertura-completa">7</td>
                <td class="apertura-manana">8</td>
                <td class="cierre">9</td>
                <!--Abril-->
                <td class="apertura-completa">7</td>
                <td class="apertura-completa">8</td>
                <td class="apertura-completa">9</td>
                <td class="apertura-completa">10</td>
                <td class="apertura-completa">11</td>
                <td class="apertura-manana">12</td>
                <td class="cierre">13</td>
                <!--Mayo-->
                <td class="apertura-completa">5</td>
                <td class="apertura-completa">6</td>
                <td class="apertura-completa">7</td>
                <td class="apertura-completa">8</td>
                <td class="apertura-completa">9</td>
                <td class="apertura-manana">10</td>
                <td class="cierre">11</td>
                <!--Junio-->
                <td class="apertura-completa">2</td>
                <td class="apertura-completa">3</td>
                <td class="apertura-completa">4</td>
                <td class="apertura-completa">5</td>
                <td class="apertura-completa">6</td>
                <td class="apertura-manana">7</td>
                <td class="cierre">8</td>
            </tr>
            <!--Semanas 3 de los cuatro meses-->
            <tr>
                <!--Marzo-->
                <td class="apertura-completa">10</td>
                <td class="apertura-completa">11</td>
                <td class="apertura-completa">12</td>
                <td class="apertura-completa">13</td>
                <td class="apertura-completa">14</td>
                <td class="apertura-manana">15</td>
                <td class="cierre">16</td>
                <!--Abril-->
                <td class="apertura-completa">14</td>
                <td class="apertura-completa">15</td>
                <td class="apertura-completa">16</td>
                <td class="apertura-completa">17</td>
                <td class="cierre">18</td>
                <td class="apertura-manana">19</td>
                <td class="cierre">20</td>
                <!--Mayo-->
                <td class="apertura-completa">12</td>
                <td class="apertura-completa">13</td>
                <td class="apertura-completa">14</td>
                <td class="apertura-completa">15</td>
                <td class="apertura-completa">16</td>
                <td class="apertura-manana">17</td>
                <td class="cierre">18</td>
                <!--Junio-->
                <td class="apertura-completa">9</td>
                <td class="apertura-completa">10</td>
                <td class="apertura-completa">11</td>
                <td class="apertura-completa">12</td>
                <td class="apertura-completa">13</td>
                <td class="apertura-manana">14</td>
                <td class="cierre">15</td>
            </tr>
            <!--Semanas 4 de los cuatro meses-->
            <tr>
                <!--Marzo-->
                <td class="apertura-completa">17</td>
                <td class="apertura-completa">18</td>
                <td class="cierre">19</td>
                <td class="apertura-completa">20</td>
                <td class="apertura-completa">21</td>
                <td class="apertura-manana">22</td>
                <td class="cierre">23</td>
                <!--Abril-->
                <td class="cierre">21</td>
                <td class="apertura-completa">22</td>
                <td class="apertura-completa">23</td>
                <td class="apertura-completa">24</td>
                <td class="apertura-completa">25</td>
                <td class="apertura-manana">26</td>
                <td class="cierre">27</td>
                <!--Mayo-->
                <td class="apertura-completa">19</td>
                <td class="apertura-completa">20</td>
                <td class="apertura-completa">21</td>
                <td class="apertura-completa">22</td>
                <td class="apertura-completa">23</td>
                <td class="apertura-manana">24</td>
                <td class="cierre">25</td>
                <!--Junio-->
                <td class="apertura-completa">16</td>
                <td class="apertura-completa">17</td>
                <td class="apertura-completa">18</td>
                <td class="apertura-completa">19</td>
                <td class="apertura-completa">20</td>
                <td class="apertura-manana">21</td>
                <td class="cierre">22</td>
            </tr>
            <!--Semanas 5 de los cuatro meses-->
            <tr>
                <!--Marzo-->
                <td class="apertura-completa">24</td>
                <td class="apertura-completa">25</td>
                <td class="apertura-completa">26</td>
                <td class="apertura-completa">27</td>
                <td class="apertura-completa">28</td>
                <td class="apertura-manana">29</td>
                <td class="cierre">30</td>
                <!--Abril-->
                <td class="apertura-completa">28</td>
                <td class="apertura-completa">29</td>
                <td class="apertura-completa">30</td>
                <td class="apertura-completa">31</td>
                <td></td>
                <td></td>
                <td></td>
                <!--Mayo-->
                <td class="apertura-completa">26</td>
                <td class="apertura-completa">27</td>
                <td class="apertura-completa">28</td>
                <td class="apertura-completa">29</td>
                <td class="apertura-completa">30</td>
                <td class="apertura-manana">31</td><td></td>
                <!--Junio-->
                <td class="apertura-completa">23</td>
                <td class="cierre">24</td>
                <td class="apertura-completa">25</td>
                <td class="apertura-completa">26</td>
                <td class="apertura-completa">27</td>
                <td class="apertura-manana">28</td>
                <td class="cierre">29</td>
            </tr>
            <!-- Semanas 6 de los cuatro meses-->
            <tr>
                <!--Marzo-->
                <td class="apertura-completa">31</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <!--Abril no tiene, todo huecos en blanco-->
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <!--Mayo no tiene, todo huecos en blanco-->
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <!--Junio-->
                <td class="apertura-completa">30</td>
                <td class="apertura-completa">31</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            </tbody>

        </table>
        <h3>Leyenda de Calendarios</h3>
        <table id="leyenda-calendario">
          <caption>Significado de Colores</caption>
          <tbody>
            <tr>
              <td class="apertura-completa"></td>
              <td>Apertura completa</td>
            </tr>
            <tr>
              <td class="apertura-manana"></td>
              <td>Apertura por la mañana</td>
            </tr>
            <tr>
              <td class="cierre"></td>
              <td>Cerrado</td>
            </tr>
          </tbody>
        </table>
        
    

    

        <h2>Ubicación</h2>
        <!--Direccion-->
        <address> C/ Periodista Daniel Saucedo Aranda, s/n, 18071, Granada </address>
        <p>Teléfono: 123 456 789</p>

    </main>

    <?php include "footer.html"; ?>

</body>
</html>