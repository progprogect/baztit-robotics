<?php
/**
 * The template for displaying all pages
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
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		
		<!-- Page Header -->
		<section class="relative pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-background-dark to-background-dark/95">
			<div class="max-w-7xl mx-auto text-center">
				<h1 class="text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
					<?php the_title(); ?>
				</h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="text-gray-300 text-xl max-w-3xl mx-auto leading-relaxed">
						<?php the_excerpt(); ?>
					</p>
				<?php endif; ?>
			</div>
		</section>
		
		<!-- Page Content -->
		<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
			<div class="max-w-4xl mx-auto">
				<div class="prose prose-lg dark:prose-invert max-w-none">
					<?php
					the_content();
					
					wp_link_pages( array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'baztit-robotics' ),
						'after'  => '</div>',
					) );
					?>
				</div>
			</div>
		</section>
		
		<?php
		// If comments are open or we have at least one comment, load up the comment template.
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
		
	endwhile; // End of the loop.
	?>
</main>

<?php
get_footer();

