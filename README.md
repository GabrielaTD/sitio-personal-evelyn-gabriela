# Sitio Personal - Evelyn Gabriela Tarapues Davila

## Descripción del proyecto

Este proyecto consiste en el desarrollo de un sitio web personal utilizando HTML5, CSS, Bootstrap, PHP y MySQL.

El sitio presenta información personal de **Evelyn Gabriela Tarapues Davila**, estudiante de Ingeniería en Tecnologías de la Información. Incluye una biografía corta, una foto personal, una sección de hobbies e intereses y un formulario de contacto funcional.

El formulario permite capturar el nombre, correo electrónico y mensaje del usuario. Posteriormente, los datos son procesados con PHP y almacenados en una base de datos MySQL.

---

## Objetivo

Diseñar y desarrollar una página web personal con un formulario de contacto funcional, aplicando conocimientos de HTML, CSS, PHP, MySQL, validación de formularios y despliegue en hosting gratuito.

---

## Funcionalidades principales

* Página principal con información personal.
* Foto personal en formato circular.
* Biografía corta.
* Sección de hobbies e intereses.
* Página de contacto.
* Formulario con campos:

  * nombre,
  * correo,
  * mensaje.
* Validación básica en HTML5.
* Validación en PHP antes de guardar los datos.
* Registro de mensajes en una base de datos MySQL.
* Almacenamiento automático de fecha y hora de envío.
* Panel de revisión para visualizar mensajes guardados.
* Botón de acceso al panel de revisión desde la página principal.
* Diseño personalizado con fondo lila pastel y tarjetas visuales.
* Uso de HTML5 semántico.

---

## Tecnologías utilizadas

* HTML5
* CSS3
* Bootstrap
* PHP
* MySQL
* phpMyAdmin
* XAMPP
* Visual Studio Code
* Hosting gratuito InfinityFree

---

## Estructura del proyecto

```text
sitio-personal/
│
├── assets/
│   ├── css/
│   │   └── estilos.css
│   └── img/
│       └── foto.jpg
│
├── config/
│   └── conexion.php
│
├── database/
│   └── contacto.sql
│
├── index.php
├── contacto.php
├── guardar_contacto.php
├── admin.php
└── README.md
```

---

## Base de datos

La base de datos utilizada en el entorno local se llama:

```sql
sitio_personal
```

En el hosting gratuito, la base de datos fue creada desde el panel de InfinityFree.

La tabla principal se llama:

```sql
mensajes
```

Campos de la tabla:

* id
* nombre
* correo
* mensaje
* fecha_envio

Contenido principal del archivo SQL:

```sql
CREATE TABLE IF NOT EXISTS mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

El archivo SQL se encuentra en:

```text
database/contacto.sql
```

---

## Instalación y ejecución local

1. Instalar XAMPP.

2. Iniciar los servicios de Apache y MySQL.

3. Copiar la carpeta del proyecto dentro de:

```text
C:\xampp\htdocs
```

4. Abrir phpMyAdmin desde el navegador:

```text
http://localhost/phpmyadmin
```

5. Crear la base de datos:

```sql
sitio_personal
```

6. Importar el archivo SQL ubicado en:

```text
database/contacto.sql
```

7. Verificar que el archivo de conexión esté configurado correctamente para el entorno local:

```php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "sitio_personal";
```

8. Abrir el sitio en el navegador:

```text
http://localhost/sitio-personal
```

---

## Despliegue en hosting gratuito

El proyecto fue desplegado en un hosting gratuito compatible con PHP y MySQL.

Enlace del sitio desplegado:

```text
https://sitioevelyn.infinityfreeapp.com
```

Para el despliegue se realizaron los siguientes pasos:

1. Crear una cuenta de alojamiento en InfinityFree.
2. Crear una base de datos MySQL desde el panel del hosting.
3. Importar el archivo `contacto.sql` en phpMyAdmin del hosting.
4. Subir los archivos del proyecto dentro de la carpeta `htdocs`.
5. Configurar el archivo `config/conexion.php` con los datos de conexión del hosting.
6. Probar el formulario de contacto y el panel de revisión.

---

## Panel de revisión de mensajes

El sitio incluye un panel para que el docente pueda revisar los mensajes enviados desde el formulario de contacto.

Además, en la página principal se agregó un botón pequeño llamado **Panel de revisión**, ubicado en el pie de página. Este botón permite acceder directamente al panel donde se visualizan los mensajes guardados en la base de datos.

Ruta del panel de revisión:

```text
https://sitioevelyn.infinityfreeapp.com/admin.php
```

Credenciales de revisión:

```text
Usuario: Gabriela
Contraseña: GabrielaUTPL
```

En este panel se muestran los mensajes guardados en la base de datos, incluyendo nombre, correo, mensaje y fecha de envío.

---

## Validaciones implementadas

El formulario de contacto aplica validación básica tanto en el cliente como en el servidor.

### Validación HTML5

* Campos obligatorios con `required`.
* Campo de correo con `type="email"`.

### Validación PHP

* Verificación de campos vacíos.
* Validación del formato del correo electrónico.
* Sanitización básica de datos con `trim()`, `htmlspecialchars()` y `filter_var()`.

---

## Diseño visual

El diseño del sitio se realizó con una estética clara y personal, utilizando un fondo lila pastel, tarjetas blancas, botones lilas y una foto personal en formato circular.

También se utilizaron etiquetas HTML5 semánticas como:

* `header`
* `main`
* `section`
* `article`
* `footer`

Esto permite que la estructura del sitio sea más clara y organizada.

---

## Pruebas realizadas

Se realizaron pruebas para verificar:

* Carga correcta de la página principal.
* Visualización de la foto personal.
* Funcionamiento del botón de contacto.
* Funcionamiento del formulario.
* Validación de campos vacíos.
* Validación de correo electrónico.
* Registro correcto del mensaje en MySQL.
* Almacenamiento de fecha y hora de envío.
* Acceso al panel de revisión.
* Visualización de mensajes guardados en el panel.

