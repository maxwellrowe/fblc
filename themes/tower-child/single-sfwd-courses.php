<?php

codeless_current_view('single_blog');

$id = codeless_get_post_id(); 
if( function_exists( 'redux_post_meta' ) )
    $replaced = redux_post_meta('cl_redata',(int) $id);

if(!empty($replaced))
    foreach($replaced as $key => $value){
        codeless_set_mod($key, $value);
    }

$spancontent = 12;

$layout = 'fullwidth';

if($layout == 'fullwidth')
    $spancontent = 12;
else if($layout == 'dual')
    $spancontent = 6;
else
    $spancontent = 9;


$blog_page = codeless_get_mod('blogpage');

get_header();

?>
<div class="panel-bar" style="background-color: #2e98ea; padding-top: 10px ; padding-bottom: 10px;">
	<div class="container">
		<div class="row">
			<div class="span6">
				<div class="wpb_wrapper">
					<?php $panel_title = get_post_custom_values('Panel Title');  ?>
					<h4 style="color: #ffffff;text-align: left" class="vc_custom_heading panel-heading"><?php if(is_array($panel_title) && count($panel_title) > 0){ echo $panel_title[0]; } else { ?>Online Training<?php } ?></h4>
				</div> 
			</div>
			<div class="span6">
				<div class="wpb_wrapper">
					<?php
						if(is_user_logged_in()){
							$current_user = wp_get_current_user();
							if($current_user->roles[0] == "group_leader"){
								wp_nav_menu( array(
									'theme_location' => 'gl-panel-menu',
									'container_class' => 'panel-menu'
								));
							} else {
								wp_nav_menu( array(
									'theme_location' => 'user-panel-menu',
									'container_class' => 'panel-menu'
								));
							}
						} else if(($locations = get_nav_menu_locations()) && isset($locations['user-panel-menu'])){
							wp_nav_menu( array(
								'theme_location' => 'user-panel-menu',
								'container_class' => 'panel-menu'
							));
						}
					?>
				</div>
			</div> 
		</div>
	</div> 
</div>

 
<?php if( class_exists( 'Cl_Framework_Manager' ) ) get_template_part('includes/view/page_header'); ?>
<?php if(!codeless_get_mod('fullscreen_post_style')): ?>
<section id="content" class="<?php echo esc_attr($layout) ?>"  style="background-color:<?php echo (codeless_get_mod('page_content_background'))?esc_attr(codeless_get_mod('page_content_background')):'#ffffff'; ?>;">
        
        <div class="container" id="blog">
            <div class="row">

            <?php if($layout == 'sidebar_left' || $layout == 'dual') get_sidebar() ?>    

                <div class="span<?php echo esc_attr($spancontent) ?>">
                    
                    <?php get_template_part( 'includes/view/blog/loop', 'index' ); ?>
                    <?php //codeless_author_box(); ?>
                    <?php wp_link_pages() ?>
                    <?php comments_template( '/includes/view/blog/comments.php');  ?>
                </div>

            <?php wp_reset_postdata(); ?> 

            <?php if($layout == 'sidebar_right' || $layout == 'dual') if($layout != 'dual') get_sidebar(); else get_sidebar('dual'); ?>   

            </div>
        </div>
        
        

</section>
<?php endif; ?>
<?php if(codeless_get_mod('fullscreen_post_style')): ?>
    <?php get_template_part('includes/view/blog/single', 'fullscreen'); ?>
<?php endif; ?>

        <div class="nav-growpop">
            <?php if(is_object(get_previous_post())): ?>
            <a class="prev" href="<?php echo esc_url(get_permalink(get_previous_post()->ID)); ?>">
                <span class="icon-wrap"><i class="icon-angle-left"></i></span>
                <div>
                    <h3><?php echo esc_html(get_previous_post()->post_title); ?></h3>
                    <?php if(has_post_thumbnail(get_previous_post()->ID)): ?>
                    <img src="<?php echo esc_url(codeless_image_by_id(get_post_thumbnail_id(get_previous_post()->ID), 'blog_grid', 'url')) ?>" alt="Previous thumb"/>
                    <?php endif; ?>
                </div>
            </a>

            <?php endif; ?>
            <?php if(is_object(get_next_post())): ?>
            <a class="next" href="<?php echo get_permalink(get_next_post()->ID); ?>">
                <span class="icon-wrap"><i class="icon-angle-right"></i></span>
                <div>
                    <h3><?php echo esc_html(get_next_post()->post_title); ?></h3>
                    <?php if(has_post_thumbnail(get_next_post()->ID)): ?>
                    <img src="<?php echo esc_url(codeless_image_by_id(get_post_thumbnail_id(get_next_post()->ID), 'blog_grid', 'url')) ?>" alt="Next thumb"/>
                    <?php endif; ?>
                </div>
            </a>
            <?php endif; ?> 
        </div>

<?php get_footer(); ?>