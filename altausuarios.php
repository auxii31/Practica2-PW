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
    <title>Centro Deportivo Pink Registro</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.4); /* Fondo oscuro transparente */
        justify-content: center;
        align-items: center;
    }

    .modal-contenido {
        background-color: #fff;
        padding: 20px 40px;
        border-radius: 10px;
        font-size: 1.2em;
        color: green;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
        text-align: center;
    }
    </style>

</head>
<body>
    <!--Vamos a usar el hearder y el footer como una plantilla, porque como lo usamos en todas las paginas y tengo que hacer lo del inicio de sesion en el header, lo juntos y lo centralizamos
    lo de footer es bastante innecesario, peroya que lo hacía on uno lo hacía con el otro, es a vista a futuro más bien-->
    <?php include "header.php"; ?>
        
    <main id="alta_usuario">

        <h1>Formulario de Registro</h1>
        <form action="altausuarios.php" method="post" id="form-registro" onsubmit="return validarFormulario()">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre">

            <label for="apellidos">Apellidos:</label>
            <input type="text" id="apellidos" name="apellidos">

            <label for="email">Email:</label>
            <input type="text" id="email" name="email">

            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono">

<!--Aquí tuve que cambiar el id de usuario y contraseña cuando hice la validaion con Java porque como tengo el incio de sesion (en el header que esta incluido) y el registro en la misma pagina, al validar el id user o el id constrasenia
toma el primero que encuentra, que es el del header, entonces siempre les aparece vacío-->
            <label for="user">Usuario:</label>
            <input type="text" id="user" name="user">

            <label for="contra">Contraseña:</label>
            <input type="text" id="contra" name="contra">

<!--Añado la opcion de seleccionar, porque al validar se cogía por defecto la primera aunque no eligieras ninguno, asi qu epara que validase este bien, añadi una opcion vacía para qu einfrome al usuario
de que esta no es una opcion-->
            <label for="genero">Género:</label>
            <select id="genero" name="genero">
                <option value="">Seleccionar</option>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
                <option value="otro">Otro</option>
            </select>

            <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
            <input type="text" id="fecha_nacimiento" name="fecha_nacimiento">

            <article id="checkbox-line">
                <label for="necesidades">¿Tiene alguna lesión?</label>
                <input type="checkbox" id="necesidades" name="necesidades" value="si">
            </article>

<!--Añadimos un contenedor en el que se imprimiran los errores, si es que los hay, de la validacion con java-->
            <div id="errores" style="color: red;"></div>

            <input type="reset" value="Reiniciar formulario">
            <input type="submit" value="Registrar">
        </form>

        <?php
        /*Incluyo la conexion incialmente*/
            require_once "conexion.php";

            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                /*Defino una funcion para testear los inputs*/
                function test_input($data) {
                    $data = trim($data);
                    $data = stripslashes($data);
                    $data = htmlspecialchars($data);
                    return $data;
                }

                $nombre = test_input($_POST["nombre"]);
                $apellidos = test_input($_POST["apellidos"]);
                $email = test_input($_POST["email"]);
                $telefono = test_input($_POST["telefono"]);
                $user = test_input($_POST["user"]);
                $contra = password_hash(test_input($_POST["contra"]), PASSWORD_DEFAULT);
                $genero = test_input($_POST["genero"]);
                $fecha_nacimiento = test_input($_POST["fecha_nacimiento"]);
                $necesidades = isset($_POST["necesidades"]) ? "si" : "no";

                $check = $conexion->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = :usuario");
                $check->execute([':usuario' => $user]);
                if ($check->fetchColumn() > 0) {
                    echo "<p style='color: red;'>El nombre de usuario ya está registrado. Elige otro.</p>";
                    exit();
                }

                try {
                    $stmt = $conexion->prepare("INSERT INTO usuarios 
                        (nombre, apellidos, email, telefono, usuario, contrasenia, genero, fecha_nacimiento, necesidades)
                        VALUES (:nombre, :apellidos, :email, :telefono, :usuario, :contrasenia, :genero, :fecha_nacimiento, :necesidades)");

                    $stmt->execute([
                        ':nombre' => $nombre,
                        ':apellidos' => $apellidos,
                        ':email' => $email,
                        ':telefono' => $telefono,
                        ':usuario' => $user,
                        ':contrasenia' => $contra,
                        ':genero' => $genero,
                        ':fecha_nacimiento' => $fecha_nacimiento,
                        ':necesidades' => $necesidades
                    ]);
                    // Para mostrar un mensaje de que fue registrado y redirigir al index
                echo'
                        <div id="registro-exitoso" class="modal">
                            <div class="modal-contenido">
                                <p>Usuario registrado correctamente</p>
                            </div>
                        </div>

                        <script>
                            // Mostrar modal
                            const modal = document.getElementById("registro-exitoso");
                            modal.style.display = "block";

                            // Redirigir tras 9 segundos
                            setTimeout(function() {
                                modal.style.display = "none";
                                window.location.href = "index.php";
                            }, 5000);
                        </script>
                    ';
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        echo "<p style='color: red;'>El nombre de usuario ya está registrado.</p>";
                    } else {
                        echo "<p style='color: red;'>Error al registrar usuario: " . $e->getMessage() . "</p>";
                    }
                }
            }
        ?>
    </main>

<?php include "footer.html"; ?>

<script>
    function validarFormulario() {
        let errores = [];

        let nombre = document.getElementById("nombre").value.trim();
        let apellidos = document.getElementById("apellidos").value.trim();
        let email = document.getElementById("email").value.trim();
        let telefono = document.getElementById("telefono").value.trim();
        let user = document.getElementById("user").value.trim();
        let contra = document.getElementById("contra").value.trim();
        let genero = document.getElementById("genero").value;
        let fecha_nacimiento = document.getElementById("fecha_nacimiento").value.trim();

        if (nombre === "") errores.push("El campo Nombre es obligatorio.");

        if (apellidos === "") errores.push("El campo Apellidos es obligatorio.");

        if (email === "") {
            errores.push("El campo Email es obligatorio.");
        } else {
            let patronEmail = /[a-zA-Z0-9]+@[a-zA-Z]+\.[a-zA-Z]/;
            if (!patronEmail.test(email)) errores.push("El formato del email no es válido. Debe ser: username@correo.extension");
        }

        if (telefono === "") {
            errores.push("El campo Teléfono es obligatorio.");
        } else if (isNaN(telefono)) {
            errores.push("El Teléfono debe contener solo números.");
        } else if (telefono.length < 9) {
            errores.push("El Teléfono debe tener 9 dígitos");
        }

        if (user === "") errores.push("El campo Usuario es obligatorio.");

        if (contra === "") {
            errores.push("El campo Contraseña es obligatorio.");
        } else if (contra.length < 6) {
            errores.push("La Contraseña debe tener al menos 6 caracteres.");
        }

        if(genero === "") errores.push("Debe seleccionar un Género."); 

        if (fecha_nacimiento === "") {
            errores.push("Debe ingresar la Fecha de Nacimiento.");
        } else {
            let patronFecha = /\d{4}-\d{2}-\d{2}/;
            if (!patronFecha.test(fecha_nacimiento)) {
                errores.push("La Fecha de Nacimiento debe tener el formato AAAA-MM-DD.");
            }
        }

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
