<?php
/**
 * Template for Case Studies page
 * Shows Case Studies archive
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Query Case Studies
$case_studies_query = new WP_Query( array(
	'post_type'      => 'case_study',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
?>

<main id="main" class="site-main pt-20">
	<!-- Hero Section -->
	<section class="relative pt-32 pb-20 px-6 lg:px-8 bg-gradient-to-b from-background-dark">
		<div class="max-w-7xl mx-auto text-center">
			<h1 class="text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
				Case Studies
			</h1>
			<p class="text-gray-300 text-xl max-w-3xl mx-auto leading-relaxed">
				Real-world automation solutions delivering measurable results for our clients across various industries.
			</p>
		</div>
	</section>
	
	<!-- Case Studies Grid -->
	<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
		<div class="max-w-7xl mx-auto">
			<?php if ( $case_studies_query->have_posts() ) : ?>
				<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
					<?php while ( $case_studies_query->have_posts() ) : $case_studies_query->the_post(); ?>
						<?php
						// Определяем категорию/тег для отображения
						$post_slug = get_post_field( 'post_name', get_the_ID() );
						$category_tag = '';
						$tag_class = 'bg-accent';
						
						if ( strpos( $post_slug, 'tire' ) !== false || strpos( $post_slug, 'recycling' ) !== false ) {
							$category_tag = 'Recycling Industry';
							$tag_class = 'bg-accent';
						} elseif ( strpos( $post_slug, 'mcdonald' ) !== false ) {
							$category_tag = 'Custom Software Development';
							$tag_class = 'bg-secondary-accent';
						} else {
							$category_tag = 'Case Study';
							$tag_class = 'bg-accent';
						}
						?>
						<a href="<?php the_permalink(); ?>" class="group bg-slate-50 dark:bg-card-dark rounded-lg border border-slate-200 dark:border-white/10 overflow-hidden hover:shadow-xl transition-all duration-300">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="relative h-64 overflow-hidden">
									<img src="<?php echo esc_url( get_the_post_thumbnail_url( null, 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
									<div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
									<div class="absolute bottom-4 left-4 right-4">
										<span class="inline-block px-3 py-1 <?php echo esc_attr( $tag_class ); ?> text-white text-xs font-bold uppercase rounded"><?php echo esc_html( $category_tag ); ?></span>
									</div>
								</div>
							<?php endif; ?>
							
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-2xl font-display font-bold mb-3 group-hover:text-accent transition-colors">
									<?php the_title(); ?>
								</h3>
								
								<?php if ( has_excerpt() ) : ?>
									<p class="text-slate-600 dark:text-gray-400 mb-4 leading-relaxed">
										<?php the_excerpt(); ?>
									</p>
								<?php endif; ?>
								
								<div class="flex items-center gap-2 text-accent font-semibold">
									<span>Read Case Study</span>
									<span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">arrow_forward</span>
								</div>
							</div>
						</a>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="text-center py-24">
					<p class="text-slate-600 dark:text-gray-400 text-lg">No case studies found.</p>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- CTA Section -->
	<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
		<div class="max-w-5xl mx-auto rounded-2xl bg-gradient-to-r from-primary to-[#05153f] p-10 md:p-16 text-center relative overflow-hidden shadow-2xl">
			<div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-accent/20 rounded-full blur-3xl"></div>
			<div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-secondary-accent/10 rounded-full blur-3xl"></div>
			<div class="relative z-10 flex flex-col items-center gap-6">
				<h2 class="text-white font-display font-bold text-3xl md:text-5xl leading-tight">
					Ready to Transform Your Production?
				</h2>
				<p class="text-gray-300 text-lg max-w-2xl mx-auto mb-4">
					Let's discuss how our automation solutions can deliver similar results for your business.
				</p>
				<div class="flex flex-col sm:flex-row gap-4 w-full justify-center">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg">
						Request Consultation
					</a>
					<a href="<?php echo esc_url( home_url( '/technology/' ) ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-transparent border border-white/30 hover:bg-white/10 transition-all text-white text-base font-bold font-display uppercase tracking-wider">
						View Our Solutions
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();

