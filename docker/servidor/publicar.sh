#!/bin/bash
# Publica la maqueta en un servidor que ya aloja otros sitios.
#
#   bash publicar.sh revisar    Solo lee y muestra cómo está el servidor.
#   bash publicar.sh publicar   Revisa y, si es seguro, instala la maqueta.
#
# No reinicia el servidor ni edita la configuración de otros sitios: agrega un
# archivo para el subdominio y, si algo sale mal, lo retira.
set -uo pipefail

DOMINIO=${DOMINIO:-noticias.systembe.tech}
# El nombre empieza con zz para cargar al final y no volverse el sitio por omisión.
VECINOS=${VECINOS:-"systembe.tech www.systembe.tech sicodeaj.org www.sicodeaj.org comisiones.sicodeaj.org staging.sicodeaj.org"}
REPO=${REPO:-https://github.com/tjcrinuxmon/noticias.git}
RAMA=${RAMA:-claude/project-thread-6r5r04}
CARPETA=/opt/noticias
RETO=/var/www/noticias-reto
MODO=${1:-revisar}
SITIO=""

paso()  { printf '\n== %s\n' "$*"; }
alto()  { printf '\nALTO: %s\nCopia todo este texto y mándaselo a Claude.\n' "$*"; exit 1; }
# Respuesta de un sitio pedida a este mismo servidor: código, tamaño y destino.
pulso() { curl -ksS -m 20 -o /dev/null -w '%{http_code} %{redirect_url}' --resolve "$1:443:127.0.0.1" "https://$1/" 2>/dev/null || true; }
vecinos() { for v in $VECINOS; do printf '%s %s\n' "$v" "$(pulso "$v")"; done; }

[ "$(id -u)" = 0 ] || alto "hay que ejecutarlo como root."

paso "Servidor"
. /etc/os-release; echo "$PRETTY_NAME"
free -h | sed -n 1,2p
df -h / | tail -1
echo "Puertos en uso:"; ss -ltnpH | awk '{print $4, $6}' | sort -u
if command -v docker >/dev/null; then docker ps --format 'Contenedor: {{.Names}} {{.Ports}}'; else echo "Docker: no instalado"; fi
DUENO=$(ss -ltnpH 'sport = :443' | grep -o '"[^"]*"' | head -1 | tr -d '"')
echo "Atiende el puerto 443: ${DUENO:-nadie}"

if [ "$DUENO" = nginx ] && command -v nginx >/dev/null; then
  VOLCADO=$(nginx -T 2>/dev/null)
  echo "Sitios en Nginx:"
  printf '%s\n' "$VOLCADO" | grep -E '^# configuration file|^\s*(server_name|listen)\s' | grep -vE 'mime.types|fastcgi|modules-enabled'
  if printf '%s\n' "$VOLCADO" | grep -qE 'include\s+/etc/nginx/sites-enabled/\*;'; then SITIO=/etc/nginx/sites-enabled/zz-noticias-maqueta
  elif printf '%s\n' "$VOLCADO" | grep -qE 'include\s+/etc/nginx/(sites-enabled|conf\.d)/\*\.conf;'; then
    SITIO=$(printf '%s\n' "$VOLCADO" | grep -oE '/etc/nginx/(sites-enabled|conf\.d)/\*\.conf' | head -1 | sed 's/\*/zz-noticias-maqueta/')
  fi
fi

paso "Sitios que se conservan"
ANTES=$(vecinos); echo "$ANTES"

if [ "$MODO" != publicar ]; then echo; echo "Revisión terminada. No se cambió nada."; exit 0; fi

# ---------- Condiciones para continuar; hasta aquí no se ha cambiado nada ----------
[ "$DUENO" = nginx ] || alto "los sitios no usan Nginx directamente (443: ${DUENO:-nadie}). No se cambió nada."
[ -n "$SITIO" ] || alto "no reconozco dónde agrega sitios este Nginx. No se cambió nada."
nginx -t 2>/dev/null || alto "la configuración actual de Nginx ya tiene un error. No se cambió nada."
if [ ! -e "$SITIO" ] && printf '%s\n' "$VOLCADO" | grep -qE "server_name[^;]*\s$DOMINIO[ ;]"; then alto "$DOMINIO ya existe en Nginx. No se cambió nada."; fi
[ "$(df --output=avail -BG / | tail -1 | tr -dc 0-9)" -ge 10 ] || alto "hay menos de 10 GB libres. No se cambió nada."
[ "$(free -m | awk '/^Mem/{print $7}')" -ge 3000 ] || alto "hay menos de 3 GB de memoria disponible. No se cambió nada."
if [ -e "$CARPETA" ] && [ ! -d "$CARPETA/.git" ]; then alto "$CARPETA ya existe y no es la maqueta. No se cambió nada."; fi

retirar() {
  rm -f "$SITIO"
  nginx -t 2>/dev/null && systemctl reload nginx
}

paso "Programas necesarios"
# needrestart en modo lista: instalar no debe reiniciar servicios de otros sitios.
export DEBIAN_FRONTEND=noninteractive NEEDRESTART_MODE=l
FALTAN=""
command -v git >/dev/null || FALTAN="$FALTAN git"
command -v docker >/dev/null || FALTAN="$FALTAN docker.io docker-compose-v2"
command -v certbot >/dev/null || FALTAN="$FALTAN certbot"
if [ -n "$FALTAN" ]; then
  echo "Se instala:$FALTAN"
  apt-get update -q >/dev/null && apt-get install -yq --no-install-recommends --no-upgrade $FALTAN || alto "no se pudieron instalar programas."
fi
docker compose version >/dev/null 2>&1 || alto "este Docker no incluye Compose."

paso "Código"
if [ -d "$CARPETA/.git" ]; then
  git -C "$CARPETA" fetch -q origin "$RAMA" && git -C "$CARPETA" checkout -q -B maqueta FETCH_HEAD || alto "no se pudo actualizar el código."
else
  git clone -q --branch "$RAMA" "$REPO" "$CARPETA" || alto "no se pudo descargar el código."
fi
cd "$CARPETA" || exit 1

clave() { openssl rand -hex 32 | cut -c1-"$1"; }
if [ ! -f .env ]; then
  PUERTO=18080
  while ss -ltnH "sport = :$PUERTO" | grep -q .; do PUERTO=$((PUERTO + 1)); done
  umask 077
  cat > .env <<FIN
COMPOSE_FILE=compose.yaml:compose.servidor.yaml
PUERTO=$PUERTO
WP_URL=https://$DOMINIO
WP_USUARIO=tecnico
WP_CLAVE=$(clave 24)
WP_CORREO=tecnico@example.com
BD_CLAVE=$(clave 32)
BD_CLAVE_ROOT=$(clave 32)
MAQUETA_USUARIO=maqueta
MAQUETA_CLAVE=$(clave 12)
FIN
  umask 022
fi
leer() { sed -n "s/^$1=//p" .env; }
PUERTO=$(leer PUERTO); USUARIO=$(leer MAQUETA_USUARIO); CLAVE=$(leer MAQUETA_CLAVE)
printf '%s:%s\n' "$USUARIO" "$(openssl passwd -apr1 "$CLAVE")" > .acceso
# Nginx corre en el contenedor con otro usuario; el archivo solo guarda la huella.
chmod 644 .acceso

paso "Maqueta (la primera vez tarda unos minutos)"
docker compose up -d --quiet-pull || alto "no arrancaron los contenedores."
docker compose wait instalador >/dev/null 2>&1
docker compose logs --no-log-prefix instalador | grep -E '^(Listo|AVISO|ERROR)'
interno() { curl -s -m 20 -o /dev/null -w '%{http_code}' "$@" -H "Host: $DOMINIO" -H 'X-Forwarded-Proto: https' "http://127.0.0.1:$PUERTO/"; }
[ "$(interno)" = 401 ] || alto "la maqueta no pide contraseña; no se publicó."
[ "$(interno -u "$USUARIO:$CLAVE")" = 200 ] || alto "la maqueta no responde; no se publicó."

paso "Subdominio"
mkdir -p "$RETO"
CERT=/etc/letsencrypt/live/$DOMINIO
escribir() {
  cat > "$SITIO" <<FIN
# Maqueta del portal de noticias. Para retirarla: borrar este archivo y recargar Nginx.
server {
    listen 80;
    server_name $DOMINIO;
    location /.well-known/acme-challenge/ { root $RETO; }
    location / { return 301 https://\$host\$request_uri; }
}
FIN
  [ -f "$CERT/fullchain.pem" ] && cat >> "$SITIO" <<FIN
server {
    listen 443 ssl;
    server_name $DOMINIO;
    ssl_certificate $CERT/fullchain.pem;
    ssl_certificate_key $CERT/privkey.pem;
    client_max_body_size 64m;
    location / {
        proxy_pass http://127.0.0.1:$PUERTO;
        proxy_set_header Host \$host;
        proxy_set_header X-Real-IP \$remote_addr;
        proxy_set_header X-Forwarded-For \$proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto https;
        proxy_read_timeout 120s;
    }
}
FIN
  nginx -t 2>/dev/null && systemctl reload nginx
}
escribir || { retirar; alto "Nginx no aceptó el subdominio; se retiró."; }
if [ ! -f "$CERT/fullchain.pem" ]; then
  sleep 2
  certbot certonly --webroot -w "$RETO" -d "$DOMINIO" --non-interactive --agree-tos --register-unsafely-without-email \
    --deploy-hook 'systemctl reload nginx' || { retirar; alto "no se obtuvo el certificado; se retiró el subdominio."; }
  escribir || { retirar; alto "Nginx no aceptó el certificado; se retiró el subdominio."; }
fi
sleep 2

paso "Comprobación"
publico() { curl -sS -m 20 -o /dev/null -w '%{http_code}' --resolve "$DOMINIO:443:127.0.0.1" "$@" "https://$DOMINIO/"; }
SIN=$(publico); CON=$(publico -u "$USUARIO:$CLAVE")
echo "Sin contraseña: $SIN   Con contraseña: $CON"
[ "$SIN" = 401 ] && [ "$CON" = 200 ] || { retirar; alto "el subdominio no respondió como se esperaba; se retiró."; }
DESPUES=$(vecinos); echo "$DESPUES"
[ "$ANTES" = "$DESPUES" ] || { retirar; alto "otro sitio respondió distinto que al inicio; se retiró el subdominio."; }
echo "Los demás sitios responden igual que antes."

cat <<FIN

LISTO: https://$DOMINIO
  Para verla:       usuario $USUARIO   contraseña $CLAVE
  Administración:   https://$DOMINIO/wp-admin   usuario $(leer WP_USUARIO)   contraseña $(leer WP_CLAVE)

Guarda estas contraseñas. No hace falta que se las mandes a Claude; también quedan en $CARPETA/.env.
FIN
