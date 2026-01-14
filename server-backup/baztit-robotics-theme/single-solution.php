<?php
/**
 * Template for displaying single Solution posts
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
				<a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>" class="hover:text-white transition-colors">Solutions</a>
				<span class="mx-2">/</span>
				<span class="text-white"><?php the_title(); ?></span>
			</nav>
			<h1 class="text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
				<?php the_title(); ?>
			</h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="text-gray-200 text-xl max-w-3xl leading-relaxed mb-8">
					<?php the_excerpt(); ?>
				</p>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="inline-flex items-center justify-center rounded-sm h-14 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg">
				Request Custom Quote
			</a>
		</div>
	</section>

	<!-- Overview Section -->
	<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
		<div class="max-w-7xl mx-auto">
			<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
				<div>
					<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-6">
						What is <?php the_title(); ?>?
					</h2>
					<div class="prose prose-lg dark:prose-invert max-w-none">
						<?php
						// Получаем контент поста
						$content = get_the_content();
						
						// Разделяем контент на части (Overview и остальное)
						$content_parts = explode( '<!--more-->', $content );
						$overview_content = ! empty( $content_parts[0] ) ? $content_parts[0] : '';
						
						if ( ! empty( $overview_content ) ) {
							echo wp_kses_post( wpautop( $overview_content ) );
						} else {
							// Если нет разделителя, показываем первые параграфы
							$paragraphs = explode( '</p>', $content );
							if ( count( $paragraphs ) > 1 ) {
								echo wp_kses_post( $paragraphs[0] . '</p>' . $paragraphs[1] . '</p>' );
							} else {
								echo wp_kses_post( wpautop( $content ) );
							}
						}
						?>
					</div>
					<?php
					// Получаем ключевые особенности из мета-полей или контента
					$key_features = get_post_meta( get_the_ID(), '_solution_key_features', true );
					if ( ! empty( $key_features ) && is_array( $key_features ) ) :
						?>
						<div class="space-y-3 mt-6">
							<?php foreach ( $key_features as $feature ) : ?>
								<div class="flex items-start gap-3">
									<span class="text-accent mt-1">✓</span>
									<span class="text-slate-600 dark:text-gray-400"><?php echo esc_html( $feature ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
						<?php
					endif;
					?>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="relative rounded-lg overflow-hidden">
						<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto' ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Key Features -->
	<?php
	$key_features_list = get_post_meta( get_the_ID(), '_solution_key_features_list', true );
	if ( ! empty( $key_features_list ) && is_array( $key_features_list ) ) :
		?>
		<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
			<div class="max-w-7xl mx-auto">
				<div class="text-center mb-16">
					<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-4">
						Key Features
					</h2>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php foreach ( $key_features_list as $feature ) : ?>
						<div class="bg-white dark:bg-card-dark p-8 rounded-lg border border-slate-200 dark:border-white/10">
							<?php if ( ! empty( $feature['icon'] ) ) : ?>
								<div class="flex size-12 items-center justify-center rounded bg-secondary-accent/10 text-secondary-accent mb-4">
									<span class="material-symbols-outlined text-[32px]"><?php echo esc_html( $feature['icon'] ); ?></span>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $feature['title'] ) ) : ?>
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3"><?php echo esc_html( $feature['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $feature['description'] ) ) : ?>
								<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
									<?php echo esc_html( $feature['description'] ); ?>
								</p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
	?>

	<!-- Technical Specifications -->
	<?php
	$tech_specs = get_post_meta( get_the_ID(), '_solution_tech_specs', true );
	if ( ! empty( $tech_specs ) && is_array( $tech_specs ) ) :
		?>
		<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
			<div class="max-w-7xl mx-auto">
				<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12 text-center">
					Technical Specifications
				</h2>
				<div class="overflow-x-auto">
					<table class="w-full border-collapse">
						<thead>
							<tr class="bg-slate-100 dark:bg-card-dark">
								<th class="border border-slate-300 dark:border-white/10 px-6 py-4 text-left text-slate-900 dark:text-white font-semibold">Specification</th>
								<th class="border border-slate-300 dark:border-white/10 px-6 py-4 text-left text-slate-900 dark:text-white font-semibold">Details</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $tech_specs as $index => $spec ) : ?>
								<tr class="<?php echo ( $index % 2 === 0 ) ? 'bg-white dark:bg-background-dark' : 'bg-slate-50 dark:bg-card-dark'; ?>">
									<td class="border border-slate-300 dark:border-white/10 px-6 py-4 text-slate-600 dark:text-gray-400"><?php echo esc_html( $spec['name'] ); ?></td>
									<td class="border border-slate-300 dark:border-white/10 px-6 py-4 text-slate-900 dark:text-white"><?php echo esc_html( $spec['value'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</section>
		<?php
	endif;
	?>

	<!-- Applications & Use Cases -->
	<?php
	$applications = get_post_meta( get_the_ID(), '_solution_applications', true );
	if ( ! empty( $applications ) && is_array( $applications ) ) :
		?>
		<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
			<div class="max-w-7xl mx-auto">
				<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12 text-center">
					Where It's Used
				</h2>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php foreach ( $applications as $app ) : ?>
						<div class="bg-white dark:bg-card-dark p-6 rounded-lg border border-slate-200 dark:border-white/10">
							<?php if ( ! empty( $app['icon'] ) ) : ?>
								<div class="flex size-10 items-center justify-center rounded bg-accent/10 text-accent mb-4">
									<span class="material-symbols-outlined text-[24px]"><?php echo esc_html( $app['icon'] ); ?></span>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $app['title'] ) ) : ?>
								<h3 class="text-slate-900 dark:text-white text-lg font-display font-bold mb-2"><?php echo esc_html( $app['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $app['description'] ) ) : ?>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-3">
									<?php echo esc_html( $app['description'] ); ?>
								</p>
							<?php endif; ?>
							<?php if ( ! empty( $app['tags'] ) && is_array( $app['tags'] ) ) : ?>
								<div class="flex flex-wrap gap-2">
									<?php foreach ( $app['tags'] as $tag ) : ?>
										<span class="px-2 py-1 bg-slate-100 dark:bg-background-dark text-xs text-slate-600 dark:text-gray-400 rounded"><?php echo esc_html( $tag ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
	?>

	<!-- Full Content (если есть контент после <!--more-->) -->
	<?php
	$content = get_the_content();
	$content_parts = explode( '<!--more-->', $content );
	if ( count( $content_parts ) > 1 && ! empty( trim( $content_parts[1] ) ) ) :
		?>
		<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
			<div class="max-w-7xl mx-auto">
				<div class="prose prose-lg dark:prose-invert max-w-none">
					<?php echo wp_kses_post( wpautop( $content_parts[1] ) ); ?>
				</div>
			</div>
		</section>
		<?php
	endif;
	?>

	<!-- CTA Section -->
	<section class="py-24 px-6 lg:px-8 bg-background-dark">
		<div class="max-w-5xl mx-auto rounded-2xl bg-gradient-to-r from-primary to-[#05153f] p-10 md:p-16 text-center relative overflow-hidden shadow-2xl">
			<div class="relative z-10 flex flex-col items-center gap-6">
				<h2 class="text-white font-display font-bold text-3xl md:text-5xl leading-tight">
					Interested in <?php the_title(); ?> for Your Production?
				</h2>
				<p class="text-gray-300 text-lg max-w-2xl mx-auto mb-4">
					Contact our engineering team to discuss your specific requirements and receive a custom solution proposal.
				</p>
				<div class="flex flex-col sm:flex-row gap-4 w-full justify-center">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg">
						Get Custom Quote
					</a>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-transparent border border-white/30 hover:bg-white/10 transition-all text-white text-base font-bold font-display uppercase tracking-wider">
						Schedule Consultation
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

