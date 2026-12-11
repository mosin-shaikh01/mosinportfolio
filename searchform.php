<?php
/**
 * Search form (get_search_form()).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $mosinportfolio_id ); ?>"><?php esc_html_e( 'Search for:', 'mosinportfolio' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $mosinportfolio_id ); ?>" class="input search-form__input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles and projects…', 'mosinportfolio' ); ?>" required>
	<button type="submit" class="search-form__submit">
		<?php mosinportfolio_icon( 'search' ); ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Search', 'mosinportfolio' ); ?></span>
	</button>
</form>
