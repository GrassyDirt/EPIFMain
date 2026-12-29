<?php
/**
 * Title: EPIF property managers (junk removal, cleanouts, showing prep)
 * Slug: epif/property-managers
 * Categories: epif, banner
 * Description: Landing page for property managers in Carroll County, MD and Hanover / McSherrystown, PA: junk removal, cleanouts and showing prep, with pricing, a quote form and FAQ. Shown to visitors while EPIF_COMING_SOON is on.
 * Inserter: true
 *
 * Prices here are the ones customers see. Keep internal costs and margins off the page.
 *
 * @package EPIF
 */

$epif_info = static function ( $field ) {
	return class_exists( 'EPIF_Business' ) ? EPIF_Business::get( $field ) : '';
};
$epif_phone = $epif_info( 'phone' );
$epif_phone = $epif_phone ? $epif_phone : '(240) 565-8622';
$epif_email = $epif_info( 'email' );
$epif_email = is_email( $epif_email ) ? $epif_email : 'info@epifservices.com';
$epif_mail  = '<a href="mailto:' . esc_attr( antispambot( $epif_email ) ) . '">' . esc_html( antispambot( $epif_email ) ) . '</a>';
$epif_tel   = $epif_phone
	? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $epif_phone ) ) . '">' . esc_html( $epif_phone ) . '</a>'
	: '<mark>[PHONE]</mark>';

/*
 * Proof points. Fill these in from your own records only; never estimate them.
 * The section stays hidden until at least one value is set. Example: '120'.
 */
$epif_proof = array_filter(
	array(
		__( 'jobs completed since February 2026', 'epif' )                          => '',
		__( 'kept out of the landfill (resold, donated or recycled)', 'epif' )       => '',
		__( 'items listed or resold through our thrift store', 'epif' )              => '',
	)
);

$epif_promises = array(
	__( 'Flat-rate pricing, agreed up front', 'epif' ),
	__( 'Before-and-after photos and documentation', 'epif' ),
	__( 'Insured against accidents', 'epif' ),
	__( 'Turnaround that follows your schedule', 'epif' ),
);

$epif_services = array(
	array(
		__( 'Junk removal', 'epif' ),
		__( 'Furniture, mattresses, appliances, carpet, yard debris and whatever the last tenant left in the shed. We load it, haul it, and sweep up after.', 'epif' ),
	),
	array(
		__( 'Unit and property cleanouts', 'epif' ),
		__( 'Move-out leftovers, abandoned belongings, hoarding situations, basements, garages, barns and storage rooms, left broom-clean.', 'epif' ),
	),
	array(
		__( 'Showing prep', 'epif' ),
		__( 'We clear the last bits of clutter, sweep and mop, and walk the unit so it is ready for photos, showings and the next lease.', 'epif' ),
	),
);

$epif_prices = array(
	array( __( 'Light cleanout (shelving, sparse rooms)', 'epif' ), __( 'From $1.45/sq ft, $1,200 minimum', 'epif' ) ),
	array( __( 'Standard cleanout', 'epif' ), __( '$2.00–$2.50/sq ft', 'epif' ) ),
	array( __( 'Hoarder or heavily packed', 'epif' ), __( 'Custom quote, typically $3.00+/sq ft', 'epif' ) ),
	array( __( 'Barn cleanout', 'epif' ), __( 'Custom quote, resale credit available', 'epif' ) ),
	array( __( 'Business closing or dead stock', 'epif' ), __( 'Free assessment; we may credit or buy usable inventory', 'epif' ) ),
	array( __( 'Extra days', 'epif' ), __( 'Priced per day or per truckload', 'epif' ) ),
);

$epif_img = get_theme_file_uri( 'assets/images/' );

/*
 * Job photos in assets/images/work/: {slug}.webp + {slug}.jpg (640x480) and {slug}-full.jpg (1400px).
 */
$epif_work = array(
	'basement-before'  => __( 'Basement packed wall to wall before a cleanout', 'epif' ),
	'basement-cleared' => __( 'The same basement with the floor cleared', 'epif' ),
	'crew-backyard'    => __( 'The EPIF crew hauling items out of a backyard', 'epif' ),
	'van-loaded'       => __( 'The EPIF van loaded at the end of a job', 'epif' ),
	'shed-debris'      => __( 'Shed and yard debris sorted onto tarps for hauling', 'epif' ),
	'yard-shed'        => __( 'Backyard cleared down to the grass beside the shed', 'epif' ),
	'fence-brush'      => __( 'Brush and scrap piled along a fence line for pickup', 'epif' ),
	'brush-pile'       => __( 'Tree limbs and lumber ready to haul', 'epif' ),
	'overgrown-yard'   => __( 'Overgrown yard with a broken fence before cleanup', 'epif' ),
	'lot-path'         => __( 'Overgrown lot with dumped debris', 'epif' ),
	'alley-debris'     => __( 'Debris along an overgrown alley', 'epif' ),
	'open-lot'         => __( 'Bags and debris on an open lot before removal', 'epif' ),
	'pool-liner'       => __( 'Above-ground pool liner coming out', 'epif' ),
	'pool-frame'       => __( 'Pool frame broken down and stacked', 'epif' ),
	'pool-tarp'        => __( 'Pool liner rolled out on tarps for removal', 'epif' ),
	'woods-debris'     => __( 'Dumped debris in a wooded area before cleanup', 'epif' ),
);

/*
 * Shop photos for the "Enjoy the Past" side of the hero pill: assets/images/shop/{slug}.webp + .jpg (480x480).
 */
$epif_shop_photos   = array( 'tail-light', 'grille', 'fuel-pump', 'fog-bezel' );
$epif_future_photos = array( 'van-loaded', 'crew-backyard', 'basement-before', 'yard-shed' );

/**
 * The online shop. While it isn't ready for customers, the Shop menu links are hidden and the
 * "Enjoy the Past" side of the hero points to a short note on this page instead.
 * Turn it on with: add_filter( 'epif_shop_open', '__return_true' );
 */
$epif_shop_open = (bool) apply_filters( 'epif_shop_open', false );

/** Where "Enter the shop" goes. Change it here, or with the epif_shop_url filter. */
$epif_shop_url  = $epif_shop_open ? apply_filters( 'epif_shop_url', 'https://epifservices.shop/' ) : '#shop';

$epif_nav = array(
	'#services' => __( 'Services', 'epif' ),
	'#pricing'  => __( 'Pricing', 'epif' ),
	'#work'     => __( 'Our work', 'epif' ),
	'#how'      => __( 'How it works', 'epif' ),
	'#area'     => __( 'Service area', 'epif' ),
	home_url( '/classes/' ) => __( 'Classes', 'epif' ),
	home_url( '/join-our-team/' ) => __( 'Join our team', 'epif' ),
);

wp_enqueue_script( 'epif-property-managers' );

$epif_towns_md = array( 'Westminster', 'Eldersburg', 'Sykesville', 'Hampstead', 'Manchester', 'Taneytown', 'Mount Airy', 'New Windsor', 'Union Bridge', 'Finksburg' );
$epif_towns_pa = array( 'Hanover', 'McSherrystown' );

$epif_form_services = implode(
	'|',
	array(
		__( 'Free walkthrough and quote', 'epif' ),
		__( 'Junk removal', 'epif' ),
		__( 'Unit or property cleanout', 'epif' ),
		__( 'Abandoned property cleanout', 'epif' ),
		__( 'Showing prep', 'epif' ),
		__( 'Barn cleanout', 'epif' ),
		__( 'Business closing or dead stock', 'epif' ),
		__( 'Ongoing service for several properties', 'epif' ),
		__( 'Something else', 'epif' ),
	)
);
?>
<!-- wp:html -->
<div class="epif-ea epif-pm" id="top">

<header class="epif-ea-wrap epif-pm-top">
	<a class="epif-pm-logo" href="#top"><picture><source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'epif-logo.webp' ); ?>"><img src="<?php echo esc_url( $epif_img . 'epif-logo.png' ); ?>" width="167" height="112" alt="EPIF"></picture></a>
	<details class="epif-pm-quick">
		<summary aria-label="<?php esc_attr_e( 'Menu', 'epif' ); ?>"><span class="epif-pm-burger" aria-hidden="true"><span></span><span></span><span></span></span></summary>
		<nav aria-label="<?php esc_attr_e( 'Quick nav', 'epif' ); ?>">
			<?php if ( $epif_shop_open ) : ?><a href="<?php echo esc_url( $epif_shop_url ); ?>"><?php esc_html_e( 'Shop', 'epif' ); ?></a><?php endif; ?>
			<?php foreach ( $epif_nav as $epif_href => $epif_label ) : ?>
				<a href="<?php echo esc_attr( $epif_href ); ?>"><?php echo esc_html( $epif_label ); ?></a>
			<?php endforeach; ?>
			<a class="epif-pm-quick-cta" href="#quote"><?php esc_html_e( 'Book a free walkthrough', 'epif' ); ?></a>
		</nav>
	</details>
</header>

<div class="epif-pm-sticky" aria-hidden="true">
	<div class="epif-ea-wrap epif-pm-sticky-in">
		<a class="epif-pm-logo epif-pm-logo--sm" href="#top"><picture><source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'epif-logo.webp' ); ?>"><img src="<?php echo esc_url( $epif_img . 'epif-logo.png' ); ?>" width="167" height="112" alt="EPIF"></picture></a>
		<nav aria-label="<?php esc_attr_e( 'Page sections', 'epif' ); ?>" class="epif-pm-sticky-nav">
			<?php if ( $epif_shop_open ) : ?><a class="epif-pm-sticky-shop" href="<?php echo esc_url( $epif_shop_url ); ?>"><?php esc_html_e( 'Shop', 'epif' ); ?></a><?php endif; ?>
			<?php foreach ( $epif_nav as $epif_href => $epif_label ) : ?>
				<a href="<?php echo esc_attr( $epif_href ); ?>"><?php echo esc_html( $epif_label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<a class="epif-ea-btn epif-pm-sticky-cta" href="#quote"><?php esc_html_e( 'Free walkthrough', 'epif' ); ?></a>
		<details class="epif-pm-quick epif-pm-quick--bar">
			<summary aria-label="<?php esc_attr_e( 'Menu', 'epif' ); ?>"><span class="epif-pm-burger" aria-hidden="true"><span></span><span></span><span></span></span></summary>
			<nav aria-label="<?php esc_attr_e( 'Quick nav', 'epif' ); ?>">
				<?php if ( $epif_shop_open ) : ?><a href="<?php echo esc_url( $epif_shop_url ); ?>"><?php esc_html_e( 'Shop', 'epif' ); ?></a><?php endif; ?>
				<?php foreach ( $epif_nav as $epif_href => $epif_label ) : ?>
					<a href="<?php echo esc_attr( $epif_href ); ?>"><?php echo esc_html( $epif_label ); ?></a>
				<?php endforeach; ?>
			</nav>
		</details>
	</div>
</div>

<main>
<section class="epif-pm-intro" aria-labelledby="epif-pm-intro-h">
	<div class="epif-ea-wrap epif-pm-intro-in">
		<p class="epif-pm-type-label"><?php esc_html_e( 'Carroll County, MD · Hanover, PA', 'epif' ); ?></p>
		<h1 id="epif-pm-intro-h"><?php esc_html_e( 'Two sides. One idea.', 'epif' ); ?></h1>
		<p class="epif-pm-intro-lede"><?php esc_html_e( 'Junk removal, cleanouts and showing prep across Carroll County, MD and Hanover, PA, with a free walkthrough and a flat price before we start.', 'epif' ); ?></p>
		<nav class="epif-pill" aria-label="<?php esc_attr_e( 'Choose a side', 'epif' ); ?>">
			<a class="epif-pill-side epif-pill-past" href="<?php echo esc_url( $epif_shop_url ); ?>" data-side="past" aria-expanded="false">
				<span class="epif-pill-label"><i class="epif-pill-dot" aria-hidden="true"></i><span><?php esc_html_e( 'Enjoy the Past', 'epif' ); ?></span></span>
				<span class="epif-pill-reveal">
					<span class="epif-pill-strip" aria-hidden="true">
						<?php foreach ( $epif_shop_photos as $epif_slug ) : ?>
							<picture><source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'shop/' . $epif_slug . '.webp' ); ?>"><img src="<?php echo esc_url( $epif_img . 'shop/' . $epif_slug . '.jpg' ); ?>" width="480" height="480" loading="lazy" decoding="async" alt=""></picture>
						<?php endforeach; ?>
					</span>
					<span class="epif-pill-foot">
						<span class="epif-pill-tease"><?php esc_html_e( 'Rescued · Restored · Recirculated', 'epif' ); ?></span>
						<span class="epif-pill-go"><?php echo $epif_shop_open ? esc_html__( 'Enter the shop', 'epif' ) : esc_html__( 'Shop opening soon', 'epif' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</span>
			</a>
			<a class="epif-pill-side epif-pill-future" href="#future" data-side="future" aria-expanded="false">
				<span class="epif-pill-label"><span><?php echo wp_kses( __( 'Improve the <b>Future</b>', 'epif' ), array( 'b' => array() ) ); ?></span><i class="epif-pill-dot" aria-hidden="true"></i></span>
				<span class="epif-pill-reveal">
					<span class="epif-pill-strip" aria-hidden="true">
						<?php foreach ( $epif_future_photos as $epif_slug ) : ?>
							<picture><source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'work/' . $epif_slug . '.webp' ); ?>"><img src="<?php echo esc_url( $epif_img . 'work/' . $epif_slug . '.jpg' ); ?>" width="640" height="480" loading="lazy" decoding="async" alt=""></picture>
						<?php endforeach; ?>
					</span>
					<span class="epif-pill-foot">
						<span class="epif-pill-tease"><?php esc_html_e( 'Cleared · Cleaned · Move-in ready', 'epif' ); ?></span>
						<span class="epif-pill-go"><?php esc_html_e( 'Book a service', 'epif' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</span>
			</a>
		</nav>
		<p class="epif-pill-hint" data-hover="<?php esc_attr_e( 'Hover a side', 'epif' ); ?>" data-tap="<?php esc_attr_e( 'Tap a side', 'epif' ); ?>"></p>
		<div class="epif-ea-ctas epif-pm-intro-ctas">
			<a class="epif-ea-btn" href="#quote"><?php esc_html_e( 'Book a free walkthrough', 'epif' ); ?></a>
			<?php if ( $epif_phone ) : ?>
				<a class="epif-ea-btn epif-ea-btn--line" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $epif_phone ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: phone number. */ __( 'Call %s', 'epif' ), $epif_phone ) ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( ! $epif_shop_open ) : ?>
			<p id="shop" class="epif-pm-shop-soon epif-ea-muted epif-ea-small"><?php echo esc_html( sprintf( /* translators: %s: phone number. */ __( 'Our resale shop opens online soon. Looking for a used part or piece now? Call or text %s.', 'epif' ), $epif_phone ) ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section id="future" class="epif-ea-wrap epif-ea-hero epif-pm-future">
	<div class="epif-ea-hero-text">
		<p class="epif-pm-eyebrow"><?php esc_html_e( 'Improve the Future · For property managers', 'epif' ); ?></p>
		<h2 class="epif-pm-display"><?php esc_html_e( 'From move-out to move-in ready.', 'epif' ); ?></h2>
		<p class="epif-ea-lede"><?php esc_html_e( 'Junk removal, cleanouts and showing prep for rentals, estates and commercial properties. Broom-clean cleanouts from $1.45 per square foot, with a free walkthrough and a flat price before we start.', 'epif' ); ?></p>
		<ul class="epif-pm-promises">
			<?php foreach ( $epif_promises as $epif_promise ) : ?>
				<li><?php echo esc_html( $epif_promise ); ?></li>
			<?php endforeach; ?>
		</ul>
		<div class="epif-ea-ctas">
			<a class="epif-ea-btn" href="#quote"><?php esc_html_e( 'Book a free walkthrough', 'epif' ); ?></a>
			<a class="epif-ea-btn epif-ea-btn--line" href="#pricing"><?php esc_html_e( 'See pricing', 'epif' ); ?></a>
		</div>
		<p class="epif-ea-muted epif-ea-small"><?php esc_html_e( 'Prefer the phone? Call or text', 'epif' ); ?> <?php echo $epif_tel; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>.</p>
	</div>
	<picture class="epif-pm-hero-photo">
		<source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'epif-van-load-720.webp' ); ?> 720w, <?php echo esc_url( $epif_img . 'epif-van-load.webp' ); ?> 1200w" sizes="(min-width: 1000px) 480px, 100vw">
		<img src="<?php echo esc_url( $epif_img . 'epif-van-load.jpg' ); ?>" srcset="<?php echo esc_url( $epif_img . 'epif-van-load-720.jpg' ); ?> 720w, <?php echo esc_url( $epif_img . 'epif-van-load.jpg' ); ?> 1200w" sizes="(min-width: 1000px) 480px, 100vw" width="1200" height="1500" loading="lazy" decoding="async" alt="<?php esc_attr_e( 'The EPIF van loaded with junk hauled from a local cleanout', 'epif' ); ?>">
	</picture>
</section>

<?php if ( $epif_proof ) : ?>
<section class="epif-ea-band epif-pm-proof">
	<dl class="epif-ea-wrap epif-pm-stats">
		<?php foreach ( $epif_proof as $epif_label => $epif_value ) : ?>
			<div><dt><?php echo esc_html( $epif_label ); ?></dt><dd><?php echo esc_html( $epif_value ); ?></dd></div>
		<?php endforeach; ?>
	</dl>
</section>
<?php endif; ?>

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
	</div>
</section>

<section id="pricing" class="epif-ea-plain">
	<div class="epif-ea-wrap">
		<h2><?php esc_html_e( 'Flat-rate pricing, agreed before we start', 'epif' ); ?></h2>
		<p class="epif-ea-muted epif-ea-intro"><?php esc_html_e( 'We walk the property for free, then give you one flat price in writing. Disposal is included in every price, so there are no surprises on the invoice.', 'epif' ); ?></p>

		<div class="epif-pm-headline-prices">
			<div>
				<p class="epif-pm-price"><?php esc_html_e( '$1,200', 'epif' ); ?></p>
				<p class="epif-ea-muted"><?php esc_html_e( 'Cleanouts start here. Covers the truck, the crew, disposal and up to a full day on site.', 'epif' ); ?></p>
			</div>
			<div>
				<p class="epif-pm-price"><?php esc_html_e( '$1.45', 'epif' ); ?><span><?php esc_html_e( '/sq ft', 'epif' ); ?></span></p>
				<p class="epif-ea-muted"><?php esc_html_e( 'Broom-clean cleanouts of properties over 2,000 sq ft start at this rate.', 'epif' ); ?></p>
			</div>
			<div>
				<p class="epif-pm-price"><?php esc_html_e( 'Free', 'epif' ); ?></p>
				<p class="epif-ea-muted"><?php esc_html_e( 'Walkthrough and quote. We see what is there, and what can be resold, before we name a price.', 'epif' ); ?></p>
			</div>
		</div>

		<p class="epif-pm-small-job"><strong><?php esc_html_e( 'Smaller job?', 'epif' ); ?></strong> <?php esc_html_e( 'Text photos to', 'epif' ); ?> <?php echo $epif_tel; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?> <?php esc_html_e( 'for a rough range. We confirm the price in person.', 'epif' ); ?></p>

		<div class="epif-ea-cols epif-pm-pricing">
			<div>
				<h3><?php esc_html_e( 'Pricing by job type', 'epif' ); ?></h3>
				<dl class="epif-ea-prices">
					<?php foreach ( $epif_prices as $epif_price ) : ?>
						<div><dt><?php echo esc_html( $epif_price[0] ); ?></dt><dd><?php echo esc_html( $epif_price[1] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<h3><?php esc_html_e( 'Included and add-ons', 'epif' ); ?></h3>
				<dl class="epif-ea-prices">
					<div><dt><?php esc_html_e( 'Disposal and dump fees', 'epif' ); ?></dt><dd><?php esc_html_e( 'Included', 'epif' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Sweep and mop / move-out clean', 'epif' ); ?></dt><dd><?php esc_html_e( '+$0.25–$0.45/sq ft', 'epif' ); ?></dd></div>
				</dl>
			</div>
			<div class="epif-pm-resale">
				<h3><?php esc_html_e( 'Items we can resell lower your price', 'epif' ); ?></h3>
				<p class="epif-ea-muted"><?php esc_html_e( 'We run a thrift and resale business, so furniture, tools, equipment and inventory with resale value can come off your bill. This matters most for estates, barns and business closings with dead stock.', 'epif' ); ?></p>
				<p class="epif-ea-muted"><?php esc_html_e( 'Any resale credit is set at the walkthrough and written into your quote. We do not promise credits over the phone, because we need to see the items first.', 'epif' ); ?></p>
			</div>
		</div>
		<p class="epif-ea-ctas"><a class="epif-ea-btn" href="#quote"><?php esc_html_e( 'Book a free walkthrough', 'epif' ); ?></a></p>
	</div>
</section>

<section class="epif-pm-dark">
	<div class="epif-ea-wrap epif-ea-split">
		<h2><?php esc_html_e( 'Built around how property managers work', 'epif' ); ?></h2>
		<dl class="epif-ea-body epif-ea-steps epif-pm-why">
			<div><dt><?php esc_html_e( 'Flat rate, up front', 'epif' ); ?></dt><dd><?php esc_html_e( 'You approve one price in writing before we book, so you can get the owner\'s sign-off without guessing.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Photos and documentation', 'epif' ); ?></dt><dd><?php esc_html_e( 'Before-and-after photos of every job, ready for your files, the owner, or a security deposit dispute.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Insured', 'epif' ); ?></dt><dd><?php esc_html_e( 'We carry insurance against accidents on the job, so a scuffed wall or a dropped dresser is not your problem.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'On your schedule', 'epif' ); ?></dt><dd><?php esc_html_e( 'Tell us the move-out, showing or move-in date and we plan the job around it. Lockbox access is fine; you do not need to meet us.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Billing that fits', 'epif' ); ?></dt><dd><?php esc_html_e( 'Invoices go to the management company with the property address on each one, so they are easy to pass to the owner.', 'epif' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'One crew for the portfolio', 'epif' ); ?></dt><dd><?php esc_html_e( 'Managing several properties? Set up ongoing service and send jobs by text or email as units come open.', 'epif' ); ?></dd></div>
		</dl>
	</div>
</section>

<section id="work" class="epif-ea-plain epif-pm-work">
	<div class="epif-ea-wrap">
		<h2><?php esc_html_e( 'Our work', 'epif' ); ?></h2>
		<p class="epif-ea-muted epif-ea-intro"><?php esc_html_e( 'Real jobs from our crew: basements, backyards, sheds, pools and overgrown lots. Tap a photo to see it full size.', 'epif' ); ?></p>
		<ul class="epif-pm-gallery">
			<?php foreach ( $epif_work as $epif_slug => $epif_alt ) : ?>
				<li><figure>
					<a href="<?php echo esc_url( $epif_img . 'work/' . $epif_slug . '-full.jpg' ); ?>" target="_blank" rel="noopener">
						<picture>
							<source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'work/' . $epif_slug . '.webp' ); ?>">
							<img src="<?php echo esc_url( $epif_img . 'work/' . $epif_slug . '.jpg' ); ?>" width="640" height="480" loading="lazy" decoding="async" alt="<?php echo esc_attr( $epif_alt ); ?>">
						</picture>
					</a>
					<figcaption aria-hidden="true"><?php echo esc_html( $epif_alt ); ?></figcaption>
				</figure></li>
			<?php endforeach; ?>
		</ul>
		<p class="epif-ea-ctas"><a class="epif-ea-btn" href="#quote"><?php esc_html_e( 'Book a free walkthrough', 'epif' ); ?></a></p>
	</div>
</section>

<section id="how" class="epif-ea-band">
	<div class="epif-ea-wrap epif-ea-split">
		<h2><?php esc_html_e( 'How a job works', 'epif' ); ?></h2>
		<ol class="epif-ea-body epif-pm-steps">
			<li><strong><?php esc_html_e( 'Send the details.', 'epif' ); ?></strong> <?php esc_html_e( 'Address, square footage if you know it, what needs to go, and the date the unit has to be ready. The form below or a text both work.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'Free walkthrough.', 'epif' ); ?></strong> <?php esc_html_e( 'We look at how full the property is and what can be resold, then give you a flat price in writing, with any resale credit included.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'We do the work.', 'epif' ); ?></strong> <?php esc_html_e( 'We haul, clean out and prep the property on the agreed day, whether or not you are there.', 'epif' ); ?></li>
			<li><strong><?php esc_html_e( 'Photos and invoice.', 'epif' ); ?></strong> <?php esc_html_e( 'You get before-and-after photos and documentation of the job, then one invoice at the price you approved.', 'epif' ); ?></li>
		</ol>
	</div>
</section>

<section id="area" class="epif-ea-tint">
	<div class="epif-ea-wrap epif-ea-cols">
		<div>
			<h2><?php esc_html_e( 'Local to Carroll County', 'epif' ); ?></h2>
			<p class="epif-ea-muted epif-ea-intro"><?php esc_html_e( 'EPIF is locally owned and based in Carroll County, Maryland. We work rentals, estates, HOAs and commercial properties across the county and just over the Pennsylvania line.', 'epif' ); ?></p>
			<h3 class="epif-pm-area-label"><?php esc_html_e( 'Carroll County, MD', 'epif' ); ?></h3>
			<ul class="epif-pm-towns">
				<?php foreach ( $epif_towns_md as $epif_town ) : ?>
					<li><?php echo esc_html( $epif_town ); ?></li>
				<?php endforeach; ?>
			</ul>
			<h3 class="epif-pm-area-label"><?php esc_html_e( 'York and Adams counties, PA', 'epif' ); ?></h3>
			<ul class="epif-pm-towns">
				<?php foreach ( $epif_towns_pa as $epif_town ) : ?>
					<li><?php echo esc_html( $epif_town ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<picture class="epif-pm-area-photo">
			<source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'work/crew-backyard.webp' ); ?>">
			<img src="<?php echo esc_url( $epif_img . 'work/crew-backyard.jpg' ); ?>" width="640" height="480" loading="lazy" decoding="async" alt="<?php esc_attr_e( 'The EPIF crew at work on a local job', 'epif' ); ?>">
		</picture>
	</div>
</section>

<section id="quote" class="epif-ea-plain">
	<div class="epif-ea-narrow epif-pm-quote">
		<h2><?php esc_html_e( 'Book a free walkthrough', 'epif' ); ?></h2>
		<p class="epif-ea-muted"><?php esc_html_e( 'Tell us the property address, roughly how big it is, what needs to go, and when it has to be ready. We reply within one business day to set a time.', 'epif' ); ?></p>
		<?php
		// Rendered here, not as [shortcode] text: templates run shortcodes before patterns expand.
		echo shortcode_exists( 'epif_lead_form' ) ? do_shortcode( '[epif_lead_form services="' . esc_attr( $epif_form_services ) . '" button="' . esc_attr__( 'Request my walkthrough', 'epif' ) . '" property="yes" phone_required="yes"]' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput
		?>
		<p class="epif-ea-muted epif-ea-small"><?php esc_html_e( 'Or call or text', 'epif' ); ?> <?php echo $epif_tel; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>, <?php esc_html_e( 'or email', 'epif' ); ?> <?php echo $epif_mail; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>.</p>
	</div>
</section>

<section class="epif-ea-band">
	<div class="epif-ea-wrap epif-ea-split">
		<h2><?php esc_html_e( 'Questions', 'epif' ); ?></h2>
		<div class="epif-ea-body epif-ea-faq">
			<details><summary><?php esc_html_e( 'How is a job priced?', 'epif' ); ?></summary><p><?php esc_html_e( 'By square footage and how full the property is. Light cleanouts start at $1.45/sq ft for properties over 2,000 sq ft, standard cleanouts run $2.00–$2.50/sq ft, and heavily packed properties get a custom quote. Every cleanout has a $1,200 minimum, which covers the truck, the crew, disposal and up to a full day. Disposal is included in every price. After a free walkthrough you get one flat price in writing.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Can items you resell lower my price?', 'epif' ); ?></summary><p><?php esc_html_e( 'Often, yes, especially for estates, barns and business inventory. We set any resale credit at the walkthrough and put it in writing on your quote. We do not promise credits over the phone.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Do I need to be there?', 'epif' ); ?></summary><p><?php esc_html_e( 'No. Most property managers give us a lockbox code or leave a key. We send photos before we start and when we finish.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'How soon can you come?', 'epif' ); ?></summary><p><?php esc_html_e( 'We schedule around your dates. Tell us when the unit has to be ready for a showing or move-in when you book the walkthrough.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'What if the job runs longer than a day?', 'epif' ); ?></summary><p><?php esc_html_e( 'Extra days are priced per day or per truckload, and they are included in your flat quote when we can see at the walkthrough that the job needs them.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Can you clear out belongings a tenant left behind?', 'epif' ); ?></summary><p><?php esc_html_e( 'Yes. Before we remove anything, the property manager or owner confirms in writing that the unit has been legally turned over and the items can go. That step is yours to complete under state law; we handle the hauling.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Are you insured?', 'epif' ); ?></summary><p><?php esc_html_e( 'Yes. We are insured against accidents on the job.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'What happens to what you haul away?', 'epif' ); ?></summary><p><?php esc_html_e( 'Usable items are resold through our thrift store or donated. The rest is recycled where possible or taken to a licensed disposal site. Disposal is included in your price, never added on afterward.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Is there anything you will not take?', 'epif' ); ?></summary><p><?php esc_html_e( 'Hazardous materials such as paint thinners, chemicals, fuel and asbestos need special handling. Tell us what is there and we will say what we can take.', 'epif' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Do you work with HOAs and commercial properties?', 'epif' ); ?></summary><p><?php esc_html_e( 'Yes: common areas, storage rooms, offices, retail spaces and business closings, as well as apartments and houses.', 'epif' ); ?></p></details>
		</div>
	</div>
</section>
</main>

</div>
<!-- /wp:html -->
