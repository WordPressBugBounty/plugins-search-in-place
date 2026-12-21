<?php
/**
 * Main class to interace with the different Content Editors: CPSP_PAGEBUILDERS class
 */
if ( ! class_exists( 'CPSP_PAGEBUILDERS' ) ) {
	class CPSP_PAGEBUILDERS {

		private static $_instance;

		private function __construct(){}
		private static function instance() {
			if ( ! isset( self::$_instance ) ) {
				self::$_instance = new self();
			}
			return self::$_instance;
		} // End instance

		public static function run() {
			$instance = self::instance();
			add_action( 'init', array( $instance, 'init' ) );
			add_action( 'after_setup_theme', array( $instance, 'after_setup_theme' ) );
			if ( function_exists( 'register_block_type' ) ) {
				register_block_type(
					'searchinplace/sip',
					array(
						'editor_style'    => 'search-in-place-gutenberg-editor-style',
						'render_callback' => array( $instance, 'render_gutenberg_block' ),
						'attributes'      => array(
							'placeholder'       => array(
								'default' => '',
								'type'    => 'string',
							),
							'search_in_page'    => array(
								'default' => 0,
								'type'    => 'integer',
							),
							'autocomplete'    => array(
								'default' => 0,
								'type'    => 'integer',
							),
							'disable_enter_key' => array(
								'default' => 0,
								'type'    => 'integer',
							),
							'no_popup'          => array(
								'default' => 0,
								'type'    => 'integer',
							),
							'exclude_hidden'    => array(
								'default' => 0,
								'type'    => 'integer',
							),
							'display_button'    => array(
								'default' => 0,
								'type'    => 'integer',
							),
							'search_in_sections' => array(
								'default' => '',
								'type'    => 'string',
							),
						),
					)
				);
			}
		}

		public static function init() {
			 $instance = self::instance();

			// Gutenberg
			add_action( 'enqueue_block_editor_assets', array( $instance, 'gutenberg_editor' ) );

			// Elementor
			add_action( 'elementor/widgets/register', array( $instance, 'elementor_editor' ) );
			add_action( 'elementor/elements/categories_registered', array( $instance, 'elementor_editor_category' ) );
		}

		public function after_setup_theme() {
			$instance = self::instance();

			// SiteOrigin
			add_filter( 'siteorigin_widgets_widget_folders', array( $instance, 'siteorigin_widgets_collection' ) );
			add_filter( 'siteorigin_panels_widget_dialog_tabs', array( $instance, 'siteorigin_panels_widget_dialog_tabs' ) );
		} // End after_setup_theme

		/**************************** GUTENBERG ****************************/

		/**
		 * Loads the javascript resources to integrate the plugin with the Gutenberg editor
		 */
		public function gutenberg_editor() {
			wp_enqueue_script( 'search-in-place-gutenberg-editor', plugin_dir_url( __FILE__ ) . 'gutenberg/gutenberg.js', array( 'wp-blocks', 'wp-element' ), SEARCH_IN_PLACE_VERSION );
			wp_register_style( 'search-in-place-gutenberg-editor-style', plugin_dir_url( __FILE__ ) . 'gutenberg/gutenberg.css', array(), SEARCH_IN_PLACE_VERSION );
		} // End gutenberg_editor

		public function render_gutenberg_block( $attributes ) {
			global $codepeople_search_in_place_obj;

			$atts = array(
				'placeholder'          => isset( $attributes['placeholder'] ) ? $attributes['placeholder'] : '',
				'in_current_page'      => ( isset( $attributes['search_in_page'] ) && intval( $attributes['search_in_page'] ) ) ? 1 : 0,
				'autocomplete'         => ( isset( $attributes['autocomplete'] ) && intval( $attributes['autocomplete'] ) ) ? 1 : 0,
				'disable_enter_key'    => ( isset( $attributes['disable_enter_key'] ) && intval( $attributes['disable_enter_key'] ) ) ? 1 : 0,
				'no_popup'             => ( isset( $attributes['no_popup'] ) && intval( $attributes['no_popup'] ) ) ? 1 : 0,
				'exclude_hidden_terms' => ( isset( $attributes['exclude_hidden'] ) && intval( $attributes['exclude_hidden'] ) ) ? 1 : 0,
				'display_button'       => ( isset( $attributes['display_button'] ) && intval( $attributes['display_button'] ) ) ? 1 : 0,
				'search_in_sections'   => ( isset( $attributes['search_in_sections'] ) && ! empty( $attributes['search_in_sections'] ) ) ? $attributes['search_in_sections'] : '',
			);

			/*
				The form is rendered calling the plugin method directly. The integrations used to build
				a "[search-in-place-form ...]" string and pass it to do_shortcode(): a "]" inside an
				attribute value breaks the shortcode parser, the rest of the string leaks into the
				content as plain text and any shortcode in it is executed by WordPress.
			*/
			$output = $codepeople_search_in_place_obj->get_search_form( $atts );

			if ( isset($_REQUEST['context']) && $_REQUEST['context'] === 'edit' ) {
				$output = preg_replace( '/<input /i', '<input disabled readonly ', $output );
			}

			// The block output is inserted into the content, and WordPress runs do_shortcode() on it
			// afterwards (priority 11, after do_blocks() at priority 9). do_shortcodes_in_html_tags()
			// executes the shortcodes found inside the HTML tags, so the square brackets are encoded
			// to make sure that the returned markup can never be parsed as a shortcode. The entities
			// are padded (&#091; and &#093;) so that do_shortcode() does not restore the brackets.
			return str_replace( array( '[', ']' ), array( '&#091;', '&#093;' ), $output );
		} // End render_gutenberg_block
		/**************************** ELEMENTOR ****************************/

		public function elementor_editor_category() {
			require_once dirname( __FILE__ ) . '/elementor/elementor_category.pb.php';
		} // End elementor_editor

		public function elementor_editor() {
			require_once dirname( __FILE__ ) . '/elementor/elementor.pb.php';
		} // End elementor_editor

		/**************************** SITEORIGIN ****************************/

		public function siteorigin_widgets_collection( $folders ) {
			 $folders[] = dirname( __FILE__ ) . '/siteorigin/';
			return $folders;
		} // End siteorigin_widgets_collection

		public function siteorigin_panels_widget_dialog_tabs( $tabs ) {
			 $tabs[] = array(
				 'title'  => __( 'Search in Place', 'search-in-place' ),
				 'filter' => array(
					 'groups' => array( 'search-in-place' ),
				 ),
			 );

			 return $tabs;
		} // End siteorigin_panels_widget_dialog_tabs
	} // End CPSP_PAGEBUILDERS
}
