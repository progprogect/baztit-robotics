<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main" class="site-main pt-20">
	<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
		<div class="max-w-4xl mx-auto text-center">
			<h1 class="text-slate-900 dark:text-white font-display font-bold text-6xl lg:text-8xl mb-6">404</h1>
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-3xl lg:text-4xl mb-6">
				<?php esc_html_e( 'Page Not Found', 'baztit-robotics' ); ?>
			</h2>
			<p class="text-slate-600 dark:text-gray-400 text-lg mb-8">
				<?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'baztit-robotics' ); ?>
			</p>
			<div class="flex flex-col sm:flex-row gap-4 justify-center">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center justify-center rounded-sm bg-accent hover:bg-accent/90 transition-all h-12 px-8 text-white text-base font-bold font-display uppercase tracking-wider">
					<?php esc_html_e( 'Go to Homepage', 'baztit-robotics' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="inline-flex items-center justify-center rounded-sm border-2 border-accent hover:bg-accent/10 transition-all h-12 px-8 text-accent text-base font-bold font-display uppercase tracking-wider">
					<?php esc_html_e( 'Contact Us', 'baztit-robotics' ); ?>
				</a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();

