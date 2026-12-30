# Portal de noticias

Portal en WordPress para un medio de nueva creación. Este repositorio contiene el entorno de desarrollo, el tema propio y el plugin de redacción.

El medio se llama Revela. Todo el contenido es provisional: San Ejemplo, sus noticias y sus personajes son ficticios.

## Abrirlo en Windows

1. Instala [Docker Desktop](https://www.docker.com/products/docker-desktop/) y [Git](https://git-scm.com/download/win). Abre Docker Desktop y espera a que diga que está en ejecución.
2. En PowerShell:

   ```powershell
   git clone https://github.com/tjcrinuxmon/noticias.git
   cd noticias
   docker compose up -d
   docker compose logs -f instalador
   ```

3. Cuando aparezca `Listo`, abre <http://localhost:8080>. La primera vez tarda unos minutos porque descarga los programas.

La administración está en <http://localhost:8080/wp-admin>, con usuario `tecnico` y contraseña `solo-local`. Esa contraseña solo sirve en tu computadora: el portal no queda visible para nadie más.

Si el puerto 8080 está ocupado, copia `.env.example` como `.env` y cambia `PUERTO` y `WP_URL` antes del primer arranque.

## Uso diario

| Para | Comando |
| --- | --- |
| Encender | `docker compose up -d` |
| Apagar sin perder nada | `docker compose down` |
| Traer cambios del repositorio | `git pull` y después `docker compose up -d` |
| Borrar el contenido de ejemplo | `docker compose run --rm --entrypoint wp instalador noticias ejemplo borrar` |
| Volver a cargarlo | `docker compose run --rm --entrypoint wp instalador noticias ejemplo cargar` |
| Empezar de cero (borra la base de datos y los archivos subidos) | `docker compose down -v` |

Los cambios al tema y al plugin se ven al recargar la página.

## Qué hay aquí

| Carpeta | Contenido |
| --- | --- |
| `compose.yaml`, `docker/` | Nginx, WordPress 7.2 con PHP 8.4, MariaDB 11.8 e instalador |
| `wp-content/themes/noticias` | Portada, nota, entrevista, investigación, listados y buscador |
| `wp-content/plugins/noticias-redaccion` | Tipos de contenido, clasificación, campos y contenido de ejemplo |

Los colores por sección y las tipografías están al inicio de `style.css` y en `theme.json`; el logo, en `assets/marca`. Para dar color a una sección nueva, agrega su clase `tono-` en `style.css` y su nombre en `noticias_tono()`. Las fotos de `assets/muestra` están generadas con IA y solo se ven en la maqueta.

El instalador descarga de wordpress.org la traducción al español y el plugin gratuito Secure Custom Fields, que muestra los formularios de captura.

## Límites de esta versión

- Todavía no hay flujo de aprobación, roles editoriales ni bitácora.
- En notas y entrevistas, los campos propios están en el panel "Cajas meta", al pie del editor.
- El carrusel muestra una selección cargada con el ejemplo o, sin ella, lo más reciente. Falta la pantalla para acomodarlo.
- **No subas documentos reservados ni convenios reales.** El portal no los muestra, pero el archivo queda en la carpeta pública de WordPress hasta que exista el almacenamiento privado.
- Los espacios publicitarios son solo un hueco con su medida.

## Reglas del repositorio

- Las claves van en `.env`, que no se sube.
- No se sube código de plugins de pago ni de terceros.
- Fuera de una computadora local, el instalador exige contraseñas propias.

## Publicar la maqueta en un servidor con otros sitios

`docker/servidor/publicar.sh` monta la maqueta en un subdominio con contraseña. Requiere Ubuntu con Nginx instalado en el servidor.

- `bash publicar.sh revisar` solo lee y muestra el estado del servidor.
- `bash publicar.sh publicar` revisa, instala y comprueba que los demás sitios respondan igual que antes. Si algo no coincide, retira el subdominio. Repetirlo actualiza la maqueta.

Las contraseñas se generan en el servidor y quedan en `/opt/noticias/.env`. Haz un respaldo antes de usarlo.
