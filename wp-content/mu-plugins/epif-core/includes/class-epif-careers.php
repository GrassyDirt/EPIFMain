<?php
/**
 * "Join our team" page at /join-our-team/ and its form, [epif_team_form].
 *
 * The page is served from the theme's join-our-team template, so nothing has to be
 * created in the dashboard. It stays reachable while coming-soon mode is on. A real
 * WordPress page with the same address takes over if one is ever published.
 *
 * Applications are saved as Leads, with "Job interest: <role>" in the Service column.
 *
 * @package EPIF_Core
 */

defined( 'ABSPATH' ) || exit;

class EPIF_Careers {

	const SLUG   = 'join-our-team';
	const PREFIX = 'Job interest: ';

	private static $active = false;

	public static function init() {
		add_shortcode( 'epif_team_form', array( __CLASS__, 'render_form' ) );
		add_action( 'parse_request', array( __CLASS__, 'route' ) );
		add_filter( 'frontpage_template_hierarchy', array( __CLASS__, 'template' ), 20 );
		add_filter( 'redirect_canonical', array( __CLASS__, 'keep_url' ) );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'title' ), 99 );
		add_action( 'wp_head', array( __CLASS__, 'canonical' ), 1 );
	}

	public static function url() {
		return home_url( '/' . self::SLUG . '/' );
	}

	/**
	 * Role slug => array( name, what the work is ). Edit the list here.
	 */
	public static function roles() {
		return array(
			'cleanout'     => array( __( 'Cleanout crew', 'epif' ), __( 'Clear homes, garages and storage spaces, sort what comes out, and leave the place clean.', 'epif' ) ),
			'driver'       => array( __( 'Driver and runner', 'epif' ), __( 'Deliver orders and meet buyers around Carroll County and Baltimore.', 'epif' ) ),
			'parts'        => array( __( 'Parts puller', 'epif' ), __( 'Take good parts off cars so they can be used again.', 'epif' ) ),
			'warehouse'    => array( __( 'Warehouse sorter', 'epif' ), __( 'Sort, label and shelve what comes in.', 'epif' ) ),
			'furniture'    => array( __( 'Furniture technician and teacher', 'epif' ), __( 'Repair and refinish furniture, and teach small classes.', 'epif' ) ),
			'photos'       => array( __( 'Photos and listings', 'epif' ), __( 'Photograph items and write clear, honest listings.', 'epif' ) ),
			'messages'     => array( __( 'Buyer messages', 'epif' ), __( 'Answer questions and set up pickups.', 'epif' ) ),
			'walkthroughs' => array( __( 'Walkthroughs and quotes', 'epif' ), __( 'Visit properties, take photos and put together a price.', 'epif' ) ),
			'social'       => array( __( 'Social media', 'epif' ), __( 'Show people the real work we do.', 'epif' ) ),
		);
	}

	/**
	 * Serve /join-our-team/ through the front page query.
	 */
	public static function route( WP $wp ) {
		if ( self::SLUG !== trim( (string) $wp->request, '/' ) ) {
			return;
		}
		$page = get_page_by_path( self::SLUG );
		if ( $page && 'publish' === $page->post_status && ! EPIF_COMING_SOON ) {
			return;
		}
		self::$active   = true;
		$wp->query_vars = array();
	}

	public static function template( $templates ) {
		if ( self::$active ) {
			array_unshift( $templates, self::SLUG . '.php' );
		}
		return $templates;
	}

	public static function keep_url( $redirect ) {
		return self::$active ? false : $redirect;
	}

	public static function title( $title ) {
		return self::$active ? __( 'Join our team | EPIF Services', 'epif' ) : $title;
	}

	public static function canonical() {
		if ( self::$active ) {
			remove_action( 'wp_head', 'rel_canonical' ); // Would point at the homepage.
			echo '<link rel="canonical" href="' . esc_url( self::url() ) . '">' . "\n";
		}
	}

	public static function is_application( $service ) {
		return 0 === strpos( (string) $service, self::PREFIX );
	}

	public static function render_form() {
		EPIF_Forms::enqueue();

		$uid   = wp_unique_id( 'epif-team-' );
		$times = array(
			__( 'Weekday mornings', 'epif' ),
			__( 'Weekday afternoons', 'epif' ),
			__( 'Evenings', 'epif' ),
			__( 'Weekends', 'epif' ),
		);

		ob_start();
		?>
		<form class="epif-form epif-lead-form epif-team-form" id="<?php echo esc_attr( $uid ); ?>" data-epif-endpoint="leads" novalidate>
			<div class="epif-field">
				<label for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Name', 'epif' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $uid ); ?>-name" name="name" type="text" autocomplete="name" required maxlength="100">
			</div>
			<div class="epif-field">
				<label for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone', 'epif' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $uid ); ?>-phone" name="phone" type="tel" autocomplete="tel" required maxlength="25">
			</div>
			<div class="epif-field">
				<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email', 'epif' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $uid ); ?>-email" name="email" type="email" autocomplete="email" required maxlength="254">
			</div>
			<div class="epif-field">
				<label for="<?php echo esc_attr( $uid ); ?>-role"><?php esc_html_e( 'Work you want to do', 'epif' ); ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-role" name="service">
					<option value="<?php echo esc_attr( self::PREFIX . 'Not sure yet' ); ?>"><?php esc_html_e( 'Not sure yet', 'epif' ); ?></option>
					<?php foreach ( self::roles() as $role ) : ?>
						<option value="<?php echo esc_attr( self::PREFIX . $role[0] ); ?>"><?php echo esc_html( $role[0] ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<fieldset class="epif-field epif-field--full epif-checks epif-team-times">
				<legend><?php esc_html_e( 'When can you work?', 'epif' ); ?></legend>
				<?php foreach ( $times as $i => $time ) : ?>
					<label for="<?php echo esc_attr( $uid . '-time-' . $i ); ?>">
						<input id="<?php echo esc_attr( $uid . '-time-' . $i ); ?>" name="message" type="checkbox" value="<?php echo esc_attr( sprintf( /* translators: %s: time of the week. */ __( 'Available: %s', 'epif' ), $time ) ); ?>">
						<?php echo esc_html( $time ); ?>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<div class="epif-field epif-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-message"><?php esc_html_e( 'What are you good at?', 'epif' ); ?></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-message" name="message" rows="4" maxlength="4000"></textarea>
			</div>
			<div class="epif-hp" aria-hidden="true">
				<label for="<?php echo esc_attr( $uid ); ?>-website">Website</label>
				<input id="<?php echo esc_attr( $uid ); ?>-website" name="website" type="text" tabindex="-1" autocomplete="off">
			</div>
			<div class="epif-field epif-field--full">
				<button type="submit" class="wp-element-button"><?php esc_html_e( 'Send it', 'epif' ); ?></button>
				<p class="epif-status" role="status" aria-live="polite"></p>
			</div>
		</form>
		<?php
		return ob_get_clean();
	}
}
