<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tecno-RyL | Hablemos del Bullying</title>
    <link rel="stylesheet" href="estilo.css?v=2">
</head>
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (sessionStorage.getItem("volverApartados") === "si") {
        sessionStorage.removeItem("volverApartados");

        setTimeout(function () {
            document.getElementById("apartados")?.scrollIntoView({
                behavior: "auto",
                block: "start"
            });
        }, 100);
    }
});
</script>
<body>

<!-- PORTADA -->

<section class="portada">

    <img src="imagenes/img.jpeg" class="logo" alt="Logo Tecno-RyL">

    <h1>Hablemos del Bullying</h1>

    <p class="frase">
        El respeto comienza con nuestras acciones.
        ¡Juntos podemos hacer la diferencia!
    </p>

    <a href="#contenido" class="boton-ingresar">
        INGRESAR
    </a>

</section>
<section id="contenido">

<main id="contenido">

    <header>
        <h2>Prevención del Bullying</h2>
        <p>Informarnos es el primer paso para cambiar las cosas.</p>
    </header>


    <!-- QUE ES -->

    <section class="seccion">

        <h2>¿Qué es el bullying?</h2>

        <p>
            El bullying o acoso escolar es una forma de violencia
            que ocurre cuando una persona o un grupo molesta,
            intimida o agrede repetidamente a otra persona.
            Puede suceder dentro de la escuela o mediante
            las redes sociales.
        </p>

        <p>
            Estas situaciones pueden afectar las emociones,
            la seguridad y el desarrollo de quienes las viven.
            Por eso es importante reconocerlas y prevenirlas.
        </p>

    </section>


    <!-- TIPOS -->

    <section class="seccion">

        <h2>Tipos de bullying</h2>
        
        <img src="imagenes/imagen.jpeg"
             alt="Tipos de bullying"
             class="imagen-tipos">

        <div class="tarjetas">

            <article class="tarjeta">
                <h3>Bullying físico</h3>
                <p>Ocurre cuando alguien utiliza la fuerza para lastimar o intimidar a otra persona.</p>
            </article>

            <article class="tarjeta">
                <h3>Bullying verbal</h3>
                <p>Consiste en insultar, poner apodos, amenazar o burlarse constantemente.</p>
            </article>

            <article class="tarjeta">
                <h3>Bullying psicológico</h3>
                <p>Busca causar miedo, inseguridad o hacer sentir mal a otra persona.</p>
            </article>

            <article class="tarjeta">
                <h3>Bullying social</h3>
                <p>Consiste en excluir, ignorar o difundir rumores para aislar a alguien.</p>
            </article>

            <article class="tarjeta">
                <h3>Ciberbullying</h3>
                <p>Es el acoso que ocurre mediante redes sociales, mensajes o internet.</p>
            </article>

        </div>

    </section>
    <!-- PREVENCION -->

<section class="seccion">

    <h2>¿Cómo podemos prevenir el bullying?</h2>
    <img src="./imagenes/bu.jpeg" width="300" alt="Imagen de prevención">
    <div class="tarjetas">

        <article class="tarjeta">
            <h3>Respeta a los demás</h3>
            <p>Trata a todas las personas con respeto y amabilidad.</p>
        </article>

        <article class="tarjeta">
            <h3>No participes en burlas</h3>
            <p>Evita compartir comentarios o publicaciones ofensivas.</p>
        </article>

        <article class="tarjeta">
            <h3>Incluye a todos</h3>
            <p>No excluyas a tus compañeros de las actividades.</p>
        </article>

        <article class="tarjeta">
            <h3>Habla sobre el problema</h3>
            <p>Comunica las situaciones de acoso a un adulto de confianza.</p>
        </article>

    </div>
</section>

    </section>


    <!-- QUE HACER -->

    <section class="seccion">

        <h2>¿Qué hacer si conocemos un caso de bullying?</h2>

        <ol>
            <li>Escucha a la persona sin juzgarla.</li>
            <li>Hazle saber que no está sola.</li>
            <li>No participes en las agresiones ni las difundas.</li>
            <li>Informa a un profesor o adulto de confianza.</li>
            <li>Busca ayuda para que la situación sea atendida.</li>
            <li>Continúa apoyando a la persona.</li>
        </ol>

    </section>


    <!-- ACCESOS -->

    <section class="seccion accesos">

        <h2>¡Tu opinión también importa!</h2>

        <p>
            Queremos conocer tus pensamientos y saber qué opinas
            sobre la prevención del bullying.
        </p>
        <div class="botones-acceso" id="apartados">
           
            <a href="mensajes.php" class="boton-acceso">
                <span></span>
                <strong>Enviar un mensaje</strong>
                <small>Expresa lo que sientes y comparte tus pensamientos.</small>
            </a>

            <a href="encuesta.php" class="boton-acceso">
                <span></span>
                <strong>Contestar encuesta</strong>
                <small>Participa respondiendo nuestras 20 preguntas.</small>
            </a>

        </div>

    </section>


    <!-- REFERENCIAS -->

    <section class="seccion">

        <h2>Referencias bibliográficas</h2>

        <ol>
            <li>
                UNESCO (2019). Behind the numbers: Ending school violence and bullying.
                <a href="https://unesdoc.unesco.org/ark:/48223/pf0000366483" target="_blank">Consultar</a>.
            </li>

            <li>
                UNICEF. Acoso escolar.
                <a href="https://www.unicef.org/" target="_blank">Consultar</a>.
            </li>

            <li>
                StopBullying.gov. What Is Bullying?
                <a href="https://www.stopbullying.gov/" target="_blank">Consultar</a>.
            </li>

            <li>
                UNESCO. School violence and bullying.
                <a href="https://www.unesco.org/en/health-education/safe-learning-environments" target="_blank">Consultar</a>.
            </li>
        </ol>

    </section>


    <footer>

        <h3>Tecno-RyL</h3>

        <p>El respeto nos une, el bullying nos separa.</p>

        <a href="administracion.php" class="acceso-admin">
            Administración
        </a>

    </footer>

</main>
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (window.location.hash === "#apartados") {
        const seccion = document.getElementById("apartados");

        if (seccion) {
            seccion.scrollIntoView();
        }
    }
});
</script>
</body>
</html>