<?php
/**
 * Template for displaying single Case Study posts
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	
	<!-- Hero Section -->
	<section class="relative pt-32 pb-20 px-6 lg:px-8">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="absolute inset-0 z-0 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>');">
				<div class="absolute inset-0 bg-[#0a2461]/80"></div>
			</div>
		<?php else : ?>
			<div class="absolute inset-0 z-0 bg-gradient-to-b from-background-dark to-background-dark/95"></div>
		<?php endif; ?>
		<div class="relative z-10 max-w-7xl mx-auto">
			<nav class="text-sm text-gray-300 mb-6" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition-colors">Home</a>
				<span class="mx-2">/</span>
				<a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>" class="hover:text-white transition-colors">Case Studies</a>
				<span class="mx-2">/</span>
				<span class="text-white"><?php the_title(); ?></span>
			</nav>
			
			<?php
			// Определяем категорию/тег для отображения
			$post_slug = get_post_field( 'post_name', get_the_ID() );
			$category_tag = '';
			$tag_class = 'bg-accent';
			
			$terms = get_the_terms( get_the_ID(), 'case_study_tag' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$category_tag = $terms[0]->name;
			} else {
				// Fallback на основе slug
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
			}
			?>
			
			<div class="inline-block px-3 py-1 <?php echo esc_attr( $tag_class ); ?> text-white text-xs font-bold uppercase rounded mb-6"><?php echo esc_html( $category_tag ); ?></div>
			
			<h1 class="text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
				<?php the_title(); ?>
			</h1>
			
			<?php if ( has_excerpt() ) : ?>
				<p class="text-gray-200 text-xl max-w-3xl leading-relaxed">
					<?php the_excerpt(); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<?php
	// Получаем контент поста
	$content = get_the_content();
	
	// Если контент содержит HTML секции, выводим его напрямую
	if ( ! empty( $content ) && ( strpos( $content, '<section' ) !== false || strpos( $content, '<h2' ) !== false ) ) {
		?>
		<!-- Post Content -->
		<div class="entry-content relative w-full">
			<?php
			the_content();
			
			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'baztit-robotics' ),
				'after'  => '</div>',
			) );
			?>
		</div>
		<?php
	} else {
		// Если контента нет, используем базовую структуру
		?>
		<!-- Overview Section -->
		<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
			<div class="max-w-7xl mx-auto">
				<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
					<div>
						<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl mb-6">Project Overview</h2>
						<div class="space-y-4 text-slate-600 dark:text-gray-400 leading-relaxed">
							<?php the_content(); ?>
						</div>
					</div>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="relative rounded-lg overflow-hidden shadow-xl">
							<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto' ) ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
	
	// Добавляем видео секцию для кейса Tire Recycling
	$post_slug = get_post_field( 'post_name', get_the_ID() );
	if ( strpos( $post_slug, 'tire' ) !== false || strpos( $post_slug, 'recycling' ) !== false ) {
		// Ищем видео sorting-2.mov
		$sorting_video_2 = get_posts(array(
			'post_type' => 'attachment',
			'post_mime_type' => 'video',
			'posts_per_page' => 1,
			'meta_query' => array(
				array(
					'key' => '_wp_attached_file',
					'value' => 'sorting-2.mov',
					'compare' => 'LIKE',
				),
			),
		));
		
		if (!empty($sorting_video_2)) :
			?>
			<!-- Video Section -->
			<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
				<div class="max-w-7xl mx-auto">
					<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl mb-12 text-center">Production Video</h2>
					<div class="max-w-4xl mx-auto">
						<div class="relative rounded-lg overflow-hidden shadow-2xl bg-black">
							<video controls class="w-full h-auto">
								<source src="<?php echo esc_url(wp_get_attachment_url($sorting_video_2[0]->ID)); ?>" type="video/quicktime">
								Your browser does not support the video tag.
							</video>
						</div>
						<p class="text-center text-slate-600 dark:text-gray-400 mt-4 text-sm">
							Watch the photo separator in action, automatically detecting and removing textile contaminants from rubber granules.
						</p>
					</div>
				</div>
			</section>
			<?php
		endif;
	}
	?>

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

	<?php
endwhile; // End of the loop.
?>

<?php
get_footer();

