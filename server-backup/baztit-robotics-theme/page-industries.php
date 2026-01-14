<?php
/**
 * Template for Industries page
 * Shows Industries archive
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Query Industries
$industries_query = new WP_Query( array(
	'post_type'      => 'industry',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );
?>

<main id="main" class="site-main pt-20">
	<!-- Archive Header -->
	<header class="archive-header relative pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-background-dark to-background-dark/95">
		<div class="max-w-7xl mx-auto text-center">
			<nav class="text-sm text-gray-400 mb-6" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition-colors">Home</a>
				<span class="mx-2">/</span>
				<span class="text-white">Industries</span>
			</nav>
			<h1 class="archive-title text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">Industries We Serve</h1>
			<div class="archive-description text-gray-300 text-xl max-w-3xl mx-auto leading-relaxed">
				Specialized automation solutions tailored to your industry's unique challenges and processes
			</div>
		</div>
	</header>
	
	<!-- Archive Content -->
	<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
		<div class="max-w-7xl mx-auto">
			<?php if ( $industries_query->have_posts() ) : ?>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php while ( $industries_query->have_posts() ) : $industries_query->the_post(); ?>
						<?php
						$post_obj = get_post();
						$post_slug = $post_obj ? $post_obj->post_name : '';
						
						// Получаем иконку из мета-поля или определяем по slug
						$icon_map = array(
							'fmcg-food' => 'restaurant',
							'logistics' => 'local_shipping',
							'retail' => 'storefront',
							'pharmaceuticals' => 'medication',
							'automotive' => 'directions_car',
							'rubber-plastics' => 'recycling',
						);
						$icon = isset( $icon_map[ $post_slug ] ) ? $icon_map[ $post_slug ] : 'business';
						?>
						<article class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="block relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( null, 'large' ) ); ?>');">
									<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
								</a>
							<?php endif; ?>
							
							<div class="p-6">
								<div class="flex size-12 items-center justify-center rounded bg-accent/10 text-accent mb-4">
									<span class="material-symbols-outlined text-[32px]"><?php echo esc_html( $icon ); ?></span>
								</div>
								<h2 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3">
									<a href="<?php the_permalink(); ?>" class="hover:text-accent transition-colors">
										<?php the_title(); ?>
									</a>
								</h2>
								
								<?php if ( has_excerpt() ) : ?>
									<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
										<?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
									</p>
								<?php endif; ?>
								
								<?php
								// Получаем ключевые решения из мета-поля
								$key_solutions = get_post_meta( get_the_ID(), '_industry_key_solutions', true );
								if ( ! empty( $key_solutions ) && is_array( $key_solutions ) ) :
									?>
									<div class="space-y-2 mb-4">
										<?php foreach ( array_slice( $key_solutions, 0, 2 ) as $solution ) : ?>
											<?php if ( ! empty( $solution ) ) : ?>
												<div class="flex items-start gap-2">
													<span class="text-accent mt-1">•</span>
													<span class="text-slate-600 dark:text-gray-400 text-sm"><?php echo esc_html( is_array( $solution ) ? ( $solution['title'] ?? '' ) : $solution ); ?></span>
												</div>
											<?php endif; ?>
										<?php endforeach; ?>
									</div>
									<?php
								endif;
								?>
								
								<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Explore Solutions <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="text-center py-24">
					<p class="text-slate-600 dark:text-gray-400 text-lg">No industries found.</p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
