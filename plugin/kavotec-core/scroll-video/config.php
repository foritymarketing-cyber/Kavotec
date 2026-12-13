<?php
/**
 * Scroll-Video: feste Konfiguration. Änderungen nur hier im Code, es gibt keine Einstellungsseite.
 *
 * Zeitachse: "stops" bildet den Scroll-Fortschritt (0 bis 1) auf die Videozeit in Sekunden ab.
 * Dazwischen wird linear interpoliert. So bekommt jede Phase etwa gleich viel Scrollweg,
 * auch wenn sie im Video unterschiedlich lang ist.
 * Phasen: "von"/"bis" = Scroll-Fortschritt, in dem Text und Link der Phase eingeblendet sind.
 *
 * @package KavotecCore
 */

defined( 'ABSPATH' ) || exit;

return array(
	'version'     => '13', // Bei neuen Frames erhöhen (Cache).
	'ordner'      => 'frames-voller-clip', // Unterordner mit den Bildern. Altes 22-s-Video: 'frames' (Konfiguration in config-alt-22s.php.txt).
	'frames'      => 494, // Anzahl Bilder pro Set, siehe tools/build-scroll-frames.sh.
	'fps'         => 10,
	'hoehe'       => 1100, // Scrollstrecke in Prozent der Fensterhöhe.
	'max_breite'  => 960, // Größte Videobreite auf dem Desktop in CSS-Pixeln.
	'sets'        => array(
		'desktop' => array( 'breite' => 1280, 'hoehe' => 720 ),
		'mobil'   => array( 'breite' => 720, 'hoehe' => 405 ),
	),
	'stops'       => array( // Haltepunkte: Videozeit steht still, dort liegt das scharfe Standbild. Dazwischen läuft das Video.
		array( 0.000, 0.10 ),
		array( 0.050, 0.10 ),
		array( 0.131, 6.20 ),
		array( 0.181, 6.20 ),
		array( 0.250, 12.10 ),
		array( 0.300, 12.10 ),
		array( 0.400, 20.30 ),
		array( 0.450, 20.30 ),
		array( 0.506, 26.60 ),
		array( 0.556, 26.60 ),
		array( 0.681, 34.30 ),
		array( 0.731, 34.30 ),
		array( 0.844, 43.10 ),
		array( 0.894, 43.10 ),
		array( 0.970, 49.30 ),  // Schluss aus dem Video: Lackierung und Drehung.
		array( 1.000, 49.30 ),
	),
	// Scharfe 2K-Standbilder (standbilder/desktop|mobil/kN.webp). Mit 't': sichtbar, solange das Video höchstens
	// 'blende_s' Sekunden von dieser Videozeit entfernt ist (das Video bremst dort weich ab, siehe JavaScript).
	// Mit von/bis/ein: Überblendung über den Scroll-Fortschritt. skala/dx/dy gleichen Lageabweichungen zum Videobild aus.
	'rast'        => array( 0, 0.156, 0.275, 0.425, 0.531, 0.706, 0.869, 1 ), // Einrastpunkte (Scroll-Fortschritt), Mitte der Haltepunkte.
	'blende_s'    => 0.35,
	'standbilder' => array(
		array( 'bild' => 'k1', 't' => 0.10, 'skala' => 0.97, 'dx' => -0.0063, 'dy' => -0.0111 ), // Kaputt
		array( 'bild' => 'k2', 't' => 6.20, 'skala' => 0.97, 'dx' => -0.0125, 'dy' => -0.0111 ), // Teile ab
		array( 'bild' => 'k3', 't' => 12.10, 'skala' => 0.98, 'dx' => -0.0125, 'dy' => -0.0222 ), // Karosserie glatt
		array( 'bild' => 'k4', 't' => 20.30, 'skala' => 0.97, 'dx' => -0.0125, 'dy' => -0.0111 ), // Teile wieder dran
		array( 'bild' => 'k5', 't' => 26.60, 'skala' => 1.00, 'dx' => -0.0180, 'dy' => -0.0180 ), // Stoßstange repariert
		array( 'bild' => 'k6', 't' => 34.30, 'skala' => 0.97, 'dx' => -0.0063, 'dy' => -0.0111 ), // Neue Scheibe
		array( 'bild' => 'k7', 't' => 43.10, 'skala' => 0.96, 'dx' => -0.0125, 'dy' => -0.0222 ), // Alles repariert, grundiert
	),
	'eyebrow'     => 'Kavotec GmbH · Mainz',
	'titel'       => 'Fahrzeuglackiererei in Mainz',
	'intro'       => 'Lackierung, Unfallinstandsetzung, Karosseriearbeiten und Restaurierung aus einer Hand. Für Alltagsfahrzeuge, Sportwagen und Oldtimer.',
	'intro_bis'   => 0.06,
	'phasen'      => array(
		array(
			'von'   => 0.24,
			'bis'   => 0.31,
			'titel' => 'Karosseriearbeiten',
			'text'  => 'Dellen raus, Form zurück: Wir bringen die Karosserie wieder in ihren ursprünglichen Zustand.',
			'links' => array(
				array( 'Karosseriearbeiten', '/karosseriearbeiten-mainz/' ),
			),
		),
		array(
			'von'   => 0.50,
			'bis'   => 0.57,
			'titel' => 'Unfall- und Fahrzeuginstandsetzung',
			'text'  => 'Nach einem Unfall setzen wir Ihr Fahrzeug fachgerecht und nach Herstellervorgaben instand.',
			'links' => array(
				array( 'Unfallinstandsetzung', '/unfallinstandsetzung-mainz/' ),
				array( 'Fahrzeuginstandsetzung', '/fahrzeuginstandsetzung/' ),
			),
		),
		array(
			'von'   => 0.67,
			'bis'   => 0.74,
			'titel' => 'Autoglas',
			'text'  => 'Steinschlag oder gebrochene Scheibe: Wir reparieren oder tauschen die Verglasung.',
			'links' => array(
				array( 'Autoglas', '/autoglas-mainz/' ),
			),
		),
		array(
			'von'   => 0.83,
			'bis'   => 0.90,
			'titel' => 'Fahrzeugrestaurierung',
			'text'  => 'Teil für Teil aufgearbeitet, mit möglichst viel Originalsubstanz.',
			'links' => array(
				array( 'Fahrzeugrestaurierung', '/restaurierung/' ),
			),
		),
		array(
			'von'   => 0.93,
			'bis'   => 1.00,
			'titel' => 'Lackierung',
			'text'  => 'Vom Kleinteil bis zur kompletten Karosserie, ausschließlich mit hochwertigen Wasserbasislacken.',
			'links' => array(
				array( 'Sportwagenlackierung', '/sportwagenlackierung-mainz/' ),
				array( 'Fahrzeuglackierung', '/lackierung/' ),
			),
		),
	),
);
