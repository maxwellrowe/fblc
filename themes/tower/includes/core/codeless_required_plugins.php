<?php
/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @see http://tgmpluginactivation.com/configuration/ for detailed documentation.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1 for parent theme Codeless for publication on ThemeForest
 * @author     Thomas Griffin, Gary Jones, Juliette Reinders Folmer
 * @copyright  Copyright (c) 2011, Thomas Griffin
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/TGMPA/TGM-Plugin-Activation
 */

/**
 * Include the TGM_Plugin_Activation class.
 *
 * Depending on your implementation, you may want to change the include call:
 *
 * Parent Theme:
 * require_once get_template_directory() . '/path/to/class-tgm-plugin-activation.php';
 *
 * Child Theme:
 * require_once get_stylesheet_directory() . '/path/to/class-tgm-plugin-activation.php';
 *
 * Plugin:
 * require_once dirname( __FILE__ ) . '/path/to/class-tgm-plugin-activation.php';
 */
require_once get_template_directory(). '/plugins/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'codeless_register_required_plugins' );

/**
 * Register the required plugins for this theme.
 *
 * In this example, we register five plugins:
 * - one included with the TGMPA library
 * - two from an external source, one from an arbitrary source, one from a GitHub repository
 * - two from the .org repo, where one demonstrates the use of the `is_callable` argument
 *
 * The variables passed to the `tgmpa()` function should be:
 * - an array of plugin arrays;
 * - optionally a configuration array.
 * If you are not changing anything in the configuration array, you can remove the array and remove the
 * variable from the function call: `tgmpa( $plugins );`.
 * In that case, the TGMPA default settings will be used.
 *
 * This function is hooked into `tgmpa_register`, which is fired on the WP `init` action on priority 10.
 */
function codeless_register_required_plugins() {
  /*
   * Array of plugin arrays. Required keys are name and slug.
   * If the source is NOT from the .org repo, then source is also required.
   */
  $plugins = array(


    array(
      'name'            => 'LayerSlider WP', // The plugin name
      'slug'            => 'LayerSlider', // The plugin slug (typically the folder name)
      'source'          => 'https://codeless.co/tower/repository/layersliderwp.zip', // The plugin source
      'required'        => false, // If false, the plugin is only 'recommended' instead of required
      'version'         => '7.7.11', // E.g. 1.0.0. If set, the active plugin must be this version or higher, otherwise a notice is presented
      'external_url'      => '', // If set, overrides default API URL and points to an external URL
    ),

    array(

      'name'    => 'Redux Framework',
      'slug'    => 'redux-framework',
      'required'  => true,

    ),

    array(

      'name' => 'Codeless Framework',
      'slug' => 'codeless-framework',
      'source' => 'http://newdemos.codeless.co/tower/codeless-framework.zip',
      

    ),

    array(

      'name' => 'Envato Market',
      'slug' => 'envato-market',
      'source' => 'https://codeless.co/tower/repository/envato-market.zip',
      'required' => true,
      'version' => '2.0.1',
      'external_url' => '',

    ),
    
    array(

      'name'            => 'Revolution Slider', // The plugin name
      'slug'            => 'revslider', // The plugin slug (typically the folder name)
      'source'          => 'http://newdemos.codeless.co/tower/revslider.zip', // The plugin source
     
    ), 

    // This is an example of how to include a plugin from the WordPress Plugin Repository
    array(

      'name'    => 'WP Retina 2x',
      'slug'    => 'wp-retina-2x',
      'required'  => false,

    ),
    


    array(

      'name'      => 'WPBakery Visual Composer', // The plugin name
      'slug'      => 'js_composer', // The plugin slug (typically the folder name)
      'source'      => 'http://newdemos.codeless.co/tower/js_composer.zip', // The plugin source
      'required'      => true, // If false, the plugin is only 'recommended' instead of required
      'version'     => '7.6', // E.g. 1.0.0. If set, the active plugin must be this version or higher, otherwise a notice is presented
      'force_activation'    => false, // If true, plugin is activated upon theme activation and cannot be deactivated until theme switch
      'force_deactivation'  => false, // If true, plugin is deactivated upon theme switch, useful for theme-specific plugins
      'external_url'    => '', // If set, overrides default API URL and points to an external URL
      
    ),

    array(
      'name'      => 'MailChimp for WordPress',
      'slug'       => 'mailchimp-for-wp',
      'required'  => false
    )

  );

  /*
   * Array of configuration settings. Amend each line as needed.
   *
   * TGMPA will start providing localized text strings soon. If you already have translations of our standard
   * strings available, please help us make TGMPA even better by giving us access to these translations or by
   * sending in a pull-request with .po file(s) with the translations.
   *
   * Only uncomment the strings in the config array if you want to customize the strings.
   */
  $config = array(
    'id'           => 'tower',                 // Unique ID for hashing notices for multiple instances of TGMPA.
    'default_path' => '',                      // Default absolute path to bundled plugins.
    'menu'         => 'tgmpa-install-plugins', // Menu slug.
    'has_notices'  => true,                    // Show admin notices or not.
    'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
    'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
    'is_automatic' => false,                   // Automatically activate plugins after installation or not.
    'message'      => '',                      // Message to output right before the plugins table.

    /*
    'strings'      => array(
      'page_title'                      => esc_html__( 'Install Required Plugins', 'tower' ),
      'menu_title'                      => esc_html__( 'Install Plugins', 'tower' ),
      /* translators: %s: plugin name. * /
      'installing'                      => esc_html__( 'Installing Plugin: %s', 'tower' ),
      /* translators: %s: plugin name. * /
      'updating'                        => esc_html__( 'Updating Plugin: %s', 'tower' ),
      'oops'                            => esc_html__( 'Something went wrong with the plugin API.', 'tower' ),
      'notice_can_install_required'     => _n_noop(
        /* translators: 1: plugin name(s). * /
        'This theme requires the following plugin: %1$s.',
        'This theme requires the following plugins: %1$s.',
        'tower'
      ),
      'notice_can_install_recommended'  => _n_noop(
        /* translators: 1: plugin name(s). * /
        'This theme recommends the following plugin: %1$s.',
        'This theme recommends the following plugins: %1$s.',
        'tower'
      ),
      'notice_ask_to_update'            => _n_noop(
        /* translators: 1: plugin name(s). * /
        'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.',
        'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.',
        'tower'
      ),
      'notice_ask_to_update_maybe'      => _n_noop(
        /* translators: 1: plugin name(s). * /
        'There is an update available for: %1$s.',
        'There are updates available for the following plugins: %1$s.',
        'tower'
      ),
      'notice_can_activate_required'    => _n_noop(
        /* translators: 1: plugin name(s). * /
        'The following required plugin is currently inactive: %1$s.',
        'The following required plugins are currently inactive: %1$s.',
        'tower'
      ),
      'notice_can_activate_recommended' => _n_noop(
        /* translators: 1: plugin name(s). * /
        'The following recommended plugin is currently inactive: %1$s.',
        'The following recommended plugins are currently inactive: %1$s.',
        'tower'
      ),
      'install_link'                    => _n_noop(
        'Begin installing plugin',
        'Begin installing plugins',
        'tower'
      ),
      'update_link'             => _n_noop(
        'Begin updating plugin',
        'Begin updating plugins',
        'tower'
      ),
      'activate_link'                   => _n_noop(
        'Begin activating plugin',
        'Begin activating plugins',
        'tower'
      ),
      'return'                          => esc_html__( 'Return to Required Plugins Installer', 'tower' ),
      'plugin_activated'                => esc_html__( 'Plugin activated successfully.', 'tower' ),
      'activated_successfully'          => esc_html__( 'The following plugin was activated successfully:', 'tower' ),
      /* translators: 1: plugin name. * /
      'plugin_already_active'           => esc_html__( 'No action taken. Plugin %1$s was already active.', 'tower' ),
      /* translators: 1: plugin name. * /
      'plugin_needs_higher_version'     => esc_html__( 'Plugin not activated. A higher version of %s is needed for this theme. Please update the plugin.', 'tower' ),
      /* translators: 1: dashboard link. * /
      'complete'                        => esc_html__( 'All plugins installed and activated successfully. %1$s', 'tower' ),
      'dismiss'                         => esc_html__( 'Dismiss this notice', 'tower' ),
      'notice_cannot_install_activate'  => esc_html__( 'There are one or more required or recommended plugins to install, update or activate.', 'tower' ),
      'contact_admin'                   => esc_html__( 'Please contact the administrator of this site for help.', 'tower' ),

      'nag_type'                        => '', // Determines admin notice type - can only be one of the typical WP notice classes, such as 'updated', 'update-nag', 'notice-warning', 'notice-info' or 'error'. Some of which may not work as expected in older WP versions.
    ),
    */
  );

  tgmpa( $plugins, $config );
}

?>