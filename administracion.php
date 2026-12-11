<?php

require_once __DIR__ . "/seguridad.php";
require_once __DIR__ . "/admin_config.php";

$error = "";

// Procesar formularios
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verificarToken()) {
        http_response_code(403);
        exit("Solicitud no válida. Actualiza la página.");
    }

    // Iniciar sesión de administrador
    if (isset($_POST["entrar"])) {

        $clave = $_POST["clave"] ?? "";

        if (
            is_string($clave) &&
            password_verify($clave, $claveAdminHash)
        ) {

            session_regenerate_id(true);
            $_SESSION["admin"] = true;

            unset($_SESSION["token_seguridad"]);

            header("Location: administracion.php");
            exit;

        } else {

            $error = "Contraseña incorrecta.";
        }
    }

    // Eliminar mensaje
    if (
        isset($_POST["eliminar_mensaje"]) &&
        !empty($_SESSION["admin"])
    ) {

        $id = filter_var(
            $_POST["eliminar_mensaje"],
            FILTER_VALIDATE_INT
        );

        if ($id !== false && $id > 0) {

            $consulta = $conexion->prepare(
                "DELETE FROM mensajes WHERE id = ?"
            );

            $consulta->execute([$id]);

            unset($_SESSION["token_seguridad"]);

            header("Location: administracion.php");
            exit;
        }
    }

    // Eliminar encuesta
    if (
        isset($_POST["eliminar_encuesta"]) &&
        !empty($_SESSION["admin"])
    ) {

        $id = filter_var(
            $_POST["eliminar_encuesta"],
            FILTER_VALIDATE_INT
        );

        if ($id !== false && $id > 0) {

            $consulta = $conexion->prepare(
                "DELETE FROM encuestas WHERE id = ?"
            );

            $consulta->execute([$id]);

            unset($_SESSION["token_seguridad"]);

            header("Location: administracion.php");
            exit;
        }
    }
}

// Si no ha iniciado sesión
if (empty($_SESSION["admin"])) {
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Administración Tecno-RyL</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body class="pagina-admin">

<section class="seccion">

    <h2>Administración Tecno-RyL</h2>

    <p>Ingresa la contraseña para consultar los registros.</p>

    <?php if ($error !== ""): ?>
        <div class="mensaje-error">
            <?= limpiarTexto($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="token_seguridad"
            value="<?= limpiarTexto(generarToken()) ?>"
        >

        <label>Contraseña</label>

        <input
            type="password"
            name="clave"
            placeholder="Escribe la contraseña"
            required>

        <button type="submit" name="entrar">
            Ingresar
        </button>

    </form>

    <br>

    <a href="index.php#apartados" class="boton-ingresar">
        Regresar
    </a>

</section>

</body>
</html>

<?php
exit;
}

// Consultar mensajes
$mensajes = $conexion->query(
    "SELECT id, mensaje, fecha FROM mensajes ORDER BY fecha DESC"
)->fetchAll();

// Consultar encuestas
$encuestas = $conexion->query(
    "SELECT id, participante, genero, respuestas, fecha
     FROM encuestas ORDER BY fecha DESC"
)->fetchAll();

$totalMensajes = count($mensajes);
$totalEncuestas = count($encuestas);

$preguntas = [
    "¿Has presenciado alguna situación de bullying en tu escuela?",
    "¿Alguna vez has sufrido bullying?",
    "¿Has visto que alguien sea excluido de un grupo intencionalmente?",
    "¿Has escuchado insultos entre compañeros?",
    "¿Has observado que alguien sea amenazado por otros estudiantes?",
    "¿Crees que las burlas constantes también son una forma de bullying?",
    "¿Alguna vez has defendido a alguien que estaba siendo molestado?",
    "¿Consideras que el bullying afecta la autoestima?",
    "¿Crees que las redes sociales pueden utilizarse para acosar a alguien?",
    "¿Has recibido mensajes ofensivos por internet?",
    "¿Consideras que las personas que sufren bullying necesitan apoyo?",
    "¿Crees que los profesores deben intervenir cuando observan bullying?",
    "¿Has informado a un adulto sobre algún caso de bullying?",
    "¿Consideras que el silencio puede permitir que continúe el bullying?",
    "¿Crees que todos los estudiantes merecen ser tratados con respeto?",
    "¿Consideras que el bullying puede afectar el rendimiento escolar?",
    "¿Has visto que alguien tenga miedo de asistir a la escuela por el trato de sus compañeros?",
    "¿Crees que las escuelas deberían realizar campañas de prevención?",
    "¿Te sentirías con confianza para pedir ayuda si sufrieras bullying?",
    "¿Te comprometerías a ayudar a prevenir el bullying?"
];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de administración</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

<header>
    <h1>Panel de Administración</h1>
    <p>Tecno-RyL | Prevención del Bullying</p>
</header>

<main class="admin">

    <h2>Resumen de registros</h2>

    <div class="tarjetas">

        <article class="tarjeta">
            <h3>Mensajes recibidos</h3>
            <h2><?= $totalMensajes ?></h2>
        </article>

        <article class="tarjeta">
            <h3>Encuestas contestadas</h3>
            <h2><?= $totalEncuestas ?></h2>
        </article>

    </div>

    <h2>Mensajes recibidos</h2>

    <?php if ($totalMensajes === 0): ?>

        <p>Aún no hay mensajes registrados.</p>

    <?php else: ?>

    <div class="tabla-contenedor">

        <table>

            <tr>
                <th>ID</th>
                <th>Mensaje</th>
                <th>Fecha</th>
                <th>Acción</th>
            </tr>

            <?php foreach ($mensajes as $m): ?>

            <tr>

                <td><?= (int)$m["id"] ?></td>

                <td>
                    <?= nl2br(limpiarTexto($m["mensaje"])) ?>
                </td>

                <td><?= limpiarTexto($m["fecha"]) ?></td>

                <td>

                    <form method="POST"
                          onsubmit="return confirm('¿Eliminar este mensaje?');">

                        <input
                            type="hidden"
                            name="token_seguridad"
                            value="<?= limpiarTexto(generarToken()) ?>"
                        >

                        <button
                            class="eliminar"
                            type="submit"
                            name="eliminar_mensaje"
                            value="<?= (int)$m["id"] ?>">
                            Eliminar
                        </button>

                    </form>

                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

    <?php endif; ?>

    <h2>Personas que contestaron la encuesta</h2>

    <?php if ($totalEncuestas === 0): ?>

        <p>Aún no hay encuestas registradas.</p>

    <?php else: ?>

    <?php foreach ($encuestas as $e): ?>

        <?php
        $respuestas = json_decode($e["respuestas"], true);

        if (!is_array($respuestas)) {
            $respuestas = [];
        }
        ?>

        <div class="pregunta">

            <h3>Participante #<?= (int)$e["id"] ?></h3>

            <p>
                <strong>Nombre o apodo:</strong>
                <?= limpiarTexto($e["participante"] ?: "Anónimo") ?>
            </p>

            <p>
                <strong>Género:</strong>
                <?= limpiarTexto($e["genero"]) ?>
            </p>

            <p>
                <strong>Fecha:</strong>
                <?= limpiarTexto($e["fecha"]) ?>
            </p>

            <h3>Respuestas</h3>

            <div class="tabla-contenedor">

                <table>

                    <tr>
                        <th>Pregunta</th>
                        <th>Respuesta</th>
                    </tr>

                    <?php foreach ($preguntas as $i => $pregunta): ?>

                    <tr>

                        <td><?= limpiarTexto($pregunta) ?></td>

                        <td>
                            <?= limpiarTexto($respuestas[$i + 1] ?? "Sin respuesta") ?>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                </table>

            </div>

            <form method="POST"
                  onsubmit="return confirm('¿Eliminar esta encuesta?');">

                <input
                    type="hidden"
                    name="token_seguridad"
                    value="<?= limpiarTexto(generarToken()) ?>"
                >

                <button
                    class="eliminar"
                    type="submit"
                    name="eliminar_encuesta"
                    value="<?= (int)$e["id"] ?>">
                    Eliminar encuesta
                </button>

            </form>

        </div>

    <?php endforeach; ?>

    <?php endif; ?>

    <br>

    <form action="cerrar_sesion.php" method="POST">
    <input type="hidden" name="token" value="<?php echo generarToken(); ?>">

    <button type="submit" class="boton-ingresar">
        Cerrar sesión
    </button>
</form>
</main>

</body>
</html>