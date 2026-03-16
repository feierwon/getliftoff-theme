<?php
/**
 * Template Name: How It Works
 *
 * Full-width page explaining the product in depth.
 *
 * @package LiftoffTheme
 */

get_header();
?>

<?php // Section 1: Page Hero ?>
<section class="page-hero" aria-label="<?php esc_attr_e( 'How Liftoff works', 'liftoff-theme' ); ?>">
	<div class="container">
		<h1 class="off-register"><?php esc_html_e( 'How Liftoff Works', 'liftoff-theme' ); ?></h1>
		<p><?php esc_html_e( 'A website is not one thing. It\'s a stack of separate vendors, logins, and renewal dates. Liftoff helps you see the whole picture.', 'liftoff-theme' ); ?></p>
	</div>
</section>

<?php // Section 2: The Stack Problem ?>
<section class="hiw-section" aria-label="<?php esc_attr_e( 'The stack problem', 'liftoff-theme' ); ?>">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<span class="accent-type hiw-section__label"><?php esc_html_e( 'The problem', 'liftoff-theme' ); ?></span>
				<h2 class="off-register"><?php esc_html_e( 'Your website is actually five or six different services.', 'liftoff-theme' ); ?></h2>
				<p><?php esc_html_e( 'A domain registrar. A hosting company. A content management system. An email provider. An SSL certificate. Plugins. Each one has its own login, its own renewal date, and its own way of breaking.', 'liftoff-theme' ); ?></p>
				<p><?php esc_html_e( 'Most organizations don\'t know what they have until something goes wrong. The domain expires. The SSL certificate lapses. The person who set it all up moves on and takes the passwords with them.', 'liftoff-theme' ); ?></p>
				<p><?php esc_html_e( 'This isn\'t a technology problem. It\'s an institutional knowledge problem. And it hits small organizations hardest because they have the fewest people keeping track.', 'liftoff-theme' ); ?></p>
			</div>
			<div class="col-lg-6">
				<div class="hiw-diagram">
					<?php // Placeholder for the annotated website stack diagram SVG. ?>
					<div class="hiw-diagram__placeholder">
						<p class="accent-type"><?php esc_html_e( 'Website stack diagram coming soon', 'liftoff-theme' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php // Section 3: Liftoff as Ground Control ?>
<section class="hiw-section hiw-section--cream" aria-label="<?php esc_attr_e( 'Liftoff as Ground Control', 'liftoff-theme' ); ?>">
	<div class="container">
		<span class="accent-type hiw-section__label"><?php esc_html_e( 'The solution', 'liftoff-theme' ); ?></span>
		<h2 class="off-register"><?php esc_html_e( 'Liftoff is Ground Control for your organization.', 'liftoff-theme' ); ?></h2>
		<p class="hiw-section__intro"><?php esc_html_e( 'One place to see your entire digital infrastructure — what you have, who owns it, when it expires, and whether it\'s healthy. Install it on your WordPress site and it starts working immediately.', 'liftoff-theme' ); ?></p>
	</div>
</section>

<?php // Section 4: Feature Walkthrough ?>
<section class="hiw-features" aria-label="<?php esc_attr_e( 'Features', 'liftoff-theme' ); ?>">
	<div class="container">

		<?php // Feature 1: Vendor Tracking ?>
		<div class="hiw-feature row align-items-center">
			<div class="col-lg-6 hiw-feature__text">
				<h3><?php esc_html_e( 'Vendor Tracking', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'Record every service your organization depends on: who provides it, what it costs, when it renews, and which person on your team manages the account. No more guessing who owns the domain or when the hosting bill is due.', 'liftoff-theme' ); ?></p>
			</div>
			<div class="col-lg-6 hiw-feature__image">
				<div class="hiw-screenshot-placeholder"><?php esc_html_e( 'Screenshot: Vendor registry', 'liftoff-theme' ); ?></div>
			</div>
		</div>

		<?php // Feature 2: Renewal Alerts ?>
		<div class="hiw-feature hiw-feature--reversed row align-items-center">
			<div class="col-lg-6 order-lg-2 hiw-feature__text">
				<h3><?php esc_html_e( 'Renewal Alerts', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'Automatic reminders at 60 days, 30 days, and the day something is due — domain renewals, hosting, state charity registration, 990 filing deadlines, and anything else with a date attached. The email goes to whoever you designate, not just the WordPress admin.', 'liftoff-theme' ); ?></p>
			</div>
			<div class="col-lg-6 order-lg-1 hiw-feature__image">
				<div class="hiw-screenshot-placeholder"><?php esc_html_e( 'Screenshot: Renewal reminders', 'liftoff-theme' ); ?></div>
			</div>
		</div>

		<?php // Feature 3: Health Checks ?>
		<div class="hiw-feature row align-items-center">
			<div class="col-lg-6 hiw-feature__text">
				<h3><?php esc_html_e( 'Health Checks', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'Liftoff checks whether your site is secure, up to date, and accessible — then explains what each check means in plain English. No jargon, no alarm bells. Just a clear picture of where things stand and what to do if something needs attention.', 'liftoff-theme' ); ?></p>
			</div>
			<div class="col-lg-6 hiw-feature__image">
				<div class="hiw-screenshot-placeholder"><?php esc_html_e( 'Screenshot: Health checks dashboard', 'liftoff-theme' ); ?></div>
			</div>
		</div>

		<?php // Feature 4: Liftoff Advisor ?>
		<div class="hiw-feature hiw-feature--reversed row align-items-center">
			<div class="col-lg-6 order-lg-2 hiw-feature__text">
				<h3><?php esc_html_e( 'Liftoff Advisor', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'Proactive observations about things you didn\'t know to ask about. Your contact form goes to a personal Gmail? Liftoff will mention it. You have five admin users when most board members only need Editor access? Liftoff will explain why that matters.', 'liftoff-theme' ); ?></p>
				<p><?php esc_html_e( 'Every observation comes with a reason and a next step. Never an alarm — always a nudge.', 'liftoff-theme' ); ?></p>
			</div>
			<div class="col-lg-6 order-lg-1 hiw-feature__image">
				<div class="hiw-screenshot-placeholder"><?php esc_html_e( 'Screenshot: Advisor observations', 'liftoff-theme' ); ?></div>
			</div>
		</div>

		<?php // Feature 5: Housekeeping ?>
		<div class="hiw-feature row align-items-center">
			<div class="col-lg-6 hiw-feature__text">
				<h3><?php esc_html_e( 'Housekeeping', 'liftoff-theme' ); ?></h3>
				<p><?php esc_html_e( 'A structured checklist for the institutional knowledge that lives in people\'s heads. Your organization\'s legal name and EIN. Who\'s on the board. When the bylaws were last reviewed. Whether your 990 is filed.', 'liftoff-theme' ); ?></p>
				<p><?php esc_html_e( 'This is the feature that prevents the crisis where a key volunteer leaves and nobody knows the domain registrar password, the hosting account email, or when the state registration is due.', 'liftoff-theme' ); ?></p>
			</div>
			<div class="col-lg-6 hiw-feature__image">
				<div class="hiw-screenshot-placeholder"><?php esc_html_e( 'Screenshot: Housekeeping checklist', 'liftoff-theme' ); ?></div>
			</div>
		</div>
	</div>
</section>

<?php // Section 5: Community Kit ?>
<section class="hiw-section hiw-section--cream" aria-label="<?php esc_attr_e( 'Community Kit', 'liftoff-theme' ); ?>">
	<div class="container">
		<span class="accent-type hiw-section__label"><?php esc_html_e( 'Goes further', 'liftoff-theme' ); ?></span>
		<h2 class="off-register"><?php esc_html_e( 'Need more? Community Kit adds the tools.', 'liftoff-theme' ); ?></h2>
		<p><?php esc_html_e( 'Liftoff tells you what you need and helps you set it up. Community Kit provides the tools themselves — newsletter signup, donation forms, team directories, and more. They work together, but neither requires the other.', 'liftoff-theme' ); ?></p>
		<p><?php esc_html_e( 'Liftoff is free, always. Community Kit Core is free. Individual modules like CK Newsletter are available as affordable add-ons.', 'liftoff-theme' ); ?></p>
	</div>
</section>

<?php // Section 6: FAQ ?>
<section class="hiw-faq" aria-label="<?php esc_attr_e( 'Frequently asked questions', 'liftoff-theme' ); ?>">
	<div class="container">
		<h2 class="off-register"><?php esc_html_e( 'Common questions', 'liftoff-theme' ); ?></h2>

		<div class="accordion" id="hiw-faq-accordion">

			<div class="accordion-item">
				<h3 class="accordion-header">
					<button class="accordion-button collapsed" type="button"
							data-bs-toggle="collapse" data-bs-target="#faq-1"
							aria-expanded="false" aria-controls="faq-1">
						<?php esc_html_e( 'Is Liftoff really free?', 'liftoff-theme' ); ?>
					</button>
				</h3>
				<div id="faq-1" class="accordion-collapse collapse" data-bs-parent="#hiw-faq-accordion">
					<div class="accordion-body">
						<?php esc_html_e( 'Yes. Liftoff is free to install, free to use, and will stay free. There\'s no trial period, no feature lockout, and no "premium tier" hiding behind the free label. The vendor tracking, health checks, Advisor, and Housekeeping features are all included.', 'liftoff-theme' ); ?>
					</div>
				</div>
			</div>

			<div class="accordion-item">
				<h3 class="accordion-header">
					<button class="accordion-button collapsed" type="button"
							data-bs-toggle="collapse" data-bs-target="#faq-2"
							aria-expanded="false" aria-controls="faq-2">
						<?php esc_html_e( 'Do I need to know anything about WordPress?', 'liftoff-theme' ); ?>
					</button>
				</h3>
				<div id="faq-2" class="accordion-collapse collapse" data-bs-parent="#hiw-faq-accordion">
					<div class="accordion-body">
						<?php esc_html_e( 'If you can log in to WordPress, you can use Liftoff. Everything is explained in plain English — no technical knowledge required. If you get stuck, the built-in Learn section walks you through the basics with interactive tutorials.', 'liftoff-theme' ); ?>
					</div>
				</div>
			</div>

			<div class="accordion-item">
				<h3 class="accordion-header">
					<button class="accordion-button collapsed" type="button"
							data-bs-toggle="collapse" data-bs-target="#faq-3"
							aria-expanded="false" aria-controls="faq-3">
						<?php esc_html_e( 'What\'s the difference between Liftoff and Community Kit?', 'liftoff-theme' ); ?>
					</button>
				</h3>
				<div id="faq-3" class="accordion-collapse collapse" data-bs-parent="#hiw-faq-accordion">
					<div class="accordion-body">
						<?php esc_html_e( 'Liftoff is the map — it shows you what your organization has, what it needs, and whether things are healthy. Community Kit provides specific tools (newsletter signup, etc.) that your organization might need. Liftoff recommends tools from Community Kit and elsewhere, but doesn\'t require them. They\'re separate plugins that work well together.', 'liftoff-theme' ); ?>
					</div>
				</div>
			</div>

			<div class="accordion-item">
				<h3 class="accordion-header">
					<button class="accordion-button collapsed" type="button"
							data-bs-toggle="collapse" data-bs-target="#faq-4"
							aria-expanded="false" aria-controls="faq-4">
						<?php esc_html_e( 'Does Liftoff work with my existing plugins?', 'liftoff-theme' ); ?>
					</button>
				</h3>
				<div id="faq-4" class="accordion-collapse collapse" data-bs-parent="#hiw-faq-accordion">
					<div class="accordion-body">
						<?php esc_html_e( 'Yes. Liftoff doesn\'t replace anything you already have. It reads information about your existing plugins (read-only — it never changes other plugins\' data) and helps you understand what\'s installed, what\'s up to date, and what might need attention.', 'liftoff-theme' ); ?>
					</div>
				</div>
			</div>

			<div class="accordion-item">
				<h3 class="accordion-header">
					<button class="accordion-button collapsed" type="button"
							data-bs-toggle="collapse" data-bs-target="#faq-5"
							aria-expanded="false" aria-controls="faq-5">
						<?php esc_html_e( 'Does Liftoff store passwords?', 'liftoff-theme' ); ?>
					</button>
				</h3>
				<div id="faq-5" class="accordion-collapse collapse" data-bs-parent="#hiw-faq-accordion">
					<div class="accordion-body">
						<?php esc_html_e( 'Never. The vendor registry stores the account owner\'s name and email — enough information to start a password recovery process if needed, but never the password itself. This is intentional. The goal is to make sure someone in your organization can always figure out who to contact, not to create another security risk.', 'liftoff-theme' ); ?>
					</div>
				</div>
			</div>

			<div class="accordion-item">
				<h3 class="accordion-header">
					<button class="accordion-button collapsed" type="button"
							data-bs-toggle="collapse" data-bs-target="#faq-6"
							aria-expanded="false" aria-controls="faq-6">
						<?php esc_html_e( 'What kind of organizations is this for?', 'liftoff-theme' ); ?>
					</button>
				</h3>
				<div id="faq-6" class="accordion-collapse collapse" data-bs-parent="#hiw-faq-accordion">
					<div class="accordion-body">
						<?php esc_html_e( 'Any community organization that runs a WordPress website: nonprofits, cultural societies, neighborhood associations, alumni groups, religious organizations, clubs, and volunteer-run groups. If your organization has a website and you\'re not entirely sure what\'s holding it together, Liftoff is for you.', 'liftoff-theme' ); ?>
					</div>
				</div>
			</div>

		</div>
	</div>
</section>

<?php // Section 7: CTA Block ?>
<section class="cta-block" aria-label="<?php esc_attr_e( 'Get started', 'liftoff-theme' ); ?>">
	<div class="container">
		<h2><?php esc_html_e( 'Ready to get your bearings?', 'liftoff-theme' ); ?></h2>
		<div class="cta-block__form">
			<form class="email-capture" action="#" method="post">
				<label for="email-capture-hiw" class="visually-hidden"><?php esc_html_e( 'Email address', 'liftoff-theme' ); ?></label>
				<input type="email" id="email-capture-hiw" name="EMAIL"
					   placeholder="<?php esc_attr_e( 'you@yourorg.org', 'liftoff-theme' ); ?>"
					   required class="email-capture__input" />
				<button type="submit" class="btn btn-cta email-capture__submit">
					<?php esc_html_e( 'Get Early Access', 'liftoff-theme' ); ?>
				</button>
			</form>
			<p class="cta-block__trust"><?php esc_html_e( 'Free. No credit card required.', 'liftoff-theme' ); ?></p>
		</div>
	</div>
</section>

<?php
get_footer();
