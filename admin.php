<?php

// Conexión a la base de datos
require_once("config/conexion.php");

// Credenciales simples para que el docente pueda revisar los mensajes
$usuario_correcto = "Gabriela";
$clave_correcta = "GabrielaUTPL";

// Variables de control
$autorizado = false;
$mensaje_error = "";

// Validar si se envió el formulario de acceso
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST['usuario_admin']);
    $clave = trim($_POST['clave_admin']);

    // Comprobar usuario y contraseña
    if ($usuario == $usuario_correcto && $clave == $clave_correcta) {

        $autorizado = true;

    } else {

        $mensaje_error = "Credenciales incorrectas.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Panel de mensajes</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
          rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

<header class="hero">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-10">

                <div class="card card-personalizada p-5">

                    <h1 class="titulo-principal text-center mb-4">
                        Panel de revisión de mensajes
                    </h1>

                    <?php if (!$autorizado) { ?>

                        <p class="text-center subtitulo">
                            Ingrese las credenciales de revisión para visualizar los mensajes guardados.
                        </p>

                        <?php if (!empty($mensaje_error)) { ?>

                            <div class="alert alert-danger text-center">
                                <?php echo $mensaje_error; ?>
                            </div>

                        <?php } ?>

                        <!-- Formulario de acceso al panel -->
                        <form method="POST" autocomplete="off">

                            <div class="mb-3">

                                <label class="form-label">
                                    Usuario
                                </label>

                                <input type="text"
                                       name="usuario_admin"
                                       id="usuario_admin"
                                       class="form-control"
                                       autocomplete="new-password"
                                       value=""
                                       required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Contraseña
                                </label>

                                <input type="password"
                                       name="clave_admin"
                                       id="clave_admin"
                                       class="form-control"
                                       autocomplete="new-password"
                                       value=""
                                       required>

                            </div>

                            <button type="submit"
                                    class="btn btn-lila w-100">

                                Ingresar

                            </button>

                        </form>

                        <div class="text-center mt-4">

                            <a href="index.php"
                               class="btn btn-outline-lila">

                                Volver al inicio

                            </a>

                        </div>

                    <?php } else { ?>

                        <p class="text-center subtitulo mb-4">
                            Mensajes recibidos desde el formulario de contacto.
                        </p>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Mensaje</th>
                                        <th>Fecha</th>
                                    </tr>

                                </thead>

                                <tbody>

                                <?php

                                // Consultar los mensajes guardados en la base de datos
                                $consulta = $conexion->query(
                                    "SELECT * FROM mensajes ORDER BY fecha_envio DESC"
                                );

                                // Mostrar cada mensaje en la tabla
                                while ($fila = $consulta->fetch_assoc()) {

                                ?>

                                    <tr>
                                        <td><?php echo $fila['id']; ?></td>
                                        <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($fila['correo']); ?></td>
                                        <td><?php echo htmlspecialchars($fila['mensaje']); ?></td>
                                        <td><?php echo $fila['fecha_envio']; ?></td>
                                    </tr>

                                <?php } ?>

                                </tbody>

                            </table>

                        </div>

                        <div class="text-center mt-4">

                            <a href="index.php"
                               class="btn btn-outline-lila">

                                Volver al inicio

                            </a>

                        </div>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

</header>

<footer class="footer">

    <p class="mb-2">
        Sitio personal desarrollado con PHP y MySQL.
    </p>

    <a href="admin.php"
       class="btn btn-sm btn-light">

        Panel de revisión

    </a>

</footer>

</body>
</html>