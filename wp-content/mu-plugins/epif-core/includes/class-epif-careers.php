<?php
/**
 * "Join our team" page at /join-our-team/ and its form, [epif_team_form].
 *
 * The page itself comes from EPIF_Virtual_Pages and the theme's join-our-team template,
 * so nothing has to be created in the dashboard.
 *
 * Applications are saved as Leads, with "Job interest: <role>" in the Service column.
 *
 * @package EPIF_Core
 */

defined( 'ABSPATH' ) || exit;

class EPIF_Careers {

	const SLUG   = 'join-our-team';
	const PREFIX = 'Job interest: ';

	public static function init() {
		add_shortcode( 'epif_team_form', array( __CLASS__, 'render_form' ) );
		EPIF_Virtual_Pages::add( self::SLUG, __( 'Join our team | EPIF Services', 'epif' ) );
		add_filter( 'epif_lead_reply', array( __CLASS__, 'reply' ), 10, 2 );
		add_filter( 'epif_lead_subject', array( __CLASS__, 'subject' ), 10, 2 );
	}

	/**
	 * Role slug => array( name, what the work is ). Edit the list here.
	 */
	public static function roles() {
		return array(
			'cleanout'     => array( __( 'Cleanout crew', 'epif' ), __( 'Clear homes, garages and storage spaces, sort what comes out, and leave the place clean.', 'epif' ) ),
			'driver'       => array( __( 'Driver and runner', 'epif' ), __( 'Deliver orders and meet buyers around Carroll County and Baltimore.', 'epif' ) ),
			'parts'        => array( __( 'Automotive account salesman', 'epif' ), __( 'Visit auto shops and sign them up to consign their dead stock. We organize the back room and inventory loose parts, so they earn more with no added work.', 'epif' ) ),
			'warehouse'    => array( __( 'Warehouse sorter', 'epif' ), __( 'Sort, label and shelve what comes in.', 'epif' ) ),
			'furniture'    => array( __( 'Furniture technician and teacher', 'epif' ), __( 'Repair and refinish furniture, and teach small classes.', 'epif' ) ),
			'photos'       => array( __( 'Photos and listings', 'epif' ), __( 'Photograph items and write clear, honest listings.', 'epif' ) ),
			'messages'     => array( __( 'Buyer messages', 'epif' ), __( 'Answer questions and set up pickups.', 'epif' ) ),
			'walkthroughs' => array( __( 'Walkthroughs and quotes', 'epif' ), __( 'Visit properties, take photos and put together a price.', 'epif' ) ),
			'social'       => array( __( 'Social media', 'epif' ), __( 'Show people the real work we do.', 'epif' ) ),
		);
	}

	public static function is_application( $service ) {
		return 0 === strpos( (string) $service, self::PREFIX );
	}

	public static function reply( $message, array $data ) {
		return self::is_application( $data['service'] ) ? __( 'Thanks! We got it, and we will reach out when there is work that fits.', 'epif' ) : $message;
	}

	public static function subject( $subject, array $data ) {
		return self::is_application( $data['service'] ) ? sprintf( '[EPIF] Wants to join the team: %s', $data['name'] ) : $subject;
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
