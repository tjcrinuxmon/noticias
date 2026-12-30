<?php
/**
 * Contenido ficticio para la maqueta. San Ejemplo no existe y ninguna persona,
 * cifra o declaración es real.
 */

defined( 'ABSPATH' ) || exit;

return array(
	'secciones' => array( 'Local', 'Política', 'Economía', 'Cultura', 'Deportes' ),

	'invitados' => array(
		'marina' => array( 'Marina Ejemplo', 'invitado-a', 'Ingeniera hidráulica (personaje ficticio)', 'Personaje inventado para la maqueta. Aquí va una semblanza de dos o tres líneas con la trayectoria del invitado y el motivo de la conversación.' ),
		'tomas'  => array( 'Tomás Ejemplo', 'invitado-b', 'Comerciante (personaje ficticio)', 'Personaje inventado para la maqueta. La ficha del invitado se captura una vez y se reutiliza en cada entrevista.' ),
		'julia'  => array( 'Julia Ejemplo', 'invitado-c', 'Directora de teatro (personaje ficticio)', 'Personaje inventado para la maqueta. La foto, el cargo y las redes se administran desde el portal.' ),
	),

	// Clave => título, sección, imagen, bajada, horas de antigüedad, temas, extras.
	'notas' => array(
		'presa'      => array( 'La presa de San Ejemplo llega al 62% de su capacidad', 'Local', 'agua', 'El nivel subió nueve puntos en un mes. El organismo de agua mantiene los tandeos hasta que termine la temporada.', 2, array( 'Agua' ) ),
		'tandeos'    => array( 'Seis colonias cambian de horario de agua desde el lunes', 'Local', '', 'El nuevo calendario agrupa las colonias por zona y se publica cada viernes.', 1, array( 'Agua' ) ),
		'ruta'       => array( 'La ruta 12 estrena paradas y ajusta su recorrido', 'Local', 'calle', 'El autobús conectará el centro con la zona escolar en 25 minutos.', 5, array( 'Movilidad' ) ),
		'escuela'    => array( 'Una secundaria abre sus canchas por la tarde', 'Local', '', 'El programa empieza con tres grupos y cupo para 90 personas.', 9, array( 'Educación' ) ),
		'cabildo'    => array( 'El cabildo de San Ejemplo transmitirá todas sus sesiones', 'Política', 'escuela', 'Las grabaciones quedarán disponibles con el orden del día y el sentido de cada voto.', 4, array( 'Transparencia' ) ),
		'consulta'   => array( 'Abre la consulta sobre el uso del antiguo mercado', 'Política', '', 'Los vecinos podrán elegir entre tres proyectos durante dos semanas.', 11, array( 'Participación' ) ),
		'tramites'   => array( 'Cuatro trámites municipales pasan a hacerse en línea', 'Política', '', 'El cambio aplica para constancias, permisos menores y citas.', 26, array( 'Transparencia' ) ),
		'mercado'    => array( 'El mercado central vende más y abre una hora antes', 'Economía', 'mercado', 'Los locatarios probarán el nuevo horario durante tres meses.', 3, array( 'Comercio' ) ),
		'cosecha'    => array( 'Productores de cítricos adelantan la cosecha dos semanas', 'Economía', '', 'Las lluvias tempranas cambiaron el calendario de la región.', 13, array( 'Campo' ) ),
		'patrocinio' => array( 'Cinco ideas para ordenar las cuentas de un negocio pequeño', 'Economía', 'calle', 'Texto de muestra para ver cómo se identifica el contenido pagado.', 20, array( 'Comercio' ), array( 'etiqueta_comercial' => 'patrocinado', 'patrocinador' => 'Anunciante de ejemplo' ) ),
		'teatro'     => array( 'El teatro municipal reabre con una obra escrita aquí', 'Cultura', 'teatro', 'La temporada tendrá ocho funciones y entrada libre los jueves.', 6, array( 'Teatro' ) ),
		'biblioteca' => array( 'La biblioteca presta herramientas además de libros', 'Cultura', '', 'Taladros, telescopios y máquinas de coser entran al catálogo.', 15, array( 'Bibliotecas' ) ),
		'mural'      => array( 'Un mural colectivo cubrirá el paso peatonal del centro', 'Cultura', '', 'Participan 40 estudiantes y tres artistas locales.', 30, array( 'Arte' ) ),
		'futbol'     => array( 'Deportivo Ejemplo gana en casa y sube al tercer lugar', 'Deportes', 'cancha', 'El equipo cerró la jornada con dos goles en el segundo tiempo.', 7, array( 'Futbol' ) ),
		'carrera'    => array( 'La carrera nocturna abre inscripciones para 800 personas', 'Deportes', '', 'Habrá recorridos de 5 y 10 kilómetros con salida en la plaza.', 18, array( 'Atletismo' ) ),
		'natacion'   => array( 'La alberca pública vuelve a dar clases los sábados', 'Deportes', '', 'Los grupos se dividen por edad y nivel.', 33, array( 'Natación' ) ),
	),

	'cuerpo' => array(
		'Este es un texto de ejemplo. San Ejemplo es un municipio inventado y los datos de esta página solo sirven para revisar el diseño: el tamaño de letra, el largo de las líneas y el espacio entre párrafos.',
		'El primer párrafo de una nota responde qué pasó, a quién afecta y desde cuándo. El segundo agrega el dato que falta y dice de dónde salió la información.',
		'## Qué cambia para los vecinos',
		'Los subtítulos ayudan a leer por partes. Quien llega desde una red social suele leer en el celular, así que cada bloque debe entenderse sin haber leído el anterior.',
		'- El primer punto resume una medida concreta.',
		'- El segundo indica la fecha en que empieza.',
		'- El tercero dice dónde consultar más información.',
		'> Una cita textual dentro de la nota se ve así y siempre lleva el nombre de quien la dijo.|Persona de ejemplo, vocera ficticia',
		'Después de la cita, la nota sigue con el contexto. El editor puede insertar fotos, galerías, audio, video y tablas desde el editor de WordPress.',
		'## Lo que sigue',
		'El cierre indica el siguiente paso: una fecha, una decisión pendiente o un documento por publicarse.',
	),

	'entrevistas' => array(
		'agua'    => array(
			'titulo'   => '“El agua se pierde en la calle antes de llegar a la casa”',
			'invitado' => 'marina',
			'imagen'   => 'entrevista-a',
			'bajada'   => 'Una conversación de ejemplo sobre fugas, tandeos y lo que cuesta reparar una red vieja.',
			'horas'    => 8,
			'seccion'  => 'Local',
			'temas'    => array( 'Agua' ),
			'duracion' => '38:20',
			'citas'    => array(
				array( 'Reparar una fuga a tiempo cuesta menos que perforar otro pozo.', '04:12' ),
				array( 'El agua se pierde en la calle antes de llegar a la casa.', '12:48' ),
				array( 'Un medidor no castiga a nadie: solo dice dónde buscar.', '21:05' ),
			),
			'tramos'   => array(
				array( '00:00', 'Conducción', 'Bienvenidos. Esta es una transcripción de ejemplo para revisar cómo se lee una entrevista completa en el portal.' ),
				array( '00:41', 'Marina Ejemplo', 'Gracias por la invitación. Soy un personaje ficticio y nada de lo que digo es una declaración real.' ),
				array( '04:12', 'Marina Ejemplo', 'Reparar una fuga a tiempo cuesta menos que perforar otro pozo. El problema es que la fuga no se ve y el pozo sí se inaugura.' ),
				array( '12:30', 'Conducción', '¿Dónde está la pérdida más grande?' ),
				array( '12:48', 'Marina Ejemplo', 'El agua se pierde en la calle antes de llegar a la casa. La red es vieja y trabaja con presiones para las que no fue pensada.' ),
				array( '21:05', 'Marina Ejemplo', 'Un medidor no castiga a nadie: solo dice dónde buscar. Sin medir, cada reparación es una apuesta.' ),
				array( '36:50', 'Conducción', 'Con eso cerramos. La versión completa está en el video y en el podcast.' ),
			),
			'notas'    => array( 'presa', 'tandeos' ),
			'patrocinador' => 'Patrocinador de ejemplo',
		),
		'mercado' => array(
			'titulo'   => '“Un mercado abre todos los días o deja de ser mercado”',
			'invitado' => 'tomas',
			'imagen'   => 'entrevista-b',
			'bajada'   => 'Treinta años detrás de un mostrador, contados por un locatario inventado.',
			'horas'    => 56,
			'seccion'  => 'Economía',
			'temas'    => array( 'Comercio' ),
			'duracion' => '27:45',
			'citas'    => array( array( 'Un mercado abre todos los días o deja de ser mercado.', '09:30' ) ),
			'tramos'   => array( array( '09:30', 'Tomás Ejemplo', 'Un mercado abre todos los días o deja de ser mercado. Declaración ficticia para la maqueta.' ) ),
			'notas'    => array( 'mercado' ),
		),
		'teatro'  => array(
			'titulo'   => '“La obra termina cuando el público sale a discutirla”',
			'invitado' => 'julia',
			'imagen'   => 'entrevista-c',
			'bajada'   => 'Cómo se monta una temporada con un elenco local, en una charla de ejemplo.',
			'horas'    => 100,
			'seccion'  => 'Cultura',
			'temas'    => array( 'Teatro' ),
			'duracion' => '41:02',
			'citas'    => array( array( 'La obra termina cuando el público sale a discutirla.', '18:22' ) ),
			'tramos'   => array( array( '18:22', 'Julia Ejemplo', 'La obra termina cuando el público sale a discutirla. Declaración ficticia para la maqueta.' ) ),
			'notas'    => array( 'teatro' ),
		),
	),

	'investigacion' => array(
		'titulo'      => 'A dónde fueron los recursos del drenaje de San Ejemplo',
		'imagen'      => 'archivo',
		'bajada'      => 'Investigación ficticia que muestra cómo se presentan los hallazgos, los documentos y la metodología.',
		'hallazgos'   => array(
			'Tres de los ocho tramos anunciados no aparecen en los planos de ejemplo.',
			'Dos contratos de muestra tienen la misma fecha de entrega y distinto costo.',
			'La obra ficticia terminó once meses después de lo previsto.',
		),
		'metodologia' => 'Aquí se explica qué documentos se revisaron, cómo se obtuvieron y qué no se pudo comprobar. Todo el contenido de esta página es inventado.',
		'equipo'      => 'Redacción de ejemplo',
		'capitulos'   => array( 'cabildo', 'presa' ),
		'documentos'  => array(
			array( 'Contrato de ejemplo 01', 'Archivo municipal ficticio', 'publico' ),
			array( 'Planos de ejemplo', 'Solicitud de información ficticia', 'publico' ),
			array( 'Entrevista reservada de ejemplo', 'Fuente interna ficticia', 'reservado' ),
		),
	),
);
