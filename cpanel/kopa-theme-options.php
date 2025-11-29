<?php
/**
 *
 * @package Kopa
 * @subpackage Core
 * @author thethangtran <tranthethang@gmail.com>
 * @since 1.0.0
 *
 */
$theme_options_args = array();
$theme_options_args['wrap_begin'] = '<div class="kopa-opt-fields clearfix"><div class="row clearfix">';
$theme_options_args['wrap_end'] = '</div></div>';
$theme_options_args['label_begin'] = '<div class="col-xs-3 kopa-opt-field-label">';
$theme_options_args['label_end'] = '</div>';
$theme_options_args['control_begin'] = '<div class="col-xs-9">';
$theme_options_args['control_end'] = '</div>';
$theme_options_args['help_classes'] = array();
$theme_options_args['help_begin'] = '<div class="col-xs-9 col-xs-offset-3">';
$theme_options_args['help_end'] = '</div>';
$tabs = KopaInit::get_theme_option_fields();
$kopa_action ='';
if (isset($_GET['action'])) {
    $kopa_action = $_GET['action'];
}
?>
<img id="kopa-loading-gif" src="<?php echo get_template_directory_uri() . '/library/images/loading.gif'; ?>">

<div id="kopa-top-bar">
    <a class="top-button <?php if($kopa_action == 'kopa_cpanel_theme_options' || $kopa_action =='') echo 'active';?>" href="<?php echo admin_url("/themes.php?page=kopa_cpanel_theme_options&action=kopa_cpanel_theme_options"); ?>">Theme Options</a>
    <a class="top-button <?php if($kopa_action == 'kopa_cpanel_sidebar_management') echo 'active';?>" href="<?php echo admin_url("/themes.php?page=kopa_cpanel_theme_options&action=kopa_cpanel_sidebar_management"); ?>">Sidebar Manager</a>
    <a class="top-button <?php if($kopa_action == 'kopa_cpanel_layout_management') echo 'active';?>" href="<?php echo admin_url("/themes.php?page=kopa_cpanel_theme_options&action=kopa_cpanel_layout_management"); ?>">Layout Manager</a>
</div>

<?php
switch ($kopa_action):
    case 'kopa_cpanel_layout_management':
        include_once trailingslashit(get_template_directory()) . '/library/cpanel/layout-manager.php';
        break;
    case 'kopa_cpanel_sidebar_management':
        include_once trailingslashit(get_template_directory()) . '/library/cpanel/sidebar-manager.php';
        break;
    default :
        include_once trailingslashit(get_template_directory()) . '/library/cpanel/theme-options.php';
        break;
endswitch;