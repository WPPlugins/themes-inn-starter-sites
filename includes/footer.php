<?php
/** Optional native block footer installation. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_post_themes_inn_starter_footer', 'themes_inn_starter_install_footer' );
function themes_inn_starter_install_footer() {
    if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'Permission denied.', 'themes-inn-starter-sites' ) ); }
    check_admin_referer( 'themes_inn_starter_footer' );
    if ( 'twentytwentythree' !== get_stylesheet() ) { wp_die( esc_html__( 'This footer requires Twenty Twenty-Three.', 'themes-inn-starter-sites' ) ); }
    $existing = get_block_template( get_stylesheet() . '//footer', 'wp_template_part' );
    $content = '<!-- wp:group {"className":"themes-inn-starter-native-footer","layout":{"type":"constrained"}} --><div class="wp-block-group themes-inn-starter-native-footer"><!-- wp:columns {"align":"wide"} --><div class="wp-block-columns alignwide"><!-- wp:column --><div class="wp-block-column"><!-- wp:site-logo {"width":140} /--><!-- wp:paragraph --><p>Add a short description of your business.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Navigation</h3><!-- /wp:heading --><!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} /--></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Contact</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Add your contact information here.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Follow us</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Add your social links here.</p><!-- /wp:paragraph --><!-- wp:social-links --><ul class="wp-block-social-links"></ul><!-- /wp:social-links --></div><!-- /wp:column --></div><!-- /wp:columns --><!-- wp:group {"align":"wide","className":"themes-inn-starter-footer-copyright","layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-group alignwide themes-inn-starter-footer-copyright"><!-- wp:paragraph --><p>©</p><!-- /wp:paragraph --><!-- wp:site-title {"level":0,"isLink":false} /--><!-- wp:paragraph --><p>All rights reserved.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->';
    // Explicit starter links avoid the automatic list of all published pages.
    $links = '';
    foreach ( array( 'home' => 'Home', 'services' => 'Services', 'about-us' => 'About Us', 'blog' => 'Blog', 'contact' => 'Contact' ) as $slug => $label ) {
        $page = get_page_by_path( $slug );
        if ( $page && 'publish' === $page->post_status ) {
            $links .= '<!-- wp:navigation-link ' . wp_json_encode( array( 'label' => $label, 'type' => 'page', 'id' => $page->ID, 'url' => get_permalink( $page ), 'kind' => 'post-type' ) ) . ' /-->';
        }
    }
    if ( $links ) {
        $content = str_replace( '<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} /-->', '<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->' . $links . '<!-- /wp:navigation -->', $content );
    }
    $operation = isset( $_POST['footer_operation'] ) ? sanitize_key( wp_unslash( $_POST['footer_operation'] ) ) : 'install';
    $confirmed = isset( $_POST['confirm_footer'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['confirm_footer'] ) );
    $backup_key = '_themes_inn_starter_footer_backup_v1';
    if ( in_array( $operation, array( 'replace', 'restore' ), true ) ) {
        if ( ! $confirmed || ! $existing || empty( $existing->wp_id ) || ! current_user_can( 'edit_post', $existing->wp_id ) ) {
            wp_die( esc_html__( 'Confirm the action on the existing footer.', 'themes-inn-starter-sites' ) );
        }
        $id = (int) $existing->wp_id;
        $post = get_post( $id );
        if ( ! $post || 'wp_template_part' !== $post->post_type ) { wp_die( esc_html__( 'Invalid footer.', 'themes-inn-starter-sites' ) ); }
        $backup = get_post_meta( $id, $backup_key, true );
        if ( 'restore' === $operation ) {
            if ( ! is_array( $backup ) || ! isset( $backup['content'] ) ) { wp_die( esc_html__( 'No backup is available.', 'themes-inn-starter-sites' ) ); }
            $content = $backup['content'];
        } elseif ( ! metadata_exists( 'post', $id, $backup_key ) ) {
            if ( ! add_post_meta( $id, $backup_key, wp_slash( array( 'content' => $post->post_content ) ), true ) ) { wp_die( esc_html__( 'Could not save the backup. The footer was not changed.', 'themes-inn-starter-sites' ) ); }
        } elseif ( ! is_array( $backup ) || ! isset( $backup['content'] ) ) {
            wp_die( esc_html__( 'The backup is invalid.', 'themes-inn-starter-sites' ) );
        }
        $result = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $content ) ), true );
        $status = is_wp_error( $result ) || ! $result ? 'error' : 'success';
        $message = 'success' !== $status ? __( 'Could not update the footer.', 'themes-inn-starter-sites' ) : ( 'restore' === $operation ? __( 'Original footer restored.', 'themes-inn-starter-sites' ) : __( 'Footer replaced. The original is backed up. Open the Site Editor to edit the footer.', 'themes-inn-starter-sites' ) );
    } else {
    // Preserve any customized footer rather than silently overwriting it.
    if ( $existing && ! empty( $existing->wp_id ) ) {
        $message = __( 'A custom footer already exists. It was not overwritten. Edit it under Appearance > Editor.', 'themes-inn-starter-sites' );
        $status = 'error';
    } else {
        $id = wp_insert_post( array( 'post_type' => 'wp_template_part', 'post_name' => 'footer', 'post_title' => 'Footer', 'post_status' => 'publish', 'post_content' => $content ), true );
        if ( ! is_wp_error( $id ) ) {
            $theme = wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
            $area = wp_set_object_terms( $id, 'footer', 'wp_template_part_area' );
            if ( is_wp_error( $theme ) || is_wp_error( $area ) ) { wp_delete_post( $id, true ); $id = new WP_Error( 'footer_terms', 'Footer registration failed.' ); }
        }
        $status = is_wp_error( $id ) ? 'error' : 'success';
        $message = is_wp_error( $id ) ? $id->get_error_message() : __( 'Footer installed. Open the Site Editor to edit it.', 'themes-inn-starter-sites' );
    }
    }
    wp_safe_redirect( add_query_arg( array( 'page' => 'themes-inn-starter-sites', 'starter_sites_status' => $status, 'starter_sites_notice' => $message ), admin_url( 'admin.php' ) ) );
    exit;
}


add_action( 'wp_enqueue_scripts', 'themes_inn_starter_footer_styles', 30 );
function themes_inn_starter_footer_styles() {
    if ( 'twentytwentythree' !== get_stylesheet() ) { return; }
    $footer = get_block_template( get_stylesheet() . '//footer', 'wp_template_part' );
    if ( ! $footer || false === strpos( $footer->content, 'themes-inn-starter-native-footer' ) ) { return; }
    wp_enqueue_style( 'themes-inn-native-footer', THEMES_INN_STARTER_SITES_URL . 'assets/native-footer.css', array(), THEMES_INN_STARTER_SITES_VERSION );
}
