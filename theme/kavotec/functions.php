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
		add_editor_style( 'style.css' );
		add_theme_support( 'responsive-embeds' );
		// Vorgefertigte Kern-Patterns ausblenden, eigene Patterns liegen in /patterns.
		remove_theme_support( 'core-block-patterns' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'kavotec', get_stylesheet_uri(), array(), (string) filemtime( get_stylesheet_directory() . '/style.css' ) );
		wp_enqueue_script(
			'kavotec-nav-hover',
			get_theme_file_uri( 'assets/js/nav-hover.js' ),
			array(),
			(string) filemtime( get_theme_file_path( 'assets/js/nav-hover.js' ) ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_enqueue_script(
			'kavotec-flow-button',
			get_theme_file_uri( 'assets/js/flow-button.js' ),
			array(),
			(string) filemtime( get_theme_file_path( 'assets/js/flow-button.js' ) ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_enqueue_script(
			'kavotec-ablauf',
			get_theme_file_uri( 'assets/js/ablauf.js' ),
			array(),
			(string) filemtime( get_theme_file_path( 'assets/js/ablauf.js' ) ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_enqueue_script(
			'kavotec-ueberschrift-fit',
			get_theme_file_uri( 'assets/js/ueberschrift-fit.js' ),
			array(),
			(string) filemtime( get_theme_file_path( 'assets/js/ueberschrift-fit.js' ) ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		if ( is_front_page() ) {
			wp_enqueue_script(
				'kavotec-leistungen-bild',
				get_theme_file_uri( 'assets/js/leistungen-bild.js' ),
				array(),
				(string) filemtime( get_theme_file_path( 'assets/js/leistungen-bild.js' ) ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
			wp_localize_script(
				'kavotec-leistungen-bild',
				'kavotecLeistungenBild',
				array(
					'desktop' => get_theme_file_uri( 'assets/img/leistungen-hintergrund.webp' ),
					'mobil'   => get_theme_file_uri( 'assets/img/leistungen-hintergrund-mobil.webp' ),
				)
			);
			wp_enqueue_script(
				'kavotec-fachbetrieb-bild',
				get_theme_file_uri( 'assets/js/fachbetrieb-bild.js' ),
				array(),
				(string) filemtime( get_theme_file_path( 'assets/js/fachbetrieb-bild.js' ) ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
			wp_localize_script(
				'kavotec-fachbetrieb-bild',
				'kavotecFachbetriebBild',
				array(
					'desktop' => get_theme_file_uri( 'assets/img/fachbetrieb-hintergrund.webp' ),
					'mobil'   => get_theme_file_uri( 'assets/img/fachbetrieb-hintergrund-mobil.webp' ),
				)
			);
		}
	}
);

// Überschriftenschrift früh laden (LCP auf der Startseite).
add_action(
	'wp_head',
	static function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/inter-variable-latin.woff2' ) )
		);
	},
	1
);

// Keine Patterns aus dem WordPress.org-Verzeichnis nachladen.
add_filter( 'should_load_remote_block_patterns', '__return_false' );
