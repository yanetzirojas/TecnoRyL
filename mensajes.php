<?php

require_once __DIR__ . "/seguridad.php";

$enviado = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verificar token de seguridad
    if (!verificarToken()) {
        http_response_code(403);
        exit("Solicitud no válida. Actualiza la página e intenta nuevamente.");
    }

    // Comprobar que el mensaje sea texto
    if (!isset($_POST["mensaje"]) || !is_string($_POST["mensaje"])) {
        $error = "Escribe un mensaje válido.";
    } else {

        $mensaje = trim($_POST["mensaje"]);

        // Validar que no esté vacío
        if ($mensaje === "") {
            $error = "Escribe un mensaje antes de enviarlo.";

        // Validar longitud
        } elseif (mb_strlen($mensaje, "UTF-8") > 3000) {
            $error = "El mensaje no puede superar los 3000 caracteres.";

        } else {

            // Insertar mensaje usando consulta preparada
            $consulta = $conexion->prepare(
                "INSERT INTO mensajes (mensaje) VALUES (:mensaje)"
            );

            $consulta->execute([
                ":mensaje" => $mensaje
            ]);

            $enviado = true;

            // Renovar token después del envío
            unset($_SESSION["token_seguridad"]);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Enviar mensaje | Tecno-RyL</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

<section class="seccion">

    <h2>Expresa lo que sientes</h2>

    <?php if ($enviado): ?>

        <div class="mensaje-exito">
            ¡Tu mensaje se envió correctamente! Gracias por compartirlo.
        </div>

    <?php else: ?>

        <p>
            Este espacio es para expresar tus sentimientos,
            compartir tus pensamientos o contar alguna experiencia.
        </p>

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

            <label>Escribe tu mensaje:</label>

            <textarea
                name="mensaje"
                rows="7"
                maxlength="3000"
                placeholder="Escribe aquí lo que sientes..."
                required></textarea>

            <p class="aviso">
                No compartas información personal o privada.
            </p>

            <button type="submit" class="boton-morado">
                Enviar mensaje
            </button>

        </form>

    <?php endif; ?>

    <a href="index.php#apartados"
       class="boton-regresar"
       onclick="sessionStorage.setItem('volverApartados', 'si')">
        Regresar
    </a>

</section>

</body>
</html>