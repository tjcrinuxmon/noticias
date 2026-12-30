<?php
/**
 * Secciones, temas y lugares, compartidos por notas, entrevistas e investigaciones.
 * Secciones y temas son las categorías y etiquetas de WordPress con otro nombre,
 * para que los plugins de SEO y del flujo editorial las usen sin adaptaciones.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'register_taxonomy_args',
	static function ( array $args, string $taxonomia ): array {
		$nombres = array(
			'category' => array( 'Secciones', 'Sección', 'seccion', true ),
			'post_tag' => array( 'Temas', 'Tema', 'tema', false ),
		);
		if ( isset( $nombres[ $taxonomia ] ) ) {
			list( $varios, $uno, $slug, $jerarquica ) = $nombres[ $taxonomia ];

			$args['labels']  = noticias_etiquetas_clasificacion( $varios, $uno, 'post_tag' !== $taxonomia );
			$args['rewrite'] = array( 'slug' => $slug, 'with_front' => false, 'hierarchical' => $jerarquica );
		}
		return $args;
	},
	10,
	2
);

function noticias_etiquetas_clasificacion( string $varios, string $uno, bool $femenino ): array {
	$min = mb_strtolower( $uno );
	return array(
		'name'          => $varios,
		'singular_name' => $uno,
		'menu_name'     => $varios,
		'all_items'     => ( $femenino ? 'Todas las ' : 'Todos los ' ) . mb_strtolower( $varios ),
		'edit_item'     => "Editar $min",
		'view_item'     => "Ver $min",
		'update_item'   => "Actualizar $min",
		'add_new_item'  => ( $femenino ? 'Agregar nueva ' : 'Agregar nuevo ' ) . $min,
		'new_item_name' => "Nombre de $min",
		'search_items'  => 'Buscar ' . mb_strtolower( $varios ),
	);
}

function noticias_registrar_clasificacion(): void {
	register_taxonomy(
		'lugar',
		NOTICIAS_TIPOS_PUBLICOS,
		array(
			'labels'            => noticias_etiquetas_clasificacion( 'Lugares', 'Lugar', false ),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'lugar', 'with_front' => false, 'hierarchical' => true ),
		)
	);
}
add_action( 'init', 'noticias_registrar_clasificacion' );

/** Las páginas de sección, tema, autor y búsqueda reúnen los tres tipos públicos, no solo notas. */
add_action(
	'pre_get_posts',
	static function ( WP_Query $consulta ): void {
		if ( is_admin() || ! $consulta->is_main_query() ) {
			return;
		}
		$es_busqueda = $consulta->is_search() && ! $consulta->get( 'post_type' );
		if ( $es_busqueda || $consulta->is_category() || $consulta->is_tag() || $consulta->is_tax( 'lugar' ) || $consulta->is_author() ) {
			$consulta->set( 'post_type', NOTICIAS_TIPOS_PUBLICOS );
		}
	}
);
