<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://kimfranch.me/web
 * @since      1.0.0
 *
 * @package    Emg_Events
 * @subpackage Emg_Events/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Emg_Events
 * @subpackage Emg_Events/public
 * @author     K.Franch <hello@kimfranch.me>
 */
class Emg_Events_Public {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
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

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/emg-events-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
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

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/emg-events-public.js', array( 'jquery' ), $this->version, false );
		

	}

	/**
	* Create a grid of tiles that display logos of participating restaurants
	*
	* @param array $params An array of optional parameters
	* quantity Number of quote posts to return
	*
	* @return object A post object
	*/

	public function restaurant_detail_list($atts) { 

		$shortcode_args = shortcode_atts(array(
			'showoptions' => FALSE,
			'showlocations' => FALSE,
			'showtitle' => FALSE,
			'thumbsize' => 'medium', // (thumbnail, medium, large, full or custom size)
		), $atts);

		//var_dump($shortcode_args); echo "<br/>"; var_dump($atts);
		
		$showOptions = $shortcode_args['showoptions'];
		$showLocations = $shortcode_args['showlocations'];
		$showTitle = $shortcode_args['showtitle'];
		$thumbnailSize = $shortcode_args['thumbsize'];
		
		$posts = get_posts(
			array(
			'numberposts' => -1,
			'post_type' => 'restaurant',
			'orderby'   => array(
				'order_clause' => 'ASC',
				'title'=> 'ASC',
				),
			'meta_query' => array(
				'order_clause' => array(
					'key' => 'restaurant_list_order',
					'type' => 'NUMERIC' // unless the field is not a number
					)
				)
			)
		);

		if($posts) {

			echo '<div class="restaurant-container">';

		
			foreach($posts as $post) {

				$current_id = $post->ID;
			
				echo '<div class="restaurant-tile">';

				if (get_field("logo",$current_id)) {

					$image = get_field('logo',$current_id);

					if( $image ) {
						$img_html = wp_get_attachment_image( $image, $thumbnailSize, false, array('style'=> "max-width:200px;") );
					}

					echo '<a href="' . get_permalink($current_id) . '">'.$img_html.'</a>';
				} else {
				echo  '<div class="no-logo"><a href="' . get_permalink($current_id) . '"><i class="fa-solid fa-utensils"></i></a></div>';
					
				}

				if ($showTitle != FALSE) {
					echo '<h4><a href="' . get_permalink($current_id) . '">' . get_the_title($current_id) . '</a></h4>';
				}

				if ($showOptions != FALSE && get_field("options",$current_id) ) {
					$field = get_field_object('options', $current_id);
					$options = $field['value'];
					// check
					if( $options ): ?>
						<ul>
							<?php foreach( $options as $option ): ?>
							<li><i class="fa-solid fa-check"></i> <?php echo $field['choices'][ $option ];?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif;
				}

				if ($showLocations != FALSE && have_rows('locations', $current_id) ) {
					echo ("<ul>");

					while ( have_rows('locations', $current_id) ) {

					 	the_row(); 
						$location = get_sub_field('location_name', $current_id); 
						if ( $location ) {
							echo '<li>' . $location . '</li>';
						}

					}
					echo ("</ul>");

				}
				
				echo '</div>';

			}

			echo '</div>';
		}	
	}


	/**
	* Create a grid of tiles that display logos of participating events
	*
	* @param array $params An array of optional parameters
	* quantity Number of quote posts to return
	*
	* @return object A post object
	*/

	public function event_detail_list($atts) { 

		$shortcode_args = shortcode_atts(array(
			'showoptions' => FALSE,
			'showlocations' => FALSE,
			'showtitle' => FALSE,
			'linkonly' => FALSE,
			'showcategory' => FALSE,
			'thumbsize' => 'medium', // (thumbnail, medium, large, full or custom size)
		), $atts);


		//var_dump($shortcode_args); echo "<br/>"; var_dump($atts);
		
		$showOptions = $shortcode_args['showoptions'];
		$showLocations = $shortcode_args['showlocations'];
		$showTitle = $shortcode_args['showtitle'];
		$linkOnly = $shortcode_args['linkonly'];
		$showCategory = $shortcode_args['showcategory'];
		$thumbnailSize = $shortcode_args['thumbsize'];
		
		$posts = get_posts(
			array(
			'numberposts' => -1,
			'post_type' => 'event',
			'orderby'   => array(
				'order_clause' => 'ASC',
				'title'=> 'ASC',
				),
			'meta_query' => array(
				'order_clause' => array(
					'key' => 'event_list_order',
					'type' => 'NUMERIC' // unless the field is not a number
					)
				)
			)
		);

		if($posts) {	

			echo '<div class="event-container">';

		
			foreach($posts as $queryPost) {

				$current_id = $queryPost->ID;
			
				echo '<div class="event-tile">';

				$categories = get_the_category($current_id);
				
				$primaryCat = $categories[0]->term_id;

				switch($primaryCat){
					case 10:
						$noPic = "https://rftartafair.com/wp-content/uploads/sites/3/2022/05/pexels-pixabay-209948-1-300x300.jpg";
						break;

					case 11: 
						$noPic = "https://rftartafair.com/wp-content/uploads/sites/3/2022/05/pexels-cottonbro-4430314-300x300.jpg";
						break;

					case 12: 
						$noPic = "https://rftartafair.com/wp-content/uploads/sites/3/2022/05/pexels-suvan-chowdhury-144428-300x300.jpg";
						break;
					
					case 13:
						$noPic = "https://rftartafair.com/wp-content/uploads/sites/3/2022/05/pexels-anna-shvets-3683188-300x300.jpg";
						break;

					default:
						$noPic = "https://rftartafair.com/wp-content/uploads/sites/3/2022/05/rft_artfair_favicon-300x300.png";
						break;
					
				}

				$urlTarget = "";

				if ($linkOnly != FALSE) {

					$url = get_permalink($current_id);									
					
				} elseif ( get_field("event_website",$current_id) ){

					$url = get_field('event_website', $current_id);
					
					$urlTarget = ' target="_blank"';						

				} else {
					$url = "#";
				}
				
				if (get_field("logo",$current_id)) {

					$image = get_field('logo',$current_id);

					if( $image ) {
						$img_html = wp_get_attachment_image( $image, $thumbnailSize, false, array('style'=> "max-width:200px;") );
					}

					echo '<a href="' . $url . '"'.$urlTarget.'>'.$img_html.'</a>';
				} else {
				echo  '<a href="' . $url . '"'.$urlTarget.'><img src="'. $noPic . '" style="max-width:200px;"/></a>';
					
				}

				if ($showTitle != FALSE) {
					echo '<h4><a href="' . $url . '"'.$urlTarget.'>' . get_the_title($current_id) . '</a></h4>';
				}

				if ($showCategory != FALSE && ! empty( $categories ) ) {
					foreach ($categories as $category) {
						//echo '<h5><a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a></h5>';
						echo '<h5>' . esc_html( $category->name ) . '</h5>';
					}
				}

				if ($showOptions != FALSE && get_field("options",$current_id) ) {
					$field = get_field_object('options', $current_id);
					$options = $field['value'];
					// check
					if( $options ): ?>
						<ul>
							<?php foreach( $options as $option ): ?>
							<li><i class="fa-solid fa-check"></i> <?php echo $field['choices'][ $option ];?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif;
				}

				if ($showLocations != FALSE && have_rows('locations', $current_id) ) {
					echo ("<ul>");

					while ( have_rows('locations', $current_id) ) {

					 	the_row(); 
						$location = get_sub_field('location_name', $current_id); 
						if ( $location ) {
							echo '<li>' . $location . '</li>';
						}

					}
					echo ("</ul>");

				}
				
				echo '</div>';

			}

			echo '</div>';
		}	
	}

	/**
	* Create a grid of tiles that display logos of participating venues
	*
	* @param array $params An array of optional parameters
	* quantity Number of quote posts to return
	*
	* @return object A post object
	*/

	public function venue_detail_list($atts) { 

		$shortcode_args = shortcode_atts(array(
		//	'showlocations' => FALSE,
			'showtitle' => FALSE,
			'thumbsize' => 'medium', // (thumbnail, medium, large, full or custom size)
		), $atts);

		//var_dump($shortcode_args); echo "<br/>"; var_dump($atts);
		
		//$showLocations = $shortcode_args['showlocations'];
		$showTitle = $shortcode_args['showtitle'];
		$thumbnailSize = $shortcode_args['thumbsize'];

		$posts = get_posts(
			array(
			'numberposts' => -1,
			'post_type' => 'venue',
			'orderby'   => array(
				'order_clause' => 'ASC',
				'title'=> 'ASC',
				),
			'meta_query' => array(
				'order_clause' => array(
					'key' => 'venue_list_order',
					'type' => 'NUMERIC' // unless the field is not a number
					)
				)
			)
		);
		
		if($posts) {
	
			//echo var_dump($posts);
	
			echo '<div class="venue-container">';
	
		
			foreach($posts as $post) {
	
				$current_id = $post->ID;
				
				echo '<div class="venue-tile">';

				if (get_field("venue_url",$current_id)) {
					$link = '<a href="' . get_field("venue_url",$current_id) . '" target="_blank">';
					$linkClose = '</a>';
				} else {
					$link = '';
					$linkClose = '';
				}
	
				if (get_field("logo",$current_id)) {

					$image = get_field('logo',$current_id);

					if( $image ) {
						$img_html = wp_get_attachment_image( $image, $thumbnailSize, false, array('style'=> "max-width:200px;") );
					}

					echo $link.$img_html.$linkClose;

				} else {

					echo  '<div class="no-logo">'.$link.'<i class="fa-solid fa-location-dot"></i>'.$linkClose.'</div>';
					
				}

				if ($showTitle != FALSE) {
					echo '<h4>'. $link . get_the_title($current_id) . $linkClose. '</a></h4>';
				}
	
				echo '</div><!-- venue-tile -->';
	
			}
	
			echo '</div><!-- venue-container -->';
		}
		
	}

	/**
	* Create a grid of tiles that display logos of participating sponsors
	*
	* @param array $params An array of optional parameters
	* quantity Number of quote posts to return
	*
	* @return object A post object
	*/

	public function sponsor_detail_list($atts) { 

		$shortcode_args = shortcode_atts(array(
				'showtitle' => FALSE,
				'thumbsize' => 'medium', // (thumbnail, medium, large, full or custom size)
			), $atts);

		$showTitle = $shortcode_args['showtitle'];
		$thumbnailSize = $shortcode_args['thumbsize'];

		$posts = get_posts(
			array(
			'numberposts' => -1,
			'post_type' => 'sponsor',
			'orderby'   => array(
				'order_clause' => 'ASC',
				'title'=> 'ASC',
				),
			'meta_query' => array(
				'order_clause' => array(
					'key' => 'sponsor_list_order',
					'type' => 'NUMERIC' // unless the field is not a number
					)
				)
			)
		);
		
		if($posts) {
	
			//echo var_dump($posts);
	
			echo '<div class="sponsor-container">';
	
		
			foreach($posts as $post) {
	
				$current_id = $post->ID;
				
				echo '<div class="sponsor-tile">';
	
				if (get_field("logo",$current_id)) {
					if (get_field("sponsor_url",$current_id)) {
						$link = '<a href="' . get_field("sponsor_url",$current_id) . '" target="_blank">';
						$linkClose = '</a>';
					} else {
						$link = '';
						$linkClose = '';
					}

					$image = get_field('logo',$current_id);

					if( $image ) {
						$img_html = wp_get_attachment_image( $image, $thumbnailSize, false, array('style'=> "max-width:200px;") );
					}

					echo $link.$img_html.$linkClose;

				} else {
					if (get_field("sponsor_url",$current_id)) {
						$link = '<a href="' . get_field("sponsor_url",$current_id) . '" target="_blank">';
						$linkClose = '</a>';
					} else {
						$link = '';
						$linkClose = '';
					}
					echo  '<div class="no-logo">'.$link.'<i class="fa-solid fa-heart"></i>'.$linkClose.'</div>';
					
				}
	
				echo '</div><!-- sponsor-tile -->';
	
			}
	
			echo '</div><!-- sponsor-container -->';
		}
		
	}

	//Pull all locations into GMap
	function emg_events_add_marker_loop() {
		ob_start();

		$args = array(
				'post_type'      => 'restaurant',
				'posts_per_page' => -1,
		);

		$the_query = new WP_Query($args);

		echo "<div class='map-container'><div class='map-wrap'><div class='acf-map'>";

		while ( $the_query->have_posts() ) : $the_query->the_post();

		$locations = get_field('locations');
		
		if( !empty($locations) ) {
			while ( have_rows('locations') ) : the_row(); 

					$restaurant_name = the_title();

					$location_name = get_sub_field('location_name');

					$location = get_sub_field('address');

					$phonestring = get_sub_field('phone');

					$cleanphone = preg_replace('/\D+/', '', $phonestring);

					$loc_str = str_replace(' ', '+', $location['address']);

					$hours = get_sub_field('hours');
		?>
			<div class="marker" data-lat="<?php echo $location['lat']; ?>" data-lng="<?php echo $location['lng']; ?>">
						<h4><a href="<?php the_permalink(); ?>" rel="bookmark"> <?php  echo the_title();  ?><br /><?php  echo esc_html( $location_name);  ?></a></h4>
						<p class="address"><?php echo esc_html( $location['address']); ?><br/>
						<span class="phone"><i class="fa-solid fa-phone"></i> <?php echo esc_html( $phonestring); ?></span></p>
						<p><strong>Hours:</strong></p>
						<?php echo $hours; ?>
			</div>
		<?php
			endwhile;
		}
		endwhile;
		echo '</div></div></div>';
		wp_reset_postdata();
		return ob_get_clean();
	}

	/**
	* Registers all shortcodes at once
	*
	* @return [type] [description]
	*/

	public function register_shortcodes() {
		add_shortcode('restaurant-list',  array( $this, 'restaurant_detail_list') );
		add_shortcode('event-list',  array( $this, 'event_detail_list') );
		add_shortcode('venue-list',  array( $this, 'venue_detail_list') );
		add_shortcode('sponsor-list',  array( $this, 'sponsor_detail_list') );
		add_shortcode('restaurant-map',  array( $this, 'emg_events_add_marker_loop') );
	} // register_shortcodes()

	
	
	

	public function get_event_map () {
		$the_query = new WP_Query( 'post_type=restaurants&posts_per_page=-1' ); 
		if ( $the_query->have_posts() ) {
			echo '<div class="acf-map">';
				while ( $the_query->have_posts() ) { 
					$the_query->the_post();
					$location = get_field('locations');
					echo '<div class="marker" data-lat="'. $location['lat']. '" data-lng="'.$location['lng']. '"></div>';
	
				 }
			echo '</div>';
		}
	}
}
