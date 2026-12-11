<?php

/**
 * Plugin Name: BD EU Guarantee Labels Manager for WooCommerce
 * Description: Display the harmonised EU commercial guarantee label for WooCommerce products with guarantees longer than two years.
 * Version:     1.1.17
 * Author:      Bogdan Dimitrov
 * Author URI:  https://gravatar.com/bogdandimitrov
 * Requires at least: 6.0
 * Requires PHP: 7.1
 * Text Domain: bd-eu-guarantee-labels-manager
 * WC requires at least: 5.0
 * WC tested up to: 11.2.1
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
add_action( 'before_woocommerce_init', 'bgml_declare_hpos_compatibility' );
if ( !function_exists( 'bgml_declare_hpos_compatibility' ) ) {
    function bgml_declare_hpos_compatibility() {
        if ( class_exists( '\\Automattic\\WooCommerce\\Utilities\\FeaturesUtil' ) ) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
        }
    }

}
// Return true only while this installation has an active, non-expired license.
// Existing frontend labels intentionally do not use this check.
if ( !function_exists( 'bgml_has_active_license' ) ) {
    function bgml_has_active_license() {
        if ( !function_exists( 'bgml_fs' ) ) {
            return false;
        }
        $freemius = bgml_fs();
        return is_object( $freemius ) && method_exists( $freemius, 'has_active_valid_license' ) && (bool) $freemius->has_active_valid_license();
    }

}
// Freemius manages free-to-premium upgrades and premium licensing.
if ( !function_exists( 'bgml_fs' ) ) {
    function bgml_fs() {
        global $bgml_fs;
        if ( !isset( $bgml_fs ) ) {
            require_once dirname( __FILE__ ) . '/vendor/freemius/start.php';
            $bgml_fs = fs_dynamic_init( array(
                'id'               => '41751',
                'slug'             => 'bd-eu-guarantee-labels-manager',
                'type'             => 'plugin',
                'public_key'       => 'pk_acd2b94217f9b6323da34076c1e14',
                'is_premium'       => false,
                'premium_suffix'   => '(Premium)',
                'is_premium_only'  => false,
                'has_addons'       => false,
                'has_paid_plans'   => true,
                'is_org_compliant' => true,
                'menu'             => array(
                    'slug'    => 'garan-label-settings',
                    'support' => false,
                    'parent'  => array(
                        'slug' => 'options-general.php',
                    ),
                ),
                'is_live'          => true,
            ) );
        }
        return $bgml_fs;
    }

    bgml_fs();
    do_action( 'bgml_fs_loaded' );
}
define( 'BD_GARAN_MANAGER_LIGHT_PATH', plugin_dir_path( __FILE__ ) );
define( 'BD_GARAN_MANAGER_LIGHT_URL', plugin_dir_url( __FILE__ ) );
if ( ! defined( 'BGML_VERSION' ) ) {
    define( 'BGML_VERSION', '1.1.17' );
}
// Load bundled translations only when a translated catalog exists.
// English is the plugin's source language, so do not load the en_US catalog:
// its untranslated msgstr entries are empty and would blank out UI strings.
// determine_locale() uses the administrator's locale in wp-admin and the
// site's locale on the frontend.
if ( !function_exists( 'bgml_load_plugin_translations' ) ) {
    function bgml_load_plugin_translations() {
        $locale = determine_locale();
        // English is provided directly by the original msgid strings.
        if ( 0 === strpos( $locale, 'en_' ) || 'en' === $locale ) {
            return;
        }
        $mofile = BD_GARAN_MANAGER_LIGHT_PATH . 'languages/bd-eu-guarantee-labels-manager-' . $locale . '.mo';
        if ( is_readable( $mofile ) ) {
            load_textdomain( 'bd-eu-guarantee-labels-manager', $mofile );
        }
    }

}
add_action( 'plugins_loaded', 'bgml_load_plugin_translations', 0 );
if ( !class_exists( 'BD_Garan_Manager_Light' ) ) {
    class BD_Garan_Manager_Light {
        private static $instance = null;

        public static function get_instance() {
            if ( null === self::$instance ) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        public function __construct() {
            add_action( 'plugins_loaded', array($this, 'init_plugin') );
        }

        public function init_plugin() {
            if ( !class_exists( 'WooCommerce' ) ) {
                add_action( 'admin_notices', array($this, 'woocommerce_missing_notice') );
                return;
            }
            require_once BD_GARAN_MANAGER_LIGHT_PATH . 'includes/class-garan-svg.php';
            require_once BD_GARAN_MANAGER_LIGHT_PATH . 'includes/class-garan-admin.php';
            require_once BD_GARAN_MANAGER_LIGHT_PATH . 'includes/class-garan-display.php';
            new GARAN_Admin();
            new GARAN_Display();
        }

        public function woocommerce_missing_notice() {
            echo '<div class="error"><p>' . esc_html__( 'BD EU Guarantee Labels Manager for WooCommerce requires WooCommerce to be installed and active.', 'bd-eu-guarantee-labels-manager' ) . '</p></div>';
        }

    }

}
BD_Garan_Manager_Light::get_instance();