<?php
/**
 * Template for displaying single Industry posts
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
				<a href="<?php echo esc_url( home_url( '/industries/' ) ); ?>" class="hover:text-white transition-colors">Industries</a>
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
				Request Industry Consultation
			</a>
		</div>
	</section>

	<?php
	// Получаем контент поста
	$content = get_the_content();
	
	// Проверяем, есть ли мета-поле с решениями
	$solutions_meta = get_post_meta( get_the_ID(), '_industry_solutions', true );
	$has_solutions_meta = ! empty( $solutions_meta ) && is_array( $solutions_meta );
	
	// Если контент содержит HTML секции, но нет мета-поля с решениями, выводим его напрямую
	// Если есть мета-поле с решениями, выводим Challenges и Benefits из контента (если есть), а Solutions из мета-поля
	if ( ! empty( $content ) && ( strpos( $content, '<section' ) !== false || strpos( $content, '<h2' ) !== false ) && ! $has_solutions_meta ) {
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
		// Если есть мета-поле с решениями, используем структуру с мета-полями
		// Но сначала выводим Challenges из контента, если они есть
		if ( ! empty( $content ) && ( strpos( $content, '<section' ) !== false || strpos( $content, '<h2' ) !== false ) ) {
			// Парсим контент и выводим только Challenges секцию
			$dom = new DOMDocument();
			libxml_use_internal_errors(true);
			$dom->loadHTML('<?xml encoding="UTF-8">' . $content);
			libxml_clear_errors();
			
			$xpath = new DOMXPath($dom);
			
			// Находим секцию Challenges
			$challenges_section = $xpath->query("//section[contains(., 'Challenges')]");
			if ($challenges_section->length > 0) {
				echo $dom->saveHTML($challenges_section->item(0));
			}
		}
		
		// Если контента нет или нет Challenges в контенте, используем структуру по умолчанию
		$challenges_printed = false;
		if ( empty( $content ) || strpos( $content, '<section' ) === false ) {
			$challenges_printed = true;
		?>
		<!-- Challenges Section -->
		<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
			<div class="max-w-7xl mx-auto">
				<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12 text-center">
					Challenges in <?php the_title(); ?>
				</h2>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php
					// Получаем мета-поля для challenges
					$challenges = get_post_meta( get_the_ID(), '_industry_challenges', true );
					if ( ! empty( $challenges ) && is_array( $challenges ) ) {
						foreach ( $challenges as $challenge ) {
							?>
							<div class="p-6 rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark">
								<div class="flex size-12 items-center justify-center rounded bg-accent/10 text-accent mb-4">
									<span class="material-symbols-outlined text-[32px]">warning</span>
								</div>
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3"><?php echo esc_html( $challenge['title'] ?? '' ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
									<?php echo esc_html( $challenge['description'] ?? '' ); ?>
								</p>
							</div>
							<?php
						}
					}
					?>
				</div>
			</div>
		</section>
		<?php
		}
		?>

		<!-- Solutions Section -->
		<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
			<div class="max-w-7xl mx-auto">
				<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12 text-center">
					Our Solutions for <?php the_title(); ?>
				</h2>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php
					// Получаем связанные решения из мета-поля
					$solutions = get_post_meta( get_the_ID(), '_industry_solutions', true );
					
					if ( ! empty( $solutions ) && is_array( $solutions ) ) {
						foreach ( $solutions as $index => $solution ) {
							// Формируем URL решения
							$solution_url = '#';
							if ( ! empty( $solution['url'] ) ) {
								$solution_url = esc_url( $solution['url'] );
							} elseif ( ! empty( $solution['slug'] ) ) {
								$solution_post = get_page_by_path( $solution['slug'], OBJECT, 'solution' );
								if ( $solution_post ) {
									$solution_url = esc_url( get_permalink( $solution_post->ID ) );
								}
							}
							
							// Получаем изображение решения
							$solution_image = '';
							if ( ! empty( $solution['image'] ) ) {
								// Если изображение указано напрямую в мета-поле
								$solution_image = $solution['image'];
							} elseif ( ! empty( $solution['slug'] ) ) {
								// Если указан slug решения, получаем его featured image
								$solution_post = get_page_by_path( $solution['slug'], OBJECT, 'solution' );
								if ( $solution_post && has_post_thumbnail( $solution_post->ID ) ) {
									$solution_image = get_the_post_thumbnail_url( $solution_post->ID, 'large' );
								}
							}
							?>
							<a href="<?php echo $solution_url; ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
								<?php if ( ! empty( $solution_image ) ) : ?>
									<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( $solution_image ); ?>');"></div>
								<?php else : ?>
									<div class="relative h-48 bg-slate-200 dark:bg-slate-700"></div>
								<?php endif; ?>
								<div class="p-6">
									<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3"><?php echo esc_html( $solution['title'] ?? '' ); ?></h3>
									<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
										<?php echo esc_html( $solution['description'] ?? '' ); ?>
									</p>
									<?php if ( ! empty( $solution['features'] ) && is_array( $solution['features'] ) ) : ?>
										<div class="space-y-2 mb-4">
											<?php foreach ( $solution['features'] as $feature ) : ?>
												<div class="flex items-start gap-2">
													<span class="text-accent mt-1">•</span>
													<span class="text-slate-600 dark:text-gray-400 text-sm"><?php echo esc_html( $feature ); ?></span>
												</div>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
									<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
										Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
									</span>
								</div>
							</a>
							<?php
						}
					} else {
						// Если мета-поля нет, пытаемся получить решения через таксономию или связь
						// Получаем решения, связанные с этой индустрией через таксономию
						$post_obj = get_post();
						$industry_slug = $post_obj ? $post_obj->post_name : '';
						$related_solutions = get_posts( array(
							'post_type' => 'solution',
							'posts_per_page' => -1,
							'tax_query' => array(
								array(
									'taxonomy' => 'industry',
									'field'    => 'slug',
									'terms'    => $industry_slug,
								),
							),
						) );
						
						// Если нет через таксономию, пробуем найти по slug индустрии в мета-полях решений
						if ( empty( $related_solutions ) ) {
							$all_solutions = get_posts( array(
								'post_type' => 'solution',
								'posts_per_page' => -1,
							) );
							
							foreach ( $all_solutions as $sol ) {
								$sol_industries = get_post_meta( $sol->ID, '_solution_industries', true );
								if ( ! empty( $sol_industries ) && is_array( $sol_industries ) && in_array( $industry_slug, $sol_industries ) ) {
									$related_solutions[] = $sol;
								}
							}
						}
						
						// Отображаем найденные решения
						foreach ( $related_solutions as $sol ) {
							$sol_image = has_post_thumbnail( $sol->ID ) ? get_the_post_thumbnail_url( $sol->ID, 'large' ) : '';
							?>
							<a href="<?php echo esc_url( get_permalink( $sol->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
								<?php if ( ! empty( $sol_image ) ) : ?>
									<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( $sol_image ); ?>');"></div>
								<?php else : ?>
									<div class="relative h-48 bg-slate-200 dark:bg-slate-700"></div>
								<?php endif; ?>
								<div class="p-6">
									<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3"><?php echo esc_html( get_the_title( $sol->ID ) ); ?></h3>
									<?php if ( has_excerpt( $sol->ID ) ) : ?>
										<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
											<?php echo esc_html( get_the_excerpt( $sol->ID ) ); ?>
										</p>
									<?php endif; ?>
									<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
										Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
									</span>
								</div>
							</a>
							<?php
						}
					}
					?>
				</div>
			</div>
		</section>

		<!-- Benefits Section -->
		<?php
		// Проверяем, была ли секция Benefits выведена из контента
		$benefits_printed = false;
		if ( ! empty( $content ) && ( strpos( $content, '<section' ) !== false || strpos( $content, '<h2' ) !== false ) && $has_solutions_meta ) {
			// Парсим контент и выводим только Benefits секцию
			$dom = new DOMDocument();
			libxml_use_internal_errors(true);
			$dom->loadHTML('<?xml encoding="UTF-8">' . $content);
			libxml_clear_errors();
			
			$xpath = new DOMXPath($dom);
			
			// Находим секцию Benefits
			$benefits_section = $xpath->query("//section[contains(., 'Why Automate') or contains(., 'Benefits')]");
			if ($benefits_section->length > 0) {
				echo $dom->saveHTML($benefits_section->item(0));
				$benefits_printed = true;
			}
		}
		
		// Если Benefits не были выведены из контента, используем мета-поля
		if ( ! $benefits_printed ) {
		?>
		<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
			<div class="max-w-7xl mx-auto">
				<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12 text-center">
					Why Automate Your <?php the_title(); ?> Operations?
				</h2>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
					<?php
					// Получаем мета-поля для benefits
					$benefits = get_post_meta( get_the_ID(), '_industry_benefits', true );
					if ( ! empty( $benefits ) && is_array( $benefits ) ) {
						foreach ( $benefits as $benefit ) {
							?>
							<div class="text-center">
								<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent mx-auto mb-4">
									<span class="material-symbols-outlined text-[40px]"><?php echo esc_html( $benefit['icon'] ?? 'check_circle' ); ?></span>
								</div>
								<h3 class="text-slate-900 dark:text-white text-lg font-display font-bold mb-2"><?php echo esc_html( $benefit['title'] ?? '' ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm"><?php echo esc_html( $benefit['description'] ?? '' ); ?></p>
							</div>
							<?php
						}
					}
					?>
				</div>
			</div>
		</section>
		<?php
		}
	}
	?>

	<!-- CTA Section -->
	<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
		<div class="max-w-5xl mx-auto rounded-2xl bg-gradient-to-r from-primary to-[#05153f] p-10 md:p-16 text-center relative overflow-hidden shadow-2xl">
			<div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-accent/20 rounded-full blur-3xl"></div>
			<div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-secondary-accent/10 rounded-full blur-3xl"></div>
			<div class="relative z-10 flex flex-col items-center gap-6">
				<h2 class="text-white font-display font-bold text-3xl md:text-5xl leading-tight">
					Ready to Automate Your <?php the_title(); ?> Operations?
				</h2>
				<p class="text-gray-300 text-lg max-w-2xl mx-auto mb-4">
					Our team specializes in <?php echo esc_html( strtolower( get_the_title() ) ); ?> automation and can design solutions tailored to your operations and needs.
				</p>
				<div class="flex flex-col sm:flex-row gap-4 w-full justify-center">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg">
						Request Consultation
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

