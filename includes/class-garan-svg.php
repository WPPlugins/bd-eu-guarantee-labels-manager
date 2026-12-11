<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class GARAN_SVG {

    /**
     * Normalize redundant decimal zeros without changing a real fractional term.
     * Examples: 7.0000 => 7, 7.5000 => 7,5.
     */
    private static function format_years_for_label( $years ) {
        $value = trim( (string) $years );
        $value = str_replace( ',', '.', $value );

        if ( '' === $value || ! is_numeric( $value ) ) {
            return $value;
        }

        $number = (float) $value;
        if ( $number <= 0 ) {
            return '0';
        }

        if ( abs( $number - round( $number ) ) < 0.0000001 ) {
            return (string) (int) round( $number );
        }

        // Keep meaningful fractional values accurate; only remove padding zeros.
        $formatted = rtrim( rtrim( sprintf( '%.8F', $number ), '0' ), '.' );
        return str_replace( '.', ',', $formatted );
    }

    private static function unicode_length( $value ) {
        if ( function_exists( 'mb_strlen' ) ) {
            return mb_strlen( $value, 'UTF-8' );
        }
        return preg_match_all( '/./us', $value, $matches );
    }

    private static function unicode_substr( $value, $start, $length ) {
        if ( function_exists( 'mb_substr' ) ) {
            return mb_substr( $value, $start, $length, 'UTF-8' );
        }
        $characters = preg_split( '//u', $value, -1, PREG_SPLIT_NO_EMPTY );
        return implode( '', array_slice( $characters, $start, $length ) );
    }

    /**
     * Fit dynamic brand/SKU text into its own header area in the harmonised label.
     * Long values are reduced gently, then shortened with an ellipsis if necessary.
     */
    private static function fit_header_text( $value, $max_width ) {
        $text = trim( (string) $value );
        $length = self::unicode_length( $text );
        $base_size = 9.0;
        $minimum_size = 5.5;
        $average_character_factor = 0.56;

        if ( 0 === $length ) {
            return array( 'text' => '', 'font_size' => $base_size );
        }

        $font_size = min( $base_size, $max_width / ( $length * $average_character_factor ) );
        if ( $font_size < $minimum_size ) {
            $font_size = $minimum_size;
            $max_chars = max( 1, (int) floor( $max_width / ( $minimum_size * $average_character_factor ) ) );
            if ( $length > $max_chars ) {
                $text = self::unicode_substr( $text, 0, max( 1, $max_chars - 1 ) ) . '…';
            }
        }

        return array(
            'text'      => $text,
            'font_size' => round( $font_size, 2 ),
        );
    }

    /**
     * Generate the compact label as a self-contained Base64 SVG image.
     */
    public static function get_nested_svg( $years ) {
        $file_path = BD_GARAN_MANAGER_LIGHT_PATH . 'assets/templates/label-nested.svg';

        if ( ! file_exists( $file_path ) ) {
            return '<!-- SVG template missing: label-nested.svg -->';
        }

        $svg_content = file_get_contents( $file_path );
        $years_formatted = esc_html( self::format_years_for_label( $years ) );
        $svg_content = preg_replace( '/\bXX\b/', $years_formatted, $svg_content );
        $base64_svg = base64_encode( $svg_content );

        /* translators: %s: number of guarantee years displayed on the label. */
        $alt_text = sprintf(
            __( 'EU GARAN label, %s years guarantee', 'bd-eu-guarantee-labels-manager' ),
            self::format_years_for_label( $years )
        );

        return '<img src="data:image/svg+xml;base64,' . esc_attr( $base64_svg ) . '" alt="' . esc_attr( $alt_text ) . '" style="height:44px; width:auto; display:inline-block; vertical-align:middle; cursor:pointer;" />';
    }

    /**
     * Load the full SVG popup and safely fit dynamic product data in the header.
     */
    public static function get_full_svg( $years, $brand, $sku ) {
        $file_path = BD_GARAN_MANAGER_LIGHT_PATH . 'assets/templates/label-full.svg';

        if ( ! file_exists( $file_path ) ) {
            return '<!-- SVG template missing: label-full.svg -->';
        }

        $svg_content = file_get_contents( $file_path );
        $years_formatted = esc_html( self::format_years_for_label( $years ) );
        $svg_content = preg_replace( '/\bXX\b/', $years_formatted, $svg_content );

        // Brand area: from x=6.32 to just before the SKU column.
        $brand_fit = self::fit_header_text( $brand, 184 );
        $brand_text = htmlspecialchars( $brand_fit['text'], ENT_QUOTES | ENT_XML1, 'UTF-8' );
        $brand_replacement = '<text class="cls-5" transform="translate(6.32 74.52)" style="font-size:' . $brand_fit['font_size'] . 'px"><tspan x="0" y="0">' . $brand_text . '</tspan></text>';
        $svg_content = preg_replace(
            '~<text class="cls-5" transform="translate\(6\.32 74\.52\)">.*?</text>~s',
            $brand_replacement,
            $svg_content,
            1
        );

        // SKU area is narrower; reduce its font size and use an ellipsis only for exceptionally long identifiers.
        $sku_fit = self::fit_header_text( $sku, 65 );
        $sku_text = htmlspecialchars( $sku_fit['text'], ENT_QUOTES | ENT_XML1, 'UTF-8' );
        $sku_replacement = '<text class="cls-5" transform="translate(196.75 74.52)" style="font-size:' . $sku_fit['font_size'] . 'px"><tspan x="0" y="0">' . $sku_text . '</tspan></text>';
        $svg_content = preg_replace(
            '~<text class="cls-5" transform="translate\(196\.75 74\.52\)">.*?</text>~s',
            $sku_replacement,
            $svg_content,
            1
        );

        return 'data:image/svg+xml;base64,' . base64_encode( $svg_content );
    }
}
