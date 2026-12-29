<?php
/**
 * Title: EPIF header
 * Slug: epif/header
 * Categories: epif, header
 * Block Types: core/template-part/header
 * Inserter: false
 * Description: Logo and the main links, for ordinary pages such as the legal pages, so they match the rest of the site instead of the parent theme's page list.
 *
 * @package EPIF
 */

$epif_img  = get_theme_file_uri( 'assets/images/' );
$epif_home = home_url( '/' );
?>
<!-- wp:html -->
<header class="epif-page-head">
	<div class="epif-page-head-in">
		<a class="epif-page-logo" href="<?php echo esc_url( $epif_home ); ?>"><picture><source type="image/webp" srcset="<?php echo esc_url( $epif_img . 'epif-logo.webp' ); ?>"><img src="<?php echo esc_url( $epif_img . 'epif-logo.png' ); ?>" width="167" height="112" alt="<?php esc_attr_e( 'EPIF home', 'epif' ); ?>"></picture></a>
		<nav class="epif-page-nav" aria-label="<?php esc_attr_e( 'Main', 'epif' ); ?>">
			<a href="<?php echo esc_url( $epif_home . '#services' ); ?>"><?php esc_html_e( 'Services', 'epif' ); ?></a>
			<a href="<?php echo esc_url( $epif_home . '#pricing' ); ?>"><?php esc_html_e( 'Pricing', 'epif' ); ?></a>
			<a class="epif-page-cta" href="<?php echo esc_url( $epif_home . '#quote' ); ?>"><?php esc_html_e( 'Free walkthrough', 'epif' ); ?></a>
		</nav>
	</div>
</header>
<!-- /wp:html -->
