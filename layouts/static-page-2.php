<?php
get_header();
global $kopaCurrentSidebars;
?>

<div id="kopa-main-content">
    <section class="widget-area-1 clearfix">
        <?php kopa_get_headline(); ?>
        <!--/end widget.kopa-list-post-no-thumb-->
    </section>
    <!--/end widget-area-1-->

    <div class="clear"></div>

    <div class="main-wrapper clearfix">

        <?php KopaLayout::get_breadcrumb(); ?>

        <div class="elements-main clearfix">     
            <div class="row clearfix">
                <?php
                $post_wrap_classes = array('entry-content', 'kopa-site-content', 'col-xs-12');
                if (is_active_sidebar($kopaCurrentSidebars[0])) {
                    $post_wrap_classes[] = 'col-md-8';
                    $post_wrap_classes[] = 'col-sm-8';
                } else {
                    $post_wrap_classes[] = 'col-md-12';
                    $post_wrap_classes[] = 'col-sm-12';
                }
                ?>

                <div class="<?php echo implode(' ', $post_wrap_classes); ?>">
                    <?php
                    if (have_posts()):
                        while (have_posts()) : the_post();
                            ?>
                            <div <?php post_class(); ?>>

                                <?php the_content(); ?>   

                                <?php
                                wp_link_pages(array(
                                    'before' => '<div class="page-link clearfix"><div class="pull-right"><span class="page-links-title">' . __('Parts', kopa_get_domain()) . '</span>',
                                    'after' => '</div></div>',
                                    'next_or_number' => 'number',
                                    'pagelink' => '<span>%</span>',
                                    'echo' => 1
                                ));
                                ?> 

                            </div>             

                            <?php // comments_template(); ?>                           

                            <?php
                        endwhile;
                    else:
                        printf('<blockquote>%1$s</blockquote>', __('Nothing Found...', kopa_get_domain()));
                    endif;
                    ?> 
                </div>

                <?php
                #WIDGET AREA {5}
                if (is_active_sidebar($kopaCurrentSidebars[0])):
                    echo '<div class="col-md-4 col-sm-4 col-xs-12">';
                    echo '<aside class="widget-area-5">';
                    dynamic_sidebar($kopaCurrentSidebars[0]);
                    echo '</aside>';
                    echo '</div>';
                endif;
                ?>
            </div>
        </div>
        <!--/elements-main-->
    </div>
</div>
<!--/end KOPA-MAIN-CONTENT-->


<div class="bottom-sidebar clearfix">
    <div class="main-wrapper clearfix">
        <div class="bottom-sidebar-wrapper clearfix">
            <?php
            #WIDGET AREA {7}
            if (is_active_sidebar($kopaCurrentSidebars[1])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-7">';
                dynamic_sidebar($kopaCurrentSidebars[1]);
                echo '</section>';
            endif;
            ?> 

            <?php
            #WIDGET AREA {8}
            if (is_active_sidebar($kopaCurrentSidebars[2])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-8">';
                dynamic_sidebar($kopaCurrentSidebars[2]);
                echo '</section>';
            endif;
            ?>  

            <?php
            #WIDGET AREA {8}
            if (is_active_sidebar($kopaCurrentSidebars[3])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-9">';
                dynamic_sidebar($kopaCurrentSidebars[3]);
                echo '</section>';
            endif;
            ?>             

            <?php
            #WIDGET AREA {9}
            if (is_active_sidebar($kopaCurrentSidebars[4])):
                echo '<section class="col-md-3 col-sm-3 col-xs-12 widget-area-10">';
                dynamic_sidebar($kopaCurrentSidebars[4]);
                echo '</section>';
            endif;
            ?>
        </div>
    </div>
</div>
<!--/end BOTTOM-SIDERBAR-->
<?php
get_footer();
