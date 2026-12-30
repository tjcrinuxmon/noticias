<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add('con-js')</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="oculto saltar" href="#contenido">Ir al contenido</a>
<?php if ( noticias_es_maqueta() ) : ?>
	<p class="maqueta">Maqueta de diseño. Noticias, personas y declaraciones son ficticias.</p>
<?php endif; ?>
<header class="cabeza">
	<div class="caja">
		<p class="chico fecha"><?php echo esc_html( noticias_fecha( time(), true, true ) ); ?></p>
		<div class="marca">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><picture>
				<source media="(max-width: 860px)" srcset="<?php echo esc_url( noticias_archivo( 'marca/logo-corto-color.svg' ) ); ?>">
				<img src="<?php echo esc_url( noticias_archivo( 'marca/logo-completo-color.svg' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			</picture></a>
		</div>
		<button class="abrir" type="button" aria-expanded="false" aria-controls="menu">Menú</button>
		<?php get_search_form(); ?>
		<nav class="menu" id="menu" aria-label="Secciones"><?php echo noticias_menu(); // phpcs:ignore ?></nav>
	</div>
</header>
<main id="contenido">
