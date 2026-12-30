<?php
/** Portada. */
get_header();

$base    = array( 'post_type' => array( 'post', 'entrevista', 'investigacion' ), 'post_status' => 'publish' );
$abre    = noticias_portada();
$ultimas = get_posts( array( 'posts_per_page' => 7 ) + $base );
$charlas = get_posts( array( 'post_type' => 'entrevista', 'posts_per_page' => 3 ) );
$inv     = get_posts( array( 'post_type' => 'investigacion', 'posts_per_page' => 1 ) )[0] ?? null;

$secciones = array();
foreach ( noticias_secciones() as $s ) {
	$notas = get_posts( array( 'category' => $s->term_id, 'posts_per_page' => 4, 'post__not_in' => array_column( array_slice( $abre, 0, 1 ), 'ID' ) ) );
	// La que abre el carrusel no se repite en su sección. Encabeza la nota más reciente con foto que no sea pagada.
	usort( $notas, static fn( $a, $b ) => ( has_post_thumbnail( $b ) && ! noticias_es_pagado( $b->ID ) ) <=> ( has_post_thumbnail( $a ) && ! noticias_es_pagado( $a->ID ) ) );
	if ( $notas ) {
		$secciones[] = array( $s, $notas );
	}
}
?>
<h1 class="oculto"><?php bloginfo( 'name' ); ?>: portada</h1>
<div class="caja">
	<?php noticias_espacio( 'superior' ); ?>
	<div class="apertura">
		<?php if ( $abre ) : ?>
		<section class="carrusel" aria-label="Lo más importante">
			<ul tabindex="0" aria-label="Notas principales">
				<?php foreach ( $abre as $i => $p ) : ?>
				<li>
					<article class="cinta <?php echo esc_attr( noticias_tono_de( $p ) ); ?>">
						<?php echo get_the_post_thumbnail( $p, 'large', array( 'sizes' => '(max-width: 860px) 100vw, 830px', 'loading' => $i ? 'lazy' : 'eager', 'fetchpriority' => $i ? 'auto' : 'high' ) ); ?>
						<div class="texto">
							<?php echo noticias_es_pagado( $p->ID ) ? '<p class="etiqueta">' . esc_html( noticias_etiqueta_pagado( $p->ID ) ) . '</p>' : noticias_seccion( $p ); // phpcs:ignore ?>
							<h2><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h2>
							<p><?php echo esc_html( noticias_campo( 'bajada', $p->ID ) ); ?></p>
						</div>
					</article>
				</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( count( $abre ) > 1 ) : ?>
			<div class="mandos" hidden>
				<button type="button" data-paso="-1" aria-label="Nota anterior">←</button>
				<span aria-live="polite">1 de <?php echo count( $abre ); ?></span>
				<button type="button" data-paso="1" aria-label="Nota siguiente">→</button>
			</div>
			<?php endif; ?>
		</section>
		<?php endif; ?>
		<section class="ultimas">
			<h2 class="titulo-bloque">Últimas noticias</h2>
			<ol>
				<?php foreach ( $ultimas as $p ) : ?>
				<li class="<?php echo esc_attr( noticias_tono_de( $p ) ); ?>">
					<time datetime="<?php echo esc_attr( get_the_date( 'c', $p ) ); ?>"><?php echo esc_html( get_the_time( 'H:i', $p ) ); ?></time>
					<div>
						<?php if ( noticias_es_pagado( $p->ID ) ) : ?>
							<p class="etiqueta"><?php echo esc_html( noticias_etiqueta_pagado( $p->ID ) ); ?></p>
						<?php endif; ?>
						<h3><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
					</div>
				</li>
				<?php endforeach; ?>
			</ol>
		</section>
	</div>
</div>

<?php get_template_part( 'partes/canales' ); ?>

<?php if ( $charlas ) : ?>
	<?php
	$p        = $charlas[0];
	$invitado = (int) noticias_campo( 'invitado', $p->ID );
	?>
<section class="franja cinta tono tono-entrevista">
	<div class="caja">
		<div class="franja-cabeza">
			<h2>Entrevistas</h2>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'entrevista' ) ); ?>">Ver todas</a>
		</div>
		<article class="principal">
			<a class="video" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true">
				<?php echo get_the_post_thumbnail( $p, 'large', array( 'sizes' => '(max-width: 860px) 92vw, 690px', 'alt' => '' ) ); ?>
				<?php if ( noticias_campo( 'duracion', $p->ID ) ) : ?>
					<span class="minuto">▶ <?php echo esc_html( noticias_campo( 'duracion', $p->ID ) ); ?></span>
				<?php endif; ?>
			</a>
			<div>
				<?php if ( $invitado ) : ?>
					<p class="seccion"><?php echo esc_html( get_the_title( $invitado ) ); ?></p>
				<?php endif; ?>
				<h3><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
				<p><?php echo esc_html( noticias_campo( 'bajada', $p->ID ) ); ?></p>
				<ul class="citas-breves">
					<?php foreach ( array_slice( noticias_campo( 'citas', $p->ID ), 0, 3 ) as $cita ) : ?>
						<?php if ( ! str_contains( mb_strtolower( get_the_title( $p ) ), mb_strtolower( rtrim( $cita['texto'], '.' ) ) ) ) : ?>
					<li><a class="minuto" href="<?php echo esc_url( get_permalink( $p ) . '#' . noticias_ancla( $cita['tiempo'] ) ); ?>"><?php echo esc_html( $cita['tiempo'] ); ?></a><span><?php echo esc_html( $cita['texto'] ); ?></span></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<?php if ( noticias_es_pagado( $p->ID ) ) : ?>
					<p class="chico">Con el patrocinio de <?php echo esc_html( noticias_campo( 'patrocinador', $p->ID ) ); ?></p>
				<?php endif; ?>
			</div>
		</article>
		<?php if ( count( $charlas ) > 1 ) : ?>
		<div class="otras">
			<?php
			foreach ( array_slice( $charlas, 1 ) as $otra ) {
				noticias_tarjeta( $otra, 'acostada' );
			}
			?>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<div class="caja">
	<?php if ( $secciones ) : ?>
		<?php list( $s, $notas ) = array_shift( $secciones ); ?>
	<section class="bloque">
		<h2 class="titulo-seccion <?php echo esc_attr( noticias_tono( $s->slug ) ); ?>"><a href="<?php echo esc_url( get_category_link( $s ) ); ?>"><?php echo esc_html( $s->name ); ?></a></h2>
		<div class="reparto">
			<?php noticias_tarjeta( $notas[0], 'grande' ); ?>
			<div class="renglones">
				<?php
				foreach ( array_slice( $notas, 1 ) as $n ) {
					noticias_tarjeta( $n, '', false );
				}
				?>
			</div>
			<?php noticias_espacio( 'lateral' ); ?>
		</div>
	</section>
	<?php endif; ?>
</div>

<?php if ( $inv ) : ?>
<section class="expediente cinta tono tono-investigacion">
	<div class="caja">
		<?php echo get_the_post_thumbnail( $inv, 'large', array( 'sizes' => '(max-width: 860px) 92vw, 600px' ) ); ?>
		<div>
			<p class="seccion tono-investigacion"><a href="<?php echo esc_url( get_post_type_archive_link( 'investigacion' ) ); ?>">Investigación</a></p>
			<h2><a href="<?php echo esc_url( get_permalink( $inv ) ); ?>"><?php echo esc_html( get_the_title( $inv ) ); ?></a></h2>
			<ul class="hallazgos">
				<?php foreach ( array_slice( noticias_campo( 'hallazgos', $inv->ID ), 0, 3 ) as $h ) : ?>
					<li><span><?php echo esc_html( $h['texto'] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<a class="boton" href="<?php echo esc_url( get_permalink( $inv ) ); ?>">Leer la investigación</a>
		</div>
	</div>
</section>
<?php endif; ?>

<div class="caja">
	<div class="par">
		<?php foreach ( $secciones as list( $s, $notas ) ) : ?>
		<section>
			<h2 class="titulo-seccion <?php echo esc_attr( noticias_tono( $s->slug ) ); ?>"><a href="<?php echo esc_url( get_category_link( $s ) ); ?>"><?php echo esc_html( $s->name ); ?></a></h2>
			<?php noticias_tarjeta( $notas[0], 'grande' ); ?>
			<div class="renglones">
				<?php
				foreach ( array_slice( $notas, 1, 2 ) as $n ) {
					noticias_tarjeta( $n, '', false );
				}
				?>
			</div>
		</section>
		<?php endforeach; ?>
	</div>
	<?php noticias_espacio( 'intermedio' ); ?>
</div>
<?php
get_footer();
