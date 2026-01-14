<?php
/**
 * The template for displaying archive pages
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
	// Если это архив Solutions, перенаправляем на страницу Solutions
	if ( is_post_type_archive( 'solution' ) ) {
		$solutions_page = get_page_by_path( 'solutions' );
		if ( $solutions_page ) {
			wp_redirect( get_permalink( $solutions_page->ID ), 301 );
			exit;
		}
	}
	
	// Case Studies не должны попадать сюда, так как has_archive => false
	// Если все же попали, перенаправляем на страницу Case Studies
	if ( is_post_type_archive( 'case_study' ) ) {
		$case_studies_page = get_page_by_path( 'case-studies' );
		if ( $case_studies_page ) {
			wp_redirect( get_permalink( $case_studies_page->ID ), 301 );
			exit;
		}
	}
	?>
	<!-- Archive Header -->
	<header class="archive-header relative pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-background-dark to-background-dark/95">
		<div class="max-w-7xl mx-auto text-center">
			<?php
			the_archive_title( '<h1 class="archive-title text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">', '</h1>' );
			the_archive_description( '<div class="archive-description text-gray-300 text-xl max-w-3xl mx-auto leading-relaxed">', '</div>' );
			?>
		</div>
	</header>
	
	<!-- Archive Content -->
	<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
		<div class="max-w-7xl mx-auto">
			<?php
			if ( have_posts() ) :
				?>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="block relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( null, 'large' ) ); ?>');">
									<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
								</a>
							<?php endif; ?>
							
							<div class="p-6">
								<?php
								// Show taxonomy terms for custom post types
								if ( is_post_type_archive( 'solution' ) ) {
									$terms = get_the_terms( null, 'solution_category' );
									if ( $terms && ! is_wp_error( $terms ) ) {
										echo '<div class="mb-3">';
										foreach ( $terms as $term ) {
											echo '<span class="px-2 py-1 text-xs rounded bg-accent/10 text-accent mr-2">' . esc_html( $term->name ) . '</span>';
										}
										echo '</div>';
									}
								} elseif ( is_post_type_archive( 'industry' ) ) {
									$terms = get_the_terms( null, 'industry_category' );
									if ( $terms && ! is_wp_error( $terms ) ) {
										echo '<div class="mb-3">';
										foreach ( $terms as $term ) {
											echo '<span class="px-2 py-1 text-xs rounded bg-accent/10 text-accent mr-2">' . esc_html( $term->name ) . '</span>';
										}
										echo '</div>';
									}
								} elseif ( is_post_type_archive( 'case_study' ) ) {
									$terms = get_the_terms( null, 'case_study_tag' );
									if ( $terms && ! is_wp_error( $terms ) ) {
										echo '<div class="mb-3">';
										foreach ( $terms as $term ) {
											echo '<span class="px-2 py-1 text-xs rounded bg-accent/10 text-accent mr-2">' . esc_html( $term->name ) . '</span>';
										}
										echo '</div>';
									}
								}
								?>
								
								<h2 class="entry-title text-slate-900 dark:text-white text-xl font-display font-bold mb-3">
									<a href="<?php the_permalink(); ?>" class="hover:text-accent transition-colors">
										<?php the_title(); ?>
									</a>
								</h2>
								
								<?php if ( has_excerpt() ) : ?>
									<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
										<?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
									</p>
								<?php endif; ?>
								
								<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									<?php esc_html_e( 'Read More', 'baztit-robotics' ); ?> <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</a>
							</div>
						</article>
						<?php
					endwhile;
					?>
				</div>
				
				<?php
				// Pagination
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
					<p class="text-slate-600 dark:text-gray-400 text-lg">
						<?php esc_html_e( 'Nothing found.', 'baztit-robotics' ); ?>
					</p>
				</div>
				<?php
			endif;
			?>
		</div>
	</section>
</main>

<?php
get_footer();

	</section>
</main>

<?php
get_footer();

