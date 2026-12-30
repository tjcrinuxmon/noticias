<?php
/** Accesos de portada: un cuadro por formato. */
$canales = array(
	array( 'Entrevistas', 'entrevista', get_post_type_archive_link( 'entrevista' ), 'entrevistas' ),
	array( 'Investigación', 'investigacion', get_post_type_archive_link( 'investigacion' ), 'investigacion' ),
	array( 'Noticias', 'local', home_url( '/noticias/' ), 'noticias' ),
	array( 'Podcast', 'podcast', home_url( '/podcast/' ), 'podcast' ),
);
?>
<nav class="caja" aria-label="Formatos">
	<ul class="canales">
		<?php foreach ( $canales as list( $nombre, $tono, $url, $foto ) ) : ?>
		<li class="<?php echo esc_attr( noticias_tono( $tono ) ); ?>">
			<a class="cinta" href="<?php echo esc_url( $url ); ?>">
				<img class="logo" src="<?php echo esc_url( noticias_archivo( 'marca/logo-corto-color-sobre-oscuro.svg' ) ); ?>" alt="" loading="lazy">
				<strong><?php echo esc_html( $nombre ); ?></strong>
				<?php if ( noticias_es_maqueta() ) : ?>
					<img src="<?php echo esc_url( noticias_archivo( "muestra/$foto.jpg" ) ); ?>" alt="" loading="lazy">
				<?php endif; ?>
			</a>
		</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( noticias_es_maqueta() ) : ?>
		<p class="chico">Fotos de muestra generadas con IA.</p>
	<?php endif; ?>
</nav>
