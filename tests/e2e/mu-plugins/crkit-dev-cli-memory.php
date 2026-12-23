<?php
/**
 * Development only (mapped by .wp-env.json, never shipped): raises the PHP memory limit for
 * WP-CLI to WP_MAX_MEMORY_LIMIT (256 MB by default, the WordPress memory limit WooCommerce asks
 * its hosts for).
 *
 * The wp-env CLI container runs PHP with 128 MB, and with WordPress 7.2 and WooCommerce 11.4 any
 * `wp` command already needs about 125 MB on PHP 8.3, so it fails once more plugins are active.
 * wp-env only offers `.htaccess` for PHP settings, which the CLI container ignores, and the
 * constants in .wp-env.json are written after commands that already load the active plugins.
 * Must-use plugins load before regular plugins, so this covers every command (ADR-0054).
 *
 * @package CRKit\Tests
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	wp_raise_memory_limit( 'crkit_dev_cli' );
}
