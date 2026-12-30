</main>
<footer class="pie">
	<div class="caja">
		<div>
			<img class="nombre" src="<?php echo esc_url( noticias_archivo( 'marca/logo-completo-sobre-oscuro.svg' ) ); ?>" alt="<?php echo esc_attr( trim( get_bloginfo( 'name' ) . '. ' . get_bloginfo( 'description' ) ) ); ?>" loading="lazy">
			<?php if ( noticias_es_maqueta() ) : ?>
				<p>Contenido provisional. San Ejemplo, sus noticias y sus personajes son ficticios.</p>
			<?php endif; ?>
		</div>
		<nav aria-label="Pie de página"><?php echo noticias_menu(); // phpcs:ignore ?></nav>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
