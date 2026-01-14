<?php
/**
 * Template for Technology page (Own Manufacturing)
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
				<span class="text-white">Own Manufacturing</span>
			</nav>
			<h1 class="text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
				Own Manufacturing
			</h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="text-gray-200 text-xl max-w-3xl leading-relaxed mb-8">
					<?php the_excerpt(); ?>
				</p>
			<?php else : ?>
				<p class="text-gray-200 text-xl max-w-3xl leading-relaxed mb-8">
					Custom-developed automation solutions designed and manufactured in-house. Our proprietary products integrate seamlessly with any production line.
				</p>
			<?php endif; ?>
		</div>
	</section>

	<!-- Products Section -->
	<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
		<div class="max-w-7xl mx-auto">
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12 text-center">
				Our Products
			</h2>
			
			<!-- Photo Separator Card -->
			<div class="bg-slate-50 dark:bg-card-dark rounded-lg border border-slate-200 dark:border-white/10 overflow-hidden">
				<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8 lg:p-12">
					<!-- Left Column: Images and Video -->
					<div class="space-y-6">
						<?php
						// Получаем изображения из контента или медиатеки
						$content = get_the_content();
						
						// Ищем изображения в контенте
						preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches);
						$images = array();
						foreach ($matches[1] as $img_url) {
							if (strpos($img_url, 'photo-separator') !== false || strpos($img_url, 'wp-content/uploads') !== false) {
								$images[] = $img_url;
							}
						}
						
						// Если изображения не найдены в контенте, используем загруженные
						if (empty($images)) {
							$attachments = get_attached_media('image', get_the_ID());
							foreach ($attachments as $attachment) {
								$images[] = wp_get_attachment_image_url($attachment->ID, 'full');
							}
						}
						
						// Используем известные изображения Photo Separator
						$photo_separator_1 = wp_get_attachment_image_url(56, 'full'); // photo-separator-1
						$photo_separator_2 = wp_get_attachment_image_url(57, 'full'); // photo-separator-2
						
						if ($photo_separator_1) :
							?>
							<div class="relative rounded-lg overflow-hidden">
								<img src="<?php echo esc_url($photo_separator_1); ?>" alt="Photo Separator System" class="w-full h-auto rounded-lg">
							</div>
							<?php
						endif;
						
						if ($photo_separator_2) :
							?>
							<div class="relative rounded-lg overflow-hidden">
								<img src="<?php echo esc_url($photo_separator_2); ?>" alt="Photo Separator Electronics" class="w-full h-auto rounded-lg">
							</div>
							<?php
						endif;
						
						// Видео
						$sorting_video = get_posts(array(
							'post_type' => 'attachment',
							'post_mime_type' => 'video',
							'posts_per_page' => 1,
							'meta_query' => array(
								array(
									'key' => '_wp_attached_file',
									'value' => 'sorting.mov',
									'compare' => 'LIKE',
								),
							),
						));
						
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
						
						if (!empty($sorting_video) || !empty($sorting_video_2)) :
							?>
							<div class="relative rounded-lg overflow-hidden bg-black">
								<video controls class="w-full h-auto rounded-lg">
									<?php if (!empty($sorting_video)) : ?>
										<source src="<?php echo esc_url(wp_get_attachment_url($sorting_video[0]->ID)); ?>" type="video/quicktime">
									<?php endif; ?>
									<?php if (!empty($sorting_video_2)) : ?>
										<source src="<?php echo esc_url(wp_get_attachment_url($sorting_video_2[0]->ID)); ?>" type="video/quicktime">
									<?php endif; ?>
									Your browser does not support the video tag.
								</video>
							</div>
							<?php
						endif;
						?>
					</div>
					
					<!-- Right Column: Content -->
					<div class="space-y-6">
						<div>
							<div class="flex items-center gap-3 mb-4">
								<div class="flex size-12 items-center justify-center rounded bg-accent/10 text-accent">
									<span class="material-symbols-outlined text-[32px]">camera_enhance</span>
								</div>
								<h3 class="text-slate-900 dark:text-white text-3xl font-display font-bold">Photo Separator</h3>
							</div>
							<p class="text-slate-600 dark:text-gray-400 text-lg leading-relaxed mb-6">
								Our proprietary photo separator solution uses visual object recognition on production lines to inspect and classify products, identifying quality items and defects, detecting imperfections, and automatically sorting defective items.
							</p>
						</div>

						<!-- Technical Specifications -->
						<div class="bg-slate-50 dark:bg-card-dark rounded-lg p-6 border border-slate-200 dark:border-white/10">
							<h4 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-4">Technical Specifications</h4>
							<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
								<div class="space-y-3">
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Processing Speed</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">Up to 10,000 items/hour</span>
									</div>
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Recognition Accuracy</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">99.5%+</span>
									</div>
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Camera Resolution</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">Up to 4K</span>
									</div>
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Detection Speed</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">&lt;50ms per item</span>
									</div>
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Object Size Range</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">1mm - 500mm</span>
									</div>
								</div>
								<div class="space-y-3">
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Operating Temperature</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">0°C to 50°C</span>
									</div>
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Interface</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">Ethernet, RS-485, Modbus</span>
									</div>
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Software Platform</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">Linux-based</span>
									</div>
									<div class="flex justify-between items-start">
										<span class="text-slate-600 dark:text-gray-400 text-sm">Installation</span>
										<span class="text-slate-900 dark:text-white font-semibold text-right text-sm">Wall/ceiling mount</span>
									</div>
								</div>
							</div>
						</div>

						<!-- Key Features -->
						<div class="space-y-4">
							<h4 class="text-slate-900 dark:text-white text-xl font-display font-bold">Key Features</h4>
							<div class="space-y-3">
								<div class="flex items-start gap-3">
									<span class="text-accent mt-1">✓</span>
									<div>
										<span class="text-slate-900 dark:text-white font-semibold">Universal Integration</span>
										<p class="text-slate-600 dark:text-gray-400 text-sm">Designed to integrate seamlessly into any production process, regardless of object size, complexity, or defect detection requirements.</p>
									</div>
								</div>
								<div class="flex items-start gap-3">
									<span class="text-accent mt-1">✓</span>
									<div>
										<span class="text-slate-900 dark:text-white font-semibold">Easy & Affordable</span>
										<p class="text-slate-600 dark:text-gray-400 text-sm">Simple integration with existing production lines at a fraction of the cost of custom solutions.</p>
									</div>
								</div>
								<div class="flex items-start gap-3">
									<span class="text-accent mt-1">✓</span>
									<div>
										<span class="text-slate-900 dark:text-white font-semibold">Flexible Separation Methods</span>
										<p class="text-slate-600 dark:text-gray-400 text-sm">Supports both pneumatic nozzles for small particles and larger separators for bigger objects (e.g., apples) that divert items to separate collection zones.</p>
									</div>
								</div>
							</div>
						</div>

						<!-- Technical Details -->
						<div class="bg-white dark:bg-background-dark rounded-lg p-6 border border-slate-200 dark:border-white/10">
							<h4 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-4">Technical Details</h4>
							<div class="space-y-3">
								<div class="flex justify-between items-start">
									<span class="text-slate-600 dark:text-gray-400">Technology Base</span>
									<span class="text-slate-900 dark:text-white font-semibold text-right">Computer Vision & Hikrobotics Cameras</span>
								</div>
								<div class="flex justify-between items-start">
									<span class="text-slate-600 dark:text-gray-400">Electronics</span>
									<span class="text-slate-900 dark:text-white font-semibold text-right">Custom-developed PCBs</span>
								</div>
								<div class="flex justify-between items-start">
									<span class="text-slate-600 dark:text-gray-400">Starting Price</span>
									<span class="text-slate-900 dark:text-white font-semibold text-right">From $10,000</span>
								</div>
								<div class="flex justify-between items-start">
									<span class="text-slate-600 dark:text-gray-400">Development Time</span>
									<span class="text-slate-900 dark:text-white font-semibold text-right">From 1 month</span>
								</div>
								<div class="flex justify-between items-start">
									<span class="text-slate-600 dark:text-gray-400">Price Factors</span>
									<span class="text-slate-900 dark:text-white font-semibold text-right">Production capacity & functionality</span>
								</div>
							</div>
						</div>

						<!-- CTA -->
						<div class="pt-4">
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="inline-flex items-center justify-center rounded-sm h-12 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg">
								Request Quote for Photo Separator
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- How It Works Section -->
	<section class="py-24 px-6 lg:px-8 bg-slate-100 dark:bg-[#0F141F]">
		<div class="max-w-7xl mx-auto">
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12 text-center">
				How It Works
			</h2>
			<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
				<div class="bg-white dark:bg-card-dark p-8 rounded-lg border border-slate-200 dark:border-white/10">
					<div class="flex size-12 items-center justify-center rounded bg-secondary-accent/10 text-secondary-accent mb-4">
						<span class="material-symbols-outlined text-[32px]">visibility</span>
					</div>
					<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3">Visual Recognition</h3>
					<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
						Hikrobotics cameras capture images of objects on the production line. Our computer vision algorithms analyze each item in real-time.
					</p>
				</div>
				<div class="bg-white dark:bg-card-dark p-8 rounded-lg border border-slate-200 dark:border-white/10">
					<div class="flex size-12 items-center justify-center rounded bg-secondary-accent/10 text-secondary-accent mb-4">
						<span class="material-symbols-outlined text-[32px]">psychology</span>
					</div>
					<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3">Defect Detection</h3>
					<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
						AI-powered algorithms identify defects, imperfections, and quality issues, classifying items as acceptable or defective.
					</p>
				</div>
				<div class="bg-white dark:bg-card-dark p-8 rounded-lg border border-slate-200 dark:border-white/10">
					<div class="flex size-12 items-center justify-center rounded bg-secondary-accent/10 text-secondary-accent mb-4">
						<span class="material-symbols-outlined text-[32px]">swap_horiz</span>
					</div>
					<h3 class="text-slate-900 dark:text-white text-xl font-display font-bold mb-3">Automatic Sorting</h3>
					<p class="text-slate-600 dark:text-gray-400 leading-relaxed">
						Defective items are automatically separated using pneumatic nozzles (for small particles) or mechanical separators (for larger objects).
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Benefits Section -->
	<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
		<div class="max-w-7xl mx-auto">
			<h2 class="text-slate-900 dark:text-white font-display font-bold text-4xl lg:text-5xl leading-tight mb-12 text-center">
				Why Choose Our Photo Separator?
			</h2>
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
				<div class="text-center">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent mx-auto mb-4">
						<span class="material-symbols-outlined text-[40px]">link</span>
					</div>
					<h3 class="text-slate-900 dark:text-white text-lg font-display font-bold mb-2">Easy Integration</h3>
					<p class="text-slate-600 dark:text-gray-400 text-sm">Seamlessly integrates with any production line, regardless of size or complexity.</p>
				</div>
				<div class="text-center">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent mx-auto mb-4">
						<span class="material-symbols-outlined text-[40px]">attach_money</span>
					</div>
					<h3 class="text-slate-900 dark:text-white text-lg font-display font-bold mb-2">Affordable Solution</h3>
					<p class="text-slate-600 dark:text-gray-400 text-sm">Starting from $10,000, making quality control automation accessible to businesses of all sizes.</p>
				</div>
				<div class="text-center">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent mx-auto mb-4">
						<span class="material-symbols-outlined text-[40px]">schedule</span>
					</div>
					<h3 class="text-slate-900 dark:text-white text-lg font-display font-bold mb-2">Fast Deployment</h3>
					<p class="text-slate-600 dark:text-gray-400 text-sm">Development and deployment from just 1 month, minimizing production downtime.</p>
				</div>
				<div class="text-center">
					<div class="flex size-16 items-center justify-center rounded-full bg-accent/10 text-accent mx-auto mb-4">
						<span class="material-symbols-outlined text-[40px]">precision_manufacturing</span>
					</div>
					<h3 class="text-slate-900 dark:text-white text-lg font-display font-bold mb-2">Custom Electronics</h3>
					<p class="text-slate-600 dark:text-gray-400 text-sm">All PCBs and electronics are our own design, ensuring reliability and customization.</p>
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
					Interested in Our Photo Separator Solution?
				</h2>
				<p class="text-gray-300 text-lg max-w-2xl mx-auto mb-4">
					Contact us to discuss your production line requirements and receive a custom quote tailored to your needs.
				</p>
				<div class="flex flex-col sm:flex-row gap-4 w-full justify-center">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="flex items-center justify-center rounded-sm h-12 px-8 bg-accent hover:bg-accent/90 transition-all text-white text-base font-bold font-display uppercase tracking-wider shadow-lg">
						Request Custom Quote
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

