<?php

require_once __DIR__ . "/seguridad.php";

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

$error = "";

$participante = "";
$genero = "";
$respuestasPrevias = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verificar protección CSRF
    if (!verificarToken()) {

        $error = "La solicitud no es válida. Intenta nuevamente.";

    } else {

        // Validar nombre
        if (
            isset($_POST["participante"]) &&
            !is_string($_POST["participante"])
        ) {
            $error = "El nombre no es válido.";

        } else {

            $participante = trim($_POST["participante"] ?? "");
        }

        // Validar género
        $genero = $_POST["genero"] ?? "";

        if (!is_string($genero)) {
            $genero = "";
        }

        // Obtener respuestas
        $respuestas = $_POST["respuestas"] ?? [];

        if (is_array($respuestas)) {
            $respuestasPrevias = $respuestas;
        }

        // Validaciones
        if ($error === "" && mb_strlen($participante, "UTF-8") > 100) {

            $error = "El nombre es demasiado largo.";

        } elseif (
            $error === "" &&
            !in_array($genero, ["Hombre", "Mujer"], true)
        ) {

            $error = "Selecciona tu género.";

        } elseif ($error === "" && !is_array($respuestas)) {

            $error = "Debes responder las 20 preguntas.";

        } else {

            if ($error === "") {

                // Comprobar que existan exactamente las 20 respuestas
                $claves = array_keys($respuestas);
                sort($claves, SORT_NUMERIC);

                if ($claves !== range(1, 20)) {

                    $error = "Debes responder las 20 preguntas.";

                } else {

                    // Validar cada respuesta
                    foreach ($preguntas as $i => $pregunta) {

                        $numero = $i + 1;

                        if (
                            !isset($respuestas[$numero]) ||
                            !is_string($respuestas[$numero]) ||
                            !in_array(
                                $respuestas[$numero],
                                ["Si", "No"],
                                true
                            )
                        ) {

                            $error = "Debes responder las 20 preguntas.";
                            break;
                        }
                    }
                }
            }
        }

        // Guardar encuesta
        if ($error === "") {

            try {

                $jsonRespuestas = json_encode(
                    $respuestas,
                    JSON_UNESCAPED_UNICODE
                );

                if ($jsonRespuestas === false) {
                    throw new RuntimeException("Error al procesar respuestas.");
                }

                $sql = "INSERT INTO encuestas
                        (participante, genero, respuestas)
                        VALUES (:participante, :genero, :respuestas)";

                $consulta = $conexion->prepare($sql);

                $consulta->execute([
                    ":participante" => $participante,
                    ":genero" => $genero,
                    ":respuestas" => $jsonRespuestas
                ]);

                // Renovar token
                unset($_SESSION["token_seguridad"]);

                // Evitar enviar dos veces al actualizar
                header("Location: encuesta.php?enviada=1");
                exit;

            } catch (PDOException $e) {

                error_log("Error al guardar encuesta: " . $e->getMessage());

                $error = "No se pudo guardar tu encuesta. Intenta más tarde.";

            } catch (RuntimeException $e) {

                error_log("Error al procesar encuesta: " . $e->getMessage());

                $error = "Ocurrió un error al procesar tus respuestas.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Encuesta sobre el bullying</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

<section class="seccion">

    <h2>Encuesta sobre el bullying</h2>

    <p>Responde con sinceridad. Todas las preguntas son obligatorias.</p>

    <a href="index.php#apartados" class="boton-regresar">
        Regresar
    </a>

    <?php if (isset($_GET["enviada"]) && $_GET["enviada"] === "1"): ?>

        <div class="mensaje-exito">
            ¡Gracias! Tu encuesta fue registrada correctamente.
        </div>

        <a href="index.php#apartados" class="boton-regresar">
            Regresar
        </a>

    <?php else: ?>

        <?php if ($error !== ""): ?>

            <div class="mensaje-error">
                <?= limpiarTexto($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="encuesta.php">

            <input
                type="hidden"
                name="token_seguridad"
                value="<?= limpiarTexto(generarToken()) ?>"
            >

            <label>Nombre (opcional)</label>

            <input
                type="text"
                name="participante"
                maxlength="100"
                placeholder="Puedes dejarlo vacío"
                value="<?= limpiarTexto($participante) ?>"
            >

            <label>¿Cuál es tu género?</label>

            <select name="genero" required>

                <option value="">Selecciona una opción</option>

                <option value="Hombre"
                    <?= $genero === "Hombre" ? "selected" : "" ?>>
                    Hombre
                </option>

                <option value="Mujer"
                    <?= $genero === "Mujer" ? "selected" : "" ?>>
                    Mujer
                </option>

            </select>

            <?php foreach ($preguntas as $i => $pregunta): ?>

                <?php $numero = $i + 1; ?>

                <div class="pregunta">

                    <strong>
                        <?= $numero . ". " . limpiarTexto($pregunta) ?>
                    </strong>

                    <div class="opciones">

                        <label>

                            <input
                                type="radio"
                                name="respuestas[<?= $numero ?>]"
                                value="Si"
                                <?= ($respuestasPrevias[$numero] ?? "") === "Si" ? "checked" : "" ?>
                                required
                            >

                            Sí

                        </label>

                        <label>

                            <input
                                type="radio"
                                name="respuestas[<?= $numero ?>]"
                                value="No"
                                <?= ($respuestasPrevias[$numero] ?? "") === "No" ? "checked" : "" ?>
                                required
                            >

                            No

                        </label>

                    </div>

                </div>

            <?php endforeach; ?>

            <button type="submit" class="boton-morado">
                Enviar encuesta
            </button>

        </form>

    <?php endif; ?>

</section>

</body>
</html>