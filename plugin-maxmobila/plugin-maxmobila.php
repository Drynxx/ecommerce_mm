<?php
/**
 * Plugin Name: MaxMobila Outlet Store
 * Plugin URI: https://maxmobila.local
 * Description: Magazin complet și catalog headless MaxMobila, outlet mobilă din Germania. Recreat identic din prototipul MaxMobila cu blocuri Gutenberg vizuale, pagini editabile WordPress, shortcode-uri modulare și WooCommerce.
 * Version: 1.2.0
 * Author: Antigravity
 * Text Domain: maxmobila
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

if ( defined( 'MAXMOBILA_VERSION' ) ) {
    return;
}

// ----------------------------------------------------
// CONSTANTS & DEV SETTINGS
// ----------------------------------------------------
define( 'MAXMOBILA_VERSION', '1.2.0' );
define( 'MAXMOBILA_FILE', __FILE__ );
define( 'MAXMOBILA_PATH', plugin_dir_path( __FILE__ ) );
define( 'MAXMOBILA_URL', plugin_dir_url( __FILE__ ) );
define( 'MAXMOBILA_ASSETS_URL', MAXMOBILA_URL . 'assets/' );

// Dezactivează cache-ul pe mediul local pentru actualizări instantanee
if ( ! defined( 'DONOTCACHEPAGE' ) ) {
    define( 'DONOTCACHEPAGE', true );
}
add_filter( 'wpfc_is_cacheable', '__return_false' );

// Include setul de date inițiale și modulul de gestiune stoc & produse
require_once MAXMOBILA_PATH . 'maxmobila-data.php';
require_once MAXMOBILA_PATH . 'includes/admin-stock-manager.php';

// ----------------------------------------------------
// ACTIVATION & DEACTIVATION HOOKS
// ----------------------------------------------------
register_activation_hook( __FILE__, 'maxmobila_activate_plugin' );
function maxmobila_activate_plugin() {
    // Setează opțiunile implicite
    $default_data = maxmobila_get_default_data();
    if ( ! get_option( 'maxmobila_store_name' ) ) {
        update_option( 'maxmobila_store_name', $default_data['store']['name'] );
        update_option( 'maxmobila_tagline', $default_data['store']['tagline'] );
        update_option( 'maxmobila_phone', $default_data['store']['phone'] );
        update_option( 'maxmobila_phone_raw', $default_data['store']['phoneRaw'] );
        update_option( 'maxmobila_email', $default_data['store']['email'] );
        update_option( 'maxmobila_city', $default_data['store']['city'] );
        update_option( 'maxmobila_address', $default_data['store']['address'] );
        update_option( 'maxmobila_free_ship', $default_data['store']['freeShipOverRON'] );
        update_option( 'maxmobila_warranty', $default_data['store']['warrantyYears'] );
        update_option( 'maxmobila_takeover_frontpage', '1' );
    }

    // Generează paginile implicite dacă nu există
    maxmobila_create_default_pages( false );
}

add_action( 'wp_head', 'maxmobila_add_favicon' );
function maxmobila_add_favicon() {
    $fav = MAXMOBILA_URL . 'assets/favicon.png';
    echo '<link rel="icon" type="image/png" href="' . esc_url( $fav ) . '">' . "\n";
}

// ----------------------------------------------------
// ROUTING & REWRITE RULES (CURATE LINKS PENTRU SOCIAL MEDIA)
// ----------------------------------------------------
add_action( 'init', 'maxmobila_register_product_routes' );
function maxmobila_register_product_routes() {
    add_rewrite_rule( '^produs/([^/]+)/?$', 'index.php?maxmobila_produs=$matches[1]', 'top' );
    if ( get_option( 'maxmobila_rewrite_flushed_v2' ) !== '1' ) {
        flush_rewrite_rules( false );
        update_option( 'maxmobila_rewrite_flushed_v2', '1' );
    }
}

add_filter( 'query_vars', function( $vars ) {
    $vars[] = 'maxmobila_produs';
    return $vars;
} );

add_action( 'template_redirect', function() {
    global $wp_query;
    $prod_id = sanitize_text_field( $_GET['produs'] ?? '' );
    if ( empty( $prod_id ) ) {
        $prod_id = sanitize_text_field( get_query_var( 'maxmobila_produs', '' ) );
    }
    if ( empty( $prod_id ) && ! empty( $_SERVER['REQUEST_URI'] ) ) {
        $req_path = strtok( $_SERVER['REQUEST_URI'], '?' );
        if ( preg_match( '#/produs/([a-zA-Z0-9_-]+)/?$#', $req_path, $m ) ) {
            $prod_id = sanitize_text_field( $m[1] );
        }
    }
    if ( ! empty( $prod_id ) ) {
        set_query_var( 'maxmobila_produs', $prod_id );
        if ( isset( $wp_query ) && is_object( $wp_query ) ) {
            $wp_query->is_404 = false;
        }
        status_header( 200 );
    }
}, 1 );

// ----------------------------------------------------
// DYNAMIC OPEN GRAPH META TAGS (FACEBOOK & WHATSAPP SHARING)
// ----------------------------------------------------
add_action( 'wp_head', 'maxmobila_output_dynamic_opengraph', 2 );
function maxmobila_output_dynamic_opengraph() {
    static $executed = false;
    if ( $executed ) {
        return;
    }
    $executed = true;

    $data = maxmobila_get_active_data();
    $store = $data['store'];
    $products = $data['products'] ?? array();

    // Identifică dacă suntem pe o pagină de produs (/produs/ID sau ?produs=ID)
    $prod_id = sanitize_text_field( $_GET['produs'] ?? '' );
    if ( empty( $prod_id ) ) {
        $prod_id = sanitize_text_field( get_query_var( 'maxmobila_produs', '' ) );
    }
    if ( empty( $prod_id ) && ! empty( $_SERVER['REQUEST_URI'] ) ) {
        $req_path = strtok( $_SERVER['REQUEST_URI'], '?' );
        if ( preg_match( '#/produs/([a-zA-Z0-9_-]+)/?$#', $req_path, $m ) ) {
            $prod_id = sanitize_text_field( $m[1] );
        }
    }

    $found_prod = null;
    if ( ! empty( $prod_id ) ) {
        $needle = strtolower( $prod_id );
        foreach ( $products as $p ) {
            if (
                strtolower( (string) ( $p['id'] ?? '' ) ) === $needle ||
                ( ! empty( $p['wc_id'] ) && strtolower( (string) $p['wc_id'] ) === $needle ) ||
                strtolower( sanitize_title( $p['name'] ?? '' ) ) === $needle
            ) {
                $found_prod = $p;
                break;
            }
        }
    }

    if ( $found_prod ) {
        $p = $found_prod;
        $disc = ( ! empty( $p['newRON'] ) && ! empty( $p['priceRON'] ) && $p['newRON'] > $p['priceRON'] )
            ? round( ( 1 - $p['priceRON'] / $p['newRON'] ) * 100 ) : 0;

        $price_fmt = number_format( (float) $p['priceRON'], 0, ',', '.' ) . ' lei';
        $title = $p['name'] . ' (Germania) — ' . $price_fmt;
        if ( $disc > 0 ) {
            $title .= ' (−' . $disc . '%)';
        }

        $state_labels = array(
            'nou'       => 'Nou (ambalat)',
            'resigilat' => 'Resigilat (verificat)',
            'expus'     => 'Expus în magazin',
            'defecte'   => 'Mici defecte',
        );
        $st_text = $state_labels[ $p['state'] ?? 'nou' ] ?? ucfirst( $p['state'] ?? 'Nou' );

        $desc = 'Preț outlet: ' . $price_fmt . ' | Stare: ' . $st_text . ' | Showroom & Depozit în ' . $store['city'] . '. Rezervă piesa gratuit fără card bancar!';
        if ( ! empty( $p['material'] ) || ! empty( $p['color'] ) ) {
            $desc .= ' Material: ' . $p['material'] . ', Culoare: ' . $p['color'] . '.';
        }

        $img_url = '';
        if ( ! empty( $p['custom_img'] ) ) {
            $img_url = $p['custom_img'];
        } elseif ( ! empty( $p['img'] ) ) {
            $img_url = MAXMOBILA_ASSETS_URL . 'images/' . $p['img'] . '.webp';
        } else {
            $img_url = MAXMOBILA_ASSETS_URL . 'images/logo-maxmobila.png';
        }

        $prod_url = home_url( '/produs/' . $p['id'] );

        echo "\n" . '<!-- MaxMobila Dynamic Open Graph (WhatsApp / Facebook / Social Share) -->' . "\n";
        echo '<meta property="og:type" content="product">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
        echo '<meta property="og:image" content="' . esc_url( $img_url ) . '">' . "\n";
        echo '<meta property="og:image:width" content="800">' . "\n";
        echo '<meta property="og:image:height" content="600">' . "\n";
        echo '<meta property="og:url" content="' . esc_url( $prod_url ) . '">' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr( $store['name'] . ' Outlet' ) . '">' . "\n";
        echo '<meta property="product:price:amount" content="' . esc_attr( $p['priceRON'] ) . '">' . "\n";
        echo '<meta property="product:price:currency" content="RON">' . "\n";
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url( $img_url ) . '">' . "\n";
    } else {
        $site_title = $store['name'] . ' Outlet — Mobilă din Germania în ' . $store['city'];
        $site_desc  = 'Mobilă adusă direct din Germania la prețuri de outlet. Vezi pe viu canapelele și paturile în depozitul nostru din ' . $store['city'] . '. Rezervă fără card!';
        $site_img   = MAXMOBILA_ASSETS_URL . 'images/logo-maxmobila.png';

        echo "\n" . '<!-- MaxMobila Store Open Graph -->' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr( $site_title ) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr( $site_desc ) . '">' . "\n";
        echo '<meta property="og:image" content="' . esc_url( $site_img ) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url( home_url( '/' ) ) . '">' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr( $store['name'] . ' Outlet' ) . '">' . "\n";
    }
}

// ----------------------------------------------------
// ASSET MANAGEMENT FRONT-END (SCRIPTS & STYLES)
// ----------------------------------------------------
add_action( 'wp_enqueue_scripts', 'maxmobila_enqueue_assets', 999 );
function maxmobila_enqueue_assets() {
    // Încarcă fonturile Google Montserrat și Inter (stil XXXLutz)
    wp_enqueue_style(
        'maxmobila-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&display=swap',
        array(),
        null
    );

    // CSS-ul principal MaxMobila
    wp_enqueue_style(
        'maxmobila-styles',
        MAXMOBILA_URL . 'maxmobila-styles.css',
        array(),
        MAXMOBILA_VERSION . '.' . ( file_exists( MAXMOBILA_PATH . 'maxmobila-styles.css' ) ? filemtime( MAXMOBILA_PATH . 'maxmobila-styles.css' ) : time() )
    );

    // JS-ul aplicației MaxMobila
    wp_enqueue_script(
        'maxmobila-app',
        MAXMOBILA_URL . 'maxmobila-app.js',
        array(),
        MAXMOBILA_VERSION . '.' . ( file_exists( MAXMOBILA_PATH . 'maxmobila-app.js' ) ? filemtime( MAXMOBILA_PATH . 'maxmobila-app.js' ) : time() ),
        true
    );

    // Pregătire date active
    $data = maxmobila_get_active_data();

    wp_localize_script( 'maxmobila-app', 'MAXMOBILA_CONFIG', array(
        'pluginUrl' => MAXMOBILA_URL,
        'assetsUrl' => MAXMOBILA_ASSETS_URL . 'images/',
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'maxmobila_nonce' ),
        'homeUrl'   => home_url( '/' ),
    ) );

    // Transmite datele către window
    wp_add_inline_script(
        'maxmobila-app',
        'window.MAXMOBILA_PLUGIN_URL = ' . json_encode( MAXMOBILA_URL ) . ';' .
        'window.MAXMOBILA_ASSETS_URL = ' . json_encode( MAXMOBILA_ASSETS_URL . 'images/' ) . ';' .
        'window.MAXMOBILA_AJAX_URL = ' . json_encode( admin_url( 'admin-ajax.php' ) ) . ';' .
        'window.MAXMOBILA_NONCE = ' . json_encode( wp_create_nonce( 'maxmobila_nonce' ) ) . ';' .
        'window.MAXMOBILA_HOME_URL = ' . json_encode( home_url( '/' ) ) . ';' .
        'window.MAXMOBILA_DATA = ' . json_encode( $data ) . ';',
        'before'
    );
}

// ----------------------------------------------------
// ASSET MANAGEMENT PENTRU EDITORUL GUTENBERG (WYSIWYG)
// ----------------------------------------------------
add_action( 'enqueue_block_editor_assets', 'maxmobila_enqueue_block_editor_assets' );
function maxmobila_enqueue_block_editor_assets() {
    wp_enqueue_style(
        'maxmobila-editor-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'maxmobila-editor-styles',
        MAXMOBILA_URL . 'maxmobila-styles.css',
        array(),
        MAXMOBILA_VERSION . '.' . ( file_exists( MAXMOBILA_PATH . 'maxmobila-styles.css' ) ? filemtime( MAXMOBILA_PATH . 'maxmobila-styles.css' ) : time() )
    );

    wp_enqueue_style(
        'maxmobila-editor-fixes',
        MAXMOBILA_URL . 'maxmobila-editor-fixes.css',
        array( 'maxmobila-editor-styles' ),
        MAXMOBILA_VERSION . '.' . ( file_exists( MAXMOBILA_PATH . 'maxmobila-editor-fixes.css' ) ? filemtime( MAXMOBILA_PATH . 'maxmobila-editor-fixes.css' ) : time() )
    );

    wp_enqueue_script(
        'maxmobila-blocks',
        MAXMOBILA_URL . 'maxmobila-blocks.js',
        array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
        MAXMOBILA_VERSION . '.' . ( file_exists( MAXMOBILA_PATH . 'maxmobila-blocks.js' ) ? filemtime( MAXMOBILA_PATH . 'maxmobila-blocks.js' ) : time() ),
        true
    );

    $data = maxmobila_get_active_data();
    wp_localize_script( 'maxmobila-blocks', 'MAXMOBILA_BLOCKS_DATA', array(
        'assetsUrl'  => MAXMOBILA_ASSETS_URL . 'images/',
        'store'      => $data['store'],
        'categories' => $data['categories'],
        'states'     => $data['states'],
        'products'   => $data['products'],
        'faq'        => $data['faq'],
    ) );
}

add_filter( 'block_categories_all', function( $categories ) {
    return array_merge(
        array(
            array(
                'slug'  => 'maxmobila',
                'title' => 'MaxMobila Outlet',
                'icon'  => 'store',
            ),
        ),
        $categories
    );
} );

// Asigură că stilurile MaxMobila sunt injectate direct în canvas-ul iframe al editorului Gutenberg (teme FSE / Spectra One)
add_filter( 'block_editor_settings_all', 'maxmobila_inject_editor_styles', 10, 2 );
function maxmobila_inject_editor_styles( $editor_settings, $editor_context ) {
    $main_css  = file_exists( MAXMOBILA_PATH . 'maxmobila-styles.css' ) ? file_get_contents( MAXMOBILA_PATH . 'maxmobila-styles.css' ) : '';
    $fixes_css = file_exists( MAXMOBILA_PATH . 'maxmobila-editor-fixes.css' ) ? file_get_contents( MAXMOBILA_PATH . 'maxmobila-editor-fixes.css' ) : '';

    if ( ! empty( $main_css ) || ! empty( $fixes_css ) ) {
        if ( ! isset( $editor_settings['styles'] ) || ! is_array( $editor_settings['styles'] ) ) {
            $editor_settings['styles'] = array();
        }
        $editor_settings['styles'][] = array(
            'css'            => $main_css . "\n" . $fixes_css,
            '__unstableType' => 'plugin',
        );
    }
    return $editor_settings;
}

add_action( 'admin_init', 'maxmobila_add_editor_styles' );
function maxmobila_add_editor_styles() {
    add_theme_support( 'editor-styles' );
    add_editor_style( MAXMOBILA_URL . 'maxmobila-styles.css' );
    add_editor_style( MAXMOBILA_URL . 'maxmobila-editor-fixes.css' );
}

// ----------------------------------------------------
// PRELUARE DATE ACTIVE (WooCommerce sau Fallback)
// ----------------------------------------------------
function maxmobila_normalize_state_slug( $raw_state, $fallback = 'nou' ) {
    $v = strtolower( trim( (string) $raw_state ) );
    if ( $v === '' ) {
        return $fallback ?: 'nou';
    }
    if ( strpos( $v, 'defect' ) !== false ) {
        return 'defecte';
    }
    if ( strpos( $v, 'resigil' ) !== false ) {
        return 'resigilat';
    }
    if ( strpos( $v, 'expu' ) !== false || strpos( $v, 'expo' ) !== false ) {
        return 'expus';
    }
    if ( strpos( $v, 'nou' ) !== false ) {
        return 'nou';
    }
    return $v;
}

function maxmobila_get_active_data() {
    static $sync_reentry = false;
    $defaults = maxmobila_get_default_data();

    // Actualizează datele magazinului din setările WP
    $defaults['store']['name']            = get_option( 'maxmobila_store_name', $defaults['store']['name'] );
    $defaults['store']['tagline']         = get_option( 'maxmobila_tagline', $defaults['store']['tagline'] );
    $defaults['store']['phone']           = get_option( 'maxmobila_phone', $defaults['store']['phone'] );
    $defaults['store']['phoneRaw']        = get_option( 'maxmobila_phone_raw', $defaults['store']['phoneRaw'] );
    $defaults['store']['email']           = get_option( 'maxmobila_email', $defaults['store']['email'] );
    $defaults['store']['city']            = get_option( 'maxmobila_city', $defaults['store']['city'] );
    $defaults['store']['address']         = get_option( 'maxmobila_address', $defaults['store']['address'] );
    $defaults['store']['freeShipOverRON'] = intval( get_option( 'maxmobila_free_ship', $defaults['store']['freeShipOverRON'] ) );
    $defaults['store']['warrantyYears']   = intval( get_option( 'maxmobila_warranty', $defaults['store']['warrantyYears'] ) );

    // Dacă WooCommerce este activ și are produse publicate, mapăm produsele reale
    if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' ) ) {
        // Repară automat o singură dată produsele deja importate fără imagini / meta
        if ( ! $sync_reentry && get_option( 'maxmobila_wc_sync_fixed_v2' ) !== '1' && function_exists( 'wc_get_product_id_by_sku' ) ) {
            if ( wc_get_product_id_by_sku( 'm00' ) ) {
                $sync_reentry = true;
                update_option( 'maxmobila_wc_sync_fixed_v2', '1' );
                maxmobila_sync_products_to_woocommerce();
                $sync_reentry = false;
            }
        }

        $default_by_id = array();
        foreach ( $defaults['products'] as $dp ) {
            $default_by_id[ strtolower( (string) $dp['id'] ) ] = $dp;
        }

        $cat_index = array();
        foreach ( $defaults['categories'] as $idx => $cat_item ) {
            $cat_index[ $cat_item['id'] ] = $idx;
        }

        $wc_managed = get_option( 'maxmobila_wc_managed' ) === '1';

        $wc_products = get_posts( array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'ID',
            'order'          => 'ASC',
        ) );

        if ( ! empty( $wc_products ) || $wc_managed ) {
            if ( ! $wc_managed && ! empty( $wc_products ) ) {
                update_option( 'maxmobila_wc_managed', '1' );
                $wc_managed = true;
            }

            $mapped_products  = array();
            $active_cat_slugs = array();

            foreach ( $wc_products as $p_post ) {
                $wc_p = wc_get_product( $p_post->ID );
                if ( ! $wc_p ) continue;

                $is_reserved = get_post_meta( $p_post->ID, '_maxmobila_reserved', true ) === '1';
                $stock_qty   = $wc_p->is_in_stock() ? ( $wc_p->get_stock_quantity() !== null ? intval( $wc_p->get_stock_quantity() ) : 1 ) : 0;

                // Produsele vândute (stoc 0 și nerezervate) sunt ascunse automat de pe site
                if ( ! $is_reserved && $stock_qty <= 0 ) {
                    continue;
                }

                $sku     = trim( (string) $wc_p->get_sku() );
                $sku_key = strtolower( $sku );
                $def_p   = ( $sku_key !== '' && isset( $default_by_id[ $sku_key ] ) ) ? $default_by_id[ $sku_key ] : null;

                $terms = wp_get_post_terms( $p_post->ID, 'product_cat' );
                $chosen_term = null;
                if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
                    foreach ( $terms as $t ) {
                        if ( $t->slug !== 'uncategorized' && $t->slug !== 'necategorizat' ) {
                            $chosen_term = $t;
                            break;
                        }
                    }
                    if ( ! $chosen_term ) {
                        $chosen_term = $terms[0];
                    }
                }
                if ( $chosen_term && $chosen_term->slug !== 'uncategorized' && $chosen_term->slug !== 'necategorizat' ) {
                    $cat_slug = $chosen_term->slug;
                    $clean_cat_name = html_entity_decode( wp_specialchars_decode( $chosen_term->name, ENT_QUOTES ), ENT_QUOTES, 'UTF-8' );
                    if ( isset( $cat_index[ $cat_slug ] ) ) {
                        $defaults['categories'][ $cat_index[ $cat_slug ] ]['name'] = $clean_cat_name;
                    } else {
                        $cat_index[ $cat_slug ] = count( $defaults['categories'] );
                        $defaults['categories'][] = array(
                            'id'   => $cat_slug,
                            'name' => $clean_cat_name,
                        );
                    }
                } else {
                    $cat_slug = $def_p['cat'] ?? 'mobilier';
                    if ( ! isset( $cat_index[ $cat_slug ] ) ) {
                        $cat_index[ $cat_slug ] = count( $defaults['categories'] );
                        $defaults['categories'][] = array(
                            'id'   => $cat_slug,
                            'name' => ucfirst( $cat_slug ),
                        );
                    }
                }
                $active_cat_slugs[ $cat_slug ] = true;

                $raw_state = get_post_meta( $p_post->ID, '_maxmobila_state', true ) ?: $wc_p->get_attribute( 'stare' );
                $state     = maxmobila_normalize_state_slug( $raw_state, $def_p['state'] ?? 'nou' );

                $material = get_post_meta( $p_post->ID, '_maxmobila_material', true ) ?: $wc_p->get_attribute( 'material' );
                if ( ! $material && $def_p ) {
                    $material = $def_p['material'] ?? '';
                }

                $color = get_post_meta( $p_post->ID, '_maxmobila_color', true ) ?: $wc_p->get_attribute( 'culoare' );
                if ( ! $color && $def_p ) {
                    $color = $def_p['color'] ?? '';
                }

                $dims = get_post_meta( $p_post->ID, '_maxmobila_dims', true ) ?: $wc_p->get_attribute( 'dimensiuni' );
                if ( ! $dims && $def_p && ! empty( $def_p['dims'] ) ) {
                    $dims = $def_p['dims'];
                }

                $img_id = $wc_p->get_image_id();
                $img_url = '';
                if ( $img_id ) {
                    $img_url = wp_get_attachment_image_url( $img_id, 'large' ) ?: wp_get_attachment_url( $img_id );
                }

                $img_key = get_post_meta( $p_post->ID, '_maxmobila_img', true );
                if ( ! $img_key && $def_p && ! empty( $def_p['img'] ) ) {
                    $img_key = $def_p['img'];
                } elseif ( ! $img_key && preg_match( '/^m(\d+)$/', $sku_key, $mm ) ) {
                    $img_key = 'p' . $mm[1];
                }
                if ( ! $img_key ) {
                    $img_key = '';
                }

                $gallery_urls = array();
                $gallery_ids = $wc_p->get_gallery_image_ids();
                if ( ! empty( $gallery_ids ) ) {
                    foreach ( $gallery_ids as $gid ) {
                        $gurl = wp_get_attachment_image_url( $gid, 'large' ) ?: wp_get_attachment_url( $gid );
                        if ( $gurl ) {
                            $gallery_urls[] = $gurl;
                        }
                    }
                }

                $regular = floatval( $wc_p->get_regular_price() );
                $sale    = floatval( $wc_p->get_price() );
                if ( ! $sale ) {
                    $sale = $regular;
                }
                if ( ! $regular || $regular < $sale ) {
                    $regular = $sale;
                }

                $buy_eur = get_post_meta( $p_post->ID, '_maxmobila_buy_eur', true );
                if ( $buy_eur === '' || $buy_eur === false ) {
                    $buy_eur = $def_p['buyEUR'] ?? round( $sale / 15 );
                }

                $raw_desc   = $wc_p->get_description() ?: $wc_p->get_short_description();
                $clean_desc = $raw_desc ? trim( html_entity_decode( wp_specialchars_decode( wp_strip_all_tags( $raw_desc ), ENT_QUOTES ), ENT_QUOTES, 'UTF-8' ) ) : '';
                $clean_name = html_entity_decode( wp_specialchars_decode( $wc_p->get_name(), ENT_QUOTES ), ENT_QUOTES, 'UTF-8' );

                $sort_order = get_post_meta( $p_post->ID, '_maxmobila_sort_order', true );
                if ( $sort_order === '' || $sort_order === false ) {
                    // Produsele noi adăugate de client apar primele în catalog
                    $sort_order = - intval( $p_post->ID );
                }

                $mapped_products[] = array(
                    'id'         => $sku !== '' ? $sku : (string) $wc_p->get_id(),
                    'wc_id'      => $wc_p->get_id(),
                    'cat'        => $cat_slug,
                    'name'       => $clean_name,
                    'material'   => $material ?: null,
                    'color'      => $color ?: null,
                    'dims'       => $dims ?: null,
                    'state'      => $state,
                    'newRON'     => round( $regular ),
                    'priceRON'   => round( $sale ),
                    'buyEUR'     => floatval( $buy_eur ),
                    'stock'      => $is_reserved ? max( 1, $stock_qty ) : $stock_qty,
                    'reserved'   => $is_reserved,
                    'featured'   => (bool) $wc_p->get_featured(),
                    'img'        => $img_key,
                    'custom_img' => $img_url ?: '',
                    'gallery'    => $gallery_urls,
                    'desc'       => $clean_desc,
                    'defect'     => get_post_meta( $p_post->ID, '_maxmobila_defect', true ) ?: ( $def_p['defect'] ?? null ),
                    '_order'     => intval( $sort_order ),
                );
            }

            usort( $mapped_products, function( $a, $b ) {
                return $a['_order'] <=> $b['_order'];
            } );
            foreach ( $mapped_products as &$mp ) {
                unset( $mp['_order'] );
            }
            unset( $mp );

            $defaults['products'] = $mapped_products;
            $defaults['categories'] = array_values( array_filter( $defaults['categories'], function( $c ) use ( $active_cat_slugs ) {
                return ! empty( $active_cat_slugs[ $c['id'] ] );
            } ) );
        }
    }

    return $defaults;
}

// ----------------------------------------------------
// HELPERE PENTRU RENDERING HTML & PRODUSE
// ----------------------------------------------------
function maxmobila_get_img_html( $p, $class = '' ) {
    $alt = esc_attr( $p['name'] ?? 'Produs MaxMobila' );
    $cls = $class ? ' class="' . esc_attr( $class ) . '"' : '';

    if ( ! empty( $p['custom_img'] ) ) {
        return '<img src="' . esc_url( $p['custom_img'] ) . '" alt="' . $alt . '" loading="lazy"' . $cls . '>';
    }

    $img_key = $p['img'] ?? '';
    if ( $img_key !== '' ) {
        $img_file = MAXMOBILA_PATH . 'assets/images/' . $img_key . '.webp';
        if ( file_exists( $img_file ) ) {
            $url = MAXMOBILA_ASSETS_URL . 'images/' . $img_key . '.webp';
            return '<img src="' . esc_url( $url ) . '" alt="' . $alt . '" loading="lazy"' . $cls . '>';
        }
    }

    return '<svg viewBox="0 0 400 300" class="ph-svg"' . $cls . '><rect width="400" height="300" fill="#f5f4f0"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#888" font-family="sans-serif" font-size="16">' . esc_html( $p['name'] ?? 'MaxMobila' ) . '</text></svg>';
}

function maxmobila_format_lei( $amount ) {
    return number_format( (float) $amount, 0, ',', '.' ) . ' lei';
}

function maxmobila_get_st_badge( $p ) {
    $st = $p['state'] ?? 'nou';
    $labels = array(
        'nou'       => 'Nou',
        'resigilat' => 'Resigilat',
        'expus'     => 'Expus',
        'defecte'   => 'Mici defecte',
    );
    $label = $labels[ $st ] ?? ucfirst( $st );
    return '<span class="st ' . esc_attr( $st ) . '">' . esc_html( $label ) . '</span>';
}

function maxmobila_render_card_html( $p, $cat_map = array() ) {
    $disc = 0;
    if ( ! empty( $p['newRON'] ) && ! empty( $p['priceRON'] ) && $p['newRON'] > $p['priceRON'] ) {
        $disc = round( ( 1 - $p['priceRON'] / $p['newRON'] ) * 100 );
    }
    $is_res = ! empty( $p['reserved'] );

    $cat_name = isset( $cat_map[ $p['cat'] ] ) ? $cat_map[ $p['cat'] ] : ucfirst( $p['cat'] ?? '' );
    $meta_parts = array_filter( array( $cat_name, $p['material'] ?? '', $p['color'] ?? '' ) );
    $meta_str = esc_html( implode( ' · ', $meta_parts ) );
    if ( ! empty( $p['dims'] ) ) {
        $meta_str .= '<br>' . esc_html( $p['dims'] );
    }

    $html  = '<article class="pc' . ( $is_res ? ' is-reserved' : '' ) . '">';
    $html .= '<a class="ph" href="#/produs/' . esc_attr( $p['id'] ) . '">' . maxmobila_get_img_html( $p ) . '</a>';
    $html .= '<span class="tl">' . maxmobila_get_st_badge( $p ) . '</span>';
    if ( $is_res ) {
        $html .= '<span class="tr rsv-pill">REZERVAT</span>';
    } elseif ( $disc > 0 ) {
        $html .= '<span class="tr off">−' . $disc . '%</span>';
    }
    $html .= '<div class="bd">';
    $html .= '<span class="pc-brand">COLECȚIA GERMANIA</span>';
    $html .= '<a href="#/produs/' . esc_attr( $p['id'] ) . '"><h3>' . esc_html( $p['name'] ) . '</h3></a>';
    $html .= '<div class="meta">' . $meta_str . '</div>';
    $html .= '<div class="pr">';
    $html .= '<div>';
    if ( ! empty( $p['newRON'] ) && $p['newRON'] > ( $p['priceRON'] ?? 0 ) ) {
        $html .= '<div class="was">Preț nou: <s>' . maxmobila_format_lei( $p['newRON'] ) . '</s></div>';
    }
    $html .= '<div class="price num">' . maxmobila_format_lei( $p['priceRON'] ?? 0 ) . '</div>';
    $html .= '</div>';
    $html .= '<div class="pc-acts">';
    $html .= '<button type="button" class="pc-fav" onclick="toggleFav(' . "'" . esc_attr( $p['id'] ) . "'" . ',this)" aria-label="Favorite" title="Adaugă la favorite">♡</button>';
    $html .= '</div>';
    $html .= '</div>';
    $html .= '</div>';
    $html .= '</article>';

    return $html;
}

// ----------------------------------------------------
// SHORTCODE-URI MODULARE & CALLBACKS PENTRU BLOCURI
// ----------------------------------------------------

/**
 * [maxmobila_hero]
 * Hero banner cu colaj și statistici
 */
add_shortcode( 'maxmobila_hero', 'maxmobila_hero_shortcode' );
function maxmobila_hero_shortcode( $atts = array() ) {
    $atts = shortcode_atts( array(
        'eyebrow'   => 'Direct din Germania',
        'title'     => 'Mobilă nemțească.<br><em>Preț de outlet.</em>',
        'lead'      => 'Canapele, paturi, mese și dulapuri din surplusul magazinelor din Germania. Fiecare piesă are starea scrisă clar: nou, resigilat, expus sau cu mici defecte.',
        'btn_text'  => 'Vezi reducerile',
        'btn_link'  => '#/produse?sort=disc',
        'btn2_text' => 'Toate produsele',
        'btn2_link' => '#/produse',
    ), (array) $atts, 'maxmobila_hero' );

    $data = maxmobila_get_active_data();
    $products = $data['products'] ?? array();
    $warranty = $data['store']['warrantyYears'] ?? 2;

    $discs = array();
    foreach ( $products as $p ) {
        if ( ! empty( $p['newRON'] ) && ! empty( $p['priceRON'] ) && $p['newRON'] > $p['priceRON'] ) {
            $discs[] = round( ( 1 - $p['priceRON'] / $p['newRON'] ) * 100 );
        }
    }
    $avg_disc = ! empty( $discs ) ? round( array_sum( $discs ) / count( $discs ) ) : 0;

    $hero_items = array();
    foreach ( $products as $p ) {
        if ( ! empty( $p['featured'] ) && empty( $p['reserved'] ) ) {
            $hero_items[] = $p;
        }
    }
    if ( count( $hero_items ) < 3 ) {
        $p_by_id = array();
        foreach ( $products as $p ) {
            $p_by_id[ $p['id'] ] = $p;
        }
        foreach ( array( 'm00', 'm43', 'm04' ) as $hid ) {
            if ( isset( $p_by_id[ $hid ] ) && ! in_array( $p_by_id[ $hid ], $hero_items, true ) ) {
                $hero_items[] = $p_by_id[ $hid ];
            }
        }
    }
    if ( count( $hero_items ) < 3 ) {
        foreach ( $products as $p ) {
            if ( ! in_array( $p, $hero_items, true ) ) {
                $hero_items[] = $p;
            }
            if ( count( $hero_items ) >= 3 ) break;
        }
    }
    $hero_items = array_slice( $hero_items, 0, 3 );

    $arrow_icon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>';

    ob_start();
    ?>
    <section class="hero">
      <div class="wrap g">
        <div>
          <div class="eyebrow"><?php echo esc_html( $atts['eyebrow'] ); ?></div>
          <h1><?php echo wp_kses_post( $atts['title'] ); ?></h1>
          <p class="lead"><?php echo esc_html( $atts['lead'] ); ?></p>
          <div class="ctas">
            <a class="btn red" href="<?php echo esc_url( $atts['btn_link'] ); ?>"><?php echo esc_html( $atts['btn_text'] ); ?> <?php echo $arrow_icon; ?></a>
            <a class="btn outl" href="<?php echo esc_url( $atts['btn2_link'] ); ?>"><?php echo esc_html( $atts['btn2_text'] ); ?></a>
          </div>
          <div class="hstats">
            <div><b class="num"><?php echo count( $products ); ?></b><span>produse în stoc</span></div>
            <?php if ( $avg_disc > 0 ) : ?>
              <div><b class="num">−<?php echo $avg_disc; ?>%</b><span>reducere medie</span></div>
            <?php else : ?>
              <div><b>100%</b><span>verificate în depozit</span></div>
            <?php endif; ?>
            <div><b><?php echo intval( $warranty ); ?> ani</b><span>garanție</span></div>
          </div>
        </div>
        <div class="collage">
          <?php if ( ! empty( $hero_items ) ) : ?>
            <?php foreach ( $hero_items as $i => $hp ) : 
              $h_new = floatval( $hp['newRON'] ?? 0 );
              $h_pri = floatval( $hp['priceRON'] ?? 0 );
              $hdisc = ( $h_new > 0 && $h_pri > 0 && $h_new > $h_pri ) ? round( ( 1 - $h_pri / $h_new ) * 100 ) : 0;
              $h_res = ! empty( $hp['reserved'] );
            ?>
              <a class="tile <?php echo $i === 0 ? 'big' : ''; ?>" href="#/produs/<?php echo esc_attr( $hp['id'] ); ?>">
                <?php echo maxmobila_get_img_html( $hp ); ?>
                <?php if ( $h_res ) : ?>
                  <span class="off rsv-pill">REZERVAT</span>
                <?php elseif ( $hdisc > 0 ) : ?>
                  <span class="off">−<?php echo $hdisc; ?>%</span>
                <?php endif; ?>
                <span class="tag">
                  <?php if ( $h_new > $h_pri ) : ?><small><?php echo maxmobila_format_lei( $h_new ); ?></small><?php endif; ?>
                  <b class="num"><?php echo maxmobila_format_lei( $h_pri ); ?></b>
                </span>
              </a>
            <?php endforeach; ?>
          <?php else : ?>
            <div class="tile big" style="grid-column:1/-1;text-align:center;padding:36px 24px">
              <div>
                <div class="eyebrow">Showroom <?php echo esc_html( $data['store']['city'] ?? 'Satu Mare' ); ?></div>
                <h3 style="font:800 22px var(--fd);margin:8px 0">Pregătim lotul nou de mobilier din Germania</h3>
                <p style="color:var(--mut);font-size:14px;max-width:380px;margin:0 auto">Piesele noi sunt verificate și fotografiate în depozit înainte de publicare.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_categorii]
 * Grilă categorii
 */
add_shortcode( 'maxmobila_categorii', 'maxmobila_categorii_shortcode' );
function maxmobila_categorii_shortcode( $atts = array() ) {
    $atts = shortcode_atts( array(
        'title'    => 'Categorii',
        'subtitle' => 'Alege camera, noi avem piesa.',
    ), (array) $atts, 'maxmobila_categorii' );

    $data = maxmobila_get_active_data();
    $categories = $data['categories'] ?? array();
    $products = $data['products'] ?? array();

    if ( empty( $categories ) ) {
        return '';
    }

    $by_cat = array();
    foreach ( $products as $p ) {
        $by_cat[ $p['cat'] ][] = $p;
    }

    ob_start();
    ?>
    <section class="sec white">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2><?php echo esc_html( $atts['title'] ); ?></h2>
            <p><?php echo esc_html( $atts['subtitle'] ); ?></p>
          </div>
          <a class="more" href="#/produse">Toate cele <?php echo count( $products ); ?> de produse</a>
        </div>
        <div class="catgrid">
          <?php foreach ( $categories as $c ) : 
            $cat_prods = $by_cat[ $c['id'] ] ?? array();
            $count = count( $cat_prods );
            $first_prod = ! empty( $cat_prods ) ? $cat_prods[0] : ( $products[0] ?? null );
            $min_price = $count > 0 ? min( array_column( $cat_prods, 'priceRON' ) ) : 0;
          ?>
            <a class="cat" href="#/produse?cat=<?php echo esc_attr( $c['id'] ); ?>">
              <span class="im"><?php echo $first_prod ? maxmobila_get_img_html( $first_prod ) : ''; ?></span>
              <b><?php echo esc_html( $c['name'] ); ?></b>
              <span><?php echo $count > 0 ? $count . ' produse · de la ' . maxmobila_format_lei( $min_price ) : 'În curând'; ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_top_reduceri]
 * Produse cu cele mai mari reduceri
 */
add_shortcode( 'maxmobila_top_reduceri', 'maxmobila_top_reduceri_shortcode' );
function maxmobila_top_reduceri_shortcode( $atts = array() ) {
    $atts = shortcode_atts( array(
        'title'    => 'Cele mai mari reduceri',
        'subtitle' => 'Față de prețul nou din Germania.',
        'limit'    => 8,
    ), (array) $atts, 'maxmobila_top_reduceri' );

    $data = maxmobila_get_active_data();
    $categories = $data['categories'] ?? array();
    $products = $data['products'] ?? array();

    $cat_map = array();
    foreach ( $categories as $c ) {
        $cat_map[ $c['id'] ] = $c['name'];
    }

    foreach ( $products as &$p ) {
        $p['disc'] = ( ! empty( $p['newRON'] ) && ! empty( $p['priceRON'] ) && $p['newRON'] > $p['priceRON'] )
            ? round( ( 1 - $p['priceRON'] / $p['newRON'] ) * 100 )
            : 0;
    }
    unset( $p );

    usort( $products, function( $a, $b ) {
        $fa = ! empty( $a['featured'] ) ? 1 : 0;
        $fb = ! empty( $b['featured'] ) ? 1 : 0;
        if ( $fa !== $fb ) return $fb <=> $fa;
        $ra = ! empty( $a['reserved'] ) ? 1 : 0;
        $rb = ! empty( $b['reserved'] ) ? 1 : 0;
        if ( $ra !== $rb ) return $ra <=> $rb;
        return ( $b['disc'] ?? 0 ) <=> ( $a['disc'] ?? 0 );
    } );

    $has_any_disc = false;
    foreach ( $products as $chk_p ) {
        if ( ( $chk_p['disc'] ?? 0 ) > 0 ) {
            $has_any_disc = true;
            break;
        }
    }
    $sec_title    = ( ! $has_any_disc && $atts['title'] === 'Cele mai mari reduceri' ) ? 'Piese recomandate din showroom' : $atts['title'];
    $sec_subtitle = ( ! $has_any_disc && $atts['subtitle'] === 'Față de prețul nou din Germania.' ) ? 'Disponibile imediat în depozitul nostru.' : $atts['subtitle'];

    $top_products = array_slice( $products, 0, intval( $atts['limit'] ) );

    ob_start();
    ?>
    <section class="sec">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2><?php echo esc_html( $sec_title ); ?></h2>
            <p><?php echo esc_html( $sec_subtitle ); ?></p>
          </div>
          <?php if ( ! empty( $products ) ) : ?>
            <a class="more" href="<?php echo $has_any_disc ? '#/produse?sort=disc' : '#/produse'; ?>">Vezi toate</a>
          <?php endif; ?>
        </div>
        <?php if ( ! empty( $top_products ) ) : ?>
          <div class="grid">
            <?php foreach ( $top_products as $p ) : ?>
              <?php echo maxmobila_render_card_html( $p, $cat_map ); ?>
            <?php endforeach; ?>
          </div>
        <?php else : ?>
          <div class="empty">
            <h3>Catalogul este în curs de actualizare</h3>
            <p>Adăugăm piese noi din Germania. Sună-ne sau vizitează showroom-ul din <?php echo esc_html( $data['store']['city'] ?? 'Satu Mare' ); ?> pentru disponibilitate imediată.</p>
          </div>
        <?php endif; ?>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_stari]
 * Cardurile explicative pentru stările produselor
 */
add_shortcode( 'maxmobila_stari', 'maxmobila_stari_shortcode' );
function maxmobila_stari_shortcode( $atts = array() ) {
    $atts = shortcode_atts( array(
        'title'    => 'Știi exact ce cumperi',
        'subtitle' => 'Fiecare produs are una din cele 4 stări. Filtrezi după ea în catalog.',
    ), (array) $atts, 'maxmobila_stari' );

    $data = maxmobila_get_active_data();
    $states = $data['states'] ?? array();
    $products = $data['products'] ?? array();

    $by_st = array();
    foreach ( $products as $p ) {
        $st = $p['state'] ?? 'nou';
        $by_st[ $st ] = ( $by_st[ $st ] ?? 0 ) + 1;
    }

    $arrow_icon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>';

    ob_start();
    ?>
    <section class="sec white">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2><?php echo esc_html( $atts['title'] ); ?></h2>
            <p><?php echo esc_html( $atts['subtitle'] ); ?></p>
          </div>
        </div>
        <div class="states">
          <?php foreach ( $states as $s ) : 
            $count = $by_st[ $s['id'] ] ?? 0;
          ?>
            <a href="#/produse?st=<?php echo esc_attr( $s['id'] ); ?>">
              <span class="st <?php echo esc_attr( $s['id'] ); ?>"><?php echo esc_html( $s['name'] ); ?></span>
              <b><?php echo esc_html( $s['short'] ); ?></b>
              <p><?php echo esc_html( $s['desc'] ); ?></p>
              <span class="cnt"><?php echo $count; ?> produse <?php echo $arrow_icon; ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_showroom_banner]
 * Banner showroom & telefon
 */
add_shortcode( 'maxmobila_showroom_banner', 'maxmobila_showroom_banner_shortcode' );
function maxmobila_showroom_banner_shortcode( $atts = array() ) {
    $data = maxmobila_get_active_data();
    $city = $data['store']['city'] ?? 'Satu Mare';
    $phone = $data['store']['phone'] ?? '+40 700 000 000';
    $phone_raw = $data['store']['phoneRaw'] ?? '+40700000000';

    $atts = shortcode_atts( array(
        'eyebrow'  => 'Showroom ' . $city,
        'title'    => 'Vezi mobila pe viu înainte să o cumperi',
        'lead'     => 'Toate produsele sunt în depozitul nostru. Sună, programăm vizita și testezi canapeaua înainte să plătești.',
        'phone'    => $phone,
        'btn_text' => 'Sună acum',
        'btn2_text'=> 'Programează vizita',
    ), (array) $atts, 'maxmobila_showroom_banner' );

    ob_start();
    ?>
    <section class="sec">
      <div class="wrap">
        <div class="band">
          <div>
            <div class="eyebrow" style="color:var(--gold)"><?php echo esc_html( $atts['eyebrow'] ); ?></div>
            <h2><?php echo esc_html( $atts['title'] ); ?></h2>
            <p><?php echo esc_html( $atts['lead'] ); ?></p>
          </div>
          <div>
            <div class="ph"><?php echo esc_html( $atts['phone'] ); ?></div>
            <div class="row">
              <a class="btn red" href="tel:<?php echo esc_attr( $phone_raw ); ?>"><?php echo esc_html( $atts['btn_text'] ); ?></a>
              <a class="btn outl" href="#/contact" style="background:transparent;color:#fff;border-color:#fff"><?php echo esc_html( $atts['btn2_text'] ); ?></a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_faq]
 * Acordeon FAQ
 */
add_shortcode( 'maxmobila_faq', 'maxmobila_faq_shortcode' );
function maxmobila_faq_shortcode( $atts = array() ) {
    $atts = shortcode_atts( array(
        'title' => 'Întrebări frecvente',
    ), (array) $atts, 'maxmobila_faq' );

    $data = maxmobila_get_active_data();
    $faq = $data['faq'] ?? array();

    ob_start();
    ?>
    <section class="sec white" id="faq">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2><?php echo esc_html( $atts['title'] ); ?></h2>
          </div>
        </div>
        <div class="faq">
          <?php foreach ( $faq as $i => $item ) : ?>
            <details class="card" <?php echo $i === 0 ? 'open' : ''; ?>>
              <summary><?php echo esc_html( $item[0] ); ?></summary>
              <div><?php echo esc_html( $item[1] ); ?></div>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_catalog]
 * Catalog interactiv cu filtre și produse
 */
add_shortcode( 'maxmobila_catalog', 'maxmobila_catalog_shortcode' );
add_shortcode( 'maxmobila_produse', 'maxmobila_catalog_shortcode' );
function maxmobila_catalog_shortcode( $atts = array() ) {
    $atts = shortcode_atts( array(
        'cat'   => '',
        'st'    => '',
        'sort'  => 'rec',
    ), (array) $atts, 'maxmobila_catalog' );

    $data = maxmobila_get_active_data();
    $categories = $data['categories'] ?? array();
    $states = $data['states'] ?? array();
    $products = $data['products'] ?? array();

    $cat_map = array();
    foreach ( $categories as $c ) {
        $cat_map[ $c['id'] ] = $c['name'];
    }

    $filtered = array();
    foreach ( $products as $p ) {
        if ( ! empty( $atts['cat'] ) && ( $p['cat'] ?? '' ) !== $atts['cat'] ) {
            continue;
        }
        if ( ! empty( $atts['st'] ) && ( $p['state'] ?? '' ) !== $atts['st'] ) {
            continue;
        }
        $filtered[] = $p;
    }

    ob_start();
    ?>
    <div class="wrap shop-full maxmobila-catalog-root">
      <div class="fbar">
        <div class="fbar-btns" role="group" aria-label="Filtrare și ordonare">
          <button type="button" class="fbar-btn" onclick="openFilterDrawer('all')">
            <span>Toate Filtrele</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="4" y1="6" x2="20" y2="6"/><circle cx="9" cy="6" r="2.2" fill="#fff"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="15" cy="12" r="2.2" fill="#fff"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="10" cy="18" r="2.2" fill="#fff"/></svg>
          </button>
          <button type="button" class="fbar-btn" onclick="openFilterDrawer('sort')">
            <span>Ordonare</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4v16M4 8l4-4 4 4M16 20V4M12 16l4 4 4-4"/></svg>
          </button>
        </div>
        <div class="fbar-cnt"><?php echo count( $filtered ); ?> art.</div>
      </div>

      <div class="grid">
        <?php foreach ( $filtered as $p ) : ?>
          <?php echo maxmobila_render_card_html( $p, $cat_map ); ?>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_contact_form]
 * Formular de contact și casetă showroom
 */
add_shortcode( 'maxmobila_contact_form', 'maxmobila_contact_form_shortcode' );
function maxmobila_contact_form_shortcode( $atts = array() ) {
    $atts = shortcode_atts( array(
        'title' => 'Programează o vizită sau pune o întrebare',
    ), (array) $atts, 'maxmobila_contact_form' );

    $data = maxmobila_get_active_data();
    $store = $data['store'];
    $pin_icon = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>';

    ob_start();
    ?>
    <section class="sec" style="padding-top:10px">
      <div class="wrap two" style="padding-block:0">
        <div class="panel">
          <h3><?php echo esc_html( $atts['title'] ); ?></h3>
          <form class="frm" onsubmit="event.preventDefault();maxmobilaSubmitContact(this)">
            <div>
              <label for="c-n">Nume <i>*</i></label>
              <input id="c-n" class="inp" required placeholder="Maria Ionescu">
            </div>
            <div>
              <label for="c-t">Telefon <i>*</i></label>
              <input id="c-t" class="inp" required placeholder="07xx xxx xxx">
            </div>
            <div class="full">
              <label for="c-s">Subiect</label>
              <select id="c-s" class="inp">
                <option>Vreau să văd un produs în showroom</option>
                <option>Întrebare despre un produs</option>
                <option>Livrare / montaj</option>
                <option>Altceva</option>
              </select>
            </div>
            <div class="full">
              <label for="c-m">Mesaj</label>
              <textarea id="c-m" class="inp" rows="4" placeholder="Ex: aș vrea să văd colțarul Bruno sâmbătă dimineață"></textarea>
            </div>
            <div class="full">
              <button type="submit" class="btn red block">Trimite mesajul</button>
            </div>
          </form>
        </div>
        <aside class="panel" style="display:grid;gap:14px">
          <div>
            <div class="eyebrow">Telefon</div>
            <div style="font:900 24px var(--fd);user-select:all"><?php echo esc_html( $store['phone'] ); ?></div>
          </div>
          <div>
            <div class="eyebrow">Email</div>
            <div style="font-weight:800;user-select:all"><?php echo esc_html( $store['email'] ); ?></div>
          </div>
          <div>
            <div class="eyebrow">Adresă Showroom & Depozit</div>
            <div style="font-weight:700"><?php echo esc_html( $store['address'] ); ?></div>
          </div>
          <div>
            <div class="eyebrow">Program de lucru</div>
            <div>Luni–Vineri: 09:00 – 18:00<br>Sâmbătă: 09:00 – 14:00<br>Duminică: Închis</div>
          </div>
          <a class="btn outl" href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($store['city'] . ' ' . $store['address']); ?>" target="_blank" rel="noopener">
            <?php echo $pin_icon; ?> Deschide locația în Google Maps
          </a>
        </aside>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_cos]
 * Coș de cumpărături interactiv
 */
add_shortcode( 'maxmobila_cos', 'maxmobila_cos_shortcode' );
function maxmobila_cos_shortcode( $atts = array() ) {
    ob_start();
    ?>
    <div id="maxmobila-cos-embed" class="maxmobila-auto-mount" data-view="cos">
      <div style="text-align:center;padding:50px 20px;">
        <p>Se încarcă coșul de cumpărături...</p>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_checkout]
 * Formular checkout interactiv
 */
add_shortcode( 'maxmobila_checkout', 'maxmobila_checkout_shortcode' );
function maxmobila_checkout_shortcode( $atts = array() ) {
    ob_start();
    ?>
    <div id="maxmobila-checkout-embed" class="maxmobila-auto-mount" data-view="checkout">
      <div style="text-align:center;padding:50px 20px;">
        <p>Se încarcă formularul de finalizare comandă...</p>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * [maxmobila_shop]
 * Magazin complet integrat (container SPA complet)
 */
add_shortcode( 'maxmobila_shop', 'maxmobila_shop_shortcode' );
function maxmobila_shop_shortcode( $atts = array() ) {
    ob_start();
    ?>
    <div id="maxmobila-app-root" class="maxmobila-embedded">
      <div class="promo"><div class="wrap" id="promo"></div></div>
      <header class="hdr">
        <div class="wrap row" id="hdr">
          <a class="logo" href="#/acasa" aria-label="MaxMobila, acasă">
            <img src="<?php echo esc_url( MAXMOBILA_ASSETS_URL . 'images/logo-maxmobila.png' ); ?>" alt="MaxMobila Outlet" class="logo-img" width="220" height="54" loading="eager">
          </a>
        </div>
        <nav class="cats"><div class="wrap" id="cats"></div></nav>
      </header>
      <main id="view"></main>
      <footer id="ftr">
        <div class="wrap"><div class="cols">
          <div>
            <a class="logo" href="#/acasa" aria-label="MaxMobila, acasă">
              <img src="<?php echo esc_url( MAXMOBILA_ASSETS_URL . 'images/logo-maxmobila-white.png' ); ?>" alt="MaxMobila Outlet" class="logo-img" width="220" height="54" loading="lazy">
            </a>
            <p style="font-size:14px;max-width:320px;margin-top:14px">Mobilă adusă direct din Germania: surplus de stoc, colecții trecute, retururi și expoziție. Showroom și depozit în Satu Mare.</p>
          </div>
        </div>
        <div class="bot">
          <span>© <?php echo date('Y'); ?> MaxMobila</span>
          <div class="anpc-wrap">
            <a href="https://reclamatiisal.anpc.ro/" target="_blank" rel="noopener noreferrer nofollow" class="anpc-sal-link" title="ANPC — Soluționarea Alternativă a Litigiilor">
              <img src="<?php echo esc_url( MAXMOBILA_ASSETS_URL . 'images/anpc-sal.png' ); ?>" alt="ANPC — Soluționarea Alternativă a Litigiilor (SAL)" width="250" height="50" loading="lazy">
            </a>
          </div>
        </div></div>
      </footer>
      <div class="toast" id="toast" role="status"></div>
    </div>
    <?php
    return ob_get_clean();
}

// ----------------------------------------------------
// ÎNREGISTRARE BLOCURI GUTENBERG (SERVER-SIDE RENDER)
// ----------------------------------------------------
add_action( 'init', 'maxmobila_register_gutenberg_blocks' );
function maxmobila_register_gutenberg_blocks() {
    wp_register_style(
        'maxmobila-editor-styles',
        MAXMOBILA_URL . 'maxmobila-styles.css',
        array(),
        MAXMOBILA_VERSION
    );
    wp_register_style(
        'maxmobila-editor-fixes',
        MAXMOBILA_URL . 'maxmobila-editor-fixes.css',
        array( 'maxmobila-editor-styles' ),
        MAXMOBILA_VERSION
    );

    $editor_styles = array( 'maxmobila-editor-styles', 'maxmobila-editor-fixes' );

    register_block_type( 'maxmobila/hero', array(
        'render_callback' => 'maxmobila_hero_shortcode',
        'editor_style'    => $editor_styles,
        'attributes'      => array(
            'eyebrow'   => array( 'type' => 'string', 'default' => 'Direct din Germania' ),
            'title'     => array( 'type' => 'string', 'default' => 'Mobilă nemțească.<br><em>Preț de outlet.</em>' ),
            'lead'      => array( 'type' => 'string', 'default' => 'Canapele, paturi, mese și dulapuri din surplusul magazinelor din Germania. Fiecare piesă are starea scrisă clar: nou, resigilat, expus sau cu mici defecte.' ),
            'btn_text'  => array( 'type' => 'string', 'default' => 'Vezi reducerile' ),
            'btn_link'  => array( 'type' => 'string', 'default' => '#/produse?sort=disc' ),
            'btn2_text' => array( 'type' => 'string', 'default' => 'Toate produsele' ),
            'btn2_link' => array( 'type' => 'string', 'default' => '#/produse' ),
        ),
    ) );

    register_block_type( 'maxmobila/categorii', array(
        'render_callback' => 'maxmobila_categorii_shortcode',
        'editor_style'    => $editor_styles,
        'attributes'      => array(
            'title'    => array( 'type' => 'string', 'default' => 'Categorii' ),
            'subtitle' => array( 'type' => 'string', 'default' => 'Alege camera, noi avem piesa.' ),
        ),
    ) );

    register_block_type( 'maxmobila/top-reduceri', array(
        'render_callback' => 'maxmobila_top_reduceri_shortcode',
        'editor_style'    => $editor_styles,
        'attributes'      => array(
            'title'    => array( 'type' => 'string', 'default' => 'Cele mai mari reduceri' ),
            'subtitle' => array( 'type' => 'string', 'default' => 'Față de prețul nou din Germania.' ),
            'limit'    => array( 'type' => 'number', 'default' => 8 ),
        ),
    ) );

    register_block_type( 'maxmobila/stari', array(
        'render_callback' => 'maxmobila_stari_shortcode',
        'editor_style'    => $editor_styles,
        'attributes'      => array(
            'title'    => array( 'type' => 'string', 'default' => 'Știi exact ce cumperi' ),
            'subtitle' => array( 'type' => 'string', 'default' => 'Fiecare produs are una din cele 4 stări. Filtrezi după ea în catalog.' ),
        ),
    ) );

    register_block_type( 'maxmobila/showroom-banner', array(
        'render_callback' => 'maxmobila_showroom_banner_shortcode',
        'editor_style'    => $editor_styles,
        'attributes'      => array(
            'eyebrow'  => array( 'type' => 'string', 'default' => 'Showroom Satu Mare' ),
            'title'    => array( 'type' => 'string', 'default' => 'Vezi mobila pe viu înainte să o cumperi' ),
            'lead'     => array( 'type' => 'string', 'default' => 'Toate produsele sunt în depozitul nostru. Sună, programăm vizita și testezi canapeaua înainte să plătești.' ),
            'phone'    => array( 'type' => 'string', 'default' => '+40 700 000 000' ),
            'btn_text' => array( 'type' => 'string', 'default' => 'Sună acum' ),
            'btn2_text'=> array( 'type' => 'string', 'default' => 'Programează vizita' ),
        ),
    ) );

    register_block_type( 'maxmobila/faq', array(
        'render_callback' => 'maxmobila_faq_shortcode',
        'editor_style'    => $editor_styles,
        'attributes'      => array(
            'title' => array( 'type' => 'string', 'default' => 'Întrebări frecvente' ),
        ),
    ) );

    register_block_type( 'maxmobila/catalog', array(
        'render_callback' => 'maxmobila_catalog_shortcode',
        'editor_style'    => $editor_styles,
        'attributes'      => array(
            'title'         => array( 'type' => 'string', 'default' => 'Toate produsele' ),
            'preview_mode'  => array( 'type' => 'string', 'default' => 'grid' ),
            'preview_count' => array( 'type' => 'number', 'default' => 6 ),
        ),
    ) );

    register_block_type( 'maxmobila/contact-form', array(
        'render_callback' => 'maxmobila_contact_form_shortcode',
        'editor_style'    => $editor_styles,
        'attributes'      => array(
            'title' => array( 'type' => 'string', 'default' => 'Programează o vizită sau pune o întrebare' ),
        ),
    ) );

    register_block_type( 'maxmobila/cos', array(
        'render_callback' => 'maxmobila_cos_shortcode',
        'editor_style'    => $editor_styles,
    ) );

    register_block_type( 'maxmobila/checkout', array(
        'render_callback' => 'maxmobila_checkout_shortcode',
        'editor_style'    => $editor_styles,
    ) );
}

// ----------------------------------------------------
// GENERATOR PAGINI EDITABILE WORDPRESS (CU BLOCURI GUTENBERG VIZUALE)
// ----------------------------------------------------
function maxmobila_create_default_pages( $force_reset = false ) {
    $pages_to_create = array(
        'acasa' => array(
            'title'     => 'Acasă',
            'slug'      => 'acasa',
            'template'  => 'templates/full-shop.php',
            'is_front'  => true,
            'content'   => '<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px"}}} -->' . "
" .
                           '<p style="font-size:16px">Bine ai venit la MaxMobila Outlet — mobilier german de calitate superioară la prețuri reduse cu până la 70%!</p>' . "
" .
                           '<!-- /wp:paragraph -->' . "

" .
                           '<!-- wp:maxmobila/hero /-->' . "

" .
                           '<!-- wp:maxmobila/categorii /-->' . "

" .
                           '<!-- wp:maxmobila/top-reduceri {"limit":8} /-->' . "

" .
                           '<!-- wp:maxmobila/stari /-->' . "

" .
                           '<!-- wp:maxmobila/showroom-banner /-->' . "

" .
                           '<!-- wp:maxmobila/faq /-->',
        ),
        'magazin' => array(
            'title'     => 'Magazin',
            'slug'      => 'magazin',
            'template'  => 'templates/full-shop.php',
            'content'   => '<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px"}}} -->' . "
" .
                           '<p style="font-size:16px">Toate piesele de mobilier din catalogul nostru provin direct din surplusul și colecțiile magazinelor din Germania. Fiecare piesă este verificată atent, ambalată și gata de expediere din showroom-ul și depozitul nostru din Satu Mare.</p>' . "
" .
                           '<!-- /wp:paragraph -->' . "

" .
                           '<!-- wp:maxmobila/catalog /-->',
        ),
        'despre-noi' => array(
            'title'     => 'Despre noi & Cum funcționează outlet-ul',
            'slug'      => 'despre-noi',
            'template'  => 'templates/full-shop.php',
            'content'   => '<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px"}}} -->
' .
                           '<p style="font-size:16px">Află de unde provine mobila noastră nemțească, de ce prețurile sunt atât de mici și ce înseamnă fiecare dintre cele 4 stări ale produselor noastre.</p>
' .
                           '<!-- /wp:paragraph -->

' .
                           '<!-- wp:group {"style":{"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"}},"border":{"radius":"12px"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
' .
                           '<div class="wp-block-group has-white-background-color has-background" style="border-radius:12px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">
' .
                           '<!-- wp:heading {"level":3} -->
' .
                           '<h3 class="wp-block-heading">De unde vine mobila</h3>
' .
                           '<!-- /wp:heading -->
' .
                           '<!-- wp:paragraph -->
' .
                           '<p>Cumpărăm direct din Germania surplus de stoc, colecții scoase din catalog, retururi și mobilier din expoziție. Marfa ajunge în depozitul nostru din Satu Mare, o verificăm bucată cu bucată, o fotografiem și o punem pe site cu starea ei reală.</p>
' .
                           '<!-- /wp:paragraph -->
' .
                           '</div>
' .
                           '<!-- /wp:group -->

' .
                           '<!-- wp:maxmobila/stari /-->

' .
                           '<!-- wp:group {"style":{"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"}},"border":{"radius":"12px"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
' .
                           '<div class="wp-block-group has-white-background-color has-background" style="border-radius:12px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">
' .
                           '<!-- wp:heading {"level":3} -->
' .
                           '<h3 class="wp-block-heading">De ce este mai ieftin</h3>
' .
                           '<!-- /wp:heading -->
' .
                           '<!-- wp:paragraph -->
' .
                           '<p>Magazinele din Germania plătesc depozitare substanțială pentru fiecare zi în care un produs nu se vinde. Pentru ele este mai avantajos să elibereze rapid spațiul. Noi cumpărăm la preț de lot și vindem cu o reducere substanțială de până la 70% față de prețul nou din magazinele germane.</p>
' .
                           '<!-- /wp:paragraph -->
' .
                           '</div>
' .
                           '<!-- /wp:group -->

' .
                           '<!-- wp:maxmobila/showroom-banner /-->',
        ),
        'contact' => array(
            'title'     => 'Contact & Showroom',
            'slug'      => 'contact',
            'template'  => 'templates/full-shop.php',
            'content'   => '<!-- wp:heading {"level":2} -->
' .
                           '<h2 class="wp-block-heading">Showroom & Depozit Satu Mare</h2>
' .
                           '<!-- /wp:heading -->
' .
                           '<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px"}}} -->
' .
                           '<p style="font-size:16px">Vino să vezi și să testezi mobila direct în showroom-ul și depozitul nostru din Satu Mare înainte să cumperi. Te așteptăm cu drag!</p>
' .
                           '<!-- /wp:paragraph -->

' .
                           '<!-- wp:maxmobila/contact-form /-->',
        ),
        'cos' => array(
            'title'     => 'Coșul tău',
            'slug'      => 'cos',
            'template'  => 'templates/full-shop.php',
            'content'   => '<!-- wp:maxmobila/cos /-->',
        ),
        'finalizare' => array(
            'title'     => 'Finalizare Comandă',
            'slug'      => 'finalizare',
            'template'  => 'templates/full-shop.php',
            'content'   => '<!-- wp:maxmobila/checkout /-->',
        ),
    );

    $created = 0;
    foreach ( $pages_to_create as $key => $page_def ) {
        $existing = get_page_by_path( $page_def['slug'] );
        if ( ! $existing && ! empty( $page_def['title'] ) ) {
            $q = new WP_Query( array(
                'post_type'      => 'page',
                'title'          => $page_def['title'],
                'post_status'    => 'all',
                'posts_per_page' => 1,
            ) );
            if ( ! empty( $q->posts ) ) {
                $existing = $q->posts[0];
            }
        }

        if ( $existing ) {
            if ( $force_reset ) {
                wp_update_post( array(
                    'ID'           => $existing->ID,
                    'post_title'   => $page_def['title'],
                    'post_content' => $page_def['content'],
                    'post_status'  => 'publish',
                ) );
                update_post_meta( $existing->ID, '_wp_page_template', $page_def['template'] );
            }
            $target_id = $existing->ID;
        } else {
            $target_id = wp_insert_post( array(
                'post_title'     => $page_def['title'],
                'post_name'      => $page_def['slug'],
                'post_content'   => $page_def['content'],
                'post_status'    => 'publish',
                'post_type'      => 'page',
                'comment_status' => 'closed',
            ) );
            if ( $target_id && ! is_wp_error( $target_id ) ) {
                update_post_meta( $target_id, '_wp_page_template', $page_def['template'] );
                $created++;
            }
        }

        if ( ! empty( $page_def['is_front'] ) && $target_id ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $target_id );
        }
    }

    return $created;
}

// ----------------------------------------------------
// FRONT PAGE TAKEOVER & TEMPLATES
// ----------------------------------------------------
// Adaugă șablonul "MaxMobila Full Store" în lista de template-uri a temei
add_filter( 'theme_page_templates', function( $templates ) {
    $templates['templates/full-shop.php'] = 'MaxMobila — Magazin Complet';
    return $templates;
} );

// Încarcă șablonul dedicat dacă este selectat
add_filter( 'template_include', function( $template ) {
    // Dacă este o cerere pentru un produs individual (/produs/ID sau ?produs=ID)
    $prod_var = get_query_var( 'maxmobila_produs' );
    $req_path = strtok( $_SERVER['REQUEST_URI'] ?? '', '?' );
    $has_produs_path = preg_match( '#/produs/([a-zA-Z0-9_-]+)/?$#', $req_path );
    if ( ! empty( $prod_var ) || ! empty( $_GET['produs'] ) || $has_produs_path ) {
        $custom_tpl = MAXMOBILA_PATH . 'templates/full-shop.php';
        if ( file_exists( $custom_tpl ) ) {
            return $custom_tpl;
        }
    }

    if ( is_page_template( 'templates/full-shop.php' ) ) {
        $custom_tpl = MAXMOBILA_PATH . 'templates/full-shop.php';
        if ( file_exists( $custom_tpl ) ) {
            return $custom_tpl;
        }
    }

    if ( class_exists( 'WooCommerce' ) ) {
        if ( ( is_shop() && get_page_template_slug( wc_get_page_id('shop') ) === 'templates/full-shop.php' ) ||
             ( is_cart() && get_page_template_slug( wc_get_page_id('cart') ) === 'templates/full-shop.php' ) ||
             ( is_checkout() && get_page_template_slug( wc_get_page_id('checkout') ) === 'templates/full-shop.php' ) ) {
            $custom_tpl = MAXMOBILA_PATH . 'templates/full-shop.php';
            if ( file_exists( $custom_tpl ) ) {
                return $custom_tpl;
            }
        }
    }

    // Dacă este activă opțiunea de preluare automată a primei pagini
    $takeover = get_option( 'maxmobila_takeover_frontpage', '1' );
    if ( $takeover === '1' && ( is_front_page() || is_home() ) && ! is_admin() ) {
        $custom_tpl = MAXMOBILA_PATH . 'templates/full-shop.php';
        if ( file_exists( $custom_tpl ) ) {
            return $custom_tpl;
        }
    }

    return $template;
}, 99 );

// ----------------------------------------------------
// AJAX ORDER SUBMISSION
// ----------------------------------------------------
add_action( 'wp_ajax_maxmobila_submit_order', 'maxmobila_handle_submit_order' );
add_action( 'wp_ajax_nopriv_maxmobila_submit_order', 'maxmobila_handle_submit_order' );
function maxmobila_handle_submit_order() {
    $order_raw = isset( $_POST['order_json'] ) ? wp_unslash( $_POST['order_json'] ) : '';
    if ( empty( $order_raw ) ) {
        wp_send_json_error( array( 'message' => 'Lipsesc datele comenzii.' ) );
    }

    $order = json_decode( $order_raw, true );
    if ( ! $order ) {
        wp_send_json_error( array( 'message' => 'Format invalid.' ) );
    }

    // Salvează comanda în registrul MaxMobila
    $orders = get_option( 'maxmobila_received_orders', array() );
    $order['date'] = current_time( 'mysql' );
    $order_id = sanitize_text_field( $order['id'] ?? ( 'MX-' . time() ) );
    $orders[ $order_id ] = $order;
    update_option( 'maxmobila_received_orders', $orders );

    // Dacă WooCommerce este instalat, creează o comandă nativă WooCommerce
    $wc_order_id = 0;
    if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_create_order' ) ) {
        try {
            $form = $order['form'] ?? array();
            $totals = $order['T'] ?? array();

            $address = array(
                'first_name' => sanitize_text_field( explode( ' ', $form['nume'] ?? '' )[0] ),
                'last_name'  => sanitize_text_field( substr( strstr( $form['nume'] ?? '', ' ' ), 1 ) ?: '-' ),
                'company'    => sanitize_text_field( $form['firma'] ?? '' ),
                'email'      => sanitize_email( $form['email'] ?? '' ),
                'phone'      => sanitize_text_field( $form['tel'] ?? '' ),
                'address_1'  => sanitize_text_field( $form['adr'] ?? '' ),
                'city'       => sanitize_text_field( $form['loc'] ?? '' ),
                'state'      => sanitize_text_field( $form['jud'] ?? '' ),
                'country'    => 'RO',
            );

            $wc_order = wc_create_order();
            $wc_order->set_address( $address, 'billing' );
            $wc_order->set_address( $address, 'shipping' );

            // Adaugă produsele
            if ( ! empty( $totals['L'] ) ) {
                foreach ( $totals['L'] as $line ) {
                    $item_name = sanitize_text_field( $line['p']['name'] ?? 'Produs MaxMobila' );
                    $price = floatval( $line['p']['priceRON'] ?? 0 );
                    $qty = intval( $line['q'] ?? 1 );

                    $item = new WC_Order_Item_Product();
                    $wc_prod_id = intval( $line['p']['wc_id'] ?? 0 );
                    if ( ! $wc_prod_id && ! empty( $line['p']['id'] ) && function_exists( 'wc_get_product_id_by_sku' ) ) {
                        $wc_prod_id = wc_get_product_id_by_sku( $line['p']['id'] );
                    }
                    if ( $wc_prod_id ) {
                        $item->set_product_id( $wc_prod_id );
                    }
                    $item->set_name( $item_name );
                    $item->set_quantity( $qty );
                    $item->set_subtotal( $price * $qty );
                    $item->set_total( $price * $qty );
                    $wc_order->add_item( $item );
                }
            }

            // Metodă de livrare
            $ship_name = sanitize_text_field( $totals['ship']['name'] ?? 'Curier' );
            $ship_cost = floatval( $totals['ship']['cost'] ?? 0 );
            $shipping_item = new WC_Order_Item_Shipping();
            $shipping_item->set_method_title( $ship_name );
            $shipping_item->set_total( $ship_cost );
            $wc_order->add_item( $shipping_item );

            // Servicii (montaj)
            if ( ! empty( $totals['svc'] ) ) {
                foreach ( $totals['svc'] as $s ) {
                    $fee = new WC_Order_Item_Fee();
                    $fee->set_name( sanitize_text_field( $s['name'] ) . ' x' . intval( $s['q'] ) );
                    $fee->set_total( floatval( $s['tot'] ) );
                    $wc_order->add_item( $fee );
                }
            }

            $wc_order->set_payment_method( sanitize_text_field( $order['pay']['id'] ?? 'cod' ) );
            $wc_order->set_payment_method_title( sanitize_text_field( $order['pay']['name'] ?? 'Ramburs la livrare' ) );
            if ( ! empty( $form['obs'] ) ) {
                $wc_order->set_customer_note( sanitize_textarea_field( $form['obs'] ) );
            }

            $wc_order->calculate_totals();
            $wc_order->update_status( 'processing', 'Comandă plasată prin interfața MaxMobila Outlet (' . $order_id . ')' );
            $wc_order_id = $wc_order->get_id();
        } catch ( Exception $e ) {
            error_log( 'MaxMobila WC Order Error: ' . $e->getMessage() );
        }
    }

    wp_send_json_success( array(
        'order_id'    => $order_id,
        'wc_order_id' => $wc_order_id,
    ) );
}

// ----------------------------------------------------
// AJAX CONTACT FORM SUBMISSION
// ----------------------------------------------------
add_action( 'wp_ajax_maxmobila_contact_submit', 'maxmobila_handle_contact_submit' );
add_action( 'wp_ajax_nopriv_maxmobila_contact_submit', 'maxmobila_handle_contact_submit' );
function maxmobila_handle_contact_submit() {
    $nume    = sanitize_text_field( $_POST['nume'] ?? '' );
    $tel     = sanitize_text_field( $_POST['tel'] ?? '' );
    $subiect = sanitize_text_field( $_POST['subiect'] ?? '' );
    $mesaj   = sanitize_textarea_field( $_POST['mesaj'] ?? '' );

    if ( empty( $nume ) || empty( $tel ) ) {
        wp_send_json_error( array( 'message' => 'Numele și telefonul sunt obligatorii.' ) );
    }

    $inquiries = get_option( 'maxmobila_contact_inquiries', array() );
    $inquiries[] = array(
        'id'      => uniqid( 'msg_' ),
        'date'    => current_time( 'mysql' ),
        'nume'    => $nume,
        'tel'     => $tel,
        'subiect' => $subiect,
        'mesaj'   => $mesaj,
    );
    update_option( 'maxmobila_contact_inquiries', $inquiries );

    wp_send_json_success( array( 'message' => 'Mesaj înregistrat.' ) );
}

// ----------------------------------------------------
// AJAX SHOWROOM RESERVATIONS (REZERVĂRI RAPIDE ÎN MAGAZIN)
// ----------------------------------------------------
add_action( 'wp_ajax_maxmobila_submit_reservation', 'maxmobila_handle_submit_reservation' );
add_action( 'wp_ajax_nopriv_maxmobila_submit_reservation', 'maxmobila_handle_submit_reservation' );
function maxmobila_handle_submit_reservation() {
    $res_raw = isset( $_POST['res_json'] ) ? wp_unslash( $_POST['res_json'] ) : '';
    if ( empty( $res_raw ) ) {
        wp_send_json_error( array( 'message' => 'Lipsesc datele rezervării.' ) );
    }

    $res = json_decode( $res_raw, true );
    if ( ! $res || empty( $res['nume'] ) || empty( $res['tel'] ) ) {
        wp_send_json_error( array( 'message' => 'Completează numele și numărul de telefon.' ) );
    }

    $all_reservations = get_option( 'maxmobila_showroom_reservations', array() );
    $res['created_at'] = current_time( 'mysql' );
    $res_id = sanitize_text_field( $res['id'] ?? ( 'REZ-' . time() ) );
    $all_reservations[ $res_id ] = $res;
    update_option( 'maxmobila_showroom_reservations', $all_reservations );

    wp_send_json_success( array(
        'message' => 'Rezervarea a fost înregistrată cu succes!',
        'id'      => $res_id,
    ) );
}

// ----------------------------------------------------
// ADMIN MENU & DASHBOARD
// ----------------------------------------------------
add_action( 'admin_menu', 'maxmobila_register_admin_menu' );
function maxmobila_register_admin_menu() {
    $cap = current_user_can( 'maxmobila_manage_store' ) ? 'maxmobila_manage_store' : 'manage_options';

    $res_list   = get_option( 'maxmobila_showroom_reservations', array() );
    $res_active = 0;
    if ( is_array( $res_list ) ) {
        foreach ( $res_list as $r ) {
            if ( empty( $r['status'] ) || $r['status'] !== 'done' ) {
                $res_active++;
            }
        }
    }
    $res_label = 'Rezervări Showroom' . ( $res_active > 0 ? ' <span class="awaiting-mod count-' . intval( $res_active ) . '"><span class="pending-count">' . intval( $res_active ) . '</span></span>' : '' );

    add_menu_page(
        'MaxMobila — Panou Magazin',
        'MaxMobila Outlet',
        $cap,
        'maxmobila-stock',
        'maxmobila_render_admin_stock_manager',
        'dashicons-store',
        2
    );

    add_submenu_page(
        'maxmobila-stock',
        'Produse & Stoc',
        'Produse & Stoc',
        $cap,
        'maxmobila-stock',
        'maxmobila_render_admin_stock_manager'
    );

    add_submenu_page(
        'maxmobila-stock',
        'Rezervări Showroom',
        $res_label,
        $cap,
        'maxmobila-reservations',
        'maxmobila_render_admin_reservations'
    );

    add_submenu_page(
        'maxmobila-stock',
        'Mesaje Showroom',
        'Mesaje Showroom',
        $cap,
        'maxmobila-inquiries',
        'maxmobila_render_admin_inquiries'
    );

    add_submenu_page(
        'maxmobila-stock',
        'Setări Magazin',
        'Setări Magazin',
        $cap,
        'maxmobila-settings',
        'maxmobila_render_admin_settings'
    );

    add_submenu_page(
        'maxmobila-stock',
        'Panou General',
        'Panou General',
        'manage_options',
        'maxmobila-dashboard',
        'maxmobila_render_admin_dashboard'
    );

    add_submenu_page(
        'maxmobila-stock',
        'Comenzi MaxMobila',
        'Comenzi',
        'manage_options',
        'maxmobila-orders',
        'maxmobila_render_admin_orders'
    );

    add_submenu_page(
        'maxmobila-stock',
        'Sincronizare WooCommerce',
        'Sincronizare WooCommerce',
        'manage_options',
        'maxmobila-sync',
        'maxmobila_render_admin_sync'
    );
}

// Submenu: Panou de control
function maxmobila_render_admin_dashboard() {
    $active     = maxmobila_get_active_data();
    $orders     = get_option( 'maxmobila_received_orders', array() );
    $inquiries  = get_option( 'maxmobila_contact_inquiries', array() );
    $res_list   = get_option( 'maxmobila_showroom_reservations', array() );
    $store_name = get_option( 'maxmobila_store_name', 'MaxMobila' );
    ?>
    <div class="wrap">
        <div style="display:flex;align-items:center;gap:18px;margin:20px 0 16px;flex-wrap:wrap;">
            <img src="<?php echo esc_url( MAXMOBILA_ASSETS_URL . 'images/logo-maxmobila.png' ); ?>" alt="<?php echo esc_attr( $store_name ); ?>" style="height:44px;width:auto;display:block;">
            <h1 style="margin:0;line-height:1.2;">Panou de Control — <?php echo esc_html( $store_name ); ?> Outlet</h1>
        </div>
        <div style="display:flex;gap:20px;margin-top:20px;flex-wrap:wrap;">
            <div style="background:#fff;padding:20px;border-radius:8px;border:1px solid #ccd0d4;flex:1;min-width:200px;">
                <h3 style="margin-top:0">Produse Active pe Site</h3>
                <p style="font-size:32px;font-weight:bold;margin:10px 0;color:#0073aa"><?php echo count( $active['products'] ?? array() ); ?></p>
                <p><a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock' ) ); ?>">Gestiune Stoc & Produse &rarr;</a></p>
            </div>
            <div style="background:#fff;padding:20px;border-radius:8px;border:1px solid #ccd0d4;flex:1;min-width:200px;">
                <h3 style="margin-top:0">Rezervări Showroom</h3>
                <p style="font-size:32px;font-weight:bold;margin:10px 0;color:#46b450"><?php echo count( $res_list ); ?></p>
                <p><a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-reservations' ) ); ?>">Vezi rezervările &rarr;</a></p>
            </div>
            <div style="background:#fff;padding:20px;border-radius:8px;border:1px solid #ccd0d4;flex:1;min-width:200px;">
                <h3 style="margin-top:0">Mesaje / Programări Showroom</h3>
                <p style="font-size:32px;font-weight:bold;margin:10px 0;color:#f56e28"><?php echo count( $inquiries ); ?></p>
                <p><a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-inquiries' ) ); ?>">Vezi mesajele &rarr;</a></p>
            </div>
        </div>

        <div style="margin-top:30px;background:#fff;padding:20px;border-radius:8px;border:1px solid #ccd0d4;">
            <h3>Editor Vizual Gutenberg & Șablon Magazin</h3>
            <p>Paginile site-ului pot fi editate vizual direct din <strong><a href="<?php echo admin_url('edit.php?post_type=page'); ?>">Pagini</a></strong>. În editorul WordPress vei vedea direct template-ul magazinului cu fonturile originale, culorile, imaginile reale și textele pe care le poți modifica cu un singur click.</p>
            <p>Blocurile vizuale disponibile în editor la categoria <strong>MaxMobila Outlet</strong>:</p>
            <ul>
                <li><strong>Hero Banner</strong> — Previzualizare completă cu colaj 3 piese, titlu și introducere editabile direct pe ecran</li>
                <li><strong>Categorii</strong> — Grila cu poze reale din fiecare categorie</li>
                <li><strong>Top Reduceri</strong> — Cardurile celor mai mari reduceri cu poze și prețuri</li>
                <li><strong>Stări Mobilier</strong> — Cardurile celor 4 stări (Nou, Resigilat, Expus, Mici defecte)</li>
                <li><strong>Banner Showroom</strong> — Bannerul auriu cu număr de telefon și buton programare</li>
                <li><strong>Întrebări Frecvente (FAQ)</strong> — Acordeon cu întrebări și răspunsuri</li>
                <li><strong>Catalog cu Filtre</strong> — Previzualizare catalog cu filtre de buget și sortare</li>
                <li><strong>Formular Contact & Showroom</strong> — Formularul de programare și caseta showroom</li>
            </ul>
        </div>
    </div>
    <?php
}

// Submenu: Comenzi
function maxmobila_render_admin_orders() {
    $orders = get_option( 'maxmobila_received_orders', array() );
    ?>
    <div class="wrap">
        <h1>Comenzi MaxMobila</h1>
        <?php if ( empty( $orders ) ) : ?>
            <p>Nu există încă comenzi înregistrate.</p>
        <?php else : ?>
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th>ID Comandă</th>
                        <th>Data</th>
                        <th>Client</th>
                        <th>Telefon</th>
                        <th>Localitate</th>
                        <th>Total</th>
                        <th>Metodă Plată</th>
                        <th>Produse</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( array_reverse( $orders ) as $o ) : 
                        $f = $o['form'] ?? array();
                        $t = $o['T'] ?? array();
                    ?>
                        <tr>
                            <td><strong><?php echo esc_html( $o['id'] ?? '-' ); ?></strong></td>
                            <td><?php echo esc_html( $o['date'] ?? '-' ); ?></td>
                            <td><?php echo esc_html( $f['nume'] ?? '-' ); ?><br><small><?php echo esc_html( $f['email'] ?? '' ); ?></small></td>
                            <td><a href="tel:<?php echo esc_attr( $f['tel'] ?? '' ); ?>"><?php echo esc_html( $f['tel'] ?? '-' ); ?></a></td>
                            <td><?php echo esc_html( ( $f['loc'] ?? '' ) . ', ' . ( $f['jud'] ?? '' ) ); ?></td>
                            <td><strong><?php echo maxmobila_format_lei( $t['total'] ?? 0 ); ?></strong></td>
                            <td><?php echo esc_html( $o['pay']['name'] ?? 'Ramburs' ); ?></td>
                            <td>
                                <?php 
                                if ( ! empty( $t['L'] ) ) {
                                    foreach ( $t['L'] as $item ) {
                                        echo esc_html( ( $item['p']['name'] ?? 'Produs' ) . ' x' . ( $item['q'] ?? 1 ) ) . '<br>';
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}

// Submenu: Rezervări Showroom (Clienți care vin la depozit)
function maxmobila_render_admin_reservations() {
    $notice       = '';
    $reservations = get_option( 'maxmobila_showroom_reservations', array() );
    if ( ! is_array( $reservations ) ) {
        $reservations = array();
    }

    if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['mx_res_nonce'] ) && wp_verify_nonce( $_POST['mx_res_nonce'], 'mx_res_action' ) && current_user_can( 'maxmobila_manage_store' ) ) {
        $act     = sanitize_key( $_POST['mx_action'] ?? '' );
        $res_key = sanitize_text_field( wp_unslash( $_POST['res_key'] ?? '' ) );
        if ( $res_key !== '' && isset( $reservations[ $res_key ] ) ) {
            if ( $act === 'mark_done' ) {
                $reservations[ $res_key ]['status'] = 'done';
                update_option( 'maxmobila_showroom_reservations', $reservations );
                $notice = '<div class="notice notice-success is-dismissible"><p>Rezervarea <strong>' . esc_html( $res_key ) . '</strong> a fost marcată ca finalizată.</p></div>';
            } elseif ( $act === 'reopen' ) {
                $reservations[ $res_key ]['status'] = 'active';
                update_option( 'maxmobila_showroom_reservations', $reservations );
                $notice = '<div class="notice notice-info is-dismissible"><p>Rezervarea <strong>' . esc_html( $res_key ) . '</strong> a fost redeschisă.</p></div>';
            } elseif ( $act === 'delete' ) {
                unset( $reservations[ $res_key ] );
                update_option( 'maxmobila_showroom_reservations', $reservations );
                $notice = '<div class="notice notice-warning is-dismissible"><p>Rezervarea <strong>' . esc_html( $res_key ) . '</strong> a fost ștearsă.</p></div>';
            }
        }
    }

    $cnt_total  = count( $reservations );
    $cnt_active = 0;
    $cnt_done   = 0;
    foreach ( $reservations as $r ) {
        if ( ! empty( $r['status'] ) && $r['status'] === 'done' ) {
            $cnt_done++;
        } else {
            $cnt_active++;
        }
    }
    $city = get_option( 'maxmobila_city', 'Satu Mare' );

    maxmobila_render_admin_shell_start( 'reservations', array( 'reservations' => $cnt_active ) );
    echo $notice;
    ?>
    <div class="mx-page-head">
        <div>
            <h1>Rezervări Showroom</h1>
            <p class="mx-page-sub">Clienți care au rezervat o piesă pe site și vin să o vadă în depozitul din <?php echo esc_html( $city ); ?>.</p>
        </div>
    </div>

    <div class="mx-kpi-grid" style="grid-template-columns:repeat(3,1fr)">
        <div class="mx-kpi">
            <span class="mx-kpi-lbl">Total rezervări</span>
            <b class="mx-kpi-val"><?php echo $cnt_total; ?></b>
        </div>
        <div class="mx-kpi">
            <span class="mx-kpi-lbl"><span class="mx-dot reserved"></span>Active / de confirmat</span>
            <b class="mx-kpi-val"><?php echo $cnt_active; ?></b>
        </div>
        <div class="mx-kpi">
            <span class="mx-kpi-lbl"><span class="mx-dot instock"></span>Finalizate</span>
            <b class="mx-kpi-val"><?php echo $cnt_done; ?></b>
        </div>
    </div>

    <div class="mx-panel">
        <?php if ( empty( $reservations ) ) : ?>
            <div class="mx-empty">
                <h3>Nicio rezervare înregistrată încă</h3>
                <p>Rezervările trimise de clienți de pe paginile de produs vor apărea automat aici.</p>
            </div>
        <?php else : ?>
            <table class="mx-table">
                <thead>
                    <tr>
                        <th>Client & Telefon</th>
                        <th>Produs rezervat</th>
                        <th>Când vine</th>
                        <th>Observații</th>
                        <th>Status</th>
                        <th style="text-align:right">Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( array_reverse( $reservations, true ) as $r_key => $r ) :
                        $is_done   = ( ( $r['status'] ?? '' ) === 'done' );
                        $tel_clean = preg_replace( '/\D/', '', $r['tel'] ?? '' );
                        $wa_msg    = urlencode( 'Bună ziua, ' . ( $r['nume'] ?? 'client' ) . '! Vă contactăm de la MaxMobila ' . $city . ' privind rezervarea piesei ' . ( $r['prodName'] ?? '' ) . ' (Cod ' . ( $r['id'] ?? $r_key ) . '). Vă așteptăm cu drag la showroom!' );
                    ?>
                        <tr>
                            <td>
                                <strong><?php echo esc_html( $r['nume'] ?? '' ); ?></strong>
                                <div class="mx-prod-sub">
                                    <a href="tel:<?php echo esc_attr( $r['tel'] ?? '' ); ?>" style="color:#111827;font-weight:600;text-decoration:none"><?php echo esc_html( $r['tel'] ?? '' ); ?></a>
                                    <?php if ( ! empty( $r['created_at'] ) ) : ?> · <?php echo esc_html( $r['created_at'] ); ?><?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <strong><?php echo esc_html( $r['prodName'] ?? '' ); ?></strong>
                                <div class="mx-prod-sub">
                                    <code><?php echo esc_html( $r['id'] ?? $r_key ); ?></code>
                                    · <strong><?php echo esc_html( number_format( (float) ( $r['priceRON'] ?? 0 ), 0, ',', '.' ) ); ?> lei</strong>
                                </div>
                            </td>
                            <td>
                                <span class="mx-pill instock"><?php echo esc_html( $r['cand'] ?? 'Curând' ); ?></span>
                            </td>
                            <td style="color:#4b5563;max-width:240px">
                                <?php echo ! empty( $r['obs'] ) ? esc_html( $r['obs'] ) : '—'; ?>
                            </td>
                            <td>
                                <?php if ( $is_done ) : ?>
                                    <span class="mx-pill sold">Finalizată</span>
                                <?php else : ?>
                                    <span class="mx-pill reserved"><span class="mx-dot reserved"></span>Activă</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="mx-row-acts">
                                    <?php if ( $tel_clean ) : ?>
                                        <a href="https://wa.me/<?php echo esc_attr( $tel_clean ); ?>?text=<?php echo $wa_msg; ?>" target="_blank" rel="noopener" class="mx-btn sm wa">WhatsApp</a>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $r['prodName'] ) ) : ?>
                                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&sq=' . urlencode( $r['prodName'] ) ) ); ?>" class="mx-btn sm">Vezi în stoc</a>
                                    <?php endif; ?>
                                    <form method="post" style="margin:0">
                                        <?php wp_nonce_field( 'mx_res_action', 'mx_res_nonce' ); ?>
                                        <input type="hidden" name="mx_action" value="<?php echo $is_done ? 'reopen' : 'mark_done'; ?>">
                                        <input type="hidden" name="res_key" value="<?php echo esc_attr( $r_key ); ?>">
                                        <button type="submit" class="mx-btn sm"><?php echo $is_done ? 'Redeschide' : 'Finalizează'; ?></button>
                                    </form>
                                    <form method="post" style="margin:0" onsubmit="return confirm('Ștergi această rezervare din listă?');">
                                        <?php wp_nonce_field( 'mx_res_action', 'mx_res_nonce' ); ?>
                                        <input type="hidden" name="mx_action" value="delete">
                                        <input type="hidden" name="res_key" value="<?php echo esc_attr( $r_key ); ?>">
                                        <button type="submit" class="mx-icon-btn danger" title="Șterge">✕</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
    maxmobila_render_admin_shell_end();
}

// Submenu: Mesaje Showroom
function maxmobila_render_admin_inquiries() {
    $notice    = '';
    $inquiries = get_option( 'maxmobila_contact_inquiries', array() );
    if ( ! is_array( $inquiries ) ) {
        $inquiries = array();
    }

    if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['mx_inq_nonce'] ) && wp_verify_nonce( $_POST['mx_inq_nonce'], 'mx_inq_action' ) && current_user_can( 'maxmobila_manage_store' ) ) {
        $act   = sanitize_key( $_POST['mx_action'] ?? '' );
        $i_key = sanitize_text_field( wp_unslash( $_POST['inq_key'] ?? '' ) );
        if ( $act === 'delete' && $i_key !== '' && isset( $inquiries[ $i_key ] ) ) {
            unset( $inquiries[ $i_key ] );
            update_option( 'maxmobila_contact_inquiries', $inquiries );
            $notice = '<div class="notice notice-warning is-dismissible"><p>Mesajul a fost șters din listă.</p></div>';
        }
    }

    maxmobila_render_admin_shell_start( 'inquiries', array( 'inquiries' => count( $inquiries ) ) );
    echo $notice;
    ?>
    <div class="mx-page-head">
        <div>
            <h1>Mesaje & Programări Showroom</h1>
            <p class="mx-page-sub">Solicitări primite prin formularul de contact de pe site.</p>
        </div>
    </div>

    <div class="mx-panel">
        <?php if ( empty( $inquiries ) ) : ?>
            <div class="mx-empty">
                <h3>Niciun mesaj primit</h3>
                <p>Mesajele trimise de vizitatori din pagina Contact vor apărea aici.</p>
            </div>
        <?php else : ?>
            <table class="mx-table">
                <thead>
                    <tr>
                        <th>Client & Telefon</th>
                        <th>Subiect</th>
                        <th>Mesaj</th>
                        <th style="text-align:right">Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( array_reverse( $inquiries, true ) as $i_key => $inq ) :
                        $tel_clean = preg_replace( '/\D/', '', $inq['tel'] ?? '' );
                    ?>
                        <tr>
                            <td>
                                <strong><?php echo esc_html( $inq['nume'] ?? '' ); ?></strong>
                                <div class="mx-prod-sub">
                                    <a href="tel:<?php echo esc_attr( $inq['tel'] ?? '' ); ?>" style="color:#111827;font-weight:600;text-decoration:none"><?php echo esc_html( $inq['tel'] ?? '' ); ?></a>
                                    <?php if ( ! empty( $inq['date'] ) ) : ?> · <?php echo esc_html( $inq['date'] ); ?><?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="mx-pill sold"><?php echo esc_html( $inq['subiect'] ?? 'Întrebare' ); ?></span>
                            </td>
                            <td style="color:#374151;max-width:380px">
                                <?php echo ! empty( $inq['mesaj'] ) ? nl2br( esc_html( $inq['mesaj'] ) ) : '—'; ?>
                            </td>
                            <td>
                                <div class="mx-row-acts">
                                    <?php if ( $tel_clean ) : ?>
                                        <a href="https://wa.me/<?php echo esc_attr( $tel_clean ); ?>" target="_blank" rel="noopener" class="mx-btn sm wa">WhatsApp</a>
                                    <?php endif; ?>
                                    <form method="post" style="margin:0" onsubmit="return confirm('Ștergi acest mesaj?');">
                                        <?php wp_nonce_field( 'mx_inq_action', 'mx_inq_nonce' ); ?>
                                        <input type="hidden" name="mx_action" value="delete">
                                        <input type="hidden" name="inq_key" value="<?php echo esc_attr( $i_key ); ?>">
                                        <button type="submit" class="mx-icon-btn danger" title="Șterge">✕</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
    maxmobila_render_admin_shell_end();
}

// Submenu: Sincronizare WooCommerce
function maxmobila_render_admin_sync() {
    $wc_active   = class_exists( 'WooCommerce' );
    $sync_result = '';

    if ( $wc_active && isset( $_POST['maxmobila_sync_wc'] ) && check_admin_referer( 'maxmobila_sync_action', 'maxmobila_sync_nonce' ) ) {
        $count       = maxmobila_sync_products_to_woocommerce();
        $sync_result = '<div class="notice notice-success is-dismissible"><p>Sincronizare completă! <strong>' . intval( $count ) . '</strong> produse au fost create/actualizate în WooCommerce.</p></div>';
    }

    maxmobila_render_admin_shell_start( 'settings' );
    echo $sync_result;
    ?>
    <div class="mx-page-head">
        <div>
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-settings' ) ); ?>" class="mx-editor-back">← Înapoi la Setări</a>
            <h1>Sincronizare cu WooCommerce</h1>
        </div>
    </div>

    <div class="mx-panel" style="max-width:720px">
        <?php if ( ! $wc_active ) : ?>
            <div class="mx-panel-body">
                <p style="margin:0;color:#b91c1c">WooCommerce nu este activat. Pluginul folosește catalogul integrat până la activarea WooCommerce.</p>
            </div>
        <?php else : ?>
            <div class="mx-panel-head"><h3>Importă catalogul inițial în WooCommerce</h3></div>
            <div class="mx-panel-body">
                <p style="margin:0 0 16px;color:#4b5563">Generează sau actualizează produsele demo în WooCommerce cu categorii, dimensiuni, atribute și fotografii distincte în Media Library.</p>
                <form method="post" action="">
                    <?php wp_nonce_field( 'maxmobila_sync_action', 'maxmobila_sync_nonce' ); ?>
                    <button type="submit" name="maxmobila_sync_wc" class="mx-btn dark">Sincronizează produsele demo în WooCommerce</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
    <?php
    maxmobila_render_admin_shell_end();
}

function maxmobila_ensure_product_attachment( $img_key, $prod_name = '' ) {
    if ( empty( $img_key ) ) {
        return 0;
    }

    $map = get_option( 'maxmobila_asset_attachments', array() );
    if ( ! is_array( $map ) ) {
        $map = array();
    }

    if ( ! empty( $map[ $img_key ] ) ) {
        $aid = intval( $map[ $img_key ] );
        $post = get_post( $aid );
        $file = get_attached_file( $aid );
        if ( $post && $post->post_type === 'attachment' && $file && file_exists( $file ) ) {
            return $aid;
        }
    }

    $src = MAXMOBILA_PATH . 'assets/images/' . $img_key . '.webp';
    if ( ! file_exists( $src ) ) {
        return 0;
    }

    $upload = wp_upload_dir();
    if ( ! empty( $upload['error'] ) ) {
        return 0;
    }

    $dest_dir = trailingslashit( $upload['basedir'] ) . 'maxmobila';
    $dest_url = trailingslashit( $upload['baseurl'] ) . 'maxmobila';
    if ( ! file_exists( $dest_dir ) ) {
        wp_mkdir_p( $dest_dir );
    }

    $filename = 'maxmobila-' . sanitize_file_name( $img_key ) . '.webp';
    $dest     = trailingslashit( $dest_dir ) . $filename;
    if ( ! file_exists( $dest ) ) {
        if ( ! @copy( $src, $dest ) ) {
            return 0;
        }
    }

    $attachment = array(
        'guid'           => trailingslashit( $dest_url ) . $filename,
        'post_mime_type' => 'image/webp',
        'post_title'     => $prod_name ? sanitize_text_field( $prod_name ) : sanitize_text_field( $img_key ),
        'post_content'   => '',
        'post_status'    => 'inherit',
    );

    $attach_id = wp_insert_attachment( $attachment, $dest );
    if ( ! $attach_id || is_wp_error( $attach_id ) ) {
        return 0;
    }

    if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
        require_once ABSPATH . 'wp-admin/includes/image.php';
    }
    $attach_data = wp_generate_attachment_metadata( $attach_id, $dest );
    if ( is_array( $attach_data ) ) {
        wp_update_attachment_metadata( $attach_id, $attach_data );
    }

    $map[ $img_key ] = $attach_id;
    update_option( 'maxmobila_asset_attachments', $map );

    return $attach_id;
}

function maxmobila_sync_products_to_woocommerce() {
    if ( ! class_exists( 'WooCommerce' ) ) return 0;

    $data = maxmobila_get_default_data();
    $categories = $data['categories'];
    $products   = $data['products'];

    $cat_ids = array();
    foreach ( $categories as $c ) {
        $term = get_term_by( 'slug', $c['id'], 'product_cat' );
        if ( ! $term ) {
            $inserted = wp_insert_term( $c['name'], 'product_cat', array( 'slug' => $c['id'] ) );
            if ( ! is_wp_error( $inserted ) && isset( $inserted['term_id'] ) ) {
                $cat_ids[ $c['id'] ] = intval( $inserted['term_id'] );
            }
        } elseif ( ! is_wp_error( $term ) ) {
            $cat_ids[ $c['id'] ] = intval( $term->term_id );
        }
    }

    $state_labels = array(
        'nou'       => 'Nou',
        'resigilat' => 'Resigilat',
        'expus'     => 'Expus',
        'defecte'   => 'Mici defecte',
    );

    $count = 0;
    foreach ( $products as $idx => $p ) {
        $existing = wc_get_product_id_by_sku( $p['id'] );
        if ( $existing ) {
            $product = wc_get_product( $existing );
        } else {
            $product = new WC_Product_Simple();
            $product->set_sku( $p['id'] );
        }
        if ( ! $product ) {
            continue;
        }

        $product->set_name( $p['name'] );
        $product->set_regular_price( $p['newRON'] );
        $product->set_price( $p['priceRON'] );
        $product->set_sale_price( $p['priceRON'] );
        $product->set_manage_stock( true );
        $product->set_stock_quantity( $p['stock'] );
        $product->set_stock_status( intval( $p['stock'] ) > 0 ? 'instock' : 'outofstock' );

        if ( isset( $cat_ids[ $p['cat'] ] ) ) {
            $product->set_category_ids( array( $cat_ids[ $p['cat'] ] ) );
        }

        if ( ! $product->get_image_id() && ! empty( $p['img'] ) ) {
            $attach_id = maxmobila_ensure_product_attachment( $p['img'], $p['name'] );
            if ( $attach_id ) {
                $product->set_image_id( $attach_id );
            }
        }

        $attributes = array();
        
        $attr_stare = new WC_Product_Attribute();
        $attr_stare->set_name( 'Stare' );
        $st_label = $state_labels[ $p['state'] ] ?? ucfirst( $p['state'] );
        $attr_stare->set_options( array( $st_label ) );
        $attr_stare->set_visible( true );
        $attributes[] = $attr_stare;

        if ( ! empty( $p['material'] ) ) {
            $attr_mat = new WC_Product_Attribute();
            $attr_mat->set_name( 'Material' );
            $attr_mat->set_options( array( ucfirst( $p['material'] ) ) );
            $attr_mat->set_visible( true );
            $attributes[] = $attr_mat;
        }

        if ( ! empty( $p['color'] ) ) {
            $attr_col = new WC_Product_Attribute();
            $attr_col->set_name( 'Culoare' );
            $attr_col->set_options( array( ucfirst( $p['color'] ) ) );
            $attr_col->set_visible( true );
            $attributes[] = $attr_col;
        }

        if ( ! empty( $p['dims'] ) ) {
            $attr_dims = new WC_Product_Attribute();
            $attr_dims->set_name( 'Dimensiuni' );
            $attr_dims->set_options( array( $p['dims'] ) );
            $attr_dims->set_visible( true );
            $attributes[] = $attr_dims;
        }

        $product->set_attributes( $attributes );
        $product->save();

        $pid = $product->get_id();
        if ( ! empty( $p['img'] ) ) {
            update_post_meta( $pid, '_maxmobila_img', sanitize_text_field( $p['img'] ) );
        }
        if ( isset( $p['buyEUR'] ) ) {
            update_post_meta( $pid, '_maxmobila_buy_eur', floatval( $p['buyEUR'] ) );
        }
        update_post_meta( $pid, '_maxmobila_sort_order', intval( $idx ) );

        if ( ! empty( $p['defect'] ) ) {
            update_post_meta( $pid, '_maxmobila_defect', sanitize_text_field( $p['defect'] ) );
        }

        $count++;
    }

    update_option( 'maxmobila_wc_sync_fixed_v2', '1' );
    update_option( 'maxmobila_wc_managed', '1' );

    return $count;
}

// Submenu: Setări
function maxmobila_render_admin_settings() {
    $notice = '';

    if ( isset( $_POST['maxmobila_create_operator'] ) && check_admin_referer( 'maxmobila_operator_action', 'maxmobila_operator_nonce' ) && current_user_can( 'manage_options' ) ) {
        $op_user  = sanitize_user( trim( $_POST['op_username'] ?? '' ) );
        $op_email = sanitize_email( trim( $_POST['op_email'] ?? '' ) );
        $op_pass  = trim( $_POST['op_password'] ?? '' );

        if ( $op_user === '' || $op_email === '' || $op_pass === '' ) {
            $notice = '<div class="notice notice-error is-dismissible"><p>Completează utilizatorul, emailul și parola pentru contul de operator.</p></div>';
        } else {
            $existing_uid = username_exists( $op_user ) ?: email_exists( $op_email );
            if ( $existing_uid ) {
                wp_set_password( $op_pass, $existing_uid );
                $u_obj = new WP_User( $existing_uid );
                $u_obj->set_role( 'maxmobila_operator' );
                $notice = '<div class="notice notice-success is-dismissible"><p>Contul de operator <strong>' . esc_html( $u_obj->user_login ) . '</strong> a fost actualizat cu noua parolă și rolul simplificat.</p></div>';
            } else {
                $new_uid = wp_create_user( $op_user, $op_pass, $op_email );
                if ( is_wp_error( $new_uid ) ) {
                    $notice = '<div class="notice notice-error is-dismissible"><p>Eroare: ' . esc_html( $new_uid->get_error_message() ) . '</p></div>';
                } else {
                    $u_obj = new WP_User( $new_uid );
                    $u_obj->set_role( 'maxmobila_operator' );
                    $notice = '<div class="notice notice-success is-dismissible"><p>Contul simplificat <strong>' . esc_html( $op_user ) . '</strong> a fost creat. La autentificare, clientul va vedea direct panoul de Gestiune Stoc & Produse.</p></div>';
                }
            }
        }
    }

    if ( isset( $_POST['maxmobila_save_settings'] ) && check_admin_referer( 'maxmobila_settings_save', 'maxmobila_nonce_field' ) && current_user_can( 'maxmobila_manage_store' ) ) {
        update_option( 'maxmobila_store_name', sanitize_text_field( $_POST['store_name'] ?? 'MaxMobila' ) );
        update_option( 'maxmobila_tagline', sanitize_text_field( $_POST['tagline'] ?? '' ) );
        update_option( 'maxmobila_phone', sanitize_text_field( $_POST['phone'] ?? '' ) );
        update_option( 'maxmobila_phone_raw', sanitize_text_field( $_POST['phone_raw'] ?? '' ) );
        update_option( 'maxmobila_email', sanitize_email( $_POST['email'] ?? '' ) );
        update_option( 'maxmobila_city', sanitize_text_field( $_POST['city'] ?? '' ) );
        update_option( 'maxmobila_address', sanitize_text_field( $_POST['address'] ?? '' ) );
        update_option( 'maxmobila_warranty', intval( $_POST['warranty'] ?? 2 ) );
        if ( current_user_can( 'manage_options' ) ) {
            update_option( 'maxmobila_free_ship', intval( $_POST['free_ship'] ?? 2500 ) );
            update_option( 'maxmobila_takeover_frontpage', isset( $_POST['takeover_frontpage'] ) ? '1' : '0' );
        }
        $notice = '<div class="notice notice-success is-dismissible"><p>Setările magazinului au fost salvate.</p></div>';
    }

    if ( isset( $_POST['maxmobila_generate_pages'] ) && check_admin_referer( 'maxmobila_gen_pages_action', 'maxmobila_gen_pages_nonce' ) && current_user_can( 'manage_options' ) ) {
        $count  = maxmobila_create_default_pages( true );
        $notice = '<div class="notice notice-success is-dismissible"><p><strong>Paginile WordPress au fost configurate cu succes cu blocurile vizuale.</strong> Deschide <a href="' . esc_url( admin_url( 'edit.php?post_type=page' ) ) . '">Meniul Pagini</a> pentru editare vizuală.</p></div>';
    }

    $store_name = get_option( 'maxmobila_store_name', 'MaxMobila' );
    $tagline    = get_option( 'maxmobila_tagline', 'Outlet · mobilă din Germania' );
    $phone      = get_option( 'maxmobila_phone', '+40 700 000 000' );
    $phone_raw  = get_option( 'maxmobila_phone_raw', '+40700000000' );
    $email      = get_option( 'maxmobila_email', 'contact@maxmobila.ro' );
    $city       = get_option( 'maxmobila_city', 'Satu Mare' );
    $address    = get_option( 'maxmobila_address', 'Showroom & depozit, Satu Mare' );
    $free_ship  = get_option( 'maxmobila_free_ship', 2500 );
    $warranty   = get_option( 'maxmobila_warranty', 2 );
    $takeover   = get_option( 'maxmobila_takeover_frontpage', '1' );

    maxmobila_render_admin_shell_start( 'settings' );
    echo $notice;
    ?>
    <div class="mx-page-head">
        <div>
            <h1>Setări Magazin</h1>
            <p class="mx-page-sub">Actualizează datele de contact ale showroom-ului, garanția și contul dedicat pentru operator.</p>
        </div>
    </div>

    <!-- Card 1: Date Showroom & Contact -->
    <div class="mx-panel">
        <div class="mx-panel-head">
            <div>
                <h2>Date Showroom & Contact</h2>
                <p class="mx-panel-sub">Aceste informații apar în antet, subsol, pagina de produs și mesajele WhatsApp.</p>
            </div>
        </div>
        <div class="mx-panel-body">
            <form method="post" action="">
                <?php wp_nonce_field( 'maxmobila_settings_save', 'maxmobila_nonce_field' ); ?>
                <div class="mx-field-row">
                    <div class="mx-field">
                        <label for="store_name">Nume magazin / brand</label>
                        <input name="store_name" id="store_name" type="text" value="<?php echo esc_attr( $store_name ); ?>">
                    </div>
                    <div class="mx-field">
                        <label for="tagline">Slogan</label>
                        <input name="tagline" id="tagline" type="text" value="<?php echo esc_attr( $tagline ); ?>">
                    </div>
                </div>

                <div class="mx-field-row">
                    <div class="mx-field">
                        <label for="phone">Telefon afișat</label>
                        <input name="phone" id="phone" type="text" value="<?php echo esc_attr( $phone ); ?>">
                    </div>
                    <div class="mx-field">
                        <label for="phone_raw">Telefon WhatsApp / link tel:</label>
                        <input name="phone_raw" id="phone_raw" type="text" value="<?php echo esc_attr( $phone_raw ); ?>">
                    </div>
                </div>

                <div class="mx-field-row">
                    <div class="mx-field">
                        <label for="email">Email contact</label>
                        <input name="email" id="email" type="email" value="<?php echo esc_attr( $email ); ?>">
                    </div>
                    <div class="mx-field">
                        <label for="city">Oraș showroom / depozit</label>
                        <input name="city" id="city" type="text" value="<?php echo esc_attr( $city ); ?>">
                    </div>
                </div>

                <div class="mx-field-row">
                    <div class="mx-field">
                        <label for="address">Adresă completă showroom</label>
                        <input name="address" id="address" type="text" value="<?php echo esc_attr( $address ); ?>">
                    </div>
                    <div class="mx-field">
                        <label for="warranty">Ani garanție afișați pe site</label>
                        <input name="warranty" id="warranty" type="number" min="1" max="10" value="<?php echo esc_attr( $warranty ); ?>">
                    </div>
                </div>

                <?php if ( current_user_can( 'manage_options' ) ) : ?>
                    <div class="mx-field-row" style="margin-top:4px;padding-top:14px;border-top:1px solid #f3f4f6">
                        <div class="mx-field">
                            <label for="free_ship">Prag livrare gratuită (lei — când comanda online e activă)</label>
                            <input name="free_ship" id="free_ship" type="number" value="<?php echo esc_attr( $free_ship ); ?>">
                        </div>
                        <div class="mx-field" style="display:flex;align-items:flex-end">
                            <label class="mx-check-card" style="width:100%">
                                <input name="takeover_frontpage" type="checkbox" value="1" <?php checked( $takeover, '1' ); ?>>
                                <span>
                                    <strong>Afișează șablonul MaxMobila pe prima pagină</strong>
                                    <small>Încarcă catalogul și designul MaxMobila automat la rădăcina site-ului.</small>
                                </span>
                            </label>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="margin-top:16px;padding-top:14px;border-top:1px solid #f3f4f6;display:flex;justify-content:flex-end">
                    <button type="submit" name="maxmobila_save_settings" value="1" class="mx-btn primary">Salvează setările</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ( current_user_can( 'manage_options' ) ) :
        $operators = get_users( array( 'role' => 'maxmobila_operator' ) );
    ?>
        <!-- Card 2: Cont Operator Magazin -->
        <div class="mx-panel">
            <div class="mx-panel-head">
                <div>
                    <h2>Cont simplificat pentru client („Operator Magazin”)</h2>
                    <p class="mx-panel-sub">La autentificare la <code><?php echo esc_html( wp_login_url() ); ?></code>, clientul intră direct în <strong>Produse & Stoc</strong> fără meniurile tehnice WordPress.</p>
                </div>
            </div>
            <div class="mx-panel-body">
                <?php if ( ! empty( $operators ) ) : ?>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px">
                        <?php foreach ( $operators as $op ) : ?>
                            <span class="mx-pill instock"><?php echo esc_html( $op->user_login ); ?> · <?php echo esc_html( $op->user_email ); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="" class="mx-field-row three" style="align-items:end">
                    <?php wp_nonce_field( 'maxmobila_operator_action', 'maxmobila_operator_nonce' ); ?>
                    <div class="mx-field" style="margin:0">
                        <label for="op_username">Nume utilizator</label>
                        <input type="text" id="op_username" name="op_username" required placeholder="Ex: operator_maxmobila">
                    </div>
                    <div class="mx-field" style="margin:0">
                        <label for="op_email">Email client</label>
                        <input type="email" id="op_email" name="op_email" required placeholder="Ex: contact@maxmobila.ro">
                    </div>
                    <div class="mx-field" style="margin:0">
                        <label for="op_password">Parolă</label>
                        <input type="text" id="op_password" name="op_password" required placeholder="Alege o parolă">
                    </div>
                    <div style="grid-column:1/-1;display:flex;justify-content:flex-end;margin-top:4px">
                        <button type="submit" name="maxmobila_create_operator" value="1" class="mx-btn dark">Creează / Actualizează Cont</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card 3: Unelte tehnice (restrâns implicit) -->
        <details class="mx-details-box">
            <summary>Unelte tehnice & mentenanță (doar administrator)</summary>
            <div class="mx-panel-body" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;justify-content:space-between">
                <form method="post" action="" style="margin:0">
                    <?php wp_nonce_field( 'maxmobila_gen_pages_action', 'maxmobila_gen_pages_nonce' ); ?>
                    <button type="submit" name="maxmobila_generate_pages" value="1" class="mx-btn" onclick="return confirm('Doriți să configurați paginile MaxMobila cu șablonul vizual complet?');">Configurează paginile Gutenberg</button>
                </form>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-sync' ) ); ?>" class="mx-btn ghost">Deschide Sincronizare WooCommerce →</a>
            </div>
        </details>
    <?php endif; ?>
    <?php
    maxmobila_render_admin_shell_end();
}
