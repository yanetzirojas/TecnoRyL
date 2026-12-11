document.addEventListener("DOMContentLoaded", function () {

    // Desplazamiento suave hacia las secciones
    document.querySelectorAll('a[href^="#"]').forEach(function (enlace) {

        enlace.addEventListener("click", function (e) {

            const destino = document.querySelector(
                enlace.getAttribute("href")
            );

            if (destino) {
                e.preventDefault();

                destino.scrollIntoView({
                    behavior: "smooth"
                });
            }

        });

    });

});