<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://kimfranch.me/web
 * @since      1.0.0
 *
 * @package    Emg_Events
 * @subpackage Emg_Events/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Emg_Events
 * @subpackage Emg_Events/admin
 * @author     K.Franch <hello@kimfranch.me>
 */
class Emg_Events_Admin {

	/**
	 * The plugin options.
	 *
	 * @since 		1.0.0
	 * @access 		private
	 * @var 		string 			$options    The plugin options.
	 */
	private $options;


	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

		$this->set_options();

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Emg_Events_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Emg_Events_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/emg-events-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Emg_Events_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Emg_Events_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_register_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/emg-events-admin.js', array( 'jquery' ), $this->version, false );	

		//wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/emg-events-admin.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_script( $this->plugin_name);

		// Set Nonce Values so that the ajax calls are secure
		$nonce = wp_create_nonce( "emg_events_gmap_marker" );
		$ajax_url = admin_url( 'admin-ajax.php' );
		$options = get_option( $this->plugin_name . '-settings' );

        $google_maps_api = $options['google_maps_api_key'];
        $gmap_marker = $options['gmap_marker'];
		$google_analytics = $options['google_analytics'];

		// pass ajax object to this javascript file
		// Add nonce values to this object so that we can access them in the plugin-name-admin.js javascript file
		  wp_localize_script( $this->plugin_name, 'emgEventsParams', 
		  	array( 
				'ajax_url' => $ajax_url,
				'nonce'=> $nonce,
				'gmapMarker' => $gmap_marker 
			) 
		  );

	}




	/**
	* Creates a new custom restaurant post type
	*
	* @since 1.0.0
	* @access public
	* @uses register_post_type()
	*/

	public function restaurant_post_type() {

		$options = get_option( $this->plugin_name . '-settings' );

		if (!empty ( $options['activate_restaurants'] ) ){
			$activate = $options['activate_restaurants'];
		} else {
			$activate = 0;
		}


		$labels = array(

			'name'                  => _x( 'Restaurants', 'Post Type General Name', 'text_domain' ),
			'singular_name'         => _x( 'Restaurant', 'Post Type Singular Name', 'text_domain' ),
			'menu_name'             => __( 'Restaurants', 'text_domain' ),
			'name_admin_bar'        => __( 'Restaurant', 'text_domain' ),
			'archives'              => __( 'Restaurant Archives', 'text_domain' ),
			'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
			'all_items'             => __( 'All Restaurants', 'text_domain' ),
			'add_new_item'          => __( 'Add New Restaurant', 'text_domain' ),
			'add_new'               => __( 'Add New', 'text_domain' ),
			'new_item'              => __( 'New Restaurant', 'text_domain' ),
			'edit_item'             => __( 'Edit Restaurant', 'text_domain' ),
			'update_item'           => __( 'Update Restaurant', 'text_domain' ),
			'view_item'             => __( 'View Restaurant', 'text_domain' ),
			'search_items'          => __( 'Search Restaurant', 'text_domain' ),
			'not_found'             => __( 'Not found', 'text_domain' ),
			'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
			'featured_image'        => __( 'Featured Image', 'text_domain' ),
			'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
			'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
			'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
			'insert_into_item'      => __( 'Insert into Restaurant', 'text_domain' ),
			'uploaded_to_this_item' => __( 'Uploaded to this Restaurant', 'text_domain' ),
			'items_list'            => __( 'Restaurants list', 'text_domain' ),
			'items_list_navigation' => __( 'Restaurants list navigation', 'text_domain' ),
			'filter_items_list'     => __( 'Filter results list', 'text_domain' ),
		);

		$args = array(

			'label'                 => __( 'Restaurant', 'text_domain' ),
			'description'           => __( 'Custom restaurant content type', 'text_domain' ),
			'labels'                => $labels,
			'supports'              => array( 'title', 'thumbnail' ),
			'taxonomies'            => array( 'category', 'post_tag' ),
			'hierarchical'          => false,
			'public'                => true,
			'show_ui'               => true,
			'show_in_menu'          => true,
			'menu_position'         => 5,
			'show_in_admin_bar'     => true,
			'show_in_nav_menus'     => true,
			'can_export'            => true,
			'has_archive'           => true,		
			'exclude_from_search'   => false,
			'publicly_queryable'    => true,
			'capability_type'       => 'post',
		);

		if ( $activate == 0 ){
			unregister_post_type( 'restaurant' );
		} elseif ( $activate == 1 ){
			register_post_type( 'restaurant', $args );
		}

	}

	/**
	* Creates a new custom event post type
	*
	* @since 1.0.0
	* @access public
	* @uses register_post_type()
	*/

	public function event_post_type() {

		$options = get_option( $this->plugin_name . '-settings' );

		if (!empty ( $options['activate_events'] ) ){
			$activate = $options['activate_events'];
		} else {
			$activate = 0;
		}

		$labels = array(

			'name'                  => _x( 'Events', 'Post Type General Name', 'text_domain' ),
			'singular_name'         => _x( 'Event', 'Post Type Singular Name', 'text_domain' ),
			'menu_name'             => __( 'Events', 'text_domain' ),
			'name_admin_bar'        => __( 'Event', 'text_domain' ),
			'archives'              => __( 'Event Archives', 'text_domain' ),
			'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
			'all_items'             => __( 'All Events', 'text_domain' ),
			'add_new_item'          => __( 'Add New Event', 'text_domain' ),
			'add_new'               => __( 'Add New', 'text_domain' ),
			'new_item'              => __( 'New Event', 'text_domain' ),
			'edit_item'             => __( 'Edit Event', 'text_domain' ),
			'update_item'           => __( 'Update Event', 'text_domain' ),
			'view_item'             => __( 'View Event', 'text_domain' ),
			'search_items'          => __( 'Search Event', 'text_domain' ),
			'not_found'             => __( 'Not found', 'text_domain' ),
			'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
			'featured_image'        => __( 'Featured Image', 'text_domain' ),
			'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
			'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
			'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
			'insert_into_item'      => __( 'Insert into Event', 'text_domain' ),
			'uploaded_to_this_item' => __( 'Uploaded to this Event', 'text_domain' ),
			'items_list'            => __( 'Events list', 'text_domain' ),
			'items_list_navigation' => __( 'Events list navigation', 'text_domain' ),
			'filter_items_list'     => __( 'Filter results list', 'text_domain' ),
		);

		$args = array(

			'label'                 => __( 'Event', 'text_domain' ),
			'description'           => __( 'Custom Event content type', 'text_domain' ),
			'labels'                => $labels,
			'supports'              => array( 'title', 'thumbnail' ),
			'taxonomies'            => array( 'category', 'post_tag' ),
			'hierarchical'          => false,
			'public'                => true,
			'show_ui'               => true,
			'show_in_menu'          => true,
			'menu_position'         => 5,
			'show_in_admin_bar'     => true,
			'show_in_nav_menus'     => true,
			'can_export'            => true,
			'has_archive'           => true,		
			'exclude_from_search'   => false,
			'publicly_queryable'    => true,
			'capability_type'       => 'post',
		);

		if ($activate == 0 ){
			unregister_post_type( 'event' );
		} elseif ($activate == 1){
			register_post_type( 'event', $args );
		}

	}

	/**
	* Creates a new custom venue post type
	*
	* @since 1.0.0
	* @access public
	* @uses register_post_type()
	*/

	public function venue_post_type() {

		$options = get_option( $this->plugin_name . '-settings' );

		if (!empty ( $options['activate_venues'] ) ){
			$activate = $options['activate_venues'];
		} else {
			$activate = 0;
		}


		$labels = array(

			'name'                  => _x( 'Venues', 'Post Type General Name', 'text_domain' ),
			'singular_name'         => _x( 'Venue', 'Post Type Singular Name', 'text_domain' ),
			'menu_name'             => __( 'Venues', 'text_domain' ),
			'name_admin_bar'        => __( 'Venue', 'text_domain' ),
			'archives'              => __( 'Venue Archives', 'text_domain' ),
			'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
			'all_items'             => __( 'All Venues', 'text_domain' ),
			'add_new_item'          => __( 'Add New Venue', 'text_domain' ),
			'add_new'               => __( 'Add New', 'text_domain' ),
			'new_item'              => __( 'New Venue', 'text_domain' ),
			'edit_item'             => __( 'Edit Venue', 'text_domain' ),
			'update_item'           => __( 'Update Venue', 'text_domain' ),
			'view_item'             => __( 'View Venue', 'text_domain' ),
			'search_items'          => __( 'Search Venue', 'text_domain' ),
			'not_found'             => __( 'Not found', 'text_domain' ),
			'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
			'featured_image'        => __( 'Featured Image', 'text_domain' ),
			'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
			'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
			'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
			'insert_into_item'      => __( 'Insert into Venue', 'text_domain' ),
			'uploaded_to_this_item' => __( 'Uploaded to this Venue', 'text_domain' ),
			'items_list'            => __( 'Venues list', 'text_domain' ),
			'items_list_navigation' => __( 'Venues list navigation', 'text_domain' ),
			'filter_items_list'     => __( 'Filter results list', 'text_domain' ),
		);

		$args = array(

			'label'                 => __( 'Venue', 'text_domain' ),
			'description'           => __( 'Extreme Results', 'text_domain' ),
			'labels'                => $labels,
			'supports'              => array( 'title', 'thumbnail' ),
			'taxonomies'            => array( 'category', 'post_tag' ),
			'hierarchical'          => false,
			'public'                => true,
			'show_ui'               => true,
			'show_in_menu'          => true,
			'menu_position'         => 5,
			'show_in_admin_bar'     => true,
			'show_in_nav_menus'     => true,
			'can_export'            => true,
			'has_archive'           => false,		
			'exclude_from_search'   => true,
			'publicly_queryable'    => true,
			'capability_type'       => 'post',
		);

		if ($activate == 0 ){
			unregister_post_type( 'venue' );
		} elseif ($activate == 1){
			register_post_type( 'venue', $args );
		}
		

	}

	/**
	* Creates a new custom sponsor post type
	*
	* @since 1.0.0
	* @access public
	* @uses register_post_type()
	*/

	public function sponsor_post_type() {

		$options = get_option( $this->plugin_name . '-settings' );

		if (!empty ( $options['activate_sponsors'] ) ){
			$activate = $options['activate_sponsors'];
		} else {
			$activate = 0;
		}


		$labels = array(

			'name'                  => _x( 'Sponsors', 'Post Type General Name', 'text_domain' ),
			'singular_name'         => _x( 'Sponsor', 'Post Type Singular Name', 'text_domain' ),
			'menu_name'             => __( 'Sponsors', 'text_domain' ),
			'name_admin_bar'        => __( 'Sponsor', 'text_domain' ),
			'archives'              => __( 'Sponsor Archives', 'text_domain' ),
			'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
			'all_items'             => __( 'All Sponsors', 'text_domain' ),
			'add_new_item'          => __( 'Add New Sponsor', 'text_domain' ),
			'add_new'               => __( 'Add New', 'text_domain' ),
			'new_item'              => __( 'New Sponsor', 'text_domain' ),
			'edit_item'             => __( 'Edit Sponsor', 'text_domain' ),
			'update_item'           => __( 'Update Sponsor', 'text_domain' ),
			'view_item'             => __( 'View Sponsor', 'text_domain' ),
			'search_items'          => __( 'Search Sponsor', 'text_domain' ),
			'not_found'             => __( 'Not found', 'text_domain' ),
			'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
			'featured_image'        => __( 'Featured Image', 'text_domain' ),
			'set_featured_image'    => __( 'Set featured image', 'text_domain' ),
			'remove_featured_image' => __( 'Remove featured image', 'text_domain' ),
			'use_featured_image'    => __( 'Use as featured image', 'text_domain' ),
			'insert_into_item'      => __( 'Insert into Sponsor', 'text_domain' ),
			'uploaded_to_this_item' => __( 'Uploaded to this Sponsor', 'text_domain' ),
			'items_list'            => __( 'Sponsors list', 'text_domain' ),
			'items_list_navigation' => __( 'Sponsors list navigation', 'text_domain' ),
			'filter_items_list'     => __( 'Filter results list', 'text_domain' ),
		);

		$args = array(

			'label'                 => __( 'Sponsor', 'text_domain' ),
			'description'           => __( 'Extreme Results', 'text_domain' ),
			'labels'                => $labels,
			'supports'              => array( 'title', 'thumbnail' ),
			'taxonomies'            => array( 'category', 'post_tag' ),
			'hierarchical'          => false,
			'public'                => true,
			'show_ui'               => true,
			'show_in_menu'          => true,
			'menu_position'         => 5,
			'show_in_admin_bar'     => true,
			'show_in_nav_menus'     => true,
			'can_export'            => true,
			'has_archive'           => false,		
			'exclude_from_search'   => true,
			'publicly_queryable'    => true,
			'capability_type'       => 'post',
		);

		if ($activate == 0 ){
			unregister_post_type( 'sponsor' );
		} elseif ($activate == 1){
			register_post_type( 'sponsor', $args );
		}
		

	}

	/**
	* Register the administration menu for this plugin into the WordPress Dashboard menu.
	*
	* @since 1.0.0
	*/

	public function add_plugin_admin_menu() {
		add_options_page( 'EMG Events Options Settings', 'EMG Events', 'manage_options', $this->plugin_name, array($this, 'display_plugin_setup_page'));
	}

	/**
	* Add settings action link to the plugins page.
	*
	* @since 1.0.0
	*/

	public function add_action_links( $links ) {
		$settings_link = array(
			'<a href="' . admin_url( 'options-general.php?page=' . $this->plugin_name ) . '">' . __('Settings', $this->plugin_name) . '</a>',
		);
		return array_merge( $settings_link, $links );
	}

	/**
	* Render the settings page for this plugin.
	*
	* @since 1.0.0
	*/

	public function display_plugin_setup_page() {
		include_once( 'partials/emg-events-admin-display.php' );
	}

	/**
	 * Register the settings for our settings page.
	 *
	 * @since    1.0.0
	 */
	public function register_settings() {

		// Here we are going to register our setting.
		register_setting(
			$this->plugin_name . '-settings',
			$this->plugin_name . '-settings',
			array( $this, 'emg_events_register_setting' )
		);

		// Here we are going to add a section for our setting.
		add_settings_section(
			$this->plugin_name . '-settings-section',
			__( 'Settings', 'emg-events' ),
			array( $this, 'emg_events_add_settings_section' ),
			$this->plugin_name . '-settings'
		);

		// Here we are going to add fields to our section.

		add_settings_field(
			'activate_restaurants',
			__( 'Activate Restaurants', 'emg-events' ),
			array( $this, 'emg_events_add_settings_field_checkbox' ),
			$this->plugin_name . '-settings',
			$this->plugin_name . '-settings-section',
			array(
				'label_for' => 'activate_restaurants',
				'default'   => __( 0, 'emg-events' )
			)
		);

		add_settings_field(
			'activate_events',
			__( 'Activate Events', 'emg-events' ),
			array( $this, 'emg_events_add_settings_field_checkbox' ),
			$this->plugin_name . '-settings',
			$this->plugin_name . '-settings-section',
			array(
				'label_for' => 'activate_events',
				'default'   => __( 0, 'emg-events' )
			)
		);

		add_settings_field(
			'activate_venues',
			__( 'Activate Venues', 'emg-events' ),
			array( $this, 'emg_events_add_settings_field_checkbox' ),
			$this->plugin_name . '-settings',
			$this->plugin_name . '-settings-section',
			array(
				'label_for' => 'activate_venues',
				'default'   => __( 0, 'emg-events' )
			)
		);

		add_settings_field(
			'activate_sponsors',
			__( 'Activate Sponsors', 'emg-events' ),
			array( $this, 'emg_events_add_settings_field_checkbox' ),
			$this->plugin_name . '-settings',
			$this->plugin_name . '-settings-section',
			array(
				'label_for' => 'activate_sponsors',
				'default'   => __( 0, 'emg-events' )
			)
		);

		add_settings_field(
			'google_maps_api_key',
			__( 'Google Maps API Key', 'emg-events' ),
			array( $this, 'emg_events_add_settings_field_input_text' ),
			$this->plugin_name . '-settings',
			$this->plugin_name . '-settings-section',
			array(
				'label_for' => 'google_maps_api_key',
				'default'   => __( '', 'emg-events' )
			)
		);
		
		add_settings_field(
			'google_analytics',
			__( 'Google Analytics', 'emg-events' ),
			array( $this, 'emg_events_add_settings_field_input_text' ),
			$this->plugin_name . '-settings',
			$this->plugin_name . '-settings-section',
			array(
				'label_for' => 'google_analytics',
				'default'   => __( '', 'emg-events' )
			)
		);

		add_settings_field(
			'gmap_marker',
			__( 'GMap Marker', 'emg-events' ),
			array( $this, 'emg_events_add_settings_field_input_text' ),
			$this->plugin_name . '-settings',
			$this->plugin_name . '-settings-section',
			array(
				'label_for' => 'gmap_marker',
				'default'   => __( '', 'emg-events' )
			)
		);

	}

	public function emg_events_register_setting( $input ) {

		$new_input = array();
	
		if ( isset( $input ) ) {
			// Loop trough each input and sanitize the value if the input id isn't post-types
			foreach ( $input as $key => $value ) {
				
				$new_input[ $key ] = sanitize_text_field( $value );

			}
		}
	
		return $new_input;
	
	}

	public function emg_events_add_settings_section() {

		return;
	
	}

	public function emg_events_add_settings_field_input_text( $args ) {

		$field_id = $args['label_for'];
		$field_default = $args['default'];
	
		$options = get_option( $this->plugin_name . '-settings' );
		$option = $field_default;
	
		if ( ! empty( $options[ $field_id ] ) ) {
	
			$option = $options[ $field_id ];
	
		}
	
		?>
		
			<input type="text" name="<?php echo $this->plugin_name . '-settings[' . $field_id . ']'; ?>" id="<?php echo $this->plugin_name . '-settings[' . $field_id . ']'; ?>" value="<?php echo esc_attr( $option ); ?>" class="regular-text" />
	
		<?php
	
	}

	public function emg_events_add_settings_field_checkbox( $args ) {

		$field_id = $args['label_for'];
		$field_default = $args['default'];
	
		$options = get_option( $this->plugin_name . '-settings' );
		$option = $field_default;

		
	
		if ( ! empty( $options[ $field_id ] ) ) {
	
			$option = $options[ $field_id ];
	
		}
	
		?>
		
			<input type="checkbox" name="<?php echo $this->plugin_name . '-settings[' . $field_id . ']'; ?>" id="<?php echo $this->plugin_name . '-settings[' . $field_id . ']'; ?>" value="1" <?php checked($option); ?> class="regular-text" />
	
		<?php
	
	}

	/**
	 * Sets the class variable $options
	 */
	private function set_options() {

		$this->options = get_option( $this->plugin_name . '-settings' );

	} // set_options()

	public function options_update() {
		register_setting($this->plugin_name, $this->plugin_name, array($this, 'validate'));
	}

	public function validate($input) {
		// All checkboxes inputs        
		$valid = array();
	
		//Google Maps APi
		$valid['google_maps_api_key'] = (isset($input['google_maps_api_key']) && !empty($input['google_maps_api_key'])) ? $input['google_maps_api_key'] : 0;

		//Google Maps APi
		$valid['google_analytics'] = (isset($input['google_analytics']) && !empty($input['google_analytics'])) ? $input['google_analytics'] : 0;

		//Google Maps APi
		$valid['gmap_marker'] = (isset($input['gmap_marker']) && !empty($input['gmap_marker'])) ? $input['gmap_marker'] : 0;

		//return 1;
		echo "<br />hit".var_dump($valid);
		return $valid;
	 }

	 

}