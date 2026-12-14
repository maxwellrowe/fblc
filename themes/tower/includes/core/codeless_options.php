<?php
/**
  ReduxFramework Sample Config File
  For full documentation, please visit: https://github.com/ReduxFramework/ReduxFramework/wiki
 * */

if ( ! class_exists( 'Redux' ) ) {
        return;
    }


    // This is your option name where all the Redux data is stored.
    $opt_name = "cl_redata";

    // This line is only for altering the demo. Can be easily removed.
    $opt_name = apply_filters( 'redux_demo/opt_name', $opt_name );


    /**
     * ---> SET ARGUMENTS
     * All the possible arguments for Redux.
     * For full documentation on arguments, please refer to: https://github.com/ReduxFramework/ReduxFramework/wiki/Arguments
     * */

    $theme = wp_get_theme(); // For use with some settings. Not necessary.

    $args = array(
                // TYPICAL -> Change these values as you need/desire
                'opt_name' => 'cl_redata', // This is where your data is stored in the database and also becomes your global variable name.
                'display_name' => $theme->get('Name'), // Name that appears at the top of your panel
                'display_version' => $theme->get('Version'), // Version that appears at the top of your panel
                'menu_type' => 'menu', //Specify if the admin menu should appear or not. Options: menu or submenu (Under appearance only)
                'allow_sub_menu' => true, // Show the sections below the admin menu item or not
                'menu_title' => esc_html__('Tower', 'tower'),
                'page_title' => esc_html__('Tower', 'tower'),
                'disable_tracking' => 'true',
                // You will need to generate a Google API key to use this feature.
                // Please visit: https://developers.google.com/fonts/docs/developer_api#Auth
                'async_typography'  => false,      
                'google_api_key' => 'AIzaSyDNS4R2BxpPspB31mZPnGvelSPSXvggI4I', // Must be defined to add google fonts to the typography module
                //'admin_bar' => false, // Show the panel pages on the admin bar
                'global_variable' => '', // Set a different name for your global variable other than the opt_name
                'dev_mode' => false, // Show the time the page took to load, etc
                'customizer' => true, // Enable basic customizer support
                // OPTIONAL -> Give you extra features
                'page_priority' => null, // Order where the menu appears in the admin area. If there is any conflict, something will not show. Warning.
                'page_parent' => 'themes.php', // For a full list of options, visit: http://codex.wordpress.org/Function_Reference/add_submenu_page#Parameters
                'page_permissions' => 'manage_options', // Permissions needed to access the options panel.
                'menu_icon' => '', // Specify a custom URL to an icon
                'last_tab' => '', // Force your panel to always open to a specific tab (by id)
                'page_icon' => 'icon-themes', // Icon displayed in the admin panel next to your menu_title
                'page_slug' => '_options', // Page slug used to denote the panel
                'save_defaults' => true, // On load save the defaults to DB before user clicks save or not
                'default_show' => false, // If true, shows the default value next to each field that is not the default value.
                'default_mark' => '', // What to print by the field's title if the value shown is default. Suggested: *
                // CAREFUL -> These options are for advanced use only
                'transient_time' => 60 * MINUTE_IN_SECONDS,
                'output' => true, // Global shut-off for dynamic CSS output by the framework. Will also disable google fonts output
                'output_tag' => true, // Allows dynamic CSS to be generated for customizer and google fonts, but stops the dynamic CSS from going to the head
                //'domain'              => 'redux-framework', // Translation domain key. Don't change this unless you want to retranslate all of Redux.
                //'footer_credit'       => '', // Disable the footer credit of Redux. Please leave if you can help it.
                // FUTURE -> Not in use yet, but reserved or partially implemented. Use at your own risk.
                'database' => '', // possible: options, theme_mods, theme_mods_expanded, transient. Not fully functional, warning!
                'show_import_export' => false, // REMOVE
                'system_info' => false, // REMOVE
                'help_tabs' => array(),
                'help_sidebar' => '', // esc_html__( '', $this->args['domain'] );        
                'hints' => array(
                    'icon'          => 'icon-question-sign',
                    'icon_position' => 'right',
                    'icon_color'    => 'lightgray',
                    'icon_size'     => 'normal',
                    'tip_style'     => array(
                        'color'         => 'light',
                        'shadow'        => true,
                        'rounded'       => false,
                        'style'         => '',
                    ),
                    'tip_position'  => array(
                        'my' => 'top left',
                        'at' => 'bottom right',
                    ),
                    'tip_effect'    => array(
                        'show'          => array(
                            'effect'        => 'slide',
                            'duration'      => '500',
                            'event'         => 'mouseover',
                        ),
                        'hide'      => array(
                            'effect'    => 'slide',
                            'duration'  => '500',
                            'event'     => 'click mouseleave',
                        ),
                    ),
                )
    
            );


            // SOCIAL ICONS -> Setup custom links in the footer for quick links in your panel footer icons.     
            $args['share_icons'][] = array(
                'url' => 'https://github.com/ReduxFramework/ReduxFramework',
                'title' => 'Visit us on GitHub',
                'icon' => 'el-icon-github'
                    // 'img' => '', // You can use icon OR img. IMG needs to be a full URL.
            );
            $args['share_icons'][] = array(
                'url' => 'https://www.facebook.com/pages/Redux-Framework/243141545850368',
                'title' => 'Like us on Facebook',
                'icon' => 'el-icon-facebook'
            );
            $args['share_icons'][] = array(
                'url' => 'http://twitter.com/reduxframework',
                'title' => 'Follow us on Twitter',
                'icon' => 'el-icon-twitter'
            );
            $args['share_icons'][] = array(
                'url' => 'http://www.linkedin.com/company/redux-framework',
                'title' => 'Find us on LinkedIn',
                'icon' => 'el-icon-linkedin'
            );



            // Panel Intro text -> before the form
            if (!isset($args['global_variable']) || $args['global_variable'] !== false) {
                if (!empty($args['global_variable'])) {
                    $v = $args['global_variable'];
                } else {
                    $v = str_replace("-", "_", $args['opt_name']);
                }
                $args['intro_text'] = sprintf('<p>'.esc_html__('Codeless has been quietly but consistently building a powerhouse portfolio of web site design and marketing success.', 'tower').' </p>', $v);
            } else {
                $args['intro_text'] = '<p>'.esc_html__('Codeless has been quietly but consistently building a powerhouse portfolio of web site design and marketing success. ', 'tower').'</p>';
            }

            // Add content after the form.
            $args['footer_text'] = esc_html__('', 'tower');


            Redux::setArgs( $opt_name, $args );




            Redux::setSection( $opt_name, array(
                'title' => esc_html__('General Options', 'tower'),
                'desc' => esc_html__('In this section you can customize basic options like logo, responsive etc...', 'tower'),
                'icon' => 'el-icon-cogs',
                // 'submenu' => false, // Setting submenu to false on a given section will hide it from the WordPress sidebar menu!
                'fields' => array(
                    
                    array(
                        'id' => 'responsive_bool',
                        'type' => 'switch',
                        'title' => esc_html__('Responsive Layout', 'tower'),
                        'subtitle' => esc_html__('Switch on to active responsive layout', 'tower'),
                        "default" => 1,
                    ),

                    array(
                        'id' => 'logo',
                        'type' => 'media',
                        'title' => esc_html__('Upload Logo', 'tower'),
                        'desc' => esc_html__('Upload here the logo that is placed in top of the page ', 'tower'),
                        'subtitle' => esc_html__('Upload any media using the WordPress native uploader', 'tower'),
                        'default' => array('url' => get_template_directory_uri().'/img/logo.png'),
                    ),

                    array(
                        'id' => 'logo_light',
                        'type' => 'media',
                        'title' => esc_html__('Upload Logo Light', 'tower'),
                        'desc' => esc_html__('Upload here the logo that is placed in top of the page (Light Version) ', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        'default' => array('url' => get_template_directory_uri().'/img/logo_light.png'),
                    ),

                    array(
                        'id' => 'logo_height',
                        'type' => 'dimensions', 
                        'output' => array('#logo img'),
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        'width' => false,
                        'title' => esc_html__('Logo Height', 'tower'),
                        'subtitle' => esc_html__('units: px', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'default' => array('height' => 37)
                    ),



                    array(
                        'id' => 'nicescroll',
                        'type' => 'switch',
                        'title' => esc_html__('Smooth Scroll', 'tower'),
                        'subtitle' => esc_html__('Switch on to active smooth scrolling', 'tower'),
                        "default" => 0,
                    ),

                    array(
                        'id' => 'codeless_page_transition',
                        'type' => 'switch',
                        'title' => esc_html__('Page Transition', 'tower'),
                        'subtitle' => esc_html__('Switch on to active smooth page transition', 'tower'),
                        "default" => 0,
                    ),

                    array(
                        'id' => 'page_transition_in',
                        'type' => 'select',
                        'title' => esc_html__('Page Transition In Effect', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        'required' => array('codeless_page_transition', 'equals', '1'),
                        'options' => array('fade-in' => 'fade-in',
                                           'fade-in-up-sm' => 'fade-in-up-sm',
                                           'fade-in-up' => 'fade-in-up',
                                           'fade-in-up-lg' => 'fade-in-up-lg',
                                           'fade-in-down-sm' => 'fade-in-down-sm',
                                           'fade-in-down-lg' => 'fade-in-down-lg',
                                           'fade-in-down' => 'fade-in-down',
                                           'fade-in-left-sm' => 'fade-in-left-sm',
                                           'fade-in-left' => 'fade-in-left',
                                           'fade-in-left-lg' => 'fade-in-left-lg',
                                           'fade-in-right-sm' => 'fade-in-right-sm',
                                           'fade-in-right' => 'fade-in-right',
                                           'fade-in-right-lg' => 'fade-in-right-lg',), //Must provide key => value pairs for select options
                        'default' => 'fade-in'
                    ), 

                    array(
                        'id' => 'page_transition_in_duration',
                        'type' => 'text',
                        'title' => esc_html__('Page Transition In Duration', 'tower'),
                        'required' => array('codeless_page_transition', 'equals', '1'),
                        'default' => '1000'
                    ),

                    array(
                        'id' => 'page_transition_out',
                        'type' => 'select',
                        'title' => esc_html__('Page Transition In Effect', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        'required' => array('codeless_page_transition', 'equals', '1'),
                        'options' => array('fade-out' => 'fade-out',
                                           'fade-out-up-sm' => 'fade-out-up-sm',
                                           'fade-out-up' => 'fade-out-up',
                                           'fade-out-up-lg' => 'fade-out-up-lg',
                                           'fade-out-down-sm' => 'fade-out-down-sm',
                                           'fade-out-down-lg' => 'fade-out-down-lg',
                                           'fade-out-down' => 'fade-out-down',
                                           'fade-out-left-sm' => 'fade-out-left-sm',
                                           'fade-out-left' => 'fade-out-left',
                                           'fade-out-left-lg' => 'fade-out-left-lg',
                                           'fade-out-right-sm' => 'fade-out-right-sm',
                                           'fade-out-right' => 'fade-out-right',
                                           'fade-out-right-lg' => 'fade-out-right-lg',), //Must provide key => value pairs for select options
                        'default' => 'fade-out'
                    ), 

                    array(
                        'id' => 'page_transition_out_duration',
                        'type' => 'text',
                        'title' => esc_html__('Page Transition OUT Duration', 'tower'),
                        'required' => array('codeless_page_transition', 'equals', '1'),
                        'default' => '1000'
                    ),



                    array(
                        'id' => 'section-special-pages-start',
                        'type' => 'section',
                        'title' => esc_html__('Select Special Pages', 'tower'),
                        'indent' => true // Indent all options below until the next 'section' option is set.
                    ),


                    array(
                        'id' => 'frontpage',
                        'type' => 'select',
                        'data' => 'pages',
                        'default' => '0',
                        'title' => esc_html__('Select Frontpage', 'tower'),
                        'subtitle' => esc_html__('Frontpage is the page that you want to show in the home', 'tower'),
                        'desc' => esc_html__('Select one of the created pages to use it as frontpage', 'tower'),
                    ),


                    array(
                        'id' => 'blogpage',
                        'type' => 'select',
                        'data' => 'pages',
                        'default' => '0',
                        'title' => esc_html__('Select Blog Page', 'tower'),
                        'subtitle' => esc_html__('Blogpage is the page that you want to show the blog posts', 'tower'),
                        'desc' => esc_html__('Select one of the created pages to use as blog', 'tower'),
                    ),

                    array(
                        'id' => 'comingsoon_page',
                        'type' => 'select',
                        'data' => 'pages',
                        'default' => '0',
                        'title' => esc_html__('Select Coming Soon Page', 'tower'),
                        'subtitle' => esc_html__('Select one page that you want to use as comingsoon or maintenance page', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                    ),

                    array(
                        'id' => 'section-special-pages-end',
                        'type' => 'section',
                        'indent' => false // Indent all options below until the next 'section' option is set.
                    ),

                    array(
                        'id' => '404_error_message',
                        'type' => 'editor',
                        'title' => esc_html__('404 error message', 'tower'),
                        'subtitle' => esc_html__('Text to be placed in 404 page', 'tower'),
                        'default' => 'Sorry but the page you are looking for has not been found. Try checking the URL for errors, then bit the refresh button on your browser',
                    ),

                    array(
                        'id' => 'section-code-start',
                        'type' => 'section',
                        'title' => esc_html__('Tracking Code / Custom CSS / Custom JS', 'tower'),
                        'indent' => true // Indent all options below until the next 'section' option is set.
                    ),


                    array(
                        'id' => 'tracking_code',
                        'type' => 'textarea',
                        'title' => esc_html__('Tracking Code', 'tower'),
                        'subtitle' => esc_html__('Paste your JS code here', 'tower'),
                        'desc' => 'Paste your Google Analytics or other tracking code here. This will be added into the header.',
                        'default' => ""
                    ),

                    array(
                        'id' => 'custom_css',
                        'type' => 'ace_editor',
                        'title' => esc_html__('Custom CSS Code', 'tower'),
                        'subtitle' => esc_html__('Paste your CSS code here.', 'tower'),
                        'mode' => 'css',
                        'theme' => 'monokai',
                        'desc' => 'Add custom css code to theme.',
                        'default' => "/*#header{\nmargin: 0 auto;\n}*/"
                    ),
                    array(
                        'id' => 'custom_js',
                        'type' => 'ace_editor',
                        'title' => esc_html__('Custom JS Code', 'tower'),
                        'subtitle' => esc_html__('Paste your JS code here.', 'tower'),
                        'mode' => 'javascript',
                        'theme' => 'chrome',
                        'desc' => '.',
                        'default' => ""
                    ),

                    array(
                        'id' => 'section-code-end',
                        'type' => 'section',
                        'indent' => false // Indent all options below until the next 'section' option is set.
                    ),

                ),
            ));

            

            Redux::setSection( $opt_name, array(
                'type' => 'divide',
            ));



            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-website',
                'title' => esc_html__('Header Options', 'tower'),
                'fields' => array(
                    
                    array(
                        'id' => 'section-header-opts-start',
                        'type' => 'section',
                        'title' => esc_html__('General', 'tower'),
                        'indent' => true // Indent all options below until the next 'section' option is set.
                    ),


                    /*array(
                        'id' => 'header_presets',
                        'type' => 'image_select',
                        'title' => esc_html__('Header Predefined Styles', 'tower'),
                        'presets'  => true,
                        'subtitle' => esc_html__('Select one of our predefined header styles and some options will change', 'tower'),
                        'options' => array(
                            'h1' => array(
                                'alt' => 'Header 1', 
                                'img' => '',
                                'presets' => array(
                                    
                                    'header_style' => 'header_4'
                                )

                            ),
                            'h2' => array(
                                'alt' => 'Header 2', 
                                'img' => 'http://localhost/test/wp-content/themes//images/patterns/header1.jpg',
                                'presets' => array(
                                    
                                    'header_style' => 'header_6'
                                )

                            )  
                        ),
                        'default' => 'header_1'
                    ),*/

                    array(
                        'id' => 'header_style',
                        'type' => 'select',
                        'title' => esc_html__('Header Style', 'tower'),
                        'subtitle' => esc_html__('Select the style for the header', 'tower'),
                        'options' => array('header_1' => 'Simple style', 'header_2' => 'With border top', 'header_3' => 'Modern Style', 'header_4' => 'Menu Item with BG', 'header_5' => 'Fullscreen Overlay', 'header_6' => 'Below the logo navigation with bg', 'header_7' => 'Left / Right Side Header', 'header_8' => 'Menu Item with border bottom', 'header_9' => 'Menu link underline', 'header_10' => 'Centered Logo and Navigation', 'header_11' => 'Logo in center and 2 navigations in sides', 'header_12' => 'Navigation with border separators, below logo'), //Must provide key => value pairs for select options
                        'default' => 'header_1'
                    ), 

                    array(
                        'id' => 'header_transparency',
                        'type' => 'switch',
                        'title' => esc_html__('Make Transparency Header', 'tower'),
                        'subtitle' => 'If you active this option the header should be shown on top of the slider',
                        'default' => false,
                    ),

                    array(
                        'id' => 'header_overlay_color',
                        'type' => 'color_rgba',
                        'output' => array('.overlay_menu'),
                        'title' => esc_html__('Menu Overlay Fullscreen BG Color', 'tower'),
                        'mode' => 'background-color', 
                        'default'  => array(
                            'color' => '#000000', 
                            'alpha' => '0.95'
                        ),
                        'required' => array('header_style', 'equals', 'header_5'),
                        'validate' => 'colorrgba',
                    ),

                    array(
                        'id' => 'header_navigation',
                        'type' => 'color_rgba',
                        'output' => array('.header_6 #navigation'),
                        'title' => esc_html__('Header 6 Navigation BG Color', 'tower'),
                        'mode' => 'background-color',  
                        'default'  => array(
                            'color' => '#000000', 
                            'alpha' => '1.00'
                        ),
                        'required' => array('header_style', 'equals', 'header_6'),
                        'validate' => 'colorrgba',
                    ),

                    array(
                        'id' => 'header_6_nav_height',
                        'type' => 'dimensions',
                        'output' => array('.header_6 #navigation'), 
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        'width' => false,
                        'title' => esc_html__('Header 6 Navigation Height', 'tower'),
                        'required' => array('header_style', 'equals', 'header_6'),
                        'subtitle' => esc_html__('units: px', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'default' => array('height' => 45)
                    ),

                    array(
                        'id' => 'header_6_transparent',
                        'type' => 'switch',
                        'title' => esc_html__('Make transparent this header', 'tower'),
                        'subtitle' => esc_html__('Switch On to enable transparency', 'tower'),
                        'default' => 0,
                        'required' => array('header_style', 'equals', 'header_6'),
                    ),



                    array(
                        'id' => 'header_7_width',
                        'type' => 'dimensions',
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        'width' => true,
                        'height' => false,
                        'title' => esc_html__('Header 7 Side Menu Width', 'tower'),
                        'required' => array('header_style', 'equals', 'header_7'),
                        'subtitle' => esc_html__('units: px', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'default' => array('width' => 280)
                    ),

                    array(
                        'id' => 'header_7_padding',
                        'type' => 'spacing',
                        'mode' => 'padding', // absolute, padding, margin, defaults to padding
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        //'display_units' => 'false', // Set to false to hide the units if the units are specified
                        'title' => esc_html__('Header 7 Side Menu Inner Padding', 'tower'),
                        'subtitle' => esc_html__('Adjust side menu padding ', 'tower'),
                        'required' => array('header_style', 'equals', 'header_7'),
                        'desc' => esc_html__('Unit: px', 'tower'),
                        'default' => array('padding-left' => '20px', 'padding-right' => "20px", 'padding-top' => "20px", 'padding-bottom' => "20px")
                    ),
                    
                    array( 
                        'id' => 'header_7_margin',
                        'type' => 'spacing',
                        'mode' => 'margin', // absolute, padding, margin, defaults to padding
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        'bottom' => false,
                        'left' => false,
                        'right' => false,
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        //'display_units' => 'false', // Set to false to hide the units if the units are specified
                        'title' => esc_html__('Header 7 Side Menu Inner Margin beetwen logo/menu/widgets', 'tower'),
                        'subtitle' => esc_html__('Adjust margin beetween side menu elements logog/menu/widgets ', 'tower'),
                        'required' => array('header_style', 'equals', 'header_7'),
                        'desc' => esc_html__('Unit: px', 'tower'),
                        'default' => array('margin-top' => '40px')
                    ),

                    array(
                        'title'     => esc_html__( 'Header 7 Side Menu Position', 'tower' ),
                        'desc'      => esc_html__( 'Select the fixed position for the side navigation', 'tower' ),
                        'id'        => 'header_7_position',
                        'type'      => 'image_select',
                        'required' => array('header_style', 'equals', 'header_7'),
                        'customizer'=> array(),
                        'default' => 'left',
                        'options'   => array(
                            'left' => ReduxFramework::$_url . 'assets/img/2cl.png',
                            'right'  => ReduxFramework::$_url . 'assets/img/2cr.png'
                        )
                    ),


                    array(
                        'id' => 'header_7_border', 
                        'type' => 'switch',
                        'title' => esc_html__('Add border to side header style', 'tower'),
                        'subtitle' => esc_html__('Border for side left/right header style', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'required' => array('header_style', 'equals', 'header_7'),
                        'default' => 0// 1 = on | 0 = off
                    ),

                    array(
                        'id' => 'header_7_border_top', 
                        'type' => 'switch',
                        'title' => esc_html__('Add colored border in top of Header', 'tower'),
                        'subtitle' => esc_html__('Border with theme color in top of Left/Right header', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'required' => array('header_style', 'equals', 'header_7'),
                        'default' => 0// 1 = on | 0 = off
                    ),


                    array(
                        'id' => 'header_10_border', 
                        'type' => 'switch',
                        'title' => esc_html__('Border Top & bottom for navigation', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'required' => array('header_style', 'equals', 'header_10'),
                        'default' => 1// 1 = on | 0 = off
                    ),
                    



                    array(
                        'id' => 'header_height',
                        'type' => 'dimensions',
                        'output' => array('header#header .row-fluid .span12', '.header_wrapper'),
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        'width' => false,
                        'title' => esc_html__('Header Height', 'tower'),
                        'subtitle' => esc_html__('units: px', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'default' => array('height' => 100)
                    ),
                    
                    
                    array(
                        'id' => 'header_background',
                        'type' => 'color_rgba', 
                        'mode' => 'background-color',
                        'transparent' => true,
                        'validate' => 'colorrgba',
                        'output' => array('.header_1 header#header, .header_2 header#header, .header_3.header_wrapper header > .container,  .header_4 header#header,  .header_5 header#header, .header_6 header#header, .header_6 .full_nav_menu, .header_7.header_wrapper, .header_8.header_wrapper, .header_9.header_wrapper, .header_10.header_wrapper, .header_10 .full_nav_menu, .header_11.header_wrapper, .header_12.header_wrapper'),
                        'title' => esc_html__('Background', 'tower'),
                        'subtitle' => esc_html__('Header background with image, color, etc.', 'tower'),
                        'default' => array(
                            'color' => '#fff',
                            'alpha' => '0.0'
                        ),
                    ),

                    array(
                        'id' => 'show_search', 
                        'type' => 'checkbox',
                        'title' => esc_html__('Show Search', 'tower'),
                        'subtitle' => esc_html__('Show search in the right of header', 'tower'),
                        'desc' => esc_html__('Check this if you want the search field in the right part of the header', 'tower'),
                        'default' => '1'// 1 = on | 0 = off
                    ),

                    array(
                        'id' => 'header_container_full', 
                        'type' => 'checkbox',
                        'title' => esc_html__('Remove container from header', 'tower'),
                        'subtitle' => esc_html__('Cant use with left menu', 'tower'),
                        'desc' => esc_html__('By checking this the header container should be removed and transformed in fullwidth header', 'tower'),
                        'default' => '1'// 1 = on | 0 = off
                    ),

                    array(
                        'id' => 'show_button', 
                        'type' => 'checkbox',
                        'title' => esc_html__('Add button to header', 'tower'),
                        'subtitle' => esc_html__('Add a button in header after the menu', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'default' => '0'// 1 = on | 0 = off
                    ),

                    array(
                        'id' => 'header_button',
                        'type' => 'text',
                        'title' => esc_html__('Header Button', 'tower'),
                        'required' => array('show_button', 'equals', '1'),
                        'default' => 'Donate Now'
                    ),

                    array(
                        'id' => 'header_button_link',
                        'type' => 'text', 
                        'title' => esc_html__('Header Button Link', 'tower'),
                        'required' => array('show_button', 'equals', '1'),
                        'default' => '#'
                    ),

                    array(
                        'id' => 'header_button_target',
                        'type' => 'select', 
                        'title' => esc_html__('Header Button Target', 'tower'),
                        'options' => array( '_self' => 'Open link on same window', '_blank' => 'Open link on new window' ),
                        'required' => array('show_button', 'equals', '1'),
                        'default' => '_self'
                    ),

                    array( 
                        'id'       => 'header_border_bottom',
                        'type'     => 'border',
                        'title'    => esc_html__('Header Border Bottom', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        'output'   => array('.header_wrapper'),
                        'all'      => false,
                        'right'    => false,
                        'bottom'   => true,
                        'top'      => false,  
                        'left'     => false,
                        'color'    => true,
                        'style'    => true,
                        'desc'     => esc_html__('Add Border bottom for header', 'tower'),
                        'default'  => array(
                            'color'  => '#ededed', 
                            'border-style'  => 'solid',
                            'border-bottom'    => '1px'

                        )
                    ),

                    array( 
                        'id'       => 'header_tools_divider',
                        'type' => 'switch',
                        'title' => esc_html__('Divide Tools from Navigation with border', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),

                    array(
                        'id' => 'header_shadow', 
                        'type' => 'select',
                        'title' => esc_html__('Header Shadow', 'tower'),
                        'subtitle' => esc_html__('Select one shadow style or leave it without shadow', 'tower'),
                        'desc' => esc_html__('Isnt compatible with all headers', 'tower'),
                        'options' => array('no_shadow' => 'Without Shadow', 'full' => 'Fullwidth light shadow', 'shadow1' => 'Shadow1', 'shadow2' => 'Shadow2', 'shadow3' => 'Shadow3'), //Must provide key => value pairs for select options
                        'required' => array('header_style', 'equals', array('header_1', 'header_2', 'header_8', 'header_12')),
                        'default' => 'no_shadow'// 1 = on | 0 = off
                    ),

                    array(
                        'id' => 'responsive_menu_dropdown',
                        'type' => 'switch',
                        'title' => esc_html__('Show Responsive Menu Dropdown', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),

                    array(
                                'id' => 'responsive_menu_style',
                                'type' => 'select',
                                'title' => esc_html__('Responsive menu style', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'options' => array('normal' => 'Standard', 'sidemenu' => 'Side menu'), //Must provide key => value pairs for select options
                                'required' => array('responsive_menu_dropdown', 'equals', 1),
                                'default' => 'normal'
                            ),

                    array(
                        'id' => 'header_responsive_tools',
                        'type' => 'switch',
                        'title' => esc_html__('Show header tools in responsive (Mobile)', 'tower'),
                        'subtitle' => esc_html__('Extra Nav, Shop Cart etc...', 'tower'),
                        "default" => 0,

                    ),

                    array(
                                'id' => 'sticky_mobile',
                                'type' => 'switch',
                                'title' => esc_html__('Sticky on mobile on/off', 'tower'),
                                'subtitle' => esc_html__('Switch on to active sticky header on Mobile (fixed position on header)', 'tower'),
                                "default" => 0,
                                
                            ),

                    array(
                        'id' => 'header_12_background',
                        'type' => 'color_rgba', 
                        'mode' => 'background-color',
                        'transparent' => true,
                        'validate' => 'colorrgba',
                        'output' => array('.header_12 .full_nav_menu'),
                        'title' => esc_html__('Background', 'tower'),
                        'subtitle' => esc_html__('Header 12 Navigation BG', 'tower'),
                        'default' => array(
                            'color' => '#fff',
                            'alpha' => '1.00'
                        ),
                        'required' => array('header_style', 'equals', 'header_12'),
                    ),

                    array(
                        'id' => 'header_12_borders_color',
                        'type' => 'color',
                        'validate' => 'color',
                        'title' => esc_html__('Header 12 Borders Color of Navigation', 'tower'),
                        'default' => '#ebebeb',
                        'required' => array('header_style', 'equals', 'header_12'),
                    ),
                )
            ));

                    Redux::setSection( $opt_name, array(
                        'icon' => 'el-icon-website',
                        'title' => esc_html__('Menu Options', 'tower'),
                        'fields' => array(
                            array(
                                'id' => 'menu_font_style',
                                'type' => 'typography',
                                'title' => esc_html__('Menu Item Typography', 'tower'),
                                //'compiler'=>true, // Use if you want to hook in your own CSS compiler
                                'google' => true, // Disable google fonts. Won't work if you haven't defined your google api key
                                'font-backup' => false, // Select a backup non-google font in addition to a google font
                                'font-style'=>false, // Includes font-style and weight. Can use font-style or font-weight to declare
                                'font-weight'=>true,
                                'subsets'=>false, // Only appears if google is true and subsets not set to false
                                //'font-size'=>false,
                                'line-height'=>true,
                                //'word-spacing'=>true, // Defaults to false
                                'letter-spacing'=>true, // Defaults to false
                                //'color'=>false,
                                //'preview'=>false, // Disable the previewer 
                                'text-align' => true,
                                'text-transform' => true,
                                'output' => array('nav .menu > li > a, nav .menu > li.hasSubMenu:after', 'header#header .header_tools .vert_mid > a:not(#trigger-overlay), header#header .header_tools .cart .cart_icon'), // An array of CSS selectors to apply this font style to dynamically
                                'units' => 'px', // Defaults to px
                                'subtitle' => esc_html__('Select the appropiate font style for the menu', 'tower'),
                                'default' => array(
                                    'color' => "#656565",
                                    'font-weight' => '',
                                    'font-family' => 'Montserrat',
                                    'google' => true,
                                    'font-size' => '13px',
                                    'line-height' => '18px',
                                    'text-align' => 'center',
                                    'text-transform' => 'uppercase',
                                    'letter-spacing' => '0px'
                                ),
                            ),

                            array(
                                'id' => 'menu_padding',
                                'type' => 'spacing',
                                'output' => array('nav .menu > li'), // An array of CSS selectors to apply this font style to
                                'mode' => 'padding', // absolute, padding, margin, defaults to padding
                                'top' => false, // Disable the top
                                //'right' => false, // Disable the right
                                'bottom' => false, // Disable the bottom
                                //'left' => false, // Disable the left
                                //'all' => true, // Have one field that applies to all
                                'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                                //'display_units' => 'false', // Set to false to hide the units if the units are specified
                                'title' => esc_html__('Menu Items padding', 'tower'),
                                'subtitle' => esc_html__('Adjust padding beetwen menu items ', 'tower'),
                                'desc' => esc_html__('Unit: px', 'tower'),
                                'default' => array('padding-left' => '0px', 'padding-right' => "0px")
                            ),


                            array(
                                'id' => 'menu_margin',
                                'type' => 'spacing',
                                'output' => array('nav .menu > li'), // An array of CSS selectors to apply this font style to
                                'mode' => 'margin', // absolute, padding, margin, defaults to padding
                                'top' => false, // Disable the top
                                //'right' => false, // Disable the right
                                'bottom' => false, // Disable the bottom
                                //'left' => false, // Disable the left
                                //'all' => true, // Have one field that applies to all
                                'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                                //'display_units' => 'false', // Set to false to hide the units if the units are specified
                                'title' => esc_html__('Menu Items Margin', 'tower'),
                                'subtitle' => esc_html__('Adjust margin beetwen menu items ', 'tower'),
                                'desc' => esc_html__('Unit: px', 'tower'),
                                'default' => array('margin-left' => '5px', 'margin-right' => "5px")
                            ), 
                            
                            

                        ),
                        'subsection' => true
                    ));

                    
                    Redux::setSection( $opt_name, array(
                        'icon' => 'el-icon-website',
                        'title' => esc_html__('Dropdown Options', 'tower'),
                        'fields' => array(
                            array(
                                'id' => 'dropdown_width',
                                'type' => 'dimensions',
                                'output' => array('nav .menu > li > ul.sub-menu', 'nav .menu > li > ul.sub-menu ul'),
                                'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                                'height' => false,
                                'title' => esc_html__('Dropdown Width', 'tower'),
                                'subtitle' => esc_html__('units: px', 'tower'),
                                'desc' => esc_html__('', 'tower'),
                                'default' => array('width' => 220)
                            ),

                            array(
                                'id' => 'background_dropdown',
                                'type' => 'color_rgba',
                                'mode' => 'background-color',
                                'output' => array('nav .menu li > ul', '.codeless_custom_menu_mega_menu', '.menu-small', '.header_tools .cart .content'),
                                'title' => esc_html__('Dropdown Background Color', 'tower'),
                                'subtitle' => esc_html__('Background Color for the dropdown in the menu', 'tower'),
                                'default'   => array(
                                    'color'     => '#232323',
                                    'alpha'     => 1
                                ),  
                            ),

                            array(
                                'id' => 'dropdown_border_color',
                                'type' => 'color',
                                'output' => array( 'border-color' => 'nav .menu li > ul.sub-menu li'),
                                'title' => esc_html__('Dropdown Border color', 'tower'),
                                'subtitle' => esc_html__('Dropdown border color for navigation', 'tower'),
                                'default' => '#303030'
                            ),

                            array(
                                'id' => 'dropdown_border_top',
                                'type' => 'switch',
                                'title' => esc_html__('Dropdown Border Top', 'tower'),
                                'subtitle' => esc_html__('Switch On to enable border top on dropdown', 'tower'),
                                'default' => 1// 1 = on | 0 = off
                            ),

                            array( 
                                'id' => 'dropdown_font',
                                'type' => 'typography',
                                'title' => esc_html__('Dropdown typography', 'tower'),
                                'font-family' => false,
                                'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                                'font-backup' => false, // Select a backup non-google font in addition to a google font
                                'font-size'=>true,
                                'line-height'=>false,
                                'font-weight' => false,
                                'font-style' => false,
                                'letter-spacing'=>true, // Defaults to false
                                'color'=>true,
                                'preview' => false,
                                'text-align' => false,
                                'text-transform' => true,
                                'units' => 'px', // Defaults to px
                                'subtitle' => esc_html__('Select the appropiate font style for the megamenu column title', 'tower'),
                                'output' => array('nav .menu li > ul.sub-menu li, .menu-small ul li a'),
                                'default' => array(
                                    'color' => "#b7b7b7",
                                    'font-size' => '12px',
                                    'letter-spacing' => '',
                                    'text-transform' => ''
                                ),
                            ),

                            array( 
                                'id' => 'megamenu_title',
                                'type' => 'typography',
                                'title' => esc_html__('Megamenu title', 'tower'),
                                'font-family' => false,
                                'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                                'font-backup' => false, // Select a backup non-google font in addition to a google font
                                'font-size'=>true,
                                'line-height'=>false,
                                'font-weight' => true,
                                'font-style' => false,
                                'letter-spacing'=>true, // Defaults to false
                                'color'=>true,
                                'preview' => false,
                                'text-align' => false,
                                'text-transform' => true,
                                'units' => 'px', // Defaults to px
                                'subtitle' => esc_html__('Select the appropiate font style for the megamenu column title', 'tower'),
                                'output' => array('nav .codeless_custom_menu_mega_menu ul>li h6, .menu-small ul.menu .codeless_custom_menu_mega_menu h6, .menu-small ul.menu > li > a '),
                                'default' => array(
                                    'color' => "#fff",
                                    'font-size' => '12px',
                                    'font-weight' => '600',
                                    'letter-spacing' => '1px',
                                    'text-transform' => 'uppercase'
                                ),
                            ),

                            array(
                                'id' => 'cart_dropdown_button',
                                'type' => 'select',
                                'title' => esc_html__('Cart Dropdown in header button style', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'options' => array('dark' => 'Dark', 'light' => 'Light'), //Must provide key => value pairs for select options
                                'default' => 'light'
                            ),
                        ),
                        'subsection' => true
                    ));

                    Redux::setSection( $opt_name, array(
                        'icon' => 'el-icon-website',
                        'title' => esc_html__('Top Widgetized Area', 'tower'),
                        'fields' => array(
                            array(
                                'id' => 'top_navigation',
                                'type' => 'switch',
                                'title' => esc_html__('Show Top Navigation', 'tower'),
                                'subtitle' => esc_html__('Switch On to enable top navigation', 'tower'),
                                'default' => 0// 1 = on | 0 = off
                            ),

                            array(
                                'id' => 'top_navigation_transparency',
                                'type' => 'switch',
                                'title' => esc_html__('Make Transparency TOP WIDGETIZED', 'tower'),
                                'subtitle' => 'If you active this option the header should be shown on top of the slider',
                                'default' => 0,
                            ),

                            array(
                                'id' => 'topnav_bg',
                                'type' => 'color',
                                'mode' => 'background-color',
                                'output' => array('.top_nav'),
                                'title' => esc_html__('Background Color', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'default' => 'transparent',
                                'validate' => 'color',
                            ),


                            array( 
                                'id'       => 'topnav_border_top',
                                'type'     => 'border',
                                'title'    => esc_html__('Top Navigation Border Top', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'output'   => array('.top_nav'),
                                'right'    => false,
                                'bottom'   => false, 
                                'left'     => false,
                                'color'    => true,
                                'style'    => true,
                                'desc'     => esc_html__('Add Border top for the top navigation', 'tower'),
                                'default'  => array(
                                    'color'  => '', 
                                    'border-style'  => 'solid',
                                    'border-top'    => '0px',
                                )
                            ),

                            array( 
                                'id'       => 'topnav_border_bottom',
                                'type'     => 'border',
                                'title'    => esc_html__('Top Navigation Border Bottom', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'output'   => array('.top_nav'),
                                'all'       => false,
                                'right'    => false,
                                'bottom'    => true,
                                'top'   => false, 
                                'left'     => false,
                                'color'    => true,
                                'style'    => true,
                                'desc'     => esc_html__('Add Border bottom for the top navigation', 'tower'),
                                'default'  => array(
                                    'color'  => '#ebebeb', 
                                    'border-style'  => 'solid',
                                    'border-bottom'    => '0px',
                                )
                            ),

                            array(
                                'id' => 'topnav_font_style',
                                'type' => 'typography',
                                'title' => esc_html__('Typography', 'tower'),
                                //'compiler'=>true, // Use if you want to hook in your own CSS compiler
                                'google' => true, // Disable google fonts. Won't work if you haven't defined your google api key
                                'font-backup' => true, // Select a backup non-google font in addition to a google font
                                //'font-style'=>false, // Includes font-style and weight. Can use font-style or font-weight to declare
                                //'subsets'=>false, // Only appears if google is true and subsets not set to false
                                //'font-size'=>false,
                                'line-height'=>false,
                                //'word-spacing'=>true, // Defaults to false
                                //'letter-spacing'=>true, // Defaults to false 
                                //'color'=>false,
                                //'preview'=>false, // Disable the previewer
                                'text-align' => false,
                                'output' => array('.top_nav'),
                                'units' => 'px', // Defaults to px
                                'subtitle' => esc_html__('Select the appropiate font style for top nav', 'tower'),
                                'default' => array(
                                    'color' => "#999999",
                                    'font-family' => 'Raleway',
                                    'google' => true,
                                    'font-size' => '12px'
                                ),
                            ),

                            array(
                                'id' => 'topnav_height',
                                'type' => 'dimensions', 
                                'output' => array('.top_nav, .top_nav .widget'),
                                'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                                'width' => false,
                                'title' => esc_html__('Top Nav Height', 'tower'),
                                'subtitle' => esc_html__('units: px', 'tower'),
                                'desc' => esc_html__('', 'tower'),
                                'default' => array('height' => 45)
                            ),


                            array(
                                'id' => 'topnav_social_icon_bg',
                                'type' => 'color',
                                'mode' => 'background-color',
                                'output' => array('.top_nav .footer_social_icons.circle li'),
                                'title' => esc_html__('Social Icon Background Color', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'default' => 'transparent',
                                'validate' => 'color',
                            ),

                            array(
                                'id' => 'topnav_social_icon_color',
                                'type' => 'color',
                                'mode' => 'color',
                                'output' => array( 'color' => '.top_nav .footer_social_icons.circle li i'),
                                'title' => esc_html__('Social Icon (Icon) Color', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'default' => '#999999',
                                'validate' => 'color',
                            ),

                        ),
                        'subsection' => true
                    ));

                    Redux::setSection( $opt_name, array(
                        'icon' => 'el-icon-website',
                        'title' => esc_html__('Default Page Header', 'tower'),
                        'fields' => array(
                            array(
                                'id' => 'page_header_bool',
                                'type' => 'switch',
                                'title' => esc_html__('Active Page Header', 'tower'),
                                'subtitle' => esc_html__('Switch On to enable page header for pages, posts (For each post or page you can add custom options)', 'tower'),
                                'default' => 1// 1 = on | 0 = off
                            ),

                            array(
                                'id' => 'page_header_height',
                                'type' => 'dimensions',
                                'output' => '.header_page',
                                'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                                'width' => false,
                                'height' => true,
                                'title' => esc_html__('Page Header Height', 'tower'),
                                'subtitle' => esc_html__('units: px', 'tower'),
                                'desc' => esc_html__('', 'tower'),
                                'default' => array('height' => 80)
                            ),

                            array(
                                'id' => 'page_header_style',
                                'type' => 'select',
                                'title' => esc_html__('Page header style', 'tower'),
                                'subtitle' => esc_html__('Select the style for the default page header', 'tower'),
                                'options' => array('normal' => 'Basic (Left with breadcrumbs)', 'centered' => 'Centered'), //Must provide key => value pairs for select options
                                'default' => 'normal'
                            ),

                            array(
                                'id' => 'page_header_breadcrumbs',
                                'type' => 'select',
                                'title' => esc_html__('Breadcrubms Style', 'tower'),
                                'subtitle' => esc_html__('Select the style for breadcrumbs', 'tower'),
                                'options' => array('normal' => 'Small breadcrumbs in the right (Only with the basic style)', 'bottom' => 'Add a bar for breadcrumbs', 'none' => 'None'), //Must provide key => value pairs for select options
                                'default' =>  'normal'
                            ),

                            array(
                                'id' => 'page_header_f_color',
                                'type' => 'color',
                                'output' => array( 'color' => '.header_page'),
                                'title' => esc_html__('Page header font color', 'tower'),
                                'subtitle' => esc_html__('Select the color for the title or breadcrumbs in page header', 'tower'),
                                'default' => '#444',
                                'validate' => 'color',
                            ),

                            array(
                                'id' => 'page_header_background',
                                'type' => 'background',
                                'output' => array('.header_page'),
                                'title' => esc_html__('Page header background', 'tower'),
                                'subtitle' => esc_html__('Page Header background with image, color, etc.', 'tower'),
                                'default' => array('background-color' => '#f5f5f5')
                            ),

                            array( 
                                'id'       => 'page_header_border',
                                'type'     => 'border',
                                'title'    => esc_html__('Page header Border Bottom', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'output'   => array('.header_page, #slider-fullwidth'),
                                'right'    => false,
                                'top'   => false, 
                                'bottom' => true,
                                'left'     => false,
                                'color'    => true,
                                'style'    => true,
                                'desc'     => esc_html__('Add Border bottom for page header', 'tower'),
                                'default'  => array(
                                    'color'  => '#ededed', 
                                    'border-style'  => 'solid',
                                    'border-bottom'    => '1px'
                                )
                            ),
                        ),
                        'subsection' => true
                    ));

                    Redux::setSection( $opt_name, array(
                        'icon' => 'el-icon-website',
                        'title' => esc_html__('Sticky Nav', 'tower'),
                        'fields' => array(
                            array(
                                'id' => 'sticky',
                                'type' => 'switch',
                                'title' => esc_html__('Sticky Header', 'tower'),
                                'subtitle' => esc_html__('Switch on to active sticky header (fixed position on header)', 'tower'),
                                "default" => 0,
                            ),

                            array(
                                'id' => 'sticky_responsive',
                                'type' => 'switch',
                                'title' => esc_html__('Sticky Header on responsive', 'tower'),
                                'subtitle' => esc_html__('Switch on to active sticky header on responsive (fixed position on header)', 'tower'),
                                "default" => 0,
                                'required' => array('sticky', 'equals', 1),
                            ),

                            array(
                                'id' => 'sticky_header_height',
                                'type' => 'dimensions',
                                'output' => array('.sticky_header header#header .row-fluid .span12', '.sticky_header .header_wrapper'),
                                'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                                'width' => false,
                                'title' => esc_html__('Sticky Header Height', 'tower'),
                                'subtitle' => esc_html__('units: px', 'tower'),
                                'desc' => esc_html__('', 'tower'),
                                'default' => array('height' => 80)
                            ),
                            
                            array(
                                'id' => 'sticky_header_background',
                                'type' => 'color_rgba',
                                'mode' => 'background-color',
                                'transparent' => true,
                                'validate' => 'colorrgba',
                                'output' => array('.sticky_header header#header'),
                                'title' => esc_html__('Sticky Background', 'tower'),
                                'subtitle' => esc_html__('Header background with image, color, etc.', 'tower'),
                                'default' => array(
                                    'color' => '#fff',
                                    'alpha' => '0.80'
                                ),
                            ),

                            array(
                                'id' => 'sticky_logo',
                                'type' => 'switch',
                                'title' => esc_html__('Sticky Logo', 'tower'),
                                'subtitle' => esc_html__('Remove the Logo from the main Header and shows only on stiky', 'tower'),
                                "default" => 0,
                                'required' => array('sticky', 'equals', 1),
                            ),
                        ),
                        'subsection' => true
                    ));
            
            Redux::setSection( $opt_name, array(
                        'icon' => 'el-icon-website',
                        'title' => esc_html__('Extra Nav', 'tower'),
                        'fields' => array(
                            
                           
                            array(
                        'id' => 'extra_nav_bg',
                        'type' => 'color',
                        'output' => array('.open_extra_nav .extra_navigation'),
                        'title' => esc_html__('Extra Nav Background', 'tower'),
                        'subtitle' => esc_html__('Extra Nav background color, etc.', 'tower'),
                        'default' => '#777777',
                        'validate' => 'color',
                    ),

                            
                        ),
                        'subsection' => true
                    ));


            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Styling Options', 'tower'),
                'fields' => array(
                    array(
                        'id' => 'primary_color', 
                        'type' => 'color',
                        'output' => array('.header_11 nav li > a:hover, .header_11 nav li.current-menu-item > a, .header_11 nav li.current-menu-parent > a ','.header_10 nav li > a:hover, .header_10 nav li.current-menu-item > a, .header_10 nav li.current-menu-parent > a ','.header_9 nav li > a:hover, .header_9 nav li.current-menu-item > a, .header_9 nav li.current-menu-parent > a ','.header_8 nav li > a:hover, .header_8 nav li.current-menu-item > a, .header_8 nav li.current-menu-parent > a ','.header_7 nav li > a:hover, .header_7 nav li.current-menu-item > a, .header_7 nav li.current-menu-parent > a ','.header_6 nav li > a:hover, .header_6 nav li.current-menu-item > a, .header_6 nav li.current-menu-parent > a ','.header_5 nav li > a:hover, .header_5 nav li.current-menu-item > a, .header_5 nav li.current-menu-parent > a ','.header_3 nav li > a:hover, .header_3 nav li.current-menu-item > a, .header_3 nav li.current-menu-parent > a ','.header_2 nav li > a:hover, .header_2 nav li.current-menu-item > a, .header_2 nav li.current-menu-parent > a ', '.codeless_slider .swiper-slide .buttons.colors-light a.colored:hover *',  '.services_steps .icon_wrapper i', '.testimonial_carousel .item .param span', '.services_large .icon_wrapper i', '.animated_counter i', '.services_medium.style_1 i', '.services_small dt i', '.single_staff .social_widget li a:hover i', '.single_staff .position', '.list li.titledesc dl dt i', '.list.only_icon li.simple i', '.page_parents li:hover', '#portfolio-filter ul li.active','.content_portfolio.fullwidth #portfolio-filter ul li.active', 'a:hover', '.header_1 nav li.current-menu-item > a','.blog-article h1 a:hover, .blog-article.timeline-style .content .quote i', '.header_1 nav li.current-menu-item:after', '.header_1 nav li > a:hover', '.header_1 nav li:hover:after', 'header#header .header_tools > a:hover', 'footer#footer a:hover', 'aside ul li:hover:after', '.highlights', '.list li.simple i'),
                        'title' => esc_html__('Primary Color', 'tower'),
                        'subtitle' => esc_html__('Color for links, highlighted text and other', 'tower'),
                        'default' => '#e5af5a',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'body_font_color',
                        'type' => 'color',
                        'output' => array('body'),
                        'title' => esc_html__('Body Font Color', 'tower'),
                        'subtitle' => esc_html__('Base font color for the main content, in light sections', 'tower'),
                        'default' => '#777777',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'headings_font_color',
                        'type' => 'color',
                        'output' => array('h1,h2,h3,h4,h5,h6', '.portfolio_single ul.info li .title, .skill_title'),
                        'title' => esc_html__('Headings Font Color', 'tower'),
                        'subtitle' => esc_html__('Base font color for headings, in light sections', 'tower'),
                        'default' => '#444444',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'base_border_color',
                        'type' => 'color',
                        'title' => esc_html__('Base Border Color', 'tower'),
                        'subtitle' => esc_html__('Base border color around the theme', 'tower'), 
                        'default' => '#ededed',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'highlighted_background_main',
                        'type' => 'color',
                        'output' => array('.p_pagination .pagination span, .pagination a','.testimonial_cycle .item p', '#portfolio-filter ul li.active, #faq-filter ul li.active, .accordion.style_2 .accordion-heading .accordion-toggle, .services_medium.style_1 .icon_wrapper, .skill, aside .tagcloud a'),
                        'title' => esc_html__('Highlighted Background', 'tower'),
                        'subtitle' => esc_html__('Highlighted Background in main content, white sections', 'tower'), 
                        'mode' => 'background-color',
                        'default' => '#f8f8f8',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'body_background',
                        'type' => 'background',
                        'output' => array('body, html, .top_space, .bottom_space', '.viewport'),
                        'title' => esc_html__('Background', 'tower'),
                        'subtitle' => esc_html__('Add a background to body', 'tower'),
                        'default' => array('background-color' => '#ffffff'),
                    ),

                    array(
                        'id' => 'page_content_background_overall',
                        'type' => 'color',
                        'mode' => 'background-color',
                        'output' => array('#content'),
                        'title' => esc_html__('Content Background', 'tower'),
                        'subtitle' => esc_html__('Add a background to content', 'tower'),
                        'default' => 'transparent',
                    ),
                    



                )
            ));
            
            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Default Page Header', 'tower'),
                'fields' => array(
                        array( 
                            'id' => 'page_header_normal_typography',
                            'type' => 'typography',
                            'title' => esc_html__('Normal Style No Subtitle Title Typography', 'tower'),
                            'font-family' => false,
                            'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                            'font-backup' => false, // Select a backup non-google font in addition to a google font
                            'font-size'=>true,
                            'line-height'=>false,
                            'font-weight' => true,
                            'font-style' => false,
                            'letter-spacing'=>false, // Defaults to false
                            'color'=>false,
                            'preview' => false,
                            'text-align' => false,
                            'text-transform' => true,
                            'units' => 'px', // Defaults to px
                            'output' => array('.header_page.normal h1'),
                            'default' => array(
                                'font-size' => '20px',
                                'font-weight' => '600',
                                'text-transform' => 'uppercase'
                            ),
                        ),

                        array( 
                            'id' => 'page_header_normal_typography_subtitle_title',
                            'type' => 'typography',
                            'title' => esc_html__('Normal Style With Subtitle Title Typography', 'tower'),
                            'font-family' => false,
                            'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                            'font-backup' => false, // Select a backup non-google font in addition to a google font
                            'font-size'=>true,
                            'line-height'=>false,
                            'font-weight' => true,
                            'font-style' => false,
                            'letter-spacing'=>false, // Defaults to false
                            'color'=>false,
                            'preview' => false,
                            'text-align' => false,
                            'text-transform' => true,
                            'units' => 'px', // Defaults to px
                            'output' => array('.header_page.with_subtitle.normal .titles h1'),
                            'default' => array(
                                'font-size' => '20px',
                                'font-weight' => '600',
                                'text-transform' => 'uppercase' 
                            ),
                        ),
                        
                        array( 
                            'id' => 'page_header_normal_typography_subtitle_subtitle',
                            'type' => 'typography',
                            'title' => esc_html__('Normal Style With Subtitle Subtitle Typography', 'tower'),
                            'font-family' => false,
                            'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                            'font-backup' => false, // Select a backup non-google font in addition to a google font
                            'font-size'=>true,
                            'line-height'=>false,
                            'font-weight' => true,
                            'font-style' => false,
                            'letter-spacing'=>false, // Defaults to false
                            'color'=>false,
                            'preview' => false,
                            'text-align' => false,
                            'text-transform' => true,
                            'units' => 'px', // Defaults to px
                            'output' => array('.header_page.with_subtitle.normal .titles h3'),
                            'default' => array(
                                'font-size' => '14px',
                                'font-weight' => '400',
                                'text-transform' => 'none' 
                            ),
                        ),

                        array( 
                            'id' => 'page_header_centered_typography_nosub_title',
                            'type' => 'typography',
                            'title' => esc_html__('Centered Style No Subtitle Title Typography', 'tower'),
                            'font-family' => false,
                            'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                            'font-backup' => false, // Select a backup non-google font in addition to a google font
                            'font-size'=>true,
                            'line-height'=>false,
                            'font-weight' => true,
                            'font-style' => false,
                            'letter-spacing'=>false, // Defaults to false
                            'color'=>false,
                            'preview' => false,
                            'text-align' => false,
                            'text-transform' => true,
                            'units' => 'px', // Defaults to px
                            'output' => array('.header_page.centered h1'),
                            'default' => array(
                                'font-size' => '56px',
                                'font-weight' => '600', 
                                'text-transform' => 'uppercase'
                            ),
                        ),

                        array( 
                            'id' => 'page_header_centered_typography_subtitle_title',
                            'type' => 'typography',
                            'title' => esc_html__('Centered Style With Subtitle Title Typography', 'tower'),
                            'font-family' => false,
                            'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                            'font-backup' => false, // Select a backup non-google font in addition to a google font
                            'font-size'=>true,
                            'line-height'=>false,
                            'font-weight' => true,
                            'font-style' => false,
                            'letter-spacing'=>true, // Defaults to false
                            'color'=>false,
                            'preview' => false,
                            'text-align' => false,
                            'text-transform' => true, 
                            'units' => 'px', // Defaults to px
                            'output' => array('.header_page.with_subtitle.centered .titles h1'),
                            'default' => array(
                                'font-size' => '64px',
                                'font-weight' => '700',
                                'text-transform' => 'uppercase',
                                'letter-spacing' => '-4px' 
                            ),
                        ),

                        array( 
                            'id' => 'page_header_centered_typography_subtitle_subtitle',
                            'type' => 'typography',
                            'title' => esc_html__('Centered Style With Subtitle Subtitle Typography', 'tower'),
                            'font-family' => false,
                            'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                            'font-backup' => false, // Select a backup non-google font in addition to a google font
                            'font-size'=>true,
                            'line-height'=>true, 
                            'font-weight' => true,
                            'font-style' => false,
                            'letter-spacing'=>false, // Defaults to false
                            'color'=>false,
                            'preview' => false,
                            'text-align' => false,
                            'text-transform' => true,
                            'units' => 'px', // Defaults to px
                            'output' => array('.header_page.with_subtitle.centered .titles h5'),
                            'default' => array(
                                'font-size' => '18px',
                                'font-weight' => '300', 
                                'line-height' => '34px',
                                'text-transform' => 'none'
                            ),
                        ),
                        
                        array(
                                'id' => 'page_header_design_style',
                                'type' => 'select',
                                'title' => esc_html__('Page Header Design Style', 'tower'),
                                'subtitle' => esc_html__('Select the design style for the default page header', 'tower'),
                                'options' => array('normal' => 'Basic no padding and background', 'padd' => 'With padding and background'), //Must provide key => value pairs for select options
                                'default' => 'normal'
                        ),

                        array(
                            'id' => 'page_header_padd_bg_title',
                            'title' => esc_html__('Page Header with padding style title bg color', 'tower'),
                            'mode' => 'background-color',
                            'type' => 'color_rgba',
                            'default'  => array(
                                'color' => '#000', 
                                'alpha' => '0.70'
                            ),
                            'required' => array('page_header_design_style', 'equals', 'padd'),
                            'validate' => 'colorrgba',
                        ),
                        array(
                            'id' => 'page_header_padd_bg_subtitle',
                            'title' => esc_html__('Page Header with padding style subtitle bg color', 'tower'),
                            'mode' => 'background-color',
                            'type' => 'color_rgba',
                            'default'  => array(
                                'color' => '#fff', 
                                'alpha' => '0.70'
                            ),
                            'required' => array('page_header_design_style', 'equals', 'padd'),
                            'validate' => 'colorrgba',
                        ),
                        array(
                            'id' => 'page_header_padd_bg_subtitle_font',
                            'title' => esc_html__('Page Header with padding style subtitle font color', 'tower'),
                            'mode' => 'color',
                            'type' => 'color',
                            'default'  => '#222',
                            'required' => array('page_header_design_style', 'equals', 'padd'),
                            'validate' => 'color',
                        )
                ),
                'subsection' => true
            ));

             Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Footer Styling', 'tower'),
                'fields' => array(
                    array( 
                        'id' => 'fppter_headings_typography',
                        'type' => 'typography',
                        'title' => esc_html__('Footer Headings Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color'=>true,
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('footer#footer .widget-title'),
                        'default' => array(
                            'color' => '#eaeaea',
                            'font-weight' => '600', 
                            'font-size' => '13px',
                            'text-transform' => 'uppercase',
                            'letter-spacing' => '0px'
                        ),
                    ),

                    array(
                        'id' => 'footer_body_color',
                        'type' => 'color',
                        'output' => array('footer#footer, footer#footer .contact_information dd .title'),
                        'title' => esc_html__('Footer Body Font Color', 'tower'),
                        'subtitle' => esc_html__('Select the font color for text in footer' ,  'tower'),
                        'default' => '#9f9f9f',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'footer_links_color',
                        'type' => 'color',
                        'output' => array('footer#footer a, footer#footer .contact_information dd p'),
                        'title' => esc_html__('Footer links font Color', 'tower'),
                        'subtitle' => esc_html__('Select the font color for links' ,  'tower'),
                        'default' => '#b5b5b5',
                        'validate' => 'color',
                    ),
                    
                    array(
                        'id' => 'footer_background_color',
                        'type' => 'color',
                        'output' => array('footer#footer .inner'),
                        'title' => esc_html__('Footer Background Color', 'tower'),
                        'subtitle' => esc_html__('Color for the footer main part' ,  'tower'), 
                        'mode' => 'background-color',
                        'default' => '#272727',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'footer_borders_color',
                        'type' => 'color',
                        'title' => esc_html__('Footer Inner Borders Color', 'tower'),
                        'subtitle' => esc_html__('Color for the borders into the footer area' ,  'tower'),
                        'default' => '#353535',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'copyright_background_color',
                        'type' => 'color',
                        'output' => array('#copyright, footer .widget_recent_comments li, footer .tagcloud a'),
                        'title' => esc_html__('Copyright Background Color', 'tower'),
                        'subtitle' => esc_html__('Color for the latest part of the footer' ,  'tower'), 
                        'mode' => 'background-color',
                        'default' => '#242424',
                        'validate' => 'color',
                    ),

                    array( 
                        'id'       => 'footer_border_top',
                        'type'     => 'border',
                        'title'    => esc_html__('Footer Border Top', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        'output'   => array('footer#footer'),
                        'right'    => false,
                        'top'      => true, 
                        'left'     => false,
                        'bottom'   => false,
                        'color'    => true,
                        'style'    => true, 
                        'desc'     => esc_html__('Add Border top for footer', 'tower'),
                        'default'  => array(
                            'color'  => '', 
                            'border-style'  => 'solid',
                            'border-top'    => '0px'
                        )
                    ),

                    array(
                        'id' => 'footer_social_icons_bg',
                        'type' => 'color',
                        'mode' => 'background-color',
                        'output' => array('footer .footer_social_icons.circle li'),
                        'title' => esc_html__('Social Icons Circle BG', 'tower'),
                        'subtitle' => esc_html__('Circle background color' ,  'tower'),
                        'default' => '#333333',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'footer_social_icons_icon',
                        'type' => 'color',
                        'output' => array('.footer_social_icons.circle li a i'),
                        'title' => esc_html__('Social Icons Circle Icon Color', 'tower'),
                        'subtitle' => esc_html__('Circle icon color' ,  'tower'),
                        'default' => '#ffffff',
                        'validate' => 'color',
                    ),


                ),
                'subsection' => true
            ));

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Blog Styling', 'tower'),
                'fields' => array(
                    array( 
                        'id' => 'blog_title_typography',
                        'type' => 'typography',
                        'title' => esc_html__('Blog Title Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>true, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>false, // Defaults to false
                        'color' => true,
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.blog-article.standard-style .content h1, .blog-article.alternative-style .content h1, .blog-article.timeline-style .content h1, .blog-article.alternate-style .content h1'),
                        'default' => array(
                            'font-weight' => '600',
                            'color' => '#444444',
                            'text-transform' => 'uppercase', 
                            'line-height' => '30px',
                            'font-size' => '18px'
                        ),
                    ),
                    
                    array( 
                        'id' => 'blog_info_typography',
                        'type' => 'typography',
                        'title' => esc_html__('Blog Info List Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>true,  
                        'font-weight' => false, 
                        'font-style' => false,
                        'letter-spacing'=>false, // Defaults to false
                        'color' => true,
                        'preview' => false, 
                        'text-align' => false,
                        'text-transform' => false, 
                        'units' => 'px', // Defaults to px
                        'output' => array('.blog-article.alternate-style .info, .blog-article.timeline-style .info, .blog-article.standard-style .info, .blog-article.grid-style .info, .fullscreen-single .info, .recent_news .blog-item .info, .latest_blog .blog-item .info, .blog-article.standard-style .info .post-like a, .blog-article.timeline-style .info .post-like a, .blog-article.creative-style .info .post-like a,  .blog-article.creative-style .info '),
                        'default' => array(
                            'color' => '#777777',
                            'font-size' => '11px',
                            'line-height' => '20px' 
                        ),
                    ),

                    array( 
                        'id' => 'blog_info_typography_icon',
                        'type' => 'typography',
                        'title' => esc_html__('Blog Info List Icon Size', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false,  
                        'font-weight' => false, 
                        'font-style' => false,
                        'letter-spacing'=>false, // Defaults to false
                        'color' => false,
                        'preview' => false, 
                        'text-align' => false,
                        'text-transform' => false, 
                        'units' => 'px', // Defaults to px
                        'output' => array('.blog-article.alternate-style .info i, .blog-article.timeline-style .info i, .blog-article.standard-style .info i, .blog-article.grid-style .info, .fullscreen-single .info i, .latest_blog .blog-item .info i, .recent_news .blog-item .info i '),
                        'default' => array(
                            'font-size' => '14px'
                        ),
                    ),

                    array(
                        'id' => 'timeline_box_shadow',
                        'type' => 'switch',
                        'title' => esc_html__('Active Timeline (or for masonry) Box Shadow', 'tower'),
                        "default" => 1,
                    ),
                    array(
                        'id' => 'timeline_bg_color',
                        'type' => 'color',
                        'output' => array('.blog-article.timeline-style .post_box, .blog-article.grid-style .gridbox'),
                        'title' => esc_html__('Timeline (or masonry) post box bg color', 'tower'),
                        'mode' => 'background-color',
                        'default' => '#ffffff',
                        'validate' => 'color',
                    ),
                    array(
                        'id' => 'fullscreen_blog_box_bg', 
                        'output' => array('.fullscreen-blog-article .content'),
                        'title' => esc_html__('Fullscreen Blog Content Box BG', 'tower'),
                        'mode' => 'background-color',
                        'type' => 'color_rgba',
                        'default'  => array(
                            'color' => '#ffffff', 
                            'alpha' => '0.00'
                        ),
                        'validate' => 'colorrgba',
                    )
                ),
                'subsection' => true
            ));

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Sidebar Styling', 'tower'),
                'fields' => array(
                    array( 
                        'id' => 'sidebar_widget_title',
                        'type' => 'typography',
                        'title' => esc_html__('Widget Title', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>true, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true,
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('aside .widget-title, .portfolio_single h4'),
                        'default' => array(
                            'font-weight' => '600',
                            'color' => '#444444',
                            'font-size' => '13px',
                            'text-transform' => 'uppercase', 
                            'line-height' => '20px',
                            'letter-spacing' => ''
                        ),
                    ),

                    array(
                        'id' => 'sidebar_widget_title_color',
                        'type' => 'switch',
                        'title' => esc_html__('Add Left Border to the title', 'tower'),
                        "default" => 1,
                    ),
                    
                    array(
                        'id' => 'sidebar_widget_title_margin',
                        'type' => 'spacing',
                        'output' => array('aside .widget-title'), // An array of CSS selectors to apply this font style to
                        'mode' => 'margin', // absolute, padding, margin, defaults to padding
                        'top' => false, // Disable the top
                        'right' => false, // Disable the right
                        'bottom' => true, // Disable the bottom
                        'left' => false, // Disable the left
                        //'all' => true, // Have one field that applies to all 
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        //'display_units' => 'false', // Set to false to hide the units if the units are specified
                        'title' => esc_html__('Widget Title Margin Bottom', 'tower'),
                        'desc' => esc_html__('Unit: px', 'tower'),
                        'default' => array('margin-bottom' => '24px')
                    ),

                    array(
                        'id' => 'sidebar_widget_margin',
                        'type' => 'spacing',
                        'output' => array('aside .widget'), // An array of CSS selectors to apply this font style to
                        'mode' => 'margin', // absolute, padding, margin, defaults to padding
                        'top' => false, // Disable the top
                        'right' => false, // Disable the right
                        'bottom' => true, // Disable the bottom
                        'left' => false, // Disable the left
                        //'all' => true, // Have one field that applies to all
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        //'display_units' => 'false', // Set to false to hide the units if the units are specified
                        'title' => esc_html__('Widget Margin Bottom', 'tower'),
                        'desc' => esc_html__('Unit: px', 'tower'),
                        'default' => array('margin-bottom' => '35px')
                    ),
                    
                    

                ), 
                'subsection' => true
            ));

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Sliders Styling', 'tower'),
                'fields' => array(
                    array(
                        'id' => 'codeless_slider_wrapper_bg',
                        'type' => 'color',
                        'output' => array('.codeless_slider_wrapper'),
                        'title' => esc_html__('Codeless Slider Wrapper Background Color', 'tower'),
                        'mode' => 'background-color',
                        'default' => '#222',
                        'validate' => 'color'
                    ),
                ),
                'subsection' => true
            ));

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Filters Styling', 'tower'),
                'fields' => array(
                    array( 
                        'id' => 'portfolio_filter_basic_typography',
                        'type' => 'typography',
                        'title' => esc_html__('Portfolio Filter & FAQ Filter Basic Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>false,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true,
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('#portfolio-filter ul li, #faq-filter ul li a'),
                        'default' => array(
                            'font-weight' => '600',
                            'color' => '#bebebe',
                            'text-transform' => 'uppercase',
                            'letter-spacing' => '1px'
                        ),
                    ),
                    
                    array(
                        'id' => 'portfolio_filter_basic_typography_active',
                        'type' => 'color',
                        'output' => array('#portfolio-filter ul li.active, #portfolio-filter ul li a:hover, #faq-filter ul li.active, #faq-filter ul li a:hover'),
                        'title' => esc_html__('Portfolio Filter & FAQ Filter Basic Typography (Active)', 'tower'),
                        'mode' => 'color',
                        'default' => '#222',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'portfolio_filter_full_bg',
                        'type' => 'color',
                        'output' => array('.content_portfolio.fullwidth .filter-row'),
                        'title' => esc_html__('Portfolio Filter Fullwidth Background Color', 'tower'),
                        'mode' => 'background-color',
                        'default' => '#222',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'portfolio_filter_full_link_color',
                        'type' => 'color_rgba',
                        'output' => array('.content_portfolio.fullwidth #portfolio-filter ul li a'),
                        'title' => esc_html__('Portfolio Filter Fullwidth Item color', 'tower'),
                        'mode' => 'color',
                        'default'  => array(
                            'color' => '#ffffff', 
                            'alpha' => '0.80'
                        ),
                        'validate' => 'colorrgba',
                    ),

                    array(
                        'id' => 'portfolio_filter_full_link_color_hover',
                        'type' => 'color_rgba',
                        'output' => array('.content_portfolio.fullwidth #portfolio-filter ul li a:hover'),
                        'title' => esc_html__('Portfolio Filter Fullwidth Item hover color ', 'tower'),
                        'mode' => 'color',
                        'default'  => array(
                            'color' => '#ffffff', 
                            'alpha' => '1.00'
                        ),
                        'validate' => 'colorrgba',
                    ),

                ),
                'subsection' => true,
            ));

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Portfolio Styling', 'tower'),
                'fields' => array(
                    array(
                        'id' => 'portfolio_overlay_bg',
                        'type' => 'color_rgba',
                        'output' => array('.portfolio-item.overlayed .tpl2 .bg'),
                        'title' => esc_html__('Portfolio Overlay BG Color ', 'tower'),
                        'mode' => 'background-color',
                        'default'  => array(
                            'color' => '#ffffff',  
                            'alpha' => '0.94'
                        ),
                        'validate' => 'colorrgba',
                    ),
                    array( 
                        'id' => 'portfolio_overlay_title',
                        'type' => 'typography',
                        'title' => esc_html__('Portfolio Overlay Title Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>false,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true,
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.portfolio-item.overlayed h4'),
                        'default' => array(
                            'font-weight' => '600',
                            'color' => '#444444',
                            'text-transform' => 'uppercase',
                            'letter-spacing' => ''
                        ),
                    ),

                    array( 
                        'id' => 'portfolio_overlay_subtitle',
                        'type' => 'typography',
                        'title' => esc_html__('Portfolio Overlay Subtitle Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>false, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.portfolio-item.overlayed h6'),
                        'default' => array(
                            'font-size' => '14px',
                            'font-weight' => '300',
                            'color' => '#888888',
                            'text-transform' => 'none'
                        ),
                    ),
                    
                    array(
                        'id' => 'portfolio_grayscale_bg',
                        'type' => 'color',
                        'output' => array('.portfolio-item.grayscale .project'),
                        'title' => esc_html__('Portfolio Grayscale Background', 'tower'),
                        'mode' => 'background-color',
                        'default' => '#fff',
                        'validate' => 'color',
                    ),

                    array( 
                        'id' => 'portfolio_grayscale_title',
                        'type' => 'typography',
                        'title' => esc_html__('Portfolio Grayscale Title Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>false,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>false, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => false,
                        'units' => 'px', // Defaults to px
                        'output' => array('.portfolio-item.grayscale .project h5'),
                        'default' => array(
                            'color' => '',
                            'font-weight' => '600'
                        ),
                    ),
 
                    array(
                        'id' => 'portfolio_grayscale_subtitle',
                        'type' => 'color',
                        'output' => array('.portfolio-item.grayscale .project h6'),
                        'title' => esc_html__('Portfolio Grayscale Subtitle Color', 'tower'),
                        'mode' => 'color',
                        'default' => '#bebebe',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'portfolio_basic_overlay_bg',
                        'type' => 'color_rgba',
                        'output' => array('.portfolio-item.basic .bg'),
                        'title' => esc_html__('Portfolio Basic Overlay Background', 'tower'),
                        'mode' => 'background-color',
                        'default' => array(
                            'color' => '#e5af5a',
                            'alpha' => '0.8'
                        ),
                        'validate' => 'colorrgba',
                    ),

                    array(
                        'id' => 'portfolio_basic_overlay_icon_color',
                        'type' => 'color',
                        'output' => array('.portfolio-item.basic .link'),
                        'title' => esc_html__('Portfolio Basic Icon Color', 'tower'),
                        'mode' => 'color',
                        'default' => '#232323',
                        'validate' => 'color',
                    ),

                    array( 
                        'id' => 'portfolio_basic_title',
                        'type' => 'typography',
                        'title' => esc_html__('Portfolio Basic Title Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>false,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'text-align' => true,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.portfolio-item.basic .show_text h5'),
                        'default' => array(
                            'color' => '#222',
                            'font-weight' => '500',
                            'text-transform' => 'uppercase',
                            'letter-spacing' => '0px',
                            'text-align' => 'left'
                        ),
                    ),

                    array( 
                        'id' => 'portfolio_basic_subtitle',
                        'type' => 'typography',
                        'title' => esc_html__('Portfolio Basic Subtitle Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>false,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>false, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'text-align' => true,
                        'text-transform' => false,
                        'units' => 'px', // Defaults to px
                        'output' => array('.portfolio-item.basic .show_text h6'),
                        'default' => array(
                            'color' => '#9b9b9b',
                            'font-weight' => '400',
                            'text-align' => 'center'
                        ),
                    ),

                    

                ),
                'subsection' => true,
            ));

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Elements Styling', 'tower'),
                'fields' => array(
                    array( 
                        'id' => 'toggle_title_typography',
                        'type' => 'typography',
                        'title' => esc_html__('Toggle title typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.accordion.style_2 .accordion-heading .accordion-toggle, .accordion.style_1 .accordion-heading .accordion-toggle'),
                        'default' => array(
                            'color' => '#545454',
                            'font-weight' => '500',
                            'font-size' => '16px',
                            'text-transform' => 'uppercase',
                            'letter-spacing' => '0px'
                        ),
                    ),
                    array(
                        'id' => 'toggle_active_color',
                        'type' => 'color',
                        'output' => array('.accordion.style_1 .accordion-heading.in_head .accordion-toggle, .accordion.style_2 .accordion-heading.in_head .accordion-toggle'),
                        'title' => esc_html__('Activated Toggle Font Color', 'tower'),
                        'mode' => 'color',
                        'default' => '#111111',
                        'validate' => 'color',
                    ),

                    array(
                        'id' => 'tab_bg_color',
                        'type' => 'color',
                        'title' => esc_html__('Classic Tab Element BG color', 'tower'),
                        'mode' => 'color',
                        'default' => '#f8f8f8',
                        'validate' => 'color',
                    ),

                    array( 
                        'id' => 'block_title_column_title',
                        'type' => 'typography',
                        'title' => esc_html__('Block Title Element (Column) Title', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true, 
                        'line-height' => true,
                        'preview' => false,
                        'text-align' => true,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.block_title.column_title h1'),
                        'default' => array(
                            'color' => '#222',
                            'font-weight' => '600',
                            'font-size' => '14px',
                            'text-transform' => 'uppercase',
                            'letter-spacing' => '',
                            'line-height' => '34px',
                            'text-align' => 'left'
                        ),
                    ),
                    
                    array( 
                        'id' => 'block_title_section_title',
                        'type' => 'typography',
                        'title' => esc_html__('Block Title Element (Section) Title', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'line-height' => true,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.block_title.section_title h1'),
                        'default' => array(
                            'color' => '#444444',
                            'font-size' => '38px',
                            'font-weight' => '600',
                            'text-transform' => 'capitalize',
                            'line-height' => '48px',
                            'letter-spacing' => '-3px'
                        ),
                    ),
                    
                    array( 
                        'id' => 'block_title_section_desc',
                        'type' => 'typography',
                        'title' => esc_html__('Block Title Element (Section) Desc', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>false, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'line-height' => true,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.block_title.section_title p'),
                        'default' => array(
                            'color' => '#585858',
                            'font-weight' => '300',
                            'text-transform' => '',
                            'line-height' => '25px',
                            'font-size' => '14px'
                        ),
                    ),

                    array( 
                        'id' => 'animated_counter_typ',
                        'type' => 'typography',
                        'title' => esc_html__('Animated Counters Typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'line-height' => true,
                        'text-align' => false,
                        'text-transform' => false,
                        'units' => 'px', // Defaults to px
                        'output' => array('.odometer'),
                        'default' => array(
                            'color' => '#444',
                            'font-weight' => '600',
                            'font-size' => '48px',
                            'line-height' => '48px',
                            'letter-spacing' => '-1px'
                        ),
                    ),
                    array( 
                        'id' => 'testimonial_text',
                        'type' => 'typography',
                        'title' => esc_html__('Testimonial typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>false, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => false,
                        'line-height' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.testimonial_carousel .item p'),
                        'default' => array(
                            'color' => '#666',
                            'font-weight' => '300',
                            'font-size' => '18px',
                            'line-height' => '30px'
                        ),
                    ),

                    array( 
                        'id' => 'textbar_title_typography',
                        'type' => 'typography',
                        'title' => esc_html__('Textbar title typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => array('.textbar h2'),
                        'default' => array(
                            'color' => '#222',
                            'font-weight' => '300',
                            'font-size' => '26px',
                            'text-transform' => 'none',
                            'letter-spacing' => '0px'
                        ),
                    ),
                    array(
                        'id' => 'contact_border',
                        'type' => 'color',
                        'output' => '',
                        'title' => esc_html__('Contact Form Elements Border', 'tower'),
                        'default' => '#ebebeb',
                        'validate' => 'color',
                    )
                ),
                'subsection' => true
            ));

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Buttons Styling', 'tower'),
                'fields' => array(
                    array(
                        'id'       => 'overall_button_style',
                        'type'     => 'select',
                        'multi'    => true,
                        'options'  => array(
                            'default' => 'Default (Border and Effect)',
                            'business' => 'Business',
                            'no_padding' => 'Without padding',
                            'rounded' => 'Rounded',
                            'big' => 'Big and Shadow',
                            'with_icon' => 'With Icon in the left',
                            'gradient' => 'Gradient'
                        ),
                        'default'  => array('default'),
                        'title'    => esc_html__('Overall Button Style', 'tower')
                    ),


                    array( 
                        'id' => 'button_typography',
                        'type' => 'typography',
                        'title' => esc_html__('Overall button typography', 'tower'),
                        'font-family' => false,
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-size'=>true,
                        'line-height'=>false, 
                        'font-weight' => true, 
                        'font-style' => false,
                        'letter-spacing'=>true, // Defaults to false
                        'color' => true, 
                        'preview' => false,
                        'text-align' => false,
                        'text-transform' => true,
                        'units' => 'px', // Defaults to px
                        'output' => '',
                        'default' => array(
                            'color' => '#222',
                            'font-weight' => '700',
                            'font-size' => '13px',
                            'text-transform' => 'uppercase',
                            'letter-spacing' => '0px'
                        )
                    ),
                    array(
                        'id' => 'button_background_color',
                        'type' => 'color_rgba',
                        'output' => '',
                        'title' => esc_html__('Overall button background', 'tower'),
                        'default'  => array(
                            'color' => '#ffffff',  
                            'alpha' => '0.00'
                        ),
                        'validate' => 'colorrgba'
                    ),
                    array(
                        'id' => 'button_border_color',
                        'type' => 'color_rgba',
                        'output' => '',
                        'title' => esc_html__('Overall button border', 'tower'),
                        'default'  => array(
                            'color' => '#444444', 
                            'alpha' => '0.2'
                        ),
                        'validate' => 'colorrgba'
                    ),
                    array(
                        'id' => 'button_hover_font_color',
                        'type' => 'color',
                        'output' => '',
                        'title' => esc_html__('Overall button hover Font Color', 'tower'),
                        'default' => '#ffffff',
                        'validate' => 'color'
                    ),

                    array(
                        'id' => 'button_hover_background',
                        'type' => 'color_rgba',
                        'output' => '',
                        'title' => esc_html__('Overall button hover bg', 'tower'),
                        'default'  => array(
                            'color' => '#e5af5a', 
                            'alpha' => '1.00'
                        ),
                        'validate' => 'colorrgba'
                    ), 

                    array(
                        'id' => 'button_hover_border',
                        'type' => 'color_rgba',
                        'output' => '',
                        'title' => esc_html__('Overall button hover border', 'tower'),
                        'default'  => array(
                            'color' => '#e5af5a', 
                            'alpha' => '1.00'
                        ),
                        'validate' => 'colorrgba'
                    ),

                    array(
                        'id' => 'button_light_font_color',
                        'type' => 'color',
                        'output' => '',
                        'title' => esc_html__('Light button Font Color', 'tower'),
                        'default' => '#222222',
                        'validate' => 'color'
                    ),

                    array(
                        'id' => 'button_light_background',
                        'type' => 'color_rgba',
                        'output' => '',
                        'title' => esc_html__('Light button bg', 'tower'),
                        'default'  => array(
                            'color' => '#ffffff', 
                            'alpha' => '1.00'
                        ),
                        'validate' => 'colorrgba'
                    ), 

                    array(
                        'id' => 'button_light_border',
                        'type' => 'color_rgba',
                        'output' => '',
                        'title' => esc_html__('Light button border', 'tower'),
                        'default'  => array(
                            'color' => '#ffffff', 
                            'alpha' => '1.00'
                        ),
                        'validate' => 'colorrgba'
                    ),

                    array(
                        'id' => 'button_light_hover_font_color',
                        'type' => 'color',
                        'output' => '',
                        'title' => esc_html__('Light button hover Font Color', 'tower'),
                        'default' => '#e5af5a',
                        'validate' => 'color'
                    ),

                    array(
                        'id' => 'button_light__hover_background',
                        'type' => 'color_rgba', 
                        'output' => '',
                        'title' => esc_html__('Light button hover bg', 'tower'),
                        'default'  => array(
                            'color' => '#ffffff', 
                            'alpha' => '1.00'
                        ),
                        'validate' => 'colorrgba'
                    ), 

                    array(
                        'id' => 'button_light_hover_border',
                        'type' => 'color_rgba',
                        'output' => '',
                        'title' => esc_html__('Light button hover border', 'tower'),
                        'default'  => array(
                            'color' => '#ffffff', 
                            'alpha' => '1.00'
                        ),
                        'validate' => 'colorrgba'
                    ),
                ),
                'subsection' => true
            ));     

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Shop Styling', 'tower'),
                'fields' => array(
                    
                    array(
                        'id' => 'shop_single_title',
                        'type' => 'typography',
                        'title' => esc_html__('Shop Single Product Title', 'tower'),
                        'compiler'=>false, // Use if you want to hook in your own CSS compiler
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-style'=>false, // Includes font-style and weight. Can use font-style or font-weight to declare
                        //'subsets'=>false, // Only appears if google is true and subsets not set to false
                        'font-size'=>false,
                        'font-family' => false,
                        'text-transform' => true,
                        'line-height'=>false,
                        //'word-spacing'=>true, // Defaults to false
                        'letter-spacing'=>true, // Defaults to false
                        'color'=>false,
                        //'preview'=>false, // Disable the previewer
                        'text-align' => false,
                        'font-weight' => true,
                        'all-styles' => true, // Enable all Google Font style/weight variations to be added to the page
                        'output' => array('.woocommerce #content div.product .product_title, .woocommerce div.product .product_title, .woocommerce-page #content div.product .product_title, .woocommerce-page div.product .product_title, .woocommerce ul.products li.product h6, .woocommerce-page ul.products li.product h6'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for single product title', 'tower'),
                        'default' => array(
                            'font-weight' => '700',
                            'letter-spacing' => '',
                            'text-transform' => 'uppercase'
                        ),
                    ),

                    array(
                        'id' => 'shop_product_overlay',
                        'type' => 'color_rgba',
                        'title' => esc_html__('Shop item overlay', 'tower'),
                        'mode' => 'background-color', 
                        'default'  => array(
                            'color' => '#222222', 
                            'alpha' => '0.8'
                        ),
                        'validate' => 'colorrgba',
                    ),
                ),
                'subsection' => true
            ));
                   
            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-text-width',
                'title' => esc_html__('Typography Options', 'tower'),
                'fields' => array(
                    array(
                        'id' => 'body_typography',
                        'type' => 'typography',
                        'title' => esc_html__('Body Font Style', 'tower'),
                        'compiler'=>false, 
                        'google' => true, 
                        'font-backup' => true,
                        'font-style'=>true, 
                        'line-height'=>true,
                        'text-align' => false,
                        'font-weight' => true,
                        'all-styles' => true,
                        'output' => array('body', '.block_title.section_title.inner-two_titles h5', '.portfolio-item.overlayed h6', '.header_page.with_subtitle.normal .titles h5', '.portfolio-item.basic .show_text h6'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for the body text', 'tower'),
                        'default' => array(
                            'color' => "#888888",
                            'font-family' => 'Raleway',
                            'google' => true,
                            'line-height' => '26px',
                            'font-size' => '14px',
                            'font-weight' => '400' 
                        ),
                    ),

                    
                    array(
                        'id' => 'headings_font_type',
                        'type' => 'typography',
                        'title' => esc_html__('Headings font type', 'tower'),
                        'google' => true, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-weight' => true,
                        'font-style' => true,
                        'subsets' => false,
                        'font-size' => false,
                        'line-height'=>false,
                        'color'=>false,
                        'font-family' => true,
                        'text-align' => false,
                        'all-styles' => true,
                        'compiler' => false,
                        'output' => array('h1,h2,h3,h4,h5,h6', '.skill_title', '.font_shortcode'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for the body text', 'tower'),
                        'default' => array(
                            'font-family' => 'Montserrat',
                            'google' => true,
                            'font-weight' => '600'
                        ),
                    ),


                    array(
                        'id' => 'heading_1_font',
                        'type' => 'typography',
                        'title' => esc_html__('Heading 1 Font style', 'tower'),
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-weight' => false,
                        'font-style' => false,
                        'line-height'=>true,
                        'color'=>false,
                        'font-family' => false,
                        'preview'=>false,
                        'text-align' => false,
                        'output' => array('h1'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for the h1 text', 'tower'),
                        'default' => array(
                            'line-height' => '34px',
                            'google' => true,
                            'font-size' => '28px'
                        ),
                    ),
                    array(
                        'id' => 'heading_2_font',
                        'type' => 'typography',
                        'title' => esc_html__('Heading 2 Font style', 'tower'),
                        //'compiler'=>true, // Use if you want to hook in your own CSS compiler
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-weight' => false,
                        'font-style' => false,
                        'line-height'=>true,
                        'color'=>false,
                        'font-family' => false,
                        'text-align' => false,
                        'preview'=>false,
                        'output' => array('h2'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for this heading', 'tower'),
                        'default' => array(
                            'line-height' => '30px',
                            'google' => true,
                            'font-size' => '24px'
                        ),
                    ),
                    array(
                        'id' => 'heading_3_font',
                        'type' => 'typography',
                        'title' => esc_html__('Heading 3 Font style', 'tower'),
                        //'compiler'=>true, // Use if you want to hook in your own CSS compiler
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-weight' => false,
                        'line-height'=>true,
                        'font-style' => false,
                        'color'=>false,
                        'preview'=>false,
                        'font-family' => false,
                        'text-align' => false,
                        'output' => array('h3'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for this heading', 'tower'),
                        'default' => array(
                            'line-height' => '26px',
                            'google' => true,
                            'font-size' => '18px'
                        ),
                    ),
                    array(
                        'id' => 'heading_4_font',
                        'type' => 'typography',
                        'title' => esc_html__('Heading 4 Font style', 'tower'),
                        //'compiler'=>true, // Use if you want to hook in your own CSS compiler
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-weight' => false,
                        'line-height'=>true,
                        'font-style' => false,
                        'color'=>false,
                        'font-family' => false,
                        'preview'=>false,
                        'text-align' => false,
                        'output' => array('h4'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for this heading', 'tower'),
                        'default' => array(
                            'line-height' => '24px',
                            'google' => true,
                            'font-size' => '15px'
                        ),
                    ),
                    array(
                        'id' => 'heading_5_font',
                        'type' => 'typography',
                        'title' => esc_html__('Heading 5 Font style', 'tower'),
                        //'compiler'=>true, // Use if you want to hook in your own CSS compiler
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-weight' => false,
                        'line-height'=>true,
                        'font-style' => false,
                        'color'=>false,
                        'font-family' => false,
                        'preview'=>false,
                        'text-align' => false,
                        'output' => array('h5'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for this heading', 'tower'),
                        'default' => array(
                            'line-height' => '22px',
                            'google' => true,
                            'font-size' => '14px'
                        ),
                    ),
                    array(
                        'id' => 'heading_6_font',
                        'type' => 'typography',
                        'title' => esc_html__('Heading 6 Font style', 'tower'),
                        //'compiler'=>true, // Use if you want to hook in your own CSS compiler
                        'google' => false, // Disable google fonts. Won't work if you haven't defined your google api key
                        'font-backup' => false, // Select a backup non-google font in addition to a google font
                        'font-weight' => false,
                        'line-height'=>true,
                        'font-style' => false,
                        'color'=>false,
                        'font-family' => false,
                        'text-align' => false,
                        'preview'=>false,
                        'output' => array('h6'), 
                        'units' => 'px',
                        'subtitle' => esc_html__('Select the appropiate font style for this heading', 'tower'),
                        'default' => array(
                            'line-height' => '20px',
                            'google' => true,
                            'font-size' => '13px'
                        ),
                    ),
                )
            ));

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-adjust-alt',
                'title' => esc_html__('Footer Options', 'tower'),
                'fields' => array(
                    array(
                        'id'       => 'footer_columns',
                        'type'     => 'image_select',
                        'title'    => esc_html__('Footer Columns', 'tower'), 
                        'subtitle' => esc_html__('Select how many columns do you want for the footer. Choose between 1, 2, 3 or 4 column layout.', 'tower'),
                        'options'  => array(
                            '1'      => array(
                                'alt'   => '1 Column', 
                                'img'   => ReduxFramework::$_url.'assets/img/1col.png'
                            ),
                            '2'      => array(
                                'alt'   => '2 Columns', 
                                'img'   => ReduxFramework::$_url.'assets/img/2-col-portfolio.png'
                            ),
                            '3'      => array(
                                'alt'   => '3 Columns', 
                                'img'  => ReduxFramework::$_url.'assets/img/3-col-portfolio.png'
                            ),
                            '4'      => array(
                                'alt'   => '4 Columns', 
                                'img'   => ReduxFramework::$_url.'assets/img/4-col-portfolio.png'
                            )
                        ),
                        'default' => '2'
                    ),
                    
                    array(
                        'id' => 'copyright_text',
                        'type' => 'editor',
                        'title' => esc_html__('Copyright Text in the end of footer', 'tower'),
                        'subtitle' => esc_html__('Text have to be placed in the copyright bar', 'tower'),
                        'default' => '@2019 Tower - Multi-Purpose theme from <a href="http://codeless.co">Code-less</a>, builded with <a href="#">Wordpress</a>, <a href="#">Visual Composer</a> and <a href="#">Redux</a>',
                    ),

                    array(
                        'id' => 'show_footer',
                        'type' => 'switch',
                        'title' => esc_html__('Show Footer', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),

                    array(
                        'id' => 'show_copyright',
                        'type' => 'switch',
                        'title' => esc_html__('Show Copyright', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),

                    array(
                        'id' => 'show_only_copyright',
                        'type' => 'switch',
                        'title' => esc_html__('Show Only Copyright', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 0,
                    ),

                )
            ));
            

            

            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-file-edit',
                'title' => esc_html__('Blog Config', 'tower'),
                'fields' => array(
                    array(
                        'id' => 'blog_style',
                        'type' => 'select',
                        'title' => esc_html__('Blog Style', 'tower'),
                        'subtitle' => esc_html__('Select the blog style to be used', 'tower'),
                        'options' => array('normal' => 'Normal', 'timeline' => 'Timeline', 'alternate' => 'Alternate', 'creative' => 'Creative', 'grid' => 'Masonry', 'fullscreen' => 'Fullscreen Innovative'), //Must provide key => value pairs for select options
                        'default' => 'creative'
                    ),

                    array(
                        'id' => 'blog_grid_col',
                        'title' => esc_html__( 'Blog Masonry Columns', 'tower' ),
                        'desc' => 'Number of columns for the layout',
                        'type' => 'image_select',
                        'options'  => array(
                                '2'      => array(
                                    'alt'   => '2 Columns', 
                                    'img'   => ReduxFramework::$_url.'assets/img/2-col-portfolio.png'
                                ),
                                '3'      => array(
                                    'alt'   => '3 Columns', 
                                    'img'  => ReduxFramework::$_url.'assets/img/3-col-portfolio.png'
                                ),
                                '4'      => array(
                                    'alt'   => '4 Columns', 
                                    'img'   => ReduxFramework::$_url.'assets/img/4-col-portfolio.png'
                                ),
                            ),
                        'default' => '3',
                        'required' => array('blog_style', 'equals', 'grid')
                    ),

                    array(
                        'title'     => esc_html__( 'Layout', 'tower' ),
                        'desc'      => esc_html__( 'Select main content and sidebar arrangement.', 'tower' ),
                        'id'        => 'bloglayout',
                        'default'   => 'sidebar_right',
                        'type'      => 'image_select',
                        'customizer'=> array(),
                        'options'   => array( 
                            'fullwidth'     => ReduxFramework::$_url . 'assets/img/1c.png',
                            'sidebar_right' => ReduxFramework::$_url . 'assets/img/2cr.png',
                            'sidebar_left'  => ReduxFramework::$_url . 'assets/img/2cl.png'
                        )
                    ),

                    array(
                        'title'     => esc_html__( 'Single Post Layout', 'tower' ),
                        'desc'      => esc_html__( 'Select the default single post sidebar position', 'tower' ),
                        'id'        => 'singlebloglayout',
                        'default'   => 'sidebar_right',
                        'type'      => 'image_select',
                        'customizer'=> array(),
                        'options'   => array( 
                            'fullwidth'     => ReduxFramework::$_url . 'assets/img/1c.png',
                            'sidebar_right' => ReduxFramework::$_url . 'assets/img/2cr.png',
                            'sidebar_left'  => ReduxFramework::$_url . 'assets/img/2cl.png'
                        )
                    ),
                    array(
                        'id' => 'post_like',
                        'type' => 'switch',
                        'title' => esc_html__('Active Post Like', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),

                    array(
                        'id' => 'social_shares',
                        'type' => 'switch',
                        'title' => esc_html__('Social Shares on Posts', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 0,
                    ),

                    array(
                        'id' => 'blog_pagination',
                        'type' => 'select',
                        'title' => esc_html__('Select the pagination method', 'tower'),
                        'options' => array('no_pagination' => 'Without pagination', 'with_pagination' => 'With Pagination', 'infinite_scroll' => 'Infinite Scroll'),
                        'default' => 'with_pagination'
                    ),

                    array(
                        'id' => 'blog_info_author',
                        'type' => 'switch',
                        'title' => esc_html__('Show author at blog post', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),
                    array(
                        'id' => 'blog_info_date',
                        'type' => 'switch',
                        'title' => esc_html__('Show date at blog post', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),
                    array(
                        'id' => 'blog_info_comments',
                        'type' => 'switch',
                        'title' => esc_html__('Show comments count at blog post', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),
                    array(
                        'id' => 'blog_info_tags',
                        'type' => 'switch',
                        'title' => esc_html__('Show tags at blog post', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),

                )
            ));

            
            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-view-mode',
                'title' => esc_html__('Portfolio Config', 'tower'),
                'fields' => array(
                    array(
                        'id' => 'portfolio_slug',
                        'type' => 'text',
                        'title' => esc_html__('Portfolio Slug', 'tower'),
                        'default' => 'codeless_portfolio'
                    ),
                    array(
                        'id'=>'single_portfolio_custom_params',
                        'type' => 'multi_text',
                        'title' => esc_html__('Custom fields Parameters', 'tower'),
                        'subtitle' => esc_html__('Create unlimited custom fields. Add values in respetive single portfolio', 'tower') 
                    ),
                    array(
                        'id' => 'portfolio_post_like',
                        'type' => 'switch',
                        'title' => esc_html__('Active Portfolio Item Like', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 0,
                    ),

                    array(
                        'id' => 'portfolio_remove_magnifier',
                        'type' => 'switch',
                        'title' => esc_html__('Remove the Magnifier Icon', 'tower'),
                        'subtitle' => esc_html__('Disable the magnifier icon from portfolio type Basic', 'tower'),
                        "default" => 0,
                    ),
                )
            ));


            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-fullscreen',
                'title' => esc_html__('Layout', 'tower'),
                'fields' => array(
                    array(
                        'id' => 'site_layout',
                        'type' => 'select',
                        'title' => esc_html__('Overall site layout', 'tower'),
                        'subtitle' => esc_html__('Select overall ste pages layout', 'tower'),
                        'options' => array('fullwidth' => 'Fullwidth', 'boxed' => 'Boxed'), //Must provide key => value pairs for select options
                        'default' => 'fullwidth'
                    ),

                    array(
                        'title'     => esc_html__( 'Pages Default Layout', 'tower' ),
                        'desc'      => esc_html__( 'Select default layout for pages. You can overwrite it in Page Options', 'tower' ),
                        'id'        => 'page_overall_layout',
                        'default'   => 'fullwidth',
                        'type'      => 'image_select',
                        'customizer'=> array(),
                        'options'   => array( 
                            'fullwidth'     => ReduxFramework::$_url . 'assets/img/1c.png',
                            'sidebar_right' => ReduxFramework::$_url . 'assets/img/2cr.png',
                            'sidebar_left'  => ReduxFramework::$_url . 'assets/img/2cl.png'
                        )
                    ),
                    

                    array(
                        'id' => 'page_container_width',
                        'type' => 'dimensions', 
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                        'width' => true,
                        'height' => false,
                        'title' => esc_html__('Page Container Width', 'tower'),
                        'subtitle' => esc_html__('units: px', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'default' => array('width' => '1100px')
                    ),

                    array(
                        'id' => 'page_container_width_percent',
                        'type' => 'dimensions',
                        'units' => '%', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                        'width' => true,
                        'height' => false,
                        'title' => esc_html__('Page Container Width with percentage', 'tower'),
                        'subtitle' => esc_html__('units: px', 'tower'),
                        'desc' => esc_html__('If you set the width in percentage, the page container width in pixel should be used as max-width', 'tower'),
                        'default' => array('width' => '87%')
                    ),

                    array(
                        'id' => 'boxed_container_width',
                        'type' => 'dimensions', 
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                        'width' => true,
                        'height' => false,
                        'title' => esc_html__('Boxed Container Width', 'tower'),
                        'subtitle' => esc_html__('units: px', 'tower'),
                        'desc' => esc_html__('', 'tower'),
                        'required' => array('site_layout', 'equals', 'boxed'),
                        'default' => array('width' => '1100px'),

                    ),

                    array(
                        'id' => 'boxed_container_width_percent',
                        'type' => 'dimensions',
                        'units' => '%', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                        'width' => true,
                        'height' => false,
                        'title' => esc_html__('Boxed Container Width with percentage', 'tower'),
                        'subtitle' => esc_html__('units: px', 'tower'),   
                        'required' => array('site_layout', 'equals', 'boxed'),
                        'desc' => esc_html__('If you set the width in percentage, the boxed container width in pixel should be used as max-width', 'tower'),
                        'default' => array('width' => '87%')
                    ),

                    array(
                        'title'=> esc_html__( 'Boxed Container Margin', 'tower' ),
                        'desc' => esc_html__( 'Boxed Container Top/Bottom Margin', 'tower' ),
                        'id'   => 'boxed_container_margin',
                        'type' => 'spacing',
                        'mode' => 'margin', // absolute, padding, margin, defaults to padding
                        'right' => false, // Disable the right
                        'left' => false, // Disable the left
                        //'all' => true, // Have one field that applies to all
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        //'display_units' => 'false', // Set to false to hide the units if the units are specified
                        'default' => array('margin-bottom' => '30px', 'margin-top' => '30px'),
                        'required' => array('site_layout', 'equals', 'boxed')
                    ),

                    array(
                        'id' => 'boxed_shadow',
                        'type' => 'switch',
                        'title' => esc_html__('Boxed Container Shadow', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        'required' => array('site_layout', 'equals', 'boxed'),
                        "default" => 1,
                    ),

                    array(
                        'id'       => 'boxed_border',
                        'type'     => 'border',
                        'title'    => esc_html__('Boxed Container Border', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        'output'   => array('.boxed_layout'),
                        'all'      => true,
                        'color'    => true,
                        'style'    => true, 
                        'required' => array('site_layout', 'equals', 'boxed'),
                        'desc'     => esc_html__('Add Border for boxed container', 'tower'),
                        'default'  => array(
                            'color'  => '#e7e7e7', 
                            'border-style'  => 'solid',
                            'border'    => '0px'
                        )
                    ),

                    array(
                        'id' => 'extra_navigation',
                        'type' => 'switch',
                        'title' => esc_html__('Extra Side Navigation', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 1,
                    ),

                    array(
                        'title'     => esc_html__( 'Extra Navigation Position', 'tower' ),
                        'desc'      => esc_html__( 'Select the default single post sidebar position', 'tower' ),
                        'id'        => 'extra_navigation_position',
                        'default'   => 'right',
                        'type'      => 'image_select',
                        'customizer'=> array(), 
                        'options'   => array( 
                            'left'     => ReduxFramework::$_url . 'assets/img/2cl.png',
                            'right' => ReduxFramework::$_url . 'assets/img/2cr.png'
                        ),
                        'required' => array('extra_navigation', 'equals', 1),
                    ),

                    array(
                        'title'=> esc_html__( 'Page Builder Row Margin Bottom', 'tower' ),
                        'desc' => esc_html__( 'Margin bottom for the ROW in Page builder', 'tower' ),
                        'id'   => 'row_margin_bottom',
                        'type' => 'spacing',
                        'output' => array('.wpb_row.section-style, .wpb_row.standard_section'),
                        'mode' => 'margin', // absolute, padding, margin, defaults to padding
                        'top' => false, // Disable the top
                        'right' => false, // Disable the right
                        'bottom' => true, // Disable the bottom
                        'left' => false, // Disable the left
                        //'all' => true, // Have one field that applies to all
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        //'display_units' => 'false', // Set to false to hide the units if the units are specified
                        'default' => array('margin-bottom' => '90px')
                    ),

                    array(
                        'title'=> esc_html__( 'Inner Page Content Padding', 'tower' ),
                        'desc' => esc_html__( 'Change padding of the inner page content', 'tower' ),
                        'id'   => 'content_padding',
                        'type' => 'spacing',
                        'output' => array('#content'), 
                        'mode' => 'padding', // absolute, padding, margin, defaults to padding
                        'top' => true, // Disable the top
                        'right' => false, // Disable the right
                        'bottom' => true, // Disable the bottom
                        'left' => false, // Disable the left
                        //'all' => true, // Have one field that applies to all
                        'units' => 'px', // You can specify a unit value. Possible: px, em, %
                        //'units_extended' => 'true', // Allow users to select any type of unit
                        //'display_units' => 'false', // Set to false to hide the units if the units are specified
                        'default' => array('padding-bottom' => '90px','padding-top' => '90px')
                    ),

                    array(
                        'id' => 'outter_padding',
                        'type' => 'switch',
                        'title' => esc_html__('Add a outter padding', 'tower'),
                        'subtitle' => esc_html__('', 'tower'),
                        "default" => 0,
                    ),
                    
                )
            ));


            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-heart',
                'title' => esc_html__('Clients', 'tower'),
                'fields' => array(
                    array(
                        'id'       => 'clients_dark',
                        'type'     => 'slides',
                        'title'    => esc_html__('Add/Edit Clients Dark Version', 'tower'),
                        'subtitle' => esc_html__('Upload clients logo here', 'tower')
                    ),

                    array(
                        'id'       => 'clients_light',
                        'type'     => 'slides',
                        'title'    => esc_html__('Add/Edit Clients Light Version', 'tower'),
                        'subtitle' => esc_html__('Upload clients logo here', 'tower')
                    ),

                )
            ));


            Redux::setSection( $opt_name, array(
                'icon' => 'el-icon-twitter',
                'title' => esc_html__('Social Media', 'tower'),
                'fields' => array(
                    array(
                        'id'       => 'facebook',
                        'type'     => 'text',
                        'title'    => esc_html__('Facebook Link', 'tower')
                    ),
                    array(
                        'id'       => 'twitter',
                        'type'     => 'text',
                        'title'    => esc_html__('Twitter Link', 'tower')
                    ),
                    array(
                        'id'       => 'flickr',
                        'type'     => 'text',
                        'title'    => esc_html__('Flickr Link', 'tower')
                    ),
                    array(
                        'id'       => 'foursquare',
                        'type'     => 'text',
                        'title'    => esc_html__('Foursquare Link', 'tower')
                    ),
                    array(
                        'id'       => 'google',
                        'type'     => 'text',
                        'title'    => esc_html__('Google Plus Link', 'tower')
                    ),
                    array(
                        'id'       => 'dribbble',
                        'type'     => 'text',
                        'title'    => esc_html__('Dribbble Link', 'tower')
                    ),
                    array(
                        'id'       => 'linkedin',
                        'type'     => 'text',
                        'title'    => esc_html__('Linkedin Link', 'tower')
                    ),

                    array(
                        'id'       => 'youtube',
                        'type'     => 'text',
                        'title'    => esc_html__('Youtube Link', 'tower')
                    ),

                    array(
                        'id'       => 'instagram',
                        'type'     => 'text',
                        'title'    => esc_html__('Instagram Link', 'tower')
                    ),

                    array(
                        'id'       => 'pinterest',
                        'type'     => 'text',
                        'title'    => esc_html__('Pinterest Link', 'tower')
                    ),

                    array(
                        'id'       => 'email',
                        'type'     => 'text',
                        'title'    => esc_html__('Email Link', 'tower')
                    ),
                )
            ));

            Redux::setSection( $opt_name, array( 
                'icon' => 'el-icon-indent-right',
                'title' => esc_html__('Custom Sidebars', 'tower'),
                'fields' => array(
                    array(
                        'id'       => 'pages_sidebar',
                        'type'     => 'select',
                        'multi'    => true,
                        'data'     => 'pages',
                        'title'    => esc_html__('Pages custom sidebars', 'tower'),
                        'subtitle' => esc_html__('Select all pages that you want a custom sidebar (widgetized area)', 'tower')
                    ),

                    array(
                        'id'       => 'categories_sidebar',
                        'type'     => 'select',
                        'multi'    => true,
                        'data'     => 'categories',
                        'title'    => esc_html__('Categories custom sidebars', 'tower'),
                        'subtitle' => esc_html__('Select all categories that you want a custom sidebar (widgetized area)', 'tower')
                    ),

                )
            ));

              if(!defined('CODELESS_BASE_URL' ) ) define( 'CODELESS_BASE_URL', get_template_directory_uri().'/'); 

            Redux::setSection( $opt_name, array( 
                'icon' => 'el-icon-magic',
                'title' => esc_html__('Import / Export (Dummy Data)', 'tower'),
                'fields' => array(
                    array(
                        'id'       => 'codeless_import_export',
                        'type'     => 'codeless_import', 
                        'data'     => array(
                            array('name' => 'Default', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/default.jpg', 'folder' => 'default', 'parts' => '1', 'zip' => 'default'),
                            array('name' => 'Fresh Actual', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/creative_new.jpg', 'folder' => 'creative_new', 'parts' => '1'),
                            array('name' => 'Business Landing', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/business_landing.jpg', 'folder' => 'business_landing', 'parts' => '1'),
                            
                            array('name' => 'Business', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/business.jpg', 'folder' => 'business', 'parts' => '1'),
                            array('name' => 'Agency', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/agency.jpg', 'folder' => 'agency', 'parts' => '1'),
                            array('name' => 'Business Revolution', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/business2.jpg', 'folder' => 'business2', 'parts' => '1'),
                            array('name' => 'Business Modern', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/business_modern.jpg', 'folder' => 'business_modern', 'parts' => '1'),
                            array('name' => 'Business Clean', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/business_clean.jpg', 'folder' => 'business_clean', 'parts' => '1'),

                            array('name' => 'Fullscreen Agency', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/fullscreen.jpg', 'folder' => 'agency_fullscreen', 'parts' => '1', 'zip' => 'default'),
                            array('name' => 'Corporate', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/corporate.jpg', 'folder' => 'corporate', 'parts' => '1', 'zip' => 'default'),


                            array('name' => 'Creative', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/creative.jpg', 'folder' => 'creative', 'parts' => '1'),
                            array('name' => 'Digital Agency', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/digital_agency.jpg', 'folder' => 'digital_agency', 'parts' => '1', 'zip' => 'default'),
                            array('name' => 'Fullscreen Video', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/fullscreen_video.jpg', 'folder' => 'fullscreen_video', 'parts' => '1', 'zip' => 'default'),

                            
                            array('name' => 'Left Agency', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/left_agency.jpg', 'folder' => 'left_agency', 'parts' => '1',  'zip' => 'default'),
                            array('name' => 'Construction', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/construction.jpg', 'folder' => 'construction', 'parts' => '1'),
                            array('name' => 'Masonry Portfolio', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/masonry_portfolio.jpg', 'folder' => 'masonry_portfolio', 'parts' => '1'),
                            array('name' => 'Shop', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/shop.jpg', 'folder' => 'shop', 'parts' => '1'),
                            array('name' => 'Minimal', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/minimal.jpg', 'folder' => 'minimal', 'parts' => '1'),
                            array('name' => 'Micro', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/micro.jpg', 'folder' => 'micro', 'parts' => '1'),
                            array('name' => 'Seo', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/seo.jpg', 'folder' => 'seo', 'parts' => '1'),
                            array('name' => 'Fullscreen Portfolio', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/fullscreen_portfolio.jpg', 'folder' => 'fullscreen', 'parts' => '1'),
                            array('name' => 'Portfolio photography', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/left_portfolio.jpg', 'folder' => 'left_portfolio', 'parts' => '1'),
                            array('name' => 'Portfolio FullWidth', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/fullwidth_portfolio.jpg', 'folder' => 'fullwidth_portfolio', 'parts' => '1'),
                            array('name' => 'Sliding', 'image' => CODELESS_BASE_URL . 'includes/dummy_data/img/sliding.jpg', 'folder' => 'sliding', 'parts' => '1'),
        
                        ),
                        'default' => 'default',
                        'title'    => esc_html__('Codeless Import', 'tower'),
                        'subtitle' => esc_html__('', 'tower')
                    )
                )
            ));


            if (file_exists(trailingslashit(dirname(__FILE__)) . 'README.html')) {
                $tabs['docs'] = array(
                    'icon' => 'el-icon-book',
                    'title' => esc_html__('Documentation', 'tower'),
                    'content' => nl2br(wp_remote_fopen(trailingslashit(dirname(__FILE__)) . 'README.html'))
                );
            }