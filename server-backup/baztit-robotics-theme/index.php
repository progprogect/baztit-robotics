<?php
/**
 * The main template file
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
	if ( have_posts() ) :
		?>
		<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
			<div class="max-w-7xl mx-auto">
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
			</div>
		</section>
		<?php
	else :
		?>
		<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
			<div class="max-w-4xl mx-auto text-center">
				<p class="text-slate-600 dark:text-gray-400 text-lg">
					<?php esc_html_e( 'Nothing found.', 'baztit-robotics' ); ?>
				</p>
			</div>
		</section>
		<?php
	endif;
	?>
</main>

<?php
get_footer();

