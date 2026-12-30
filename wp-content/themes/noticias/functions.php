<?php
/** Preparación del tema y funciones de presentación. Los datos vienen del plugin de redacción. */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'editor.css' );
		add_image_size( 'tarjeta', 800, 500, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$dir = get_template_directory();
		wp_enqueue_style( 'noticias', get_stylesheet_uri(), array(), (string) filemtime( "$dir/style.css" ) );
		wp_enqueue_script( 'noticias', get_template_directory_uri() . '/assets/portal.js', array(), (string) filemtime( "$dir/assets/portal.js" ), array( 'strategy' => 'defer' ) );
	}
);

// Sin el plugin no hay datos que mostrar: se avisa en vez de fallar a medias.
add_action(
	'template_redirect',
	static function (): void {
		if ( ! function_exists( 'noticias_campo' ) ) {
			wp_die( 'Falta activar el plugin "Noticias: redacción".', 'Portal sin configurar', array( 'response' => 503 ) );
		}
	}
);

function noticias_es_maqueta(): bool {
	return (bool) get_option( 'noticias_modo_maqueta' );
}

/** Dirección de un archivo de la marca o de muestra. */
function noticias_archivo( string $ruta ): string {
	return get_template_directory_uri() . '/assets/' . $ruta;
}

/** Clase con los colores de una sección; están en style.css. Una sección nueva sale en azul marino. */
function noticias_tono( string $slug ): string {
	$con_color = array( 'entrevista', 'investigacion', 'podcast', 'local', 'politica', 'economia', 'cultura', 'deportes' );
	return 'tono tono-' . ( in_array( $slug, $con_color, true ) ? $slug : 'neutro' );
}

/** Colores de un contenido según su tipo o su sección. */
function noticias_tono_de( WP_Post $p ): string {
	return noticias_tono( 'post' === $p->post_type ? ( get_the_category( $p->ID )[0]->slug ?? '' ) : $p->post_type );
}

/** Secciones en el orden de portada. */
function noticias_secciones(): array {
	static $secciones = null;
	if ( null === $secciones ) {
		$secciones = get_categories( array( 'hide_empty' => true, 'parent' => 0 ) );
		$orden     = static fn( WP_Term $s ): int => (int) get_term_meta( $s->term_id, 'orden', true ) ?: 99;
		usort( $secciones, static fn( $a, $b ) => array( $orden( $a ), $a->name ) <=> array( $orden( $b ), $b->name ) );
	}
	return $secciones;
}

/** Enlaces del menú: entrevistas, investigaciones y podcast primero, luego las secciones. */
function noticias_menu(): string {
	$html = '';
	foreach ( array( 'entrevista' => 'Entrevistas', 'investigacion' => 'Investigaciones' ) as $tipo => $nombre ) {
		$html .= noticias_enlace_menu( (string) get_post_type_archive_link( $tipo ), $nombre, ! get_query_var( 'canal' ) && ( is_post_type_archive( $tipo ) || is_singular( $tipo ) ), $tipo );
	}
	$html .= noticias_enlace_menu( home_url( '/podcast/' ), 'Podcast', 'podcast' === get_query_var( 'canal' ), 'podcast' );
	foreach ( noticias_secciones() as $s ) {
		$html .= noticias_enlace_menu( get_category_link( $s ), $s->name, is_category( $s->term_id ) || ( is_singular( 'post' ) && has_category( $s->term_id ) ), $s->slug );
	}
	return "<ul>$html</ul>";
}

function noticias_enlace_menu( string $url, string $nombre, bool $actual, string $tono ): string {
	return sprintf( '<li class="%s"><a href="%s"%s>%s</a></li>', esc_attr( noticias_tono( $tono ) ), esc_url( $url ), $actual ? ' aria-current="true"' : '', esc_html( $nombre ) );
}

/** Texto de sección o tipo que acompaña al titular. */
function noticias_seccion( WP_Post $p, bool $enlace = false ): string {
	$tipos = array( 'entrevista' => 'Entrevista', 'investigacion' => 'Investigación' );
	if ( isset( $tipos[ $p->post_type ] ) ) {
		$nombre = $tipos[ $p->post_type ];
		$url    = get_post_type_archive_link( $p->post_type );
	} else {
		$s = get_the_category( $p->ID )[0] ?? null;
		if ( ! $s ) {
			return '';
		}
		$nombre = $s->name;
		$url    = get_category_link( $s );
	}
	return sprintf( '<p class="seccion %s">%s</p>', esc_attr( noticias_tono_de( $p ) ), $enlace ? sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $nombre ) ) : esc_html( $nombre ) );
}

/** Fecha en español aunque no se haya podido descargar la traducción de WordPress. */
function noticias_fecha( int $momento, bool $con_anio = false, bool $con_dia = false ): string {
	$meses = array( 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );
	$dias  = array( 'domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado' );
	$texto = wp_date( 'j', $momento ) . ' de ' . $meses[ (int) wp_date( 'n', $momento ) - 1 ];
	if ( $con_dia ) {
		$texto = ucfirst( $dias[ (int) wp_date( 'w', $momento ) ] ) . ' ' . $texto;
	}
	return $con_anio ? $texto . ' de ' . wp_date( 'Y', $momento ) : $texto;
}

/** "Hace 3 horas" durante el primer día; después, la fecha. */
function noticias_hora( WP_Post $p ): string {
	$momento = (int) get_post_timestamp( $p );
	$minutos = intdiv( time() - $momento, 60 );
	$horas   = intdiv( $minutos, 60 );
	$texto   = match ( true ) {
		$minutos < 0 || $horas >= 24 => noticias_fecha( $momento, wp_date( 'Y', $momento ) !== wp_date( 'Y' ) ),
		$horas >= 1                  => "Hace $horas " . ( 1 === $horas ? 'hora' : 'horas' ),
		default                      => 'Hace ' . max( 1, $minutos ) . ( $minutos > 1 ? ' minutos' : ' minuto' ),
	};
	return sprintf( '<time datetime="%s">%s</time>', esc_attr( wp_date( 'c', $momento ) ), esc_html( $texto ) );
}

/** Aviso de contenido pagado: visible en tarjetas y en la página. */
function noticias_es_pagado( int $id ): bool {
	return in_array( noticias_campo( 'etiqueta_comercial', $id ), array( 'patrocinado', 'convenio' ), true );
}

function noticias_etiqueta_pagado( int $id ): string {
	return 'convenio' === noticias_campo( 'etiqueta_comercial', $id ) ? 'Convenio institucional' : 'Contenido patrocinado';
}

function noticias_tarjeta( WP_Post $p, string $clase = '', bool $foto = true ): void {
	$con_foto = $foto && has_post_thumbnail( $p );
	?>
	<article class="tarjeta <?php echo esc_attr( $clase . ( $con_foto ? '' : ' sin-foto' ) ); ?>">
		<?php echo $con_foto ? get_the_post_thumbnail( $p, 'tarjeta', array( 'sizes' => '(max-width: 620px) 92vw, 600px' ) ) : ''; ?>
		<div>
			<?php if ( noticias_es_pagado( $p->ID ) ) : ?>
				<p class="etiqueta"><?php echo esc_html( noticias_etiqueta_pagado( $p->ID ) ); ?></p>
			<?php else : ?>
				<?php echo noticias_seccion( $p ); // phpcs:ignore -- ya escapado. ?>
			<?php endif; ?>
			<h3><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
			<?php if ( str_contains( $clase, 'grande' ) && noticias_campo( 'bajada', $p->ID ) ) : ?>
				<p><?php echo esc_html( noticias_campo( 'bajada', $p->ID ) ); ?></p>
			<?php endif; ?>
			<p class="chico"><?php echo noticias_hora( $p ); // phpcs:ignore ?></p>
		</div>
	</article>
	<?php
}

/**
 * Espacio publicitario. En la maqueta muestra el hueco con su medida;
 * en producción lo llena el módulo comercial con el filtro noticias_espacio.
 */
function noticias_espacio( string $lugar ): void {
	$medidas  = array( 'superior' => array( '970 × 90', '320 × 100' ), 'lateral' => array( '300 × 250', '300 × 250' ), 'intermedio' => array( '970 × 90', '320 × 100' ) );
	$anuncio  = (string) apply_filters( 'noticias_espacio', '', $lugar );
	$muestra  = noticias_es_maqueta() ? vsprintf( 'Espacio publicitario<br><span class="en-ancho">%s</span><span class="en-celular">%s</span>', $medidas[ $lugar ] ) : '';
	$contenido = $anuncio ?: $muestra;
	if ( $contenido ) {
		printf( '<aside class="anuncio %s" aria-label="Publicidad"><div>%s</div></aside>', esc_attr( $lugar ), $contenido ); // phpcs:ignore
	}
}

/** Identificador de YouTube a partir de cualquiera de sus formatos de enlace. */
function noticias_id_youtube( string $url ): string {
	return preg_match( '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/))([\w-]{11})~', $url, $m ) ? $m[1] : '';
}

/** "12:48" => "minuto-12-48", para enlazar una cita con su tramo. */
function noticias_ancla( string $tiempo ): string {
	return 'minuto-' . sanitize_title( str_replace( ':', '-', trim( $tiempo ) ) );
}

function noticias_foto(): void {
	if ( ! has_post_thumbnail() ) {
		return;
	}
	$pie     = wp_get_attachment_caption( (int) get_post_thumbnail_id() );
	$credito = noticias_campo( 'credito_foto' );
	?>
	<figure class="foto">
		<?php the_post_thumbnail( 'full', array( 'sizes' => '(max-width: 1240px) 100vw, 1240px', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
		<?php if ( $pie || $credito ) : ?>
			<figcaption><?php echo esc_html( trim( $pie . ' ' . $credito ) ); ?></figcaption>
		<?php endif; ?>
	</figure>
	<?php
}

// Ícono de la pestaña, salvo que se elija otro en Ajustes > Generales.
add_action(
	'wp_head',
	static function (): void {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/svg+xml"><link rel="apple-touch-icon" href="%s">', esc_url( noticias_archivo( 'marca/icono-oscuro.svg' ) ), esc_url( noticias_archivo( 'marca/icono-180.png' ) ) );
		}
	}
);

// Mientras sea maqueta, los buscadores no deben indexar nada.
add_filter( 'wp_robots', static fn( array $r ): array => noticias_es_maqueta() ? array( 'noindex' => true, 'nofollow' => true ) : $r );
