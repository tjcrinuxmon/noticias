</main>
<footer class="pie">
	<div class="caja">
		<div>
			<p class="nombre"><?php bloginfo( 'name' ); ?></p>
			<p><?php echo noticias_es_maqueta() ? 'Nombre, colores y contenido provisionales. La identidad se define con el director del medio.' : esc_html( get_bloginfo( 'description' ) ); ?></p>
		</div>
		<nav aria-label="Pie de página"><?php echo noticias_menu(); // phpcs:ignore ?></nav>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
