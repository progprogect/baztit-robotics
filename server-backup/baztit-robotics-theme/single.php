<?php
/**
 * The template for displaying all single posts
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Если это обычный пост (ресурс), используем специальную структуру
if ( is_singular( 'post' ) && ! is_singular( 'case_study' ) && ! is_singular( 'solution' ) && ! is_singular( 'industry' ) ) {
	while ( have_posts() ) :
		the_post();
		?>
		
		<!-- Hero Section -->
		<article class="pt-32 pb-20 px-6 lg:px-8 bg-background-dark">
			<div class="max-w-4xl mx-auto">
				<nav class="text-sm text-gray-300 mb-6" aria-label="Breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition-colors">Home</a>
					<span class="mx-2">/</span>
					<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>" class="hover:text-white transition-colors">Resources</a>
					<span class="mx-2">/</span>
					<span class="text-white"><?php the_title(); ?></span>
				</nav>
				
				<?php
				// Определяем категорию для тега
				$categories = get_the_category();
				$category_name = ! empty( $categories ) ? $categories[0]->name : 'Article';
				?>
				
				<div class="mb-6">
					<span class="inline-block px-3 py-1 bg-accent text-white text-xs font-bold uppercase rounded"><?php echo esc_html( $category_name ); ?></span>
				</div>
				
				<h1 class="text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-6">
					<?php the_title(); ?>
				</h1>
				
				<?php if ( has_excerpt() ) : ?>
					<p class="text-gray-300 text-xl mb-8 leading-relaxed">
						<?php the_excerpt(); ?>
					</p>
				<?php endif; ?>
				
				<div class="flex items-center gap-4 text-sm text-gray-400">
					<span><?php echo get_the_date( 'F j, Y' ); ?></span>
					<span>•</span>
					<span>Baztit Robotics Team</span>
				</div>
			</div>
		</article>

		<!-- Article Image -->
		<?php if ( has_post_thumbnail() ) : ?>
			<section class="px-6 lg:px-8 mb-12">
				<div class="max-w-4xl mx-auto">
					<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto rounded-lg shadow-xl' ) ); ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Article Content -->
		<article class="px-6 lg:px-8 pb-24 bg-white dark:bg-background-dark">
			<div class="max-w-4xl mx-auto text-slate-900 dark:text-white">
				<style>
					.article-content h2 {
						font-family: 'Montserrat', sans-serif;
						font-weight: 700;
						font-size: 2rem;
						margin-top: 3rem;
						margin-bottom: 1.5rem;
						color: inherit;
					}
					.article-content h3 {
						font-family: 'Montserrat', sans-serif;
						font-weight: 700;
						font-size: 1.5rem;
						margin-top: 2rem;
						margin-bottom: 1rem;
						color: inherit;
					}
					.article-content p {
						margin-bottom: 1.25rem;
						line-height: 1.75;
						color: inherit;
					}
					.article-content ul, .article-content ol {
						margin-top: 1rem;
						margin-bottom: 1.5rem;
						padding-left: 1.5rem;
					}
					.article-content li {
						margin-bottom: 0.75rem;
						line-height: 1.75;
					}
					.article-content ul ul, .article-content ol ol {
						margin-top: 0.5rem;
						margin-bottom: 0.5rem;
					}
					.article-content strong {
						font-weight: 700;
						color: inherit;
					}
					.article-content table {
						margin-top: 1.5rem;
						margin-bottom: 1.5rem;
						width: 100%;
						border-collapse: collapse;
					}
					.article-content table th,
					.article-content table td {
						border: 1px solid rgb(203 213 225);
						padding: 0.75rem;
						text-align: left;
					}
					.article-content table th {
						background-color: rgb(241 245 249);
						font-weight: 600;
					}
					.dark .article-content table th {
						background-color: rgb(21 27 38);
						border-color: rgb(51 65 85);
					}
					.dark .article-content table th,
					.dark .article-content table td {
						border-color: rgb(51 65 85);
					}
					.article-content .bg-slate-100 {
						background-color: rgb(241 245 249);
					}
					.dark .article-content .bg-slate-100 {
						background-color: rgb(21 27 38);
					}
					.article-content .bg-card-dark {
						background-color: rgb(21 27 38);
					}
					.article-content .border-accent {
						border-color: #FF6B35;
					}
					.article-content .overflow-x-auto {
						overflow-x: auto;
					}
					.article-content .rounded-lg {
						border-radius: 0.5rem;
					}
					.article-content .border-l-4 {
						border-left-width: 4px;
					}
					.article-content .p-6 {
						padding: 1.5rem;
					}
					.article-content .my-6 {
						margin-top: 1.5rem;
						margin-bottom: 1.5rem;
					}
					.article-content .font-semibold {
						font-weight: 600;
					}
					.article-content .mb-2 {
						margin-bottom: 0.5rem;
					}
				</style>
				<div class="article-content">
					<?php
					the_content();
					
					wp_link_pages( array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'baztit-robotics' ),
						'after'  => '</div>',
					) );
					?>
				</div>
			</div>
		</article>

		<!-- CTA Section -->
		<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
			<div class="max-w-5xl mx-auto rounded-2xl bg-gradient-to-r from-primary to-[#05153f] p-10 md:p-16 text-center relative overflow-hidden shadow-2xl">
				<div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-accent/20 rounded-full blur-3xl"></div>
				<div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-secondary-accent/10 rounded-full blur-3xl"></div>
				<div class="relative z-10 flex flex-col items-center gap-6">
					<h2 class="text-white font-display font-bold text-3xl md:text-5xl leading-tight">
						Ready to Ensure Compliance?
					</h2>
					<p class="text-gray-300 text-lg max-w-2xl mx-auto mb-4">
						<strong>Special Offer for UAE Manufacturers:</strong><br>
						✨ Free compliance audit ($5,000 value)<br>
						✨ 15% discount for contracts signed before March 31, 2026<br>
						✨ Accelerated implementation (6–8 weeks instead of 12)
					</p>
					<div class="flex flex-col sm:flex-row gap-4 w-full justify-center">
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg">
							Request Free Audit
						</a>
						<a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-transparent border border-white/30 hover:bg-white/10 transition-all text-white text-base font-bold font-display uppercase tracking-wider">
							View Solutions
						</a>
					</div>
				</div>
			</div>
		</section>

		<?php
	endwhile; // End of the loop.
	
	get_footer();
	exit;
}

// Для остальных типов постов (case_study, solution, industry) используем стандартную структуру
?>

<main id="main" class="site-main pt-20">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		
		<!-- Post Header -->
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="entry-header relative pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-background-dark to-background-dark/95">
				<div class="max-w-4xl mx-auto">
					<?php
					if ( is_singular( 'case_study' ) ) :
						$terms = get_the_terms( get_the_ID(), 'case_study_tag' );
						if ( $terms && ! is_wp_error( $terms ) ) :
							?>
							<div class="mb-4">
								<?php foreach ( $terms as $term ) : ?>
									<span class="inline-flex items-center px-3 py-1 rounded-full bg-accent text-white text-sm font-bold uppercase mr-2">
										<?php echo esc_html( $term->name ); ?>
									</span>
								<?php endforeach; ?>
							</div>
							<?php
						endif;
					endif;
					?>
					
					<h1 class="entry-title text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
						<?php the_title(); ?>
					</h1>
					
					<?php if ( has_excerpt() ) : ?>
						<p class="text-gray-300 text-xl max-w-3xl leading-relaxed">
							<?php the_excerpt(); ?>
						</p>
					<?php endif; ?>
					
					<div class="entry-meta mt-6 text-gray-400 text-sm">
						<span class="posted-on">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</span>
					</div>
				</div>
			</header>
			
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="post-thumbnail max-w-7xl mx-auto px-6 lg:px-8 -mt-8 mb-8">
					<?php the_post_thumbnail( 'large', array( 'class' => 'w-full rounded-lg shadow-xl' ) ); ?>
				</div>
			<?php endif; ?>
			
			<!-- Post Content -->
			<div class="entry-content relative w-full bg-white dark:bg-background-dark py-12 px-6 lg:px-8">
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
					
					<?php
					// Добавляем видео секцию для кейса Tire Recycling
					if ( is_singular( 'case_study' ) ) {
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
					}
					?>
					
					<?php
					// Post meta (categories, tags)
					if ( has_category() || has_tag() ) :
						?>
						<footer class="entry-footer mt-12 pt-8 border-t border-slate-200 dark:border-white/10">
							<?php
							if ( has_category() ) :
								?>
								<div class="categories mb-4">
									<span class="text-sm font-semibold text-slate-900 dark:text-white mr-2"><?php esc_html_e( 'Categories:', 'baztit-robotics' ); ?></span>
									<?php the_category( ', ' ); ?>
								</div>
								<?php
							endif;
							
							if ( has_tag() ) :
								?>
								<div class="tags">
									<span class="text-sm font-semibold text-slate-900 dark:text-white mr-2"><?php esc_html_e( 'Tags:', 'baztit-robotics' ); ?></span>
									<?php the_tags( '', ', ', '' ); ?>
								</div>
								<?php
							endif;
							?>
						</footer>
						<?php
					endif;
					?>
				</div>
			</div>
		</article>
		
		<?php
		// Navigation between posts
		the_post_navigation( array(
			'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'baztit-robotics' ) . '</span> <span class="nav-title">%title</span>',
			'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'baztit-robotics' ) . '</span> <span class="nav-title">%title</span>',
		) );
		
		// If comments are open or we have at least one comment, load up the comment template.
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
		
	endwhile; // End of the loop.
	?>
</main>

<?php
get_footer();
