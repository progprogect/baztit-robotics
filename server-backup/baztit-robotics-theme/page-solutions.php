<?php
/**
 * Template for Solutions page
 * Shows Solutions organized by industry (as in local version)
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Получаем все решения
$all_solutions = get_posts( array(
	'post_type'      => 'solution',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );

// Группируем решения по slug для удобства
$solutions_by_slug = array();
foreach ( $all_solutions as $solution ) {
	$solutions_by_slug[ $solution->post_name ] = $solution;
}
?>

<main id="main" class="site-main pt-20">
	<!-- Archive Header -->
	<header class="archive-header relative pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-background-dark to-background-dark/95">
		<div class="max-w-7xl mx-auto">
			<nav class="text-sm text-gray-400 mb-6" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition-colors">Home</a>
				<span class="mx-2">/</span>
				<span class="text-white">Solutions</span>
			</nav>
			<h1 class="text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
				Our Solutions
			</h1>
			<p class="text-gray-300 text-xl max-w-3xl leading-relaxed">
				Comprehensive automation solutions organized by industry, designed to transform your manufacturing operations
			</p>
		</div>
	</header>
	
	<!-- Solutions by Industry -->
	<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
		<div class="max-w-7xl mx-auto">
			
			<!-- FMCG & Food & Beverages -->
			<div class="mb-20">
				<div class="flex items-center gap-4 mb-8">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent">
						<span class="material-symbols-outlined text-[40px]">restaurant</span>
					</div>
					<div>
						<h2 class="text-slate-900 dark:text-white font-display font-bold text-3xl mb-2">FMCG & Food & Beverages</h2>
						<p class="text-slate-600 dark:text-gray-400">Solutions for food production, packaging, and quality control</p>
					</div>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php
					// Vision Systems
					if ( isset( $solutions_by_slug['vision-systems'] ) ) :
						$solution = $solutions_by_slug['vision-systems'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2"><?php echo esc_html( $solution->post_title ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									AI-powered computer vision for real-time quality inspection and defect detection on production lines.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					
					// Robotics Arms
					if ( isset( $solutions_by_slug['robotics-arms'] ) ) :
						$solution = $solutions_by_slug['robotics-arms'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2"><?php echo esc_html( $solution->post_title ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									Pick-and-place robots for automated packaging and palletizing. Handles multiple SKUs and reduces labor costs.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					?>
				</div>
			</div>

			<!-- Logistics, Warehouses & E-commerce -->
			<div class="mb-20">
				<div class="flex items-center gap-4 mb-8">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent">
						<span class="material-symbols-outlined text-[40px]">local_shipping</span>
					</div>
					<div>
						<h2 class="text-slate-900 dark:text-white font-display font-bold text-3xl mb-2">Logistics, Warehouses & E-commerce</h2>
						<p class="text-slate-600 dark:text-gray-400">Warehouse automation and order fulfillment solutions</p>
					</div>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php
					// AMR Robots
					if ( isset( $solutions_by_slug['amr-robots'] ) ) :
						$solution = $solutions_by_slug['amr-robots'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2"><?php echo esc_html( $solution->post_title ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									Autonomous mobile robots for warehouse order fulfillment. Brings shelves to operators or follows picking routes.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					
					// Sortation
					if ( isset( $solutions_by_slug['sortation'] ) ) :
						$solution = $solutions_by_slug['sortation'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2"><?php echo esc_html( $solution->post_title ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									High-speed automated sorting systems with barcode scanning and computer vision for package routing.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					
					// Inventory Control
					if ( isset( $solutions_by_slug['inventory-control'] ) ) :
						$solution = $solutions_by_slug['inventory-control'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2">Inventory Control with CV</h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									Computer vision systems for automated inventory tracking, SKU recognition, and discrepancy detection.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					
					// Robotics Arms (duplicate for Logistics)
					if ( isset( $solutions_by_slug['robotics-arms'] ) ) :
						$solution = $solutions_by_slug['robotics-arms'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2"><?php echo esc_html( $solution->post_title ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									Automated packaging and palletizing solutions for logistics and e-commerce operations.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					?>
				</div>
			</div>

			<!-- Retail -->
			<div class="mb-20">
				<div class="flex items-center gap-4 mb-8">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent">
						<span class="material-symbols-outlined text-[40px]">storefront</span>
					</div>
					<div>
						<h2 class="text-slate-900 dark:text-white font-display font-bold text-3xl mb-2">Retail</h2>
						<p class="text-slate-600 dark:text-gray-400">Front-office automation for retail stores</p>
					</div>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php
					// Shelf Monitoring
					if ( isset( $solutions_by_slug['shelf-monitoring'] ) ) :
						$solution = $solutions_by_slug['shelf-monitoring'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2"><?php echo esc_html( $solution->post_title ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									AI-powered shelf analytics for retail stores. Monitors planogram compliance and detects empty spaces.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					
					// Inventory Control (duplicate for Retail)
					if ( isset( $solutions_by_slug['inventory-control'] ) ) :
						$solution = $solutions_by_slug['inventory-control'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2">Inventory Control with CV</h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									Computer vision systems for automated inventory tracking and shelf monitoring in retail environments.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					?>
				</div>
			</div>

			<!-- Pharmaceuticals -->
			<div class="mb-20">
				<div class="flex items-center gap-4 mb-8">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent">
						<span class="material-symbols-outlined text-[40px]">medication</span>
					</div>
					<div>
						<h2 class="text-slate-900 dark:text-white font-display font-bold text-3xl mb-2">Pharmaceuticals</h2>
						<p class="text-slate-600 dark:text-gray-400">Precision automation for pharmaceutical manufacturing</p>
					</div>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php
					// Vision Systems (duplicate for Pharmaceuticals)
					if ( isset( $solutions_by_slug['vision-systems'] ) ) :
						$solution = $solutions_by_slug['vision-systems'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2"><?php echo esc_html( $solution->post_title ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									AI-powered quality inspection ensuring compliance with strict pharmaceutical standards and regulations.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					
					// Robotics Arms (duplicate for Pharmaceuticals)
					if ( isset( $solutions_by_slug['robotics-arms'] ) ) :
						$solution = $solutions_by_slug['robotics-arms'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2">Automated Packaging & Labeling</h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									Robotic systems for precise packaging and labeling with traceability and compliance features.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					?>
				</div>
			</div>

			<!-- All Industries - Custom Software & Integration -->
			<div class="mb-20">
				<div class="flex items-center gap-4 mb-8">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent">
						<span class="material-symbols-outlined text-[40px]">code</span>
					</div>
					<div>
						<h2 class="text-slate-900 dark:text-white font-display font-bold text-3xl mb-2">Custom Software & Integration</h2>
						<p class="text-slate-600 dark:text-gray-400">Seamless integration solutions for all industries</p>
					</div>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php
					// Integration Services
					if ( isset( $solutions_by_slug['integration-services'] ) ) :
						$solution = $solutions_by_slug['integration-services'];
						setup_postdata( $solution );
						?>
						<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
							<?php if ( has_post_thumbnail( $solution->ID ) ) : ?>
								<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $solution->ID, 'large' ) ); ?>');"></div>
							<?php endif; ?>
							<div class="p-6">
								<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-2"><?php echo esc_html( $solution->post_title ); ?></h3>
								<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
									Custom software development for seamless integration with existing production systems, ERP, WMS, and SCADA.
								</p>
								<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
									Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
								</span>
							</div>
						</a>
						<?php
						wp_reset_postdata();
					endif;
					?>
				</div>
			</div>

		</div>
	</section>

	<!-- CTA Section -->
	<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
		<div class="max-w-5xl mx-auto rounded-2xl bg-gradient-to-r from-primary to-[#05153f] p-10 md:p-16 text-center relative overflow-hidden shadow-2xl">
			<div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-accent/20 rounded-full blur-3xl"></div>
			<div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-secondary-accent/10 rounded-full blur-3xl"></div>
			<div class="relative z-10 flex flex-col items-center gap-6">
				<h2 class="text-white font-display font-bold text-3xl md:text-5xl leading-tight">
					Need a Custom Solution?
				</h2>
				<p class="text-gray-300 text-lg max-w-2xl mx-auto mb-4">
					Our engineering team can design a solution tailored specifically to your production requirements.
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
