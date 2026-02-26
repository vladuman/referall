<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReferAll_CPT {

    public function __construct() {
        add_action( 'init', array( $this, 'register_cpt' ) );
        add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
        add_action( 'save_post', array( $this, 'save_meta_data' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_media_scripts' ) );
        add_filter( 'manage_referall_associate_posts_columns', array( $this, 'set_custom_columns' ) );
        add_action( 'manage_referall_associate_posts_custom_column', array( $this, 'custom_column_content' ), 10, 2 );
    }

    public function register_cpt() {
        $labels = array(
            'name'               => _x( 'Associates', 'post type general name', 'referall' ),
            'singular_name'      => _x( 'Associate', 'post type singular name', 'referall' ),
            'menu_name'          => _x( 'ReferAll', 'admin menu', 'referall' ),
            'name_admin_bar'     => _x( 'Associate', 'add new on admin bar', 'referall' ),
            'add_new'            => _x( 'Add New', 'associate', 'referall' ),
            'add_new_item'       => __( 'Add New Associate', 'referall' ),
            'new_item'           => __( 'New Associate', 'referall' ),
            'edit_item'          => __( 'Edit Associate', 'referall' ),
            'view_item'          => __( 'View Associate', 'referall' ),
            'all_items'          => __( 'All Associates', 'referall' ),
            'search_items'       => __( 'Search Associates', 'referall' ),
            'parent_item_colon'  => __( 'Parent Associates:', 'referall' ),
            'not_found'          => __( 'No associates found.', 'referall' ),
            'not_found_in_trash' => __( 'No associates found in Trash.', 'referall' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'referall-associate' ),
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => 30,
            'supports'           => array( 'title' ),
            'menu_icon'          => 'dashicons-groups',
        );

        register_post_type( 'referall_associate', $args );
    }

    public function add_meta_boxes() {
        add_meta_box(
            'referall_details',
            __( 'Associate Details', 'referall' ),
            array( $this, 'render_meta_box' ),
            'referall_associate',
            'normal',
            'high'
        );
    }

    public function render_meta_box( $post ) {
        wp_nonce_field( 'referall_save_meta', 'referall_meta_nonce' );

        $contact_name = get_post_meta( $post->ID, '_referall_contact_name', true );
        $email = get_post_meta( $post->ID, '_referall_email', true );
        $phone = get_post_meta( $post->ID, '_referall_phone', true );
        $logo = get_post_meta( $post->ID, '_referall_logo', true );
        $enable_notifications = get_post_meta( $post->ID, '_referall_enable_notifications', true );
        $visits = get_post_meta( $post->ID, '_referall_visits', true ) ?: 0;

        ?>
        <div class="referall-meta-box">
            <p>
                <label for="referall_ref_id"><strong><?php esc_html_e( 'Referral ID (Slug):', 'referall' ); ?></strong></label><br>
                <code><?php echo esc_html( $post->post_name ); ?></code> (<?php
                    /* translators: %s: post slug */
                    echo wp_kses_post( sprintf( esc_html__( 'The post slug is used as the link parameter e.g. %s', 'referall' ), '<code>?ref=' . esc_html( $post->post_name ) . '</code>' ) );
                ?>)
            </p>
            <p>
                <label for="referall_contact_name"><?php esc_html_e( 'Contact Name', 'referall' ); ?></label><br>
                <input type="text" id="referall_contact_name" name="referall_contact_name" value="<?php echo esc_attr( $contact_name ); ?>" class="widefat">
            </p>
            <p>
                <label for="referall_email"><?php esc_html_e( 'Email', 'referall' ); ?></label><br>
                <input type="email" id="referall_email" name="referall_email" value="<?php echo esc_attr( $email ); ?>" class="widefat">
            </p>
            <p>
                <label for="referall_phone"><?php esc_html_e( 'Phone', 'referall' ); ?></label><br>
                <input type="text" id="referall_phone" name="referall_phone" value="<?php echo esc_attr( $phone ); ?>" class="widefat">
            </p>
            <p>
                <label for="referall_logo"><?php esc_html_e( 'Logo URL', 'referall' ); ?></label><br>
                <input type="text" id="referall_logo" name="referall_logo" value="<?php echo esc_attr( $logo ); ?>" class="widefat">
                <div class="referall-logo-preview-wrapper" style="margin-top: 10px;">
                    <img id="referall_logo_preview" src="<?php echo esc_url( $logo ); ?>" style="max-width: 150px; height: auto; display: <?php echo $logo ? 'block' : 'none'; ?>; border: 1px solid #ccc; padding: 5px; background: #fff;">
                </div>
                <button type="button" class="button referall-upload-logo" style="margin-top: 10px;"><?php esc_html_e( 'Upload/Select Image', 'referall' ); ?></button>
            </p>
            <?php if ( defined( 'WPCF7_VERSION' ) ) : ?>
            <p>
                <label for="referall_enable_notifications">
                    <input type="checkbox" id="referall_enable_notifications" name="referall_enable_notifications" value="yes" <?php checked( $enable_notifications, 'yes' ); ?>>
                    <?php esc_html_e( 'Enable CF7 Email Notifications', 'referall' ); ?>
                </label>
                <br>
                <small><?php esc_html_e( 'If enabled, this associate will receive a copy (Cc) of every form submission when their referral ID is active.', 'referall' ); ?></small>
            </p>
            <?php endif; ?>
            <p>
                <strong><?php esc_html_e( 'Statistics:', 'referall' ); ?></strong><br>
                <?php
                    /* translators: %d: visit count */
                    printf( esc_html__( 'Total Visits: %d', 'referall' ), (int) $visits );
                ?>
            </p>
        </div>
        <?php
    }

    public function enqueue_media_scripts( $hook ) {
        global $post_type;
        if ( 'referall_associate' === $post_type ) {
            wp_enqueue_media();
            wp_enqueue_script(
                'referall-admin-js',
                plugins_url( 'assets/js/admin.js', dirname( __FILE__ ) ),
                array( 'jquery' ),
                '1.0.0',
                true
            );
            wp_enqueue_style(
                'referall-admin-css',
                plugins_url( 'assets/css/admin.css', dirname( __FILE__ ) ),
                array(),
                '1.0.0'
            );
        }
    }

    public function save_meta_data( $post_id ) {
        if ( ! isset( $_POST['referall_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['referall_meta_nonce'] ) ), 'referall_save_meta' ) ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        $fields = array(
            'referall_contact_name' => '_referall_contact_name',
            'referall_email'        => '_referall_email',
            'referall_phone'       => '_referall_phone',
            'referall_logo'        => '_referall_logo',
            'referall_enable_notifications' => '_referall_enable_notifications',
        );

        foreach ( $fields as $input => $meta_key ) {
            if ( isset( $_POST[ $input ] ) ) {
                $val = wp_unslash( $_POST[ $input ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
                if ( 'referall_logo' === $input ) {
                    update_post_meta( $post_id, $meta_key, esc_url_raw( $val ) );
                } else {
                    update_post_meta( $post_id, $meta_key, sanitize_text_field( $val ) );
                }
            } else {
                // Handle un-checked checkbox
                if ( 'referall_enable_notifications' === $input ) {
                    delete_post_meta( $post_id, $meta_key );
                }
            }
        }
    }

    public function set_custom_columns( $columns ) {
        $new_columns = array();
        foreach ( $columns as $key => $value ) {
            if ( 'title' === $key ) {
                $new_columns['logo'] = __( 'Logo', 'referall' );
            }
            $new_columns[$key] = $value;
        }
        $new_columns['visits'] = __( 'Visits', 'referall' );
        $new_columns['ref_link'] = __( 'Referral Link', 'referall' );
        return $new_columns;
    }

    public function custom_column_content( $column, $post_id ) {
        switch ( $column ) {
            case 'logo':
                $logo = get_post_meta( $post_id, '_referall_logo', true );
                if ( $logo ) {
                    echo '<img src="' . esc_url( $logo ) . '" style="max-width: 50px; height: auto; border: 1px solid #ccc; padding: 2px;">';
                } else {
                    echo '<span style="color: #999; font-style: italic;">' . esc_html__( 'No Logo', 'referall' ) . '</span>';
                }
                break;
            case 'visits':
                echo esc_html( get_post_meta( $post_id, '_referall_visits', true ) ?: 0 );
                break;
            case 'ref_link':
                $post = get_post( $post_id );
                $link = home_url( '/?ref=' . $post->post_name );
                echo '<code>' . esc_html( esc_url( $link ) ) . '</code>';
                break;
        }
    }
}
