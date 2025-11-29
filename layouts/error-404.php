<?php
get_header();
global $kopaCurrentSidebars;
?>

<div id="kopa-main-content">
    <section class="widget-area-1 clearfix">
        <?php kopa_get_headline(); ?>
    </section>

    <div class="clear"></div>

    <div class="main-wrapper clearfix">   
        <section class="error-404 clearfix">

            <div class="left-col">
                <p><?php _e('404', kopa_get_domain()); ?></p>
            </div>
            <div class="right-col">
                <h1><?php _e('Page not found...', kopa_get_domain()); ?></h1>
                <p><?php _e("We're sorry, but we can't find the page you were looking for. It's probably some thing we've done wrong but now we know about it we'll try to fix it. In the meantime, try one of this options:", kopa_get_domain()); ?></p>
                <ul class="arrow-list">
                    <li><a href="javascript: history.go(-1);"><?php _e('Go back to previous page', kopa_get_domain()); ?></a></li>
                    <li><a href="<?php echo home_url(); ?>"><?php _e('Go to homepage', kopa_get_domain()); ?></a></li>
                </ul>
            </div>

        </section>
    </div>		
</div>

<div class="bottom-sidebar clearfix">
    <div class="main-wrapper clearfix">
        <div class="bottom-sidebar-wrapper clearfix">
            <?php
            #WIDGET AREA {7}
            if (is_active_sidebar($kopaCurrentSidebars[0])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-7">';
                dynamic_sidebar($kopaCurrentSidebars[0]);
                echo '</section>';
            endif;
            ?> 

            <?php
            #WIDGET AREA {8}
            if (is_active_sidebar($kopaCurrentSidebars[1])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-8">';
                dynamic_sidebar($kopaCurrentSidebars[1]);
                echo '</section>';
            endif;
            ?>  

            <?php
            #WIDGET AREA {8}
            if (is_active_sidebar($kopaCurrentSidebars[2])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-9">';
                dynamic_sidebar($kopaCurrentSidebars[2]);
                echo '</section>';
            endif;
            ?>             

            <?php
            #WIDGET AREA {9}
            if (is_active_sidebar($kopaCurrentSidebars[3])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-10">';
                dynamic_sidebar($kopaCurrentSidebars[3]);
                echo '</section>';
            endif;
            ?>
        </div>
    </div>
</div>
<!--/end BOTTOM-SIDERBAR-->

<?php
get_footer();
