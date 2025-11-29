<footer id="kopa-footer">
    <?php
    #FOOTER MENU
    if (has_nav_menu('footer-nav')) {
        wp_nav_menu(
                array(
                    'theme_location' => 'footer-nav',
                    'container' => 'nav',
                    'conatiner_id' => 'footer-nav',
                    'container_class' => 'footer-nav',
                    'menu_id' => 'footer-menu',
                    'menu_class' => 'footer-menu clearfix'
                )
        );
    }
    ?>

    <?php $footer_infor = KopaOptions::get_option('copyright'); ?>
    <?php if ($footer_infor): ?>
        <div class="copyright">
            <p><?php echo $footer_infor; ?></p>
        </div>            
    <?php endif; ?>
</footer>
</div>
<p id="back-top"><a href="#top" rel="nofollow"><?php echo KopaIcon::getIcon('fa fa-angle-up');?></a></p>    
<?php wp_footer(); ?>
</body>