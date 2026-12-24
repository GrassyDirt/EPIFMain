<?php
/**
 * Pages that live in the theme instead of the dashboard, such as /classes/.
 *
 *   EPIF_Virtual_Pages::add( 'classes', __( 'Classes | EPIF Services', 'epif' ) );
 *
 * Each is drawn by the theme template of the same name (templates/<slug>.html) and stays
 * reachable while coming-soon mode is on. A published WordPress page with the same address
 * takes over once coming-soon mode is off.
 *
 * @package EPIF_Core
 */

defined( 'ABSPATH' ) || exit;

class EPIF_Virtual_Pages {

	private static $pages  = array();
	private static $active = '';

	public static function init() {
		add_action( 'parse_request', array( __CLASS__, 'route' ) );
		add_filter( 'frontpage_template_hierarchy', array( __CLASS__, 'template' ), 20 );
		add_filter( 'redirect_canonical', array( __CLASS__, 'keep_url' ) );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'title' ), 99 );
		add_action( 'wp_head', array( __CLASS__, 'canonical' ), 1 );
	}

	public static function add( $slug, $title ) {
		self::$pages[ $slug ] = $title;
	}

	/**
	 * Serve the page through the front page query.
	 */
	public static function route( WP $wp ) {
		$slug = trim( (string) $wp->request, '/' );
		if ( ! isset( self::$pages[ $slug ] ) ) {
			return;
		}
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status && ! EPIF_COMING_SOON ) {
			return;
		}
		self::$active   = $slug;
		$wp->query_vars = array();
	}

	public static function template( $templates ) {
		if ( self::$active ) {
			array_unshift( $templates, self::$active . '.php' );
		}
		return $templates;
	}

	public static function keep_url( $redirect ) {
		return self::$active ? false : $redirect;
	}

	public static function title( $title ) {
		return self::$active ? self::$pages[ self::$active ] : $title;
	}

	public static function canonical() {
		if ( self::$active ) {
			remove_action( 'wp_head', 'rel_canonical' ); // Would point at the homepage.
			echo '<link rel="canonical" href="' . esc_url( home_url( '/' . self::$active . '/' ) ) . '">' . "\n";
		}
	}
}
