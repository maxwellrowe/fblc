<?php

if(function_exists('register_sidebar')){
    
    function codeless_register_sidebars_init(){
        global $cl_redata;
        
        register_sidebar(array(
            'name' => esc_html__('Sidebar Blog', 'tower'),
            'id' => 'sidebar-blog',
            'before_widget' => '<div id="%1$s" class="widget %2$s">', 
            'after_widget' => '</div>', 
            'before_title' => '<h5 class="widget-title">', 
            'after_title' => '</h5>'
        ));
      
        register_sidebar(array(
                'name' => esc_html__('Sidebar Pages', 'tower'),
                'id' => 'sidebar-pages',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '<h5 class="widget-title">', 
                'after_title' => '</h5>'
        ));
        register_sidebar(array(
                'name' => esc_html__('Sidebar Portfolio', 'tower'),
                'id' => 'sidebar-portfolio',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '<h5 class="widget-title">', 
                'after_title' => '</h5>'
        ));

        register_sidebar(array( 
                'name' => esc_html__('Top Header Left', 'tower'),
                'id' => 'top-header-left',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '', 
                'after_title' => ''
        ));

        register_sidebar(array(
                'name' => esc_html__('Top Header Right', 'tower'),
                'id' => 'top-header-right',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '', 
                'after_title' => ''
        ));
        
        
        $footer_columns = ( codeless_get_mod('footer_columns') ) ? codeless_get_mod( 'footer_columns' ) : '2';
            
        for ($i = 1; $i <= $footer_columns; $i++)
        {
            register_sidebar(array(
                    'name' => 'Footer - column'.$i,
                    'id' => 'footer-column-'.$i,
                    'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                    'after_widget' => '</div>', 
                    'before_title' => '<h5 class="widget-title">', 
                    'after_title' => '</h5>', 
            ));
        }
     

        register_sidebar(array(
                'name' => esc_html__('Copyright Footer Sidebar', 'tower'),
                'id' => 'copyright',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '', 
                'after_title' => ''
        ));
        
            

        if( codeless_get_mod('pages_sidebar') !== false ):    
            $id_array = codeless_get_mod('pages_sidebar');
                if(isset($id_array[0]))
                {
                    foreach ($id_array as $page_id)
                    {   
                        
                        if($page_id != "")
                        register_sidebar(array(
                            'id' => 'sidebar-custom-page-'.$page_id,
                            'name' => esc_html__('Page','tower').': '.get_the_title($page_id).'',
                            'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                            'after_widget' => '</div>', 
                            'before_title' => '<h6 class="widget-title">', 
                    'after_title' => '</h6>'
                        ));
                    
                    
                    }
                }
        endif;
                
            
            
        if( codeless_get_mod('categories_sidebar') !== false ):       
            $id_array = codeless_get_mod('categories_sidebar');
        
            if(isset($id_array[0]))
            {
                foreach ($id_array as $cat_id)
                {   
                    
                    if($cat_id != "")
                    register_sidebar(array(
                        'id' => 'sidebar-custom-category-'.get_the_category_by_ID($cat_id),
                        'name' => esc_html__('Category','tower').': '.get_the_category_by_ID($cat_id).'',
                        'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                        'after_widget' => '</div>', 
                        'before_title' => '<h6 class="widget-title">', 
                        'after_title' => '</h6>'        )); 
                
                
              }
           }
        endif;




        if(isset($cl_redata['extra_navigation']) && $cl_redata['extra_navigation']){
            register_sidebar(array(
                'name' => esc_html__('Extra Side Navigation', 'tower'),
                'id' => 'sidenav',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '<h5 class="widget-title">', 
                'after_title' => '</h5>'
            ));
        }

        if(class_exists('Woocommerce')){
            register_sidebar(array(
                'name' => esc_html__('Sidebar Woocommerce', 'tower'),
                'id' => 'woocommerce',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '<h5 class="widget-title">',   
                'after_title' => '</h5>'
            ));
        }

        if(isset($cl_redata['header_style']) && ($cl_redata['header_style'] == 'header_6' || $cl_redata['header_style'] == 'header_7' || $cl_redata['header_style'] == 'header_12') || 1 == 1 ){
            register_sidebar(array(
                'name' => esc_html__('Header Widgetized Area', 'tower'),
                'id' => 'header-widgetized-area',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '<h5 class="widget-title">',   
                'after_title' => '</h5>'
            ));
        }

        if(isset($cl_redata['header_style']) && ($cl_redata['header_style'] == 'header_12') ){
            register_sidebar(array(
                'name' => esc_html__('After Navigation Area', 'tower'),
                'id' => 'after-navigation-area',
                'before_widget' => '<div id="%1$s" class="widget %2$s">', 
                'after_widget' => '</div>', 
                'before_title' => '<h5 class="widget-title">',   
                'after_title' => '</h5>'
            ));
        }

    }
	add_action( 'widgets_init', 'codeless_register_sidebars_init' );
		
}

?>