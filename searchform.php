<form method="get" class="search-form" action="<?php echo trailingslashit(home_url()); ?>">        
    <input type="text"  name="s" placeholder="<?php _e('Search...', kopa_get_domain()); ?>" onfocus="this.placeholder = ''" onblur="this.placeholder = '<?php _e('Search...', kopa_get_domain()); ?>'">    
    <button type="submit" class="search-submit"><?php echo KopaIcon::getIcon('fa fa-search'); ?></button>
</form>
