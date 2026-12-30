<?php
/**
 * Tipos de contenido. Las notas son las entradas normales de WordPress,
 * para que cualquier plugin las reconozca.
 */

defined( 'ABSPATH' ) || exit;

/** Tipos con página propia en el portal. */
const NOTICIAS_TIPOS_PUBLICOS = array( 'post', 'entrevista', 'investigacion' );

/** Tipos internos con permisos propios: un rol editorial no los ve si no se le otorgan. */
const NOTICIAS_TIPOS_RESERVADOS = array(
	'documento' => 'documentos',
	'convenio'  => 'convenios',
	'pieza'     => 'piezas',
);

function noticias_etiquetas( string $uno, string $varios, bool $femenino ): array {
	$nuevo = $femenino ? 'nueva' : 'nuevo';
	$todos = $femenino ? 'Todas las' : 'Todos los';
	$no    = $femenino ? 'ninguna' : 'ningún';
	$min   = mb_strtolower( $uno );
	return array(
		'name'               => $varios,
		'singular_name'      => $uno,
		'menu_name'          => $varios,
		'add_new'            => "Agregar $nuevo",
		'add_new_item'       => "Agregar $nuevo $min",
		'edit_item'          => "Editar $min",
		'new_item'           => ucfirst( $nuevo ) . " $min",
		'view_item'          => "Ver $min",
		'search_items'       => 'Buscar ' . mb_strtolower( $varios ),
		'not_found'          => "No se encontró $no $min.",
		'not_found_in_trash' => "No hay $no $min en la papelera.",
		'all_items'          => "$todos " . mb_strtolower( $varios ),
	);
}

function noticias_registrar_tipos(): void {
	$publico = array(
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => true,
		'map_meta_cap' => true,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions' ),
		'taxonomies'   => array( 'category', 'post_tag', 'lugar' ),
	);

	register_post_type(
		'entrevista',
		array_merge(
			$publico,
			array(
				'labels'        => noticias_etiquetas( 'Entrevista', 'Entrevistas', true ),
				'menu_icon'     => 'dashicons-microphone',
				'menu_position' => 6,
				'has_archive'   => 'entrevistas',
				'rewrite'       => array( 'slug' => 'entrevistas', 'with_front' => false ),
			)
		)
	);

	register_post_type(
		'investigacion',
		array_merge(
			$publico,
			array(
				'labels'        => noticias_etiquetas( 'Investigación', 'Investigaciones', true ),
				'menu_icon'     => 'dashicons-search',
				'menu_position' => 7,
				'has_archive'   => 'investigaciones',
				'rewrite'       => array( 'slug' => 'investigaciones', 'with_front' => false ),
			)
		)
	);

	// Internos: sin dirección pública ni salida por la API.
	$interno = array(
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => false,
		'map_meta_cap' => true,
		'supports'     => array( 'title', 'author' ),
	);

	register_post_type(
		'invitado',
		array_merge(
			$interno,
			array(
				'labels'       => noticias_etiquetas( 'Invitado', 'Invitados', false ),
				'show_in_menu' => 'edit.php?post_type=entrevista',
				'supports'     => array( 'title', 'thumbnail' ),
			)
		)
	);

	$reservados = array(
		'documento' => array( noticias_etiquetas( 'Documento', 'Documentos', false ), 'dashicons-media-document', 8 ),
		'convenio'  => array( noticias_etiquetas( 'Convenio', 'Convenios', false ), 'dashicons-businessperson', 30 ),
		'pieza'     => array( noticias_etiquetas( 'Pieza para redes', 'Piezas para redes', true ), 'dashicons-share', 31 ),
	);
	foreach ( $reservados as $tipo => list( $etiquetas, $icono, $posicion ) ) {
		register_post_type(
			$tipo,
			array_merge(
				$interno,
				array(
					'labels'          => $etiquetas,
					'menu_icon'       => $icono,
					'menu_position'   => $posicion,
					'capability_type' => array( $tipo, NOTICIAS_TIPOS_RESERVADOS[ $tipo ] ),
				)
			)
		);
	}
}
add_action( 'init', 'noticias_registrar_tipos' );

/** El rol técnico es el único con acceso a los tipos reservados hasta que se definan los roles editoriales. */
function noticias_dar_permisos_tecnico(): void {
	$rol = get_role( 'administrator' );
	if ( ! $rol ) {
		return;
	}
	foreach ( array_keys( NOTICIAS_TIPOS_RESERVADOS ) as $tipo ) {
		foreach ( (array) get_post_type_object( $tipo )->cap as $clave => $permiso ) {
			// Los permisos en singular los resuelve WordPress; no se otorgan a un rol.
			if ( ! in_array( $clave, array( 'edit_post', 'read_post', 'delete_post', 'read' ), true ) ) {
				$rol->add_cap( $permiso );
			}
		}
	}
}

/** "Entradas" pasa a llamarse "Notas" en la administración. */
add_filter(
	'post_type_labels_post',
	static function ( $etiquetas ) {
		foreach ( noticias_etiquetas( 'Nota', 'Notas', true ) as $clave => $texto ) {
			$etiquetas->$clave = $texto;
		}
		$etiquetas->name_admin_bar = 'Nota';
		return $etiquetas;
	}
);
