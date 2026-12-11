<?php

if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( !class_exists( 'GARAN_Display' ) ) {
    class GARAN_Display {
        private static $modals_to_render = array();

        private static $rendered_products = array();

        public function __construct() {
            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
            add_action( 'woocommerce_before_add_to_cart_button', array($this, 'output_label'), 5 );
            add_action( 'wp_footer', array($this, 'render_modals') );
        }

        public static function get_guarantee_years( $product_id ) {
            // Backward compatibility for a Premium installation that previously
            // used a custom guarantee meta key. This setting is not configurable here.
            $legacy_key = trim( (string) get_option( 'garan_custom_guarantee_key', '' ) );
            if ( $legacy_key ) {
                $value = get_post_meta( $product_id, sanitize_key( $legacy_key ), true );
                if ( '' !== (string) $value && null !== $value ) {
                    return $value;
                }
            }
            return get_post_meta( $product_id, '_garan_guarantee_years', true );
        }

        public static function get_product_brand( $product_id ) {
            // Prefer PWB whenever the product has a PWB brand; otherwise try the
            // standard WooCommerce Brands taxonomy. Do not expose source settings.
            $taxonomies = array('pwb-brand', 'product_brand');
            foreach ( $taxonomies as $taxonomy ) {
                if ( !taxonomy_exists( $taxonomy ) ) {
                    continue;
                }
                $terms = wp_get_post_terms( $product_id, $taxonomy );
                if ( !is_wp_error( $terms ) && !empty( $terms ) && !empty( $terms[0]->name ) ) {
                    return (string) $terms[0]->name;
                }
            }
            return get_bloginfo( 'name' );
        }

        public function output_label() {
            if ( !function_exists( 'is_product' ) || !is_product() ) {
                return;
            }
            $product_id = get_queried_object_id();
            if ( !$product_id || isset( self::$rendered_products[$product_id] ) ) {
                return;
            }
            self::$rendered_products[$product_id] = true;
            $label_html = $this->render_label( $product_id );
            $allowed_html = array(
                'div' => array(
                    'class'            => true,
                    'role'             => true,
                    'tabindex'         => true,
                    'aria-label'       => true,
                    'data-garan-modal' => true,
                ),
                'img' => array(
                    'src'   => true,
                    'alt'   => true,
                    'style' => true,
                ),
            );
            echo wp_kses( $label_html, $allowed_html, array_merge( wp_allowed_protocols(), array('data') ) );
        }

        private function render_label( $product_id ) {
            $product = wc_get_product( $product_id );
            if ( !$product ) {
                return '';
            }
            $years = self::get_guarantee_years( $product_id );
            $years_num = (float) str_replace( ',', '.', (string) $years );
            if ( '' === (string) $years || $years_num <= 2 ) {
                return '';
            }
            $brand = self::get_product_brand( $product_id );
            $sku = ( $product->get_sku() ? $product->get_sku() : '' );
            $full_svg = GARAN_SVG::get_full_svg( $years, $brand, $sku );
            self::$modals_to_render[$product_id] = $full_svg;
            $nested_img = GARAN_SVG::get_nested_svg( $years );
            return '<div class="garan-nested-trigger" role="button" tabindex="0" aria-label="' . esc_attr__( 'View EU guarantee label', 'bd-eu-guarantee-labels-manager' ) . '" data-garan-modal="garan-modal-' . esc_attr( $product_id ) . '">' . $nested_img . '</div>';
        }

        public function render_modals() {
            if ( empty( self::$modals_to_render ) ) {
                return;
            }
            foreach ( self::$modals_to_render as $product_id => $svg ) {
                if ( empty( $svg ) ) {
                    continue;
                }
                ?>
            <div id="garan-modal-<?php 
                echo esc_attr( $product_id );
                ?>" class="garan-modal-overlay" role="dialog" aria-modal="true" aria-label="<?php 
                esc_attr_e( 'EU guarantee label', 'bd-eu-guarantee-labels-manager' );
                ?>">
                <div class="garan-modal-content">
                    <button type="button" class="garan-modal-close" aria-label="<?php 
                esc_attr_e( 'Close', 'bd-eu-guarantee-labels-manager' );
                ?>">&times;</button>
                    <div class="garan-svg-container"><img src="<?php 
                echo esc_attr( $svg );
                ?>" alt="<?php 
                esc_attr_e( 'EU guarantee label', 'bd-eu-guarantee-labels-manager' );
                ?>" /></div>
                </div>
            </div>
            <?php 
            }
            ?>
        <?php 
        }


        public function enqueue_frontend_assets() {
            if ( is_admin() ) {
                return;
            }
            wp_enqueue_style(
                'bgml-frontend',
                plugins_url( '../css/garan-frontend.css', __FILE__ ),
                array(),
                defined( 'BGML_VERSION' ) ? BGML_VERSION : '1.1.17'
            );
            wp_enqueue_script(
                'bgml-frontend',
                plugins_url( '../js/garan-frontend.js', __FILE__ ),
                array(),
                defined( 'BGML_VERSION' ) ? BGML_VERSION : '1.1.17',
                true
            );
        }
    }

}