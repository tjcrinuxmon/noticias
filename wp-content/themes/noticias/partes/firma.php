<?php
/** Autor, fecha y enlaces para compartir. */
$url    = rawurlencode( (string) get_permalink() );
$titulo = rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES ) );
?>
<div class="firma">
	<p>
		Por <strong><?php the_author(); ?></strong>,
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( noticias_fecha( (int) get_post_timestamp(), true ) . ', ' . get_the_time( 'H:i' ) ); ?></time>
		<?php if ( get_the_modified_time( 'U' ) - get_the_time( 'U' ) > DAY_IN_SECONDS && ! noticias_es_maqueta() ) : ?>
			(actualizada el <?php echo esc_html( noticias_fecha( (int) get_post_timestamp( null, 'modified' ) ) ); ?>)
		<?php endif; ?>
	</p>
	<div class="compartir">
		<a href="https://wa.me/?text=<?php echo esc_attr( "$titulo%20$url" ); ?>" target="_blank" rel="noopener">WhatsApp</a>
		<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $url ); ?>" target="_blank" rel="noopener">Facebook</a>
		<a href="https://x.com/intent/post?text=<?php echo esc_attr( "$titulo&url=$url" ); ?>" target="_blank" rel="noopener">X</a>
		<button type="button" data-copiar="<?php echo esc_url( get_permalink() ); ?>" hidden>Copiar enlace</button>
	</div>
</div>
