<?php
/**
 * MaxMobila — Modul Gestiune Stoc & Produse + Metabox WooCommerce + Rol Operator
 * Sincronizare 100% bidirecțională cu produsele native WooCommerce (WC_Product).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Verifică dacă ne aflăm într-o pagină din consola MaxMobila Admin.
 */
function maxmobila_is_console_screen() {
    if ( ! is_admin() ) {
        return false;
    }
    $page = sanitize_key( $_GET['page'] ?? '' );
    return $page !== '' && strpos( $page, 'maxmobila-' ) === 0;
}

add_action( 'admin_enqueue_scripts', 'maxmobila_enqueue_admin_console_assets' );
function maxmobila_enqueue_admin_console_assets() {
    if ( ! maxmobila_is_console_screen() ) {
        return;
    }
    $css_path = MAXMOBILA_PATH . 'assets/admin-console.css';
    $ver      = MAXMOBILA_VERSION . '.' . ( file_exists( $css_path ) ? filemtime( $css_path ) : time() );
    wp_enqueue_style( 'maxmobila-admin-console', MAXMOBILA_ASSETS_URL . 'admin-console.css', array(), $ver );
}

add_filter( 'admin_body_class', 'maxmobila_add_admin_console_body_class' );
function maxmobila_add_admin_console_body_class( $classes ) {
    if ( maxmobila_is_console_screen() ) {
        $classes .= ' mx-console-page';
    }
    return $classes;
}

/**
 * Calculează rapid contoarele pentru bara superioară de navigare a consolei.
 */
function maxmobila_get_admin_shell_counts( $override = array() ) {
    $res_list   = get_option( 'maxmobila_showroom_reservations', array() );
    $res_active = 0;
    if ( is_array( $res_list ) ) {
        foreach ( $res_list as $r ) {
            if ( empty( $r['status'] ) || $r['status'] !== 'done' ) {
                $res_active++;
            }
        }
    }

    $inquiries = get_option( 'maxmobila_contact_inquiries', array() );
    $inq_count = is_array( $inquiries ) ? count( $inquiries ) : 0;

    $prod_count = isset( $override['products'] ) ? intval( $override['products'] ) : null;
    if ( $prod_count === null && function_exists( 'wc_get_products' ) ) {
        $ids = wc_get_products( array(
            'status'       => 'publish',
            'stock_status' => 'instock',
            'return'       => 'ids',
            'limit'        => -1,
        ) );
        $prod_count = is_array( $ids ) ? count( $ids ) : 0;
    }

    return array(
        'products'     => intval( $prod_count ?? 0 ),
        'reservations' => isset( $override['reservations'] ) ? intval( $override['reservations'] ) : $res_active,
        'inquiries'    => isset( $override['inquiries'] ) ? intval( $override['inquiries'] ) : $inq_count,
    );
}

/**
 * Randare antet și meniu orizontal unificat pentru toate ecranele MaxMobila din Admin.
 */
function maxmobila_render_admin_shell_start( $active_nav = 'stock', $counts = array() ) {
    $cnt        = maxmobila_get_admin_shell_counts( $counts );
    $store_name = get_option( 'maxmobila_store_name', 'MaxMobila' );
    $logo_url   = MAXMOBILA_ASSETS_URL . 'images/logo-maxmobila.png';

    $nav_items = array(
        'stock' => array(
            'label' => 'Produse & Stoc',
            'url'   => admin_url( 'admin.php?page=maxmobila-stock' ),
            'count' => $cnt['products'],
            'zero'  => true,
        ),
        'categories' => array(
            'label' => 'Categorii',
            'url'   => admin_url( 'admin.php?page=maxmobila-stock&tab=categories' ),
            'count' => null,
            'zero'  => false,
        ),
        'reservations' => array(
            'label' => 'Rezervări',
            'url'   => admin_url( 'admin.php?page=maxmobila-reservations' ),
            'count' => $cnt['reservations'],
            'zero'  => false,
        ),
        'inquiries' => array(
            'label' => 'Mesaje',
            'url'   => admin_url( 'admin.php?page=maxmobila-inquiries' ),
            'count' => $cnt['inquiries'],
            'zero'  => false,
        ),
        'settings' => array(
            'label' => 'Setări',
            'url'   => admin_url( 'admin.php?page=maxmobila-settings' ),
            'count' => null,
            'zero'  => false,
        ),
    );
    ?>
    <div class="mx-console">
        <header class="mx-shell-header">
            <div class="mx-shell-bar">
                <a class="mx-brand" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock' ) ); ?>">
                    <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $store_name ); ?>">
                    <span class="mx-brand-sep"></span>
                    <span class="mx-brand-label">Panou Magazin</span>
                </a>
                <div class="mx-shell-actions">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener" class="mx-btn ghost">Vezi magazinul ↗</a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&view=new' ) ); ?>" class="mx-btn primary">+ Produs nou</a>
                </div>
            </div>
            <div class="mx-shell-nav-wrap">
                <nav class="mx-shell-nav" aria-label="Navigare panou magazin">
                    <?php foreach ( $nav_items as $key => $item ) :
                        $is_on = ( $active_nav === $key );
                    ?>
                        <a href="<?php echo esc_url( $item['url'] ); ?>" class="mx-nav-tab <?php echo $is_on ? 'on' : ''; ?>">
                            <span><?php echo esc_html( $item['label'] ); ?></span>
                            <?php if ( $item['count'] !== null && ( $item['count'] > 0 || ! empty( $item['zero'] ) ) ) : ?>
                                <span class="mx-nav-cnt"><?php echo intval( $item['count'] ); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </header>
        <div class="mx-shell-body">
    <?php
}

function maxmobila_render_admin_shell_end() {
    ?>
        </div>
    </div>
    <?php
}

/**
 * Înregistrează capabilitatea și rolul simplificat „Operator Magazin MaxMobila”.
 */
add_action( 'init', 'maxmobila_setup_operator_role_and_caps', 5 );
function maxmobila_setup_operator_role_and_caps() {
    $admin_role = get_role( 'administrator' );
    if ( $admin_role && ! $admin_role->has_cap( 'maxmobila_manage_store' ) ) {
        $admin_role->add_cap( 'maxmobila_manage_store' );
    }

    $shop_mgr = get_role( 'shop_manager' );
    if ( $shop_mgr && ! $shop_mgr->has_cap( 'maxmobila_manage_store' ) ) {
        $shop_mgr->add_cap( 'maxmobila_manage_store' );
    }

    $op_caps = array(
        'read'                      => true,
        'view_admin_dashboard'      => true,
        'upload_files'              => true,
        'maxmobila_manage_store'    => true,
        'edit_products'             => true,
        'edit_others_products'      => true,
        'edit_published_products'   => true,
        'edit_private_products'     => true,
        'publish_products'          => true,
        'read_private_products'     => true,
        'delete_products'           => true,
        'delete_others_products'    => true,
        'delete_published_products' => true,
        'manage_product_terms'      => true,
        'edit_product_terms'        => true,
        'delete_product_terms'      => true,
        'assign_product_terms'      => true,
    );

    $existing = get_role( 'maxmobila_operator' );
    if ( ! $existing ) {
        add_role( 'maxmobila_operator', 'Operator Magazin MaxMobila', $op_caps );
    } else {
        foreach ( $op_caps as $cap => $grant ) {
            if ( $grant && ! $existing->has_cap( $cap ) ) {
                $existing->add_cap( $cap );
            }
        }
    }
}

/**
 * Permite Operatorului Magazin accesul în wp-admin și bara superioară
 * (altfel WooCommerce îl blochează și îl trimite pe /contul-meu/).
 */
add_filter( 'woocommerce_prevent_admin_access', 'maxmobila_allow_operator_wc_admin_access', 99 );
function maxmobila_allow_operator_wc_admin_access( $prevent ) {
    if ( current_user_can( 'maxmobila_manage_store' ) ) {
        return false;
    }
    return $prevent;
}

add_filter( 'woocommerce_disable_admin_bar', 'maxmobila_allow_operator_wc_admin_bar', 99 );
function maxmobila_allow_operator_wc_admin_bar( $disable ) {
    if ( current_user_can( 'maxmobila_manage_store' ) ) {
        return false;
    }
    return $disable;
}

function maxmobila_is_simplified_operator() {
    if ( ! is_user_logged_in() ) {
        return false;
    }
    $user = wp_get_current_user();
    if ( ! $user || empty( $user->roles ) ) {
        return false;
    }
    return in_array( 'maxmobila_operator', (array) $user->roles, true ) && ! in_array( 'administrator', (array) $user->roles, true );
}

/**
 * Redirecționează Operatorul Magazin direct la Gestiune Stoc & Produse după autentificare
 * (atât din wp-login.php, cât și din /contul-meu/) și ascunde meniurile tehnice WordPress.
 */
add_filter( 'login_redirect', 'maxmobila_operator_login_redirect', 99, 3 );
function maxmobila_operator_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
    if ( $user && ! is_wp_error( $user ) && ! empty( $user->roles ) && in_array( 'maxmobila_operator', (array) $user->roles, true ) && ! in_array( 'administrator', (array) $user->roles, true ) ) {
        return admin_url( 'admin.php?page=maxmobila-stock' );
    }
    return $redirect_to;
}

add_filter( 'woocommerce_login_redirect', 'maxmobila_operator_wc_login_redirect', 99, 2 );
function maxmobila_operator_wc_login_redirect( $redirect, $user ) {
    if ( $user && ! is_wp_error( $user ) && ! empty( $user->roles ) && in_array( 'maxmobila_operator', (array) $user->roles, true ) && ! in_array( 'administrator', (array) $user->roles, true ) ) {
        return admin_url( 'admin.php?page=maxmobila-stock' );
    }
    return $redirect;
}

add_action( 'template_redirect', 'maxmobila_redirect_operator_from_my_account', 20 );
function maxmobila_redirect_operator_from_my_account() {
    if ( ! maxmobila_is_simplified_operator() ) {
        return;
    }
    if ( function_exists( 'is_account_page' ) && is_account_page() ) {
        if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'customer-logout' ) ) {
            return;
        }
        wp_safe_redirect( admin_url( 'admin.php?page=maxmobila-stock' ) );
        exit;
    }
}

add_action( 'admin_menu', 'maxmobila_cleanup_operator_admin_menu', 999 );
function maxmobila_cleanup_operator_admin_menu() {
    if ( ! maxmobila_is_simplified_operator() ) {
        return;
    }
    $hide = array(
        'index.php',
        'edit.php',
        'upload.php',
        'edit.php?post_type=page',
        'edit-comments.php',
        'themes.php',
        'plugins.php',
        'users.php',
        'tools.php',
        'options-general.php',
        'woocommerce',
        'wc-admin',
        'woocommerce-marketing',
    );
    foreach ( $hide as $slug ) {
        remove_menu_page( $slug );
    }
}

add_action( 'admin_init', 'maxmobila_redirect_operator_from_wp_dashboard' );
function maxmobila_redirect_operator_from_wp_dashboard() {
    global $pagenow;
    if ( maxmobila_is_simplified_operator() && $pagenow === 'index.php' && ! wp_doing_ajax() ) {
        wp_safe_redirect( admin_url( 'admin.php?page=maxmobila-stock' ) );
        exit;
    }
}

/**
 * Generează automat un cod SKU curat (MX-050, MX-051...) dacă nu este furnizat.
 */
function maxmobila_generate_next_sku() {
    $next = intval( get_option( 'maxmobila_sku_seq', 50 ) );
    if ( $next < 50 ) {
        $next = 50;
    }
    for ( $i = 0; $i < 500; $i++ ) {
        $candidate = 'MX-' . str_pad( (string) ( $next + $i ), 3, '0', STR_PAD_LEFT );
        if ( ! function_exists( 'wc_get_product_id_by_sku' ) || ! wc_get_product_id_by_sku( $candidate ) ) {
            update_option( 'maxmobila_sku_seq', $next + $i + 1 );
            return $candidate;
        }
    }
    return 'MX-' . time();
}

/**
 * Procesează uploadul multiplu de imagini din formular (cu scalare automată max 1600px pentru poze de telefon).
 */
function maxmobila_handle_uploaded_images( $file_input_name = 'prod_images', $prod_title = '' ) {
    if ( empty( $_FILES[ $file_input_name ] ) || empty( $_FILES[ $file_input_name ]['name'] ) ) {
        return array();
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $limit_filter = function() {
        return 1600;
    };
    add_filter( 'big_image_size_threshold', $limit_filter, 99 );

    $uploaded_ids = array();
    $files = $_FILES[ $file_input_name ];

    if ( is_array( $files['name'] ) ) {
        $count = count( $files['name'] );
        for ( $i = 0; $i < $count; $i++ ) {
            if ( empty( $files['name'][ $i ] ) || $files['error'][ $i ] !== UPLOAD_ERR_OK ) {
                continue;
            }
            $single_key = '_mx_single_upload_' . $i;
            $_FILES[ $single_key ] = array(
                'name'     => $files['name'][ $i ],
                'type'     => $files['type'][ $i ],
                'tmp_name' => $files['tmp_name'][ $i ],
                'error'    => $files['error'][ $i ],
                'size'     => $files['size'][ $i ],
            );
            $att_id = media_handle_upload( $single_key, 0, $prod_title ? array( 'post_title' => sanitize_text_field( $prod_title ) ) : array() );
            unset( $_FILES[ $single_key ] );
            if ( ! is_wp_error( $att_id ) && $att_id ) {
                $uploaded_ids[] = intval( $att_id );
            }
        }
    } else {
        if ( $files['error'] === UPLOAD_ERR_OK ) {
            $att_id = media_handle_upload( $file_input_name, 0, $prod_title ? array( 'post_title' => sanitize_text_field( $prod_title ) ) : array() );
            if ( ! is_wp_error( $att_id ) && $att_id ) {
                $uploaded_ids[] = intval( $att_id );
            }
        }
    }

    remove_filter( 'big_image_size_threshold', $limit_filter, 99 );
    return $uploaded_ids;
}

/**
 * Sincronizează câmpurile Outlet MaxMobila într-un obiect WC_Product + meta + atribute WooCommerce.
 */
function maxmobila_save_wc_product_outlet_fields( $product_id, $fields ) {
    if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
        return 0;
    }

    static $saving_guard = false;
    if ( $saving_guard ) {
        return $product_id;
    }
    $saving_guard = true;

    $product = $product_id ? wc_get_product( $product_id ) : new WC_Product_Simple();
    if ( ! $product ) {
        $product = new WC_Product_Simple();
    }

    if ( isset( $fields['name'] ) && trim( $fields['name'] ) !== '' ) {
        $product->set_name( sanitize_text_field( $fields['name'] ) );
    }
    $product->set_status( 'publish' );

    // SKU automat dacă lipsește
    $sku = isset( $fields['sku'] ) ? sanitize_text_field( trim( $fields['sku'] ) ) : $product->get_sku();
    if ( $sku === '' ) {
        $sku = maxmobila_generate_next_sku();
    }
    if ( $sku !== $product->get_sku() ) {
        try {
            $product->set_sku( $sku );
        } catch ( Exception $e ) {
            // Păstrează SKU existent în caz de coliziune
        }
    }

    // Prețuri (Preț Outlet obligatoriu, Preț Nou Germania opțional)
    if ( isset( $fields['price_ron'] ) ) {
        $sale_ron = max( 0, floatval( $fields['price_ron'] ) );
        $new_ron  = isset( $fields['new_ron'] ) && $fields['new_ron'] !== '' ? max( 0, floatval( $fields['new_ron'] ) ) : 0;

        if ( $new_ron > $sale_ron && $sale_ron > 0 ) {
            $product->set_regular_price( (string) round( $new_ron ) );
            $product->set_sale_price( (string) round( $sale_ron ) );
            $product->set_price( (string) round( $sale_ron ) );
        } else {
            $product->set_regular_price( (string) round( $sale_ron ) );
            $product->set_sale_price( '' );
            $product->set_price( (string) round( $sale_ron ) );
        }
    }

    // Descriere
    if ( isset( $fields['desc'] ) ) {
        $product->set_description( wp_kses_post( $fields['desc'] ) );
    }

    // Categorie (existentă sau nou creată pe loc)
    $cat_term_id = 0;
    if ( ! empty( $fields['new_cat_name'] ) ) {
        $new_cat_name = sanitize_text_field( trim( $fields['new_cat_name'] ) );
        if ( $new_cat_name !== '' ) {
            $slug = sanitize_title( $new_cat_name );
            $existing_term = get_term_by( 'slug', $slug, 'product_cat' );
            if ( $existing_term && ! is_wp_error( $existing_term ) ) {
                $cat_term_id = intval( $existing_term->term_id );
            } else {
                $ins = wp_insert_term( $new_cat_name, 'product_cat', array( 'slug' => $slug ) );
                if ( ! is_wp_error( $ins ) && isset( $ins['term_id'] ) ) {
                    $cat_term_id = intval( $ins['term_id'] );
                }
            }
        }
    } elseif ( ! empty( $fields['cat_slug'] ) ) {
        $cat_slug = sanitize_title( $fields['cat_slug'] );
        $term = get_term_by( 'slug', $cat_slug, 'product_cat' );
        if ( ! $term ) {
            $def = maxmobila_get_default_data();
            $cat_label = ucfirst( $cat_slug );
            foreach ( $def['categories'] as $dc ) {
                if ( $dc['id'] === $cat_slug ) {
                    $cat_label = $dc['name'];
                    break;
                }
            }
            $ins = wp_insert_term( $cat_label, 'product_cat', array( 'slug' => $cat_slug ) );
            if ( ! is_wp_error( $ins ) && isset( $ins['term_id'] ) ) {
                $cat_term_id = intval( $ins['term_id'] );
            }
        } elseif ( ! is_wp_error( $term ) ) {
            $cat_term_id = intval( $term->term_id );
        }
    }
    if ( $cat_term_id > 0 ) {
        $product->set_category_ids( array( $cat_term_id ) );
    }

    // Disponibilitate & Stoc (instock | reserved | sold)
    $avail = isset( $fields['availability'] ) ? sanitize_key( $fields['availability'] ) : '';
    $qty   = isset( $fields['stock'] ) ? max( 0, intval( $fields['stock'] ) ) : ( $product->get_stock_quantity() !== null ? intval( $product->get_stock_quantity() ) : 1 );

    $product->set_manage_stock( true );
    if ( $avail === 'sold' || ( $avail === '' && isset( $fields['stock'] ) && $qty <= 0 ) ) {
        $product->set_stock_quantity( 0 );
        $product->set_stock_status( 'outofstock' );
        $is_reserved = '0';
    } elseif ( $avail === 'reserved' ) {
        $product->set_stock_quantity( max( 1, $qty ) );
        $product->set_stock_status( 'instock' );
        $is_reserved = '1';
    } else {
        $product->set_stock_quantity( max( 1, $qty ) );
        $product->set_stock_status( 'instock' );
        $is_reserved = '0';
    }

    // Promovat pe prima pagină (★)
    if ( isset( $fields['featured'] ) ) {
        $product->set_featured( ! empty( $fields['featured'] ) );
    }

    // Imagini (dacă sunt transmise)
    if ( isset( $fields['image_ids'] ) && is_array( $fields['image_ids'] ) ) {
        $clean_imgs = array_values( array_unique( array_filter( array_map( 'intval', $fields['image_ids'] ) ) ) );
        if ( ! empty( $clean_imgs ) ) {
            $product->set_image_id( $clean_imgs[0] );
            $product->set_gallery_image_ids( array_slice( $clean_imgs, 1 ) );
        } else {
            $product->set_image_id( 0 );
            $product->set_gallery_image_ids( array() );
        }
    }

    // Atribute Outlet (Stare, Material, Culoare, Dimensiuni)
    $state    = maxmobila_normalize_state_slug( $fields['state'] ?? 'nou', 'nou' );
    $material = sanitize_text_field( trim( $fields['material'] ?? '' ) );
    $color    = sanitize_text_field( trim( $fields['color'] ?? '' ) );
    $dims     = sanitize_text_field( trim( $fields['dims'] ?? '' ) );
    $defect   = sanitize_text_field( trim( $fields['defect'] ?? '' ) );
    $buy_eur  = isset( $fields['buy_eur'] ) && $fields['buy_eur'] !== '' ? max( 0, floatval( $fields['buy_eur'] ) ) : '';

    $state_labels = array(
        'nou'       => 'Nou',
        'resigilat' => 'Resigilat',
        'expus'     => 'Expus',
        'defecte'   => 'Mici defecte',
    );

    $attributes = array();
    $attr_st = new WC_Product_Attribute();
    $attr_st->set_name( 'Stare' );
    $attr_st->set_options( array( $state_labels[ $state ] ?? ucfirst( $state ) ) );
    $attr_st->set_visible( true );
    $attributes[] = $attr_st;

    if ( $material !== '' ) {
        $attr_m = new WC_Product_Attribute();
        $attr_m->set_name( 'Material' );
        $attr_m->set_options( array( $material ) );
        $attr_m->set_visible( true );
        $attributes[] = $attr_m;
    }
    if ( $color !== '' ) {
        $attr_c = new WC_Product_Attribute();
        $attr_c->set_name( 'Culoare' );
        $attr_c->set_options( array( $color ) );
        $attr_c->set_visible( true );
        $attributes[] = $attr_c;
    }
    if ( $dims !== '' ) {
        $attr_d = new WC_Product_Attribute();
        $attr_d->set_name( 'Dimensiuni' );
        $attr_d->set_options( array( $dims ) );
        $attr_d->set_visible( true );
        $attributes[] = $attr_d;
    }
    $product->set_attributes( $attributes );

    $saved_id = $product->save();

    update_post_meta( $saved_id, '_maxmobila_reserved', $is_reserved );
    update_post_meta( $saved_id, '_maxmobila_state', $state );
    update_post_meta( $saved_id, '_maxmobila_material', $material );
    update_post_meta( $saved_id, '_maxmobila_color', $color );
    update_post_meta( $saved_id, '_maxmobila_dims', $dims );
    if ( $defect !== '' ) {
        update_post_meta( $saved_id, '_maxmobila_defect', $defect );
    } else {
        delete_post_meta( $saved_id, '_maxmobila_defect' );
    }
    if ( $buy_eur !== '' ) {
        update_post_meta( $saved_id, '_maxmobila_buy_eur', $buy_eur );
    }

    // Dacă a fost încărcată o poză nouă de client, ștergem cheia veche de fallback demo ca să nu apară altă poză
    if ( ! empty( $fields['clear_demo_img_key'] ) ) {
        delete_post_meta( $saved_id, '_maxmobila_img' );
    }

    update_option( 'maxmobila_wc_managed', '1' );
    $saving_guard = false;

    return $saved_id;
}

/**
 * Metabox dedicat „Detalii Outlet MaxMobila” direct în pagina Edit Product din WooCommerce.
 */
add_action( 'add_meta_boxes', 'maxmobila_register_wc_product_metabox' );
function maxmobila_register_wc_product_metabox() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }
    add_meta_box(
        'maxmobila_outlet_details',
        'Detalii Outlet MaxMobila (Sincronizat cu Magazinul)',
        'maxmobila_render_wc_product_metabox',
        'product',
        'normal',
        'high'
    );
}

function maxmobila_render_wc_product_metabox( $post ) {
    $wc_p = function_exists( 'wc_get_product' ) ? wc_get_product( $post->ID ) : null;
    if ( ! $wc_p ) {
        return;
    }

    wp_nonce_field( 'maxmobila_wc_metabox_save', 'maxmobila_wc_metabox_nonce' );

    $raw_state = get_post_meta( $post->ID, '_maxmobila_state', true ) ?: $wc_p->get_attribute( 'stare' );
    $state     = maxmobila_normalize_state_slug( $raw_state, 'nou' );
    $material  = get_post_meta( $post->ID, '_maxmobila_material', true ) ?: $wc_p->get_attribute( 'material' );
    $color     = get_post_meta( $post->ID, '_maxmobila_color', true ) ?: $wc_p->get_attribute( 'culoare' );
    $dims      = get_post_meta( $post->ID, '_maxmobila_dims', true ) ?: $wc_p->get_attribute( 'dimensiuni' );
    $defect    = get_post_meta( $post->ID, '_maxmobila_defect', true );
    $buy_eur   = get_post_meta( $post->ID, '_maxmobila_buy_eur', true );
    $reserved  = get_post_meta( $post->ID, '_maxmobila_reserved', true ) === '1';
    $featured  = $wc_p->get_featured();

    $avail = 'instock';
    if ( $reserved ) {
        $avail = 'reserved';
    } elseif ( ! $wc_p->is_in_stock() || ( $wc_p->get_stock_quantity() !== null && intval( $wc_p->get_stock_quantity() ) <= 0 ) ) {
        $avail = 'sold';
    }
    ?>
    <style>
        .mx-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 20px;padding:8px 4px}
        .mx-mb-grid .full{grid-column:1/-1}
        .mx-mb-grid label{display:block;font-weight:600;margin-bottom:4px;font-size:13px}
        .mx-mb-grid input[type="text"],.mx-mb-grid input[type="number"],.mx-mb-grid select{width:100%}
        @media(max-width:680px){.mx-mb-grid{grid-template-columns:1fr}}
    </style>
    <div class="mx-mb-grid">
        <div>
            <label for="mx_mb_avail">Status Disponibilitate pe Site</label>
            <select id="mx_mb_avail" name="mx_mb_avail">
                <option value="instock" <?php selected( $avail, 'instock' ); ?>>În stoc (Disponibil)</option>
                <option value="reserved" <?php selected( $avail, 'reserved' ); ?>>Rezervat în showroom (afișat cu eticheta REZERVAT)</option>
                <option value="sold" <?php selected( $avail, 'sold' ); ?>>Vândut — Stoc 0 (ascuns de pe site)</option>
            </select>
        </div>
        <div>
            <label for="mx_mb_state">Stare Produs (Outlet)</label>
            <select id="mx_mb_state" name="mx_mb_state">
                <option value="nou" <?php selected( $state, 'nou' ); ?>>Nou (ambalat original)</option>
                <option value="resigilat" <?php selected( $state, 'resigilat' ); ?>>Resigilat (verificat)</option>
                <option value="expus" <?php selected( $state, 'expus' ); ?>>Expus în showroom</option>
                <option value="defecte" <?php selected( $state, 'defecte' ); ?>>Mici defecte estetice</option>
            </select>
        </div>
        <div>
            <label for="mx_mb_dims">Dimensiuni (L × Î × A — opțional)</label>
            <input type="text" id="mx_mb_dims" name="mx_mb_dims" value="<?php echo esc_attr( $dims ); ?>" placeholder="Ex: 240 × 90 × 160 cm">
        </div>
        <div>
            <label for="mx_mb_material">Material (opțional)</label>
            <input type="text" id="mx_mb_material" name="mx_mb_material" value="<?php echo esc_attr( $material ); ?>" placeholder="Ex: Textil, Catifea, Lemn masiv">
        </div>
        <div>
            <label for="mx_mb_color">Culoare (opțional)</label>
            <input type="text" id="mx_mb_color" name="mx_mb_color" value="<?php echo esc_attr( $color ); ?>" placeholder="Ex: Verde oliv, Gri antracit, Stejar">
        </div>
        <div class="full">
            <label for="mx_mb_defect">Detaliu estetic / Defect vizibil (opțional, afișat transparent pe pagina produsului)</label>
            <input type="text" id="mx_mb_defect" name="mx_mb_defect" value="<?php echo esc_attr( $defect ); ?>" placeholder="Ex: Mică zgârietură de 2 cm pe laterala stângă">
        </div>
        <div class="full">
            <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="mx_mb_featured" value="1" <?php checked( $featured ); ?>>
                <span><strong>Promovat pe prima pagină</strong> (apare prioritar în Hero și Recomandate)</span>
            </label>
        </div>
    </div>
    <?php
}

add_action( 'save_post_product', 'maxmobila_save_wc_product_metabox_hook', 30, 2 );
function maxmobila_save_wc_product_metabox_hook( $post_id, $post ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! isset( $_POST['maxmobila_wc_metabox_nonce'] ) || ! wp_verify_nonce( $_POST['maxmobila_wc_metabox_nonce'], 'maxmobila_wc_metabox_save' ) ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $mb_avail = sanitize_key( $_POST['mx_mb_avail'] ?? 'instock' );
    if ( $mb_avail === 'instock' ) {
        if ( ( isset( $_POST['_stock'] ) && $_POST['_stock'] !== '' && intval( $_POST['_stock'] ) <= 0 ) || ( isset( $_POST['_stock_status'] ) && $_POST['_stock_status'] === 'outofstock' ) ) {
            $mb_avail = 'sold';
        }
    }

    $mb_fields = array(
        'availability' => $mb_avail,
        'state'        => sanitize_text_field( $_POST['mx_mb_state'] ?? 'nou' ),
        'dims'         => sanitize_text_field( $_POST['mx_mb_dims'] ?? '' ),
        'material'     => sanitize_text_field( $_POST['mx_mb_material'] ?? '' ),
        'color'        => sanitize_text_field( $_POST['mx_mb_color'] ?? '' ),
        'defect'       => sanitize_text_field( $_POST['mx_mb_defect'] ?? '' ),
        'buy_eur'      => sanitize_text_field( $_POST['mx_mb_buy_eur'] ?? '' ),
        'featured'     => ! empty( $_POST['mx_mb_featured'] ) ? 1 : 0,
    );
    if ( isset( $_POST['_stock'] ) && $_POST['_stock'] !== '' ) {
        $mb_fields['stock'] = max( 0, intval( $_POST['_stock'] ) );
    }

    maxmobila_save_wc_product_outlet_fields( $post_id, $mb_fields );
}

/**
 * Pagina principală „Gestiune Stoc & Produse” — organizată clar în Listă Stoc, Editor Produs și Categorii.
 */
function maxmobila_render_admin_stock_manager() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        maxmobila_render_admin_shell_start( 'stock' );
        echo '<div class="notice notice-error"><p>Modulul WooCommerce trebuie să fie activ pentru gestiunea dinamică a stocului și produselor.</p></div>';
        maxmobila_render_admin_shell_end();
        return;
    }

    $notice       = '';
    $force_editor = false;
    $force_list   = false;
    $post_draft   = null;

    // 1. Procesare acțiuni POST (Adăugare / Editare / Quick Actions / Categorii / Ștergere Demo)
    if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['mx_stock_nonce'] ) && wp_verify_nonce( $_POST['mx_stock_nonce'], 'mx_stock_action' ) && current_user_can( 'maxmobila_manage_store' ) ) {
        $act = sanitize_key( $_POST['mx_action'] ?? '' );

        if ( $act === 'save_product' ) {
            $edit_id = intval( $_POST['prod_id'] ?? 0 );
            $title   = sanitize_text_field( trim( $_POST['prod_name'] ?? '' ) );
            $price   = floatval( $_POST['prod_price'] ?? 0 );

            $kept_imgs = isset( $_POST['keep_imgs'] ) && is_array( $_POST['keep_imgs'] )
                ? array_values( array_filter( array_map( 'intval', $_POST['keep_imgs'] ) ) )
                : array();
            $new_imgs  = maxmobila_handle_uploaded_images( 'prod_images', $title );
            $all_imgs  = array_merge( $kept_imgs, $new_imgs );

            $primary_img = intval( $_POST['primary_img'] ?? 0 );
            if ( $primary_img && in_array( $primary_img, $all_imgs, true ) ) {
                $all_imgs = array_values( array_unique( array_merge( array( $primary_img ), $all_imgs ) ) );
            }

            if ( $title === '' || $price <= 0 ) {
                $notice       = '<div class="notice notice-error is-dismissible"><p>Completează cel puțin <strong>Numele produsului</strong> și <strong>Prețul Outlet (lei)</strong>.</p></div>';
                $force_editor = true;
                $post_draft   = array(
                    'id'       => $edit_id,
                    'name'     => $title,
                    'sku'      => sanitize_text_field( $_POST['prod_sku'] ?? '' ),
                    'cat'      => sanitize_title( $_POST['prod_cat'] ?? '' ),
                    'price'    => $price > 0 ? round( $price ) : '',
                    'new_ron'  => sanitize_text_field( $_POST['prod_new_ron'] ?? '' ),
                    'stock'    => max( 0, intval( $_POST['prod_stock'] ?? 1 ) ),
                    'avail'    => sanitize_key( $_POST['prod_avail'] ?? 'instock' ),
                    'state'    => sanitize_text_field( $_POST['prod_state'] ?? 'nou' ),
                    'dims'     => sanitize_text_field( $_POST['prod_dims'] ?? '' ),
                    'material' => sanitize_text_field( $_POST['prod_material'] ?? '' ),
                    'color'    => sanitize_text_field( $_POST['prod_color'] ?? '' ),
                    'defect'   => sanitize_text_field( $_POST['prod_defect'] ?? '' ),
                    'buy_eur'  => sanitize_text_field( $_POST['prod_buy_eur'] ?? '' ),
                    'desc'     => sanitize_textarea_field( $_POST['prod_desc'] ?? '' ),
                    'featured' => ! empty( $_POST['prod_featured'] ),
                    'imgs'     => $all_imgs,
                );
            } else {
                $fields = array(
                    'name'               => $title,
                    'sku'                => sanitize_text_field( $_POST['prod_sku'] ?? '' ),
                    'cat_slug'           => sanitize_title( $_POST['prod_cat'] ?? '' ),
                    'new_cat_name'       => sanitize_text_field( $_POST['prod_new_cat'] ?? '' ),
                    'price_ron'          => $price,
                    'new_ron'            => sanitize_text_field( $_POST['prod_new_ron'] ?? '' ),
                    'stock'              => max( 0, intval( $_POST['prod_stock'] ?? 1 ) ),
                    'availability'       => sanitize_key( $_POST['prod_avail'] ?? 'instock' ),
                    'state'              => sanitize_text_field( $_POST['prod_state'] ?? 'nou' ),
                    'dims'               => sanitize_text_field( $_POST['prod_dims'] ?? '' ),
                    'material'           => sanitize_text_field( $_POST['prod_material'] ?? '' ),
                    'color'              => sanitize_text_field( $_POST['prod_color'] ?? '' ),
                    'defect'             => sanitize_text_field( $_POST['prod_defect'] ?? '' ),
                    'buy_eur'            => sanitize_text_field( $_POST['prod_buy_eur'] ?? '' ),
                    'desc'               => wp_kses_post( $_POST['prod_desc'] ?? '' ),
                    'featured'           => ! empty( $_POST['prod_featured'] ) ? 1 : 0,
                    'clear_demo_img_key' => ! empty( $new_imgs ) ? 1 : 0,
                );
                if ( $edit_id > 0 || ! empty( $all_imgs ) ) {
                    $fields['image_ids'] = $all_imgs;
                }

                $saved_id = maxmobila_save_wc_product_outlet_fields( $edit_id, $fields );
                if ( $saved_id ) {
                    $notice            = '<div class="notice notice-success is-dismissible"><p>Produsul <strong>' . esc_html( $title ) . '</strong> a fost salvat și actualizat imediat pe site.</p></div>';
                    $_GET['edit_prod'] = null;
                    $force_list        = true;
                }
            }
        } elseif ( $act === 'quick_status' ) {
            $pid  = intval( $_POST['prod_id'] ?? 0 );
            $st   = sanitize_key( $_POST['target_status'] ?? 'instock' );
            $wc_p = wc_get_product( $pid );
            if ( $wc_p ) {
                $wc_p->set_manage_stock( true );
                if ( $st === 'sold' ) {
                    $wc_p->set_stock_quantity( 0 );
                    $wc_p->set_stock_status( 'outofstock' );
                    update_post_meta( $pid, '_maxmobila_reserved', '0' );
                } elseif ( $st === 'reserved' ) {
                    if ( intval( $wc_p->get_stock_quantity() ) <= 0 ) {
                        $wc_p->set_stock_quantity( 1 );
                    }
                    $wc_p->set_stock_status( 'instock' );
                    update_post_meta( $pid, '_maxmobila_reserved', '1' );
                } else {
                    if ( intval( $wc_p->get_stock_quantity() ) <= 0 ) {
                        $wc_p->set_stock_quantity( 1 );
                    }
                    $wc_p->set_stock_status( 'instock' );
                    update_post_meta( $pid, '_maxmobila_reserved', '0' );
                }
                $wc_p->save();
                update_option( 'maxmobila_wc_managed', '1' );
                $notice = '<div class="notice notice-success is-dismissible"><p>Statusul produsului <strong>' . esc_html( $wc_p->get_name() ) . '</strong> a fost actualizat.</p></div>';
            }
        } elseif ( $act === 'quick_stock' ) {
            $pid   = intval( $_POST['prod_id'] ?? 0 );
            $delta = intval( $_POST['delta'] ?? 0 );
            $wc_p  = wc_get_product( $pid );
            if ( $wc_p && $delta !== 0 ) {
                $cur   = $wc_p->get_stock_quantity() !== null ? intval( $wc_p->get_stock_quantity() ) : 1;
                $new_q = max( 0, $cur + $delta );
                $wc_p->set_manage_stock( true );
                $wc_p->set_stock_quantity( $new_q );
                $wc_p->set_stock_status( $new_q > 0 ? 'instock' : 'outofstock' );
                if ( $new_q <= 0 ) {
                    update_post_meta( $pid, '_maxmobila_reserved', '0' );
                }
                $wc_p->save();
                update_option( 'maxmobila_wc_managed', '1' );
            }
        } elseif ( $act === 'toggle_featured' ) {
            $pid  = intval( $_POST['prod_id'] ?? 0 );
            $wc_p = wc_get_product( $pid );
            if ( $wc_p ) {
                $wc_p->set_featured( ! $wc_p->get_featured() );
                $wc_p->save();
            }
        } elseif ( $act === 'delete_product' ) {
            $pid  = intval( $_POST['prod_id'] ?? 0 );
            $wc_p = wc_get_product( $pid );
            if ( $wc_p ) {
                $nm = $wc_p->get_name();
                $wc_p->delete( true );
                update_option( 'maxmobila_wc_managed', '1' );
                $notice = '<div class="notice notice-warning is-dismissible"><p>Produsul <strong>' . esc_html( $nm ) . '</strong> a fost șters definitiv.</p></div>';
            }
        } elseif ( $act === 'clear_demo_products' ) {
            $all_posts = get_posts( array(
                'post_type'      => 'product',
                'post_status'    => 'any',
                'posts_per_page' => -1,
                'fields'         => 'ids',
            ) );
            $deleted = 0;
            foreach ( $all_posts as $dpid ) {
                $sku = (string) get_post_meta( $dpid, '_sku', true );
                if ( preg_match( '/^m\d{2}$/i', $sku ) || get_post_meta( $dpid, '_maxmobila_img', true ) ) {
                    wp_delete_post( $dpid, true );
                    $deleted++;
                }
            }
            update_option( 'maxmobila_wc_managed', '1' );
            update_option( 'maxmobila_wc_sync_fixed_v2', '1' );
            $notice = '<div class="notice notice-success is-dismissible"><p>Au fost șterse <strong>' . intval( $deleted ) . '</strong> produse demo. Catalogul este curat și pregătit pentru marfa reală.</p></div>';
        } elseif ( $act === 'import_demo_products' ) {
            $cnt = maxmobila_sync_products_to_woocommerce();
            update_option( 'maxmobila_wc_managed', '1' );
            $notice = '<div class="notice notice-success is-dismissible"><p>Au fost sincronizate <strong>' . intval( $cnt ) . '</strong> produse în WooCommerce.</p></div>';
        } elseif ( $act === 'add_category' ) {
            $cname = sanitize_text_field( trim( $_POST['cat_name'] ?? '' ) );
            if ( $cname !== '' ) {
                $ins = wp_insert_term( $cname, 'product_cat', array( 'slug' => sanitize_title( $cname ) ) );
                if ( is_wp_error( $ins ) ) {
                    $notice = '<div class="notice notice-error is-dismissible"><p>' . esc_html( $ins->get_error_message() ) . '</p></div>';
                } else {
                    $notice = '<div class="notice notice-success is-dismissible"><p>Categoria <strong>' . esc_html( $cname ) . '</strong> a fost adăugată.</p></div>';
                }
            }
        } elseif ( $act === 'rename_category' ) {
            $tid      = intval( $_POST['term_id'] ?? 0 );
            $new_name = sanitize_text_field( trim( $_POST['cat_name'] ?? '' ) );
            if ( $tid > 0 && $new_name !== '' ) {
                $upd = wp_update_term( $tid, 'product_cat', array( 'name' => $new_name ) );
                if ( is_wp_error( $upd ) ) {
                    $notice = '<div class="notice notice-error is-dismissible"><p>' . esc_html( $upd->get_error_message() ) . '</p></div>';
                } else {
                    $notice = '<div class="notice notice-success is-dismissible"><p>Categoria a fost redenumită în <strong>' . esc_html( $new_name ) . '</strong>.</p></div>';
                }
            }
        } elseif ( $act === 'delete_category' ) {
            $tid = intval( $_POST['term_id'] ?? 0 );
            if ( $tid > 0 ) {
                wp_delete_term( $tid, 'product_cat' );
                $notice = '<div class="notice notice-warning is-dismissible"><p>Categoria a fost ștearsă.</p></div>';
            }
        }
    }

    // 2. Preluare categorii existente în WooCommerce (sau inițializare din cele implicite dacă e gol)
    $wc_terms = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
    ) );
    $cat_options = array();
    if ( ! is_wp_error( $wc_terms ) ) {
        foreach ( $wc_terms as $t ) {
            if ( $t->slug === 'uncategorized' || $t->slug === 'necategorizat' ) {
                continue;
            }
            $cat_options[] = array(
                'term_id' => $t->term_id,
                'slug'    => $t->slug,
                'name'    => html_entity_decode( wp_specialchars_decode( $t->name, ENT_QUOTES ), ENT_QUOTES, 'UTF-8' ),
                'count'   => intval( $t->count ),
            );
        }
    }
    if ( empty( $cat_options ) ) {
        $def_cats = maxmobila_get_default_data()['categories'];
        foreach ( $def_cats as $dc ) {
            $ins = wp_insert_term( $dc['name'], 'product_cat', array( 'slug' => $dc['id'] ) );
            if ( ! is_wp_error( $ins ) ) {
                $cat_options[] = array(
                    'term_id' => intval( $ins['term_id'] ),
                    'slug'    => $dc['id'],
                    'name'    => $dc['name'],
                    'count'   => 0,
                );
            }
        }
    }

    // 3. Preluare toate produsele din WooCommerce (inclusiv Vândute / Stoc 0 pentru gestiune completă)
    $product_posts = get_posts( array(
        'post_type'      => 'product',
        'post_status'    => array( 'publish', 'draft', 'private' ),
        'posts_per_page' => -1,
        'orderby'        => 'ID',
        'order'          => 'DESC',
    ) );

    $all_items         = array();
    $cnt_in            = 0;
    $cnt_res           = 0;
    $cnt_sold          = 0;
    $cnt_feat          = 0;
    $demo_count        = 0;
    $cat_active_counts = array();

    $state_labels = array(
        'nou'       => 'Nou',
        'resigilat' => 'Resigilat',
        'expus'     => 'Expus',
        'defecte'   => 'Mici defecte',
    );

    foreach ( $product_posts as $pp ) {
        $wc_p = wc_get_product( $pp->ID );
        if ( ! $wc_p ) {
            continue;
        }
        $sku       = (string) $wc_p->get_sku();
        $is_res    = get_post_meta( $pp->ID, '_maxmobila_reserved', true ) === '1';
        $qty       = $wc_p->is_in_stock() ? ( $wc_p->get_stock_quantity() !== null ? intval( $wc_p->get_stock_quantity() ) : 1 ) : 0;
        $avail_key = $is_res ? 'reserved' : ( $qty > 0 ? 'instock' : 'sold' );
        $is_feat   = (bool) $wc_p->get_featured();

        if ( $avail_key === 'reserved' ) {
            $cnt_res++;
        } elseif ( $avail_key === 'instock' ) {
            $cnt_in++;
        } else {
            $cnt_sold++;
        }
        if ( $is_feat ) {
            $cnt_feat++;
        }

        if ( preg_match( '/^m\d{2}$/i', $sku ) ) {
            $demo_count++;
        }

        $p_terms = wp_get_post_terms( $pp->ID, 'product_cat' );
        $c_name  = 'Fără categorie';
        $c_slug  = '';
        if ( ! is_wp_error( $p_terms ) && ! empty( $p_terms ) ) {
            foreach ( $p_terms as $pt ) {
                if ( $pt->slug !== 'uncategorized' && $pt->slug !== 'necategorizat' ) {
                    $c_name = html_entity_decode( wp_specialchars_decode( $pt->name, ENT_QUOTES ), ENT_QUOTES, 'UTF-8' );
                    $c_slug = $pt->slug;
                    break;
                }
            }
        }
        if ( $avail_key !== 'sold' && $c_slug !== '' ) {
            $cat_active_counts[ $c_slug ] = ( $cat_active_counts[ $c_slug ] ?? 0 ) + 1;
        }

        $img_id  = $wc_p->get_image_id();
        $img_url = $img_id ? ( wp_get_attachment_image_url( $img_id, 'thumbnail' ) ?: wp_get_attachment_url( $img_id ) ) : '';
        if ( ! $img_url ) {
            $ik = get_post_meta( $pp->ID, '_maxmobila_img', true );
            if ( $ik && file_exists( MAXMOBILA_PATH . 'assets/images/' . $ik . '.webp' ) ) {
                $img_url = MAXMOBILA_ASSETS_URL . 'images/' . $ik . '.webp';
            }
        }

        $raw_st = get_post_meta( $pp->ID, '_maxmobila_state', true ) ?: $wc_p->get_attribute( 'stare' );
        $st_key = maxmobila_normalize_state_slug( $raw_st, 'nou' );

        $reg  = floatval( $wc_p->get_regular_price() );
        $sale = floatval( $wc_p->get_price() );
        if ( ! $sale ) {
            $sale = $reg;
        }
        $disc_pct = ( $reg > $sale && $reg > 0 ) ? round( ( 1 - $sale / $reg ) * 100 ) : 0;

        $all_items[] = array(
            'id'          => $pp->ID,
            'sku'         => $sku,
            'name'        => html_entity_decode( wp_specialchars_decode( $wc_p->get_name(), ENT_QUOTES ), ENT_QUOTES, 'UTF-8' ),
            'cat_name'    => $c_name,
            'cat_slug'    => $c_slug,
            'price'       => round( $sale ),
            'new_ron'     => $reg > $sale ? round( $reg ) : 0,
            'disc'        => $disc_pct,
            'stock'       => $qty,
            'avail'       => $avail_key,
            'state'       => $st_key,
            'state_label' => $state_labels[ $st_key ] ?? ucfirst( $st_key ),
            'featured'    => $is_feat,
            'img_url'     => $img_url,
            'dims'        => get_post_meta( $pp->ID, '_maxmobila_dims', true ) ?: $wc_p->get_attribute( 'dimensiuni' ),
            'gal_count'   => count( $wc_p->get_gallery_image_ids() ) + ( $img_id ? 1 : 0 ),
        );
    }

    // Produs selectat pentru editare (dacă ?edit_prod=ID sau draft după eroare validare)
    $edit_prod_id = isset( $_GET['edit_prod'] ) ? intval( $_GET['edit_prod'] ) : 0;
    $edit_data    = $post_draft;
    if ( ! $edit_data && ! $force_list && $edit_prod_id > 0 ) {
        $ep = wc_get_product( $edit_prod_id );
        if ( $ep ) {
            $ep_terms = wp_get_post_terms( $edit_prod_id, 'product_cat' );
            $ep_cat   = '';
            if ( ! is_wp_error( $ep_terms ) ) {
                foreach ( $ep_terms as $t ) {
                    if ( $t->slug !== 'uncategorized' && $t->slug !== 'necategorizat' ) {
                        $ep_cat = $t->slug;
                        break;
                    }
                }
            }
            $ep_res = get_post_meta( $edit_prod_id, '_maxmobila_reserved', true ) === '1';
            $ep_qty = $ep->is_in_stock() ? ( $ep->get_stock_quantity() !== null ? intval( $ep->get_stock_quantity() ) : 1 ) : 0;
            $ep_reg = floatval( $ep->get_regular_price() );
            $ep_pri = floatval( $ep->get_price() ) ?: $ep_reg;

            $ep_imgs = array();
            if ( $ep->get_image_id() ) {
                $ep_imgs[] = intval( $ep->get_image_id() );
            }
            foreach ( $ep->get_gallery_image_ids() as $gid ) {
                $ep_imgs[] = intval( $gid );
            }
            $ep_imgs = array_values( array_unique( $ep_imgs ) );

            $edit_data = array(
                'id'       => $edit_prod_id,
                'name'     => html_entity_decode( wp_specialchars_decode( $ep->get_name(), ENT_QUOTES ), ENT_QUOTES, 'UTF-8' ),
                'sku'      => $ep->get_sku(),
                'cat'      => $ep_cat,
                'price'    => $ep_pri > 0 ? round( $ep_pri ) : '',
                'new_ron'  => $ep_reg > $ep_pri ? round( $ep_reg ) : '',
                'stock'    => $ep_qty,
                'avail'    => $ep_res ? 'reserved' : ( $ep_qty > 0 ? 'instock' : 'sold' ),
                'state'    => maxmobila_normalize_state_slug( get_post_meta( $edit_prod_id, '_maxmobila_state', true ) ?: $ep->get_attribute( 'stare' ), 'nou' ),
                'dims'     => get_post_meta( $edit_prod_id, '_maxmobila_dims', true ) ?: $ep->get_attribute( 'dimensiuni' ),
                'material' => get_post_meta( $edit_prod_id, '_maxmobila_material', true ) ?: $ep->get_attribute( 'material' ),
                'color'    => get_post_meta( $edit_prod_id, '_maxmobila_color', true ) ?: $ep->get_attribute( 'culoare' ),
                'defect'   => get_post_meta( $edit_prod_id, '_maxmobila_defect', true ),
                'buy_eur'  => get_post_meta( $edit_prod_id, '_maxmobila_buy_eur', true ),
                'desc'     => wp_strip_all_tags( $ep->get_description() ?: $ep->get_short_description() ),
                'featured' => $ep->get_featured(),
                'imgs'     => $ep_imgs,
            );
        }
    }

    $filter_tab = sanitize_key( $_GET['tab'] ?? 'all' );
    $cat_filter = sanitize_title( $_GET['cat'] ?? '' );
    $search_q   = sanitize_text_field( trim( $_GET['sq'] ?? $_GET['s'] ?? '' ) );
    $view_mode  = sanitize_key( $_GET['view'] ?? ( isset( $_GET['add_new'] ) ? 'new' : '' ) );

    $is_editor        = ! $force_list && ( $force_editor || $edit_data !== null || $view_mode === 'new' );
    $active_shell_nav = ( $filter_tab === 'categories' && ! $is_editor ) ? 'categories' : 'stock';

    maxmobila_render_admin_shell_start( $active_shell_nav, array( 'products' => $cnt_in + $cnt_res ) );
    echo $notice;

    if ( $is_editor ) :
        $ed_id = intval( $edit_data['id'] ?? 0 );
        ?>
        <div class="mx-editor-top">
            <div>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock' ) ); ?>" class="mx-editor-back">← Înapoi la produse</a>
                <h1><?php echo $ed_id > 0 ? 'Editează: ' . esc_html( $edit_data['name'] ?? '' ) : 'Adaugă produs nou'; ?></h1>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock' ) ); ?>" class="mx-btn ghost">Anulează</a>
                <button type="submit" form="mx-product-form" class="mx-btn primary">
                    <?php echo $ed_id > 0 ? 'Salvează modificările' : 'Publică produsul'; ?>
                </button>
            </div>
        </div>

        <form id="mx-product-form" method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock' ) ); ?>" enctype="multipart/form-data">
            <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
            <input type="hidden" name="mx_action" value="save_product">
            <input type="hidden" name="prod_id" value="<?php echo esc_attr( $ed_id ); ?>">

            <div class="mx-editor-grid">
                <div class="mx-editor-main">
                    <!-- Card 1: Informații de bază -->
                    <div class="mx-panel">
                        <div class="mx-panel-head">
                            <div>
                                <h2>Informații de bază</h2>
                                <p class="mx-panel-sub">Câmpurile marcate cu * sunt obligatorii.</p>
                            </div>
                        </div>
                        <div class="mx-panel-body">
                            <div class="mx-field">
                                <label for="prod_name">Nume produs <i>*</i></label>
                                <input type="text" id="prod_name" name="prod_name" required value="<?php echo esc_attr( $edit_data['name'] ?? '' ); ?>" placeholder="Ex: Colțar extensibil catifea verde">
                            </div>
                            <div class="mx-field">
                                <label for="prod_desc">Descriere scurtă (opțional)</label>
                                <textarea id="prod_desc" name="prod_desc" rows="3" placeholder="Ex: Canapea extensibilă cu ladă de depozitare, stare foarte bună. Dacă lași gol, se generează automat o prezentare curată."><?php echo esc_textarea( $edit_data['desc'] ?? '' ); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Fotografii -->
                    <div class="mx-panel">
                        <div class="mx-panel-head">
                            <div>
                                <h2>Fotografii produs <?php echo $ed_id > 0 ? '' : '<span style="color:#d90429">*</span>'; ?></h2>
                                <p class="mx-panel-sub">Prima poză devine imaginea principală, iar restul apar în galeria produsului.</p>
                            </div>
                        </div>
                        <div class="mx-panel-body">
                            <?php if ( ! empty( $edit_data['imgs'] ) ) : ?>
                                <div class="mx-photo-grid">
                                    <?php foreach ( $edit_data['imgs'] as $idx => $aid ) :
                                        $u = wp_get_attachment_image_url( $aid, 'medium' ) ?: wp_get_attachment_url( $aid );
                                        if ( ! $u ) continue;
                                    ?>
                                        <div class="mx-photo-card">
                                            <img src="<?php echo esc_url( $u ); ?>" alt="">
                                            <label>
                                                <input type="radio" name="primary_img" value="<?php echo intval( $aid ); ?>" <?php checked( $idx, 0 ); ?>>
                                                Copertă
                                            </label>
                                            <label>
                                                <input type="checkbox" name="keep_imgs[]" value="<?php echo intval( $aid ); ?>" checked>
                                                Păstrează
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div id="mx-new-previews" class="mx-photo-grid"></div>

                            <label class="mx-dropzone" for="prod_images">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 8px;display:block"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                                <div style="font-weight:600;font-size:13.5px;color:#111827">Încarcă fotografii de pe telefon sau PC</div>
                                <div style="font-size:12px;color:#6b7280;margin-top:3px">Selectează una sau mai multe poze odată (redimensionare automată la 1600px).</div>
                                <input type="file" id="prod_images" name="prod_images[]" accept="image/*" multiple style="margin-top:12px">
                                <div id="mx-sel-files" style="margin-top:6px;font-weight:600;color:#027a48;font-size:12.5px"></div>
                            </label>
                        </div>
                    </div>

                    <!-- Card 3: Detalii Outlet -->
                    <div class="mx-panel">
                        <div class="mx-panel-head">
                            <div>
                                <h2>Specificații & Stare (opțional)</h2>
                                <p class="mx-panel-sub">Câmpurile completate apar direct în fișa tehnică și în filtrele de pe site.</p>
                            </div>
                        </div>
                        <div class="mx-panel-body">
                            <div class="mx-field-row">
                                <div class="mx-field">
                                    <label for="prod_state">Stare produs</label>
                                    <select id="prod_state" name="prod_state">
                                        <option value="nou" <?php selected( $edit_data['state'] ?? 'nou', 'nou' ); ?>>Nou (ambalat)</option>
                                        <option value="resigilat" <?php selected( $edit_data['state'] ?? '', 'resigilat' ); ?>>Resigilat</option>
                                        <option value="expus" <?php selected( $edit_data['state'] ?? '', 'expus' ); ?>>Expus în showroom</option>
                                        <option value="defecte" <?php selected( $edit_data['state'] ?? '', 'defecte' ); ?>>Mici defecte</option>
                                    </select>
                                </div>
                                <div class="mx-field">
                                    <label for="prod_dims">Dimensiuni</label>
                                    <input type="text" id="prod_dims" name="prod_dims" value="<?php echo esc_attr( $edit_data['dims'] ?? '' ); ?>" placeholder="Ex: 230 × 95 × 85 cm">
                                </div>
                            </div>
                            <div class="mx-field-row">
                                <div class="mx-field">
                                    <label for="prod_material">Material</label>
                                    <input type="text" id="prod_material" name="prod_material" list="mx-mat-list" value="<?php echo esc_attr( $edit_data['material'] ?? '' ); ?>" placeholder="Ex: Textil, Catifea, Lemn">
                                    <datalist id="mx-mat-list">
                                        <option value="Textil"><option value="Catifea"><option value="Piele"><option value="Lemn masiv"><option value="PAL"><option value="Stejar"><option value="Metal"><option value="Ceramică">
                                    </datalist>
                                </div>
                                <div class="mx-field">
                                    <label for="prod_color">Culoare</label>
                                    <input type="text" id="prod_color" name="prod_color" list="mx-col-list" value="<?php echo esc_attr( $edit_data['color'] ?? '' ); ?>" placeholder="Ex: Gri antracit, Bej, Verde oliv">
                                    <datalist id="mx-col-list">
                                        <option value="Alb"><option value="Bej"><option value="Crem"><option value="Gri"><option value="Antracit"><option value="Negru"><option value="Stejar"><option value="Nuc"><option value="Verde oliv"><option value="Albastru">
                                    </datalist>
                                </div>
                            </div>
                            <div class="mx-field">
                                <label for="prod_defect">Detaliu estetic / defect (afișat transparent pe pagină)</label>
                                <input type="text" id="prod_defect" name="prod_defect" value="<?php echo esc_attr( $edit_data['defect'] ?? '' ); ?>" placeholder="Ex: Mică zgârietură pe laterala din spate">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mx-editor-side">
                    <!-- Side 1: Status & Stoc -->
                    <div class="mx-panel">
                        <div class="mx-panel-head"><h3>Status & Vizibilitate</h3></div>
                        <div class="mx-panel-body">
                            <div class="mx-field-row">
                                <div class="mx-field">
                                    <label for="prod_avail">Disponibilitate</label>
                                    <select id="prod_avail" name="prod_avail">
                                        <option value="instock" <?php selected( $edit_data['avail'] ?? 'instock', 'instock' ); ?>>În stoc</option>
                                        <option value="reserved" <?php selected( $edit_data['avail'] ?? '', 'reserved' ); ?>>Rezervat</option>
                                        <option value="sold" <?php selected( $edit_data['avail'] ?? '', 'sold' ); ?>>Vândut (ascuns)</option>
                                    </select>
                                </div>
                                <div class="mx-field">
                                    <label for="prod_stock">Cantitate (buc.)</label>
                                    <input type="number" id="prod_stock" name="prod_stock" min="0" max="999" value="<?php echo esc_attr( $edit_data['stock'] ?? 1 ); ?>">
                                </div>
                            </div>

                            <label class="mx-check-card">
                                <input type="checkbox" name="prod_featured" value="1" <?php checked( ! empty( $edit_data['featured'] ) ); ?>>
                                <span>
                                    <strong>Promovat pe prima pagină</strong>
                                    <small>Apare prioritar în Hero și secțiunea principală de pe Home.</small>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Side 2: Prețuri -->
                    <div class="mx-panel">
                        <div class="mx-panel-head"><h3>Prețuri</h3></div>
                        <div class="mx-panel-body">
                            <div class="mx-field">
                                <label for="prod_price">Preț Outlet MaxMobila (lei) <i>*</i></label>
                                <input type="number" id="prod_price" name="prod_price" required min="1" step="1" value="<?php echo esc_attr( $edit_data['price'] ?? '' ); ?>" placeholder="Ex: 1890">
                            </div>
                            <div class="mx-field">
                                <label for="prod_new_ron">Preț nou Germania (lei — opțional)</label>
                                <input type="number" id="prod_new_ron" name="prod_new_ron" min="0" step="1" value="<?php echo esc_attr( $edit_data['new_ron'] ?? '' ); ?>" placeholder="Lasă gol dacă nu are reducere">
                                <div id="mx-disc-preview" class="mx-disc-preview"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Side 3: Organizare -->
                    <div class="mx-panel">
                        <div class="mx-panel-head"><h3>Organizare</h3></div>
                        <div class="mx-panel-body">
                            <div class="mx-field">
                                <label for="prod_cat">Categorie <i>*</i></label>
                                <select id="prod_cat" name="prod_cat" onchange="var w=document.getElementById('mx-new-cat-wrap');w.style.display=(this.value==='__new__'?'block':'none');if(this.value==='__new__'){var i=w.querySelector('input');if(i)i.focus();}">
                                    <?php foreach ( $cat_options as $co ) : ?>
                                        <option value="<?php echo esc_attr( $co['slug'] ); ?>" <?php selected( $edit_data['cat'] ?? '', $co['slug'] ); ?>>
                                            <?php echo esc_html( $co['name'] ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="__new__">+ Creează o categorie nouă…</option>
                                </select>
                                <div id="mx-new-cat-wrap" style="display:none;margin-top:8px">
                                    <input type="text" name="prod_new_cat" placeholder="Numele categoriei noi (ex: Saltele)">
                                </div>
                            </div>
                            <div class="mx-field">
                                <label for="prod_sku">Cod produs (SKU)</label>
                                <input type="text" id="prod_sku" name="prod_sku" value="<?php echo esc_attr( $edit_data['sku'] ?? '' ); ?>" placeholder="Se generează automat (ex: MX-050)">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mx-sticky-bar">
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock' ) ); ?>" class="mx-btn ghost">Anulează</a>
                <button type="submit" class="mx-btn primary">
                    <?php echo $ed_id > 0 ? 'Salvează modificările' : 'Publică produsul'; ?>
                </button>
            </div>
        </form>

        <script>
        (function(){
            var fileInp = document.getElementById('prod_images');
            var prevBox = document.getElementById('mx-new-previews');
            var cntLbl  = document.getElementById('mx-sel-files');
            if (fileInp && prevBox) {
                fileInp.addEventListener('change', function() {
                    prevBox.innerHTML = '';
                    var files = Array.prototype.slice.call(fileInp.files || []);
                    if (cntLbl) {
                        cntLbl.textContent = files.length ? (files.length === 1 ? '1 fotografie nouă selectată' : files.length + ' fotografii noi selectate') : '';
                    }
                    files.slice(0, 8).forEach(function(f, idx) {
                        var url = (window.URL || window.webkitURL).createObjectURL(f);
                        var card = document.createElement('div');
                        card.className = 'mx-photo-card';
                        var im = document.createElement('img');
                        im.src = url;
                        im.alt = f.name || '';
                        var tag = document.createElement('span');
                        tag.className = 'mx-cover-badge';
                        tag.textContent = idx === 0 && !document.querySelector('input[name="keep_imgs[]"]') ? 'Nouă (copertă)' : 'Nouă';
                        card.appendChild(im);
                        card.appendChild(tag);
                        prevBox.appendChild(card);
                    });
                });
            }

            var pOut = document.getElementById('prod_price');
            var pNew = document.getElementById('prod_new_ron');
            var discEl = document.getElementById('mx-disc-preview');
            function updateDisc() {
                if (!pOut || !pNew || !discEl) return;
                var o = parseFloat(pOut.value) || 0;
                var n = parseFloat(pNew.value) || 0;
                if (n > o && o > 0) {
                    var pct = Math.round((1 - o / n) * 100);
                    var sav = Math.round(n - o).toLocaleString('ro-RO');
                    discEl.textContent = 'Reducere afișată: −' + pct + '% (clientul economisește ' + sav + ' lei)';
                    discEl.style.display = 'block';
                } else {
                    discEl.style.display = 'none';
                }
            }
            if (pOut && pNew) {
                pOut.addEventListener('input', updateDisc);
                pNew.addEventListener('input', updateDisc);
                updateDisc();
            }
        })();
        </script>
        <?php
    elseif ( $filter_tab === 'categories' ) :
        ?>
        <div class="mx-page-head">
            <div>
                <h1>Categorii magazin</h1>
                <p class="mx-page-sub">Pe site apar automat doar categoriile care au cel puțin un produs disponibil sau rezervat.</p>
            </div>
        </div>

        <div class="mx-cat-grid">
            <div class="mx-panel">
                <div class="mx-panel-head"><h3>Adaugă categorie nouă</h3></div>
                <div class="mx-panel-body">
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=categories' ) ); ?>">
                        <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                        <input type="hidden" name="mx_action" value="add_category">
                        <div class="mx-field">
                            <label for="new_cat_name">Nume categorie <i>*</i></label>
                            <input type="text" id="new_cat_name" name="cat_name" required placeholder="Ex: Saltele, Biblioteci">
                        </div>
                        <button type="submit" class="mx-btn dark" style="width:100%">Adaugă categoria</button>
                    </form>
                </div>
            </div>

            <div class="mx-panel">
                <div class="mx-panel-head">
                    <h3>Categorii existente (<?php echo count( $cat_options ); ?>)</h3>
                </div>
                <table class="mx-table">
                    <thead>
                        <tr>
                            <th>Nume categorie</th>
                            <th>Pe site</th>
                            <th>Total</th>
                            <th style="text-align:right">Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $cat_options as $co ) :
                            $act_cnt = $cat_active_counts[ $co['slug'] ] ?? 0;
                        ?>
                            <tr>
                                <td>
                                    <form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=categories' ) ); ?>" style="display:flex;gap:6px;align-items:center;margin:0">
                                        <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                        <input type="hidden" name="mx_action" value="rename_category">
                                        <input type="hidden" name="term_id" value="<?php echo intval( $co['term_id'] ); ?>">
                                        <input type="text" name="cat_name" value="<?php echo esc_attr( $co['name'] ); ?>" class="mx-input" style="height:30px;max-width:240px;font-weight:600">
                                        <button type="submit" class="mx-btn sm">Salvează</button>
                                    </form>
                                </td>
                                <td>
                                    <?php if ( $act_cnt > 0 ) : ?>
                                        <span class="mx-pill instock"><?php echo intval( $act_cnt ); ?> active</span>
                                    <?php else : ?>
                                        <span class="mx-pill sold">Ascunsă</span>
                                    <?php endif; ?>
                                </td>
                                <td style="color:#6b7280;font-variant-numeric:tabular-nums"><?php echo intval( $co['count'] ); ?></td>
                                <td>
                                    <div class="mx-row-acts">
                                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&cat=' . urlencode( $co['slug'] ) ) ); ?>" class="mx-btn sm">Vezi produsele</a>
                                        <?php if ( $co['count'] === 0 ) : ?>
                                            <form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=categories' ) ); ?>" style="margin:0" onsubmit="return confirm('Ștergi categoria goală „<?php echo esc_js( $co['name'] ); ?>”?');">
                                                <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                                <input type="hidden" name="mx_action" value="delete_category">
                                                <input type="hidden" name="term_id" value="<?php echo intval( $co['term_id'] ); ?>">
                                                <button type="submit" class="mx-btn sm danger-outline">Șterge</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    else :
        $visible_items = array_filter( $all_items, function( $it ) use ( $filter_tab, $cat_filter, $search_q ) {
            if ( $filter_tab === 'instock' && $it['avail'] !== 'instock' ) return false;
            if ( $filter_tab === 'reserved' && $it['avail'] !== 'reserved' ) return false;
            if ( $filter_tab === 'sold' && $it['avail'] !== 'sold' ) return false;
            if ( $filter_tab === 'featured' && ! $it['featured'] ) return false;
            if ( $cat_filter !== '' && $it['cat_slug'] !== $cat_filter ) return false;
            if ( $search_q !== '' ) {
                $hay = mb_strtolower( $it['name'] . ' ' . $it['sku'] . ' ' . $it['cat_name'] );
                if ( mb_strpos( $hay, mb_strtolower( $search_q ) ) === false ) return false;
            }
            return true;
        } );
        $has_filters = ( $search_q !== '' || $cat_filter !== '' );
        ?>
        <div class="mx-page-head">
            <div>
                <h1>Produse & Stoc</h1>
                <p class="mx-page-sub">Actualizează statusul, cantitatea și promovarea pe prima pagină cu un singur click.</p>
            </div>
            <?php if ( empty( $all_items ) && get_option( 'maxmobila_wc_managed' ) !== '1' ) : ?>
                <form method="post" style="margin:0">
                    <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                    <input type="hidden" name="mx_action" value="import_demo_products">
                    <button type="submit" class="mx-btn">Importă cele 49 produse demo</button>
                </form>
            <?php elseif ( $demo_count > 0 ) : ?>
                <form method="post" style="margin:0" onsubmit="return confirm('Sigur vrei să ștergi definitiv cele <?php echo intval( $demo_count ); ?> produse demo inițiale (m00–m48)? Produsele adăugate de tine NU vor fi atinse.');">
                    <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                    <input type="hidden" name="mx_action" value="clear_demo_products">
                    <button type="submit" class="mx-btn danger-outline">Șterge produsele demo (<?php echo intval( $demo_count ); ?>)</button>
                </form>
            <?php endif; ?>
        </div>

        <!-- KPI Strip -->
        <div class="mx-kpi-grid">
            <a class="mx-kpi <?php echo $filter_tab === 'all' ? 'on' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=all' ) ); ?>">
                <span class="mx-kpi-lbl">Total catalog</span>
                <b class="mx-kpi-val"><?php echo count( $all_items ); ?></b>
            </a>
            <a class="mx-kpi <?php echo $filter_tab === 'instock' ? 'on' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=instock' ) ); ?>">
                <span class="mx-kpi-lbl"><span class="mx-dot instock"></span>În stoc pe site</span>
                <b class="mx-kpi-val"><?php echo $cnt_in; ?></b>
            </a>
            <a class="mx-kpi <?php echo $filter_tab === 'reserved' ? 'on' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=reserved' ) ); ?>">
                <span class="mx-kpi-lbl"><span class="mx-dot reserved"></span>Rezervate în showroom</span>
                <b class="mx-kpi-val"><?php echo $cnt_res; ?></b>
            </a>
            <a class="mx-kpi <?php echo $filter_tab === 'sold' ? 'on' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=sold' ) ); ?>">
                <span class="mx-kpi-lbl"><span class="mx-dot sold"></span>Vândute (arhivă)</span>
                <b class="mx-kpi-val"><?php echo $cnt_sold; ?></b>
            </a>
        </div>

        <!-- Inventory Panel -->
        <div class="mx-panel">
            <div class="mx-panel-toolbar">
                <div class="mx-seg-tabs" role="tablist" aria-label="Filtrare după status">
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=all' . ( $cat_filter ? '&cat=' . urlencode( $cat_filter ) : '' ) ) ); ?>" class="mx-seg-tab <?php echo $filter_tab === 'all' ? 'on' : ''; ?>">Toate <span><?php echo count( $all_items ); ?></span></a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=instock' . ( $cat_filter ? '&cat=' . urlencode( $cat_filter ) : '' ) ) ); ?>" class="mx-seg-tab <?php echo $filter_tab === 'instock' ? 'on' : ''; ?>">În stoc <span><?php echo $cnt_in; ?></span></a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=reserved' . ( $cat_filter ? '&cat=' . urlencode( $cat_filter ) : '' ) ) ); ?>" class="mx-seg-tab <?php echo $filter_tab === 'reserved' ? 'on' : ''; ?>">Rezervate <span><?php echo $cnt_res; ?></span></a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=sold' . ( $cat_filter ? '&cat=' . urlencode( $cat_filter ) : '' ) ) ); ?>" class="mx-seg-tab <?php echo $filter_tab === 'sold' ? 'on' : ''; ?>">Vândute <span><?php echo $cnt_sold; ?></span></a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=featured' ) ); ?>" class="mx-seg-tab <?php echo $filter_tab === 'featured' ? 'on' : ''; ?>">Promovate <span><?php echo $cnt_feat; ?></span></a>
                </div>

                <form method="get" action="" class="mx-filter-row">
                    <input type="hidden" name="page" value="maxmobila-stock">
                    <input type="hidden" name="tab" value="<?php echo esc_attr( $filter_tab ); ?>">
                    <select name="cat" class="mx-select" onchange="this.form.submit()" aria-label="Filtrează după categorie">
                        <option value="">Toate categoriile</option>
                        <?php foreach ( $cat_options as $co ) : ?>
                            <option value="<?php echo esc_attr( $co['slug'] ); ?>" <?php selected( $cat_filter, $co['slug'] ); ?>>
                                <?php echo esc_html( $co['name'] ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="search" name="sq" value="<?php echo esc_attr( $search_q ); ?>" placeholder="Caută nume sau cod SKU…" class="mx-input mx-search-inp">
                    <button type="submit" class="mx-btn">Filtrează</button>
                    <?php if ( $has_filters ) : ?>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=' . $filter_tab ) ); ?>" class="mx-icon-btn" title="Resetează filtrele">✕</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if ( empty( $visible_items ) ) : ?>
                <div class="mx-empty">
                    <h3>Niciun produs găsit</h3>
                    <p><?php echo $has_filters ? 'Încearcă alt termen de căutare sau resetează filtrele.' : 'Adaugă primul produs din butonul de mai sus.'; ?></p>
                    <?php if ( $has_filters ) : ?>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock' ) ); ?>" class="mx-btn">Arată toate produsele</a>
                    <?php else : ?>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&view=new' ) ); ?>" class="mx-btn primary">+ Adaugă primul produs</a>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <table class="mx-table">
                    <thead>
                        <tr>
                            <th style="width:40px" title="Promovat pe prima pagină">★</th>
                            <th>Produs</th>
                            <th>Preț</th>
                            <th>Stoc</th>
                            <th>Status</th>
                            <th style="text-align:right">Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $visible_items as $it ) :
                            $edit_url = admin_url( 'admin.php?page=maxmobila-stock&edit_prod=' . intval( $it['id'] ) );
                            $view_url = home_url( '/#/produs/' . urlencode( strtolower( $it['sku'] ?: (string) $it['id'] ) ) );
                        ?>
                            <tr>
                                <td>
                                    <form method="post" style="margin:0">
                                        <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                        <input type="hidden" name="mx_action" value="toggle_featured">
                                        <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                        <button type="submit" class="mx-star <?php echo $it['featured'] ? 'on' : ''; ?>" title="Promovează / scoate de pe prima pagină">★</button>
                                    </form>
                                </td>
                                <td>
                                    <div class="mx-prod-cell">
                                        <?php if ( $it['img_url'] ) : ?>
                                            <a href="<?php echo esc_url( $edit_url ); ?>"><img src="<?php echo esc_url( $it['img_url'] ); ?>" class="mx-prod-thumb" alt=""></a>
                                        <?php else : ?>
                                            <span class="mx-prod-thumb mx-prod-thumb-empty">Fără</span>
                                        <?php endif; ?>
                                        <div>
                                            <a href="<?php echo esc_url( $edit_url ); ?>" class="mx-prod-link"><?php echo esc_html( $it['name'] ); ?></a>
                                            <div class="mx-prod-sub">
                                                <?php echo esc_html( $it['cat_name'] ); ?>
                                                <?php if ( $it['sku'] ) : ?> · <code><?php echo esc_html( $it['sku'] ); ?></code><?php endif; ?>
                                                · <?php echo esc_html( $it['state_label'] ); ?>
                                                <?php if ( $it['gal_count'] > 1 ) : ?> · <?php echo intval( $it['gal_count'] ); ?> fotografii<?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="mx-price-main"><?php echo number_format( $it['price'], 0, ',', '.' ); ?> lei</div>
                                    <?php if ( $it['new_ron'] > $it['price'] ) : ?>
                                        <div class="mx-price-was">
                                            <s><?php echo number_format( $it['new_ron'], 0, ',', '.' ); ?> lei</s>
                                            <?php if ( $it['disc'] > 0 ) : ?><span class="mx-disc-tag">−<?php echo intval( $it['disc'] ); ?>%</span><?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="mx-stepper">
                                        <form method="post">
                                            <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                            <input type="hidden" name="mx_action" value="quick_stock">
                                            <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                            <input type="hidden" name="delta" value="-1">
                                            <button type="submit" title="Scade 1 bucată">−</button>
                                        </form>
                                        <span class="mx-stepper-qty"><?php echo intval( $it['stock'] ); ?></span>
                                        <form method="post">
                                            <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                            <input type="hidden" name="mx_action" value="quick_stock">
                                            <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                            <input type="hidden" name="delta" value="1">
                                            <button type="submit" title="Adaugă 1 bucată">+</button>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    <form method="post" style="margin:0">
                                        <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                        <input type="hidden" name="mx_action" value="quick_status">
                                        <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                        <select name="target_status" class="mx-select mx-status-sel <?php echo esc_attr( $it['avail'] ); ?>" onchange="this.form.submit()" aria-label="Schimbă status">
                                            <option value="instock" <?php selected( $it['avail'], 'instock' ); ?>>În stoc</option>
                                            <option value="reserved" <?php selected( $it['avail'], 'reserved' ); ?>>Rezervat</option>
                                            <option value="sold" <?php selected( $it['avail'], 'sold' ); ?>>Vândut</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <div class="mx-row-acts">
                                        <a class="mx-btn sm" href="<?php echo esc_url( $edit_url ); ?>">Editează</a>
                                        <a class="mx-icon-btn" href="<?php echo esc_url( $view_url ); ?>" target="_blank" rel="noopener" title="Vezi pe site">↗</a>
                                        <form method="post" style="margin:0" onsubmit="return confirm('Ștergi definitiv produsul „<?php echo esc_js( $it['name'] ); ?>”?');">
                                            <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                            <input type="hidden" name="mx_action" value="delete_product">
                                            <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                            <button type="submit" class="mx-icon-btn danger" title="Șterge definitiv">✕</button>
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
    endif;

    maxmobila_render_admin_shell_end();
}
