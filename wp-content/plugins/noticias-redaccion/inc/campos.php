<?php
/**
 * Campos de cada tipo de contenido, definidos en código y mostrados por
 * Secure Custom Fields. Si ese plugin no está activo, el portal sigue
 * leyendo los datos guardados; solo faltan los formularios de captura.
 */

defined( 'ABSPATH' ) || exit;

/** Definición corta: tipo de contenido => campo => ajustes. */
function noticias_campos(): array {
	$relacion = static fn( string $etiqueta, array $tipos, int $max = 0 ): array => array(
		'type'          => 'relationship',
		'label'         => $etiqueta,
		'post_type'     => $tipos,
		'return_format' => 'id',
		'filters'       => array( 'search' ),
		'max'           => $max,
	);
	$fecha    = static fn( string $etiqueta ): array => array(
		'type'           => 'date_picker',
		'label'          => $etiqueta,
		'display_format' => 'd/m/Y',
		'return_format'  => 'Ymd',
	);
	$opciones = static fn( string $etiqueta, array $lista, string $inicial ): array => array(
		'type'          => 'select',
		'label'         => $etiqueta,
		'choices'       => $lista,
		'default_value' => $inicial,
	);
	$archivo  = static fn( string $etiqueta, string $ayuda = '' ): array => array(
		'type'          => 'file',
		'label'         => $etiqueta,
		'return_format' => 'id',
		'instructions'  => $ayuda,
	);
	$lista    = static fn( string $etiqueta, string $boton, array $campos ): array => array(
		'type'         => 'repeater',
		'label'        => $etiqueta,
		'button_label' => $boton,
		'layout'       => 'block',
		'sub_fields'   => $campos,
	);

	$comercial = array(
		'etiqueta_comercial' => $opciones(
			'Etiqueta comercial',
			array( 'ninguna' => 'Contenido editorial', 'patrocinado' => 'Contenido patrocinado', 'convenio' => 'Convenio institucional' ),
			'ninguna'
		),
		'patrocinador'       => array( 'type' => 'text', 'label' => 'Patrocinador', 'instructions' => 'Nombre que verá el lector.' ),
	);

	return array(
		'post'          => array(
			'bajada'            => array( 'type' => 'textarea', 'label' => 'Bajada', 'rows' => 3, 'instructions' => 'Una o dos frases que completan el titular.' ),
			'credito_foto'      => array( 'type' => 'text', 'label' => 'Crédito de foto' ),
			'fuentes'           => array( 'type' => 'textarea', 'label' => 'Fuentes consultadas (interno)', 'instructions' => 'Solo lo ve la redacción; no se publica.' ),
			'notas_relacionadas' => $relacion( 'Contenido relacionado', NOTICIAS_TIPOS_PUBLICOS, 4 ),
		) + $comercial,

		'entrevista'    => array(
			'bajada'          => array( 'type' => 'textarea', 'label' => 'Bajada', 'rows' => 3 ),
			'invitado'        => array( 'type' => 'post_object', 'label' => 'Invitado', 'post_type' => array( 'invitado' ), 'return_format' => 'id', 'allow_null' => 1 ),
			'fecha_grabacion' => $fecha( 'Fecha de grabación' ),
			'duracion'        => array( 'type' => 'text', 'label' => 'Duración', 'placeholder' => '42:10' ),
			'video_youtube'   => array( 'type' => 'url', 'label' => 'Video de YouTube' ),
			'audio'           => $archivo( 'Audio' ),
			'citas'           => $lista(
				'Citas destacadas',
				'Agregar cita',
				array(
					'texto'  => array( 'type' => 'textarea', 'label' => 'Cita textual', 'rows' => 2 ),
					'tiempo' => array( 'type' => 'text', 'label' => 'Minuto', 'placeholder' => '12:48', 'instructions' => 'Escríbelo igual que en la transcripción para enlazar la cita con su tramo.' ),
				)
			),
			'transcripcion'   => $lista(
				'Transcripción',
				'Agregar tramo',
				array(
					'tiempo' => array( 'type' => 'text', 'label' => 'Minuto', 'placeholder' => '12:48' ),
					'voz'    => array( 'type' => 'text', 'label' => 'Quién habla' ),
					'texto'  => array( 'type' => 'textarea', 'label' => 'Texto', 'rows' => 3 ),
				)
			),
			'notas_derivadas' => $relacion( 'Notas derivadas', array( 'post' ) ),
			'credito_foto'    => array( 'type' => 'text', 'label' => 'Crédito de foto' ),
		) + $comercial,

		'invitado'      => array(
			'cargo'     => array( 'type' => 'text', 'label' => 'Cargo o actividad' ),
			'semblanza' => array( 'type' => 'textarea', 'label' => 'Semblanza', 'rows' => 4 ),
			'redes'     => $lista(
				'Redes',
				'Agregar red',
				array(
					'nombre' => array( 'type' => 'text', 'label' => 'Red' ),
					'enlace' => array( 'type' => 'url', 'label' => 'Enlace' ),
				)
			),
		),

		'investigacion' => array(
			'bajada'       => array( 'type' => 'textarea', 'label' => 'Bajada', 'rows' => 3 ),
			'hallazgos'    => $lista( 'Hallazgos', 'Agregar hallazgo', array( 'texto' => array( 'type' => 'textarea', 'label' => 'Hallazgo', 'rows' => 2 ) ) ),
			'capitulos'    => $relacion( 'Capítulos', array( 'post' ) ),
			'documentos'   => $relacion( 'Documentos', array( 'documento' ) ),
			'metodologia'  => array( 'type' => 'textarea', 'label' => 'Metodología', 'rows' => 5 ),
			'equipo'       => array( 'type' => 'text', 'label' => 'Equipo' ),
			'credito_foto' => array( 'type' => 'text', 'label' => 'Crédito de foto' ),
		),

		'documento'     => array(
			'archivo'       => $archivo( 'Archivo', 'Por ahora todo archivo queda en la carpeta pública del sitio. No subas documentos reservados hasta que esté listo el espacio privado.' ),
			'origen'        => array( 'type' => 'text', 'label' => 'Origen' ),
			'fecha'         => $fecha( 'Fecha del documento' ),
			'nivel_acceso'  => $opciones( 'Nivel de acceso', array( 'reservado' => 'Reservado', 'publico' => 'Público' ), 'reservado' ),
		),

		'convenio'      => array(
			'anunciante'  => array( 'type' => 'text', 'label' => 'Anunciante o institución' ),
			'referencia'  => array( 'type' => 'text', 'label' => 'Referencia' ),
			'inicio'      => $fecha( 'Inicio de vigencia' ),
			'fin'         => $fecha( 'Fin de vigencia' ),
			'entregables' => $lista(
				'Entregables',
				'Agregar entregable',
				array(
					'descripcion' => array( 'type' => 'text', 'label' => 'Entregable' ),
					'cumplido'    => array( 'type' => 'true_false', 'label' => 'Cumplido', 'ui' => 1 ),
				)
			),
			'contenidos'  => $relacion( 'Contenidos asociados', NOTICIAS_TIPOS_PUBLICOS ),
			'firmado'     => $archivo( 'Convenio firmado', 'Por ahora todo archivo queda en la carpeta pública del sitio. No subas convenios reales hasta que esté listo el espacio privado.' ),
		),

		'pieza'         => array(
			'canal'          => $opciones( 'Canal', array( 'facebook' => 'Facebook', 'x' => 'X', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'podcast' => 'Podcast' ), 'facebook' ),
			'texto'          => array( 'type' => 'textarea', 'label' => 'Texto' ),
			'enlace'         => array( 'type' => 'url', 'label' => 'Enlace' ),
			'material'       => $archivo( 'Material' ),
			'fecha_sugerida' => $fecha( 'Fecha sugerida' ),
			'estado'         => $opciones( 'Estado', array( 'borrador' => 'Borrador', 'lista' => 'Lista', 'publicada' => 'Publicada' ), 'borrador' ),
		),
	);
}

/** Convierte la definición corta al formato de Secure Custom Fields. */
function noticias_formato_campos( array $campos, string $prefijo ): array {
	$salida = array();
	foreach ( $campos as $nombre => $campo ) {
		$campo['key']  = "field_{$prefijo}_{$nombre}";
		$campo['name'] = $nombre;
		if ( isset( $campo['sub_fields'] ) ) {
			$campo['sub_fields'] = noticias_formato_campos( $campo['sub_fields'], "{$prefijo}_{$nombre}" );
		}
		$salida[] = $campo;
	}
	return $salida;
}

add_action(
	'acf/include_fields',
	static function (): void {
		$titulos = array(
			'post'          => 'Datos de la nota',
			'entrevista'    => 'Datos de la entrevista',
			'invitado'      => 'Datos del invitado',
			'investigacion' => 'Datos de la investigación',
			'documento'     => 'Datos del documento',
			'convenio'      => 'Datos del convenio',
			'pieza'         => 'Datos de la pieza',
		);
		foreach ( noticias_campos() as $tipo => $campos ) {
			acf_add_local_field_group(
				array(
					'key'      => "group_noticias_$tipo",
					'title'    => $titulos[ $tipo ],
					'fields'   => noticias_formato_campos( $campos, "noticias_$tipo" ),
					'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => $tipo ) ) ),
				)
			);
		}
	}
);

add_action(
	'admin_notices',
	static function (): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>Falta activar <strong>Secure Custom Fields</strong>: sin él no aparecen los campos de entrevistas, documentos y convenios.</p></div>';
		}
	}
);
