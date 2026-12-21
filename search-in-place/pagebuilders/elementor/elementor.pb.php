<?php
namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_SearchInPlace_Widget extends Widget_Base {

	public function get_name() {
		return 'search-in-place';
	} // End get_name

	public function get_title() {
		return 'Search in Place';
	} // End get_title

	public function get_icon() {
		return 'eicon-search';
	} // End get_icon

	public function get_categories() {
		return array( 'search-in-place-cat' );
	} // End get_categories

	public function is_reload_preview_required() {
		return false;
	} // End is_reload_preview_required

	protected function register_controls() {
		$this->start_controls_section(
			'search_in_place_section',
			array(
				'label' => esc_html__( 'Search in Place', 'search-in-place' ),
			)
		);

		$this->add_control(
			'placeholder',
			array(
				'label'      => esc_html__( 'Placeholder text', 'search-in-place' ),
				'type'       => Controls_Manager::TEXT,
                'label_block' => true,
				'input_type' => 'text',
			)
		);

		$this->add_control(
			'search_in_page',
			array(
				'label'       => esc_html__( 'Search in current page only', 'search-in-place' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_block' => true,
			)
		);

		$this->add_control(
			'autocomplete',
			array(
				'label'       => esc_html__( 'Activate the autocomplete for search in current page', 'search-in-place' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_block' => true,
			)
		);

		$this->add_control(
			'disable_enter_key',
			array(
				'label'       => esc_html__( 'Disable the enter key', 'search-in-place' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_block' => true,
			)
		);

		$this->add_control(
			'no_popup',
			array(
				'label'       => esc_html__( 'Hide pop-up, affects the search in current page only', 'search-in-place' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_block' => true,
			)
		);

		$this->add_control(
			'exclude_hidden',
			array(
				'label'       => esc_html__( 'Exclude hidden terms on page, affects the search in current page only', 'search-in-place' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_block' => true,
			)
		);

		$this->add_control(
			'display_button',
			array(
				'label'       => esc_html__( 'Display the search button, affects the search in current page only', 'search-in-place' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_block' => true,
			)
		);

		$this->add_control(
            'search_in_sections',
			array(
				'label'       => esc_html__('Search in sections', 'search-in-place' ),
                'type'       => Controls_Manager::TEXT,
                'input_type' => 'text',
                'label_block' => true,
                'description' => __('Comma separated list of CSS selectors to limit the search in specific sections of the page. If empty, the whole page will be searched.', 'search-in-place' ),
			)
		);

		$this->end_controls_section();
	} // End register_controls

	private function _get_atts() {
		$settings = $this->get_settings_for_display();

		return array(
			'placeholder'          => isset( $settings['placeholder'] ) ? $settings['placeholder'] : '',
			'in_current_page'      => ( 'yes' == $settings['search_in_page'] ) ? 1 : 0,
			'autocomplete'         => ( 'yes' == $settings['autocomplete'] ) ? 1 : 0,
			'disable_enter_key'    => ( 'yes' == $settings['disable_enter_key'] ) ? 1 : 0,
			'no_popup'             => ( 'yes' == $settings['no_popup'] ) ? 1 : 0,
			'exclude_hidden_terms' => ( 'yes' == $settings['exclude_hidden'] ) ? 1 : 0,
			'display_button'       => ( 'yes' == $settings['display_button'] ) ? 1 : 0,
			'search_in_sections'   => ( isset( $settings['search_in_sections'] ) && ! empty( $settings['search_in_sections'] ) ) ? $settings['search_in_sections'] : '',
		);
	} // End _get_atts

	/*
		Shortcode representation of the settings, used for the plain text preview of the editor.
		The rendered form is built calling the plugin method directly (see render()).
	*/
	private function _get_shortcode() {
		$atts  = $this->_get_atts();
		$parts = ' placeholder="' . esc_attr( $atts['placeholder'] ) . '"';
		foreach ( $atts as $name => $value ) {
			if ( 'placeholder' === $name || '' === $value || 0 === $value || null === $value ) {
				continue;
			}
			$parts .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}
		return '[search-in-place-form' . $parts . ']';
	} // End _get_shortcode

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function render() {
		global $codepeople_search_in_place_advanced_obj;

		/*
			The form is rendered calling the plugin method directly. The widget used to build a
			"[search-in-place-form ...]" string and pass it to do_shortcode(): a "]" inside an
			attribute value breaks the shortcode parser, the rest of the string leaks into the
			content as plain text and any shortcode in it is executed by WordPress.
		*/
		print $codepeople_search_in_place_advanced_obj->get_search_form( $this->_get_atts() );
	} // End render

	public function render_plain_content() {
		echo esc_html( $this->_get_shortcode() );
	} // End render_plain_content

} // End Elementor_SearchInPlace_Widget

// Register the widgets
Plugin::instance()->widgets_manager->register( new Elementor_SearchInPlace_Widget() );
