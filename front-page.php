<?php
/**
 * Home page template.
 *
 * @package LiftoffTheme
 */

get_header();
?>

<?php // Section 1: Hero ?>
<section class="hero" aria-label="<?php esc_attr_e( 'Introduction', 'liftoff-theme' ); ?>">
	<div class="container">
		<span class="accent-type hero__label"><?php esc_html_e( 'Ground Control', 'liftoff-theme' ); ?></span>
		<h1 class="hero__headline off-register">
			<?php esc_html_e( 'Your website has more moving parts than you think.', 'liftoff-theme' ); ?>
		</h1>
		<p class="hero__subhead">
			<?php esc_html_e( 'Liftoff keeps track of all of them — domains, hosting, plugins, renewals, and the people who manage them. One dashboard. Plain English. Free.', 'liftoff-theme' ); ?>
		</p>
		<div class="hero__actions">
			<a href="<?php echo esc_url( home_url( '/get-started/' ) ); ?>" class="btn btn-cta btn-lg">
				<?php esc_html_e( 'Get Early Access', 'liftoff-theme' ); ?>
			</a>
			<a href="<?php echo esc_url( home_url( '/how-it-works/' ) ); ?>" class="hero__secondary-link">
				<?php esc_html_e( 'See how it works', 'liftoff-theme' ); ?> &rarr;
			</a>
		</div>
	</div>
</section>

<?php // Section 2: The Problem ?>
<section class="problem" aria-label="<?php esc_attr_e( 'The problem', 'liftoff-theme' ); ?>">
	<div class="container">
		<div class="row">
			<div class="col-md-4">
				<div class="problem__item">
					<h3><?php esc_html_e( 'Lost credentials', 'liftoff-theme' ); ?></h3>
					<p><?php esc_html_e( 'The person who set up your website moved on. The passwords went with them. Now nobody knows who owns the domain.', 'liftoff-theme' ); ?></p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="problem__item">
					<h3><?php esc_html_e( 'Expired renewals', 'liftoff-theme' ); ?></h3>
					<p><?php esc_html_e( 'Your domain, hosting, or SSL certificate expired because nobody remembered when it was due. Now your site is down.', 'liftoff-theme' ); ?></p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="problem__item">
					<h3><?php esc_html_e( 'Single point of failure', 'liftoff-theme' ); ?></h3>
					<p><?php esc_html_e( 'One volunteer manages everything digital. If they get busy, burn out, or leave, your organization loses its institutional memory overnight.', 'liftoff-theme' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php // Section 3: What Liftoff Does ?>
<section class="features" aria-label="<?php esc_attr_e( 'Features', 'liftoff-theme' ); ?>">
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-lg-3">
				<div class="feature">
					<h3><?php esc_html_e( 'Vendor Tracking', 'liftoff-theme' ); ?></h3>
					<p><?php esc_html_e( 'See every service your organization relies on — who owns it, what it costs, and when it renews.', 'liftoff-theme' ); ?></p>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="feature">
					<h3><?php esc_html_e( 'Renewal Alerts', 'liftoff-theme' ); ?></h3>
					<p><?php esc_html_e( 'Get reminders before your domain, hosting, or filing deadlines expire. No more surprises.', 'liftoff-theme' ); ?></p>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="feature">
					<h3><?php esc_html_e( 'Health Checks', 'liftoff-theme' ); ?></h3>
					<p><?php esc_html_e( 'Automatic checks on security, performance, and accessibility — with plain-language explanations.', 'liftoff-theme' ); ?></p>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="feature">
					<h3><?php esc_html_e( 'Liftoff Advisor', 'liftoff-theme' ); ?></h3>
					<p><?php esc_html_e( 'Proactive advice on things you didn\'t know to ask about — like when your contact form goes to a personal email.', 'liftoff-theme' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php // Section 4: Who It's For ?>
<section class="audience" aria-label="<?php esc_attr_e( 'Who it is for', 'liftoff-theme' ); ?>">
	<div class="container">
		<h2 class="off-register"><?php esc_html_e( 'Built for people who didn\'t ask for this job.', 'liftoff-theme' ); ?></h2>
		<p><?php esc_html_e( 'Community organizations. Nonprofits. Clubs and societies. Volunteer-run groups. If your organization has a website and nobody\'s quite sure who\'s in charge of it — Liftoff is for you.', 'liftoff-theme' ); ?></p>
	</div>
</section>

<?php // Section 5: Field Guide Callout ?>
<section class="field-guide-callout" aria-label="<?php esc_attr_e( 'The Field Guide', 'liftoff-theme' ); ?>">
	<div class="container">
		<span class="accent-type"><?php esc_html_e( 'The Field Guide', 'liftoff-theme' ); ?></span>
		<h2><?php esc_html_e( 'We made a free guide to help you understand all of this.', 'liftoff-theme' ); ?></h2>
		<p><?php esc_html_e( 'Plain-English guides on how websites work, what can go wrong, and what to do about it. Written for the person who got handed this job, not the person who chose it.', 'liftoff-theme' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/field-guide/' ) ); ?>" class="field-guide-callout__link">
			<?php esc_html_e( 'Browse the Field Guide', 'liftoff-theme' ); ?> &rarr;
		</a>
	</div>
</section>

<?php // Section 6: CTA Block ?>
<section class="cta-block" aria-label="<?php esc_attr_e( 'Get started', 'liftoff-theme' ); ?>">
	<div class="container">
		<h2><?php esc_html_e( 'Ready to get your bearings?', 'liftoff-theme' ); ?></h2>
		<div class="cta-block__form">
			<?php // Mailchimp signup form — replace with actual form markup when connected. ?>
			<form class="email-capture" action="#" method="post">
				<label for="email-capture-home" class="visually-hidden"><?php esc_html_e( 'Email address', 'liftoff-theme' ); ?></label>
				<input type="email" id="email-capture-home" name="EMAIL"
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
