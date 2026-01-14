<?php
/**
 * Template for Resources page
 * Shows Resources/Articles archive
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Query Resources (можно использовать обычные посты или создать CPT для ресурсов)
$resources_query = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => -1,
	'category_name' => 'resources', // Если есть категория resources
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

// Если нет постов в категории resources, получаем все посты
if ( ! $resources_query->have_posts() ) {
	$resources_query = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );
}
?>

<main id="main" class="site-main pt-20">
	<!-- Hero Section -->
	<section class="relative pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-background-dark">
		<div class="max-w-7xl mx-auto text-center">
			<h1 class="text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
				Resources
			</h1>
		</div>
	</section>
	
	<!-- Resources Content -->
	<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
		<div class="max-w-7xl mx-auto">
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12">
				Articles & Resources
			</h2>
			
			<?php if ( $resources_query->have_posts() ) : ?>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php while ( $resources_query->have_posts() ) : $resources_query->the_post(); ?>
						<?php
						// Определяем категорию для тега
						$categories = get_the_category();
						$category_name = ! empty( $categories ) ? $categories[0]->name : 'Article';
						?>
						<a href="<?php the_permalink(); ?>" class="group bg-slate-50 dark:bg-card-dark rounded-lg border border-slate-200 dark:border-white/10 overflow-hidden hover:shadow-xl transition-all duration-300">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="relative h-48 overflow-hidden">
									<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-300' ) ); ?>
									<div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
									<div class="absolute bottom-4 left-4 right-4">
										<span class="inline-block px-3 py-1 bg-accent text-white text-xs font-bold uppercase rounded"><?php echo esc_html( $category_name ); ?></span>
									</div>
								</div>
							<?php endif; ?>
							
							<div class="p-6">
								<?php if ( get_the_date() ) : ?>
									<div class="text-sm text-slate-500 dark:text-gray-400 mb-2">
										<?php echo get_the_date( 'F j, Y' ); ?>
									</div>
								<?php endif; ?>
								
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3 group-hover:text-accent transition-colors line-clamp-2">
									<?php the_title(); ?>
								</h3>
								
								<?php if ( has_excerpt() ) : ?>
									<p class="text-slate-600 dark:text-gray-400 mb-4 leading-relaxed text-sm line-clamp-3">
										<?php the_excerpt(); ?>
									</p>
								<?php endif; ?>
								
								<div class="flex items-center gap-2 text-accent font-semibold text-sm">
									<span>Read Article</span>
									<span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">arrow_forward</span>
								</div>
							</div>
						</a>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="text-center py-24">
					<p class="text-slate-600 dark:text-gray-400 text-lg">No resources found.</p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();

