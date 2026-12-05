<?php
/**
 * MaxMobila — Modul Gestiune Stoc & Produse + Metabox WooCommerce + Rol Operator
 * Sincronizare 100% bidirecțională cu produsele native WooCommerce (WC_Product).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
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
        <div>
            <label for="mx_mb_buy_eur">Preț Achiziție Intern (EUR — doar pt raport profit)</label>
            <input type="number" step="0.01" min="0" id="mx_mb_buy_eur" name="mx_mb_buy_eur" value="<?php echo esc_attr( $buy_eur ); ?>" placeholder="Ex: 95">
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
 * Pagina principală „Gestiune Stoc & Produse” — optimizată pentru Desktop și Telefon din depozit.
 */
function maxmobila_render_admin_stock_manager() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        echo '<div class="wrap"><h1>Gestiune Stoc & Produse</h1><div class="notice notice-error"><p>Modulul WooCommerce trebuie să fie activ pentru gestiunea dinamică a stocului și produselor.</p></div></div>';
        return;
    }

    // Dacă încă nu au fost importate produsele în WC și nu s-a golit demo-ul, oferim 1-click import sau start de la zero
    $notice = '';

    // 1. Procesare acțiuni POST (Adăugare / Editare / Quick Actions / Categorii / Ștergere Demo)
    if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['mx_stock_nonce'] ) && wp_verify_nonce( $_POST['mx_stock_nonce'], 'mx_stock_action' ) && current_user_can( 'maxmobila_manage_store' ) ) {
        $act = sanitize_key( $_POST['mx_action'] ?? '' );

        if ( $act === 'save_product' ) {
            $edit_id = intval( $_POST['prod_id'] ?? 0 );
            $title   = sanitize_text_field( trim( $_POST['prod_name'] ?? '' ) );
            $price   = floatval( $_POST['prod_price'] ?? 0 );

            if ( $title === '' || $price <= 0 ) {
                $notice = '<div class="notice notice-error is-dismissible"><p>Completează cel puțin <strong>Numele produsului</strong> și <strong>Prețul Outlet (lei)</strong>.</p></div>';
            } else {
                // Păstrează imaginile existente bifate + adaugă imaginile nou încărcate
                $kept_imgs = isset( $_POST['keep_imgs'] ) && is_array( $_POST['keep_imgs'] )
                    ? array_values( array_filter( array_map( 'intval', $_POST['keep_imgs'] ) ) )
                    : array();
                $new_imgs  = maxmobila_handle_uploaded_images( 'prod_images', $title );
                $all_imgs  = array_merge( $kept_imgs, $new_imgs );

                // Dacă s-a cerut promovarea unei imagini ca principală
                $primary_img = intval( $_POST['primary_img'] ?? 0 );
                if ( $primary_img && in_array( $primary_img, $all_imgs, true ) ) {
                    $all_imgs = array_values( array_unique( array_merge( array( $primary_img ), $all_imgs ) ) );
                }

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
                    $notice = '<div class="notice notice-success is-dismissible"><p>Produsul <strong>' . esc_html( $title ) . '</strong> a fost salvat și actualizat imediat pe site.</p></div>';
                    $_GET['edit_prod'] = null;
                }
            }
        } elseif ( $act === 'quick_status' ) {
            $pid = intval( $_POST['prod_id'] ?? 0 );
            $st  = sanitize_key( $_POST['target_status'] ?? 'instock' );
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
                $cur = $wc_p->get_stock_quantity() !== null ? intval( $wc_p->get_stock_quantity() ) : 1;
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
            $notice = '<div class="notice notice-success is-dismissible"><p>Au fost șterse <strong>' . intval( $deleted ) . '</strong> produse demo. Catalogul este curat și pregătit pentru marfa reală!</p></div>';
        } elseif ( $act === 'import_demo_products' ) {
            $cnt = maxmobila_sync_products_to_woocommerce();
            update_option( 'maxmobila_wc_managed', '1' );
            $notice = '<div class="notice notice-success is-dismissible"><p>Au fost sincronizate <strong>' . intval( $cnt ) . '</strong> produse în WooCommerce.</p></div>';
        } elseif ( $act === 'add_category' ) {
            $cname = sanitize_text_field( trim( $_POST['cat_name'] ?? '' ) );
            if ( $cname !== '' ) {
                $ins = wp_insert_term( $cname, 'product_cat', array( 'slug' => sanitize_title( $cname ) ) );
                if ( ! is_wp_error( $ins ) ) {
                    $notice = '<div class="notice notice-success is-dismissible"><p>Categoria <strong>' . esc_html( $cname ) . '</strong> a fost adăugată.</p></div>';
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

    $all_items  = array();
    $cnt_in     = 0;
    $cnt_res    = 0;
    $cnt_sold   = 0;
    $demo_count = 0;

    foreach ( $product_posts as $pp ) {
        $wc_p = wc_get_product( $pp->ID );
        if ( ! $wc_p ) {
            continue;
        }
        $sku       = (string) $wc_p->get_sku();
        $is_res    = get_post_meta( $pp->ID, '_maxmobila_reserved', true ) === '1';
        $qty       = $wc_p->is_in_stock() ? ( $wc_p->get_stock_quantity() !== null ? intval( $wc_p->get_stock_quantity() ) : 1 ) : 0;
        $avail_key = $is_res ? 'reserved' : ( $qty > 0 ? 'instock' : 'sold' );

        if ( $avail_key === 'reserved' ) {
            $cnt_res++;
        } elseif ( $avail_key === 'instock' ) {
            $cnt_in++;
        } else {
            $cnt_sold++;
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

        $all_items[] = array(
            'id'        => $pp->ID,
            'sku'       => $sku,
            'name'      => html_entity_decode( wp_specialchars_decode( $wc_p->get_name(), ENT_QUOTES ), ENT_QUOTES, 'UTF-8' ),
            'cat_name'  => $c_name,
            'cat_slug'  => $c_slug,
            'price'     => round( $sale ),
            'new_ron'   => $reg > $sale ? round( $reg ) : 0,
            'stock'     => $qty,
            'avail'     => $avail_key,
            'state'     => $st_key,
            'featured'  => (bool) $wc_p->get_featured(),
            'img_url'   => $img_url,
            'dims'      => get_post_meta( $pp->ID, '_maxmobila_dims', true ) ?: $wc_p->get_attribute( 'dimensiuni' ),
            'gal_count' => count( $wc_p->get_gallery_image_ids() ) + ( $img_id ? 1 : 0 ),
        );
    }

    // Produs selectat pentru editare (dacă ?edit_prod=ID)
    $edit_prod_id = isset( $_GET['edit_prod'] ) ? intval( $_GET['edit_prod'] ) : 0;
    $edit_data    = null;
    if ( $edit_prod_id > 0 ) {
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
    $search_q   = sanitize_text_field( trim( $_GET['sq'] ?? $_GET['s'] ?? '' ) );
    $visible_items = array_filter( $all_items, function( $it ) use ( $filter_tab, $search_q ) {
        if ( $filter_tab === 'instock' && $it['avail'] !== 'instock' ) return false;
        if ( $filter_tab === 'reserved' && $it['avail'] !== 'reserved' ) return false;
        if ( $filter_tab === 'sold' && $it['avail'] !== 'sold' ) return false;
        if ( $filter_tab === 'featured' && ! $it['featured'] ) return false;
        if ( $search_q !== '' ) {
            $hay = mb_strtolower( $it['name'] . ' ' . $it['sku'] . ' ' . $it['cat_name'] );
            if ( mb_strpos( $hay, mb_strtolower( $search_q ) ) === false ) return false;
        }
        return true;
    } );

    $form_open = $edit_data !== null || empty( $all_items ) || isset( $_GET['add_new'] );
    ?>
    <style>
        .mx-adm-wrap{max-width:1240px;margin:16px 20px 40px 0;color:#111827}
        .mx-adm-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
        .mx-adm-top h1{margin:0;font-size:22px;font-weight:600;letter-spacing:-0.01em;color:#111827}
        .mx-adm-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:18px}
        .mx-stat-card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:14px 18px;text-decoration:none;color:#111827;transition:.15s;display:block}
        .mx-stat-card:hover{border-color:#9ca3af}
        .mx-stat-card.on{border-color:#111827;box-shadow:inset 0 -2px 0 #111827}
        .mx-stat-card small{display:inline-flex;align-items:center;gap:6px;color:#6b7280;font-size:11.5px;font-weight:600;letter-spacing:.04em;text-transform:uppercase}
        .mx-stat-card b{display:block;font-size:24px;font-weight:700;color:#111827;margin-top:4px;line-height:1.1;font-variant-numeric:tabular-nums}
        .mx-dot{width:7px;height:7px;border-radius:50%;display:inline-block;flex-shrink:0}
        .mx-dot.instock{background:#16a34a}
        .mx-dot.reserved{background:#d97706}
        .mx-dot.sold{background:#9ca3af}
        .mx-card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:20px;margin-bottom:20px;box-shadow:0 1px 2px rgba(0,0,0,.03)}
        .mx-card summary{cursor:pointer;font-size:15px;font-weight:600;color:#111827;outline:0;list-style:none;display:flex;align-items:center;justify-content:space-between}
        .mx-card summary::-webkit-details-marker{display:none}
        .mx-card summary:after{content:"+";font-size:18px;font-weight:400;color:#6b7280;line-height:1}
        .mx-card[open] summary:after{content:"−"}
        .mx-form-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px 18px}
        .mx-form-grid .span2{grid-column:span 2}
        .mx-form-grid .full{grid-column:1/-1}
        .mx-field label{display:block;font-weight:600;font-size:13px;margin-bottom:5px;color:#111827}
        .mx-field label i{color:#d90429;font-style:normal}
        .mx-field input[type="text"],.mx-field input[type="number"],.mx-field select,.mx-field textarea{width:100%;min-height:38px;border:1px solid #d1d5db;border-radius:6px;padding:6px 10px;font-size:14px;box-sizing:border-box;background:#fff;color:#111827}
        .mx-field input[type="text"]:focus,.mx-field input[type="number"]:focus,.mx-field select:focus,.mx-field textarea:focus{border-color:#111827;outline:none;box-shadow:0 0 0 1px #111827}
        .mx-upload-zone{display:block;border:1px dashed #cbd5e1;border-radius:8px;padding:20px;text-align:center;background:#f8fafc;cursor:pointer;transition:.15s}
        .mx-upload-zone:hover{border-color:#64748b;background:#f1f5f9}
        .mx-existing-imgs{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px}
        .mx-eimg{position:relative;width:86px;border:1px solid #e5e7eb;border-radius:6px;padding:4px;background:#fff;text-align:center;font-size:11px}
        .mx-eimg img{width:100%;height:64px;object-fit:contain;display:block;margin-bottom:4px}
        .mx-btn-red{background:#d90429!important;border-color:#d90429!important;color:#fff!important;font-weight:600!important;padding:6px 18px!important;min-height:38px!important;border-radius:6px!important;cursor:pointer;box-shadow:none!important}
        .mx-btn-red:hover{background:#b80422!important;border-color:#b80422!important}
        .mx-toolbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px}
        .mx-tbl{width:100%;border-collapse:collapse;background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden}
        .mx-tbl th,.mx-tbl td{padding:12px 14px;border-bottom:1px solid #f3f4f6;text-align:left;vertical-align:middle;font-size:13.5px}
        .mx-tbl th{background:#f9fafb;font-weight:600;font-size:11.5px;letter-spacing:.04em;text-transform:uppercase;color:#6b7280;padding:11px 14px}
        .mx-tbl tbody tr:hover td{background:#fafafa}
        .mx-thumb{width:54px;height:44px;object-fit:contain;background:#f9fafb;border:1px solid #e5e7eb;border-radius:4px;display:block}
        .mx-pill{display:inline-flex;align-items:center;gap:6px;padding:3px 9px;border-radius:99px;font-size:12px;font-weight:600}
        .mx-pill.instock{background:#ecfdf3;color:#027a48}
        .mx-pill.reserved{background:#fffaeb;color:#b54708}
        .mx-pill.sold{background:#f3f4f6;color:#4b5563}
        .mx-stepper{display:inline-flex;border:1px solid #d1d5db;border-radius:5px;overflow:hidden;margin-left:6px;vertical-align:middle;background:#fff}
        .mx-stepper form{display:inline-flex;margin:0}
        .mx-stepper button{border:0;background:#fff;padding:3px 9px;font-size:13px;font-weight:600;cursor:pointer;color:#374151;line-height:1.4}
        .mx-stepper form+form button{border-left:1px solid #e5e7eb}
        .mx-stepper button:hover{background:#f9fafb;color:#111827}
        .mx-star{background:none;border:0;cursor:pointer;font-size:19px;line-height:1;padding:2px 6px;color:#d1d5db}
        .mx-star.on{color:#d97706}
        .mx-qbtns{display:flex;gap:5px;flex-wrap:wrap;align-items:center}
        .mx-qbtn{border:1px solid #d1d5db;background:#fff;border-radius:5px;padding:4px 9px;font-size:12px;font-weight:500;cursor:pointer;text-decoration:none;color:#374151;line-height:1.4}
        .mx-qbtn:hover{border-color:#9ca3af;background:#f9fafb;color:#111827}
        .mx-qbtn.active{background:#111827;color:#fff;border-color:#111827}
        .mx-qbtn.del{color:#b91c1c;border-color:#fecaca}
        .mx-qbtn.del:hover{background:#fef2f2;border-color:#fca5a5}
        @media(max-width:860px){
            .mx-adm-wrap{margin-right:10px}
            .mx-adm-stats{grid-template-columns:1fr 1fr}
            .mx-form-grid{grid-template-columns:1fr}
            .mx-form-grid .span2{grid-column:span 1}
            .mx-tbl thead{display:none}
            .mx-tbl,.mx-tbl tbody,.mx-tbl tr,.mx-tbl td{display:block;width:100%;box-sizing:border-box}
            .mx-tbl tr{padding:12px;border-bottom:2px solid #e5e7eb}
            .mx-tbl td{padding:4px 0;border:0}
        }
    </style>

    <div class="mx-adm-wrap">
        <div class="mx-adm-top">
            <div>
                <h1>Gestiune Stoc & Produse</h1>
                <p style="margin:4px 0 0;color:#6b7280">Adaugă piese noi, actualizează stocul și controlează vizibilitatea în magazin.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button">Vezi magazinul ↗</a>
                <button type="button" class="button mx-btn-red" onclick="const d=document.getElementById('mx-add-form-box');d.open=true;d.scrollIntoView({behavior:'smooth'});">
                    + Produs nou
                </button>
            </div>
        </div>

        <?php echo $notice; ?>

        <!-- Carduri rapide de filtrare după status -->
        <div class="mx-adm-stats">
            <a class="mx-stat-card <?php echo $filter_tab === 'all' ? 'on' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=all' ) ); ?>">
                <small>Toate produsele</small>
                <b><?php echo count( $all_items ); ?></b>
            </a>
            <a class="mx-stat-card <?php echo $filter_tab === 'instock' ? 'on' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=instock' ) ); ?>">
                <small><span class="mx-dot instock"></span>În stoc pe site</small>
                <b><?php echo $cnt_in; ?></b>
            </a>
            <a class="mx-stat-card <?php echo $filter_tab === 'reserved' ? 'on' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=reserved' ) ); ?>">
                <small><span class="mx-dot reserved"></span>Rezervate</small>
                <b><?php echo $cnt_res; ?></b>
            </a>
            <a class="mx-stat-card <?php echo $filter_tab === 'sold' ? 'on' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=sold' ) ); ?>">
                <small><span class="mx-dot sold"></span>Vândute (ascunse)</small>
                <b><?php echo $cnt_sold; ?></b>
            </a>
        </div>

        <!-- Formular Adăugare / Editare Produs -->
        <details id="mx-add-form-box" class="mx-card" <?php echo $form_open ? 'open' : ''; ?>>
            <summary>
                <?php echo $edit_data ? 'Editează produsul: ' . esc_html( $edit_data['name'] ) : 'Adaugă un produs nou'; ?>
            </summary>

            <form method="post" enctype="multipart/form-data" style="margin-top:16px">
                <p style="margin:0 0 14px;color:#6b7280;font-size:13px">Câmpurile marcate cu <span style="color:#d90429">*</span> sunt obligatorii; restul detaliilor sunt opționale.</p>
                <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                <input type="hidden" name="mx_action" value="save_product">
                <input type="hidden" name="prod_id" value="<?php echo esc_attr( $edit_data['id'] ?? 0 ); ?>">

                <div class="mx-form-grid">
                    <div class="mx-field span2">
                        <label for="prod_name">Nume produs <i>*</i></label>
                        <input type="text" id="prod_name" name="prod_name" required value="<?php echo esc_attr( $edit_data['name'] ?? '' ); ?>" placeholder="Ex: Colțar extensibil catifea verde">
                    </div>

                    <div class="mx-field">
                        <label for="prod_cat">Categorie <i>*</i></label>
                        <select id="prod_cat" name="prod_cat" onchange="document.getElementById('mx-new-cat-wrap').style.display=(this.value==='__new__'?'block':'none')">
                            <?php foreach ( $cat_options as $co ) : ?>
                                <option value="<?php echo esc_attr( $co['slug'] ); ?>" <?php selected( $edit_data['cat'] ?? '', $co['slug'] ); ?>>
                                    <?php echo esc_html( $co['name'] ); ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="__new__">+ Creează o categorie nouă…</option>
                        </select>
                        <div id="mx-new-cat-wrap" style="display:none;margin-top:6px">
                            <input type="text" name="prod_new_cat" placeholder="Scrie numele categoriei noi (ex: Saltele)">
                        </div>
                    </div>

                    <div class="mx-field">
                        <label for="prod_price">Preț Outlet MaxMobila (lei) <i>*</i></label>
                        <input type="number" id="prod_price" name="prod_price" required min="1" step="1" value="<?php echo esc_attr( $edit_data['price'] ?? '' ); ?>" placeholder="Ex: 1890">
                    </div>

                    <div class="mx-field">
                        <label for="prod_new_ron">Preț nou Germania (lei — opțional)</label>
                        <input type="number" id="prod_new_ron" name="prod_new_ron" min="0" step="1" value="<?php echo esc_attr( $edit_data['new_ron'] ?? '' ); ?>" placeholder="Ex: 3400 (lasă gol dacă nu are reducere)">
                    </div>

                    <div class="mx-field">
                        <label for="prod_avail">Disponibilitate & Stoc</label>
                        <div style="display:flex;gap:8px">
                            <select id="prod_avail" name="prod_avail" style="flex:1">
                                <option value="instock" <?php selected( $edit_data['avail'] ?? 'instock', 'instock' ); ?>>În stoc</option>
                                <option value="reserved" <?php selected( $edit_data['avail'] ?? '', 'reserved' ); ?>>Rezervat</option>
                                <option value="sold" <?php selected( $edit_data['avail'] ?? '', 'sold' ); ?>>Vândut</option>
                            </select>
                            <input type="number" name="prod_stock" min="0" max="999" value="<?php echo esc_attr( $edit_data['stock'] ?? 1 ); ?>" style="width:74px" title="Cantitate bucăți">
                        </div>
                    </div>

                    <!-- Upload Poze (Telefon / PC) -->
                    <div class="mx-field full">
                        <label>Fotografii produs <?php echo $edit_data ? '(poți adăuga poze noi sau bifa care este imaginea principală)' : '<i>*</i> (prima poză devine coperta, restul apar în galerie)'; ?></label>

                        <?php if ( ! empty( $edit_data['imgs'] ) ) : ?>
                            <div class="mx-existing-imgs">
                                <?php foreach ( $edit_data['imgs'] as $idx => $aid ) :
                                    $u = wp_get_attachment_image_url( $aid, 'thumbnail' ) ?: wp_get_attachment_url( $aid );
                                    if ( ! $u ) continue;
                                ?>
                                    <div class="mx-eimg">
                                        <img src="<?php echo esc_url( $u ); ?>" alt="">
                                        <label style="font-weight:400;margin:0;cursor:pointer">
                                            <input type="checkbox" name="keep_imgs[]" value="<?php echo intval( $aid ); ?>" checked> Păstrează
                                        </label>
                                        <label style="font-weight:600;margin:2px 0 0;cursor:pointer;color:#0073aa">
                                            <input type="radio" name="primary_img" value="<?php echo intval( $aid ); ?>" <?php checked( $idx, 0 ); ?>> Copertă
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <label class="mx-upload-zone" for="prod_images">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 6px;display:block"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                            <div style="font-weight:600;font-size:14px;color:#111827">Încarcă fotografii de pe telefon sau PC</div>
                            <div style="font-size:12px;color:#6b7280;margin-top:2px">Poți selecta una sau mai multe imagini deodată (optimizare automată).</div>
                            <input type="file" id="prod_images" name="prod_images[]" accept="image/*" multiple style="margin-top:10px" onchange="document.getElementById('mx-sel-files').textContent = this.files.length ? (this.files.length + ' fișiere selectate') : ''">
                            <div id="mx-sel-files" style="margin-top:6px;font-weight:600;color:#027a48"></div>
                        </label>
                    </div>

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
                        <label for="prod_dims">Dimensiuni (opțional)</label>
                        <input type="text" id="prod_dims" name="prod_dims" value="<?php echo esc_attr( $edit_data['dims'] ?? '' ); ?>" placeholder="Ex: 160 × 200 cm sau 230 × 90 × 85 cm">
                    </div>

                    <div class="mx-field">
                        <label for="prod_material">Material (opțional)</label>
                        <input type="text" id="prod_material" name="prod_material" list="mx-mat-list" value="<?php echo esc_attr( $edit_data['material'] ?? '' ); ?>" placeholder="Ex: Textil, Catifea, Lemn">
                        <datalist id="mx-mat-list">
                            <option value="Textil"><option value="Catifea"><option value="Piele"><option value="Lemn masiv"><option value="PAL"><option value="Stejar"><option value="Metal"><option value="Ceramică">
                        </datalist>
                    </div>

                    <div class="mx-field">
                        <label for="prod_color">Culoare (opțional)</label>
                        <input type="text" id="prod_color" name="prod_color" list="mx-col-list" value="<?php echo esc_attr( $edit_data['color'] ?? '' ); ?>" placeholder="Ex: Gri antracit, Bej, Verde oliv">
                        <datalist id="mx-col-list">
                            <option value="Alb"><option value="Bej"><option value="Crem"><option value="Gri"><option value="Antracit"><option value="Negru"><option value="Stejar"><option value="Nuc"><option value="Verde oliv"><option value="Albastru">
                        </datalist>
                    </div>

                    <div class="mx-field">
                        <label for="prod_defect">Detaliu defect (opțional)</label>
                        <input type="text" id="prod_defect" name="prod_defect" value="<?php echo esc_attr( $edit_data['defect'] ?? '' ); ?>" placeholder="Ex: Mică urmă la transport pe spate">
                    </div>

                    <div class="mx-field">
                        <label for="prod_buy_eur">Cost achiziție intern (EUR — opțional)</label>
                        <input type="number" step="0.01" min="0" id="prod_buy_eur" name="prod_buy_eur" value="<?php echo esc_attr( $edit_data['buy_eur'] ?? '' ); ?>" placeholder="Doar pt. calcul profit intern">
                    </div>

                    <div class="mx-field full">
                        <label for="prod_desc">Descriere scurtă pe pagina produsului (opțional — dacă lași gol, se generează automat o prezentare curată)</label>
                        <textarea id="prod_desc" name="prod_desc" rows="2" placeholder="Ex: Canapea extensibilă cu ladă de depozitare, foarte confortabilă, adusă din Germania."><?php echo esc_textarea( $edit_data['desc'] ?? '' ); ?></textarea>
                    </div>

                    <div class="mx-field full" style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;padding-top:10px;border-top:1px solid #f3f4f6">
                        <label style="display:inline-flex;align-items:center;gap:8px;margin:0;cursor:pointer">
                            <input type="checkbox" name="prod_featured" value="1" <?php checked( ! empty( $edit_data['featured'] ) ); ?>>
                            <span><strong>Promovat pe prima pagină</strong> (apare în Hero / Recomandate pe Home)</span>
                        </label>

                        <div style="display:flex;gap:10px;align-items:center">
                            <input type="hidden" name="prod_sku" value="<?php echo esc_attr( $edit_data['sku'] ?? '' ); ?>">
                            <?php if ( $edit_data ) : ?>
                                <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock' ) ); ?>" class="button">Anulează editarea</a>
                            <?php endif; ?>
                            <button type="submit" class="button mx-btn-red">
                                <?php echo $edit_data ? 'Salvează modificările' : 'Publică produsul'; ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </details>

        <!-- Bară căutare în stoc -->
        <div class="mx-toolbar">
            <form method="get" action="" style="display:flex;gap:6px;flex:1;max-width:420px">
                <input type="hidden" name="page" value="maxmobila-stock">
                <input type="hidden" name="tab" value="<?php echo esc_attr( $filter_tab ); ?>">
                <input type="search" name="sq" value="<?php echo esc_attr( $search_q ); ?>" placeholder="Caută după nume, cod SKU sau categorie…" style="flex:1;min-height:34px;padding:4px 10px">
                <button type="submit" class="button">Caută</button>
                <?php if ( $search_q !== '' ) : ?>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=' . $filter_tab ) ); ?>" class="button">✕</a>
                <?php endif; ?>
            </form>

            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&tab=featured' ) ); ?>" class="button <?php echo $filter_tab === 'featured' ? 'button-primary' : ''; ?>">Promovate</a>
                <?php if ( empty( $all_items ) && get_option( 'maxmobila_wc_managed' ) !== '1' ) : ?>
                    <form method="post" style="margin:0">
                        <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                        <input type="hidden" name="mx_action" value="import_demo_products">
                        <button type="submit" class="button">Importă cele 49 produse demo</button>
                    </form>
                <?php endif; ?>
                <?php if ( $demo_count > 0 ) : ?>
                    <form method="post" style="margin:0" onsubmit="return confirm('Sigur vrei să ștergi definitiv cele <?php echo intval( $demo_count ); ?> produse demo inițiale (m00–m48)? Produsele adăugate de tine NU vor fi atinse.');">
                        <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                        <input type="hidden" name="mx_action" value="clear_demo_products">
                        <button type="submit" class="button" style="color:#b91c1c;border-color:#fecaca">Șterge produsele demo (<?php echo intval( $demo_count ); ?>)</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabel Produse & Acțiuni 1-Click -->
        <?php if ( empty( $visible_items ) ) : ?>
            <div class="mx-card" style="text-align:center;padding:40px 20px;color:#6b7280">
                <p style="font-size:15px;margin:0 0 8px;color:#111827"><strong>Niciun produs găsit în această secțiune.</strong></p>
                <p style="margin:0">Folosește formularul de mai sus pentru a adăuga rapid o piesă nouă în magazin.</p>
            </div>
        <?php else : ?>
            <table class="mx-tbl">
                <thead>
                    <tr>
                        <th style="width:36px" title="Promovat pe prima pagină">★</th>
                        <th style="width:62px">Poză</th>
                        <th>Produs & Categorie</th>
                        <th>Preț</th>
                        <th>Status & Stoc</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $visible_items as $it ) : ?>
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
                                <?php if ( $it['img_url'] ) : ?>
                                    <img src="<?php echo esc_url( $it['img_url'] ); ?>" class="mx-thumb" alt="">
                                <?php else : ?>
                                    <span class="mx-thumb" style="display:grid;place-items:center;color:#9ca3af;font-size:11px">Fără</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo esc_html( $it['name'] ); ?></strong>
                                <div style="font-size:12px;color:#6b7280;margin-top:2px">
                                    <?php echo esc_html( $it['cat_name'] ); ?>
                                    <?php if ( $it['sku'] ) : ?> · <code><?php echo esc_html( $it['sku'] ); ?></code><?php endif; ?>
                                    <?php if ( $it['gal_count'] > 1 ) : ?> · <?php echo intval( $it['gal_count'] ); ?> fotografii<?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <strong style="color:#111827;font-size:14.5px;font-variant-numeric:tabular-nums"><?php echo number_format( $it['price'], 0, ',', '.' ); ?> lei</strong>
                                <?php if ( $it['new_ron'] > $it['price'] ) : ?>
                                    <div style="font-size:11.5px;color:#6b7280"><s><?php echo number_format( $it['new_ron'], 0, ',', '.' ); ?> lei</s></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ( $it['avail'] === 'reserved' ) : ?>
                                    <span class="mx-pill reserved"><span class="mx-dot reserved"></span>Rezervat</span>
                                <?php elseif ( $it['avail'] === 'instock' ) : ?>
                                    <span class="mx-pill instock"><span class="mx-dot instock"></span>În stoc (<?php echo intval( $it['stock'] ); ?>)</span>
                                <?php else : ?>
                                    <span class="mx-pill sold"><span class="mx-dot sold"></span>Vândut (0)</span>
                                <?php endif; ?>

                                <div class="mx-stepper">
                                    <form method="post">
                                        <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                        <input type="hidden" name="mx_action" value="quick_stock">
                                        <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                        <input type="hidden" name="delta" value="-1">
                                        <button type="submit" title="Scade 1 bucată">−</button>
                                    </form>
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
                                <div class="mx-qbtns">
                                    <?php if ( $it['avail'] !== 'instock' ) : ?>
                                        <form method="post" style="display:inline">
                                            <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                            <input type="hidden" name="mx_action" value="quick_status">
                                            <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                            <input type="hidden" name="target_status" value="instock">
                                            <button type="submit" class="mx-qbtn">În stoc</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ( $it['avail'] !== 'reserved' ) : ?>
                                        <form method="post" style="display:inline">
                                            <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                            <input type="hidden" name="mx_action" value="quick_status">
                                            <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                            <input type="hidden" name="target_status" value="reserved">
                                            <button type="submit" class="mx-qbtn">Rezervat</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ( $it['avail'] !== 'sold' ) : ?>
                                        <form method="post" style="display:inline">
                                            <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                            <input type="hidden" name="mx_action" value="quick_status">
                                            <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                            <input type="hidden" name="target_status" value="sold">
                                            <button type="submit" class="mx-qbtn">Vândut</button>
                                        </form>
                                    <?php endif; ?>

                                    <a class="mx-qbtn" href="<?php echo esc_url( admin_url( 'admin.php?page=maxmobila-stock&edit_prod=' . intval( $it['id'] ) ) ); ?>">Editează</a>
                                    <a class="mx-qbtn" href="<?php echo esc_url( home_url( '/#/produs/' . urlencode( strtolower( $it['sku'] ?: (string) $it['id'] ) ) ) ); ?>" target="_blank" title="Vezi pe site">↗</a>

                                    <form method="post" style="display:inline" onsubmit="return confirm('Ștergi definitiv produsul „<?php echo esc_js( $it['name'] ); ?>”?');">
                                        <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                        <input type="hidden" name="mx_action" value="delete_product">
                                        <input type="hidden" name="prod_id" value="<?php echo intval( $it['id'] ); ?>">
                                        <button type="submit" class="mx-qbtn del" title="Șterge definitiv">✕</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- Gestiune Categorii Magazin -->
        <details class="mx-card" style="margin-top:20px">
            <summary>Categorii magazin</summary>
            <div style="margin-top:14px">
                <p style="margin:0 0 12px;color:#6b7280;font-size:13px">Pe site apar automat doar categoriile care conțin produse active.</p>
                <form method="post" style="display:flex;gap:8px;max-width:440px;margin-bottom:14px">
                    <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                    <input type="hidden" name="mx_action" value="add_category">
                    <input type="text" name="cat_name" required placeholder="Nume categorie nouă (ex: Saltele)" style="flex:1;min-height:36px;padding:4px 10px">
                    <button type="submit" class="button button-primary">+ Adaugă categorie</button>
                </form>

                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <?php foreach ( $cat_options as $co ) : ?>
                        <div style="display:inline-flex;align-items:center;gap:6px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:99px;padding:5px 12px;font-size:13px">
                            <strong><?php echo esc_html( $co['name'] ); ?></strong>
                            <span style="color:#6b7280">(<?php echo intval( $co['count'] ); ?>)</span>
                            <?php if ( $co['count'] === 0 ) : ?>
                                <form method="post" style="display:inline;margin:0" onsubmit="return confirm('Ștergi categoria goală „<?php echo esc_js( $co['name'] ); ?>”?');">
                                    <?php wp_nonce_field( 'mx_stock_action', 'mx_stock_nonce' ); ?>
                                    <input type="hidden" name="mx_action" value="delete_category">
                                    <input type="hidden" name="term_id" value="<?php echo intval( $co['term_id'] ); ?>">
                                    <button type="submit" style="border:0;background:none;color:#b91c1c;cursor:pointer;font-weight:700;padding:0 2px" title="Șterge categorie">✕</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </details>
    </div>
    <?php
}
