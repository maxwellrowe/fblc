<?php
/*
	This file is part of tower-child, tower child theme.
*/

function tower_child_enqueue_child_styles() {
	wp_enqueue_style('style-css', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', 'v1.0' );
	wp_enqueue_script( 'custom-js', get_stylesheet_directory_uri() . '/custom.js', 'v1.0' );
}
add_action( 'wp_enqueue_scripts', 'tower_child_enqueue_child_styles' );

/*Write here your own functions */


/* Custom Add Menu Locations Area */
function wpb_custom_new_menu() {
	register_nav_menu('user-panel-menu',__( 'User Panel Menu' ));
	register_nav_menu('gl-panel-menu',__( 'GL Panel Menu' ));
}
add_action( 'init', 'wpb_custom_new_menu' );

// Change Sender Email Address
function wpb_sender_email( $original_email_address ) {
return 'noreply@ferenczylaw.com';
}
// Change Sender Name
function wpb_sender_name( $original_email_from ) {
return 'Ferenczy Benefits Law Center';
}
// Add Filters
add_filter( 'wp_mail_from', 'wpb_sender_email' );
add_filter( 'wp_mail_from_name', 'wpb_sender_name' );



/**
 * Example usage for ld_added_leader_group_access action.
	 NOTE: This one is currently triggering when manually adding a group leader to a group
 */
 /* Requested removal of this action by FBLC 11/2022
add_action(
	'ld_added_leader_group_access',
	function( $user_id, $group_id ) {
		// May add any custom logic using $user_id, $group_id
		$user = new WP_User($user_id);
		$key = get_password_reset_key($user);
		$user_info = get_userdata($user_id);
		$group = get_post($group_id);
		$group_name = $group->post_title;
		$course_name = "";
		$login_url = get_site_url().'/login';
		$create_password_link = network_site_url("wp-login.php?action=rp&key=$key&login=".rawurlencode( $user_info->user_login ), 'login' );
		
		$courses = learndash_get_groups_courses_ids($user_id);
		foreach ($courses as $course_id) {
			$course_name = get_the_title($course_id);
		}
		
		$to = $user_info->user_email;
		
		$tsub = get_field('ld_added_leader_group_access_subject','option');
		$subject = stripslashes($tsub);
		$subject = str_replace( '{course_name}', $course_name, $subject );
		$subject = str_replace( '{group_name}', $group_name, $subject );
		
		$tbody = get_field('ld_added_leader_group_access_body','option');
		$body = stripslashes($tbody);
		$body = str_replace( '{user_first_name}', ucfirst( strtolower( $user_info->first_name ) ), $body );
		$body = str_replace( '{user_last_name}', ucfirst( strtolower( $user_info->last_name ) ), $body );
		$body = str_replace( '{course_name}', $course_name, $body );
		$body = str_replace( '{group_name}', $group_name, $body );
		$body = str_replace( '{login_url}', $login_url, $body );
		$body = str_replace( '{user_email}', $user_info->user_email, $body );
		$body = str_replace( '{create_password_link}', $create_password_link, $body );
		
		$headers = array('Content-Type: text/html; charset=UTF-8');

		wp_mail( $to, $subject, $body, $headers );
	},
	10,
	2
); */



/**
 * Example Course Complate send Email User to Certificate Attached.
 */
add_action(
	'learndash_course_completed',
	function ( $data ) {
		$user_id = $data['user']->ID;
		$course_id = $data['course']->ID;
		$certificate_link = learndash_get_course_certificate_link($course_id, $user_id);
		$group_name = "";
		$user_groups = learndash_get_users_group_ids($data['user']->ID);
		if (!empty($user_groups)){
			foreach ($user_groups as $group_id) {
				$group_name = get_the_title($group_id);
			}
		}
		
		$course_name = $data['course']->post_title;
		$login_url = get_site_url().'/login';
		
		$to = $data['user']->user_email;
		
		$tsub = get_field('learndash_course_completed_subject','option');
		$subject = stripslashes($tsub);
		$subject = str_replace( '{course_name}', $course_name, $subject );
		
		$tbody = get_field('learndash_course_completed_body','option');
		$body = stripslashes($tbody);
		$body = str_replace( '{user_first_name}', ucfirst( strtolower( $data['user']->first_name ) ), $body );
		$body = str_replace( '{user_last_name}', ucfirst( strtolower( $data['user']->last_name ) ), $body );
		$body = str_replace( '{course_name}', $course_name, $body );
		$body = str_replace( '{group_name}', $group_name, $body );
		$body = str_replace( '{login_url}', $login_url, $body );
		$body = str_replace( '{user_email}', $data['user']->user_email, $body );
		$body = str_replace( '{certificate_link}', $certificate_link, $body );
		
		$headers = array('Content-Type: text/html; charset=UTF-8');
		
		wp_mail( $to, $subject, $body, $headers );
   },
	20
);


/**
 * Example admin Create for group leader send Email.
 NOTE: This filters the new user created email and assigned group leader
 */
add_filter( 'wp_new_user_notification_email', 'my_wp_new_user_notification_email', 10, 3 );
function my_wp_new_user_notification_email( $notification, $user, $blogname ) {
	$user_meta = get_userdata($user->id);
	$user_roles = $user_meta->roles;
	
	
	if($user_roles[0] == "group_leader"){
		$key = get_password_reset_key( $user );
		$login_url = get_site_url().'/login';
		$create_password_link = network_site_url("wp-login.php?action=rp&key=$key&login=".rawurlencode( $user->user_login ), 'login' );
		
		$to = $user->user_email;
		
		$tsub = get_field('wp_new_user_notification_email_subject','option');
		$subject = stripslashes($tsub);
		
		$tbody = get_field('wp_new_user_notification_email_body','option');
		$body = stripslashes($tbody);
		$body = str_replace( '{user_first_name}', ucfirst( strtolower( $user->first_name ) ), $body );
		$body = str_replace( '{user_last_name}', ucfirst( strtolower( $user->last_name ) ), $body );
		$body = str_replace( '{login_url}', $login_url, $body );
		$body = str_replace( '{user_email}', $user->user_email, $body );
		$body = str_replace( '{create_password_link}', $create_password_link, $body );
		
		$headers = array('Content-Type: text/html; charset=UTF-8');
		
		wp_mail( $to, $subject, $body, $headers );
		return false;
	} else {
		return $notification;
	}
}


/**
 * Example ldgr_filter_notification_mailer Default WP Only.
 */
add_filter( 'ldgr_filter_notification_mailer', 'my_ldgr_filter_notification_mailer', 10, 3 );
function my_ldgr_filter_notification_mailer($mailer) {
	$mailer = "wp";
	return $mailer;
}


/**
 * Example Follow-Up event_notification Custom Variable Code.
 */
add_action( 'fue_before_variable_replacements', 'fue_register_variable_replacements', 10, 4);
function fue_register_variable_replacements( $var, $email_data, $fue_email, $queue_item ) { 
	$variables = array(
		'event_featured_image'	=> ''
	);

	if ( isset( $email_data['test'] ) && $email_data['test'] ) {
		if ( has_post_thumbnail() ) {
			$variables['event_featured_image'] = '<img src="'.get_the_post_thumbnail_url( $post_id, 'medium').'" />';
		}
	} else {
		$ticket_id = $queue_item->product_id;
		$event_id = get_post_meta( $ticket_id, '_tribe_wooticket_for_event', true );
		if ( has_post_thumbnail() ) {
			$variables['event_featured_image'] = '<img src="'.get_the_post_thumbnail_url( $event_id, 'medium').'" />';
		}
	}

	$var->register( $variables );
}


// The filter callback function course_list ul li remove email code.
function get_course_list_html_callback( $return, $course_list ) {
	$return = "";
	if ( ! empty( $course_list ) ) {
		$count = 0;
		foreach ( $course_list as $course ) {
			if($count > 0){
				$return .= ', ';
			}
			$return .= $course;
			$count++;
		}
	}
	return $return;
}
add_filter('ldgr_course_list_html', 'get_course_list_html_callback', 10, 2 );


/**
 * Example usage for learndash_certificate_html filter.
 */
function learndash_certificate_html_callback( $cert_button_html, $atts, $content ) {
	if ( ! empty( $atts['cert_url'] ) ) {
		if ( 'banner' === $atts['display_as'] ) {
			$cert_button_html = SFWD_LMS::get_template(
				'modules/alert.php',
				array(
					'type'    => 'success ld-alert-certificate',
					'icon'    => 'certificate',
					'message' => 'Congratulations on completing '.lcfirst(get_the_title()),
					'button'  => array(
						'url'    => $atts['cert_url'],
						'icon'   => 'download',
						'label'  => __( 'Download Certificate', 'learndash' ),
						'target' => '_new',
					),
				),
				false
			);
		}
		return $cert_button_html;
	}
}
add_filter('learndash_certificate_html', 'learndash_certificate_html_callback', 10, 3 );


// Certificate Shortcode for Company Custom Field
add_shortcode('fblc_user_company', function( $atts = array(), $content = '') {
	$user_id = get_current_user_id();
	$user_company = get_user_meta($user_id, 'company', true);
	if(!empty($user_company)) {
		$content = $user_company;
		return $content;
	} else {
		$content = '';
		return $content;
	}
}, 30, 2);

// Certificate Shortcode to get group name
add_shortcode('fblc_user_group', function( $atts = array(), $content = '') {
	$user_id = get_current_user_id();
	$user_groups = learndash_get_users_group_ids( $user_id );
	$content = get_the_title($user_groups[0]);
	return $content;
}, 30, 2);

// Follow Up Email Variable for Online Event Details
add_action( 'fue_before_variable_replacements', 'fue_register_variable_replacement_online_details', 10, 4);

function fue_register_variable_replacement_online_details( $var, $email_data, $fue_email, $queue_item ) {
	$ticket_id      = $queue_item->product_id;
	$event_id   = get_post_meta( $ticket_id, '_tribe_wooticket_for_event', true );
	
	$theEventAccessDetails = get_field( "online_event_access_details", $event_id );
	
	if($theEventAccessDetails) {
		$variables['online_event_details'] = $theEventAccessDetails;
	} else {
		$variables['online_event_details'] = '';
	} 
	$var->register( $variables );
}


// Add options page for LMS
if( function_exists('acf_add_options_page') ) {
	acf_add_options_page(array(
		'page_title'    => 'LMS Options',
		'menu_title'    => 'LMS Options',
		'menu_slug'     => 'lms-options',
	));	
}

// Add Disclaimer to Lesson Page
add_action(
	'learndash-lesson-after',
	function( $post_id, $course_id, $user_id ) {
		// May add any custom logic using $post_id, $course_id, $user_id
			$disclaimer = get_field('disclaimer','option');
		echo '<hr />';
		echo $disclaimer;
	},
	10,
	3
);

// Disclaimer to Course
add_action(
	'learndash-course-after',
	function( $post_id, $course_id, $user_id ) {
		// May add any custom logic using $post_id, $course_id, $user_id
 
		$disclaimer = get_field('disclaimer','option');
		echo '<hr />';
		echo $disclaimer;
	},
	10,
	3
);

// Disclaimer to Quiz
add_action(
	'learndash-quiz-after',
	function( $quiz_id, $course_id, $user_id ) {
		// May add any custom logic using $quiz_id, $course_id, $user_id
 
		$disclaimer = get_field('disclaimer','option');
		echo '<hr />';
		echo $disclaimer;
	},
	10,
	3
);

// Filter for WISDM Registration success enrolled
add_filter( 'wdm_group_enrollment_success_message', 'fblc_group_enrollment_success_message', 10, 3 );
function fblc_group_enrollment_success_message($val) {
	$val = $val . ' ';
	return $val;
}

//Redirect WooCommerce Shop URL
add_filter( 'woocommerce_return_to_shop_redirect', 'fblc_woocommerce_shop_url' );
function fblc_woocommerce_shop_url(){
	return site_url() . '/events/';
}

// Woocommerce change continue shopping link
add_filter( 'woocommerce_continue_shopping_redirect', 'fblc_change_continue_shopping' );
function fblc_change_continue_shopping() {
   return wc_get_page_permalink( 'shop' ); // Change link
}

// Add Image Size for ticket email header
add_image_size( 'ticket_email_header', 580, 9999, false );

// Disable default registration page for WP
add_action('init', function() {
    if (isset($_GET['action']) && $_GET['action'] === 'register') {
        wp_redirect(home_url());
        exit;
    }
});