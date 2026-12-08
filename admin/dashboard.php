<?php
/** Starter Sites administration screen. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'admin_menu', 'themes_inn_starter_sites_admin_menu' );
add_action( 'admin_post_themes_inn_starter_sites_import', 'themes_inn_starter_sites_handle_import' );

function themes_inn_starter_sites_admin_menu() {
    add_menu_page(
        __( 'Starter Sites', 'themes-inn-starter-sites' ),
        __( 'Starter Sites', 'themes-inn-starter-sites' ),
        'manage_options',
        'themes-inn-starter-sites',
        'themes_inn_starter_sites_admin_page',
        'dashicons-layout',
        58
    );
}

function themes_inn_starter_sites_handle_import() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You do not have permission to perform this action.', 'themes-inn-starter-sites' ) );
    }

    check_admin_referer( 'themes_inn_starter_sites_import_action', 'themes_inn_starter_sites_nonce' );
    themes_inn_starter_sites_require_supported_theme();

    $options = array(
        'set_front_page' => isset( $_POST['set_front_page'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['set_front_page'] ) ),
        'create_blog'    => isset( $_POST['create_blog'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['create_blog'] ) ),
    );

    $operation = isset( $_POST['site_operation'] ) ? sanitize_key( wp_unslash( $_POST['site_operation'] ) ) : 'import';
    if ( in_array( $operation, array( 'replace', 'restore' ), true ) ) {
        $result = themes_inn_starter_sites_reset_home( $operation, isset( $_POST['confirm_home'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['confirm_home'] ) ) );
    } else {
        $result = themes_inn_starter_sites_import_bloques_custom( $options );
    }
    if ( is_wp_error( $result ) ) {
        $redirect = add_query_arg(
            array(
                'page'                 => 'themes-inn-starter-sites',
                'starter_sites_status' => 'error',
                'starter_sites_notice' => $result->get_error_message(),
            ),
            admin_url( 'admin.php' )
        );
    } else {
        $redirect = add_query_arg(
            array(
                'page'                 => 'themes-inn-starter-sites',
                'starter_sites_status' => 'success',
                'starter_sites_notice' => $result['message'],
            ),
            admin_url( 'admin.php' )
        );
    }

    wp_safe_redirect( $redirect );
    exit;
}

function themes_inn_starter_sites_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    if ( themes_inn_starter_sites_block_unsupported_screen() ) { return; }

    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only status notice.
    $status = isset( $_GET['starter_sites_status'] ) ? sanitize_key( wp_unslash( $_GET['starter_sites_status'] ) ) : '';
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only notice text.
    $notice = isset( $_GET['starter_sites_notice'] ) ? sanitize_text_field( wp_unslash( $_GET['starter_sites_notice'] ) ) : '';
    $home = get_page_by_path( 'home', OBJECT, 'page' );
    $owned = $home && 'bloques-custom' === get_post_meta( $home->ID, '_themes_inn_starter_site', true );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Themes Inn Starter Sites', 'themes-inn-starter-sites' ); ?></h1>
        <p><?php esc_html_e( 'Choose a design and import it when ready. Activating the plugin does not modify your site.', 'themes-inn-starter-sites' ); ?></p>
        <?php themes_inn_starter_sites_compatibility_notice(); ?>
        <?php if ( $notice ) : ?>
            <div class="notice <?php echo 'success' === $status ? 'notice-success' : 'notice-error'; ?> is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
        <?php endif; ?>
        <div class="card" style="max-width:780px;padding:24px;">
            <h2><?php esc_html_e( 'Bloques Custom', 'themes-inn-starter-sites' ); ?></h2>
            <p><?php esc_html_e( 'Starter site demo with Home, Blog, an original illustration and editable native blocks.', 'themes-inn-starter-sites' ); ?></p>
            <p><strong><?php esc_html_e( 'Includes:', 'themes-inn-starter-sites' ); ?></strong></p>
            <ul style="list-style:disc;padding-left:22px;">
                <li><?php esc_html_e( 'Home page with editable Gutenberg sections.', 'themes-inn-starter-sites' ); ?></li>
                <li><?php esc_html_e( 'Bundled illustration imported into the Media Library.', 'themes-inn-starter-sites' ); ?></li>
                <li><?php esc_html_e( 'Blog page and navigation menu.', 'themes-inn-starter-sites' ); ?></li>
                <li><?php esc_html_e( 'Page design styles load only on imported pages.', 'themes-inn-starter-sites' ); ?></li>
            </ul>
            <?php if ( $owned ) : ?>
                <p><strong><?php esc_html_e( 'Site installed. You do not need to import again when updating the plugin.', 'themes-inn-starter-sites' ); ?></strong></p>
                <p><a class="button" href="<?php echo esc_url( get_edit_post_link( $home->ID ) ); ?>"><?php esc_html_e( 'Edit Home', 'themes-inn-starter-sites' ); ?></a></p>
                <?php foreach ( array( 'replace' => __( 'Reinstall Home Design', 'themes-inn-starter-sites' ), 'restore' => __( 'Restore Previous Home', 'themes-inn-starter-sites' ) ) as $operation => $label ) : ?>
                    <?php if ( 'restore' === $operation && ! metadata_exists( 'post', $home->ID, '_themes_inn_starter_home_backup_v1' ) ) { continue; } ?>
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <input type="hidden" name="action" value="themes_inn_starter_sites_import">
                        <input type="hidden" name="site_operation" value="<?php echo esc_attr( $operation ); ?>">
                        <?php wp_nonce_field( 'themes_inn_starter_sites_import_action', 'themes_inn_starter_sites_nonce' ); ?>
                        <p><label><input type="checkbox" name="confirm_home" value="1" required> <?php esc_html_e( 'I agree to replace the current Home blocks. A backup will be saved. Other pages, header and footer will not be changed.', 'themes-inn-starter-sites' ); ?></label></p>
                        <?php submit_button( $label, 'secondary', 'submit', false ); ?>
                    </form>
                <?php endforeach; ?>
            <?php elseif ( $home ) : ?>
                <p><?php esc_html_e( 'A Home page not created by this importer exists. It will not be overwritten.', 'themes-inn-starter-sites' ); ?></p>
            <?php else : ?>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="themes_inn_starter_sites_import">
                <?php wp_nonce_field( 'themes_inn_starter_sites_import_action', 'themes_inn_starter_sites_nonce' ); ?>
                <p><label><input type="checkbox" name="set_front_page" value="1" checked> <?php esc_html_e( 'Set Home as the front page if none is configured.', 'themes-inn-starter-sites' ); ?></label></p>
                <p><label><input type="checkbox" name="create_blog" value="1" checked> <?php esc_html_e( 'Create Blog and assign it as the posts page if none is assigned.', 'themes-inn-starter-sites' ); ?></label></p>
                <?php submit_button( __( 'Import Site', 'themes-inn-starter-sites' ), 'primary', 'submit', false ); ?>
            </form>
            <?php endif; ?>
            <?php if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && current_user_can( 'edit_theme_options' ) ) : ?>
                <p><a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=themes-inn-starter-appearance' ) ); ?>"><?php esc_html_e( 'Customize Styles', 'themes-inn-starter-sites' ); ?></a></p>
            <?php endif; ?>
        </div>
        <?php if ( 'twentytwentythree' === get_stylesheet() && current_user_can( 'edit_theme_options' ) ) : ?>
        <div class="card" style="max-width:780px;padding:24px;">
            <h2><?php esc_html_e( 'Starter Header', 'themes-inn-starter-sites' ); ?></h2>
            <p><?php esc_html_e( 'Install a header with an editable logo and navigation. It applies site-wide and replaces custom headers only with your confirmation.', 'themes-inn-starter-sites' ); ?></p>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="themes_inn_starter_header">
                <?php wp_nonce_field( 'themes_inn_starter_header' ); ?>
                <?php submit_button( __( 'Install Header', 'themes-inn-starter-sites' ), 'secondary', 'submit', false ); ?>
            </form>
            <?php $header = get_block_template( get_stylesheet() . '//header', 'wp_template_part' ); ?>
            <?php if ( $header && ! empty( $header->wp_id ) ) : ?>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="themes_inn_starter_header">
                <input type="hidden" name="header_operation" value="replace">
                <?php wp_nonce_field( 'themes_inn_starter_header' ); ?>
                <p><label><input type="checkbox" name="confirm_header" value="1" required> <?php esc_html_e( 'I agree to replace the site-wide header. The original will be backed up.', 'themes-inn-starter-sites' ); ?></label></p>
                <?php submit_button( __( 'Replace Header', 'themes-inn-starter-sites' ), 'primary', 'submit', false ); ?>
            </form>
            <?php if ( metadata_exists( 'post', $header->wp_id, '_themes_inn_starter_header_backup_v1' ) ) : ?>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="themes_inn_starter_header">
                <input type="hidden" name="header_operation" value="restore">
                <?php wp_nonce_field( 'themes_inn_starter_header' ); ?>
                <p><label><input type="checkbox" name="confirm_header" value="1" required> <?php esc_html_e( 'I agree to restore the original header and discard subsequent block changes.', 'themes-inn-starter-sites' ); ?></label></p>
                <?php submit_button( __( 'Restore Original Header', 'themes-inn-starter-sites' ), 'secondary', 'submit', false ); ?>
            </form>
            <?php endif; endif; ?>
            <p><a class="button" href="<?php echo esc_url(admin_url('admin.php?page=themes-inn-starter-identity')); ?>"><?php esc_html_e('Customize Site Identity and Header','themes-inn-starter-sites'); ?></a></p>
            <p><a href="<?php echo esc_url( admin_url( 'site-editor.php?postType=wp_template_part&postId=' . rawurlencode( get_stylesheet() . '//header' ) . '&canvas=edit' ) ); ?>"><?php esc_html_e( 'Edit Header and Logo', 'themes-inn-starter-sites' ); ?></a></p>
        </div>
        <?php endif; ?>
        <?php if ( 'twentytwentythree' === get_stylesheet() && current_user_can( 'edit_theme_options' ) ) : ?>
        <div class="card" style="max-width:780px;padding:24px;">
            <h2><?php esc_html_e( 'Starter Footer', 'themes-inn-starter-sites' ); ?></h2>
            <p><?php esc_html_e( 'Install a footer with four editable columns. It applies site-wide and replaces custom footers only with your confirmation.', 'themes-inn-starter-sites' ); ?></p>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="themes_inn_starter_footer">
                <?php wp_nonce_field( 'themes_inn_starter_footer' ); ?>
                <?php submit_button( __( 'Install Footer', 'themes-inn-starter-sites' ), 'secondary', 'submit', false ); ?>
            </form>
            <?php $footer = get_block_template( get_stylesheet() . '//footer', 'wp_template_part' ); ?>
            <?php if ( $footer && ! empty( $footer->wp_id ) ) : ?>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="themes_inn_starter_footer">
                <input type="hidden" name="footer_operation" value="replace">
                <?php wp_nonce_field( 'themes_inn_starter_footer' ); ?>
                <p><label><input type="checkbox" name="confirm_footer" value="1" required> <?php esc_html_e( 'I agree to replace the site-wide footer. The original will be backed up.', 'themes-inn-starter-sites' ); ?></label></p>
                <?php submit_button( __( 'Replace Footer', 'themes-inn-starter-sites' ), 'primary', 'submit', false ); ?>
            </form>
            <?php if ( metadata_exists( 'post', $footer->wp_id, '_themes_inn_starter_footer_backup_v1' ) ) : ?>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="themes_inn_starter_footer">
                <input type="hidden" name="footer_operation" value="restore">
                <?php wp_nonce_field( 'themes_inn_starter_footer' ); ?>
                <p><label><input type="checkbox" name="confirm_footer" value="1" required> <?php esc_html_e( 'I agree to restore the original footer and discard subsequent block changes.', 'themes-inn-starter-sites' ); ?></label></p>
                <?php submit_button( __( 'Restore Original Footer', 'themes-inn-starter-sites' ), 'secondary', 'submit', false ); ?>
            </form>
            <?php endif; endif; ?>
            <p><a class="button" href="<?php echo esc_url(admin_url('admin.php?page=themes-inn-starter-identity')); ?>"><?php esc_html_e('Customize Site Identity and Header','themes-inn-starter-sites'); ?></a></p>
            <p><a href="<?php echo esc_url( admin_url( 'site-editor.php?postType=wp_template_part&postId=' . rawurlencode( get_stylesheet() . '//footer' ) . '&canvas=edit' ) ); ?>"><?php esc_html_e( 'Edit Footer', 'themes-inn-starter-sites' ); ?></a></p>
        </div>
        <?php endif; ?>
        <p class="description" style="max-width:780px;margin-top:16px;"><?php esc_html_e( 'Note: block themes such as Twenty Twenty-Three manage navigation through the Site Editor. A menu is also created under Appearance > Menus when the theme supports that screen.', 'themes-inn-starter-sites' ); ?></p>
    </div>
    <?php
}
