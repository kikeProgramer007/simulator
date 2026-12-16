# SIMULADOR de seguridad digital

Aplicación PHP nativa para una capacitación presencial de un día. No utiliza base de datos ni un framework PHP. Sus tres archivos JSON de trabajo se guardan en `storage/`, fuera del directorio público. Las escrituras se protegen con `flock`. El panel se actualiza mediante `fetch` cada dos segundos.

## Requisitos

- PHP 8.1 o posterior con `session`, `json` y PHP-FPM para Nginx.
- Nginx.
- Navegadores actuales y conexión para cargar Bootstrap 5, Bootstrap Icons y SweetAlert2 desde CDN.

## Inicio local

Desde esta carpeta ejecuta `php -S 127.0.0.1:8080 -t public` y abre [http://127.0.0.1:8080](http://127.0.0.1:8080). Los datos JSON se crean al visitar la aplicación. La zona horaria está fijada a `America/La_Paz`.

## Acceso administrativo temporal

El usuario inicial es `admin`. El hash de ejemplo del repositorio corresponde a la contraseña temporal `password`, que es débil y sirve únicamente para verificar el acceso en una instalación local. Antes de publicar el servidor, genera una contraseña aleatoria larga y sustituye el hash. No despliegues el valor de ejemplo. `config.php` almacena el hash bcrypt fuera de `public/`.

Antes de publicar el sitio, genera una contraseña nueva y su hash en un entorno confiable con `php -r 'echo password_hash("UNA-CLAVE-LARGA-Y-ALEATORIA", PASSWORD_DEFAULT), PHP_EOL;'`, reemplaza `ADMIN_PASSWORD_HASH` en `config.php`, elimina cualquier copia del hash/contraseña anterior y establece permisos restringidos. No compartas esta contraseña temporal con los participantes. Una versión futura debería invalidar el acceso inicial después de cambiar la clave.

## Nginx en producción

1. Copia el directorio `SIMULADOR` a `/var/www/SIMULADOR`.
2. Configura PHP-FPM para escuchar en su socket real y actualiza `fastcgi_pass` en `nginx/simulador.conf` según la versión instalada, por ejemplo `/run/php/php8.4-fpm.sock`.
3. Define el document root como `/var/www/SIMULADOR/public`. El resto de la aplicación, especialmente `config.php` y `storage/`, queda fuera del directorio público.
4. Instala `nginx/simulador.conf` en `sites-available`, activa el sitio, revisa `nginx -t` y recarga Nginx.
5. Crea el DNS `simulador.bitsys.com.bo` y habilita HTTPS con Certbot. Mantén el TLS terminado en Nginx. La cookie de sesión se marca `Secure` cuando PHP recibe `HTTPS`.
6. Ajusta permisos para que el usuario de PHP-FPM pueda escribir solo en `storage/`, por ejemplo `chown -R root:www-data /var/www/SIMULADOR`, `chmod 750 /var/www/SIMULADOR/storage`, `chown www-data:www-data /var/www/SIMULADOR/storage` y `chmod 640 /var/www/SIMULADOR/config.php`.

## Privacidad y operación

- La sesión de navegador conserva consentimiento y un identificador aleatorio temporal. El JSON de participantes guarda este identificador junto a la primera y última actividad, sin IP, agente de usuario ni otros datos del dispositivo.
- `actividades.json` recibe `face` o `forms`, categorías con nombres de campo permitidos, hora local y estado. En el formulario laboral también guarda las respuestas escritas (nombre, correo, celular, carnet, fecha de nacimiento y dirección) para revisarlas en el panel educativo. Por eso la pantalla pide usar datos inventados; usa Limpiar registros al terminar la capacitación.
- En la práctica social se muestran ejemplos de solo lectura. En el formulario laboral, al simular el envío se transmiten el token CSRF, la actividad, las categorías completadas y las respuestas escritas, que quedan registradas y visibles en el panel administrativo para la revisión educativa. La pantalla advierte a los participantes que sus respuestas se registran y pide no escribir información real.
- El acceso administrativo y sus endpoints requieren sesión PHP y aceptación previa de términos. Las operaciones de panel también requieren token CSRF.
- El endpoint público `api/reveal_state.php` divulga únicamente si se activó la revelación para que los celulares consulten el estado. Los otros datos permanecen protegidos.
- Los archivos pueden eliminarse al terminar la capacitación. El botón Limpiar registros elimina actividades y participantes, y reinicia el estado de revelación.
- El código QR se genera localmente en el navegador desde el dominio público configurado.
- Bootstrap, iconos y SweetAlert2 se cargan desde CDN, como pide el diseño basado en esos paquetes. La fotografía es un SVG local, sin solicitudes de imagen externas.

## Verificación

Comprueba la sintaxis de PHP con `find public includes -name '*.php' -print0 | xargs -0 -n1 php -l`. Prueba consentimiento, acceso directo a `face.php` y `forms.php`, selección de categorías, login administrativo, tabla, filtros, limpieza y revelación en un segundo navegador. Los endpoints aceptan solo POST CSRF para registrar actividad.

## Identidad de la práctica social

En config.php, PRACTICE_NAME define el nombre que usan los títulos predeterminados. PRACTICE_HEADING y PRACTICE_TAB permiten personalizarlos. PRACTICE_COLOR acepta un color hexadecimal de seis dígitos con buen contraste sobre blanco. PRACTICE_LOGO indica el nombre de una imagen cuadrada de tu organización en public/assets/img/ (SVG, PNG, JPG o WebP). Usa letras sin acentos, números, guiones o guiones bajos en el nombre. Ambos QR comparten esa imagen. Comprueba la lectura al sustituirla.

Si el servidor tiene un hash administrativo propio en config.php, conserva ese valor y añade los cinco ajustes de identidad sin publicar tu configuración privada.
