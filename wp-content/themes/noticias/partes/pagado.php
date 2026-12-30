<?php
/** Aviso visible de contenido pagado. */
if ( ! noticias_es_pagado( get_the_ID() ) ) {
	return;
}
$quien = noticias_campo( 'patrocinador' );
?>
<p class="pagado"><strong><?php echo esc_html( noticias_etiqueta_pagado( get_the_ID() ) ); ?>.</strong>
	<?php echo $quien ? esc_html( "Pagado por $quien." ) : ''; ?></p>
