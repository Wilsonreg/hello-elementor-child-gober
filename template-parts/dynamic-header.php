<?php
/**
 * Sobrescribe template-parts/dynamic-header.php del padre.
 * Hello Elementor invoca este template cuando Elementor está activo
 * y la experiment "Header/Footer" está habilitada.
 *
 * Reutiliza el markup de template-parts/header.php.
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require __DIR__ . '/header.php';
