<?php
/**
 * Hello Elementor Child - functions and definitions
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_CHILD_VERSION', '1.0.0' );

/**
 * Carga modular de los componentes del child theme.
 * Cada archivo en /inc registra su propia lógica de forma aislada.
 */
require_once __DIR__ . '/inc/header-customizations.php';
// require_once __DIR__ . '/inc/footer-customizations.php'; // cuando se implemente

/**
 * Preconnect a Google Fonts para mejorar el tiempo de carga de Poppins.
 */
function hello_elementor_child_fonts_preconnect() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'hello_elementor_child_fonts_preconnect', 1 );

/**
 * Carga Poppins desde Google Fonts (spec sección 2).
 * Pesos: 400 Regular, 500 Medium, 600 Semibold, 700 Bold,
 *        800 Extra-Bold, 900 Black.
 */
function hello_elementor_child_enqueue_fonts() {
	wp_enqueue_style(
		'hello-elementor-child-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_fonts', 5 );

/**
 * Enqueue parent theme style + child theme style.
 *
 * El padre registra sus hojas con los handles:
 *   - hello-elementor
 *   - hello-elementor-theme-style
 *   - hello-elementor-header-footer
 * Hacemos que el estilo del hijo dependa del padre (y de las fuentes)
 * para garantizar el orden correcto de carga.
 */
function hello_elementor_child_enqueue_styles() {
	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_uri(),
		array(
			'hello-elementor-child-fonts',
			'hello-elementor',
			'hello-elementor-theme-style',
			'hello-elementor-header-footer',
		),
		HELLO_ELEMENTOR_CHILD_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_styles', 20 );
