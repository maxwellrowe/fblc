<?php
    global $cl_redata;

    $id = codeless_get_post_id();
    $replaced = array();
    if((int) $id != 0 && function_exists('redux_post_meta')){
        $replaced = redux_post_meta('cl_redata',(int) $id);
       
    }
    /*if(!empty($replaced) && $replaced['page_header_overwrite'] )
        foreach($replaced as $key => $value){
            $cl_redata[$key] = $value;
        }*/

    $title = get_the_title($id);
    if(is_search())
        $title = esc_html__('Search Results', 'tower');
    if(is_404()) 
        $title = esc_html__('404 Not Found', 'tower');
    if(is_tag())
        $title = single_tag_title("", false);

    $page_parents = codeless_page_parents();
    $extra_class = '';

    if(function_exists('is_product_category') && is_product_category()){
        global $wp_query;
        // get the query object
        $cat_obj = $wp_query->get_queried_object();   
        if($cat_obj)
            $title = $cat_obj->name;
    }

    

    if($cl_redata['page_header_bool']):   
        $extra_class .= $cl_redata['page_header_style'];

    if(isset($cl_redata['page_header_background']['background-image']) && $cl_redata['page_header_background']['background-image'] != '')
        $extra_class .= ' without_shadow';

    if(isset($cl_redata['page_header_background']['background-attachment']) && $cl_redata['page_header_background']['background-attachment'] != 'fixed')
        $extra_class .= ' no_parallax'; 

    if($cl_redata['subtitle_bool'])
        $extra_class .= ' with_subtitle'; 

    if($cl_redata['page_header_design_style'] == 'padd')
        $extra_class .= ' with_padding_style';
    ?>

    <?php if( is_home() ) $title = get_the_title( get_option( 'page_for_posts' ) ); ?>
    <?php 
    if( codeless_is_blog_query() )
        $title = esc_html__( 'Blog', 'tower' ); 
    ?>



    <!-- Page Head -->
    <div class="header_page <?php echo esc_attr($extra_class) ?>">
             <?php if(isset($cl_redata['page_header_background']['background-image']) && $cl_redata['page_header_background']['background-image'] != '' && isset($cl_redata['page_header_background']['background-color']) && $cl_redata['page_header_background']['background-color'] != ''): ?>
                <?php $rgb_color = codeless_hexToRgb($cl_redata['page_header_background']['background-color']);  ?>
                <div class="overlay" style="background:rgba(<?php echo esc_attr($rgb_color['r']) ?>, <?php echo esc_attr( $rgb_color['g'] ) ?>, <?php echo esc_attr($rgb_color['b']) ?>, 0.75"></div>
             <?php endif; ?> 
             <div class="container">
                    
                    <?php if($cl_redata['subtitle_bool']): ?>
                    <div class="titles">
                    <?php endif; ?>
                        
                        

                        <h1><?php echo esc_html($title) ?></h1> 

                        <?php if($cl_redata['subtitle_bool']): ?>
                            <h5><?php echo esc_html($cl_redata['subtitle']) ?></h5>
                        <?php endif; ?>

                    <?php if($cl_redata['subtitle_bool']): ?>
                    </div>
                    <?php endif; ?>

                    <?php if($cl_redata['page_header_style'] == 'normal' && $cl_redata['page_header_breadcrumbs'] == 'normal'): ?>
                    <div class="breadcrumbss normal">
                        
                        <ul class="page_parents pull-right">
                            <li><?php echo esc_html__('You are here: ', 'tower');?> </li>
                            <li class="home"><a href="<?php echo esc_url(home_url()) ?>"><?php echo esc_html__('Home', 'tower');?></a></li>
                            
                            <?php 

                            if(is_array($page_parents)){
                                for($i = count($page_parents) - 1; $i >= 0; $i-- ){ ?>

                                    <li><a href="<?php echo esc_url(get_permalink($page_parents[$i])) ?>"><?php echo esc_html(get_the_title($page_parents[$i])) ?> </a></li>
                            }

                            <?php }  
                            }
                            ?>


                            <li class="active"><a href="<?php echo esc_url(get_permalink()) ?>"><?php echo esc_html($title) ?></a></li>

                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            
    </div>

    <?php if($cl_redata['page_header_breadcrumbs'] == 'bottom'): ?>
        <div class="breadcrumbss full_bar">
            <div class="container">            
                <ul class="page_parents pull-right">
                    <li class="home"><a href="<?php echo esc_url(home_url()) ?>">Home</a></li>
                                
                    <?php for($i = count($page_parents) - 1; $i >= 0; $i-- ){ ?>

                    <li><a href="<?php echo esc_url(get_permalink($page_parents[$i])) ?>"><?php echo esc_html(get_the_title($page_parents[$i])) ?> </a></li>

                    <?php }  ?>
                    <li class="active"><a href="<?php echo esc_url(get_permalink()) ?>"><?php echo esc_html($title) ?></a></li>

                </ul>
            </div>
        </div>
    <?php endif; ?> 
   
    
    <?php endif; ?>