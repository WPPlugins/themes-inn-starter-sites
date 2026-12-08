<?php
/** Optional native block header installation. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_post_themes_inn_starter_header', 'themes_inn_starter_install_header' );
function themes_inn_starter_install_header() {
    if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'Permission denied.', 'themes-inn-starter-sites' ) ); }
    check_admin_referer( 'themes_inn_starter_header' );
    if ( 'twentytwentythree' !== get_stylesheet() ) { wp_die( esc_html__( 'This header requires Twenty Twenty-Three.', 'themes-inn-starter-sites' ) ); }
    $existing = get_block_template( get_stylesheet() . '//header', 'wp_template_part' );
    $content = '<!-- wp:group {"className":"themes-inn-starter-native-header","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"20px","bottom":"20px","left":"24px","right":"24px"}}}} -->
<div class="wp-block-group themes-inn-starter-native-header" style="padding-top:20px;padding-right:24px;padding-bottom:20px;padding-left:24px"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-logo {"width":140} /--><!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"}} /--></div>
<!-- /wp:group --></div><!-- /wp:group -->';
    $operation = isset( $_POST['header_operation'] ) ? sanitize_key( wp_unslash( $_POST['header_operation'] ) ) : 'install';
    $confirmed = isset( $_POST['confirm_header'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['confirm_header'] ) );
    $backup_key = '_themes_inn_starter_header_backup_v1';
    if ( in_array( $operation, array( 'replace', 'restore' ), true ) ) {
        if ( ! $confirmed || ! $existing || empty( $existing->wp_id ) || ! current_user_can( 'edit_post', $existing->wp_id ) ) {
            wp_die( esc_html__( 'Confirm the action on the existing header.', 'themes-inn-starter-sites' ) );
        }
        $id = (int) $existing->wp_id;
        $post = get_post( $id );
        if ( ! $post || 'wp_template_part' !== $post->post_type ) { wp_die( esc_html__( 'Invalid header.', 'themes-inn-starter-sites' ) ); }
        $backup = get_post_meta( $id, $backup_key, true );
        if ( 'restore' === $operation ) {
            if ( ! is_array( $backup ) || ! isset( $backup['content'] ) ) { wp_die( esc_html__( 'No backup is available.', 'themes-inn-starter-sites' ) ); }
            $content = $backup['content'];
        } elseif ( ! metadata_exists( 'post', $id, $backup_key ) ) {
            if ( ! add_post_meta( $id, $backup_key, wp_slash( array( 'content' => $post->post_content ) ), true ) ) { wp_die( esc_html__( 'Could not save the backup. The header was not changed.', 'themes-inn-starter-sites' ) ); }
        } elseif ( ! is_array( $backup ) || ! isset( $backup['content'] ) ) {
            wp_die( esc_html__( 'The backup is invalid.', 'themes-inn-starter-sites' ) );
        }
        $result = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $content ) ), true );
        $status = is_wp_error( $result ) || ! $result ? 'error' : 'success';
        $message = 'success' !== $status ? __( 'Could not update the header.', 'themes-inn-starter-sites' ) : ( 'restore' === $operation ? __( 'Original header restored.', 'themes-inn-starter-sites' ) : __( 'Header replaced. The original is backed up. Open Site Identity and Header to select your logo.', 'themes-inn-starter-sites' ) );
    } else {
    // Preserve any customized header rather than silently overwriting it.
    if ( $existing && ! empty( $existing->wp_id ) ) {
        $message = __( 'A custom header already exists. It was not overwritten. Edit it under Appearance > Editor.', 'themes-inn-starter-sites' );
        $status = 'error';
    } else {
        $id = wp_insert_post( array( 'post_type' => 'wp_template_part', 'post_name' => 'header', 'post_title' => 'Header', 'post_status' => 'publish', 'post_content' => $content ), true );
        if ( ! is_wp_error( $id ) ) {
            $theme = wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
            $area = wp_set_object_terms( $id, 'header', 'wp_template_part_area' );
            if ( is_wp_error( $theme ) || is_wp_error( $area ) ) { wp_delete_post( $id, true ); $id = new WP_Error( 'header_terms', 'Header registration failed.' ); }
        }
        $status = is_wp_error( $id ) ? 'error' : 'success';
        $message = is_wp_error( $id ) ? $id->get_error_message() : __( 'Header installed. Use Site Identity and Header to select your logo and Navigation to edit links.', 'themes-inn-starter-sites' );
    }
    }
    wp_safe_redirect( add_query_arg( array( 'page' => 'themes-inn-starter-sites', 'starter_sites_status' => $status, 'starter_sites_notice' => $message ), admin_url( 'admin.php' ) ) );
    exit;
}

/** Load sticky positioning site-wide only when our native header is installed. */
add_action( 'wp_enqueue_scripts', 'themes_inn_starter_sticky_header_styles', 20 );
function themes_inn_starter_sticky_header_styles() {
    if ( 'twentytwentythree' !== get_stylesheet() ) { return; }
    $header = get_block_template( get_stylesheet() . '//header', 'wp_template_part' );
    if ( ! $header || false === strpos( $header->content, 'themes-inn-starter-native-header' ) ) { return; }
    wp_enqueue_style( 'themes-inn-sticky-header', THEMES_INN_STARTER_SITES_URL . 'assets/sticky-header.css', array(), THEMES_INN_STARTER_SITES_VERSION );
    $settings = themes_inn_starter_identity_settings();
    $selector = '.wp-site-blocks > header.wp-block-template-part:has(.themes-inn-starter-native-header)';
    $css = '.themes-inn-starter-native-header{padding-top:'.$settings['padding'].'px !important;padding-bottom:'.$settings['padding'].'px !important;} .themes-inn-starter-native-header .wp-block-site-logo img{width:'.$settings['width'].'px !important;max-width:100%;height:auto;}';
    if (!$settings['sticky']) $css .= $selector.'{position:relative !important;top:auto !important;}';
    wp_add_inline_style('themes-inn-sticky-header',$css);
    $appearance = themes_inn_starter_appearance_values();
    wp_add_inline_style( 'themes-inn-sticky-header', '.themes-inn-starter-native-header{--themes-inn-starter-nav-accent:' . $appearance['accent'] . ';}' );
}
