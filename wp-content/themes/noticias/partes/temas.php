<?php
/** Temas y lugares del contenido. */
$terminos = array_merge( get_the_terms( get_the_ID(), 'post_tag' ) ?: array(), get_the_terms( get_the_ID(), 'lugar' ) ?: array() );
if ( $terminos ) :
	?>
<nav class="temas" aria-label="Temas">
	<?php foreach ( $terminos as $t ) : ?>
		<a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
	<?php endforeach; ?>
</nav>
<?php endif; ?>
