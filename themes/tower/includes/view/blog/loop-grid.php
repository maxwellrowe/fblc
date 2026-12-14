<?php

global $cl_redata, $for_element;

do_action('codeless_excecute_query_var_action','loop-index');

if (have_posts()) :

    ?>
    <div id="blogmasonry" class="<?php if(isset($cl_redata['blog_grid_col'])) echo 'cols'.$cl_redata['blog_grid_col']; else echo 'cols3';  ?>">
        <div class="row filterable">
            <div class="grid-size"></div>
    <?php

    while (have_posts()) : the_post();



        $post_id    = get_the_ID();

        $title      = get_the_title();

        $content    = get_the_content();

        $content    = str_replace(']]>', ']]&gt;', apply_filters('the_content', $content ));

                

        $post_format = get_post_format($post_id);

        if(strlen($post_format) == 0)

            $post_format = 'standart';

        $count = 0;

        $comment_entries = get_comments(array( 'type'=> 'comment', 'post_id' => $post->ID ));

        if(count($comment_entries) > 0){

            foreach($comment_entries as $comment){

                if($comment->comment_approved)

                    $count++;

            }

        }


        $tags = get_the_tags();
        if(is_array($tags)){
           
            $tag_out = ''; $num=count($tags); $i=0; if($tags) foreach($tags as $tag): if(++$i === $num){$tag_out .= $tag->name;} else {$tag_out .= '<a href="'.home_url( '/' ).'tag/'.$tag->slug.'">'. $tag->name.'</a>, ';}  endforeach;
        }    
        
        $no_shadow = '';
        if(!$cl_redata['timeline_box_shadow'])
            $no_shadow = 'no_shadow';

        

        $post_categories = wp_get_post_categories( $post_id );
        $cats = '';
            
        foreach($post_categories as $c){
            $cat = get_category( $c );
            $cats .= ' '.$cat->name.',';
        }

        $cats = substr(trim($cats), 0, -1);

        ?>
        

        <article id="post-<?php echo the_ID(); ?>" <?php echo post_class('row-fluid blog-article grid-style '.$no_shadow.' normal'); ?>>                    
            
            <div class="gridbox">
            
         <?php if($post_format == 'standart'){
                $icon_class="pencil";
            }elseif($post_format == 'audio'){
                $icon_class="music";
            }elseif($post_format == 'soundcloud'){
                $icon_class="music";
            }elseif($post_format == 'video'){
                $icon_class="play";
            }elseif($post_format == 'quote'){
                $icon_class="quote-left";
            }elseif($post_format == 'gallery'){
                $icon_class="image";
            }elseif($post_format == 'image'){
                $icon_class="images";
            }


         ?>



                <div class="media">
                  
                    <?php if($post_format == 'audio'){

                        echo do_shortcode('[soundcloud]'.$cl_redata['media_post_link'].'[/soundcloud]');

                    }elseif(get_post_thumbnail_id()){ ?>
                        <a href="<?php echo esc_url(get_permalink()) ?>"><div class="overlay"><div class="post_type_circle"><i class="icon-chevron-right"></i></div></div></a>
                        <img src="<?php echo esc_url(codeless_image_by_id(get_post_thumbnail_id(), '', 'url')) ?>">
                                                        
                    <?php }elseif($post_format == 'gallery'){

                            $slider = new codeless_slideshow(get_the_ID(), 'flexslider');

                            if($slider && $slider->slide_number > 0){
                                
                                $slider->img_size = 'blog_grid';
                                $sliderHtml = $slider->render_slideshow();
                                echo codeless_complex_esc($sliderHtml);

                            }

                    }elseif($post_format == 'video'){

                            $video = ""; 

                            $link = $cl_redata['media_post_link'];

                            if(codeless_backend_is_file( $link, 'html5video')){

                                $video = codeless_html5_video_embed($link);

                            }
                            else if(strpos($link,'<iframe') !== false)
                            {
                                $video = $link;
                            }
                            else
                            {
                                global $wp_embed;
                                $video = $wp_embed->run_shortcode("[embed]".trim($link)."[/embed]");
                            }

                            if(strpos($video, '<a') === 0)
                            {
                                $video = '<iframe src="'.esc_url($link).'"></iframe>';
                            } 

                            echo codeless_complex_esc($video);

                    } ?>
                
                </div>

                <div class="content">
                    <div class="intro">
                        <?php if($post_format == 'quote'){ ?>

                            <ul class="info">
                                <li><?php echo get_the_date() ?></li> 
                                <li>/</li> 
                                <li><?php echo codeless_complex_esc($cats) ?></li>                             
                            </ul>

                            <div class="quote">
                                <i class="icon-quote-left"></i>
                                <p><?php echo get_the_content() ?></p>
                                <span class="author"><?php echo get_the_title() ?></span>
                            </div>

                        <?php }else{ ?>
                        <ul class="info">
                            <li><?php echo get_the_date() ?></li>
                            <li>/</li>  
                            <li><?php echo codeless_complex_esc($cats) ?></li>                             
                        </ul>
                        <h1><a href="<?php echo get_permalink() ?>"><?php echo get_the_title() ?></a></h1>
                        

                        <div class="text">
                            <?php   if($post_format == 'video' || $post_format == 'audio')
                                        echo codeless_text_limit(get_the_content(), 28);
                                    else
                                        echo codeless_text_limit(get_the_content(), 22);   
                            ?>
                        </div>
                        
                        <?php } ?>
                    </div>
                    <a href="<?php echo get_permalink() ?>" class="link_grid"></a>

                </div>
            </div>
        </article>

    <?php endwhile; ?>

    </div>
</div> 
    
    <?php if(!is_single() && (!isset($for_element) || !$for_element)): ?>

        <?php codeless_pagination_display(); ?>
    
    <?php endif; ?>

<?php endif;

?>