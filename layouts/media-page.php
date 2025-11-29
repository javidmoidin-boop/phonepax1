<?php
get_header();
global $kopaCurrentSidebars;
?>

<div id="kopa-main-content">
    <section class="widget-area-1 clearfix">
        <?php kopa_get_headline(); ?>

        <?php
        #WIDGET AREA {1}
        if (is_active_sidebar($kopaCurrentSidebars[0])):            
            dynamic_sidebar($kopaCurrentSidebars[0]);            
        endif;
        ?>
    </section><!--/end widget-area-1-->
    <div class="main-wrapper clearfix">  
        
        <?php KopaLayout::get_breadcrumb(); ?>
        
        <?php
        #WIDGET AREA {6}
        if (is_active_sidebar($kopaCurrentSidebars[1])):            
            dynamic_sidebar($kopaCurrentSidebars[1]);            
        endif;
        ?>
    </div>

</div>
<!--/end KOPA-MAIN-CONTENT-->


<div class="bottom-sidebar clearfix">
    <div class="main-wrapper clearfix">
        <div class="bottom-sidebar-wrapper clearfix">
            <?php
            #WIDGET AREA {7}
            if (is_active_sidebar($kopaCurrentSidebars[2])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-7">';
                dynamic_sidebar($kopaCurrentSidebars[2]);
                echo '</section>';
            endif;
            ?> 

            <?php
            #WIDGET AREA {8}
            if (is_active_sidebar($kopaCurrentSidebars[3])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-8">';
                dynamic_sidebar($kopaCurrentSidebars[3]);
                echo '</section>';
            endif;
            ?>  

            <?php
            #WIDGET AREA {8}
            if (is_active_sidebar($kopaCurrentSidebars[4])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-9">';
                dynamic_sidebar($kopaCurrentSidebars[4]);
                echo '</section>';
            endif;
            ?>             

            <?php
            #WIDGET AREA {9}
            if (is_active_sidebar($kopaCurrentSidebars[5])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-10">';
                dynamic_sidebar($kopaCurrentSidebars[5]);
                echo '</section>';
            endif;
            ?>
        </div>
    </div>
</div>
<!--/end BOTTOM-SIDERBAR-->
<?php
get_footer();
