<?php
/**
 * Good Going Custom Theme (child of Hello Elementor).
 *
 * Front-end only. The admin and login design lives in the Good WP plugin
 * (github.com/bombadilloo/good-wp), so it stays active whatever theme is active.
 *
 *   - Styles: loads after Hello Elementor so this theme's rules win.
 *   - Fonts: self-hosted (assets/fonts), only the families chosen in the Customizer.
 *   - Customizer "Virksomhedsoplysninger": brand colours, fonts and company details,
 *     used by the shortcodes below and the CSS variables in style.css.
 *   - Author archive styling and pagination (author.php).
 *   - Signed updates from GitHub (includes/updater.php).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/includes/updater.php';

/* -------------------------------------------------------------------------
 * Fonts
 * ---------------------------------------------------------------------- */

/**
 * Fonts shipped with the theme: family => [file stem, weight range].
 * Variable fonts: one file per character set covers the whole weight range.
 */
function good_going_fonts() {
    return array(
        'Inter'          => array( 'inter', '100 900' ),
        'Rubik'          => array( 'rubik', '300 900' ),
        'Onest'          => array( 'onest', '100 900' ),
        'Poltawski Nowy' => array( 'poltawski-nowy', '400 700' ),
        'DM Mono'        => array( 'dm-mono-400', '400' ),
    );
}

/** A Customizer font choice, falling back to Inter for anything not shipped. */
function good_going_font( $mod ) {
    $font = get_theme_mod( $mod, 'Inter' );
    return array_key_exists( $font, good_going_fonts() ) ? $font : 'Inter';
}

/** @font-face rules for the chosen families only (latin + latin-ext). */
function good_going_font_face_css() {
    $fonts    = good_going_fonts();
    $base_url = get_stylesheet_directory_uri() . '/assets/fonts/';
    $ranges   = array(
        'latin'     => 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD',
        'latin-ext' => 'U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF',
    );
    $css = '';
    foreach ( array_unique( array( good_going_font( 'font_display' ), good_going_font( 'font_text' ) ) ) as $family ) {
        list( $stem, $weight ) = $fonts[ $family ];
        foreach ( $ranges as $subset => $range ) {
            $css .= sprintf(
                '@font-face{font-family:"%1$s";font-style:normal;font-weight:%2$s;font-display:swap;src:url("%3$s") format("woff2");unicode-range:%4$s;}',
                $family,
                $weight,
                esc_url( $base_url . $stem . '-' . $subset . '.woff2' ),
                $range
            );
        }
    }
    return $css;
}

/* -------------------------------------------------------------------------
 * Styles
 * ---------------------------------------------------------------------- */

// Loads after Hello Elementor's own styles (priority 20 + dependencies), so this theme's rules win
// over Hello's reset. Hello's style.css is only a header comment, so it isn't loaded separately.
add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 20 );
function child_enqueue_styles() {
    $deps = array_values( array_filter(
        array( 'hello-elementor', 'hello-elementor-theme-style', 'hello-elementor-header-footer' ),
        function ( $handle ) { return wp_style_is( $handle, 'registered' ); }
    ) );
    wp_enqueue_style( 'child-style', get_stylesheet_uri(), $deps, wp_get_theme()->get( 'Version' ) );
    wp_add_inline_style( 'child-style', good_going_font_face_css() );

    if ( is_author() ) {
        wp_enqueue_style( 'good-going-author', get_stylesheet_directory_uri() . '/author.css', array( 'child-style' ), wp_get_theme()->get( 'Version' ) );
    }
}

/* -------------------------------------------------------------------------
 * Customizer: Virksomhedsoplysninger
 * ---------------------------------------------------------------------- */
function good_going_customizer_settings( $wp_customize ) {
    $wp_customize->add_section( 'good_going_theme_options', array(
        'title'    => __( 'Virksomhedsoplysninger', 'good-going-custom-theme' ),
        'priority' => 30,
    ) );

    // Brand colours: the whole colour scale in style.css is generated from these three.
    $colors = array(
        'primary_color-500'   => array( __( 'Primære farve', 'good-going-custom-theme' ), '#552cb7' ),
        'secondary_color-500' => array( __( 'Sekundære farve', 'good-going-custom-theme' ), '#b394ff' ),
        'grayscale-500'       => array( __( 'Gråskala', 'good-going-custom-theme' ), '#7a7389' ),
    );
    foreach ( $colors as $id => list( $label, $default ) ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $default,
            'transport'         => 'refresh',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
            'label'   => $label,
            'section' => 'good_going_theme_options',
        ) ) );
    }

    // Fonts: only the families shipped in assets/fonts can be chosen.
    $choices = array_combine( array_keys( good_going_fonts() ), array_keys( good_going_fonts() ) );
    foreach ( array(
        'font_display' => __( 'Skrifttype - Overskrifter', 'good-going-custom-theme' ),
        'font_text'    => __( 'Skrifttype - Brødtekst', 'good-going-custom-theme' ),
    ) as $id => $label ) {
        $wp_customize->add_setting( $id, array(
            'default'           => 'Inter',
            'transport'         => 'refresh',
            'sanitize_callback' => function ( $value ) { return array_key_exists( $value, good_going_fonts() ) ? $value : 'Inter'; },
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $label,
            'section' => 'good_going_theme_options',
            'type'    => 'select',
            'choices' => $choices,
        ) );
    }

    // Company details, shown through the shortcodes named in each label.
    $text_fields = array(
        'company_name'       => __( 'Virksomhedsnavn - [company_name]', 'good-going-custom-theme' ),
        'company_address'    => __( 'Adresse - [address]', 'good-going-custom-theme' ),
        'company_phone'      => __( 'Telefonnummer - [phone]', 'good-going-custom-theme' ),
        'company_cvr'        => __( 'CVR - [cvr]', 'good-going-custom-theme' ),
        'company_zip_city'   => __( 'Postnummer og by - [zip_city]', 'good-going-custom-theme' ),
        'content_short_body' => __( 'Brødtekst - [short_body]', 'good-going-custom-theme' ),
        'content_cta_text1'  => __( 'Primær CTA - [cta_text1]', 'good-going-custom-theme' ),
    );
    foreach ( $text_fields as $id => $label ) {
        $wp_customize->add_setting( $id, array(
            'default'           => '',
            'transport'         => 'refresh',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $label,
            'section' => 'good_going_theme_options',
            'type'    => 'text',
        ) );
    }
}
add_action( 'customize_register', 'good_going_customizer_settings' );

// The Customizer choices as CSS variables (read by style.css and Elementor's global colours).
function good_going_customizer_css() {
    $color = function ( $mod, $default ) {
        return sanitize_hex_color( get_theme_mod( $mod, $default ) ) ?: $default;
    };
    printf(
        '<style id="good-going-custom-css">:root{--custom-primary:%1$s;--custom-secondary:%2$s;--custom-grayscale:%3$s;--custom-display:"%4$s";--custom-text:"%5$s";}</style>' . "\n",
        esc_html( $color( 'primary_color-500', '#552cb7' ) ),
        esc_html( $color( 'secondary_color-500', '#b394ff' ) ),
        esc_html( $color( 'grayscale-500', '#7a7389' ) ),
        esc_html( good_going_font( 'font_display' ) ),
        esc_html( good_going_font( 'font_text' ) )
    );
}
add_action( 'wp_head', 'good_going_customizer_css' );

/* -------------------------------------------------------------------------
 * Shortcodes
 * ---------------------------------------------------------------------- */

/**
 * Value of a company field from the Customizer, escaped. When it's empty, visitors get nothing
 * (never fake data); logged-in editors see a note saying which field to fill in.
 */
function good_going_company_field( $mod, $label ) {
    $value = get_theme_mod( $mod, '' );
    if ( '' !== trim( (string) $value ) ) {
        return esc_html( $value );
    }
    if ( current_user_can( 'edit_theme_options' ) ) {
        return '<mark class="gg-missing-field">' . esc_html( sprintf( 'Mangler: %s (Udseende → Tilpas → Virksomhedsoplysninger)', $label ) ) . '</mark>';
    }
    return '';
}

// [company_name]: the company name from the Customizer, or the site title if it's empty.
function display_company_name_shortcode() {
    $name = get_theme_mod( 'company_name', '' );
    return esc_html( '' !== trim( (string) $name ) ? $name : get_bloginfo( 'name' ) );
}
add_shortcode( 'company_name', 'display_company_name_shortcode' );

// [primary-cta text="..." url="..."]
function primary_cta( $atts ) {
    $atts = shortcode_atts(
        array(
            'text' => 'Kontakt os',
            'url'  => '', // Required: where the button leads.
        ),
        $atts,
        'primary-cta'
    );

    // Without a URL there's no button for visitors; editors see what to fix.
    if ( '' === trim( $atts['url'] ) ) {
        return current_user_can( 'edit_posts' )
            ? '<mark class="gg-missing-field">Mangler: url i [primary-cta url="..."]</mark>'
            : '';
    }

    return '<a class="btn btn-primary btn-md" href="' . esc_url( $atts['url'] ) . '">' . esc_html( $atts['text'] ) . '</a>';
}
add_shortcode( 'primary-cta', 'primary_cta' );

// [site_url]: the site's domain without https://
function display_site_url_shortcode() {
    return esc_html( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
}
add_shortcode( 'site_url', 'display_site_url_shortcode' );

function display_address_shortcode() {
    return good_going_company_field( 'company_address', 'adresse' );
}
add_shortcode( 'address', 'display_address_shortcode' );

function display_phone_shortcode() {
    return good_going_company_field( 'company_phone', 'telefonnummer' );
}
add_shortcode( 'phone', 'display_phone_shortcode' );

function display_cvr_shortcode() {
    return good_going_company_field( 'company_cvr', 'CVR-nummer' );
}
add_shortcode( 'cvr', 'display_cvr_shortcode' );

function display_zip_city_shortcode() {
    return good_going_company_field( 'company_zip_city', 'postnummer og by' );
}
add_shortcode( 'zip_city', 'display_zip_city_shortcode' );

// [cta_text1] ("Kontakt os" is a sensible default, not fake data)
function display_cta_text1() {
    $text = get_theme_mod( 'content_cta_text1', '' );
    return '' !== trim( (string) $text ) ? esc_html( $text ) : esc_html__( 'Kontakt os', 'good-going-custom-theme' );
}
add_shortcode( 'cta_text1', 'display_cta_text1' );

function display_short_body_shortcode() {
    return good_going_company_field( 'content_short_body', 'brødtekst' );
}
add_shortcode( 'short_body', 'display_short_body_shortcode' );

// [byline]: "Af <author>" linking to the author page, on single posts.
add_shortcode( 'byline', function () {
    if ( ! is_singular( 'post' ) ) {
        return '';
    }
    $author_id = (int) get_the_author_meta( 'ID' );
    if ( ! $author_id ) {
        return '';
    }
    return sprintf(
        '<p class="post-byline">Af <a href="%s">%s</a></p>',
        esc_url( get_author_posts_url( $author_id ) ),
        esc_html( get_the_author_meta( 'display_name', $author_id ) )
    );
} );

/* -------------------------------------------------------------------------
 * Author archive (author.php): 6 posts per page, paginated by WordPress itself
 * ---------------------------------------------------------------------- */
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_author() ) {
        $query->set( 'post_type', 'post' );
        $query->set( 'posts_per_page', 6 );
    }
} );
