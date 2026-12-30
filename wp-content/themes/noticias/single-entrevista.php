<?php
/** Entrevista: video, citas con su minuto, ficha del invitado y transcripción. */
get_header();
the_post();

$invitado  = (int) noticias_campo( 'invitado' );
$video     = noticias_id_youtube( (string) noticias_campo( 'video_youtube' ) );
$audio     = wp_get_attachment_url( (int) noticias_campo( 'audio' ) );
$tramos    = noticias_campo( 'transcripcion' );
$citas     = noticias_campo( 'citas' );
$derivadas = noticias_relacionados( 'notas_derivadas' );
$minutos   = array_column( $tramos, 'tiempo' );
$grabada   = DateTimeImmutable::createFromFormat( '!Ymd', (string) noticias_campo( 'fecha_grabacion' ), wp_timezone() );
?>
<article class="tono tono-entrevista">
	<div class="estreno cinta">
		<div class="caja">
			<header>
				<p class="seccion"><a href="<?php echo esc_url( get_post_type_archive_link( 'entrevista' ) ); ?>">Entrevista</a><?php echo $invitado ? ' con ' . esc_html( get_the_title( $invitado ) ) : ''; ?></p>
				<h1><?php the_title(); ?></h1>
				<p class="bajada"><?php echo esc_html( noticias_campo( 'bajada' ) ); ?></p>
			</header>
			<div class="reproductor">
				<?php if ( $video ) : ?>
					<iframe src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr( $video ); ?>" title="Video de la entrevista" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
				<?php else : ?>
					<?php the_post_thumbnail( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
					<?php if ( noticias_es_maqueta() ) : ?>
						<p class="aviso">Aquí se integra el video de YouTube</p>
					<?php endif; ?>
				<?php endif; ?>
			</div>
			<p class="datos">
				<?php if ( noticias_campo( 'duracion' ) ) : ?>
					<span>Duración: <?php echo esc_html( noticias_campo( 'duracion' ) ); ?></span>
				<?php endif; ?>
				<?php if ( $grabada ) : ?>
					<span>Grabada el <?php echo esc_html( noticias_fecha( $grabada->getTimestamp(), true ) ); ?></span>
				<?php endif; ?>
				<?php if ( noticias_campo( 'credito_foto' ) ) : ?>
					<span><?php echo esc_html( noticias_campo( 'credito_foto' ) ); ?></span>
				<?php endif; ?>
			</p>
		</div>
	</div>
	<div class="caja">
		<?php get_template_part( 'partes/pagado' ); ?>
		<?php get_template_part( 'partes/firma' ); ?>
		<div class="columnas">
			<div class="cuerpo">
				<?php the_content(); ?>
				<?php if ( $citas ) : ?>
				<section class="citas" aria-label="Citas destacadas">
					<ul style="padding:0;list-style:none">
						<?php foreach ( $citas as $c ) : ?>
						<li>
							<p>“<?php echo esc_html( $c['texto'] ); ?>”</p>
							<?php if ( in_array( $c['tiempo'], $minutos, true ) ) : ?>
								<a href="#<?php echo esc_attr( noticias_ancla( $c['tiempo'] ) ); ?>"><span class="minuto"><?php echo esc_html( $c['tiempo'] ); ?></span> Leer en contexto</a>
							<?php elseif ( $c['tiempo'] ) : ?>
								<span class="minuto"><?php echo esc_html( $c['tiempo'] ); ?></span>
							<?php endif; ?>
						</li>
						<?php endforeach; ?>
					</ul>
				</section>
				<?php endif; ?>
				<?php if ( $audio || noticias_es_maqueta() ) : ?>
				<section class="podcast cinta tono-podcast">
					<h2>Escúchala como podcast</h2>
					<?php if ( $audio ) : ?>
						<audio controls preload="none" src="<?php echo esc_url( $audio ); ?>"></audio>
					<?php else : ?>
						<p class="aviso">Aquí se integra el audio de la entrevista</p>
					<?php endif; ?>
				</section>
				<?php endif; ?>
				<?php if ( $tramos ) : ?>
				<section>
					<h2 class="subtitulo" id="transcripcion">Transcripción</h2>
					<ol class="transcripcion" style="padding:0;list-style:none">
						<?php foreach ( $tramos as $t ) : ?>
						<li id="<?php echo esc_attr( noticias_ancla( $t['tiempo'] ) ); ?>" data-minuto="<?php echo esc_attr( $t['tiempo'] ); ?>">
							<span class="hora"><?php echo esc_html( $t['tiempo'] ); ?></span>
							<div><strong><?php echo esc_html( $t['voz'] ); ?></strong><?php echo nl2br( esc_html( $t['texto'] ) ); ?></div>
						</li>
						<?php endforeach; ?>
					</ol>
				</section>
				<?php endif; ?>
				<?php get_template_part( 'partes/temas' ); ?>
			</div>
			<aside class="lado">
				<?php if ( $invitado && 'publish' === get_post_status( $invitado ) ) : ?>
				<section class="ficha">
					<?php echo get_the_post_thumbnail( $invitado, 'medium_large', array( 'sizes' => '300px' ) ); ?>
					<h2><?php echo esc_html( get_the_title( $invitado ) ); ?></h2>
					<p class="chico"><?php echo esc_html( noticias_campo( 'cargo', $invitado ) ); ?></p>
					<p><?php echo esc_html( noticias_campo( 'semblanza', $invitado ) ); ?></p>
					<?php if ( noticias_campo( 'redes', $invitado ) ) : ?>
					<ul class="chico">
						<?php foreach ( noticias_campo( 'redes', $invitado ) as $red ) : ?>
							<li><a href="<?php echo esc_url( $red['enlace'] ); ?>" rel="noopener"><?php echo esc_html( $red['nombre'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
				</section>
				<?php endif; ?>
				<?php if ( $derivadas ) : ?>
				<section class="renglones">
					<h2 class="titulo-bloque" style="margin-bottom:16px">Notas de esta entrevista</h2>
					<?php
					foreach ( $derivadas as $d ) {
						noticias_tarjeta( $d, '', false );
					}
					?>
				</section>
				<?php endif; ?>
				<?php noticias_espacio( 'lateral' ); ?>
			</aside>
		</div>
	</div>
</article>
<?php
get_footer();
