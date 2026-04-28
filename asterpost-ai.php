<?php
/**
 * Plugin Name: AsterPostAI
 * Description: Turn any WordPress post into tweets, LinkedIn posts, email newsletters, YouTube scripts and Instagram captions — in one click.
 * Version:     1.0.0
 * Author:      Shovan Das
 * Author URI:  https://github.com/dshovan
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: asterpost-ai
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once plugin_dir_path( __FILE__ ) . 'includes/settings.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/api.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/ajax.php';

// Gutenberg sidebar assets load.
function asterpost_ai_enqueue_gutenberg_assets() {
    $asset_file = plugin_dir_path( __FILE__ ) . 'gutenberg/build/index.asset.php';

    if ( ! file_exists( $asset_file ) ) {
        return;
    }

    $asset = include $asset_file;

    wp_enqueue_script(
        'asterpost-ai-gutenberg',
        plugin_dir_url( __FILE__ ) . 'gutenberg/build/index.js',
        $asset['dependencies'],
        $asset['version'],
        true
    );

    wp_localize_script(
        'asterpost-ai-gutenberg',
        'asterpostAI',
        array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'asterpost_ai_nonce' ),
        )
    );
}
add_action( 'enqueue_block_editor_assets', 'asterpost_ai_enqueue_gutenberg_assets' );