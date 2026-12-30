<?php
/** Investigación: hallazgos, capítulos, documentos públicos y metodología. */
get_header();
the_post();

$documentos = noticias_documentos_publicos();
$capitulos  = noticias_relacionados( 'capitulos' );
?>
<article class="entrada caja <?php echo esc_attr( noticias_tono_de( get_post() ) ); ?>">
	<header>
		<?php echo noticias_seccion( get_post(), true ); // phpcs:ignore ?>
		<h1><?php the_title(); ?></h1>
		<p class="bajada"><?php echo esc_html( noticias_campo( 'bajada' ) ); ?></p>
	</header>
	<?php get_template_part( 'partes/firma' ); ?>
	<?php noticias_foto(); ?>
	<div class="columnas">
		<div class="cuerpo">
			<?php if ( noticias_campo( 'hallazgos' ) ) : ?>
			<section>
				<h2 class="subtitulo">Hallazgos</h2>
				<ul class="hallazgos" style="padding:0;list-style:none">
					<?php foreach ( noticias_campo( 'hallazgos' ) as $h ) : ?>
						<li><span><?php echo esc_html( $h['texto'] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php endif; ?>
			<?php the_content(); ?>
			<?php if ( noticias_campo( 'metodologia' ) ) : ?>
				<h2>Metodología</h2>
				<p><?php echo nl2br( esc_html( noticias_campo( 'metodologia' ) ) ); ?></p>
			<?php endif; ?>
			<?php if ( noticias_campo( 'equipo' ) ) : ?>
				<p class="chico">Equipo: <?php echo esc_html( noticias_campo( 'equipo' ) ); ?></p>
			<?php endif; ?>
			<?php get_template_part( 'partes/temas' ); ?>
		</div>
		<aside class="lado">
			<?php if ( $documentos ) : ?>
			<section class="documentos">
				<h2 class="titulo-bloque">Documentos</h2>
				<ul>
					<?php foreach ( $documentos as $d ) : ?>
						<?php $archivo = wp_get_attachment_url( (int) noticias_campo( 'archivo', $d->ID ) ); ?>
						<li>
							<strong><?php echo $archivo ? sprintf( '<a href="%s">%s</a>', esc_url( $archivo ), esc_html( get_the_title( $d ) ) ) : esc_html( get_the_title( $d ) ); ?></strong>
							<p class="chico"><?php echo esc_html( noticias_campo( 'origen', $d->ID ) ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php endif; ?>
			<?php if ( $capitulos ) : ?>
			<section class="renglones">
				<h2 class="titulo-bloque" style="margin-bottom:16px">Capítulos</h2>
				<?php
				foreach ( $capitulos as $c ) {
					noticias_tarjeta( $c, '', false );
				}
				?>
			</section>
			<?php endif; ?>
			<?php noticias_espacio( 'lateral' ); ?>
		</aside>
	</div>
</article>
<?php
get_footer();
