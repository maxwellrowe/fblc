<?php
/* Template Name: LearnDash Panel Template */

do_action( 'codeless_routing_template' , 'page' );
codeless_current_view('page');

$id = codeless_get_post_id(); 
if( function_exists( 'redux_post_meta' ) )
    $replaced = redux_post_meta('cl_redata',(int) $id);

if(!empty($replaced))
    foreach($replaced as $key => $value){
        codeless_set_mod($key, $value);
    }

$layout = codeless_get_page_layout();

if($layout == 'fullwidth')
    $spancontent = 12;
else if($layout == 'dual')
    $spancontent = 6;
else
    $spancontent = 9;


get_header();

get_template_part('includes/view/page_header'); ?>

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

<?php if(!codeless_get_mod('fullscreen_sections_active')): ?>
    
<section id="content" class="composer_content" style="background-color:<?php echo (codeless_get_mod('page_content_background'))?esc_attr(codeless_get_mod('page_content_background')):'#ffffff'; ?>;">
        <?php if($spancontent != 12 || !is_vc()){ ?>
        <div class="container <?php  echo esc_attr($layout) ?>" id="blog">
            <div class="row">
            <?php if($layout == 'sidebar_left' || $layout == 'dual') get_sidebar() ?>   
                <div class="span<?php echo esc_attr($spancontent) ?>">
                    
                    <?php get_template_part( 'includes/view/loop', 'page' ); ?>
                     <!--check if page has comments-->
                    <?php if (comments_open()):?>
                        <div class="comments">
                        <?php comments_template( '/includes/view/blog/comments.php');  ?>
                        </div>
                        
                    <?php endif;?>

                </div>
                <?php
                
                wp_reset_postdata();    
    
                if($layout == 'sidebar_right' || $layout == 'dual') if($layout != 'dual') get_sidebar(); else get_sidebar('dual');

                ?>

            </div>
        </div>
        <?php }else{ ?>

            <?php get_template_part( 'includes/view/loop', 'page' ); wp_reset_postdata(); ?>            
            <?php
                if ( !class_exists( 'WPBakeryShortCode' ) && comments_open() || get_comments_number() ) :
                    comments_template('/includes/view/blog/comments.php');
                endif;
            ?>
        <?php } ?>

</section>

<?php else: ?>
    
    <div id="fullpage">
        <?php get_template_part( 'includes/view/loop', 'page' ); wp_reset_postdata(); ?>
    </div>

<?php endif; ?>

<div class="disclaimer-text" style="padding-bottom: 10px;">
	<div class="container" style="border-top: 1px solid #d9d9d9;padding-top: 10px;">
		<div class="row">
			<div class="span12">
				<?php the_field('disclaimer','option'); ?>
			</div> 
		</div>
	</div> 
</div>

<?php get_footer(); ?>