<?php
/** Nota. */
get_header();
the_post();

$relacionadas = noticias_relacionados( 'notas_relacionadas' );
if ( ! $relacionadas ) {
	$relacionadas = get_posts( array( 'category__in' => wp_get_post_categories( get_the_ID() ), 'post__not_in' => array( get_the_ID() ), 'posts_per_page' => 3 ) );
}
?>
<article class="entrada caja <?php echo esc_attr( noticias_tono_de( get_post() ) ); ?>">
	<header>
		<?php echo noticias_seccion( get_post(), true ); // phpcs:ignore ?>
		<h1><?php the_title(); ?></h1>
		<?php if ( noticias_campo( 'bajada' ) ) : ?>
			<p class="bajada"><?php echo esc_html( noticias_campo( 'bajada' ) ); ?></p>
		<?php endif; ?>
	</header>
	<?php get_template_part( 'partes/pagado' ); ?>
	<?php get_template_part( 'partes/firma' ); ?>
	<?php noticias_foto(); ?>
	<div class="columnas">
		<div class="cuerpo">
			<?php the_content(); ?>
			<?php get_template_part( 'partes/temas' ); ?>
		</div>
		<aside class="lado">
			<?php noticias_espacio( 'lateral' ); ?>
			<?php if ( $relacionadas ) : ?>
			<section class="renglones">
				<h2 class="titulo-bloque" style="margin-bottom:16px">Sigue leyendo</h2>
				<?php
				foreach ( $relacionadas as $r ) {
					noticias_tarjeta( $r, '', false );
				}
				?>
			</section>
			<?php endif; ?>
		</aside>
	</div>
</article>
<?php
get_footer();
