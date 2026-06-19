<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "conexion.php";

//En el registro los mensaje se imprimen directamente desde el catch, pero aqui como hayq ue comprobar contraseña 
//y usuario, que sean correctos y que sean lo smismo que la sesion, uso un mensaje de error
$mensaje_error = "";

// Inicio de sesión, aqui hay que añadir el isset, porque al cambiar entre pagias, se puede reenviar el formulario aunque 
// nadie este intentado iniciar sesion 
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["usuario"], $_POST["contrasenia"])) {

    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $usuario = test_input($_POST["usuario"]);
    $contrasenia = $_POST["contrasenia"]; // No se testea aquí porque se usa tal cual para verificar con hash
    
    $consultaSQL2 = "SELECT usuario, contrasenia, nombre FROM usuarios WHERE usuario = :usuario";
    $sentenciaSQL2 = $conexion -> prepare($consultaSQL2);
    try {
        $sentenciaSQL2->bindValue(":usuario", $usuario, PDO::PARAM_STR);
        $sentenciaSQL2->execute();

        //A diferencia del registro, aqui necesitamos comparar el usuario y la contraseña para saber si son correctas para poder inciar
        // e imprimir el nombre del usuario como pide la practica
        $sentenciaSQL2->setFetchMode(PDO::FETCH_ASSOC);
        //No uso fetchAll como en W3SCHOOL porque me devuelve todas la sfilas y me da fallo
        $usuario_bd = $sentenciaSQL2->fetch();


        if ($usuario_bd && password_verify($contrasenia, $usuario_bd["contrasenia"])) {
            $_SESSION["usuario"] = $usuario_bd["usuario"];
            $_SESSION["nombre"] = $usuario_bd["nombre"];
        } else {
            $mensaje_error = "Usuario o contraseña incorrectos.";
        }
    } catch (PDOException $e) {
        $mensaje_error = "Error al conectar con la base de datos.";
    }
}

?>
<header>
    <section id="principal">
        <a href="index.php" id="logo"><img src="imagenes/Logo.png" alt="Logo del Centro Deportivo Pink" width="200"></a>
    
        <h1 id="titulo">Centro Deportivo Pink</h1>

        <?php if (!isset($_SESSION["usuario"])): ?>
            <form action="index.php" method="post" id="formulario" onsubmit="return validarFormulario()">

                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" />

                <label for="contrasenia">Contraseña:</label>
                <input type="text" id="contrasenia" name="contrasenia" />

                <div id="erroresh" style="color: red;"></div>

                <input type="submit" class="boton" value="Iniciar Sesión" />
                <a href="altausuarios.php" class="boton">Registrarse</a>
            </form>

            <?php if (!empty($mensaje_error)): ?>
                <p style="color:red;"><?php echo htmlspecialchars($mensaje_error); ?></p>
            <?php endif; ?>
        <?php else: ?>
            <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION["nombre"]); ?></strong></p>
            <a href="logout.php" class="boton">Cerrar sesión</a>
        <?php endif; ?>
    </section>

    <nav id="navegador">
        <a href="index.php">Inicio</a>
        <a href="actividades.php">Actividades</a>
        <a href="conoce_club.php">Conócenos</a>
        <a href="eventos.php">Eventos Deportivos</a>
        <a href="informacion.php">Información general</a>
        <a href="sugerencias.php">Sugerencias</a>
        <?php 
            if (isset($_SESSION["usuario"]) && $_SESSION["usuario"] === "admin"): 
        ?>
            <a href="administrar_actividades.php">Administración de Actividades</a>
        <?php endif; ?>
    </nav>
</header>
<body>

<script>

    function validarFormulario() {
        let errores = [];

        let usuario = document.getElementById("usuario").value.trim();
        let contrasenia = document.getElementById("contrasenia").value.trim();

        if (usuario === "") errores.push("El campo Usuario es obligatorio.");
        if (contrasenia === "") {
            errores.push("El campo Contraseña es obligatorio.");
        }

        let contenedorErrores = document.getElementById("erroresh");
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