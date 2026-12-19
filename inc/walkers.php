<?php

class Walker_Sitemap extends Walker_Nav_Menu {
	/**
	 * Start the element output.
	 *
	 * @param string      $output Passed by reference. Used to append additional content.
	 * @param object      $item   Menu item data object.
	 * @param int         $depth  Depth of menu item. May be used for padding.
	 * @param object|null $args   Additional menu arguments.
	 * @param int         $id     Current item ID.
	 * @return void
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$output     .= '<li class="sitemap__item">';
		$attributes  = '';

		if ( ! empty( $item->url ) ) {
			$attributes .= ' href="' . esc_url( $item->url ) . '"';
		}

		$attributes .= ' class="sitemap__link pri-footer__link"';
		$attributes  = trim( $attributes );

		$title       = apply_filters( 'the_title', $item->title, $item->ID );
		$before      = ( is_object( $args ) && isset( $args->before ) ) ? $args->before : '';
		$link_before = ( is_object( $args ) && isset( $args->link_before ) ) ? $args->link_before : '';
		$link_after  = ( is_object( $args ) && isset( $args->link_after ) ) ? $args->link_after : '';
		$after       = ( is_object( $args ) && isset( $args->after ) ) ? $args->after : '';

		$item_output  = $before;
		$item_output .= '<a ' . $attributes . '>';
		$item_output .= $link_before . $title;
		$item_output .= '</a>';
		$item_output .= $link_after . $after;

		// Since $output is called by reference we don't need to return anything.
		$output .= apply_filters(
			'walker_nav_menu_start_el',
			$item_output,
			$item,
			$depth,
			$args
		);
	}

	/**
	 * @see Walker::start_lvl()
	 *
	 * @param string      $output Passed by reference. Used to append additional content.
	 * @param int         $depth  Depth of menu item.
	 * @param object|null $args   Additional menu arguments.
	 * @return void
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="sitemap__sub-menu">';
	}

	/**
	 * @see Walker::end_lvl()
	 *
	 * @param string      $output Passed by reference. Used to append additional content.
	 * @param int         $depth  Depth of menu item.
	 * @param object|null $args   Additional menu arguments.
	 * @return void
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * @see Walker::end_el()
	 *
	 * @param string      $output Passed by reference. Used to append additional content.
	 * @param object      $item   Menu item data object.
	 * @param int         $depth  Depth of menu item.
	 * @param object|null $args   Additional menu arguments.
	 * @return void
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
