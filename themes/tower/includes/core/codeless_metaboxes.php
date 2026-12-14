<?php

// At the top of the file, add required WordPress functions
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Add required WordPress functions
require_once(ABSPATH . 'wp-includes/l10n.php');
require_once(ABSPATH . 'wp-includes/pluggable.php');

// Add Redux Framework class check
if (!class_exists('ReduxFramework')) {
    return;
}

// Initialize $cl_redata with defaults
global $cl_redata;
if (!isset($cl_redata)) {
    $cl_redata = array(
        'page_header_bool' => 0,
        'page_header_height' => array(),
        'page_header_style' => '',
        'page_header_breadcrumbs' => '',
        'page_header_f_color' => '',
        'page_header_background' => array(),
        'page_content_background' => ''
    );
}

// You may replace $redux_opt_name with a string if you wish. If you do so, change loader.php
// as well as all the instances below.
$redux_opt_name = "cl_redata";


/*--------------------------------------SINGLE PORTFOLIO METABOXES------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/

if ( !function_exists( "cl_add_single_portfolio_metaboxes" ) ):
    function cl_add_single_portfolio_metaboxes($metaboxes) {
        global $cl_redata;
        $custom_fieldss = isset( $cl_redata['single_portfolio_custom_params'] ) ? $cl_redata['single_portfolio_custom_params']: array();

        $portfolio_options = array();

        $page_style = array(
            'title'         => esc_html__('Page Style', 'tower'),
            'icon_class'    => 'icon-large',
            'icon'          => 'el-icon-home',
            'fields'        => array(
                array(
                    'id' => 'single_custom_link_switch',
                    'type' => 'switch',
                    'title' => esc_html__('Overwrite the link with your custom link', 'tower'),
                    'default' => 0// 1 = on | 0 = off
                ),
                array(
                    'id' => 'single_custom_link',
                    'title' => esc_html__( 'Add Custom Link', 'tower' ),
                    'type' => 'text',
                    'required' => array('single_custom_link_switch', '=', 1 )
                ), 
                array(
                    'id' => 'single_portfolio_style',
                    'title' => esc_html__( 'Select the style of the single portfolio', 'tower' ),
                    'desc' => 'Please select the style for the portfolio',
                    'type' => 'select',
                    'multi' => false,
                    'default' => 'container',
                    'options' => array('gallery' => 'Gallery Grid', 'floating' => 'Floating Sidebar', 'fullwidth' => 'Fullwidth Slider / Image / Video', 'container' => 'In Container Slider / Image / Video')
                ),
                array(
                    'id' => 'single_portfolio_content_position_floating',
                    'title' => esc_html__( 'Content Position', 'tower' ),
                    'desc' => 'Select the position for the content',
                    'type' => 'select',
                    'options' => array('left' => 'Left', 'right' => 'Right'),
                    'default' => 'right',
                    'required' => array('single_portfolio_style','=', 'floating')
                ),
                array(
                    'id' => 'single_portfolio_content_position_container',
                    'title' => esc_html__( 'Content Position', 'tower' ),
                    'desc' => 'Select the position for the content',
                    'type' => 'select',
                    'options' => array('left' => 'Left', 'right' => 'Right', 'bottom' => 'Bottom'),
                    'default' => 'right',
                    'required' => array('single_portfolio_style','=', 'container')
                ),
                array(
                    'id' => 'single_portfolio_media',
                    'title' => esc_html__( 'Media Type', 'tower' ),
                    'desc' => 'use feature image, video or slideshow. If you choose slideshow, add images in the gallery below',
                    'type' => 'select',
                    'options' => array('featured' => 'Featured Image', 'video' => 'Video', 'slideshow' => 'Slideshow'),
                    'default' => 'featured',
                    'required' => array('single_portfolio_style', '=', array('fullwidth', 'container') )
                ),
                array(
                    'id' => 'single_portfolio_video',
                    'title' => esc_html__( 'Video', 'tower' ),
                    'desc' => 'Youtube or vimeo video link or iframe',
                    'type' => 'text',
                    'required' => array('single_portfolio_media', '=', 'video' )
                ), 

                array(
                    'id' => 'single_portfolio_gallery',
                    'type' => 'slides',
                    'title' => esc_html__('Add/Edit Slides', 'tower'),
                    'subtitle' => esc_html__('Add new or edit existing slider images', 'tower'),
                    
                ),

                array(
                    'id' => 'single_portfolio_active_comments',
                    'type' => 'switch',
                    'title' => esc_html__('Switch On if you want comments functionality', 'tower'),
                    'default' => 0// 1 = on | 0 = off
                ),


                array(
                    'id' => 'use_as_text_block',
                    'type' => 'switch',
                    'title' => esc_html__('Use this item as text block in masonry element style', 'tower'),
                    'default' => 0// 1 = on | 0 = off
                ),


                 
            ),
        );
        $description_fields = codeless_getPortfolioFields();

        $custom_fields = array(
            'title'         => esc_html__('Custom Fields', 'tower'),
            'icon_class'    => 'icon-large',
            'icon'          => 'el-icon-home',
            'fields'        => array(
                array(
                    'id'=>'single_portfolio_custom_fields',
                    'type' => 'multi_text',
                    'title' => esc_html__('Custom fields Values', 'tower'),
                    'subtitle' => esc_html__('Create unlimited custom fields in Theme Options. Leave empty if you dont want to display this custom field', 'tower').'<br /><br />Fields:<br />'.trim($description_fields)
                ),
                 
            ),
        );


        $portfolio_options[] = $page_style;
        $portfolio_options[] = $custom_fields;


        $metaboxes[] = array(
            'id'            => 'portfolio-options',
            'title'         => esc_html__( 'Single Portfolio Options', 'tower' ),
            'post_types'    => array( 'portfolio'),
            'position'      => 'normal', // normal, advanced, side
            'priority'      => 'high', // high, core, default, low
            'sidebar'       => false, // enable/disable the sidebar in the normal/advanced positions
            'sections'      => $portfolio_options,
        );
        return $metaboxes;
    }
    add_action('redux/metaboxes/'.$redux_opt_name.'/boxes', 'cl_add_single_portfolio_metaboxes');
endif;

/*--------------------------------------END SINGLE PORTFOLIO METABOXES--------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/




/*--------------------------------------PORTFOLIO METABOXES-------------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/

if ( !function_exists( "cl_add_portfolio_metaboxes" ) ):
    function cl_add_portfolio_metaboxes($metaboxes) {
        
        $portfolio_options = array();

        $portfolio_options[] = array(
            //'title'         => esc_html__('General Settings', 'tower'),
            'icon_class'    => 'icon-large',
            'icon'          => 'el-icon-home',
            'fields'        => array(
                array(
                    'id' => 'portfolio_categories',
                    'title' => esc_html__( 'Portfolio Categories', 'tower' ),
                    'desc' => 'Please select the categories of portfolio items to connect with this page',
                    'type' => 'select',
                    'multi' => true,
                    'data' => 'categories',
                    'args' => array('orderby'=>'name', 'hide_empty'=> 0, 'taxonomy' => 'portfolio_entries')
                ),
                array(
                    'id' => 'portfolio_mode',
                    'title' => esc_html__( 'Portfolio Mode', 'tower' ),
                    'desc' => 'Select one mode to display items',
                    'type' => 'select',
                    'options' => array('grid' => 'Grid', 'masonry' => 'masonry'),
                    'default' => 'grid'
                ),
                array(
                    'id' => 'portfolio_columns',
                    'title' => esc_html__( 'Portfolio Columns', 'tower' ),
                    'desc' => 'Number of columns for the layout',
                    'type' => 'image_select',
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
                            ),
                            '5'      => array(
                                'alt'   => '5 Columns', 
                                'img'   => ReduxFramework::$_url.'assets/img/5-col-portfolio.png'
                            )
                        ),
                    'default' => '3'
                ),
                array(
                    'id' => 'portfolio_style',
                    'title' => esc_html__( 'Portfolio Style', 'tower' ),
                    'desc' => 'Select one style to display items',
                    'type' => 'select',
                    'options' => array('overlayed' => 'Overlayed with base color and zoom effect', 'grayscale' => 'Grayscale (Colored on hover)', 'basic' => 'Basic with Title and Description', 'chrome' => 'With Chrome Browser PNG'),
                    'default' => 'overlayed'
                ),
                array(
                    'id' => 'portfolio_layout',
                    'title' => esc_html__( 'Portfolio Layout', 'tower' ),
                    'desc' => 'The grid layout',
                    'type' => 'select',
                    'options' => array('in_container' => 'Centered grid in container', 'fullwidth' => 'Fullwidth'),
                    'default' => 'in_container'
                ),
                array(
                    'id' => 'portfolio_space',
                    'title' => esc_html__( 'Portfolio Space', 'tower' ),
                    'desc' => 'Space beetwen portfolio items',
                    'type' => 'select',
                    'options' => array( 'normal' => 'Normal grid space', 'no_space' => 'Without space'),
                    'default' => 'normal'
                ),
                array(
                    'id' => 'portfolio_content',
                    'title' => esc_html__( 'Portfolio Content Position', 'tower' ),
                    'desc' => 'Add this page content (Visual Composer Content) on top or bottom of grid ?',
                    'type' => 'select',
                    'options' => array('top' => 'Top', 'bottom' => 'Bottom'),
                    'default' => 'top'
                ),
                array(
                    'id' => 'portfolio_pagination',
                    'type' => 'select',
                    'title' => esc_html__('Select the pagination method', 'tower'),
                    'options' => array('no_pagination' => 'Without pagination', 'with_pagination' => 'With Pagination'),
                    'default' => 'with_pagination'
                )
            ),
        );


        $metaboxes[] = array(
            'id'            => 'portfolio-options',
            'title'         => esc_html__( 'Portfolio Options', 'tower' ),
            'post_types'    => array( 'page'),
            'page_template' => array('portfolio.php'),
            'position'      => 'normal', // normal, advanced, side
            'priority'      => 'high', // high, core, default, low
            'sidebar'       => false, // enable/disable the sidebar in the normal/advanced positions
            'sections'      => $portfolio_options,
        );
        return $metaboxes;
    }
    add_action('redux/metaboxes/'.$redux_opt_name.'/boxes', 'cl_add_portfolio_metaboxes');
endif;

/*--------------------------------------END PORTFOLIO METABOXES---------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/


/*------------------------------------------LAYOUT OPTIONS--------------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/

if ( !function_exists( "cl_add_layout_metaboxes" ) ):
    function cl_add_layout_metaboxes($metaboxes) {
        
        $layoutOptions = array();
        $layoutOptions[] = array(
            //'title' => esc_html__('Home Settings', 'tower'),
            'icon_class' => 'icon-large',
            'icon' => 'el-icon-home',
            'fields' => array(
                array(
                    'id' => 'overwrite_layout',
                    'type' => 'switch',
                    'title' => esc_html__('Overwrite the default post layout', 'tower'),
                    'subtitle' => esc_html__('Do you want to overwrite the default layout for this post?', 'tower'),
                    'default' => 0// 1 = on | 0 = off
                ),
                array(
                    'title'     => esc_html__( 'Layout', 'tower' ),
                    'desc'      => esc_html__( 'Select main content and sidebar arrangement.', 'tower' ),
                    'id'        => 'layout',
                    'default'   => 'fullwidth',
                    'type'      => 'image_select',
                    'customizer'=> array(),
                    'options'   => array( 
                        'fullwidth'     => ReduxFramework::$_url . 'assets/img/1c.png',
                        'sidebar_right' => ReduxFramework::$_url . 'assets/img/2cr.png',
                        'sidebar_left'  => ReduxFramework::$_url . 'assets/img/2cl.png',
                        'dual'          => ReduxFramework::$_url . 'assets/img/dual.png'
                    ),
                    'required' => array('overwrite_layout', 'equals', 1)
                ),

                array(
                    'id' => 'left_sidebar_dual',
                    'type' => 'select',
                    'title' => esc_html__('Left Sidebar', 'tower'),
                    'subtitle' => esc_html__('', 'tower'),
                    'data' => 'sidebar',
                    'required' => array('layout','=','dual')
                ),

                array(
                    'id' => 'right_sidebar_dual',
                    'type' => 'select',
                    'title' => esc_html__('Right Sidebar', 'tower'),
                    'subtitle' => esc_html__('', 'tower'),
                    'data' => 'sidebar',
                    'required' => array('layout','=','dual')
                ),


            )
        );
      
        $metaboxes[] = array(
            'id' => 'demo-layout2',
            //'title' => esc_html__('Cool Options', 'tower'),
            'post_types' => array('page', 'post'),
            //'page_template' => array('page-test.php'),
            //'post_format' => array('image'),
            'position' => 'side', // normal, advanced, side
            'priority' => 'high', // high, core, default, low
            'sections' => $layoutOptions
        );
        return $metaboxes;
    }
    add_action('redux/metaboxes/'.$redux_opt_name.'/boxes', 'cl_add_layout_metaboxes');
endif;

/*------------------------------------------END LAYOUT OPTIONS----------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/

/*-----------------------------------------------------------------------GENERAL SETTINGS----------------------------------------------------------------*/
/*-------------------------------------------------------------------------------------------------------------------------------------------------------*/

if ( !function_exists( "cl_add_general_metaboxes" ) ):
    function cl_add_general_metaboxes($metaboxes) {
        global $cl_redata;
        $sections = array();

        /*----------------------------------------------PAGE HEADER-------------------------------------------------*/
        /*----------------------------------------------------------------------------------------------------------*/

        $page_header_section = array(
            'title' => esc_html__('Page Header Options', 'tower'),
            'desc' => esc_html__('In this section you can create custom page header only for this page. If you want to change or to view the default page header options', 'tower').' <a href="'.admin_url().'admin.php?page=_options&tab=2">click here</a>',
            'icon' => 'el-icon-home',
            'fields' => array(  

                            array(
                                'id' => 'page_header_overwrite',
                                'type' => 'switch',
                                'title' => esc_html__('Overwrite the default page options', 'tower'),
                                'subtitle' => esc_html__('Do you want to overwrite the default page options in Theme Options ?', 'tower'),
                                'default' => 0// 1 = on | 0 = off
                            ),

                            array(
                                'id' => 'page_header_bool',
                                'type' => 'switch',
                                'title' => esc_html__('Active Page Header', 'tower'),
                                'subtitle' => esc_html__('Switch On to enable page header for pages, posts (For each post or page you can add custom options)', 'tower'),
                                'default' => $cl_redata['page_header_bool'],// 1 = on | 0 = off
                                'required' => array('page_header_overwrite','=','1')
                            ),

                            array(
                                'id' => 'page_header_height',
                                'type' => 'dimensions',
                                'output' => array('.header_page'),
                                'units' => 'px', // You can specify a unit value. Possible: px, em, %
                                //'units_extended' => 'true', // Allow users to select any type of unit
                                'width' => false,
                                'title' => esc_html__('Page Header Height', 'tower'),
                                'subtitle' => esc_html__('units: px', 'tower'),
                                'desc' => esc_html__('', 'tower'),
                                'default' => $cl_redata['page_header_height'],
                                'required' => array('page_header_overwrite','=','1')
                            ),

                            array(
                                'id' => 'page_header_style',
                                'type' => 'select',
                                'title' => esc_html__('Page header style', 'tower'),
                                'subtitle' => esc_html__('Select the style for the default page header', 'tower'),
                                'options' => array('normal' => 'Basic (Title & Subtitle in Left)', 'centered' => 'Centered'), //Must provide key => value pairs for select options
                                'default' =>  $cl_redata['page_header_style'],
                                'required' => array('page_header_overwrite','=','1')
                            ),

                            array(
                                'id' => 'page_header_breadcrumbs',
                                'type' => 'select',
                                'title' => esc_html__('Breadcrubms Style', 'tower'),
                                'subtitle' => esc_html__('Select the style for breadcrumbs', 'tower'),
                                'options' => array('normal' => 'Small breadcrumbs in the right (Only with the basic style)', 'bottom' => 'Add a bar for breadcrumbs', 'none' => 'None'), //Must provide key => value pairs for select options
                                'default' =>  $cl_redata['page_header_breadcrumbs'],
                                'required' => array('page_header_overwrite','=','1') 
                            ),

                            array(
                                'id' => 'subtitle_bool',
                                'type' => 'switch',
                                'title' => esc_html__('SUbtitle for this page ?', 'tower'),
                                'default' => 0,
                                'required' => array('page_header_overwrite','equals','1')
                            ),

                            array(
                                'id' => 'subtitle',
                                'type' => 'text',
                                'title' => esc_html__('SUbtitle for this page', 'tower'),
                                'subtitle' => esc_html__('Add a subtitle here', 'tower'),
                                'desc' => esc_html__('Show after the main title  ', 'tower'),
                                'default' => 'A sample page description',
                                'required' => array(array('page_header_overwrite','=','1'), array('subtitle_bool','=', '1'))
                            ),

                            array(
                                'id' => 'page_header_f_color',
                                'type' => 'color',
                                'output' => array('.header_page'),
                                'title' => esc_html__('Page header font color', 'tower'),
                                'subtitle' => esc_html__('Select the color for the title or breadcrumbs in page header', 'tower'),
                                'default' => $cl_redata['page_header_f_color'],
                                'validate' => 'color',
                                'required' => array('page_header_overwrite','=','1')
                            ),
                            
                            array(
                                'id' => 'page_header_background',
                                'type' => 'background',
                                'output' => array('.header_page'),
                                'title' => esc_html__('Page header background', 'tower'),
                                'subtitle' => esc_html__('Page Header background with image, color, etc.', 'tower'),
                                'default' => $cl_redata['page_header_background'],
                                'required' => array('page_header_overwrite','=','1')
                            )

            )
         );


        /*----------------------------------------------END PAGE HEADER---------------------------------------------*/
        /*----------------------------------------------------------------------------------------------------------*/


        /*----------------------------------------------SLIDER OPTIONS----------------------------------------------*/
        /*----------------------------------------------------------------------------------------------------------*/

        $layers = array();
        // Get WPDB Object
        global $wpdb;
     
        // Table name
        $table_name = $wpdb->prefix . "layerslider";
        $sql = $wpdb->prepare('show tables like %s', array($table_name));
        if($wpdb->get_var($sql) == $table_name) {
        // Get sliders
            $sliders = $wpdb->get_results( "SELECT * FROM $table_name
                                        WHERE flag_hidden = '0' AND flag_deleted = '0'
                                        ORDER BY date_c ASC LIMIT 100" );
           

        
            foreach($sliders as $key => $item) {
         
                $layers[$item->id-1] = $item->name;
            }
        }



        $revsliders = array();
        // Get WPDB Object
        global $wpdb;
     
        // Table name
        $table_name = $wpdb->prefix . "revslider_sliders";
     
        $sql = $wpdb->prepare('show tables like %s', array($table_name));
        if($wpdb->get_var($sql) == $table_name) {
           
            $sliders = $wpdb->get_results( "SELECT * FROM $table_name
                                            ORDER BY id ASC LIMIT 100" );   
            if(count($sliders) > 0):
                foreach($sliders as $key => $item) {
                    $revsliders[$item->alias] = $item->title;
                }

            endif;
        }


        $slider_section = array(

            'title' => esc_html__('Sliders Options', 'tower'),
            'icon' => 'el-icon-home',
            'fields' => array(
                            array(
                                'id' => 'slider_type',
                                'type' => 'select',
                                'title' => esc_html__('Select Slider Type', 'tower'),
                                'subtitle' => esc_html__('Select one of the listed sliders', 'tower'),
                                'options' => array('none'=>'None', 'tower' => 'Codeless Slider', 'flexslider' => 'Flexslider', 'revolution' => 'Revolution Slider', 'layerslider' => 'Layerslider', 'codeless_news' => 'News Slider', 'gallery_carousel' => 'Gallery Carousel'), //Must provide key => value pairs for select options
                                'default' =>  'none'
                            ),

                            array(
                                'id' => 'gallery',
                                'type' => 'slides',
                                'title' => esc_html__('Add/Edit Slides', 'tower'),
                                'subtitle' => esc_html__('Add new or edit existing slider images', 'tower'),
                                'required' => array('slider_type', '=', 'flexslider')
                            ),

                            array(
                                'id' => 'gallery_effect',
                                'type' => 'select',
                                'title' => esc_html__('Gallery Carousel Effect', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'default' => 'simple',
                                'options' => array('simple' => 'Simple', 'grayscale' => 'Grayscale', 'opacity' => 'With Opacity'),
                                'required' => array('slider_type', '=', 'gallery_carousel')
                            ),

                            array( 
                                'id' => 'revslider',
                                'type' => 'select',
                                'title' => esc_html__('Select one of the created revolution sliders.', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'options' => $revsliders, //Must provide key => value pairs for select options
                                'default' =>  'none',
                                'required' => array('slider_type', '=', 'revolution')
                            ),

                            array(
                                'id' => 'layerslider',
                                'type' => 'select',
                                'title' => esc_html__('Select one of the created layer sliders.', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'options' => $layers, //Must provide key => value pairs for select options
                                'default' =>  'none',
                                'required' => array('slider_type', '=', 'layerslider')
                            ),

                            array(
                                'id' => 'codeless_slider',
                                'type' => 'select',
                                'title' => esc_html__('Select one of the created codelessliders.', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'data' => 'categories',
                                'args' => array('orderby'=>'date', 'hide_empty'=> 0, 'taxonomy' => 'slider'),
                                'required' => array('slider_type', '=', 'tower')
                            ),


                            array(
                                'id' => 'codeless_slider_speed',
                                'type' => 'text',
                                'title' => esc_html__('Codeless Slider Speed', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'default' => '10000',
                                'required' => array('slider_type', '=', 'tower' )
                            ),


                            array(
                                'id' => 'codeless_slider_height',
                                'type' => 'text',
                                'title' => esc_html__('Slider height', 'tower'),
                                'subtitle' => esc_html__('Write 100% for fullscreen or for example 600 (without px) for custom', 'tower'),
                                'required' => array('slider_type', '=', array('tower', 'gallery_carousel') )
                            ),

                            array(
                                'id' => 'codeless_news_featured_1',
                                'type' => 'select',
                                'title' => esc_html__('Select the first featured post', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'data' => 'post',
                                'args' => array('orderby'=>'date', 'posts_per_page' => -1),
                                'required' => array('slider_type', '=', 'codeless_news')
                            ),

                            array(
                                'id' => 'codeless_news_featured_2',
                                'type' => 'select',
                                'title' => esc_html__('Select the second featured post', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'data' => 'post',
                                'args' => array('orderby'=>'date', 'posts_per_page' => -1),
                                'required' => array('slider_type', '=', 'codeless_news')
                            ),

                            array(
                                'id' => 'slider_layout',
                                'type' => 'select',
                                'title' => esc_html__('Select Slider layout', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'options' => array('boxed'=>'Boxed', 'fullwidth' => 'Fullwidth'), //Must provide key => value pairs for select options
                                'default' =>  'boxed',
                                'required' => array('slider_type', '!=', 'none')
                            ),
                            array(
                                'id' => 'slider_fixed',
                                'type' => 'switch',
                                'title' => esc_html__('Active Fixed Slider', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'default' =>  0,
                                'required' => array('slider_type', '!=', 'none')
                            ),  

                            array(
                                'id'=>'slider_parallax',
                                'type' => 'switch', 
                                'title' => esc_html__('Active Parallax', 'tower'),
                                'subtitle'=> esc_html__('Look, it\'s on!', 'tower'),
                                "default"       => 0,
                            ),   

                              array(
                                'id'=>'slider_loop',
                                'type' => 'switch', 
                                'title' => esc_html__('Enable the slider loop', 'tower'),
                                'subtitle'=> esc_html__('Look, it\'s on!', 'tower'),
                                "default"       => 0,
                                 'required' => array('slider_type', '=', 'tower' )
                            ),   
                          

                            array(
                                'id'=>'slider_ontop',
                                'type' => 'switch', 
                                'title' => esc_html__('Slider On Top of the Page', 'tower'),
                                'subtitle'=> esc_html__('Add Slider on top of the page and show menu directly after slider. Cant use with transparent header', 'tower'),
                                "default"       => 0,
                            ), 

                            array(
                                'id' => 'slider_pagination_style',
                                'type' => 'select',
                                'title' => esc_html__('Select Slider Pagination', 'tower'),
                                'subtitle' => esc_html__('', 'tower'),
                                'options' => array('thumbflip'=>'ThumbFlip', 'roundslide' => 'RoundSlide'), //Must provide key => value pairs for select options
                                'default' =>  'roundslide',
                                'required' => array('slider_type', '=', 'tower')
                            ),

                            array(
                                'id'=>'slider_onmobile_remove',
                                'type' => 'switch', 
                                'title' => esc_html__('Remove Sliders from Mobile Phone View', 'tower'),
                                'subtitle'=> esc_html__('Check this option if you want to remove sliders from mobile view for this page.', 'tower'),
                                "default"       => 0,
                            ), 


            )

        );

        /*----------------------------------------------END SLIDER OPTIONS------------------------------------------*/
        /*----------------------------------------------------------------------------------------------------------*/


        /*----------------------------------------------PAGE OPTIONS & STYLE----------------------------------------*/
        /*----------------------------------------------------------------------------------------------------------*/

        $page_opt_style = array(

            'title' => esc_html__('Page Options & Style', 'tower'),
            'icon' => 'el-icon-home',
            'fields' => array(
                            array(
                                'id' => 'page_content_background',
                                'type' => 'color',
                                'output' => array('#content', '.fullscreen-single', '.fullscreen-single .content'),
                                'title' => esc_html__('Page Content Background', 'tower'),
                                'subtitle' => esc_html__('Background color of content in this page ' , 'tower'), 
                                'mode' => 'background-color',
                                'default' => isset( $cl_redata['page_content_background'] ) ? $cl_redata['page_content_background'] : '',
                                'validate' => 'color',
                            ),
                            array(
                                'id' => 'page_header_menu_color',
                                'type' => 'select',
                                'title' => esc_html__('Header Color Style for Header', 'tower'),
                                'subtitle' => esc_html__('Select Light for light colors in header and white logo', 'tower'),
                                'options' => array('light' => 'Dark version header', 'dark' => 'Light version header', 'auto' => 'Auto check (Works only with background images)' ), //Must provide key => value pairs for select options
                                'default' =>  'light'
                            ),

                            array(
                                'id' => 'one_page_active', 
                                'type' => 'switch',
                                'title' => esc_html__('Use menu as one page menu', 'tower'),
                                'subtitle' => esc_html__('Check this to activate one page menu', 'tower'),
                                'desc' => esc_html__('After activate this, to the sections of visual composer add a class attribute for ex: "services" and set the link of the menu item: #services', 'tower'),
                                'default' => '0'// 1 = on | 0 = off
                            ),

                            array(
                                'id' => 'fullscreen_sections_active', 
                                'type' => 'switch',
                                'title' => esc_html__('Fullscreen Sections Sliding', 'tower'),
                                'subtitle' => esc_html__('Check to use visual sections as fullscreen sections', 'tower'),
                                'desc' => esc_html__('', 'tower'),
                                'default' => '0'// 1 = on | 0 = off
                            ),

                            array(
                                'id'=>'use_featured_image_as_photo',
                                'type' => 'switch', 
                                'title' => esc_html__('Use Featured Image as Photo', 'tower'),
                                'subtitle'=> esc_html__('', 'tower'),
                                "default"       => 1,
                            )



            )

        );


        /*----------------------------------------------END PAGE OPTIONS & STYLE------------------------------------*/
        /*----------------------------------------------------------------------------------------------------------*/


        $sections[] = $page_header_section;   // PAge Header Added
        $sections[] = $slider_section;   // Slider Added
        $sections[] = $page_opt_style; // Page Options and Style Added

        $single_portfolio = array();
        $single_portfolio[] = $page_header_section;
        $single_portfolio[] = $page_opt_style;

        $metaboxes[] = array(
            'id' => 'general_settings',
            'title' => esc_html__('General Settings', 'tower'),
            'post_types' => array('page','post'),
            'position' => 'normal', // normal, advanced, side
            'priority' => 'high', // high, core, default, low
            'sections' => $sections
        );
        $metaboxes[] = array(
            'id' => 'general_settings',
            'title' => esc_html__('General Settings', 'tower'),
            'post_types' => array('portfolio'),
            'position' => 'normal', // normal, advanced, side
            'priority' => 'high', // high, core, default, low
            'sections' => $single_portfolio 
        );
        return $metaboxes;
    }
    add_action('redux/metaboxes/'.$redux_opt_name.'/boxes', 'cl_add_general_metaboxes');
endif;

/*----------------------------------------------END GENERAL SETTINGS-----------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/


/*---------------------------------------------------- STAFF -----------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/

if ( !function_exists( "cl_add_staff_metaboxes" ) ):
    function cl_add_staff_metaboxes($metaboxes) {

        $staff_options = array();

        $staff_options[] = array(
            //'title'         => esc_html__('General Settings', 'tower'),
            'icon_class'    => 'icon-large',
            'icon'          => 'el-icon-home',
            'fields'        => array(
                array(
                    'id' => 'staff_position',
                    'title' => esc_html__( 'Staff Position', 'tower' ),
                    'desc' => 'Write here the position for this staff member into your business',
                    'type' => 'text'
                ),
                array(
                    'id' => 'facebook_link',
                    'title' => esc_html__( 'Facebook Link', 'tower' ),
                    'desc' => '',
                    'type' => 'text',
                    'default' => '#'
                ),
                array(
                    'id' => 'twitter_link',
                    'title' => esc_html__( 'Twitter Link', 'tower' ),
                    'desc' => '',
                    'type' => 'text',
                    'default' => '#'
                ),
                array(
                    'id' => 'google_link',
                    'title' => esc_html__( 'Google Link', 'tower' ),
                    'desc' => '',
                    'type' => 'text',
                    'default' => '#'
                ),
                array(
                    'id' => 'pinterest_link',
                    'title' => esc_html__( 'Pinterest Link', 'tower' ),
                    'desc' => '',
                    'type' => 'text',
                    'default' => ''
                ),
                array(
                    'id' => 'linkedin_link',
                    'title' => esc_html__( 'Linkedin Link', 'tower' ),
                    'desc' => '',
                    'type' => 'text',
                    'default' => ''
                ),
                array(
                    'id' => 'instagram_link',
                    'title' => esc_html__( 'Instagram Link', 'tower' ),
                    'desc' => '',
                    'type' => 'text',
                    'default' => ''
                ),
                array(
                    'id' => 'mail_link',
                    'title' => esc_html__( 'Mail Link', 'tower' ),
                    'desc' => '',
                    'type' => 'text',
                    'default' => ''
                ),
            ),
        );


        $metaboxes[] = array(
            'id'            => 'staff-options',
            'title'         => esc_html__( 'Portfolio Options', 'tower' ),
            'post_types'    => array( 'staff'),
            'position'      => 'normal', // normal, advanced, side
            'priority'      => 'high', // high, core, default, low
            'sidebar'       => false, // enable/disable the sidebar in the normal/advanced positions
            'sections'      => $staff_options,
        );
        return $metaboxes;
    }
    add_action('redux/metaboxes/'.$redux_opt_name.'/boxes', 'cl_add_staff_metaboxes');
endif;

/*-------------------------------------------------- END STAFF ---------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/


/*------------------------------------------------- TESTIMONIAL --------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/

if ( !function_exists( "cl_add_testimonial_metaboxes" ) ):
    function cl_add_testimonial_metaboxes($metaboxes) {

        $testimonial_options = array();

        $testimonial_options[] = array(
            //'title'         => esc_html__('General Settings', 'tower'),
            'icon_class'    => 'icon-large',
            'icon'          => 'el-icon-home',
            'fields'        => array(
                array(
                    'id' => 'staff_position',
                    'title' => esc_html__( 'Staff Position', 'tower' ),
                    'desc' => 'Write here the position for this testimonial post',
                    'type' => 'text'
                )
            ),
        );


        $metaboxes[] = array(
            'id'            => 'testimonial-options',
            'title'         => esc_html__( 'Testimonial Options', 'tower' ),
            'post_types'    => array( 'testimonial'),
            'position'      => 'normal', // normal, advanced, side
            'priority'      => 'high', // high, core, default, low
            'sidebar'       => false, // enable/disable the sidebar in the normal/advanced positions
            'sections'      => $testimonial_options,
        );
        return $metaboxes;
    }
    add_action('redux/metaboxes/'.$redux_opt_name.'/boxes', 'cl_add_testimonial_metaboxes');
endif;

/*-------------------------------------------------- END Testimonial ---------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------------*/


/*--------------------------------------BLOG POST METABOXES--------------------------------------------------*/
/*-----------------------------------------------------------------------------------------------------------*/
if ( !function_exists( "cl_add_blog_post_metaboxes" ) ):
    function cl_add_blog_post_metaboxes($metaboxes) {
        $blog_options = array();
        
        $blog_options[] = array(
            'icon_class'    => 'icon-large',
            'icon'          => 'el-icon-home',
            'fields'        => array(
                array(
                    'id' => 'fullscreen_post_style',
                    'title' => esc_html__( 'Active Fullscreen Innovative Single Post', 'tower' ),
                    'desc' => 'Use this option if you active the fullscreen blog',
                    'type' => 'switch', 
                    'default' => 0 
                ),
                array(
                    'id' => 'fullscreen_post_effect',
                    'title' => esc_html__( 'Fullscreen Post Effect', 'tower' ),
                    'desc' => 'Use this option if you active the fullscreen blog',
                    'type' => 'select',
                    'options' => codeless_animations(), 
                    'default' => 'fadeInLeft' 
                ),
                array(
                    'id' => 'fullscreen_post_delay',
                    'type' => 'text',
                    'title' => esc_html__('Fullscreen Post Effect Delay', 'tower'),
                    'default' => '200'
                ),
                array(
                    'id' => 'fullscreen_post_position',
                    'title' => esc_html__( 'Fullscreen Post Position', 'tower' ),
                    'desc' => 'Position of the content in the fullscreen section',
                    'type' => 'select',
                    'default' => 'left',
                    'options' => array('left' => 'Left', 'right' => 'Right')
                ),
                array(
                    'id' => 'future_date_events',
                    'title' => esc_html__( 'Future date for upcoming events', 'tower' ),
                    'desc' => '',
                    'type' => 'text',
                    'placeholder' => 'Click to enter a date'
                )      
            ) 
        );



        $metaboxes[] = array(
            'id'            => 'blog-options',
            'title'         => esc_html__( 'Blog Options', 'tower' ),
            'post_types'    => array( 'post'),
            'position'      => 'normal', // normal, advanced, side
            'priority'      => 'low', // high, core, default, low
            'sidebar'       => false, // enable/disable the sidebar in the normal/advanced positions
            'sections'      => $blog_options
        );

        $post_format = array();
        
        $post_format[] = array(
            'icon_class'    => 'icon-large',
            'icon'          => 'el-icon-home',
            'fields'        => array(
                array(
                    'id' => 'media_post_link',
                    'title' => esc_html__( 'Video / Audio Link or Iframe', 'tower' ),
                    'desc' => 'Insert here link / Iframe for video or audio',
                    'type' => 'textarea', 
                    'default' => '' 
                )          
            ) 
        );

        $metaboxes[] = array(
            'id'            => 'blog-post-format',
            'title'         => esc_html__( 'Blog Post Format', 'tower' ),
            'post_types'    => array( 'post'),
            'post_format'   => array('video', 'audio'),
            'position'      => 'normal', // normal, advanced, side
            'priority'      => 'high', // high, core, default, low
            'sidebar'       => false, // enable/disable the sidebar in the normal/advanced positions
            'sections'      => $post_format
        );
        return $metaboxes;
    }
    add_action('redux/metaboxes/'.$redux_opt_name.'/boxes', 'cl_add_blog_post_metaboxes');
endif;

/*--------------------------------------END BLOG POST METABOXES---------------------------------------------*/
/*----------------------------------------------------------------------------------------------------------*/

if( function_exists( 'codeless_load_redux_metaboxes_extension' ) )
    codeless_load_redux_metaboxes_extension();