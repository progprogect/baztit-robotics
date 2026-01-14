<?php
/**
 * CTA Section Template Part
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cta_title = get_theme_mod( 'cta_title', 'Ready to Automate Your Line?' );
$cta_description = get_theme_mod( 'cta_description', 'Contact our engineering team today to discuss your specific requirements and receive a custom automation proposal.' );
$cta_primary_text = get_theme_mod( 'cta_primary_text', 'Get in Touch' );
$cta_primary_url = get_theme_mod( 'cta_primary_url', home_url( '/contact/' ) );
$cta_secondary_text = get_theme_mod( 'cta_secondary_text', 'Download Brochure' );
$cta_secondary_url = get_theme_mod( 'cta_secondary_url', home_url( '/resources/' ) );
?>
<!-- CTA Section -->
<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
	<div class="max-w-5xl mx-auto rounded-2xl bg-gradient-to-r from-primary to-[#05153f] p-10 md:p-16 text-center relative overflow-hidden shadow-2xl">
		<!-- Decorative background elements -->
		<div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-accent/20 rounded-full blur-3xl"></div>
		<div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-secondary-accent/10 rounded-full blur-3xl"></div>
		
		<!-- Content -->
		<div class="relative z-10 flex flex-col items-center gap-6">
			<h2 class="text-white font-display font-bold text-3xl md:text-5xl leading-tight">
				<?php echo esc_html( $cta_title ); ?>
			</h2>
			<p class="text-gray-300 text-lg max-w-2xl mx-auto mb-4">
				<?php echo esc_html( $cta_description ); ?>
			</p>
			<div class="flex flex-col sm:flex-row gap-4 w-full justify-center">
				<a href="<?php echo esc_url( $cta_primary_url ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg">
					<?php echo esc_html( $cta_primary_text ); ?>
				</a>
				<a href="<?php echo esc_url( $cta_secondary_url ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-transparent border border-white/30 hover:bg-white/10 transition-all text-white text-base font-bold font-display uppercase tracking-wider">
					<?php echo esc_html( $cta_secondary_text ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

