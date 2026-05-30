<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Sitio personal de Evelyn Gabriela Tarapues Davila">

    <title>Sitio Personal - Evelyn Gabriela</title>

    <!-- Bootstrap para mejorar el diseño -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Fuentes de Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
          rel="stylesheet">

    <!-- Archivo CSS personalizado -->
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

<!-- Encabezado principal del sitio -->
<header class="hero">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-9">

                <div class="card card-personalizada p-5 text-center">

                    <!-- Foto personal -->
                    <img src="assets/img/foto.jpeg"
                         alt="Foto personal de Evelyn Gabriela"
                         class="foto-perfil mx-auto mb-4">

                    <h1 class="titulo-principal mb-2">
                        Evelyn Gabriela Tarapues Davila
                    </h1>

                    <p class="subtitulo mb-4">
                        Estudiante de Ingeniería en Tecnologías de la Información
                    </p>

                    <!-- Biografía personal -->
                    <p class="mb-4">
                            Tengo 24 años y soy estudiante de la carrera de Ingeniería en Tecnologías
                            de la Información. Me interesa aprender sobre el desarrollo de sitios web,
                            ya que considero que este campo ofrece grandes oportunidades para crear
                            soluciones útiles y crecer profesionalmente, especialmente en el ámbito
                            del trabajo remoto.

                    </p>

                    <p class="mb-4">
                         Además de mis estudios, soy estilista y tengo un pequeño salón de belleza,
                         experiencia que me ha permitido desarrollar habilidades en organización,
                         atención al cliente, responsabilidad y uso de herramientas digitales para
                         mejorar la gestión de un negocio.
                    </p>

                    <!-- Botones de navegación -->
                    <div class="d-flex justify-content-center gap-3 flex-wrap">

                        <a href="contacto.php"
                           class="btn btn-lila px-4">

                            Contáctame

                        </a>

                        <a href="#hobbies"
                           class="btn btn-outline-lila px-4">

                            Ver hobbies

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>

<!-- Contenido principal -->
<main>

    <!-- Sección de hobbies e intereses -->
    <section id="hobbies" class="seccion">

        <div class="container">

            <h2 class="titulo-principal text-center mb-5">
                Hobbies e intereses
            </h2>

            <div class="row g-4">

                <div class="col-md-4">

                    <article class="hobby-card">

                        <div class="hobby-icono">🎬</div>

                        <h5>Ver películas</h5>

                        <p>
                            Me gusta ver películas para descansar,
                            distraerme y salir un poco de la rutina diaria.
                        </p>

                    </article>

                </div>

                <div class="col-md-4">

                    <article class="hobby-card">

                        <div class="hobby-icono">🏍️</div>

                        <h5>Salir de ruta</h5>

                        <p>
                            Disfruto salir en moto con mi esposo para conocer
                            nuevos lugares y compartir momentos diferentes.
                        </p>

                    </article>

                </div>

                <div class="col-md-4">

                    <article class="hobby-card">

                        <div class="hobby-icono">💻</div>

                        <h5>Desarrollo web</h5>

                        <p>
                            Me interesa aprender sobre sitios web, bases de datos
                            y herramientas digitales.
                        </p>

                    </article>

                </div>

                <div class="col-md-4">

                    <article class="hobby-card">

                        <div class="hobby-icono">💅</div>

                        <h5>Estilismo y belleza</h5>

                        <p>
                            La belleza también forma parte de mi vida diaria,
                            ya que tengo experiencia como estilista.
                        </p>

                    </article>

                </div>

                <div class="col-md-4">

                    <article class="hobby-card">

                        <div class="hobby-icono">🌸</div>

                        <h5>Emprendimiento</h5>

                        <p>
                            Me interesa mejorar mi pequeño negocio mediante
                            organización, atención al cliente y tecnología.
                        </p>

                    </article>

                </div>

                <div class="col-md-4">

                    <article class="hobby-card">

                        <div class="hobby-icono">📚</div>

                        <h5>Aprendizaje</h5>

                        <p>
                            Me gusta seguir aprendiendo y fortalecer mis
                            conocimientos para crecer personal y profesionalmente.
                        </p>

                    </article>

                </div>

            </div>

        </div>

    </section>

</main>

<!-- Pie de página -->
<footer class="footer">

    <p class="mb-2">
        Sitio personal desarrollado con HTML5, CSS, Bootstrap, PHP y MySQL.
    </p>

    <!-- Botón pequeño para que el docente revise los mensajes guardados -->
    <a href="admin.php"
       class="btn btn-sm btn-light">

        Panel de revisión

    </a>

</footer>

</body>
</html>