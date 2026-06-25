<?php
/**
 * Institutional header template.
 *
 * Sobrescribe template-parts/header.php del padre (Hello Elementor).
 * Estructura simplificada:
 *   1. Top Bar GOV.CO (solo logo institucional)
 *   2. Main Navbar (escudo + menú + buscador)
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Resoluciones de medios del Media Library.
$hec_escudo_id = (int) apply_filters( 'hec_header_escudo_id', 2471 );
$hec_govco_id  = (int) apply_filters( 'hec_header_govco_id', 4147 );

$hec_escudo_url = $hec_escudo_id ? wp_get_attachment_image_url( $hec_escudo_id, 'medium' ) : '';
$hec_govco_url  = $hec_govco_id  ? wp_get_attachment_image_url( $hec_govco_id,  'full' )    : '';

if ( ! $hec_escudo_url ) {
	$hec_escudo_url = get_stylesheet_directory_uri() . '/assets/images/escudo_color.png';
}
if ( ! $hec_govco_url ) {
	$hec_govco_url = get_stylesheet_directory_uri() . '/assets/images/logo-govco.svg';
}
?>

<!-- ============================================================
     1. TOP BAR GOV.CO  (spec sección 3.1)
     ============================================================ -->
<div class="govco-topbar" role="banner" aria-label="Barra superior GOV.CO">
	<div class="govco-topbar__inner">

		<div class="govco-topbar__brand">
			<a href="https://www.gov.co/" class="govco-topbar__logo-link" target="_blank" rel="noopener noreferrer" aria-label="GOV.CO">
				<?php if ( $hec_govco_url ) : ?>
					<img src="<?php echo esc_url( $hec_govco_url ); ?>" alt="GOV.CO" class="govco-topbar__logo" loading="lazy" decoding="async">
				<?php endif; ?>
			</a>
		</div>

	</div>
</div>

<!-- ============================================================
     2. MAIN NAVBAR INSTITUCIONAL  (spec sección 3.2)
     Una sola línea horizontal: [Escudo] [Menú] [Buscador]
     ============================================================ -->
<header id="site-header" class="site-header institutional-header header-full-width" role="banner">
	<div class="institutional-header__inner">

		<!-- Branding: solo escudo -->
		<div class="institutional-header__branding">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="institutional-header__logo" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( $hec_escudo_url ) : ?>
					<img src="<?php echo esc_url( $hec_escudo_url ); ?>" alt="Escudo de Armas de la Gobernación de Antioquia" class="institutional-header__shield" loading="eager" decoding="async">
				<?php endif; ?>
			</a>
		</div>

		<!-- Navegación principal (menú real del sitio) -->
		<nav class="institutional-header__nav" aria-label="<?php echo esc_attr__( 'Menú principal', 'hello-elementor-child' ); ?>">

			<button type="button"
				class="institutional-header__menu-toggle"
				aria-expanded="false"
				aria-controls="hec-main-menu"
				aria-label="<?php echo esc_attr__( 'Abrir menú principal', 'hello-elementor-child' ); ?>">
				<span class="institutional-header__menu-toggle-bar" aria-hidden="true"></span>
				<span class="institutional-header__menu-toggle-bar" aria-hidden="true"></span>
				<span class="institutional-header__menu-toggle-bar" aria-hidden="true"></span>
			</button>

			<?php
			if ( has_nav_menu( 'hec-header-main' ) ) {
				wp_nav_menu( [
					'theme_location'  => 'hec-header-main',
					'container'       => 'div',
					'container_class' => 'institutional-header__menu-panel',
					'container_id'    => 'hec-main-menu',
					'menu_class'      => 'institutional-header__menu',
					'depth'           => 2,
					'fallback_cb'     => '__return_false',
				] );
			} else {
				echo '<div class="institutional-header__menu-panel" id="hec-main-menu">';
				hec_render_header_fallback_menu();
				echo '</div>';
			}
			?>
		</nav>

		<!-- Buscador -->
		<div class="institutional-header__actions">
			<form role="search" method="get" class="institutional-header__search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="hec-search-input" class="screen-reader-text"><?php esc_html_e( 'Buscar en el sitio', 'hello-elementor-child' ); ?></label>
				<input
					type="search"
					id="hec-search-input"
					name="s"
					class="institutional-header__search-input"
					placeholder="Buscar..."
					value="<?php echo esc_attr( get_search_query() ); ?>"
					autocomplete="off"
				>
				<button type="submit" class="institutional-header__search-submit" aria-label="<?php esc_attr_e( 'Buscar', 'hello-elementor-child' ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<circle cx="11" cy="11" r="7"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
				</button>
			</form>
		</div>

	</div>
</header>
