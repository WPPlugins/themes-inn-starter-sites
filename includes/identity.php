<?php
/** Native site identity and scoped header controls. */
if (!defined('ABSPATH')) exit;
function themes_inn_starter_identity_settings() {
    $v = get_option('themes_inn_starter_header_settings', array());
    return array('width'=>max(40,min(320,(int)($v['width']??140))), 'padding'=>max(0,min(80,(int)($v['padding']??20))), 'sticky'=>!isset($v['sticky']) || (bool)$v['sticky']);
}
add_action('admin_menu',function(){$GLOBALS['themes_inn_starter_identity_hook'] = add_submenu_page('themes-inn-starter-sites',__('Site Identity and Header','themes-inn-starter-sites'),__('Site Identity and Header','themes-inn-starter-sites'),'manage_options','themes-inn-starter-identity','themes_inn_starter_identity_screen');});
add_action('admin_enqueue_scripts',function($hook){
    if (($GLOBALS['themes_inn_starter_identity_hook'] ?? '') !== $hook || !current_user_can('manage_options')) return;
    wp_enqueue_media();
    wp_enqueue_script('themes-inn-starter-identity',THEMES_INN_STARTER_SITES_URL.'assets/identity.js',array('jquery'),THEMES_INN_STARTER_SITES_VERSION,true);
});
add_action('admin_post_themes_inn_starter_save_identity',function(){
    if (!current_user_can('manage_options') || !current_user_can('edit_theme_options')) wp_die(esc_html__('Permission denied.','themes-inn-starter-sites'));
    check_admin_referer('themes_inn_starter_save_identity'); themes_inn_starter_sites_require_supported_theme();
    $ids=array();
    foreach(array('logo','icon') as $key){
        $id=absint(sanitize_text_field(wp_unslash($_POST[$key]??'0')));
        if ($id && !wp_attachment_is_image($id)) wp_die(esc_html__('Select a valid image.','themes-inn-starter-sites'));
        $ids[$key]=$id;
    }
    if ($ids['icon'] && $ids['icon'] !== (int)get_option('site_icon')) {
        $meta=wp_get_attachment_metadata($ids['icon']);
        if (empty($meta['width']) || empty($meta['height']) || $meta['width'] !== $meta['height'] || $meta['width'] < 512) wp_die(esc_html__('The site icon must be a square image at least 512 × 512 px.','themes-inn-starter-sites'));
    }
    update_option('site_logo',$ids['logo']);
    set_theme_mod('custom_logo',$ids['logo']);
    update_option('site_icon',$ids['icon']);
    update_option('blogname',sanitize_text_field(wp_unslash($_POST['site_name']??'')));
    update_option('themes_inn_starter_header_settings',array('width'=>max(40,min(320,(int)sanitize_text_field(wp_unslash($_POST['width']??'140')))),'padding'=>max(0,min(80,(int)sanitize_text_field(wp_unslash($_POST['padding']??'20')))),'sticky'=>isset($_POST['sticky'])));
    wp_safe_redirect(admin_url('admin.php?page=themes-inn-starter-identity&saved=1')); exit;
});
function themes_inn_starter_identity_screen(){ if ( themes_inn_starter_sites_block_unsupported_screen() ) { return; }
    $v=themes_inn_starter_identity_settings();
    $logo=(int)get_option('site_logo',get_theme_mod('custom_logo',0));
    ?> <div class="wrap"><h1><?php esc_html_e('Site Identity and Header','themes-inn-starter-sites'); ?></h1>
    <?php // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only success notice.
 if(isset($_GET['saved'])){ ?><div class="notice notice-success"><p><?php esc_html_e('Changes saved.','themes-inn-starter-sites'); ?></p></div><?php } ?>
    <p><?php esc_html_e('Customize the native WordPress site identity and the header installed by Themes Inn.','themes-inn-starter-sites'); ?></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="themes_inn_starter_save_identity"><?php wp_nonce_field('themes_inn_starter_save_identity'); ?>
    <div class="card" style="max-width:720px"><h2><?php esc_html_e('Site Identity','themes-inn-starter-sites'); ?></h2>
    <p><label for="themes-inn-starter-site-name"><?php esc_html_e('Site Name','themes-inn-starter-sites'); ?></label><br><input class="regular-text" id="themes-inn-starter-site-name" name="site_name" value="<?php echo esc_attr(get_option('blogname')); ?>" required></p>
    <?php foreach(array('logo'=>$logo,'icon'=>(int)get_option('site_icon')) as $key=>$id){ ?>
    <div class="themes-inn-starter-media-field"><h3><?php echo esc_html($key==='logo'?__('Logo','themes-inn-starter-sites'):__('Favicon','themes-inn-starter-sites')); ?></h3>
    <input type="hidden" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($id); ?>"><div class="themes-inn-starter-preview" style="margin:12px 0;max-width:240px"><?php if($id) echo wp_get_attachment_image($id,'medium',false,array('style'=>'max-width:100%;height:auto;')); ?></div>
    <button type="button" class="button themes-inn-starter-select" data-title="<?php esc_attr_e('Select Image','themes-inn-starter-sites'); ?>"><?php esc_html_e('Select or Change Image','themes-inn-starter-sites'); ?></button> <button type="button" class="button themes-inn-starter-remove"><?php esc_html_e('Remove','themes-inn-starter-sites'); ?></button></div>
    <?php } ?><p class="description"><?php esc_html_e('Site icon: square image at least 512 × 512 px. Removing it does not delete the Media Library file.','themes-inn-starter-sites'); ?></p></div>
    <div class="card" style="max-width:720px"><h2><?php esc_html_e('Header','themes-inn-starter-sites'); ?></h2>
    <p><label for="themes-inn-starter-width"><?php esc_html_e('Logo width (px)','themes-inn-starter-sites'); ?></label> <input id="themes-inn-starter-width" name="width" type="number" min="40" max="320" value="<?php echo esc_attr($v['width']); ?>"></p>
    <p><label for="themes-inn-starter-padding"><?php esc_html_e('Vertical padding per side (px)','themes-inn-starter-sites'); ?></label> <input id="themes-inn-starter-padding" name="padding" type="number" min="0" max="80" value="<?php echo esc_attr($v['padding']); ?>"></p>
    <p><label><input type="checkbox" name="sticky" value="1" <?php checked($v['sticky']); ?>> <?php esc_html_e('Keep the header sticky while scrolling','themes-inn-starter-sites'); ?></label></p></div>
    <?php submit_button(__('Save Changes','themes-inn-starter-sites')); ?></form></div><?php
}
