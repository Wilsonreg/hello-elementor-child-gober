<?php
/**
 * Header customizations.
 *
 * - Registra la ubicación de menú 'hec-header-main'.
 * - Inyecta clases BEM del child theme en el menú real de WP.
 * - Encola el CSS y JS específicos del header.
 * - Provee el fallback del menú principal.
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra la ubicación de menú para la navegación principal del header.
 * Se activa desde Apariencia > Menús en el admin de WordPress.
 */
function hec_register_header_menu_locations() {
	register_nav_menus( [
		'hec-header-main' => __( 'Header principal (Menú institucional)', 'hello-elementor-child' ),
	] );
}
add_action( 'after_setup_theme', 'hec_register_header_menu_locations' );

/**
 * Inyecta las clases BEM del child theme en los <li> del menú real
 * generado por WordPress, de modo que el CSS apunte correctamente
 * tanto al fallback como al menú creado en Apariencia > Menús.
 *
 * Sólo aplica a la ubicación 'hec-header-main'; no afecta a otros menús.
 */
function hec_nav_menu_item_classes( $classes, $item, $args ) {
	if ( ! isset( $args->theme_location ) || 'hec-header-main' !== $args->theme_location ) {
		return $classes;
	}

	$classes[] = 'institutional-header__menu-item';

	if ( in_array( 'menu-item-has-children', $classes, true ) ) {
		$classes[] = 'has-dropdown';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'hec_nav_menu_item_classes', 10, 3 );

/**
 * Inyecta la clase BEM en los <a> de cada item del menú institucional.
 * El parámetro 'link_class' de wp_nav_menu no existe como tal en WordPress;
 * la forma correcta de añadir clases a los enlaces es este filtro.
 */
function hec_nav_menu_link_attributes( $atts, $item, $args ) {
	if ( ! isset( $args->theme_location ) || 'hec-header-main' !== $args->theme_location ) {
		return $atts;
	}

	$existing = isset( $atts['class'] ) ? explode( ' ', $atts['class'] ) : [];
	$existing[] = 'institutional-header__link';
	$atts['class'] = implode( ' ', array_filter( array_unique( $existing ) ) );

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'hec_nav_menu_link_attributes', 10, 3 );

/**
 * Inyecta la clase BEM en los <ul class="sub-menu"> del menú institucional.
 */
function hec_nav_menu_submenu_classes( $classes, $args ) {
	if ( ! isset( $args->theme_location ) || 'hec-header-main' !== $args->theme_location ) {
		return $classes;
	}
	$classes[] = 'institutional-header__sub-menu';
	return $classes;
}
add_filter( 'nav_menu_submenu_css_class', 'hec_nav_menu_submenu_classes', 10, 2 );

/**
 * Enqueue de assets específicos del header.
 * El CSS y JS viven en assets/ y se cargan SOLO en frontend.
 */
function hec_enqueue_header_assets() {
	$css_rel = '/assets/css/custom.css';
	$js_rel  = '/assets/js/header.js';

	wp_enqueue_style(
		'hec-header',
		get_stylesheet_directory_uri() . $css_rel,
		[ 'hello-elementor-child-style' ],
		filemtime( get_stylesheet_directory() . $css_rel )
	);

	wp_enqueue_script(
		'hec-header',
		get_stylesheet_directory_uri() . $js_rel,
		[],
		filemtime( get_stylesheet_directory() . $js_rel ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'hec_enqueue_header_assets', 25 );

/**
 * Fallback del menú principal.
 *
 * Se renderiza cuando no se ha asignado un menú a la ubicación
 * 'hec-header-main' en Apariencia > Menús. Refleja los ítems del
 * JSON de diseño institucional (spec sección 3.2).
 *
 * Una vez creado el menú en admin y asignado a esta ubicación, esta
 * función deja de usarse automáticamente.
 */
function hec_render_header_fallback_menu() {
	$items = [
		[
			'label' => __( 'Inicio', 'hello-elementor-child' ),
			'href'  => home_url( '/' ),
			'has_children' => false,
		],
		[
			'label' => __( 'Gobernación', 'hello-elementor-child' ),
			'href'  => '#',
			'has_children' => true,
		],
		[
			'label' => __( 'Prensa', 'hello-elementor-child' ),
			'href'  => '#',
			'has_children' => false,
		],
		[
			'label' => __( 'Atención a la Ciudadanía', 'hello-elementor-child' ),
			'href'  => '#',
			'has_children' => true,
		],
		[
			'label' => __( 'Transparencia', 'hello-elementor-child' ),
			'href'  => '#',
			'has_children' => false,
		],
		[
			'label' => __( 'Participa', 'hello-elementor-child' ),
			'href'  => '#',
			'has_children' => false,
		],
	];

	echo '<ul class="institutional-header__menu">';

	foreach ( $items as $item ) {
		$classes = [ 'institutional-header__menu-item' ];
		if ( ! empty( $item['has_children'] ) ) {
			$classes[] = 'has-dropdown';
		}

		printf(
			'<li class="%s"><a href="%s" class="institutional-header__link">%s</a></li>',
			esc_attr( implode( ' ', $classes ) ),
			esc_url( $item['href'] ),
			esc_html( $item['label'] )
		);
	}

	echo '</ul>';
}
