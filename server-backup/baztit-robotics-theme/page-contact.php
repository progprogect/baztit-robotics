<?php
/**
 * Template for Contact page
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
	<!-- Hero Section -->
	<section class="relative pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-background-dark to-background-dark/95">
		<div class="max-w-7xl mx-auto text-center">
			<h1 class="text-white font-display font-bold text-5xl lg:text-6xl leading-tight mb-6">
				Get in Touch
			</h1>
			<p class="text-gray-300 text-xl max-w-3xl mx-auto leading-relaxed">
				Contact our engineering team to discuss your automation requirements
			</p>
		</div>
	</section>
	
	<!-- Contact Form Section -->
	<section class="py-24 px-6 lg:px-8 bg-white dark:bg-background-dark">
		<div class="max-w-4xl mx-auto">
			<div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
				<!-- Contact Form -->
				<div>
					<h2 class="text-slate-900 dark:text-white font-display font-bold text-3xl mb-6">Send us a Message</h2>
					<style>
						/* Стили для Contact Form 7, чтобы соответствовать локальной версии */
						.wpcf7-form {
							display: flex;
							flex-direction: column;
							gap: 0;
						}
						.wpcf7-form p {
							margin-bottom: 0;
						}
						.wpcf7-form-control-wrap {
							display: block;
							margin-bottom: 1.5rem;
						}
						/* Убираем placeholder, так как используем label через ::before */
						.wpcf7-form-control::placeholder {
							color: transparent;
						}
						.wpcf7-form-control-wrap::before {
							content: attr(data-name);
							display: block;
							margin-bottom: 0.5rem;
							font-weight: 500;
							font-family: 'Inter', sans-serif;
							color: #36454F;
							font-size: 0.875rem;
						}
						.dark .wpcf7-form-control-wrap::before {
							color: rgb(255 255 255);
						}
						/* Специальные метки для каждого поля */
						.wpcf7-form-control-wrap[data-name="your-name"]::before {
							content: "Full Name *";
						}
						.wpcf7-form-control-wrap[data-name="your-email"]::before {
							content: "Email Address *";
						}
						.wpcf7-form-control-wrap[data-name="your-phone"]::before {
							content: "Phone Number";
						}
						.wpcf7-form-control-wrap[data-name="your-company"]::before {
							content: "Company Name";
						}
						.wpcf7-form-control-wrap[data-name="your-subject"]::before {
							content: "Subject *";
						}
						.wpcf7-form-control-wrap[data-name="your-message"]::before {
							content: "Message *";
						}
						.wpcf7-form-control {
							width: 100%;
							padding: 14px 18px;
							border-radius: 0.375rem;
							border: 2px solid #E8E9EB;
							background-color: rgb(255 255 255);
							color: #36454F;
							font-size: 1rem;
							font-family: 'Inter', sans-serif;
							transition: all 0.2s;
						}
						.dark .wpcf7-form-control {
							border-color: rgba(255, 255, 255, 0.1);
							background-color: rgb(21 27 38);
							color: rgb(255 255 255);
						}
						.wpcf7-form-control:focus {
							outline: none;
							border-color: #0a2461;
							box-shadow: 0 0 0 3px rgba(10, 36, 99, 0.1);
						}
						.wpcf7-textarea {
							min-height: 120px;
							resize: vertical;
						}
						.wpcf7-select {
							appearance: none;
							background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
							background-position: right 0.5rem center;
							background-repeat: no-repeat;
							background-size: 1.5em 1.5em;
							padding-right: 2.5rem;
						}
						.dark .wpcf7-select {
							background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%9ca3af' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
						}
						.wpcf7-checkbox {
							display: flex;
							align-items: center;
							gap: 0.5rem;
							margin-bottom: 1.5rem;
						}
						.wpcf7-checkbox input[type="checkbox"] {
							width: 1rem;
							height: 1rem;
							accent-color: #FF6B35;
							cursor: pointer;
						}
						.wpcf7-list-item-label {
							font-size: 0.875rem;
							color: rgb(71 85 105);
						}
						.dark .wpcf7-list-item-label {
							color: rgb(156 163 175);
						}
						.wpcf7-list-item-label a {
							color: #FF6B35;
							text-decoration: none;
						}
						.wpcf7-list-item-label a:hover {
							text-decoration: underline;
						}
						.wpcf7-submit {
							width: 100%;
							padding: 14px 30px;
							background: linear-gradient(135deg, #FF6B35 0%, #FFA500 100%);
							color: #ffffff;
							font-weight: 600;
							font-family: 'Montserrat', sans-serif;
							font-size: 1rem;
							letter-spacing: 0.03em;
							text-transform: uppercase;
							border-radius: 0.375rem;
							border: none;
							cursor: pointer;
							transition: all 0.2s;
							box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
						}
						.wpcf7-submit:hover {
							transform: translateY(-2px) scale(1.02);
							box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
						}
						.wpcf7-response-output {
							margin-top: 1rem;
							padding: 0.75rem 1rem;
							border-radius: 0.375rem;
							font-size: 0.875rem;
						}
						.wpcf7-mail-sent-ok {
							background-color: rgb(220 252 231);
							color: rgb(22 101 52);
							border: 1px solid rgb(187 247 208);
						}
						.wpcf7-mail-sent-ng,
						.wpcf7-aborted,
						.wpcf7-spam,
						.wpcf7-validation-errors {
							background-color: rgb(254 226 226);
							color: rgb(153 27 27);
							border: 1px solid rgb(254 202 202);
						}
						.dark .wpcf7-mail-sent-ok {
							background-color: rgb(20 83 45);
							color: rgb(187 247 208);
							border-color: rgb(34 197 94);
						}
						.dark .wpcf7-mail-sent-ng,
						.dark .wpcf7-aborted,
						.dark .wpcf7-spam,
						.dark .wpcf7-validation-errors {
							background-color: rgb(127 29 29);
							color: rgb(254 202 202);
							border-color: rgb(239 68 68);
						}
					</style>
					<?php
					// Выводим форму Contact Form 7
					if ( function_exists( 'wpcf7_contact_form' ) ) {
						// Ищем форму Contact Form
						$forms = get_posts( array(
							'post_type' => 'wpcf7_contact_form',
							'posts_per_page' => 1,
							'orderby' => 'ID',
							'order' => 'ASC',
						) );
						
						if ( ! empty( $forms ) ) {
							echo do_shortcode( '[contact-form-7 id="' . $forms[0]->ID . '" title="Contact Form"]' );
						} else {
							// Если форма не найдена, используем ID из скрипта настройки
							echo do_shortcode( '[contact-form-7 id="61" title="Contact Form"]' );
						}
					} else {
						// Fallback: простая HTML форма, если Contact Form 7 не установлен
						?>
						<form class="contact-form" id="contactForm" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="baztit_contact_form">
							<?php wp_nonce_field( 'baztit_contact_form', 'baztit_contact_nonce' ); ?>
							
							<div class="form-group mb-6">
								<label for="name" class="block text-slate-900 dark:text-white font-semibold mb-2">Full Name *</label>
								<input type="text" id="name" name="name" class="w-full px-4 py-3 rounded border border-slate-300 dark:border-white/20 bg-white dark:bg-card-dark text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-accent" required>
							</div>
							
							<div class="form-group mb-6">
								<label for="email" class="block text-slate-900 dark:text-white font-semibold mb-2">Email Address *</label>
								<input type="email" id="email" name="email" class="w-full px-4 py-3 rounded border border-slate-300 dark:border-white/20 bg-white dark:bg-card-dark text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-accent" required>
							</div>
							
							<div class="form-group mb-6">
								<label for="phone" class="block text-slate-900 dark:text-white font-semibold mb-2">Phone Number</label>
								<input type="tel" id="phone" name="phone" class="w-full px-4 py-3 rounded border border-slate-300 dark:border-white/20 bg-white dark:bg-card-dark text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-accent">
							</div>
							
							<div class="form-group mb-6">
								<label for="company" class="block text-slate-900 dark:text-white font-semibold mb-2">Company Name</label>
								<input type="text" id="company" name="company" class="w-full px-4 py-3 rounded border border-slate-300 dark:border-white/20 bg-white dark:bg-card-dark text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-accent">
							</div>
							
							<div class="form-group mb-6">
								<label for="subject" class="block text-slate-900 dark:text-white font-semibold mb-2">Subject *</label>
								<select id="subject" name="subject" class="w-full px-4 py-3 rounded border border-slate-300 dark:border-white/20 bg-white dark:bg-card-dark text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-accent" required>
									<option value="">Select a subject</option>
									<option value="general">General Inquiry</option>
									<option value="quote">Request Quote</option>
									<option value="consultation">Schedule Consultation</option>
									<option value="support">Technical Support</option>
								</select>
							</div>
							
							<div class="form-group mb-6">
								<label for="message" class="block text-slate-900 dark:text-white font-semibold mb-2">Message *</label>
								<textarea id="message" name="message" rows="6" class="w-full px-4 py-3 rounded border border-slate-300 dark:border-white/20 bg-white dark:bg-card-dark text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-accent" required></textarea>
							</div>
							
							<div class="form-group mb-6">
								<label class="flex items-center gap-2">
									<input type="checkbox" name="consent" required class="w-4 h-4 text-accent border-slate-300 rounded focus:ring-accent">
									<span class="text-sm text-slate-600 dark:text-gray-400">I agree to the <a href="#" class="text-accent">Privacy Policy</a></span>
								</label>
							</div>
							
							<button type="submit" class="w-full bg-accent hover:bg-accent/90 text-white font-bold font-display uppercase tracking-wider py-3 px-6 rounded transition-colors">
								Send Message
							</button>
						</form>
						<?php
					}
					?>
				</div>
				
				<!-- Contact Information -->
				<div>
					<h2 class="text-slate-900 dark:text-white font-display font-bold text-3xl mb-6">Contact Information</h2>
					<div class="space-y-6">
						<div class="flex items-start gap-4">
							<div class="flex size-12 items-center justify-center rounded bg-accent/10 text-accent">
								<span class="material-symbols-outlined text-[24px]">mail</span>
							</div>
							<div>
								<h3 class="text-slate-900 dark:text-white font-semibold mb-1">Email</h3>
								<a href="mailto:progprogect@gmail.com" class="text-slate-600 dark:text-gray-400 hover:text-accent transition-colors">progprogect@gmail.com</a>
							</div>
						</div>
						<div class="flex items-start gap-4">
							<div class="flex size-12 items-center justify-center rounded bg-accent/10 text-accent">
								<span class="material-symbols-outlined text-[24px]">phone</span>
							</div>
							<div>
								<h3 class="text-slate-900 dark:text-white font-semibold mb-1">Phone</h3>
								<a href="tel:+971551055453" class="text-slate-600 dark:text-gray-400 hover:text-accent transition-colors block mb-2">+971 55 105 5453</a>
								<div class="flex items-center gap-3">
									<a href="https://wa.me/375255092206" target="_blank" rel="noopener noreferrer" class="text-slate-600 dark:text-gray-400 hover:text-accent transition-colors flex items-center gap-1">
										<span>+375 25 509 2206</span>
										<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-label="WhatsApp">
											<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
										</svg>
									</a>
									<span class="text-slate-600 dark:text-gray-400">/</span>
									<a href="https://t.me/375255092206" target="_blank" rel="noopener noreferrer" class="text-slate-600 dark:text-gray-400 hover:text-accent transition-colors flex items-center gap-1">
										<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-label="Telegram">
											<path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
										</svg>
									</a>
								</div>
							</div>
						</div>
						<div class="flex items-start gap-4">
							<div class="flex size-12 items-center justify-center rounded bg-accent/10 text-accent">
								<span class="material-symbols-outlined text-[24px]">location_on</span>
							</div>
							<div>
								<h3 class="text-slate-900 dark:text-white font-semibold mb-1">Location</h3>
								<p class="text-slate-600 dark:text-gray-400">Dubai, UAE</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
