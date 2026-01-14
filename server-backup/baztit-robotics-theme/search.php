<?php
/**
 * The template for displaying search results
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
	<!-- Search Header -->
	<header class="archive-header relative pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-background-dark to-background-dark/95">
		<div class="max-w-7xl mx-auto text-center">
			<h1 class="archive-title text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
				<?php
				if ( have_posts() ) {
					printf(
						/* translators: %s: search query */
						esc_html__( 'Search Results for: %s', 'baztit-robotics' ),
						'<span class="text-accent">' . esc_html( get_search_query() ) . '</span>'
					);
				} else {
					esc_html_e( 'Nothing Found', 'baztit-robotics' );
				}
				?>
			</h1>
		</div>
	</header>
	
	<!-- Search Results -->
	<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
		<div class="max-w-7xl mx-auto">
			<?php
			if ( have_posts() ) :
				?>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					?>
				</div>
				
				<?php
				the_posts_pagination( array(
					'mid_size'  => 2,
					'prev_text' => '<span class="material-symbols-outlined">arrow_back</span>',
					'next_text' => '<span class="material-symbols-outlined">arrow_forward</span>',
				) );
				?>
				<?php
			else :
				?>
				<div class="text-center py-24">
					<p class="text-slate-600 dark:text-gray-400 text-lg mb-8">
						<?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'baztit-robotics' ); ?>
					</p>
					<?php get_search_form(); ?>
				</div>
				<?php
			endif;
			?>
		</div>
	</section>
</main>

<?php
get_footer();

