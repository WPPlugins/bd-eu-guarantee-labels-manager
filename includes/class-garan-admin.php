<?php

if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( !class_exists( 'GARAN_Admin' ) ) {
    class GARAN_Admin {
        public function __construct() {
            add_action( 'admin_menu', array($this, 'add_admin_menu') );
            add_action( 'woocommerce_product_options_general_product_data', array($this, 'add_product_guarantee_field') );
            add_action( 'woocommerce_process_product_meta', array($this, 'save_product_guarantee_field') );
        }

        public function add_product_guarantee_field() {
            echo '<div class="options_group">';
            woocommerce_wp_text_input( array(
                'id'          => '_garan_guarantee_years',
                'label'       => __( 'Manufacturer guarantee (years)', 'bd-eu-guarantee-labels-manager' ),
                'placeholder' => '2',
                'desc_tip'    => true,
                'description' => __( 'Enter the guarantee in years (e.g. 3, 5, 10 or 2.5). If it is 2 years or less, or empty, the label will not be displayed.', 'bd-eu-guarantee-labels-manager' ),
                'type'        => 'text',
                'value'       => GARAN_Display::get_guarantee_years( get_the_ID() ),
            ) );
            echo '</div>';
        }

        public function save_product_guarantee_field( $post_id ) {
            if ( !current_user_can( 'edit_post', $post_id ) || !isset( $_POST['_garan_guarantee_years'] ) ) {
                return;
            }
            $nonce_valid = false;
            if ( isset( $_POST['_wpnonce'] ) ) {
                $nonce_valid = wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'update-post_' . $post_id );
            }
            if ( !$nonce_valid && isset( $_POST['woocommerce_meta_nonce'] ) ) {
                $nonce_valid = wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ), 'woocommerce_save_data' );
            }
            if ( !$nonce_valid ) {
                return;
            }
            $years = sanitize_text_field( wp_unslash( $_POST['_garan_guarantee_years'] ) );
            $years = str_replace( ',', '.', $years );
            // Respect a previously configured Premium meta key if one exists, so
            // existing product data remains editable when testing a version switch.
            $legacy_key = trim( (string) get_option( 'garan_custom_guarantee_key', '' ) );
            $key = ( $legacy_key ? sanitize_key( $legacy_key ) : '_garan_guarantee_years' );
            if ( '' === trim( $years ) ) {
                delete_post_meta( $post_id, $key );
                if ( '_garan_guarantee_years' !== $key ) {
                    delete_post_meta( $post_id, '_garan_guarantee_years' );
                }
            } else {
                update_post_meta( $post_id, $key, $years );
                if ( '_garan_guarantee_years' !== $key ) {
                    delete_post_meta( $post_id, '_garan_guarantee_years' );
                }
            }
        }

        public function add_admin_menu() {
            add_options_page(
                __( 'EU Guarantee Label', 'bd-eu-guarantee-labels-manager' ),
                __( 'EU Guarantee Label', 'bd-eu-guarantee-labels-manager' ),
                'manage_options',
                'garan-label-settings',
                array($this, 'render_settings_page')
            );
        }

        public function render_settings_page() {
            ?>
        <div class="wrap">
            <h1><?php 
            esc_html_e( 'BD EU Guarantee Labels Manager for WooCommerce', 'bd-eu-guarantee-labels-manager' );
            ?></h1>
            <p><?php 
            esc_html_e( 'Enter the manufacturer guarantee in years in the product editor under Product data → General. Guarantees of more than two years are displayed automatically before the Add to cart button on the product page.', 'bd-eu-guarantee-labels-manager' );
            ?></p>
            <p><?php 
            esc_html_e( 'The brand is detected automatically: Perfect WooCommerce Brands (PWB) is checked first, followed by the standard WooCommerce Brands taxonomy. If neither provides a brand, the site name is used.', 'bd-eu-guarantee-labels-manager' );
            ?></p>
            <p><?php 
            esc_html_e( 'The free edition does not include Quick Edit, Bulk Edit, position settings, brand-source settings, or label printing.', 'bd-eu-guarantee-labels-manager' );
            ?></p>
        </div>
        <?php 
        }

    }

}