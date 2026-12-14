<?php

wp_reset_postdata();

?>

    <a href="#" class="scrollup">Scroll</a> 

<?php 
if(function_exists('redux_post_meta'))
if((int) codeless_get_post_id() && !redux_post_meta('cl_redata',(int) codeless_get_post_id(), 'fullscreen_post_style')): ?>
</div>
<?php endif;?>
<!-- Footer -->
<?php 
     
if( is_active_sidebar('footer-column-1') || is_active_sidebar('footer-column-2') || is_active_sidebar('footer-column-3') || is_active_sidebar('footer-column-4') ||  is_active_sidebar('footer-column-5') || is_active_sidebar('footer-column-6')){ ?>
    <div class="footer_wrapper">
        
        <footer id="footer" class="">
            
            <?php if(codeless_get_mod('show_footer') && !codeless_get_mod('show_only_copyright')): ?>
        	<div class="inner">
    	    	<div class="container">
    	        	<div class="row-fluid ff">
                    	<!-- widget -->
    		        	<?php
                        
                        $columns = esc_attr(codeless_get_mod('footer_columns'));
                        for($i = 1; $i <= $columns; $i++): ?>
                            <div class="span<?php echo 12/codeless_complex_esc($columns) ?>">
                            
                                <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('Footer - column'.$i) ) : else : echo "<div class='widget'></div>"; endif; ?>
                                
                            </div>
                        <?php endfor; ?>
    	            </div>
    	        </div>
            </div>
            <?php endif; ?>

            <?php if(codeless_get_mod('show_copyright') || codeless_get_mod('show_only_copyright')): ?>
            <div id="copyright">
    	    	<div class="container">
    	        	<div class="row-fluid">
    		        	<div class="span12 desc"><div class="copyright_text"><?php echo codeless_complex_esc(codeless_get_mod('copyright_text')); ?></div>
                            <div class="pull-right">
                               <?php dynamic_sidebar('Copyright Footer Sidebar') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- #copyright -->
            <?php endif; ?>
        </footer>
    </div>
    <!-- #footer -->

<?php } ?>   


<?php if(codeless_get_mod('site_layout') == 'boxed'): ?> 
</div>
<?php endif; ?>
</div>

<!--end snap content div-->
 <?php if(codeless_get_mod('responsive_menu_dropdown') && codeless_get_mod('responsive_menu_style')=='sidemenu'): ?>
    </div>
<?php endif; ?>

<?php wp_footer(); ?>

</body>
</html>