<nav class="pagination"><?php
	global $wp_query;
	$big   = 999999999;
	$links = paginate_links( array(
		'base'    => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
		'format'  => '?paged=%#%',
		'current' => max( 1, (int) get_query_var( 'paged' ) ),
		'total'   => isset( $wp_query->max_num_pages ) ? (int) $wp_query->max_num_pages : 1,
	) );
	if ( ! empty( $links ) ) {
		echo wp_kses_post( $links );
	}
?></nav>
