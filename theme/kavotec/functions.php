<?php
/**
 * Kavotec Theme: Darstellung. Funktionen liegen im Plugin „Kavotec Core“.
 *
 * @package Kavotec
 */

defined( 'ABSPATH' ) || exit;

define( 'KAVOTEC_THEME_VERSION', '0.1.0' );

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'kavotec', get_template_directory() . '/languages' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		// Vorgefertigte Kern-Patterns ausblenden, eigene Patterns liegen in /patterns.
		remove_theme_support( 'core-block-patterns' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'kavotec', get_stylesheet_uri(), array(), KAVOTEC_THEME_VERSION );
	}
);

// Keine Patterns aus dem WordPress.org-Verzeichnis nachladen.
add_filter( 'should_load_remote_block_patterns', '__return_false' );
