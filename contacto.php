<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Formulario de contacto del sitio personal de Evelyn Gabriela">

    <title>Contacto - Evelyn Gabriela</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

<header class="hero">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card card-personalizada p-5">

                    <div class="text-center mb-4">

                        <h1 class="titulo-principal">
                            Contáctame
                        </h1>

                        <p class="subtitulo">
                            Puedes enviarme un mensaje mediante este formulario.
                        </p>

                    </div>

                    <form action="guardar_contacto.php"
                          method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Nombre
                            </label>

                            <input type="text"
                                   name="nombre"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Correo electrónico
                            </label>

                            <input type="email"
                                   name="correo"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Mensaje
                            </label>

                            <textarea name="mensaje"
                                      class="form-control"
                                      rows="5"
                                      required></textarea>

                        </div>

                        <button type="submit"
                                class="btn btn-lila w-100">

                            Enviar mensaje

                        </button>

                    </form>

                    <div class="text-center mt-4">

                        <a href="index.php"
                           class="btn btn-outline-lila">

                            Volver al inicio

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>

<footer class="footer">

    <p class="mb-0">
        Sitio personal desarrollado con PHP y MySQL.
    </p>

</footer>

</body>
</html>