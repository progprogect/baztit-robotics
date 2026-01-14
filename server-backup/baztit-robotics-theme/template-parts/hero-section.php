<?php
/**
 * Hero Section Template Part
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_title = get_theme_mod( 'hero_title', 'Agile Industrial <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">Robotics Engineered</span> <br/>for Production <span class="text-white">in UAE</span>.' );
$hero_subtitle = get_theme_mod( 'hero_subtitle', 'We combine proven ready-made solutions with custom tuning for each production process, delivering stability, cost efficiency, rapid deployment, and seamless integration into your specific manufacturing workflows.' );
$hero_bg_image = get_theme_mod( 'hero_bg_image', 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=1920&h=1080&fit=crop' );
$hero_badge_text = get_theme_mod( 'hero_badge_text', 'New Gen-5 Available' );
$hero_cta_primary_text = get_theme_mod( 'hero_cta_primary_text', 'Request a Quote' );
$hero_cta_primary_url = get_theme_mod( 'hero_cta_primary_url', home_url( '/contact/' ) );
$hero_cta_secondary_text = get_theme_mod( 'hero_cta_secondary_text', 'View Case Studies' );
$hero_cta_secondary_url = get_theme_mod( 'hero_cta_secondary_url', home_url( '/case-studies/' ) );
?>
<!-- Hero Section -->
<section class="relative flex min-h-screen w-full flex-col justify-center items-center pt-20">
	<!-- Background Image with Overlay -->
	<div class="absolute inset-0 z-0 w-full h-full bg-cover bg-center bg-no-repeat" 
		 data-alt="Futuristic robotic arm on a high-tech assembly line" 
		 style="background-image: url('<?php echo esc_url( $hero_bg_image ); ?>');">
		<div class="absolute inset-0 bg-[#0a2461]/80 mix-blend-multiply"></div>
		<div class="absolute inset-0 bg-gradient-to-b from-[#0a2461]/90 via-[#0a2461]/50 to-background-dark"></div>
	</div>

	<!-- Content -->
	<div class="relative z-10 w-full max-w-7xl px-6 lg:px-8 flex flex-col items-start gap-8 py-20 lg:py-32">
		<div class="max-w-3xl space-y-6">
			<!-- Badge -->
			<?php if ( $hero_badge_text ) : ?>
			<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm">
				<span class="flex h-2 w-2 rounded-full bg-secondary-accent animate-pulse"></span>
				<span class="text-secondary-accent text-xs font-bold uppercase tracking-wider"><?php echo esc_html( $hero_badge_text ); ?></span>
			</div>
			<?php endif; ?>

			<!-- Headline -->
			<h1 class="text-white font-display font-extrabold text-5xl md:text-6xl lg:text-7xl leading-[1.1] tracking-tight drop-shadow-lg">
				<?php echo wp_kses_post( $hero_title ); ?>
			</h1>

			<!-- Subheadline -->
			<p class="text-gray-200 text-lg md:text-xl font-light leading-relaxed max-w-2xl text-shadow-sm">
				<?php echo esc_html( $hero_subtitle ); ?>
			</p>

			<!-- CTA Buttons -->
			<div class="flex flex-wrap gap-4 pt-4">
				<a href="<?php echo esc_url( $hero_cta_primary_url ); ?>" class="flex min-w-[160px] items-center justify-center rounded-sm h-14 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg shadow-accent/20">
					<?php echo esc_html( $hero_cta_primary_text ); ?>
				</a>
				<a href="<?php echo esc_url( $hero_cta_secondary_url ); ?>" class="flex min-w-[160px] items-center justify-center rounded-sm h-14 px-8 bg-transparent border-2 border-white hover:bg-white/10 transition-all text-white text-base font-bold font-display uppercase tracking-wider">
					<?php echo esc_html( $hero_cta_secondary_text ); ?>
				</a>
			</div>
		</div>
	</div>

	<!-- Stats Bar - Positioned at bottom of hero -->
	<div class="relative z-20 w-full border-t border-white/10 bg-[#0a2461]/50 backdrop-blur-lg mt-auto">
		<div class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
			<div class="grid grid-cols-2 md:grid-cols-3 gap-8 divide-x divide-white/10">
				<div class="flex flex-col px-4 first:pl-0">
					<span class="text-3xl md:text-4xl font-display font-bold text-white"><?php echo esc_html( get_theme_mod( 'stat_years', '10+' ) ); ?></span>
					<span class="text-sm text-gray-400 font-medium uppercase tracking-wide mt-1">Years Experience</span>
				</div>
				<div class="flex flex-col px-4">
					<span class="text-3xl md:text-4xl font-display font-bold text-white"><?php echo esc_html( get_theme_mod( 'stat_projects', '~50' ) ); ?></span>
					<span class="text-sm text-gray-400 font-medium uppercase tracking-wide mt-1">Projects Completed</span>
				</div>
				<div class="flex flex-col px-4">
					<span class="text-3xl md:text-4xl font-display font-bold text-white"><?php echo esc_html( get_theme_mod( 'stat_support', '24/7' ) ); ?></span>
					<span class="text-sm text-gray-400 font-medium uppercase tracking-wide mt-1">Global Support</span>
				</div>
			</div>
		</div>
	</div>
</section>

