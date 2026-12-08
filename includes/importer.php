<?php
/** Starter site import routines. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Build the home page content using native Gutenberg blocks. */
function themes_inn_starter_sites_home_content( $image_id ) {
    $image = wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'wp-image-' . absint( $image_id ), 'alt' => __( 'Abstract geometric illustration', 'themes-inn-starter-sites' ) ) );
    if ( ! $image ) {
        return new WP_Error( 'starter_image_markup_failed', __( 'Could not prepare the hero image.', 'themes-inn-starter-sites' ) );
    }

    $blocks = array(
        '<!-- wp:group {"align":"full","className":"themes-inn-starter-site themes-inn-starter-hero","layout":{"type":"constrained"}} -->',
        '<div class="wp-block-group alignfull themes-inn-starter-site themes-inn-starter-hero"><!-- wp:columns {"verticalAlignment":"center","className":"themes-inn-starter-hero__columns"} -->',
        '<div class="wp-block-columns are-vertically-aligned-center themes-inn-starter-hero__columns"><!-- wp:column {"verticalAlignment":"center","width":"55%","className":"themes-inn-starter-hero__content"} -->',
        '<div class="wp-block-column is-vertically-aligned-center themes-inn-starter-hero__content" style="flex-basis:55%"><!-- wp:paragraph {"className":"themes-inn-starter-eyebrow"} --><p class="themes-inn-starter-eyebrow">Digital experiences</p><!-- /wp:paragraph -->',
        '<!-- wp:heading {"level":1,"className":"themes-inn-starter-hero__title"} --><h1 class="wp-block-heading themes-inn-starter-hero__title">We create digital experiences that move brands forward.</h1><!-- /wp:heading -->',
        '<!-- wp:paragraph {"className":"themes-inn-starter-lead"} --><p class="themes-inn-starter-lead">A modern approach to technology, design and digital products built to create meaningful experiences.</p><!-- /wp:paragraph -->',
        '<!-- wp:buttons {"className":"themes-inn-starter-actions"} --><div class="wp-block-buttons themes-inn-starter-actions"><!-- wp:button {"className":"themes-inn-starter-button-primary"} --><div class="wp-block-button themes-inn-starter-button-primary"><a class="wp-block-button__link wp-element-button" href="#about">Explore more</a></div><!-- /wp:button -->',
        '<!-- wp:button {"className":"themes-inn-starter-button-secondary"} --><div class="wp-block-button themes-inn-starter-button-secondary"><a class="wp-block-button__link wp-element-button" href="#contact">Let’s talk</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column -->',
        '<!-- wp:column {"verticalAlignment":"center","width":"45%","className":"themes-inn-starter-hero__visual"} --><div class="wp-block-column is-vertically-aligned-center themes-inn-starter-hero__visual" style="flex-basis:45%"><!-- wp:image {"id":' . absint( $image_id ) . ',"sizeSlug":"large","linkDestination":"none","className":"themes-inn-starter-hero__image"} --><figure class="wp-block-image size-large themes-inn-starter-hero__image">' . $image . '</figure><!-- /wp:image --></div><!-- /wp:column --></div><!-- /wp:columns --></div><!-- /wp:group -->',
        '<!-- wp:group {"align":"full","anchor":"about","className":"themes-inn-starter-section themes-inn-starter-steps","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull themes-inn-starter-section themes-inn-starter-steps" id="about"><!-- wp:group {"className":"themes-inn-starter-container","layout":{"type":"constrained"}} --><div class="wp-block-group themes-inn-starter-container">',
        '<!-- wp:paragraph {"className":"themes-inn-starter-eyebrow"} --><p class="themes-inn-starter-eyebrow">Why Bloques Custom</p><!-- /wp:paragraph -->',
        '<!-- wp:heading {"className":"themes-inn-starter-section__title"} --><h2 class="wp-block-heading themes-inn-starter-section__title">Everything you need to build a better WordPress website.</h2><!-- /wp:heading -->',
        '<!-- wp:columns {"className":"themes-inn-starter-steps-grid"} --><div class="wp-block-columns themes-inn-starter-steps-grid">',
    );

    $steps = array(
        array( '01', 'Start', 'Start with a clean WordPress theme built around native blocks and a flexible design system.' ),
        array( '02', 'Customize', 'Choose colors, typography, spacing and global styles to make the design your own.' ),
        array( '03', 'Build', 'Combine ready-to-use sections and patterns to create pages quickly without unnecessary complexity.' ),
        array( '04', 'Launch', 'Publish a fast, responsive and professional website that is ready to grow with your business.' ),
    );
    foreach ( $steps as $step ) {
        $blocks[] = '<!-- wp:column {"className":"themes-inn-starter-step"} --><div class="wp-block-column themes-inn-starter-step"><!-- wp:paragraph {"className":"themes-inn-starter-step__number"} --><p class="themes-inn-starter-step__number">' . esc_html( $step[0] ) . '</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"themes-inn-starter-step__title"} --><h3 class="wp-block-heading themes-inn-starter-step__title">' . esc_html( $step[1] ) . '</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"themes-inn-starter-step__text"} --><p class="themes-inn-starter-step__text">' . esc_html( $step[2] ) . '</p><!-- /wp:paragraph --></div><!-- /wp:column -->';
    }

    $blocks[] = '</div><!-- /wp:columns --></div><!-- /wp:group --></div><!-- /wp:group -->';
    $blocks[] = '<!-- wp:group {"align":"full","className":"themes-inn-starter-section themes-inn-starter-benefits","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull themes-inn-starter-section themes-inn-starter-benefits"><!-- wp:columns {"className":"themes-inn-starter-container themes-inn-starter-benefits__columns"} --><div class="wp-block-columns themes-inn-starter-container themes-inn-starter-benefits__columns">';
    $blocks[] = '<!-- wp:column {"width":"42%","className":"themes-inn-starter-benefits__intro"} --><div class="wp-block-column themes-inn-starter-benefits__intro" style="flex-basis:42%"><!-- wp:paragraph {"className":"themes-inn-starter-eyebrow"} --><p class="themes-inn-starter-eyebrow">Why this design</p><!-- /wp:paragraph --><!-- wp:heading {"className":"themes-inn-starter-section__title"} --><h2 class="wp-block-heading themes-inn-starter-section__title">Everything you need. Nothing you don’t.</h2><!-- /wp:heading --><!-- wp:paragraph {"className":"themes-inn-starter-lead"} --><p class="themes-inn-starter-lead">A clean, flexible WordPress design that helps you create a professional website without unnecessary complexity.</p><!-- /wp:paragraph --></div><!-- /wp:column -->';
    $blocks[] = '<!-- wp:column {"width":"58%","className":"themes-inn-starter-benefits__list"} --><div class="wp-block-column themes-inn-starter-benefits__list" style="flex-basis:58%">';
    $benefits = array(
        array( '01', 'Fast', 'A lightweight structure designed with performance in mind.' ),
        array( '02', 'Flexible', 'Adapt colors, typography and layouts to your project.' ),
        array( '03', 'Responsive', 'A considered layout for desktop, tablet and mobile.' ),
        array( '04', 'WordPress native', 'Built with Gutenberg blocks, without requiring a page builder.' ),
    );
    foreach ( $benefits as $benefit ) {
        $blocks[] = '<!-- wp:group {"className":"themes-inn-starter-benefit","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group themes-inn-starter-benefit"><!-- wp:paragraph {"className":"themes-inn-starter-benefit__number"} --><p class="themes-inn-starter-benefit__number">' . esc_html( $benefit[0] ) . '</p><!-- /wp:paragraph --><!-- wp:group {"className":"themes-inn-starter-benefit__body","layout":{"type":"constrained"}} --><div class="wp-block-group themes-inn-starter-benefit__body"><!-- wp:heading {"level":3,"className":"themes-inn-starter-benefit__title"} --><h3 class="wp-block-heading themes-inn-starter-benefit__title">' . esc_html( $benefit[1] ) . '</h3><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html( $benefit[2] ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->';
    }
    $blocks[] = '</div><!-- /wp:column --></div><!-- /wp:columns --></div><!-- /wp:group -->';
    $blocks[] = '<!-- wp:group {"align":"full","anchor":"contact","className":"themes-inn-starter-cta","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull themes-inn-starter-cta" id="contact"><!-- wp:group {"className":"themes-inn-starter-container themes-inn-starter-cta__inner","layout":{"type":"constrained"}} --><div class="wp-block-group themes-inn-starter-container themes-inn-starter-cta__inner"><!-- wp:heading {"className":"themes-inn-starter-cta__title"} --><h2 class="wp-block-heading themes-inn-starter-cta__title">Ready to make it yours?</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Replace this text with a short introduction to your business and invite visitors to get in touch.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"themes-inn-starter-cta__button"} --><div class="wp-block-button themes-inn-starter-cta__button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com">Contact us</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group --></div><!-- /wp:group -->';

    return implode( "\n", $blocks );
}

/** Import the Bloques Custom starter site without replacing existing content. */
function themes_inn_starter_sites_import_bloques_custom( $options = array() ) {
    $options = wp_parse_args(
        $options,
        array(
            'set_front_page' => true,
            'create_blog'    => true,
        )
    );

    $existing_home = get_page_by_path( 'home', OBJECT, 'page' );
    if ( $existing_home ) {
        return new WP_Error( 'starter_home_exists', __( 'A page with the /home slug already exists. No content was changed.', 'themes-inn-starter-sites' ) );
    }

    $image_id = themes_inn_starter_sites_import_image(
        'sites/bloques-custom/assets/images/hero-abstract.png',
        __( 'Bloques Custom – Hero illustration', 'themes-inn-starter-sites' ),
        __( 'Abstract geometric composition in neutral and orange tones', 'themes-inn-starter-sites' )
    );
    if ( is_wp_error( $image_id ) ) {
        return $image_id;
    }

    $content = themes_inn_starter_sites_home_content( $image_id );
    if ( is_wp_error( $content ) ) {
        wp_delete_attachment( $image_id, true );
        return $content;
    }

    $home_id = wp_insert_post(
        array(
            'post_title'   => 'Home',
            'post_name'    => 'home',
            'post_content' => $content,
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ),
        true
    );
    if ( is_wp_error( $home_id ) ) {
        wp_delete_attachment( $image_id, true );
        return $home_id;
    }
    update_post_meta( $home_id, '_themes_inn_starter_site', 'bloques-custom' );

    $created = array( 'Home' );
    $blog_id = 0;
    if ( $options['create_blog'] && ! get_option( 'page_for_posts' ) ) {
        $existing_blog = get_page_by_path( 'blog', OBJECT, 'page' );
        if ( $existing_blog ) {
            $blog_id = (int) $existing_blog->ID;
        } else {
            $blog_id = wp_insert_post(
                array(
                    'post_title'  => 'Blog',
                    'post_content' => file_get_contents( THEMES_INN_STARTER_SITES_PATH . 'sites/bloques-custom/blog.html' ),
                    'post_name'   => 'blog',
                    'post_status' => 'publish',
                    'post_type'   => 'page',
                ),
                true
            );
            if ( is_wp_error( $blog_id ) ) {
                $blog_id = 0;
            } else {
                update_post_meta( $blog_id, '_themes_inn_starter_site', 'bloques-custom' );
                $created[] = 'Blog';
            }
        }
        // The starter blog is an editable page with a native Query block.
    }

    if ( $options['set_front_page'] && ! get_option( 'page_on_front' ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_id );
    }

    $menu_result = themes_inn_starter_sites_create_menu( $home_id, $blog_id );
    if ( ! is_wp_error( $menu_result ) && $menu_result ) {
        $created[] = 'menu';
    }

    return array(
        'message' => sprintf(
            /* translators: %s: list of imported items. */
            __( 'Import complete. Created: %s. The image is editable in the Media Library. Existing content was not overwritten.', 'themes-inn-starter-sites' ),
            implode( ', ', $created )
        ),
        'home_id' => (int) $home_id,
        'blog_id' => (int) $blog_id,
    );
}

/** Create a navigation menu with links to the imported pages. */
function themes_inn_starter_sites_create_menu( $home_id, $blog_id = 0 ) {
    $menu_name = 'Themes Inn – Bloques Custom';
    $menu      = wp_get_nav_menu_object( $menu_name );
    if ( $menu ) {
        return (int) $menu->term_id;
    }

    $menu_id = wp_create_nav_menu( $menu_name );
    if ( is_wp_error( $menu_id ) ) {
        return $menu_id;
    }

    wp_update_nav_menu_item( $menu_id, 0, array(
        'menu-item-title'     => __( 'Home', 'themes-inn-starter-sites' ),
        'menu-item-object'    => 'page',
        'menu-item-object-id' => absint( $home_id ),
        'menu-item-type'      => 'post_type',
        'menu-item-status'    => 'publish',
    ) );

    if ( $blog_id ) {
        wp_update_nav_menu_item( $menu_id, 0, array(
            'menu-item-title'     => __( 'Blog', 'themes-inn-starter-sites' ),
            'menu-item-object'    => 'page',
            'menu-item-object-id' => absint( $blog_id ),
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ) );
    }

    $locations = get_theme_mod( 'nav_menu_locations', array() );
    $registered = get_registered_nav_menus();
    if ( isset( $registered['primary'] ) ) {
        $locations['primary'] = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locations );
    }

    return (int) $menu_id;
}

/** Explicitly replace only the imported Home, retaining its ID and a reversible content backup. */
function themes_inn_starter_sites_reset_home( $operation, $confirmed = false ) {
    $home = get_page_by_path( 'home', OBJECT, 'page' );
    if ( ! $home || ! current_user_can( 'edit_post', $home->ID ) || 'bloques-custom' !== get_post_meta( $home->ID, '_themes_inn_starter_site', true ) || ! $confirmed ) {
        return new WP_Error( 'themes_inn_starter_reset_denied', __( 'Home replacement was not authorized.', 'themes-inn-starter-sites' ) );
    }
    $key = '_themes_inn_starter_home_backup_v1';
    $image_id = 0;
    if ( 'restore' === $operation ) {
        if ( ! metadata_exists( 'post', $home->ID, $key ) ) {
            return new WP_Error( 'themes_inn_starter_no_backup', __( 'No backup is available.', 'themes-inn-starter-sites' ) );
        }
        $content = get_post_meta( $home->ID, $key, true );
    } else {
        $image_id = themes_inn_starter_sites_import_image( 'sites/bloques-custom/assets/images/hero-abstract.png', __( 'Bloques Custom – Hero illustration', 'themes-inn-starter-sites' ) );
        if ( is_wp_error( $image_id ) || ! $image_id ) {
            return new WP_Error( 'themes_inn_starter_image_failed', __( 'Could not import the image.', 'themes-inn-starter-sites' ) );
        }
        $content = themes_inn_starter_sites_home_content( $image_id );
        if ( is_wp_error( $content ) ) { wp_delete_attachment( $image_id, true ); return $content; }
    }
    update_post_meta( $home->ID, $key, wp_slash( $home->post_content ) );
    if ( get_post_meta( $home->ID, $key, true ) !== $home->post_content ) {
        if ( $image_id ) { wp_delete_attachment( $image_id, true ); }
        return new WP_Error( 'themes_inn_starter_backup_failed', __( 'Could not save the backup. Home was not changed.', 'themes-inn-starter-sites' ) );
    }
    $result = wp_update_post( wp_slash( array( 'ID' => $home->ID, 'post_content' => $content ) ), true );
    if ( is_wp_error( $result ) ) { if ( $image_id ) { wp_delete_attachment( $image_id, true ); } return $result; }
    return array( 'message' => __( 'Home updated. A backup of the previous content was saved.', 'themes-inn-starter-sites' ) );
}
