<?php
/**
 * Title: EPIF classes
 * Slug: epif/classes
 * Categories: epif
 * Description: The classes page at /classes/: each class with its price and what people learn, how it works, and a form to join the list. Classes are listed in epif-core/includes/class-epif-classes.php.
 * Inserter: true
 *
 * @package EPIF
 */

$epif_phone   = class_exists( 'EPIF_Business' ) ? EPIF_Business::get( 'phone' ) : '';
$epif_digits  = preg_replace( '/[^0-9+]/', '', $epif_phone );
$epif_img     = get_theme_file_uri( 'assets/images/' );
$epif_classes = class_exists( 'EPIF_Classes' ) ? EPIF_Classes::all() : array();
?>
<!-- wp:html -->
<div class="epif-ea epif-pm epif-classes" id="top">

<header class="epif-ea-wrap epif-pm-top">
	<a class="epif-pm-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><picture><source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'epif-logo.webp' ); ?>"><img src="<?php echo esc_url( $epif_img . 'epif-logo.png' ); ?>" width="167" height="112" alt="<?php esc_attr_e( 'EPIF home', 'epif' ); ?>"></picture></a>
	<nav class="epif-ea-nav" aria-label="<?php esc_attr_e( 'Main', 'epif' ); ?>">
		<a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Services', 'epif' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/join-our-team/' ) ); ?>"><?php esc_html_e( 'Join our team', 'epif' ); ?></a>
	</nav>
</header>

<main>
<section class="epif-ea-wrap epif-classes-intro">
	<p class="epif-pm-eyebrow"><?php esc_html_e( 'Hands-on classes', 'epif' ); ?></p>
	<h1 class="epif-pm-display"><?php esc_html_e( 'Learn to fix it yourself.', 'epif' ); ?></h1>
	<p class="epif-ea-lede"><?php esc_html_e( 'Small repair workshops in the Carroll County area. We’re getting the first dates ready now. Join a list and you’ll hear before we post them.', 'epif' ); ?></p>
	<div class="epif-ea-ctas"><a class="epif-ea-btn" href="#join"><?php esc_html_e( 'Join the list', 'epif' ); ?></a></div>
</section>

<section class="epif-ea-wrap epif-class-list" aria-label="<?php esc_attr_e( 'Classes', 'epif' ); ?>">
	<?php foreach ( $epif_classes as $epif_slug => $epif_class ) : ?>
		<article class="epif-class" id="<?php echo esc_attr( $epif_slug ); ?>">
			<div class="epif-class-art" style="background: <?php echo esc_attr( $epif_class['color'] ); ?>"><img src="<?php echo esc_url( $epif_img . 'classes/' . $epif_slug . '.svg' ); ?>" width="760" height="400" loading="lazy" decoding="async" alt=""></div>
			<div class="epif-class-text">
				<p class="epif-class-name"><?php echo esc_html( $epif_class['name'] ); ?></p>
				<h2><?php echo esc_html( $epif_class['line'] ); ?></h2>
				<p class="epif-class-facts"><strong><?php echo esc_html( $epif_class['price'] ); ?></strong> <?php echo esc_html( $epif_class['facts'] ); ?>. <?php echo esc_html( $epif_class['incl'] ); ?>.</p>
				<ul>
					<?php foreach ( $epif_class['learn'] as $epif_item ) : ?>
						<li><?php echo esc_html( $epif_item ); ?></li>
					<?php endforeach; ?>
				</ul>
				<p class="epif-ea-muted"><?php echo esc_html( $epif_class['know'] ); ?></p>
				<p class="epif-class-cta"><a class="epif-ea-btn" href="#join" data-epif-class="<?php echo esc_attr( 'Class: ' . $epif_class['name'] ); ?>"><?php esc_html_e( 'Join this list', 'epif' ); ?></a> <span><?php echo esc_html( $epif_class['date'] ? $epif_class['date'] : __( 'Dates coming soon', 'epif' ) ); ?></span></p>
				<?php if ( $epif_phone ) : ?>
					<p class="epif-ea-muted epif-ea-small"><?php esc_html_e( 'Or text', 'epif' ); ?> <a href="sms:<?php echo esc_attr( $epif_digits . '?&body=' . $epif_class['word'] ); ?>"><?php echo esc_html( $epif_class['word'] ); ?></a> <?php esc_html_e( 'to', 'epif' ); ?> <?php echo esc_html( $epif_phone ); ?></p>
				<?php endif; ?>
			</div>
		</article>
	<?php endforeach; ?>
</section>

<section class="epif-ea-plain epif-classes-how">
	<div class="epif-ea-wrap epif-ea-split">
		<h2><?php esc_html_e( 'How it works', 'epif' ); ?></h2>
		<ol class="epif-ea-body epif-pm-steps">
			<li><strong><?php esc_html_e( 'Join a list.', 'epif' ); ?></strong> <?php esc_html_e( 'It’s free, and you’re not signing up for anything yet.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'Get the date first.', 'epif' ); ?></strong> <?php esc_html_e( 'We send the date, place and refund rule to the list before we post them.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'Pay to hold your seat.', 'epif' ); ?></strong> <?php esc_html_e( 'Classes are small, so everyone gets real time with the tools.', 'epif' ); ?></li>
		</ol>
	</div>
</section>

<section id="join" class="epif-ea-tint">
	<div class="epif-ea-narrow epif-pm-quote">
		<h2><?php esc_html_e( 'Join a class list', 'epif' ); ?></h2>
		<?php echo shortcode_exists( 'epif_class_form' ) ? do_shortcode( '[epif_class_form]' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<p class="epif-ea-muted epif-ea-small"><?php esc_html_e( 'These are hobby workshops, not job training or certification. Prices may change before a date is announced.', 'epif' ); ?></p>
	</div>
</section>
</main>

</div>
<script>
document.addEventListener( 'click', function ( e ) {
	var link = e.target.closest( '[data-epif-class]' );
	var pick = document.querySelector( '#join select[name="service"]' );
	if ( link && pick ) { pick.value = link.dataset.epifClass; }
} );
</script>
<!-- /wp:html -->
