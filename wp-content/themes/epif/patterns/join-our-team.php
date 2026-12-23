<?php
/**
 * Title: EPIF join our team
 * Slug: epif/join-our-team
 * Categories: epif
 * Description: The "Join our team" page at /join-our-team/: the kinds of work, what to expect, and a short form. Roles are listed in epif-core/includes/class-epif-careers.php.
 * Inserter: true
 *
 * Keep it honest: don't list pay, hours or openings here unless they are real.
 *
 * @package EPIF
 */

$epif_phone = class_exists( 'EPIF_Business' ) ? EPIF_Business::get( 'phone' ) : '';
$epif_img   = get_theme_file_uri( 'assets/images/' );
$epif_roles = class_exists( 'EPIF_Careers' ) ? EPIF_Careers::roles() : array();
?>
<!-- wp:html -->
<div class="epif-ea epif-pm epif-team" id="top">

<header class="epif-ea-wrap epif-pm-top">
	<a class="epif-pm-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><picture><source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'epif-logo.webp' ); ?>"><img src="<?php echo esc_url( $epif_img . 'epif-logo.png' ); ?>" width="167" height="112" alt="<?php esc_attr_e( 'EPIF home', 'epif' ); ?>"></picture></a>
	<nav class="epif-ea-nav" aria-label="<?php esc_attr_e( 'Main', 'epif' ); ?>">
		<a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Services', 'epif' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'Our work', 'epif' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/classes/' ) ); ?>"><?php esc_html_e( 'Classes', 'epif' ); ?></a>
	</nav>
</header>

<main>
<section class="epif-ea-wrap epif-ea-hero">
	<div class="epif-ea-hero-text">
		<p class="epif-pm-eyebrow"><?php esc_html_e( 'Join our team', 'epif' ); ?></p>
		<h1 class="epif-pm-display"><?php esc_html_e( 'Help good things get used again.', 'epif' ); ?></h1>
		<p class="epif-ea-lede"><?php esc_html_e( 'EPIF clears out homes and businesses in Carroll County, then repairs, resells and recycles what we can. We are a small, growing crew. Tell us what you like to do, and we will reach out when there is work that fits.', 'epif' ); ?></p>
		<div class="epif-ea-ctas">
			<a class="epif-ea-btn" href="#apply"><?php esc_html_e( 'Tell us about you', 'epif' ); ?></a>
			<a class="epif-ea-btn epif-ea-btn--line" href="#roles"><?php esc_html_e( 'See the work', 'epif' ); ?></a>
		</div>
	</div>
	<picture class="epif-pm-hero-photo epif-team-photo">
		<source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'work/crew-backyard.webp' ); ?>">
		<img src="<?php echo esc_url( $epif_img . 'work/crew-backyard.jpg' ); ?>" width="640" height="480" alt="<?php esc_attr_e( 'The EPIF crew at work on a local job', 'epif' ); ?>">
	</picture>
</section>

<section id="roles" class="epif-ea-tint">
	<div class="epif-ea-wrap">
		<h2><?php esc_html_e( 'The kinds of work we do', 'epif' ); ?></h2>
		<p class="epif-ea-muted epif-ea-intro"><?php esc_html_e( 'Not every role is open all the time. Pick the one that sounds like you.', 'epif' ); ?></p>
		<ul class="epif-team-roles">
			<?php foreach ( $epif_roles as $epif_slug => $epif_role ) : ?>
				<li>
					<img src="<?php echo esc_url( $epif_img . 'roles/' . $epif_slug . '.svg' ); ?>" width="84" height="80" loading="lazy" decoding="async" alt="">
					<div>
						<h3><?php echo esc_html( $epif_role[0] ); ?></h3>
						<p class="epif-ea-muted"><?php echo esc_html( $epif_role[1] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="epif-ea-plain">
	<div class="epif-ea-wrap epif-ea-split">
		<h2><?php esc_html_e( 'What to expect', 'epif' ); ?></h2>
		<ol class="epif-ea-body epif-pm-steps">
			<li><strong><?php esc_html_e( 'Send the form.', 'epif' ); ?></strong> <?php esc_html_e( 'It is short, and you do not need a resume.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'We talk.', 'epif' ); ?></strong> <?php esc_html_e( 'If there is a fit, we call or text to go over the work, the hours and the pay.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'You see the job first.', 'epif' ); ?></strong> <?php esc_html_e( 'Every role has a one-page sheet that shows what to do and what a finished job looks like.', 'epif' ); ?></li>
		</ol>
	</div>
</section>

<section id="apply" class="epif-ea-tint">
	<div class="epif-ea-narrow epif-pm-quote">
		<h2><?php esc_html_e( 'Tell us about you', 'epif' ); ?></h2>
		<p class="epif-ea-muted"><?php esc_html_e( 'Please do not send ID or Social Security numbers here.', 'epif' ); ?></p>
		<?php echo shortcode_exists( 'epif_team_form' ) ? do_shortcode( '[epif_team_form]' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $epif_phone ) : ?>
			<p class="epif-ea-muted epif-ea-small"><?php esc_html_e( 'Or call or text', 'epif' ); ?> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $epif_phone ) ); ?>"><?php echo esc_html( $epif_phone ); ?></a>.</p>
		<?php endif; ?>
	</div>
</section>
</main>

</div>
<!-- /wp:html -->
