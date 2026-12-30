#!/bin/sh
# Prepara WordPress la primera vez. Se puede repetir sin perder contenido.
set -eu
cd /var/www/html

case "$WP_URL" in
  http://localhost*|http://127.0.0.1*) ;;
  *)
    if [ "$WP_CLAVE" = "solo-local" ] || [ "$BD_CLAVE" = "solo-local" ]; then
      echo "ERROR: fuera de tu computadora hay que definir WP_CLAVE y BD_CLAVE propias en .env"
      exit 1
    fi ;;
esac

echo "Esperando a WordPress..."
i=0
until [ -f wp-config.php ] && [ -f wp-includes/version.php ]; do
  i=$((i + 1))
  [ "$i" -lt 90 ] || { echo "ERROR: WordPress no terminó de copiarse"; exit 1; }
  sleep 1
done

if wp core is-installed 2>/dev/null; then
  echo "WordPress ya estaba instalado."
else
  wp core install --url="$WP_URL" --title="Revela" --admin_user="$WP_USUARIO" \
    --admin_password="$WP_CLAVE" --admin_email="$WP_CORREO" --skip-email
  wp option update blogdescription "La noticia es solo el principio."
  wp user update "$WP_USUARIO" --display_name="Redacción" --nickname="Redacción" --user_nicename=redaccion --skip-email
  wp option update timezone_string "America/Mexico_City"
  wp option update date_format 'j \d\e F \d\e Y'
  wp option update time_format 'H:i'
  wp option update default_comment_status closed
  wp option update default_ping_status closed
  wp option update blog_public 0
  wp rewrite structure '/nota/%postname%/'
  # Contenido con el que llega WordPress.
  wp post delete 1 2 3 --force || true
fi

# Las maquetas instaladas antes de definir la marca tenían un nombre provisional.
if [ "$(wp option get blogname)" = "Cabecera" ]; then
  wp option update blogname "Revela"
  wp option update blogdescription "La noticia es solo el principio."
fi

# Se descargan de wordpress.org. Si no hay conexión, el portal abre y se reintenta en el próximo arranque.
wp language core is-installed es_MX || wp language core install es_MX || echo "AVISO: no se pudo descargar el español."
wp language core is-installed es_MX && wp site switch-language es_MX || true
wp plugin is-installed secure-custom-fields || wp plugin install secure-custom-fields || echo "AVISO: no se pudo descargar Secure Custom Fields."
wp plugin is-installed secure-custom-fields && wp plugin activate secure-custom-fields || true

wp plugin activate noticias-redaccion
wp theme activate noticias

if [ "$(wp option get noticias_ejemplo_cargado 2>/dev/null || true)" != "1" ]; then
  wp noticias ejemplo cargar
fi
wp rewrite flush

echo ""
echo "Listo. Portal: $WP_URL   Administración: $WP_URL/wp-admin   Usuario: $WP_USUARIO"
