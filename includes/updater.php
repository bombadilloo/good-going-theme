<?php
/**
 * Theme updates from the public GitHub repository, with signed release packages. No setup needed.
 *
 * How it works:
 * - style.css has "Update URI: https://github.com/bombadilloo/good-going-theme", so WordPress asks
 *   this file (filter update_themes_github.com) whether there's a new version.
 * - The latest GitHub release must have two assets: good-going-custom-theme.zip and
 *   good-going-custom-theme.zip.sig (made by bin/release.sh). The tag is the version, e.g. v2.0.0.
 * - Before installing, the zip's Ed25519 signature is checked against the public key below
 *   (Good Going's release key, the same one Good WP uses). Anything else is refused.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'GG_THEME_REPO', 'bombadilloo/good-going-theme' );
define( 'GG_THEME_SLUG', 'good-going-custom-theme' );
define( 'GG_THEME_RELEASE_PUBLIC_KEY', '5bvg9Zp1dqYDXFFGWcGvvgs7Q3Cqi2WYGea3LCWxx0k=' );
define( 'GG_THEME_ZIP_ASSET', 'good-going-custom-theme.zip' );
define( 'GG_THEME_RELEASE_CACHE', 'gg_theme_latest_release' );

/**
 * Latest release from GitHub, cached for 6 hours (1 hour after a failure).
 *
 * @return array|null { version, notes, url, published, zip, sig } or null when unavailable.
 */
function gg_theme_latest_release( $force = false ) {
    if ( ! $force ) {
        $cached = get_site_transient( GG_THEME_RELEASE_CACHE );
        if ( false !== $cached ) {
            return $cached ? $cached : null;
        }
    }

    $headers = array(
        'Accept'               => 'application/vnd.github+json',
        'X-GitHub-Api-Version' => '2022-11-28',
        'User-Agent'           => 'good-going-theme-updater',
    );
    // Optional, shared with Good WP: only raises GitHub's rate limit.
    if ( defined( 'GOOD_WP_GITHUB_TOKEN' ) && GOOD_WP_GITHUB_TOKEN ) {
        $headers['Authorization'] = 'Bearer ' . GOOD_WP_GITHUB_TOKEN;
    }

    $response = wp_remote_get( 'https://api.github.com/repos/' . GG_THEME_REPO . '/releases/latest', array( 'timeout' => 10, 'headers' => $headers ) );

    $release = null;
    if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
        $data   = json_decode( wp_remote_retrieve_body( $response ), true );
        $assets = array();
        foreach ( (array) ( $data['assets'] ?? array() ) as $asset ) {
            $assets[ $asset['name'] ] = $asset['browser_download_url'];
        }
        $zip = $assets[ GG_THEME_ZIP_ASSET ] ?? '';
        $sig = $assets[ GG_THEME_ZIP_ASSET . '.sig' ] ?? '';
        if ( $zip && $sig && ! empty( $data['tag_name'] ) ) {
            $release = array(
                'version'   => ltrim( $data['tag_name'], 'vV' ),
                'notes'     => (string) ( $data['body'] ?? '' ),
                'url'       => (string) ( $data['html_url'] ?? '' ),
                'published' => (string) ( $data['published_at'] ?? '' ),
                'zip'       => $zip,
                'sig'       => $sig,
            );
        }
    }

    set_site_transient( GG_THEME_RELEASE_CACHE, $release ? $release : '', $release ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
    return $release;
}

// "Check again" on Dashboard > Updates also refreshes this cache.
add_action( 'load-update-core.php', function () {
    if ( isset( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        delete_site_transient( GG_THEME_RELEASE_CACHE );
    }
} );

// Tell WordPress about the latest version (WordPress compares it with the installed one).
add_filter( 'update_themes_github.com', function ( $update, $theme_data, $theme_stylesheet ) {
    if ( GG_THEME_SLUG !== $theme_stylesheet ) {
        return $update;
    }
    $release = gg_theme_latest_release();
    if ( ! $release ) {
        return $update;
    }
    return array(
        'theme'        => GG_THEME_SLUG,
        'version'      => $release['version'],
        'url'          => $release['url'],
        'package'      => $release['zip'],
        'requires_php' => '7.4',
    );
}, 10, 3 );

/** Download a public release asset to a temp file. @return string|WP_Error */
function gg_theme_download_asset( $url ) {
    $tmp = wp_tempnam( 'good-going-theme' );
    $res = wp_safe_remote_get( $url, array( 'timeout' => 60, 'redirection' => 5, 'stream' => true, 'filename' => $tmp, 'headers' => array( 'User-Agent' => 'good-going-theme-updater' ) ) );
    if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
        wp_delete_file( $tmp );
        return new WP_Error( 'gg_theme_download_failed', 'Good Going-tema: opdateringen kunne ikke hentes fra GitHub.' );
    }
    return $tmp;
}

/** True when $signature_file holds a valid Ed25519 signature of $zip_file by the release key. */
function gg_theme_verify_signature( $zip_file, $signature_file ) {
    if ( ! function_exists( 'sodium_crypto_sign_verify_detached' ) ) {
        return false;
    }
    $signature  = base64_decode( trim( (string) file_get_contents( $signature_file ) ), true ); // phpcs:ignore
    $public_key = base64_decode( GG_THEME_RELEASE_PUBLIC_KEY, true );
    if ( false === $signature || SODIUM_CRYPTO_SIGN_BYTES !== strlen( $signature ) ) {
        return false;
    }
    return sodium_crypto_sign_verify_detached( $signature, (string) file_get_contents( $zip_file ), $public_key ); // phpcs:ignore
}

// Download the package ourselves and refuse it unless the signature checks out.
add_filter( 'upgrader_pre_download', function ( $reply, $package ) {
    $release = gg_theme_latest_release();
    if ( ! $release || $package !== $release['zip'] ) {
        return $reply;
    }
    $zip = gg_theme_download_asset( $release['zip'] );
    if ( is_wp_error( $zip ) ) {
        return $zip;
    }
    $sig = gg_theme_download_asset( $release['sig'] );
    if ( is_wp_error( $sig ) ) {
        wp_delete_file( $zip );
        return $sig;
    }
    $valid = gg_theme_verify_signature( $zip, $sig );
    wp_delete_file( $sig );
    if ( ! $valid ) {
        wp_delete_file( $zip );
        return new WP_Error( 'gg_theme_bad_signature', 'Good Going-tema: opdateringen er ikke signeret af Good Going og blev afvist.' );
    }
    return $zip;
}, 10, 2 );
