<?php
/**
 * The front page template file
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- Hero Section -->
<?php get_template_part( 'template-parts/hero-section' ); ?>

<!-- Value Proposition Section (Why Choose Baztit) -->
<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
	<div class="max-w-7xl mx-auto">
		<div class="flex flex-col lg:flex-row gap-16 items-start">
			<div class="lg:w-1/3 space-y-6 sticky top-24">
				<span class="text-accent font-display font-bold uppercase tracking-wider text-sm">Our Competitive Advantage</span>
				<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight">
					Proven Solutions, Perfectly Tuned.
				</h2>
				<p class="text-slate-600 dark:text-gray-400 text-lg leading-relaxed">
					We combine ready-made solutions with custom tuning for each production process. This approach delivers stability, cost efficiency, rapid deployment, and seamless integration into your specific manufacturing workflows.
				</p>
			</div>
			<div class="lg:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
				<div class="group relative flex flex-col gap-6 rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark p-8 hover:border-accent/50 transition-all duration-300 hover:shadow-xl hover:shadow-accent/5">
					<div class="flex size-14 items-center justify-center rounded bg-secondary-accent/10 text-secondary-accent group-hover:bg-secondary-accent group-hover:text-[#0B1019] transition-colors duration-300">
						<span class="material-symbols-outlined text-[32px]">tune</span>
					</div>
					<div class="space-y-3">
						<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold">Proven Solutions + Custom Tuning</h3>
						<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
							We leverage ready-made solutions and fine-tune them for each production process, ensuring stability, cost efficiency, and perfect integration into your specific workflows.
						</p>
					</div>
				</div>
				<div class="group relative flex flex-col gap-6 rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark p-8 hover:border-accent/50 transition-all duration-300 hover:shadow-xl hover:shadow-accent/5 md:mt-12">
					<div class="flex size-14 items-center justify-center rounded bg-secondary-accent/10 text-secondary-accent group-hover:bg-secondary-accent group-hover:text-[#0B1019] transition-colors duration-300">
						<span class="material-symbols-outlined text-[32px]">speed</span>
					</div>
					<div class="space-y-3">
						<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold">Faster Deployment</h3>
						<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
							By starting with proven solutions and customizing them, we deliver faster implementation times while maintaining reliability and cost-effectiveness.
						</p>
					</div>
				</div>
				<div class="group relative flex flex-col gap-6 rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark p-8 hover:border-accent/50 transition-all duration-300 hover:shadow-xl hover:shadow-accent/5">
					<div class="flex size-14 items-center justify-center rounded bg-secondary-accent/10 text-secondary-accent group-hover:bg-secondary-accent group-hover:text-[#0B1019] transition-colors duration-300">
						<span class="material-symbols-outlined text-[32px]">code</span>
					</div>
					<div class="space-y-3">
						<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold">Custom Software & Integration</h3>
						<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
							Beyond robotics, we develop custom software that seamlessly integrates with your existing production systems, connecting robots, legacy equipment, and enterprise systems for unified workflows.
						</p>
					</div>
				</div>
				<div class="group relative flex flex-col gap-6 rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark p-8 hover:border-accent/50 transition-all duration-300 hover:shadow-xl hover:shadow-accent/5 md:mt-12">
					<div class="flex size-14 items-center justify-center rounded bg-secondary-accent/10 text-secondary-accent group-hover:bg-secondary-accent group-hover:text-[#0B1019] transition-colors duration-300">
						<span class="material-symbols-outlined text-[32px]">school</span>
					</div>
					<div class="space-y-3">
						<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold">Complete Training & Support</h3>
						<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
							From implementation to staff training and ongoing support, we ensure your team is fully equipped to operate and maintain the automation systems.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Problems We Solve Section -->
<section class="relative w-full bg-background-dark py-24 px-6 lg:px-8">
	<div class="max-w-7xl mx-auto">
		<div class="text-center mb-16">
			<span class="text-accent font-display font-bold uppercase tracking-wider text-sm">Common Challenges</span>
			<h2 class="text-white font-display font-bold text-4xl lg:text-5xl leading-tight mt-4">
				Problems We Solve
			</h2>
			<p class="text-gray-400 text-lg max-w-2xl mx-auto mt-6">
				Manufacturing challenges that slow down production and increase costs
			</p>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php
			$problems = array(
				array( 'icon' => 'trending_up', 'title' => 'Manual Processes Don\'t Scale', 'description' => 'As volumes grow, operations break down—delays, errors, and costs increase. Automation enables scaling without expanding your workforce.' ),
				array( 'icon' => 'error', 'title' => 'High Cost of Errors', 'description' => 'Human error leads to defects, mis-sorting, incorrect shipments, and returns. Machine vision and robotics deliver consistent quality and repeatability.' ),
				array( 'icon' => 'verified', 'title' => 'Inconsistent Product Quality', 'description' => 'Quality parameters are hard to control with manual packaging, assembly, or sorting. AI inspection monitors 100% of the flow and detects defects immediately.' ),
				array( 'icon' => 'person_search', 'title' => 'Shortage of Qualified Operators', 'description' => 'Few people want to do complex, monotonous tasks. Robots handle routine work, while people focus on areas requiring flexibility and decision-making.' ),
				array( 'icon' => 'schedule', 'title' => 'Long Order Fulfillment Cycle', 'description' => 'Manual picking, sorting, or packaging slows down the entire production cycle. Robots and automation reduce response time and delivery windows.' ),
				array( 'icon' => 'attach_money', 'title' => 'High Operational Costs', 'description' => 'Manual operations require large staff and constant training. Robotics reduces long-term costs and improves profitability.' ),
				array( 'icon' => 'analytics', 'title' => 'Lack of Process Data', 'description' => 'Many operations aren\'t measured, so they can\'t be improved. IoT + AI create a digital footprint and provide metrics for optimization.' ),
				array( 'icon' => 'verified', 'title' => 'Quality & Safety Compliance Risks', 'description' => 'In food, pharma, and FMCG, standards are strict. Computer vision and automated control improve compliance and transparency.' ),
				array( 'icon' => 'tune', 'title' => 'Flexibility & Adaptation to Product Range', 'description' => 'Frequent changes in packaging or SKUs break manual processes. AI + computer vision help robots adapt to variability.' ),
			);
			
			foreach ( $problems as $problem ) :
				?>
				<div class="group relative flex flex-col gap-4 rounded-lg border border-white/10 bg-card-dark p-8 hover:border-accent/50 transition-all duration-300">
					<div class="flex size-12 items-center justify-center rounded bg-accent/10 text-accent">
						<span class="material-symbols-outlined text-[28px]"><?php echo esc_html( $problem['icon'] ); ?></span>
					</div>
					<h3 class="text-white text-xl font-display font-bold"><?php echo esc_html( $problem['title'] ); ?></h3>
					<p class="text-gray-400 leading-relaxed">
						<?php echo esc_html( $problem['description'] ); ?>
					</p>
				</div>
				<?php
			endforeach;
			?>
		</div>
	</div>
</section>

<!-- Our Approach Section -->
<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
	<div class="max-w-7xl mx-auto">
		<div class="text-center mb-16">
			<span class="text-accent font-display font-bold uppercase tracking-wider text-sm">How We Work</span>
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mt-4">
				Our Implementation Process
			</h2>
			<p class="text-slate-600 dark:text-gray-400 text-lg max-w-2xl mx-auto mt-6">
				We visit your production facility, assess integration opportunities, design the solution, provide estimates, and execute seamless implementation with full training and support.
			</p>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
			<?php
			$steps = array(
				array( 'number' => '1', 'title' => 'On-Site Assessment', 'description' => 'We visit your production facility to understand your specific processes and identify integration opportunities.' ),
				array( 'number' => '2', 'title' => 'Design & Planning', 'description' => 'We design the solution by tuning proven systems to fit your exact production requirements and workflow.' ),
				array( 'number' => '3', 'title' => 'Estimate & Approval', 'description' => 'We provide detailed estimates and work with you to refine the solution before final approval and implementation.' ),
				array( 'number' => '4', 'title' => 'Implementation & Training', 'description' => 'We implement the solution, integrate it seamlessly into your production, and train your staff for optimal operation.' ),
			);
			
			foreach ( $steps as $step ) :
				?>
				<div class="text-center">
					<div class="flex size-16 items-center justify-center rounded-full bg-secondary-accent/10 text-secondary-accent mx-auto mb-4">
						<span class="text-2xl font-display font-bold text-secondary-accent"><?php echo esc_html( $step['number'] ); ?></span>
					</div>
					<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3"><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="text-slate-600 dark:text-gray-400 leading-relaxed text-sm">
						<?php echo esc_html( $step['description'] ); ?>
					</p>
				</div>
				<?php
			endforeach;
			?>
		</div>
	</div>
</section>

<!-- Core Solutions Section -->
<section class="relative w-full bg-background-dark py-24 px-6 lg:px-8">
	<div class="max-w-7xl mx-auto">
		<div class="text-center mb-16">
			<span class="text-accent font-display font-bold uppercase tracking-wider text-sm">What We Offer</span>
			<h2 class="text-white font-display font-bold text-4xl lg:text-5xl leading-tight mt-4">
				Core Solutions
			</h2>
			<p class="text-gray-400 text-lg max-w-2xl mx-auto mt-6">
				Proven automation solutions tuned for your specific production processes
			</p>
		</div>
		<?php
		$solutions_query = new WP_Query( array(
			'post_type'      => 'solution',
			'posts_per_page' => 3,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		) );
		
		if ( $solutions_query->have_posts() ) :
			?>
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
				<?php
				while ( $solutions_query->have_posts() ) :
					$solutions_query->the_post();
					?>
					<a href="<?php the_permalink(); ?>" class="group relative overflow-hidden rounded-lg bg-card-dark border border-white/10 hover:border-accent/50 transition-all duration-300">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( null, 'large' ) ); ?>');">
								<div class="absolute inset-0 bg-gradient-to-t from-background-dark/90 to-transparent"></div>
							</div>
						<?php endif; ?>
						<div class="p-6">
							<h3 class="text-white text-xl font-display font-bold mb-2"><?php the_title(); ?></h3>
							<p class="text-gray-400 text-sm leading-relaxed mb-4">
								<?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
							</p>
							<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
								Learn More <span class="material-symbols-outlined text-sm">arrow_forward</span>
							</span>
						</div>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
		endif;
		?>
		<div class="text-center">
			<a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>" class="inline-flex items-center gap-2 rounded-sm bg-accent hover:bg-accent/90 transition-all h-14 px-8 text-white text-base font-bold font-display uppercase tracking-wider shadow-lg shadow-accent/20">
				View All Solutions
				<span class="material-symbols-outlined">arrow_forward</span>
			</a>
		</div>
	</div>
</section>

<!-- Featured Case Study Section -->
<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
	<div class="max-w-7xl mx-auto">
		<div class="text-center mb-16">
			<span class="text-accent font-display font-bold uppercase tracking-wider text-sm">Success Stories</span>
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mt-4">
				Featured Case Study
			</h2>
		</div>
		<?php
		// Показываем McDonald's кейс специально (как в локальной версии)
		$mcdonalds_case = get_page_by_path( 'mcdonalds-queue-analytics', OBJECT, 'case_study' );
		
		if ( $mcdonalds_case ) :
			$post = $mcdonalds_case;
			setup_postdata( $post );
			?>
			<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="relative overflow-hidden rounded-lg h-96 lg:h-full">
						<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
						<div class="absolute top-4 left-4">
							<span class="inline-flex items-center px-3 py-1 rounded-full bg-accent text-white text-sm font-bold uppercase">FMCG</span>
						</div>
					</div>
				<?php endif; ?>
				<div class="space-y-6">
					<div>
						<h3 class="text-slate-900 dark:text-white text-3xl font-display font-bold mb-4"><?php the_title(); ?></h3>
						<p class="text-slate-600 dark:text-gray-400 leading-relaxed mb-4">
							Developed an advanced queue management system using computer vision to optimize customer flow and reduce wait times across 1,400+ restaurant locations.
						</p>
					</div>
					<div>
						<h4 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3">Challenge</h4>
						<p class="text-slate-600 dark:text-gray-400 leading-relaxed mb-4">
							Managing customer queues efficiently during peak hours while maintaining service quality and reducing perceived wait times.
						</p>
					</div>
					<div>
						<h4 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3">Results</h4>
						<div class="grid grid-cols-2 gap-4">
							<div>
								<div class="text-3xl font-display font-bold text-accent">1,400+</div>
								<div class="text-sm text-slate-600 dark:text-gray-400">Restaurants</div>
							</div>
							<div>
								<div class="text-3xl font-display font-bold text-accent">30%</div>
								<div class="text-sm text-slate-600 dark:text-gray-400">Efficiency Gain</div>
							</div>
						</div>
					</div>
					<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 text-accent font-bold hover:gap-4 transition-all">
						View Full Case Study <span class="material-symbols-outlined">arrow_forward</span>
					</a>
				</div>
			</div>
			<?php
			wp_reset_postdata();
		else :
			// Fallback: показываем последний кейс если McDonald's не найден
			$case_study_query = new WP_Query( array(
				'post_type'      => 'case_study',
				'posts_per_page' => 1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );
			
			if ( $case_study_query->have_posts() ) :
				while ( $case_study_query->have_posts() ) :
					$case_study_query->the_post();
					?>
					<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="relative overflow-hidden rounded-lg h-96 lg:h-full">
								<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
								<div class="absolute top-4 left-4">
									<span class="inline-flex items-center px-3 py-1 rounded-full bg-accent text-white text-sm font-bold uppercase">Case Study</span>
								</div>
							</div>
						<?php endif; ?>
						<div class="space-y-6">
							<div>
								<h3 class="text-slate-900 dark:text-white text-3xl font-display font-bold mb-4"><?php the_title(); ?></h3>
								<div class="text-slate-600 dark:text-gray-400 leading-relaxed mb-4">
									<?php the_excerpt(); ?>
								</div>
							</div>
							<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 text-accent font-bold hover:gap-4 transition-all">
								View Full Case Study <span class="material-symbols-outlined">arrow_forward</span>
							</a>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
		endif;
		?>
	</div>
</section>

<!-- Industries We Serve Section -->
<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
	<div class="max-w-7xl mx-auto">
		<div class="text-center mb-16">
			<span class="text-accent font-display font-bold uppercase tracking-wider text-sm">Industries</span>
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mt-4">
				Industries We Serve
			</h2>
			<p class="text-slate-600 dark:text-gray-400 text-lg max-w-2xl mx-auto mt-6">
				Specialized automation solutions tailored to your industry's unique challenges and processes
			</p>
		</div>
		<?php
		$industries_query = new WP_Query( array(
			'post_type'      => 'industry',
			'posts_per_page' => 6,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		) );
		
		if ( $industries_query->have_posts() ) :
			?>
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php
				while ( $industries_query->have_posts() ) :
					$industries_query->the_post();
					?>
					<a href="<?php the_permalink(); ?>" class="group relative overflow-hidden rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-card-dark hover:border-accent/50 transition-all duration-300">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="relative h-48 bg-cover bg-center" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( null, 'large' ) ); ?>');">
								<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
							</div>
						<?php endif; ?>
						<div class="p-6">
							<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3"><?php the_title(); ?></h3>
							<p class="text-slate-600 dark:text-gray-400 text-sm leading-relaxed mb-4">
								<?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
							</p>
							<span class="inline-flex items-center gap-2 text-accent font-semibold text-sm group-hover:gap-4 transition-all">
								Explore Solutions <span class="material-symbols-outlined text-sm">arrow_forward</span>
							</span>
						</div>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
		endif;
		?>
	</div>
</section>

<!-- Technology Stack Section -->
<section class="relative w-full bg-white dark:bg-background-dark py-24 px-6 lg:px-8">
	<div class="max-w-7xl mx-auto">
		<div class="text-center mb-16">
			<span class="text-accent font-display font-bold uppercase tracking-wider text-sm">Technology</span>
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mt-4">
				Our Technology Stack
			</h2>
			<p class="text-slate-600 dark:text-gray-400 text-lg max-w-2xl mx-auto mt-6">
				Cutting-edge technologies powering our automation solutions
			</p>
		</div>
		<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8">
			<?php
			$technologies = array( 'CV' => 'Computer Vision', 'AI' => 'AI & ML', 'PLC' => 'PLC Systems', 'IoT' => 'IoT Platforms', 'API' => 'REST APIs', 'Cloud' => 'Cloud Services' );
			
			foreach ( $technologies as $abbr => $name ) :
				?>
				<div class="group flex flex-col items-center gap-3 p-6 rounded-lg border border-slate-200 dark:border-white/10 hover:border-accent/50 transition-all cursor-pointer">
					<div class="text-4xl font-bold text-slate-400 group-hover:text-accent transition-colors"><?php echo esc_html( $abbr ); ?></div>
					<span class="text-sm text-slate-600 dark:text-gray-400 text-center"><?php echo esc_html( $name ); ?></span>
				</div>
				<?php
			endforeach;
			?>
		</div>
		<div class="text-center mt-12">
			<a href="<?php echo esc_url( home_url( '/technology/' ) ); ?>" class="inline-flex items-center gap-2 text-accent font-bold hover:gap-4 transition-all">
				Learn More About Our Technology <span class="material-symbols-outlined">arrow_forward</span>
			</a>
		</div>
	</div>
</section>

<!-- CTA Section -->
<?php get_template_part( 'template-parts/cta-section' ); ?>

<?php
get_footer();

