<?php
/** Local media helpers. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Import a bundled image into the WordPress Media Library. */
function themes_inn_starter_sites_import_image( $relative_path, $title, $alt_text = '' ) {
    $file_path = THEMES_INN_STARTER_SITES_PATH . ltrim( $relative_path, '/' );

    if ( ! file_exists( $file_path ) || ! is_readable( $file_path ) ) {
        return new WP_Error( 'starter_image_missing', __( 'The bundled image could not be found.', 'themes-inn-starter-sites' ) );
    }

    $filename = wp_basename( $file_path );
    $uploads  = wp_upload_dir();
    if ( ! empty( $uploads['error'] ) ) {
        return new WP_Error( 'starter_upload_error', $uploads['error'] );
    }

    $destination = trailingslashit( $uploads['path'] ) . wp_unique_filename( $uploads['path'], $filename );
    if ( ! copy( $file_path, $destination ) ) {
        return new WP_Error( 'starter_copy_failed', __( 'Could not copy the image to the Media Library.', 'themes-inn-starter-sites' ) );
    }

    $filetype = wp_check_filetype( wp_basename( $destination ), null );
    $attachment_id = wp_insert_attachment(
        array(
            'post_mime_type' => $filetype['type'],
            'post_title'     => sanitize_text_field( $title ),
            'post_content'   => '',
            'post_status'    => 'inherit',
        ),
        $destination
    );

    if ( is_wp_error( $attachment_id ) ) {
        wp_delete_file( $destination );
        return $attachment_id;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    $metadata = wp_generate_attachment_metadata( $attachment_id, $destination );
    if ( ! is_wp_error( $metadata ) && ! empty( $metadata ) ) {
        wp_update_attachment_metadata( $attachment_id, $metadata );
    }

    if ( $alt_text ) {
        update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $alt_text ) );
    }

    return (int) $attachment_id;
}
