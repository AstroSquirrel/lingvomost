<?php
/**
 * Форма поиска.
 *
 * @package lingvomost
 */

$lm_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $lm_id ); ?>">Поиск по сайту</label>
	<input type="search" id="<?php echo esc_attr( $lm_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Поиск по сайту">
	<button type="submit">Найти</button>
</form>
