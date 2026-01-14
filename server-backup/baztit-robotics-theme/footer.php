<?php
/**
 * The footer template file
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<!-- Footer -->
	<footer class="bg-background-dark border-t border-white/10 py-12 px-6 lg:px-8">
		<div class="max-w-7xl mx-auto">
			<!-- Main Footer Navigation -->
			<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-8">
				<!-- Solutions -->
				<div>
					<h3 class="text-white font-display font-bold text-sm mb-4 uppercase tracking-wider">Solutions</h3>
					<?php
					$solutions = get_posts( array(
						'post_type'      => 'solution',
						'posts_per_page' => -1,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
					) );
					
					if ( ! empty( $solutions ) ) {
						?>
						<ul class="space-y-2">
							<?php foreach ( $solutions as $solution ) : ?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $solution->ID ) ); ?>" class="text-gray-500 hover:text-white text-sm transition-colors">
										<?php echo esc_html( $solution->post_title ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
						<?php
					} else {
						?>
						<ul class="space-y-2">
							<li><a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>" class="text-gray-500 hover:text-white text-sm transition-colors">View All Solutions</a></li>
						</ul>
						<?php
					}
					?>
				</div>
				
				<!-- Industries -->
				<div>
					<h3 class="text-white font-display font-bold text-sm mb-4 uppercase tracking-wider">Industries</h3>
					<?php
					$industries = get_posts( array(
						'post_type'      => 'industry',
						'posts_per_page' => -1,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
					) );
					
					if ( ! empty( $industries ) ) {
						?>
						<ul class="space-y-2">
							<?php foreach ( $industries as $industry ) : ?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $industry->ID ) ); ?>" class="text-gray-500 hover:text-white text-sm transition-colors">
										<?php echo esc_html( $industry->post_title ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
						<?php
					} else {
						?>
						<ul class="space-y-2">
							<li><a href="<?php echo esc_url( home_url( '/industries/' ) ); ?>" class="text-gray-500 hover:text-white text-sm transition-colors">View All Industries</a></li>
						</ul>
						<?php
					}
					?>
				</div>
				
				<!-- Case Studies -->
				<div>
					<h3 class="text-white font-display font-bold text-sm mb-4 uppercase tracking-wider">Case Studies</h3>
					<?php
					$case_studies = get_posts( array(
						'post_type'      => 'case_study',
						'posts_per_page' => -1,
						'orderby'        => 'date',
						'order'          => 'DESC',
					) );
					
					if ( ! empty( $case_studies ) ) {
						?>
						<ul class="space-y-2">
							<?php foreach ( $case_studies as $case_study ) : ?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $case_study->ID ) ); ?>" class="text-gray-500 hover:text-white text-sm transition-colors">
										<?php echo esc_html( $case_study->post_title ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
						<?php
					} else {
						?>
						<ul class="space-y-2">
							<li>
								<a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>" class="text-gray-500 hover:text-white text-sm transition-colors">View All Case Studies</a>
							</li>
						</ul>
						<?php
					}
					?>
				</div>
				
				<!-- Contact -->
				<div>
					<h3 class="text-white font-display font-bold text-sm mb-4 uppercase tracking-wider">Contact</h3>
					<ul class="space-y-2">
						<li>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="text-gray-500 hover:text-white text-sm transition-colors">Contact Us</a>
						</li>
						<li>
							<a href="tel:+971551055453" class="text-gray-500 hover:text-white text-sm transition-colors">+971 55 105 5453</a>
						</li>
						<li class="flex items-center gap-2">
							<a href="https://wa.me/375255092206" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-white text-sm transition-colors flex items-center gap-1">
								<span>+375 25 509 2206</span>
								<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-label="WhatsApp">
									<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
								</svg>
							</a>
							<span class="text-gray-500 text-sm">/</span>
							<a href="https://t.me/375255092206" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-white text-sm transition-colors flex items-center gap-1">
								<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-label="Telegram">
									<path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
								</svg>
							</a>
						</li>
						<li>
							<a href="mailto:progprogect@gmail.com" class="text-gray-500 hover:text-white text-sm transition-colors">progprogect@gmail.com</a>
						</li>
					</ul>
				</div>
			</div>
			
			<!-- Sub-footer -->
			<div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-6">
				<div class="flex items-center gap-3">
					<div class="flex size-8 items-center justify-center rounded bg-white/5 text-white">
						<span class="material-symbols-outlined text-[20px]">precision_manufacturing</span>
					</div>
					<span class="text-gray-400 text-sm">© <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</span>
				</div>
				<div class="text-gray-400 text-sm">
					Made with ❤️ in Dubai
				</div>
			</div>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
