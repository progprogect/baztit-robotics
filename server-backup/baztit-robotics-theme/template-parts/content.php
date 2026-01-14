<?php
/**
 * Template part for displaying posts
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="block relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>');">
			<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
		</a>
	<?php endif; ?>
	
	<div class="p-6">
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

