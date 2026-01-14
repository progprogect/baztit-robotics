<?php
/**
 * The header template file
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="dark">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	
	<!-- Favicon -->
	<link rel="icon" type="image/x-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/icon.ico' ); ?>">
	<link rel="shortcut icon" type="image/x-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/icon.ico' ); ?>">
	<link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Icon.png' ); ?>">
	
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-background-light dark:bg-background-dark text-slate-900 dark:text-white font-body selection:bg-accent selection:text-white' ); ?>>
<?php wp_body_open(); ?>
<div class="relative min-h-screen flex flex-col w-full overflow-x-hidden">
	
	<!-- Header -->
	<header class="fixed top-0 left-0 right-0 z-50 w-full transition-all duration-300 bg-[#050a1f] backdrop-blur-md border-b border-white/10">
		<div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-8">
			<!-- Logo -->
			<div class="flex items-center gap-3">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center pt-[15px]">
					<?php
					$custom_logo_id = get_theme_mod( 'custom_logo' );
					if ( $custom_logo_id ) {
						$logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
						if ( $logo && isset( $logo[0] ) ) {
							echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" style="height: 173px; width: auto; object-fit: contain;">';
						} else {
							echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/logo.png' ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" style="height: 173px; width: auto; object-fit: contain;">';
						}
					} else {
						echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/logo.png' ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" style="height: 173px; width: auto; object-fit: contain;">';
					}
					?>
				</a>
			</div>
			
			<!-- Desktop Navigation -->
			<nav class="hidden md:flex items-center gap-10 desktop-nav">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					Baztit_Menus::get_primary_menu();
				} else {
					// Fallback menu
					?>
					<a class="text-gray-300 hover:text-white text-sm font-medium transition-colors" href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>">Solutions</a>
					<a class="text-gray-300 hover:text-white text-sm font-medium transition-colors" href="<?php echo esc_url( home_url( '/industries/' ) ); ?>">Industries</a>
					<a class="text-gray-300 hover:text-white text-sm font-medium transition-colors" href="<?php echo esc_url( home_url( '/technology/' ) ); ?>">Own Manufacturing</a>
					<a class="text-gray-300 hover:text-white text-sm font-medium transition-colors" href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">Case Studies</a>
					<a class="text-gray-300 hover:text-white text-sm font-medium transition-colors" href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Resources</a>
					<a class="text-gray-300 hover:text-white text-sm font-medium transition-colors" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
					<?php
				}
				?>
			</nav>
			
			<!-- CTA Button -->
			<div class="hidden md:flex">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="flex items-center justify-center rounded-sm bg-accent hover:bg-accent/90 transition-colors h-10 px-6 text-white text-sm font-bold font-display tracking-wide uppercase">
					Request Quote
				</a>
			</div>
			
			<!-- Mobile Menu Button -->
			<button class="mobile-menu-button md:hidden text-white" aria-label="Toggle menu" aria-expanded="false">
				<span class="material-symbols-outlined">menu</span>
			</button>
		</div>
		
		<!-- Mobile Menu -->
		<div class="mobile-menu mobile-menu-closed md:hidden fixed inset-0 z-50 bg-[#050a1f] pt-20 overflow-y-auto">
			<!-- Close Button -->
			<button class="mobile-menu-close absolute top-6 right-6 text-white hover:text-accent transition-colors" aria-label="Close menu">
				<span class="material-symbols-outlined text-3xl">close</span>
			</button>
			<nav class="flex flex-col gap-6 px-6 py-8">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					Baztit_Menus::get_mobile_menu();
				} else {
					// Fallback menu
					?>
					<a class="text-white text-lg font-medium transition-colors hover:text-accent" href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>">Solutions</a>
					<a class="text-white text-lg font-medium transition-colors hover:text-accent" href="<?php echo esc_url( home_url( '/industries/' ) ); ?>">Industries</a>
					<a class="text-white text-lg font-medium transition-colors hover:text-accent" href="<?php echo esc_url( home_url( '/technology/' ) ); ?>">Own Manufacturing</a>
					<a class="text-white text-lg font-medium transition-colors hover:text-accent" href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">Case Studies</a>
					<a class="text-white text-lg font-medium transition-colors hover:text-accent" href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Resources</a>
					<a class="text-white text-lg font-medium transition-colors hover:text-accent" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
					<?php
				}
				?>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="flex items-center justify-center rounded-sm bg-accent hover:bg-accent/90 transition-colors h-12 px-6 text-white text-base font-bold font-display tracking-wide uppercase mt-4">
					Request Quote
				</a>
			</nav>
		</div>
	</header>

