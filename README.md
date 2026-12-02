# Biblioteca Digital Atenea — XAMPP

## Instalación en Windows
1. En el panel de XAMPP inicia Apache y MySQL (MariaDB en algunas versiones).
2. Extrae la carpeta biblioteca en C:\xampp\htdocs\biblioteca.
3. Abre http://localhost/phpmyadmin/ y en Importar selecciona database.sql. El script crea biblioteca_atenea, tres tablas y seis libros de ejemplo.
4. Revisa config.php: por defecto root sin contraseña, servidor 127.0.0.1 y puerto predeterminado 3306. Si tu instalación es distinta cambia la configuración.
5. Abre http://localhost/biblioteca/setup.php y crea tu propia cuenta admin. Usa una contraseña de al menos 10 caracteres. Después elimina setup.php.
6. Abre http://localhost/biblioteca/ y entra con esa cuenta. Crea una cuenta de lector desde Registro usando un correo diferente. No hay contraseñas predeterminadas.
7. En el panel de administración carga un libro, portada y PDF autorizado. Los seis libros iniciales son fichas de catálogo y no incluyen PDF.

## Archivos grandes
En el panel XAMPP, Apache > Config > PHP (php.ini), ajusta upload_max_filesize=32M y post_max_size=40M. Reinicia Apache. La aplicación limita portadas a 5 MB y PDF a 30 MB. Verifica que uploads sea escribible por Apache y que .htaccess bloquee su acceso directo. La lectura de PDF requiere una sesión; la portada es pública. Los PDF deben ser de dominio público, propios o autorizados.

## Funciones
Visitante: catálogo, búsqueda, filtros, detalle, registro, ficha JSON.
Lector: inicio de sesión, lectura de PDF, préstamo físico de 14 días, devolución y consulta del historial.
Administrador: alta, edición y eliminación de libros sin historial, carga de archivos, inventario, listado de usuarios, consulta y devolución de préstamos de todos los usuarios.
El préstamo es inmediato y la devolución se registra desde el sistema; no verifica la entrega física. No incluye multas, reservas, recuperación de contraseña ni correo electrónico.

## Servicio web de la asignatura
GET http://localhost/biblioteca/ficha.json devuelve la descripción del proyecto. ficha.html usa Fetch para mostrarla. Para cumplir el requisito público sin exponer XAMPP, crea un repositorio público separado y sube exclusivamente ficha.json, ficha.html (renombrado index.html) y assets/style.css. Habilita GitHub Pages desde Settings > Pages, Deploy from a branch > main / root. La dirección será https://TU-USUARIO.github.io/TU-REPOSITORIO/ficha.json (ejemplo, no publicada). No publiques config.php, archivos de usuarios ni documentos privados. GitHub Pages no ejecuta PHP; la biblioteca completa funciona en XAMPP o un alojamiento PHP/MySQL compatible. Actualiza el PDF con la URL real y capturas de tu ejecución.

## Pruebas propuestas
- Crear admin, registrar lector, iniciar sesión y verificar que el lector no puede entrar a ?p=admin.
- Cargar libro con 1 ejemplar y PDF válido; comprobar aparición en catálogo y lectura con sesión.
- Prestar con lector: disponibilidad cambia a 0; otra cuenta no puede prestarlo. Devolver: disponibilidad vuelve a 1.
- Intentar subir un archivo no permitido; debe rechazarse.
- Consultar ficha.json y ficha.html; ambas deben responder correctamente.
- Intentar acceder a uploads/ por URL directa: Apache debe responder 403.

## Validación y alcance
PHP lint correcto en los cinco archivos PHP. No se pudo ejecutar una prueba integrada porque el entorno de generación carece de MySQL y pdo_mysql. El proyecto es una versión académica local; antes de exponerlo a Internet requiere revisión adicional (HTTPS, límites de intentos de inicio de sesión, gestión de archivos huérfanos, backups, etc.).
