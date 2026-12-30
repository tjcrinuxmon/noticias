<?php
/** Listados: secciones, temas, lugares, entrevistas, investigaciones y búsqueda. */
get_header();

if ( is_search() ) {
	$titulo = 'Resultados de “' . get_search_query( false ) . '”';
} elseif ( is_404() ) {
	$titulo = 'Esta página no existe';
} elseif ( get_query_var( 'canal' ) ) {
	$titulo = 'podcast' === get_query_var( 'canal' ) ? 'Podcast' : 'Noticias';
} elseif ( is_post_type_archive() ) {
	$titulo = post_type_archive_title( '', false );
} elseif ( is_category() || is_tag() || is_tax() ) {
	$titulo = single_term_title( '', false );
} elseif ( is_author() ) {
	$titulo = get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
} else {
	$titulo = 'Noticias';
}
$objeto = get_queried_object();
$tono   = noticias_tono( get_query_var( 'canal' ) ?: ( $objeto instanceof WP_Post_Type ? $objeto->name : ( is_category() ? $objeto->slug : '' ) ) );
$total  = (int) $GLOBALS['wp_query']->found_posts;
?>
<div class="caja">
	<header class="lista-cabeza <?php echo esc_attr( $tono ); ?>">
		<h1><?php echo esc_html( $titulo ); ?></h1>
		<?php if ( is_search() ) : ?>
			<p class="chico"><?php echo esc_html( 1 === $total ? '1 resultado' : number_format_i18n( $total ) . ' resultados' ); ?></p>
		<?php elseif ( term_description() ) : ?>
			<div class="chico"><?php echo wp_kses_post( term_description() ); ?></div>
		<?php endif; ?>
	</header>
	<?php if ( ! is_404() && have_posts() ) : ?>
	<div class="lista-grande">
		<?php
		while ( have_posts() ) {
			the_post();
			noticias_tarjeta( get_post() );
		}
		?>
	</div>
		<?php the_posts_pagination( array( 'prev_text' => 'Anterior', 'next_text' => 'Siguiente', 'screen_reader_text' => 'Páginas' ) ); ?>
		<?php noticias_espacio( 'intermedio' ); ?>
	<?php else : ?>
	<div class="vacio">
		<p><?php echo esc_html(
			match ( true ) {
				is_404()                                 => 'El enlace cambió o la nota se retiró. Prueba con el buscador o vuelve a la portada.',
				'podcast' === get_query_var( 'canal' ) => 'Todavía no hay episodios. Aquí aparecen las entrevistas que tienen audio.',
				default                                  => 'No hay contenidos que mostrar. Prueba con otra palabra o revisa las secciones.',
			}
		); ?></p>
		<p style="margin-top:20px"><a class="boton" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ir a la portada</a></p>
	</div>
	<?php endif; ?>
</div>
<?php
get_footer();
