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
 * Module werden hier nacheinander eingebunden, sobald sie entstehen:
 * includes/protection.php   Rollen, Sperren, Website-Editor (Phase 5)
 * includes/company.php      Unternehmensdaten (Phase 5)
 * includes/projects.php     Inhaltstyp Projekt und Fahrzeugbereiche (Phase 5)
 * includes/seo.php          SEO-Felder, Canonical, JSON-LD, Weiterleitungen (Phase 5)
 * includes/blocks.php       Registrierung der Blöcke aus /build (Phase 6)
 * includes/contact-form.php Kontaktformular (Phase 6)
 * scroll-video/             Geschützte Scroll-Video-Komponente (Phase 4)
 */
foreach ( glob( KAVOTEC_CORE_DIR . 'includes/*.php' ) as $kavotec_core_module ) {
	require_once $kavotec_core_module;
}
