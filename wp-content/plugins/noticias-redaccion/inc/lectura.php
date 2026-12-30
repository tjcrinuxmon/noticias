<?php
/**
 * Lectura y escritura de campos. Usa el mismo formato en que los guarda
 * Secure Custom Fields, así que el tema no depende de que ese plugin esté activo.
 */

defined( 'ABSPATH' ) || exit;

/** Valor de un campo. Los repetibles regresan una lista de filas. */
function noticias_campo( string $nombre, int $id = 0 ): mixed {
	$id    = $id ?: (int) get_the_ID();
	$campo = noticias_campos()[ get_post_type( $id ) ][ $nombre ] ?? null;
	$valor = get_post_meta( $id, $nombre, true );

	if ( 'repeater' === ( $campo['type'] ?? '' ) ) {
		$filas = array();
		for ( $i = 0; $i < (int) $valor; $i++ ) {
			$fila = array();
			foreach ( array_keys( $campo['sub_fields'] ) as $sub ) {
				$fila[ $sub ] = (string) get_post_meta( $id, "{$nombre}_{$i}_{$sub}", true );
			}
			$filas[] = $fila;
		}
		return $filas;
	}
	return $valor;
}

function noticias_guardar_campo( int $id, string $nombre, mixed $valor ): void {
	$tipo  = get_post_type( $id );
	$campo = noticias_campos()[ $tipo ][ $nombre ] ?? null;
	if ( ! $campo ) {
		return;
	}
	$llave   = "field_noticias_{$tipo}_{$nombre}";
	$guardar = static function ( string $meta, mixed $dato, string $ref ) use ( $id ): void {
		update_post_meta( $id, $meta, wp_slash( $dato ) );
		update_post_meta( $id, "_$meta", $ref );
	};

	if ( 'repeater' === $campo['type'] ) {
		$guardar( $nombre, count( $valor ), $llave );
		foreach ( array_values( $valor ) as $i => $fila ) {
			foreach ( $fila as $sub => $dato ) {
				$guardar( "{$nombre}_{$i}_{$sub}", $dato, "{$llave}_{$sub}" );
			}
		}
		return;
	}
	$guardar( $nombre, $valor, $llave );
}

/** Contenidos publicados a partir de un campo de relación. */
function noticias_relacionados( string $nombre, int $id = 0 ): array {
	$ids = array_filter( array_map( 'intval', (array) noticias_campo( $nombre, $id ) ) );
	return $ids ? get_posts(
		array(
			'post__in'       => $ids,
			'orderby'        => 'post__in',
			'post_type'      => array_merge( NOTICIAS_TIPOS_PUBLICOS, array( 'documento' ) ),
			'post_status'    => 'publish',
			'posts_per_page' => count( $ids ),
		)
	) : array();
}

/** Solo los documentos marcados como públicos; los reservados nunca llegan al tema. */
function noticias_documentos_publicos( int $id = 0 ): array {
	return array_values(
		array_filter(
			noticias_relacionados( 'documentos', $id ),
			static fn( WP_Post $doc ): bool => 'publico' === noticias_campo( 'nivel_acceso', $doc->ID )
		)
	);
}

/**
 * Contenidos elegidos para el carrusel de portada. La pantalla para acomodarla
 * se agrega después; mientras tanto, si no hay selección, se usa lo más reciente.
 */
function noticias_portada(): array {
	$ids  = array_filter( array_map( 'intval', (array) get_option( 'noticias_portada', array() ) ) );
	$base = array( 'post_type' => NOTICIAS_TIPOS_PUBLICOS, 'post_status' => 'publish' );
	$sel  = $ids ? get_posts( $base + array( 'post__in' => $ids, 'orderby' => 'post__in', 'posts_per_page' => 5 ) ) : array();
	return $sel ?: get_posts( $base + array( 'posts_per_page' => 4 ) );
}
