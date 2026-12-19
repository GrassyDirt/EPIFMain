<?php
/**
 * Title: EPIF property managers (junk removal, cleanouts, showing prep)
 * Slug: epif/property-managers
 * Categories: epif, banner
 * Description: Landing page for Carroll County property managers: junk removal, unit cleanouts and showing prep, with a quote form and FAQ. Shown to visitors while EPIF_COMING_SOON is on.
 * Inserter: true
 *
 * Bracketed [VALUES] are deliberate placeholders: fill them in before promoting the page.
 *
 * @package EPIF
 */

$epif_info = static function ( $field ) {
	return class_exists( 'EPIF_Business' ) ? EPIF_Business::get( $field ) : '';
};
$epif_phone = $epif_info( 'phone' );
$epif_email = $epif_info( 'email' );
$epif_email = is_email( $epif_email ) ? $epif_email : 'info@epifservices.com';
$epif_mail  = '<a href="mailto:' . esc_attr( antispambot( $epif_email ) ) . '">' . esc_html( antispambot( $epif_email ) ) . '</a>';
$epif_tel   = $epif_phone
	? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $epif_phone ) ) . '">' . esc_html( $epif_phone ) . '</a>'
	: '<mark>[PHONE]</mark>';

$epif_services = array(
	array(
		__( 'Junk removal', 'epif' ),
		__( 'Furniture, mattresses, appliances, carpet, yard debris and whatever the last tenant left in the shed. We load it, haul it, and sweep up after.', 'epif' ),
	),
	array(
		__( 'Unit and property cleanouts', 'epif' ),
		__( 'Move-out leftovers, abandoned belongings, hoarding situations, basements, garages and storage rooms, emptied in one visit when the job allows.', 'epif' ),
	),
	array(
		__( 'Showing prep', 'epif' ),
		__( 'We clear the last bits of clutter, broom-sweep, and walk the unit so it is ready for photos, showings and the next lease.', 'epif' ),
	),
);

$epif_towns = array( 'Westminster', 'Eldersburg', 'Sykesville', 'Hampstead', 'Manchester', 'Taneytown', 'Mount Airy', 'New Windsor', 'Union Bridge', 'Finksburg' );

$epif_form_services = implode(
	'|',
	array(
		__( 'Junk removal', 'epif' ),
		__( 'Unit cleanout', 'epif' ),
		__( 'Abandoned property cleanout', 'epif' ),
		__( 'Showing prep', 'epif' ),
		__( 'Ongoing service for several properties', 'epif' ),
		__( 'Something else', 'epif' ),
	)
);
?>
<!-- wp:html -->
<div class="epif-ea epif-pm">

<header class="epif-ea-wrap epif-ea-header">
	<div class="epif-ea-logo">EPIF</div>
	<nav aria-label="<?php esc_attr_e( 'Page sections', 'epif' ); ?>" class="epif-ea-nav">
		<a href="#services"><?php esc_html_e( 'Services', 'epif' ); ?></a>
		<a href="#how"><?php esc_html_e( 'How it works', 'epif' ); ?></a>
		<a href="#area"><?php esc_html_e( 'Service area', 'epif' ); ?></a>
		<a href="#quote"><?php esc_html_e( 'Get a quote', 'epif' ); ?></a>
	</nav>
</header>

<main>
<section class="epif-ea-wrap epif-ea-hero">
	<div class="epif-ea-hero-text">
		<p class="epif-pm-eyebrow"><?php esc_html_e( 'For property managers in Carroll County, MD', 'epif' ); ?></p>
		<h1><?php esc_html_e( 'Turn units faster. We clear them out and get them ready to show.', 'epif' ); ?></h1>
		<p class="epif-ea-lede"><?php esc_html_e( 'EPIF handles junk removal, cleanouts and showing prep for rentals across Carroll County. Send us the address, leave the key in the lockbox, and get before-and-after photos when we are done.', 'epif' ); ?></p>
		<div class="epif-ea-ctas">
			<a class="epif-ea-btn" href="#quote"><?php esc_html_e( 'Get a quote', 'epif' ); ?></a>
			<a class="epif-ea-btn epif-ea-btn--line" href="#services"><?php esc_html_e( 'See what we do', 'epif' ); ?></a>
		</div>
		<p class="epif-ea-muted epif-ea-small"><?php esc_html_e( 'Prefer the phone? Call or text', 'epif' ); ?> <?php echo $epif_tel; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>.</p>
	</div>
	<div class="epif-ea-photo epif-ea-photo--hero"><?php esc_html_e( 'Photo goes here: an emptied rental unit, or a before-and-after from a real EPIF job.', 'epif' ); ?></div>
</section>

<section id="services" class="epif-ea-tint">
	<div class="epif-ea-wrap">
		<h2><?php esc_html_e( 'Three jobs between one tenant and the next', 'epif' ); ?></h2>
		<p class="epif-ea-muted epif-ea-intro"><?php esc_html_e( 'Book one, or book all three in the same visit.', 'epif' ); ?></p>
		<div class="epif-pm-cards">
			<?php foreach ( $epif_services as $epif_service ) : ?>
				<div class="epif-pm-card">
					<h3><?php echo esc_html( $epif_service[0] ); ?></h3>
					<p class="epif-ea-muted"><?php echo esc_html( $epif_service[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<p class="epif-ea-ctas"><a class="epif-ea-btn" href="#quote"><?php esc_html_e( 'Get a quote', 'epif' ); ?></a></p>
	</div>
</section>

<section class="epif-ea-band">
	<div class="epif-ea-wrap epif-ea-split">
		<h2><?php esc_html_e( 'Built around how property managers work', 'epif' ); ?></h2>
		<dl class="epif-ea-body epif-ea-steps epif-pm-why">
			<div><dt><?php esc_html_e( 'No need to meet us', 'epif' ); ?></dt><dd><?php esc_html_e( 'Give us the lockbox code or gate instructions. We send photos before we start and when we finish.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Billing that fits', 'epif' ); ?></dt><dd><?php esc_html_e( 'Invoices go to the management company with the property address on each one, so they are easy to pass to the owner.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Quick turnaround', 'epif' ); ?></dt><dd><?php esc_html_e( 'Most jobs are scheduled within', 'epif' ); ?> <mark>[TURNAROUND]</mark>. <?php esc_html_e( 'Tell us your move-in or showing date and we plan around it.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Less to the landfill', 'epif' ); ?></dt><dd><?php esc_html_e( 'We run a resale business too, so usable furniture and goods get resold or donated before anything is dumped.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'One crew for the portfolio', 'epif' ); ?></dt><dd><?php esc_html_e( 'Managing several properties? Set up ongoing service and send jobs by text or email as units come open.', 'epif' ); ?></dd></div>
		</dl>
	</div>
</section>

<section id="how" class="epif-ea-band">
	<div class="epif-ea-wrap epif-ea-split">
		<h2><?php esc_html_e( 'How a job works', 'epif' ); ?></h2>
		<ol class="epif-ea-body epif-pm-steps">
			<li><strong><?php esc_html_e( 'Send the details.', 'epif' ); ?></strong> <?php esc_html_e( 'Address, what needs to go, and a few photos if you have them. The form below or a text both work.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'Get a price.', 'epif' ); ?></strong> <?php esc_html_e( 'We quote from your photos or a quick walk-through, and you approve it before we book.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'We do the work.', 'epif' ); ?></strong> <?php esc_html_e( 'We haul, clean out and prep the unit on the agreed day, whether or not you are there.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'Photos and invoice.', 'epif' ); ?></strong> <?php esc_html_e( 'You get after photos the same day, then an invoice for the property.', 'epif' ); ?></li>
		</ol>
	</div>
</section>

<section id="area" class="epif-ea-tint">
	<div class="epif-ea-wrap epif-ea-cols">
		<div>
			<h2><?php esc_html_e( 'Local to Carroll County', 'epif' ); ?></h2>
			<p class="epif-ea-muted epif-ea-intro"><?php esc_html_e( 'EPIF is locally owned and based in Carroll County, Maryland. We work rentals, HOAs and commercial properties throughout the county, including:', 'epif' ); ?></p>
			<ul class="epif-pm-towns">
				<?php foreach ( $epif_towns as $epif_town ) : ?>
					<li><?php echo esc_html( $epif_town ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p class="epif-ea-muted epif-ea-small"><?php esc_html_e( 'Property just over the county line? Ask anyway.', 'epif' ); ?></p>
		</div>
		<div class="epif-ea-photo"><?php esc_html_e( 'Photo goes here: the EPIF truck or crew at a Carroll County property.', 'epif' ); ?></div>
	</div>
</section>

<section id="quote" class="epif-ea-plain">
	<div class="epif-ea-narrow epif-pm-quote">
		<h2><?php esc_html_e( 'Get a quote', 'epif' ); ?></h2>
		<p class="epif-ea-muted"><?php esc_html_e( 'Tell us the property address, what needs to go, and when the unit has to be ready. We reply within one business day.', 'epif' ); ?></p>
		<?php
		// Rendered here, not as [shortcode] text: templates run shortcodes before patterns expand.
		echo shortcode_exists( 'epif_lead_form' ) ? do_shortcode( '[epif_lead_form services="' . esc_attr( $epif_form_services ) . '" button="' . esc_attr__( 'Request my quote', 'epif' ) . '"]' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput
		?>
		<p class="epif-ea-muted epif-ea-small"><?php esc_html_e( 'Or call or text', 'epif' ); ?> <?php echo $epif_tel; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>, <?php esc_html_e( 'or email', 'epif' ); ?> <?php echo $epif_mail; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>.</p>
	</div>
</section>

<section class="epif-ea-band">
	<div class="epif-ea-wrap epif-ea-split">
		<h2><?php esc_html_e( 'Questions', 'epif' ); ?></h2>
		<div class="epif-ea-body epif-ea-faq">
			<details><summary><?php esc_html_e( 'Do I need to be there?', 'epif' ); ?></summary><p><?php esc_html_e( 'No. Most property managers give us a lockbox code or leave a key. We send photos before we start and when we finish.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'How is a job priced?', 'epif' ); ?></summary><p><?php esc_html_e( 'By how much there is to haul and how much work the unit needs.', 'epif' ); ?> <mark>[PRICING DETAILS]</mark> <?php esc_html_e( 'You get a price to approve before we book.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'How soon can you come?', 'epif' ); ?></summary><p><?php esc_html_e( 'Usually within', 'epif' ); ?> <mark>[TURNAROUND]</mark>. <?php esc_html_e( 'If a showing or move-in is on the calendar, tell us the date when you ask for a quote.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Can you clear out belongings a tenant left behind?', 'epif' ); ?></summary><p><?php esc_html_e( 'Yes. Before we remove anything, the property manager or owner confirms in writing that the unit has been legally turned over and the items can go. That step is yours to complete under Maryland law; we handle the hauling.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'What happens to what you haul away?', 'epif' ); ?></summary><p><?php esc_html_e( 'Usable items are resold or donated. The rest is recycled where possible or taken to a licensed disposal site.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Is there anything you will not take?', 'epif' ); ?></summary><p><?php esc_html_e( 'Hazardous materials such as paint thinners, chemicals, fuel and asbestos need special handling. Tell us what is there and we will say what we can take.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Are you insured?', 'epif' ); ?></summary><p><mark>[INSURANCE DETAILS]</mark> <?php esc_html_e( 'We can send a certificate of insurance on request.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Do you work with HOAs and commercial properties?', 'epif' ); ?></summary><p><?php esc_html_e( 'Yes: common areas, storage rooms, offices and retail spaces as well as apartments and houses.', 'epif' ); ?></p></details>
		</div>
	</div>
</section>
</main>

</div>
<!-- /wp:html -->
