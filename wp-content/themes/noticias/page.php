<?php
/** Páginas fijas: quiénes somos, aviso de privacidad, contacto. */
get_header();
the_post();
?>
<article class="entrada caja">
	<header><h1><?php the_title(); ?></h1></header>
	<div class="cuerpo"><?php the_content(); ?></div>
</article>
<?php
get_footer();
