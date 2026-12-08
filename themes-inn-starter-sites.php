<?php
/**
 * Plugin Name: Themes Inn Starter Sites
 * Description: Import Themes Inn starter sites with editable WordPress content.
 * Version: 1.0.5
 * Author: Themes Inn
 * Author URI: https://themesinn.site/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: themes-inn-starter-sites
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'THEMES_INN_STARTER_SITES_VERSION', '1.0.5' );
define( 'THEMES_INN_STARTER_SITES_FILE', __FILE__ );
define( 'THEMES_INN_STARTER_SITES_PATH', plugin_dir_path( __FILE__ ) );
define( 'THEMES_INN_STARTER_SITES_URL', plugin_dir_url( __FILE__ ) );

/** The bundled design currently supports the unmodified Twenty Twenty-Three theme. */
function themes_inn_starter_sites_theme_supported() {
    return 'twentytwentythree' === get_stylesheet();
}

/** Prevent design operations on unsupported themes, including direct POST requests. */
function themes_inn_starter_sites_require_supported_theme() {
    if ( ! themes_inn_starter_sites_theme_supported() ) {
        wp_die( esc_html__( 'Activate Twenty Twenty-Three before using this starter design.', 'themes-inn-starter-sites' ), '', array( 'response' => 403, 'back_link' => true ) );
    }
}

/** Show compatibility information and a link to WordPress theme management. */
function themes_inn_starter_sites_compatibility_notice() {
    $supported = themes_inn_starter_sites_theme_supported();
    echo '<div class="notice ' . ( $supported ? 'notice-success' : 'notice-warning' ) . '"><p><strong>';
    if ( $supported ) {
        esc_html_e( 'Compatible theme detected: Twenty Twenty-Three.', 'themes-inn-starter-sites' );
    } else {
        esc_html_e( 'Theme compatibility: Twenty Twenty-Three is required.', 'themes-inn-starter-sites' );
    }
    echo '</strong></p>';
    if ( ! $supported ) {
        echo '<p>' . esc_html__( 'Install and activate Twenty Twenty-Three before importing or customizing this starter site. Your theme will not be changed automatically.', 'themes-inn-starter-sites' ) . '</p>';
        if ( current_user_can( 'switch_themes' ) ) {
            echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'themes.php' ) ) . '">' . esc_html__( 'Manage Themes', 'themes-inn-starter-sites' ) . '</a></p>';
        }
        if ( current_user_can( 'install_themes' ) && ! wp_get_theme( 'twentytwentythree' )->exists() ) {
            echo '<p><a class="button" href="' . esc_url( add_query_arg( 'search', 'Twenty Twenty-Three', admin_url( 'theme-install.php' ) ) ) . '">' . esc_html__( 'Find Twenty Twenty-Three', 'themes-inn-starter-sites' ) . '</a></p>';
        }
    }
    echo '</div>';
}

/** Render a compatibility screen instead of unsupported design controls. */
function themes_inn_starter_sites_block_unsupported_screen() {
    if ( themes_inn_starter_sites_theme_supported() ) {
        return false;
    }
    echo '<div class="wrap"><h1>' . esc_html__( 'Themes Inn Starter Sites', 'themes-inn-starter-sites' ) . '</h1>';
    themes_inn_starter_sites_compatibility_notice();
    echo '</div>';
    return true;
}

require_once THEMES_INN_STARTER_SITES_PATH . 'includes/importer.php';
require_once THEMES_INN_STARTER_SITES_PATH . 'includes/media.php';
require_once THEMES_INN_STARTER_SITES_PATH . 'admin/dashboard.php';
require_once THEMES_INN_STARTER_SITES_PATH . 'includes/header.php';
require_once THEMES_INN_STARTER_SITES_PATH . 'includes/footer.php';

add_action( 'wp_enqueue_scripts', 'themes_inn_starter_sites_enqueue_frontend_styles' );
/**
 * Load starter-site styles only on pages imported by this plugin.
 */
function themes_inn_starter_sites_enqueue_frontend_styles() {
    if ( ! is_singular( 'page' ) ) {
        return;
    }

    $post_id = get_queried_object_id();
    if ( ! $post_id || ! get_post_meta( $post_id, '_themes_inn_starter_site', true ) ) {
        return;
    }

    wp_enqueue_style(
        'themes-inn-starter-sites',
        THEMES_INN_STARTER_SITES_URL . 'assets/starter-sites.css',
        array(),
        THEMES_INN_STARTER_SITES_VERSION
    );
}

add_filter( 'body_class', 'themes_inn_starter_sites_body_class' );
/** Add a body class to pages created by Starter Sites. */
function themes_inn_starter_sites_body_class( $classes ) {
    if ( is_singular( 'page' ) ) {
        $post_id = get_queried_object_id();
        if ( $post_id && get_post_meta( $post_id, '_themes_inn_starter_site', true ) ) {
            $classes[] = 'themes-inn-starter-site';
        }
    }
    return $classes;
}

require_once THEMES_INN_STARTER_SITES_PATH . 'includes/appearance.php';
require_once THEMES_INN_STARTER_SITES_PATH . 'includes/interior.php';

require_once THEMES_INN_STARTER_SITES_PATH . 'includes/navigation.php';

require_once THEMES_INN_STARTER_SITES_PATH . 'includes/identity.php';
