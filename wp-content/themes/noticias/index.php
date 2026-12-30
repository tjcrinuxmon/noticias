<?php
/** Listados: secciones, temas, lugares, entrevistas, investigaciones y búsqueda. */
get_header();

if ( is_search() ) {
	$titulo = 'Resultados de “' . get_search_query( false ) . '”';
} elseif ( is_404() ) {
	$titulo = 'Esta página no existe';
} elseif ( is_post_type_archive() ) {
	$titulo = post_type_archive_title( '', false );
} elseif ( is_category() || is_tag() || is_tax() ) {
	$titulo = single_term_title( '', false );
} elseif ( is_author() ) {
	$titulo = get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
} else {
	$titulo = 'Noticias';
}
$total = (int) $GLOBALS['wp_query']->found_posts;
?>
<div class="caja">
	<header class="lista-cabeza">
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
	<?php else : ?>
	<div class="vacio">
		<p><?php echo is_404() ? 'El enlace cambió o la nota se retiró. Prueba con el buscador o vuelve a la portada.' : 'No hay contenidos que mostrar. Prueba con otra palabra o revisa las secciones.'; ?></p>
		<p style="margin-top:20px"><a class="boton" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ir a la portada</a></p>
	</div>
	<?php endif; ?>
</div>
<?php
get_footer();
