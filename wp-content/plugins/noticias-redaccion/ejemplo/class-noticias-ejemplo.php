<?php
defined( 'ABSPATH' ) || exit;

/**
 * Carga o borra el contenido ficticio de la maqueta.
 */
class Noticias_Ejemplo {

	private const MARCA = '_noticias_ejemplo';

	private array $imagenes = array();

	/** Carga el contenido de ejemplo. */
	public function cargar(): void {
		// Si una carga anterior se interrumpió, se limpia antes de repetir.
		$this->vaciar();
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$datos = require __DIR__ . '/contenido.php';

		foreach ( $datos['secciones'] as $orden => $nombre ) {
			$seccion = term_exists( $nombre, 'category' ) ?: $this->revisar( wp_insert_term( $nombre, 'category' ) );
			update_term_meta( (int) $seccion['term_id'], 'orden', $orden + 1 );
		}

		$invitados = array();
		foreach ( $datos['invitados'] as $clave => list( $nombre, $imagen, $cargo, $semblanza ) ) {
			$invitados[ $clave ] = $this->crear( 'invitado', $nombre, array( 'cargo' => $cargo, 'semblanza' => $semblanza ), $imagen );
		}

		$cuerpo = $this->bloques( $datos['cuerpo'] );
		$notas  = array();
		foreach ( $datos['notas'] as $clave => $nota ) {
			list( $titulo, $seccion, $imagen, $bajada, $horas, $temas ) = $nota;

			$campos = array(
				'bajada'             => $bajada,
				'credito_foto'       => 'Ilustración de ejemplo',
				'fuentes'            => 'Fuente interna de ejemplo: este texto no debe verse en el portal.',
				'etiqueta_comercial' => 'ninguna',
			);
			$notas[ $clave ] = $this->crear( 'post', $titulo, ( $nota[6] ?? array() ) + $campos, $imagen, compact( 'seccion', 'horas', 'temas', 'cuerpo' ) );
		}
		noticias_guardar_campo( $notas['presa'], 'notas_relacionadas', array( $notas['tandeos'], $notas['ruta'], $notas['cabildo'] ) );

		$entrevistas = array();
		foreach ( $datos['entrevistas'] as $clave => $e ) {
			$campos = array(
				'bajada'             => $e['bajada'],
				'invitado'           => $invitados[ $e['invitado'] ],
				'fecha_grabacion'    => wp_date( 'Ymd', time() - ( $e['horas'] + 48 ) * HOUR_IN_SECONDS ),
				'duracion'           => $e['duracion'],
				'credito_foto'       => 'Ilustración de ejemplo',
				'citas'              => array_map( static fn( $c ) => array( 'texto' => $c[0], 'tiempo' => $c[1] ), $e['citas'] ),
				'transcripcion'      => array_map( static fn( $t ) => array( 'tiempo' => $t[0], 'voz' => $t[1], 'texto' => $t[2] ), $e['tramos'] ),
				'notas_derivadas'    => array_map( static fn( $n ) => $notas[ $n ], $e['notas'] ),
				'etiqueta_comercial' => isset( $e['patrocinador'] ) ? 'patrocinado' : 'ninguna',
				'patrocinador'       => $e['patrocinador'] ?? '',
			);

			$entrevistas[ $clave ] = $this->crear(
				'entrevista',
				$e['titulo'],
				$campos,
				$e['imagen'],
				array(
					'seccion' => $e['seccion'],
					'horas'   => $e['horas'],
					'temas'   => $e['temas'],
					'cuerpo'  => $this->bloques( array( 'Esta introducción presenta al invitado y explica por qué la conversación importa hoy. Es un texto ficticio para la maqueta.', 'Debajo se reúnen el video, las frases más fuertes con su minuto exacto y la transcripción completa. Al tocar el minuto de una cita se abre el tramo donde se dijo.' ) ),
				)
			);
		}

		$inv        = $datos['investigacion'];
		$documentos = array();
		foreach ( $inv['documentos'] as list( $titulo, $origen, $nivel ) ) {
			$documentos[] = $this->crear( 'documento', $titulo, array( 'origen' => $origen, 'nivel_acceso' => $nivel, 'fecha' => wp_date( 'Ymd' ) ) );
		}
		$investigacion = $this->crear(
			'investigacion',
			$inv['titulo'],
			array(
				'bajada'       => $inv['bajada'],
				'hallazgos'    => array_map( static fn( $h ) => array( 'texto' => $h ), $inv['hallazgos'] ),
				'capitulos'    => array_map( static fn( $n ) => $notas[ $n ], $inv['capitulos'] ),
				'documentos'   => $documentos,
				'metodologia'  => $inv['metodologia'],
				'equipo'       => $inv['equipo'],
				'credito_foto' => 'Ilustración de ejemplo',
			),
			$inv['imagen'],
			array( 'seccion' => 'Política', 'horas' => 48, 'temas' => array( 'Transparencia' ), 'cuerpo' => $this->bloques( array_slice( $datos['cuerpo'], 0, 4 ) ) )
		);

		update_option( 'noticias_portada', array( $notas['presa'], $notas['mercado'], $notas['teatro'], $investigacion ) );
		update_option( 'noticias_modo_maqueta', 1 );
		update_option( 'noticias_ejemplo_cargado', 1 );
		WP_CLI::success( 'Contenido de ejemplo cargado.' );
	}

	/** Borra todo el contenido de ejemplo y apaga los avisos de maqueta. */
	public function borrar(): void {
		$total = $this->vaciar();
		delete_option( 'noticias_portada' );
		delete_option( 'noticias_modo_maqueta' );
		WP_CLI::success( "Se borraron $total contenidos de ejemplo. Lo creado por la redacción no se tocó." );
	}

	private function vaciar(): int {
		$ids = get_posts(
			array(
				'post_type'      => array_merge( NOTICIAS_TIPOS_PUBLICOS, array( 'invitado', 'attachment' ), array_keys( NOTICIAS_TIPOS_RESERVADOS ) ),
				'post_status'    => array( 'any', 'trash', 'auto-draft' ),
				'meta_key'       => self::MARCA,
				'fields'         => 'ids',
				'posts_per_page' => -1,
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( $id, true );
		}
		return count( $ids );
	}

	private function crear( string $tipo, string $titulo, array $campos, string $imagen = '', array $extra = array() ): int {
		$seccion = isset( $extra['seccion'] ) ? get_term_by( 'name', $extra['seccion'], 'category' ) : null;

		$id = $this->revisar(
			wp_insert_post(
				wp_slash(
					array(
						'post_type'     => $tipo,
						'post_title'    => $titulo,
						'post_status'   => 'publish',
						'post_author'   => get_users( array( 'role' => 'administrator', 'fields' => 'ID', 'number' => 1 ) )[0] ?? 1,
						'post_content'  => $extra['cuerpo'] ?? '',
						'post_excerpt'  => $campos['bajada'] ?? '',
						'post_date'     => wp_date( 'Y-m-d H:i:s', time() - ( $extra['horas'] ?? 1 ) * HOUR_IN_SECONDS ),
						'post_category' => $seccion ? array( $seccion->term_id ) : array(),
						'meta_input'    => array( self::MARCA => 1 ),
					)
				),
				true
			)
		);
		if ( ! empty( $extra['temas'] ) ) {
			wp_set_post_terms( $id, $extra['temas'], 'post_tag' );
			wp_set_object_terms( $id, 'San Ejemplo', 'lugar' );
		}
		foreach ( $campos as $nombre => $valor ) {
			noticias_guardar_campo( $id, $nombre, $valor );
		}
		if ( $imagen ) {
			set_post_thumbnail( $id, $this->imagen( $imagen ) );
		}
		return $id;
	}

	private function imagen( string $nombre ): int {
		if ( ! isset( $this->imagenes[ $nombre ] ) ) {
			$subida = wp_upload_bits( "ejemplo-$nombre.jpg", null, file_get_contents( __DIR__ . "/img/$nombre.jpg" ) );
			if ( $subida['error'] ) {
				WP_CLI::error( $subida['error'] );
			}
			$id = $this->revisar(
				wp_insert_attachment(
					array( 'post_title' => "Ejemplo: $nombre", 'post_mime_type' => 'image/jpeg', 'meta_input' => array( self::MARCA => 1 ) ),
					$subida['file'],
					0,
					true
				)
			);
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $subida['file'] ) );
			update_post_meta( $id, '_wp_attachment_image_alt', 'Ilustración de ejemplo' );
			$this->imagenes[ $nombre ] = $id;
		}
		return $this->imagenes[ $nombre ];
	}

	/** Convierte líneas simples en bloques de Gutenberg. */
	private function bloques( array $lineas ): string {
		$html  = '';
		$lista = '';
		foreach ( array_merge( $lineas, array( '' ) ) as $linea ) {
			if ( str_starts_with( $linea, '- ' ) ) {
				$lista .= '<!-- wp:list-item --><li>' . esc_html( substr( $linea, 2 ) ) . '</li><!-- /wp:list-item -->';
				continue;
			}
			if ( $lista ) {
				$html .= '<!-- wp:list --><ul class="wp-block-list">' . $lista . "</ul><!-- /wp:list -->\n\n";
				$lista = '';
			}
			if ( str_starts_with( $linea, '## ' ) ) {
				$html .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( substr( $linea, 3 ) ) . "</h2><!-- /wp:heading -->\n\n";
			} elseif ( str_starts_with( $linea, '> ' ) ) {
				list( $cita, $autor ) = explode( '|', substr( $linea, 2 ) );

				$html .= '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>' . esc_html( $cita ) . '</p><!-- /wp:paragraph --><cite>' . esc_html( $autor ) . "</cite></blockquote><!-- /wp:quote -->\n\n";
			} elseif ( $linea ) {
				$html .= '<!-- wp:paragraph --><p>' . esc_html( $linea ) . "</p><!-- /wp:paragraph -->\n\n";
			}
		}
		return $html;
	}

	private function revisar( mixed $resultado ): mixed {
		if ( is_wp_error( $resultado ) ) {
			WP_CLI::error( $resultado );
		}
		return $resultado;
	}
}
