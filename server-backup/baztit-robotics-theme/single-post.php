<?php
/**
 * Template for displaying single blog posts (Resources)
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
	<article class="pt-32 pb-20 px-6 lg:px-8 bg-gradient-to-b from-background-dark">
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
				}
				.dark .article-content table th {
					background-color: rgb(21 27 38);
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
?>

<?php
get_footer();

