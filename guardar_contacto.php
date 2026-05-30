<?php

require_once("config/conexion.php");

$mensaje_respuesta = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $mensaje = htmlspecialchars(trim($_POST['mensaje']));

    if (
        empty($nombre) ||
        empty($correo) ||
        empty($mensaje)
    ) {

        $mensaje_respuesta = "Todos los campos son obligatorios.";
        $tipo = "danger";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje_respuesta = "Ingrese un correo electrónico válido.";
        $tipo = "warning";

    } else {

        $sql = $conexion->prepare(
            "INSERT INTO mensajes(nombre, correo, mensaje)
             VALUES (?, ?, ?)"
        );

        $sql->bind_param(
            "sss",
            $nombre,
            $correo,
            $mensaje
        );

        if ($sql->execute()) {

            $mensaje_respuesta = "Mensaje enviado correctamente. Gracias por contactarme.";
            $tipo = "success";

        } else {

            $mensaje_respuesta = "No se pudo guardar el mensaje.";
            $tipo = "danger";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Confirmación de mensaje</title>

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

            <div class="col-md-6">

                <div class="card card-personalizada p-5 text-center">

                    <h1 class="titulo-principal mb-4">
                        Contacto
                    </h1>

                    <div class="alert alert-<?php echo $tipo; ?>">

                        <?php echo $mensaje_respuesta; ?>

                    </div>

                    <div class="d-grid gap-3 mt-4">

                        <a href="contacto.php"
                           class="btn btn-lila">

                            Enviar otro mensaje

                        </a>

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