<?php
/**
 * Template Name: About
 *
 * Full-width about page.
 *
 * @package LiftoffTheme
 */

get_header();
?>

<?php // Section 1: Why Liftoff Exists ?>
<section class="page-hero" aria-label="<?php esc_attr_e( 'About Liftoff', 'liftoff-theme' ); ?>">
	<div class="container">
		<h1 class="off-register"><?php esc_html_e( 'About Liftoff', 'liftoff-theme' ); ?></h1>
	</div>
</section>

<section class="about-section" aria-label="<?php esc_attr_e( 'Why Liftoff exists', 'liftoff-theme' ); ?>">
	<div class="container">
		<div class="about-content">
			<h2 class="off-register"><?php esc_html_e( 'Why Liftoff Exists', 'liftoff-theme' ); ?></h2>

			<p><?php esc_html_e( 'Liftoff started with a question that kept coming up: "Who owns our domain?"', 'liftoff-theme' ); ?></p>

			<p><?php esc_html_e( 'After fifteen years of building websites for nonprofits and community organizations, the pattern was always the same. A volunteer builds the site. They pick the hosting, register the domain, set up email, install plugins. It works. Then that volunteer moves on — new job, new city, or just burned out — and the organization discovers that nobody else knows what they have, who it belongs to, or when something is about to expire.', 'liftoff-theme' ); ?></p>

			<p><?php esc_html_e( 'The domain lapses. The hosting bill goes to an old credit card. The SSL certificate expires and donors see a scary "Not Secure" warning. And the new person in charge — usually someone who never asked for this job — has to figure it all out from scratch.', 'liftoff-theme' ); ?></p>

			<p><?php esc_html_e( 'This isn\'t a technology problem. It\'s an institutional knowledge problem. And nobody had built a tool to solve it.', 'liftoff-theme' ); ?></p>

			<p><?php esc_html_e( 'Liftoff is that tool. It sits inside your WordPress site and keeps track of everything — what you have, who owns it, when it\'s due, and whether it\'s healthy. When the next person takes over, all the information is waiting for them.', 'liftoff-theme' ); ?></p>
		</div>
	</div>
</section>

<?php // Section 2: What We Believe ?>
<section class="about-section about-section--cream" aria-label="<?php esc_attr_e( 'What we believe', 'liftoff-theme' ); ?>">
	<div class="container">
		<h2 class="off-register"><?php esc_html_e( 'What We Believe', 'liftoff-theme' ); ?></h2>

		<div class="about-principles">
			<div class="about-principle">
				<h3><?php esc_html_e( 'The tools should be as accessible as the mission.', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'Community organizations exist to serve people, not to manage technology. The tools they use should meet them where they are — not demand they become IT professionals first.', 'liftoff-theme' ); ?></p>
			</div>

			<div class="about-principle">
				<h3><?php esc_html_e( 'Plain English is a feature.', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'If a nonprofit board member can\'t understand an error message, the error message is broken — not the board member. Every word in Liftoff is written for the person who got handed this job, not the person who chose it.', 'liftoff-theme' ); ?></p>
			</div>

			<div class="about-principle">
				<h3><?php esc_html_e( 'Free means free.', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'Liftoff is free to install and use. No trial. No feature lockout. No dark patterns nudging you toward a paid tier. The vendor tracking, health checks, Advisor, and Housekeeping features are free because community organizations shouldn\'t have to pay to understand what they already own.', 'liftoff-theme' ); ?></p>
			</div>

			<div class="about-principle">
				<h3><?php esc_html_e( 'Institutional knowledge shouldn\'t live in one person\'s head.', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'Every organization depends on a handful of people who know where everything is. Liftoff exists to make sure that knowledge survives turnover, burnout, and the passage of time.', 'liftoff-theme' ); ?></p>
			</div>
		</div>
	</div>
</section>

<?php // Section 3: Contact ?>
<section class="about-section" aria-label="<?php esc_attr_e( 'Contact', 'liftoff-theme' ); ?>">
	<div class="container">
		<div class="about-content">
			<h2 class="off-register"><?php esc_html_e( 'Get in Touch', 'liftoff-theme' ); ?></h2>
			<p><?php esc_html_e( 'Liftoff is built by Feierwon Media LLC. If you have a question, a suggestion, or just want to say hello:', 'liftoff-theme' ); ?></p>
			<p>
				<a href="mailto:hello@getliftoff.org" class="about-email">hello@getliftoff.org</a>
			</p>
			<?php
			// Contact Form 7 shortcode placeholder — replace when form is created.
			if ( shortcode_exists( 'contact-form-7' ) ) {
				the_content();
			}
			?>
		</div>
	</div>
</section>

<?php
get_footer();
