<?php
/**
 * Plugin Name: Noticias: redacción
 * Description: Tipos de contenido, clasificación y campos del portal. El flujo de aprobación, los roles y la bitácora se agregan aquí más adelante.
 * Version: 0.1.0
 * Requires at least: 7.0
 * Requires PHP: 8.2
 * Author: SystemBe
 * Author URI: https://systembe.tech
 * Text Domain: noticias-redaccion
 */

defined( 'ABSPATH' ) || exit;

define( 'NOTICIAS_REDACCION_DIR', __DIR__ );

require __DIR__ . '/inc/tipos.php';
require __DIR__ . '/inc/clasificacion.php';
require __DIR__ . '/inc/campos.php';
require __DIR__ . '/inc/lectura.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require __DIR__ . '/ejemplo/class-noticias-ejemplo.php';
	WP_CLI::add_command( 'noticias ejemplo', 'Noticias_Ejemplo' );
}

register_activation_hook(
	__FILE__,
	static function () {
		noticias_registrar_tipos();
		noticias_registrar_clasificacion();
		noticias_registrar_canales();
		noticias_dar_permisos_tecnico();
		flush_rewrite_rules();
	}
);
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
