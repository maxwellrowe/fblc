<?php

if ( ! isset( $content_width ) ) $content_width = 940;

/* --------------------- Load Core Functions ------------------------- */
require_once( get_template_directory().'/includes/core/codeless_config.php' );
require_once( get_template_directory().'/includes/core/core-functions.php' );
/* --------------------- End Load Core ------------------------------ */



if ( !isset( $redux_demo ) && file_exists( get_template_directory().'/includes/core/codeless_options.php' ) ) {
    require_once( get_template_directory().'/includes/core/codeless_options.php' );
}

if( function_exists( 'codeless_redux_import_export_load_dir' ) )
    codeless_redux_import_export_load();


/* --------------------- Load MetaBoxes ----------------------------------- */
require_once get_template_directory().'/includes/codeless-slider/codeless_slider_options.php';
require_once get_template_directory().'/includes/core/codeless_metaboxes.php';
/* --------------------- End Load Metaboxes ------------------------------ */

require_once get_template_directory().'/functions-tower.php';
require_once get_template_directory().'/includes/core/codeless_routing.php';

/* -------------------- Load Codeless Import/Export ------------------ */
if( function_exists( 'codeless_redux_import_export_load_dir' ) )
    add_filter( "redux/cl_redata/field/class/codeless_import", "codeless_redux_import_export_load_dir" );

/* -------------------- End Load Codeless Import/Export -------------- */



    
require_once get_template_directory().'/includes/register/register_sidebars.php';
/* --------------------- End Register -------------------------------- */


/* --------------------- Required Plugins Activation ----------------- */
require_once get_template_directory().'/includes/core/codeless_required_plugins.php' ;
require_once( get_template_directory() .'/envato-setup/envato_setup_init.php');
require_once( get_template_directory() .'/envato-setup/envato_setup.php');
/* --------------------- Required Plugins Activation ----------------- */


/* --------------------- Codeless Slider Load ------------------------ */
require_once( get_template_directory().'/includes/core/codeless_slideshow.php' );
//require_once( get_template_directory().'/includes/codeless-slider/codeless_slider_type.php' );
require_once( get_template_directory().'/includes/codeless-slider/codeless_slider.php' );
/* --------------------- End Codeless Slider Load -------------------- */

/* -------------------- Load Custom Menu ----------------------------- */
require_once( get_template_directory().'/includes/core/codeless_megamenu.php' );
/* -------------------- Load Custom Menu ----------------------------- */

/* -------------------- Load Woocommerce Functions ----------------------------- */
if(class_exists( 'woocommerce' ))
    require_once( get_template_directory().'/functions-woocommerce.php' );

add_action( 'after_setup_theme', 'codeless_woocommerce_setup' );
 
function codeless_woocommerce_setup() {
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}

add_filter( 'woocommerce_enqueue_styles', 'codeless_dequeue_styles' );
function codeless_dequeue_styles( ) {
     wp_dequeue_style( 'flexslider');
}
/* -------------------- Load Custom Menu ----------------------------- */

/* -------------------- Setup Theme ---------------------------------- */
add_action('init', 'codeless_sample_data', 1);

add_action( 'after_setup_theme', 'codeless_setup' );

function codeless_setup(){
    add_action('init', 'codeless_language_setup');
    add_action('wp_enqueue_scripts', 'codeless_register_global_styles');
    add_action('wp_enqueue_scripts', 'codeless_register_global_scripts');

    add_filter( 'https_ssl_verify', '__return_false' );
    add_filter( 'https_local_ssl_verify', '__return_false' );

    codeless_theme_support();
    codeless_images_sizes();
    codeless_navigation_menus();
    new codeless_custom_menu();
}

/* -------------------- End Setup Theme --------------------------------- */


/* -------------------- PO/MO files ------------------------------------- */

function codeless_language_setup() {
    $lang_dir = get_template_directory() . '/lang';
    load_theme_textdomain('tower', $lang_dir);
}

/* -------------------- End PO/MO files --------------------------------- */



/* -------------------- Theme Support ----------------------------------- */

function codeless_theme_support(){
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'nav_menus');
    add_theme_support( 'post-formats', array( 'quote', 'gallery','video', 'audio' ) ); 
    add_theme_support( 'custom-header' );
    add_theme_support( 'custom-background' );
    add_theme_support( "title-tag" );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
}

/* -------------------- End Theme Support ------------------------------- */

/**
 * Gutenberg Editor CSS
 * 
 * @since 1.0.0
 */

add_action( 'enqueue_block_editor_assets', 'codeless_gutenberg_css', 999 );
function codeless_gutenberg_css(){
    wp_enqueue_style(
		'codeless-guten-css', // Handle.
		get_template_directory_uri() . '/css/gutenberg-editor.css', // Block editor CSS.
		array( 'wp-edit-blocks' ) // Dependency to include the CSS after it.
    );

    $body_type = codeless_get_mod('body_typography');
    $headings_typo = codeless_get_mod('headings_font_type');

    $custom_font_link = add_query_arg( array(
		'family' => str_replace( '%2B', '+', urlencode( implode( '|', array( $body_type['font-family'].':400,500,600,700', $headings_typo['font-family'] ) ) . ':400,500,600,700'  ) )
	), 'https://fonts.googleapis.com/css' );

	wp_enqueue_style( 'codeless-guten-font-family', $custom_font_link  );
    
    $dynamic_styles = '.editor-post-title__block .editor-post-title__input{ font-size:18px; text-transform:uppercase; font-family:\''.$headings_typo['font-family'].'\'; font-weight:600; }';
    $dynamic_styles .= '.editor-styles-wrapper .wp-block-quote div p{ font-size:'.$body_type['font-size'].' !important; font-weight:400; }';
    $dynamic_styles .= '.editor-styles-wrapper .wp-block-quote__citation{ font-weight: 500; font-style: normal; font-size:16px; }';

    $dynamic_styles .= '.editor-styles-wrapper{ font-family: '.$body_type['font-family'].' !important; line-height:'.$body_type['line-height'].' !important; font-size:'.$body_type['font-size'] .'   }';
    
    $dynamic_styles .= '.editor-styles-wrapper .wp-block-paragraph:not(.has-small-font-size):not(.has-large-font-size):not(.has-larger-font-size), .editor-styles-wrapper li{ font-size:'.$body_type['font-size'].' !important;  }';
    $dynamic_styles .= '.editor-styles-wrapper p.has-drop-cap:not(:focus):first-letter { color: '.codeless_get_mod('primary_color').'; } ';    
    $dynamic_styles .= '.editor-styles-wrapper p:not(.has-text-color):not(.wp-block-cover-text):not(.wp-block-pullquote), .editor-styles-wrapper .wp-block-quote__citation { color:'.$body_type['color'].' !important; }'; 
    $dynamic_styles .= '.editor-styles-wrapper h1, .editor-styles-wrapper h2, .editor-styles-wrapper h3, .editor-styles-wrapper h4, .editor-styles-wrapper h5, .editor-styles-wrapper h6{ font-family:\''.$headings_typo['font-family'].'\'; font-weight:600; color: #444; }';
    $dynamic_styles .= ' .editor-styles-wrapper .wp-block-quote p{ font-family:\''.$body_type['font-family'].'\';}';
    $dynamic_styles .= '.editor-styles-wrapper .wp-block[data-type="core/cover"] .wp-block[data-type="core/paragraph"] p{ font-size: 24px !important; color:#fff !important; }';
    $dynamic_styles .= '.editor-styles-wrapper .wp-block-pullquote:not(.has-text-color) p:not(.has-text-color):not(.wp-block-cover-text):not(.wp-block-pullquote{ color:#40464d !important; }';
    $dynamic_styles .= '.editor-styles-wrapper h1{ font-size:'.codeless_get_mod('heading_1_font', 'font-size').';  }';
    $dynamic_styles .= '.editor-styles-wrapper h2{ font-size:'.codeless_get_mod('heading_2_font', 'font-size').';  }';
    $dynamic_styles .= '.editor-styles-wrapper h3{ font-size:'.codeless_get_mod('heading_3_font', 'font-size').'; }';
    $dynamic_styles .= '.editor-styles-wrapper h4{ font-size:'.codeless_get_mod('heading_4_font', 'font-size').'; }';
    $dynamic_styles .= '.editor-styles-wrapper h5{ font-size:'.codeless_get_mod('heading_5_font', 'font-size').';}';
    $dynamic_styles .= '.editor-styles-wrapper h6{ font-size:'.codeless_get_mod('heading_6_font', 'font-size').'; }';

    

    wp_add_inline_style( 'codeless-guten-css', $dynamic_styles );
}

/* End Butenberg */

/* -------------------- Add Various Image Sizes ------------------------ */

function codeless_images_sizes(){
    
    add_image_size( 'port3', 600, 600, true );
    add_image_size( 'port2', 460, 275, true );
    add_image_size( 'port4', 600, 600, true );
    add_image_size( 'blog', 825, 340, true );
    add_image_size( 'blog_grid', 350, 350, true );
    add_image_size( 'staff_full', 500, 340, true );

}

/* -------------------- End Add Various Image Sizes --------------------- */


/* -------------------- Register Navigations ---------------------------- */

function codeless_navigation_menus(){
    global $cl_redata;
    $navigations = array('main' => esc_attr__( 'Main Navigation', 'tower') );

    if(isset($cl_redata['header_style']) && $cl_redata['header_style'] == 'header_11')
        $navigations = array('left' => esc_attr__('In left side of logo', 'tower') , 'right' => esc_attr__('In right side of logo', 'tower') ); 

    foreach($navigations as $id => $name){ 
    	register_nav_menu($id, THEMETITLE.' '.$name); 
    }
}

/* -------------------- End Register Navigation ------------------------ */




/* -------------------- Register Styles used over all pages --------- */

function codeless_register_global_styles(){
    global $cl_redata;   

    wp_enqueue_style('bootstrap', get_template_directory_uri(). '/css/bootstrap.css');
    wp_enqueue_style('flexslider', get_template_directory_uri(). '/css/flexslider.css');
    wp_enqueue_style('shortcodes', get_template_directory_uri(). '/css/shortcodes.css');
    wp_enqueue_style('animate', get_template_directory_uri(). '/css/animate.min.css');
    wp_enqueue_style('codeless-style', get_stylesheet_uri());
    wp_enqueue_style( 'bootstrap-responsive', get_template_directory_uri().'/css/bootstrap-responsive.css' );
    wp_enqueue_style('jquery-fancybox', get_template_directory_uri().'/fancybox/source/jquery.fancybox.css' );
    wp_enqueue_style('vector-icons', get_template_directory_uri().'/css/vector-icons.css' );

    wp_enqueue_style('codeless-font-awesome', get_template_directory_uri(). '/css/font-awesome.css' );
    wp_enqueue_style('linecon', get_template_directory_uri(). '/css/linecon.css');
    wp_enqueue_style('steadysets', get_template_directory_uri(). '/css/steadysets.css');
    wp_enqueue_style('hoverex', get_template_directory_uri(). '/css/hoverex-all.css');
    wp_enqueue_style('jquery-easy-pie-chart', get_template_directory_uri(). '/css/jquery.easy-pie-chart.css' );
    wp_enqueue_style('idangerous-swiper', get_template_directory_uri(). '/css/idangerous.swiper.css' );
    wp_enqueue_style('plyr', get_template_directory_uri(). '/css/plyr.css' );

    if(!class_exists('Redux')){
        wp_enqueue_style('codeless-dynamic-style', get_template_directory_uri().'/css/dynamic_style.css');
        wp_enqueue_style('codeless-fonts-default', codeless_enqueue_default_fonts() , array(), '1.0.0');
    }
      

    $p_id = codeless_get_post_id();
    if(isset($p_id) && !empty($p_id) && function_exists('redux_post_meta') )
        if( redux_post_meta('cl_redata',(int) $p_id, 'fullscreen_post_style' ) || $cl_redata['fullscreen_sections_active'])
            wp_enqueue_style('fullscreen_post_css', get_template_directory_uri(). '/css/fullscreen_post_css.css' );


    if($p_id == $cl_redata['blogpage'] && $cl_redata['blog_style'] == 'fullscreen'){
        wp_enqueue_style('jquery-fullPage', get_template_directory_uri(). '/css/jquery.fullpage.css');
    }

    if( $cl_redata['codeless_page_transition']){
        wp_enqueue_style('animsition', get_template_directory_uri(). '/css/animsition.min.css');
    }

    wp_enqueue_style('owl-carousel', get_template_directory_uri(). '/css/owl.carousel.css');
    wp_enqueue_style('owl-theme', get_template_directory_uri(). '/css/owl.theme.css');
    wp_enqueue_style('mediaelementplayer', get_template_directory_uri(). '/css/mediaelementplayer.css');
    wp_enqueue_style('odometer', get_template_directory_uri(). '/css/odometer-theme-minimal.css');

}

/* -------------------- Register Styles used over all pages --------- */

function codeless_enqueue_default_fonts(){
    $font_url = add_query_arg( 'family', urlencode( 'Montserrat:100,300,400,700,900,100italic,300italic,400italic,700italic,900italic|Open Sans|Raleway:100,200,300,400,500,600,700,800,900|lato:300' ), "//fonts.googleapis.com/css" );
    return $font_url;
}



/* -------------------- Register Scripts used over all pages --------- */

function codeless_register_global_scripts(){
            
    global $cl_redata;
   
    wp_enqueue_script( 'bootstrap' );
    wp_enqueue_script( 'jquery-easing-1-1' );
    wp_enqueue_script( 'jquery-easing-1-3' );
    wp_enqueue_script( 'jquery-mobilemenu' );
    
    wp_enqueue_script( 'isotope');

    if($cl_redata['nicescroll'])
        wp_enqueue_script('smoothscroll'); 

    wp_enqueue_script('jquery-flexslider');
    wp_enqueue_script('jquery-fancybox');
    wp_enqueue_script('jquery-fancybox-media');
    wp_enqueue_script('jquery-carouFredSel'); 
    wp_enqueue_script('jquery-hoverex'); 
    wp_enqueue_script('tooltip'); 
    wp_enqueue_script( 'jquery-parallax' );
    wp_enqueue_script('snap');
    wp_enqueue_script( 'codeless-main' );
    wp_enqueue_script('comment-reply');
    wp_enqueue_script('placeholder');
    wp_enqueue_script('countdown');
    wp_enqueue_script( 'waypoints');
    wp_enqueue_script( 'idangerous-swiper');   
    wp_enqueue_script('jquery-appear');
    wp_enqueue_script( 'modernizr' );
    wp_enqueue_script('jquery-countTo');
    wp_enqueue_script('animations');  
    wp_enqueue_script('background-check');
    wp_enqueue_script( 'jquery-fullPage'); 
    wp_enqueue_script('skrollr');
    wp_enqueue_script('select2');
    wp_enqueue_script('jquery-slicknav'); 
    wp_enqueue_script('classie'); 
    wp_enqueue_script('mixitup'); 
    wp_enqueue_script('jquery-masonry');
    wp_enqueue_script('jquery-onepage');
    wp_enqueue_script('imagesloaded');
    wp_enqueue_script('jquery-infinitescroll');
    wp_enqueue_script('owl-carousel');
    wp_enqueue_script('jquery-plyr');

    $p_id = codeless_get_post_id();
    if(isset($p_id) && !empty($p_id) && function_exists('redux_post_meta'))
        if( redux_post_meta('cl_redata',(int) $p_id, 'fullscreen_post_style' ) )   
            wp_enqueue_script('fullscreen-post');

    if( $cl_redata['codeless_page_transition']){
        wp_enqueue_script('jquery-animsition');
    }

    
    echo "\n <script type='text/javascript'>\n /* <![CDATA[ */  \n";
    echo "var codeless_global = { \n \tajaxurl: '".esc_js(admin_url( 'admin-ajax.php' ) )."',\n \tbutton_style: '".esc_js($cl_redata['overall_button_style'][0])."'\n \t}; \n /* ]]> */ \n ";
    echo "</script>\n \n ";

    codeless_sticky_responsive();

    codeless_sticky_mobile();
}

/* -------------------- Register Scripts used over all pages --------- */ 

/* -------------------- Sticky on Responsive -------------*/

function codeless_sticky_responsive(){
    global $cl_redata;
     
    if($cl_redata['sticky_responsive'])
        $activate = array(
            'enabled' => true
        );
    else
        $activate = array(
            'enabled' => false
        );


    wp_localize_script('codeless-main', 'sticky_responsive', $activate);

}


function codeless_sticky_mobile(){
    global $cl_redata;
     
    if(isset( $cl_redata['sticky_mobile']) && $cl_redata['sticky_mobile'] )
        $activate = array(
            'enabled' => true
        );
    else
        $activate = array(
            'enabled' => false
        );


    wp_localize_script('codeless-main', 'sticky_mobile', $activate);

}



/* ------------------- End Sticky on Responsive ----------*/


/* -------------------- WP TITLE Filter ------------------------------ */

function codeless_wp_title_filter( $title, $sep ) {
    if ( is_feed() ) {
        return $title;
    }
    
    global $page, $paged;

    // Add the blog name
    $title .= get_bloginfo( 'name', 'display' );

    // Add the blog description for the home/front page.
    $site_description = get_bloginfo( 'description', 'display' );
    if ( $site_description && ( is_home() || is_front_page() ) ) {
        $title .= " $sep $site_description";
    }

    // Add a page number if necessary:
    if ( ( $paged >= 2 || $page >= 2 ) && ! is_404() ) {
        $title .= " $sep " . sprintf( esc_html__( 'Page %s', 'tower' ), max( $paged, $page ) );
    }

    return $title;
}


/* -------------------- End WP Title Filter -------------------------- */



function codeless_get_mod( $opt, $subopt = false ){
    global $cl_redata;
    
    if( !is_array( $cl_redata ) || !isset( $cl_redata[$opt] ) || ( $subopt !== false && !isset( $cl_redata[$opt][$subopt] ) ) )
        return '';

    if( $subopt !== false && is_array( $cl_redata[$opt] ) && isset( $cl_redata[$opt][$subopt] ) )
        return $cl_redata[$opt][$subopt];
    
    return $cl_redata[$opt];
}

function codeless_set_mod( $key, $value ){
    global $cl_redata;

    if( is_array( $cl_redata ) )
        $cl_redata[$key] = $value;
}


function codeless_current_view( $view = false ){
    global $codeless_current_view;
    
    if( $view !== false && !empty($view) )
        $codeless_current_view = $view;
    
    return $codeless_current_view;
}

/**
 * Returns true if the current Query is standart blog post.
 *
 * @since 1.0.0
 */
function codeless_is_blog_query() {
    
	// False by default
	$blog_bool = false;

	// Return true for blog archives
	if ( is_search() ) {
		$blog_bool = false; // Fixes wp bug
	} elseif (
		is_home() 
		|| is_category()
		|| is_tag()
		|| is_date()
		|| is_author()
		|| is_page_template( 'template-blog.php' )
		|| ( is_tax( 'post_format' ) && 'post' == get_post_type() )
	) {
		$blog_bool = true;
	}

	return $blog_bool;

}



function codeless_get_page_layout(){
    
    // Default 
    $codeless_page_layout = codeless_get_mod( 'page_overall_layout' );

    // Check if query is a blog query
    if( codeless_current_view() == 'blog' )
        $codeless_page_layout = codeless_get_mod( 'bloglayout' );
        
    // Blog Post layout
    if( codeless_current_view() == 'single_blog' )
        $codeless_page_layout = codeless_get_mod( 'singlebloglayout' );       
       
    // Add single page layout check here
    if( codeless_get_mod( 'overwrite_layout' ) && codeless_get_mod( 'layout' ) )
        $codeless_page_layout = codeless_get_mod( 'layout' );

    // if no sidebar is active return 'fullwidth'
    if( ! codeless_is_active_sidebar() )
        $codeless_page_layout = 'fullwidth';

    // Apply filter and return
    $codeless_page_layout = apply_filters( 'codeless_page_layout', $codeless_page_layout );

    return $codeless_page_layout;
}


function codeless_is_active_sidebar(){

    return is_active_sidebar( codeless_get_sidebar_name() );
}


function codeless_get_sidebar_name(){

    $sidebar = 'sidebar-pages';

    if( codeless_is_blog_query() || ( is_single() && get_post_type( codeless_get_post_id() ) == 'post' ) )
        $sidebar = 'sidebar-blog';
    
    if( codeless_current_view() == 'woocommerce' || codeless_is_shop_page() || (function_exists('is_product_category') && is_product_category() ) )
        $sidebar = 'woocommerce';

    if( codeless_current_view() == 'portfolio' )
        $sidebar = 'sidebar-portfolio';

    if( is_page() && is_registered_sidebar( 'sidebar-custom-page-' . codeless_get_post_id() ) )
        $sidebar = 'sidebar-custom-page-' . codeless_get_post_id();

    if( is_archive() ){
        $obj = get_queried_object();
        if( is_object($obj) && isset($obj->term_id) && is_registered_sidebar( 'sidebar-custom-category-' . $obj->term_id ) ){
            $sidebar = 'sidebar-custom-category-' . $obj->term_id;
        }
    }
    
    return $sidebar;
}

function codeless_is_shop_page(){
    if( class_exists( 'woocommerce' ) && is_shop() )
        return true;
    return false;
}

add_filter( 'slider_templates_theme_included', 'slider_templates_included' );
function slider_templates_included(){
	return array(
        771,
        774,
        796,
        777,
        780,
        793
	);
}

?>