<?php
/**
 * Plugin Name:       Kavotec Core
 * Description:       Funktionen der Kavotec-Website: eigene Blöcke, Projekte, Kontaktformular, SEO, Unternehmensdaten, Schutz des Designsystems und Scroll-Video.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Kavotec GmbH
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kavotec-core
 *
 * @package KavotecCore
 */

defined( 'ABSPATH' ) || exit;

define( 'KAVOTEC_CORE_VERSION', '0.1.0' );
define( 'KAVOTEC_CORE_FILE', __FILE__ );
define( 'KAVOTEC_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'KAVOTEC_CORE_URL', plugin_dir_url( __FILE__ ) );

/*
 * Module:
 * includes/company.php      Unternehmensdaten
 * includes/protection.php   Rollen, Sperren, Härtung
 * includes/projects.php     Inhaltstyp Projekt und Fahrzeugbereiche
 * includes/seo.php          SEO-Felder, Canonical, JSON-LD, Sitemap, Weiterleitungen
 * scroll-video/             Geschützte Scroll-Video-Komponente der Startseite
 * Später:
 * includes/blocks.php       Registrierung der Blöcke aus /build (Phase 6)
 * includes/contact-form.php Kontaktformular (Phase 6)
 */
foreach ( array( 'company', 'protection', 'projects', 'seo' ) as $kavotec_core_module ) {
	require_once KAVOTEC_CORE_DIR . 'includes/' . $kavotec_core_module . '.php';
}
require_once KAVOTEC_CORE_DIR . 'scroll-video/scroll-video.php';

const KAVOTEC_CORE_SCHEMA = 2;

/**
 * Einmalige Einrichtung nach Installation oder Update: Rollen, feste Projektbereiche, Permalinks.
 */
function kavotec_core_upgrade(): void {
	kavotec_protection_setup_roles();
	kavotec_projects_setup_terms();
	flush_rewrite_rules( false );
	update_option( 'kavotec_core_schema', KAVOTEC_CORE_SCHEMA );
}

add_action(
	'init',
	static function () {
		if ( (int) get_option( 'kavotec_core_schema', 0 ) < KAVOTEC_CORE_SCHEMA ) {
			kavotec_core_upgrade();
		}
	},
	99
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
