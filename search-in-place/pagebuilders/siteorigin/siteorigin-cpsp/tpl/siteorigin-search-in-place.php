<?php
$shortcode  = '';
$shortcode .= ' placeholder="' . ( isset( $instance['placeholder'] ) ? esc_attr( $instance['placeholder'] ) : '' ) . '"';
$shortcode .= ( ! empty( $instance['search_in_page'] ) ) ? ' in_current_page="1"' : '';
$shortcode .= ( ! empty( $instance['autocomplete'] ) ) ? ' autocomplete="1"' : '';
$shortcode .= ( ! empty( $instance['disable_enter_key'] ) ) ? ' disable_enter_key="1"' : '';
$shortcode .= ( ! empty( $instance['no_popup'] ) ) ? ' no_popup="1"' : '';
$shortcode .= ( ! empty( $instance['exclude_hidden'] ) ) ? ' exclude_hidden_terms="1"' : '';
$shortcode .= ( ! empty( $instance['display_button'] ) ) ? ' display_button="1"' : '';

print '[search-in-place-form' . str_replace( array( '[', ']' ), array( '&#091;', '&#093;' ), $shortcode ) . ']';