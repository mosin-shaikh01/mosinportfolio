<?php
/**
 * Admin notices: recommend ACF when it isn't active.
 *
 * The theme works without ACF (see inc/acf-helpers.php), but the project, experience,
 * service, testimonial and skill fields can't be edited. The notice is shown to users who can
 * install plugins and can be dismissed per user.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Show the "ACF missing" notice.
 */
function mosinportfolio_acf_missing_notice() {
	if ( class_exists( 'ACF' ) || ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	if ( get_user_meta( get_current_user_id(), 'mosinportfolio_dismiss_acf_notice', true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( $screen && in_array( $screen->base, array( 'update', 'plugin-install' ), true ) ) {
		return;
	}

	$plugin_file = 'advanced-custom-fields/acf.php';
	$installed   = file_exists( WP_PLUGIN_DIR . '/' . $plugin_file );

	if ( $installed && current_user_can( 'activate_plugins' ) ) {
		$action_url   = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin_file ) ), 'activate-plugin_' . $plugin_file );
		$action_label = __( 'Activate ACF', 'mosinportfolio' );
	} else {
		$action_url   = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=advanced-custom-fields' ), 'install-plugin_advanced-custom-fields' );
		$action_label = __( 'Install ACF', 'mosinportfolio' );
	}

	$dismiss_url = wp_nonce_url( add_query_arg( 'mosinportfolio-dismiss', 'acf' ), 'mosinportfolio_dismiss_acf' );
	?>
	<div class="notice notice-warning">
		<p>
			<strong><?php esc_html_e( 'MosinPortfolio theme:', 'mosinportfolio' ); ?></strong>
			<?php esc_html_e( 'Advanced Custom Fields (the free plugin is enough) is needed to edit project, experience, service, testimonial and skill details. The site still works without it, but those fields are hidden.', 'mosinportfolio' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( $action_url ); ?>"><?php echo esc_html( $action_label ); ?></a>
			<a class="button-link" href="<?php echo esc_url( $dismiss_url ); ?>" style="margin-left:.75em"><?php esc_html_e( 'Dismiss', 'mosinportfolio' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'mosinportfolio_acf_missing_notice' );

/**
 * Handle the dismiss link.
 */
function mosinportfolio_dismiss_acf_notice() {
	if ( ! isset( $_GET['mosinportfolio-dismiss'] ) || 'acf' !== $_GET['mosinportfolio-dismiss'] ) {
		return;
	}
	check_admin_referer( 'mosinportfolio_dismiss_acf' );
	update_user_meta( get_current_user_id(), 'mosinportfolio_dismiss_acf_notice', 1 );
	wp_safe_redirect( remove_query_arg( array( 'mosinportfolio-dismiss', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'mosinportfolio_dismiss_acf_notice' );

/**
 * Forget the dismissal once ACF is active, so the notice returns if it is removed again.
 */
function mosinportfolio_reset_acf_notice() {
	if ( class_exists( 'ACF' ) && get_user_meta( get_current_user_id(), 'mosinportfolio_dismiss_acf_notice', true ) ) {
		delete_user_meta( get_current_user_id(), 'mosinportfolio_dismiss_acf_notice' );
	}
}
add_action( 'admin_init', 'mosinportfolio_reset_acf_notice' );
