<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://kimfranch.me/web
 * @since      1.0.0
 *
 * @package    Emg_Events
 * @subpackage Emg_Events/admin/partials
 */
?>

<!-- This file should primarily consist of HTML with a little bit of PHP. -->

<div class="wrap">

    <h2><?php echo esc_html(get_admin_page_title()); ?></h2>

    <form method="post" name="emg-events_options" action="options.php">

	<?php
    	settings_fields($this->plugin_name.'-settings');
    	do_settings_sections($this->plugin_name.'-settings');
		submit_button();
	?>


    </form>
</div>