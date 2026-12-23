<?php
/**
 * Classes page at /classes/ and its "join the list" form, [epif_class_form].
 *
 * Interest is saved as Leads, with "Class: <name>" in the Service column. The page takes
 * no payments. The page itself comes from EPIF_Virtual_Pages and the theme's classes template.
 *
 * @package EPIF_Core
 */

defined( 'ABSPATH' ) || exit;

class EPIF_Classes {

	const SLUG   = 'classes';
	const PREFIX = 'Class: ';

	public static function init() {
		add_shortcode( 'epif_class_form', array( __CLASS__, 'render_form' ) );
		EPIF_Virtual_Pages::add( self::SLUG, __( 'Hands-on repair classes in Carroll County, MD | EPIF', 'epif' ) );
		add_filter( 'epif_lead_reply', array( __CLASS__, 'reply' ), 10, 2 );
		add_filter( 'epif_lead_subject', array( __CLASS__, 'subject' ), 10, 2 );
	}

	/**
	 * The classes. Edit names, prices and dates here.
	 *
	 * date: leave '' until the space, insurance and teacher are confirmed.
	 * word: what people text to join this class's list.
	 */
	public static function all() {
		return array(
			'furniture-basics'   => array(
				'name'   => __( 'Furniture Basics', 'epif' ),
				'line'   => __( 'Save the ugly dresser.', 'epif' ),
				'facts'  => __( 'One day, up to 8 people', 'epif' ),
				'price'  => __( '$150', 'epif' ),
				'incl'   => __( 'Tools and supplies included', 'epif' ),
				'date'   => '',
				'learn'  => array( __( 'Strip off old paint or finish', 'epif' ), __( 'Sand it smooth', 'epif' ), __( 'Fix small chips and scratches', 'epif' ), __( 'Brush on a new finish', 'epif' ) ),
				'know'   => __( 'Bring one small wood piece you can carry. No experience needed.', 'epif' ),
				'word'   => 'FURNITURE',
				'color'  => '#9fcf5b',
			),
			'furniture-advanced' => array(
				'name'   => __( 'Furniture Advanced', 'epif' ),
				'line'   => __( 'Fix what’s broken.', 'epif' ),
				'facts'  => __( 'Two half days, up to 8 people', 'epif' ),
				'price'  => __( '$189.99', 'epif' ),
				'incl'   => __( 'Supplies included', 'epif' ),
				'date'   => '',
				'learn'  => array( __( 'Refit broken cabinet glass', 'epif' ), __( 'Get doors and drawers sliding again', 'epif' ), __( 'Rebuild damaged corners', 'epif' ), __( 'Fill and hide cracks', 'epif' ) ),
				'know'   => __( 'Bring a cabinet door or drawer. Take Basics first, or have some practice with hand tools.', 'epif' ),
				'word'   => 'REPAIR',
				'color'  => '#255f9c',
			),
			'dent-repair'        => array(
				'name'   => __( 'Dent Repair', 'epif' ),
				'line'   => __( 'Pop your own dents.', 'epif' ),
				'facts'  => __( 'One day, up to 8 people', 'epif' ),
				'price'  => __( '$300', 'epif' ),
				'incl'   => __( 'Tools and practice panels included', 'epif' ),
				'date'   => '',
				'learn'  => array( __( 'Tell which dents you can fix', 'epif' ), __( 'Read a dent with a light', 'epif' ), __( 'Pull and tap down small dents', 'epif' ), __( 'Practice on real car panels', 'epif' ) ),
				'know'   => __( 'Taught by a local body shop owner. For small dents where the paint isn’t cracked. No experience needed.', 'epif' ),
				'word'   => 'DENT',
				'color'  => '#3c91e6',
			),
		);
	}

	private static function is_class( $service ) {
		return 0 === strpos( (string) $service, self::PREFIX );
	}

	public static function reply( $message, array $data ) {
		return self::is_class( $data['service'] ) ? __( 'You’re on the list! We’ll tell you the date before we post it anywhere else.', 'epif' ) : $message;
	}

	public static function subject( $subject, array $data ) {
		return self::is_class( $data['service'] ) ? sprintf( '[EPIF] Class list: %s', $data['name'] ) : $subject;
	}

	public static function render_form() {
		EPIF_Forms::enqueue();

		$uid     = wp_unique_id( 'epif-class-' );
		$options = array_merge( wp_list_pluck( array_values( self::all() ), 'name' ), array( 'Reupholstery (just an idea so far)' ) );
		$times   = array( __( 'Weekdays', 'epif' ), __( 'Weekday evenings', 'epif' ), __( 'Saturdays', 'epif' ), __( 'Sundays', 'epif' ) );

		ob_start();
		?>
		<form class="epif-form epif-lead-form epif-team-form" id="<?php echo esc_attr( $uid ); ?>" data-epif-endpoint="leads" data-epif-event="generate_lead" novalidate>
			<div class="epif-field epif-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-class"><?php esc_html_e( 'Class', 'epif' ); ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-class" name="service">
					<?php foreach ( $options as $option ) : ?>
						<option value="<?php echo esc_attr( self::PREFIX . $option ); ?>"><?php echo esc_html( $option ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="epif-field">
				<label for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Name', 'epif' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $uid ); ?>-name" name="name" type="text" autocomplete="name" required maxlength="100">
			</div>
			<div class="epif-field">
				<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email', 'epif' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $uid ); ?>-email" name="email" type="email" autocomplete="email" required maxlength="254">
			</div>
			<div class="epif-field epif-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone, if you want a text', 'epif' ); ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-phone" name="phone" type="tel" autocomplete="tel" maxlength="25">
			</div>
			<fieldset class="epif-field epif-field--full epif-checks epif-team-times">
				<legend><?php esc_html_e( 'What works for you?', 'epif' ); ?></legend>
				<?php foreach ( $times as $i => $time ) : ?>
					<label for="<?php echo esc_attr( $uid . '-time-' . $i ); ?>">
						<input id="<?php echo esc_attr( $uid . '-time-' . $i ); ?>" name="message" type="checkbox" value="<?php echo esc_attr( sprintf( /* translators: %s: time of the week. */ __( 'Good time: %s', 'epif' ), $time ) ); ?>">
						<?php echo esc_html( $time ); ?>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<div class="epif-field epif-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-message"><?php esc_html_e( 'What would you want to fix?', 'epif' ); ?></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-message" name="message" rows="3" maxlength="4000"></textarea>
			</div>
			<div class="epif-hp" aria-hidden="true">
				<label for="<?php echo esc_attr( $uid ); ?>-website">Website</label>
				<input id="<?php echo esc_attr( $uid ); ?>-website" name="website" type="text" tabindex="-1" autocomplete="off">
			</div>
			<div class="epif-field epif-field--full">
				<button type="submit" class="wp-element-button"><?php esc_html_e( 'Join the list', 'epif' ); ?></button>
				<p class="epif-status" role="status" aria-live="polite"></p>
			</div>
		</form>
		<?php
		return ob_get_clean();
	}
}
