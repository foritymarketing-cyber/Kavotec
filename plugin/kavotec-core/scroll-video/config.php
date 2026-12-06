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
	'version'     => '3', // Bei neuen Frames erhöhen (Cache).
	'ordner'      => 'frames-voller-clip', // Unterordner mit den Bildern. Altes 22-s-Video: 'frames' (Konfiguration in config-alt-22s.php.txt).
	'frames'      => 494, // Anzahl Bilder pro Set, siehe tools/build-scroll-frames.sh.
	'fps'         => 10,
	'hoehe'       => 900, // Scrollstrecke in Prozent der Fensterhöhe.
	'max_breite'  => 960, // Größte Videobreite auf dem Desktop in CSS-Pixeln.
	'sets'        => array(
		'desktop' => array( 'breite' => 1280, 'hoehe' => 720 ),
		'mobil'   => array( 'breite' => 720, 'hoehe' => 405 ),
	),
	'stops'       => array(
		array( 0.00, 0.0 ),
		array( 0.04, 0.0 ),   // Start: Überschrift steht, Auto kaputt.
		array( 0.16, 11.5 ),  // Teile ab, Karosserie ausgebeult und grundiert.
		array( 0.20, 12.0 ),
		array( 0.30, 19.5 ),  // Alle Teile wieder dran, noch beschädigt.
		array( 0.34, 22.0 ),
		array( 0.42, 26.5 ),  // Stoßstange repariert.
		array( 0.46, 26.8 ),
		array( 0.54, 33.0 ),  // Neue Scheibe sitzt.
		array( 0.58, 33.5 ),
		array( 0.72, 44.0 ),  // Restliche Teile repariert und grundiert.
		array( 0.76, 44.3 ),
		array( 0.92, 49.3 ),  // Komplett gelb lackiert.
		array( 1.00, 49.3 ),
	),
	'eyebrow'     => 'Kavotec GmbH · Mainz',
	'titel'       => 'Fahrzeuglackiererei in Mainz',
	'intro'       => 'Lackierung, Unfallinstandsetzung, Karosseriearbeiten und Restaurierung aus einer Hand. Für Alltagsfahrzeuge, Sportwagen und Oldtimer.',
	'intro_bis'   => 0.05,
	'phasen'      => array(
		array(
			'von'   => 0.14,
			'bis'   => 0.22,
			'titel' => 'Karosseriearbeiten',
			'text'  => 'Dellen raus, Form zurück: Wir bringen die Karosserie wieder in ihren ursprünglichen Zustand.',
			'links' => array(
				array( 'Karosseriearbeiten', '/karosseriearbeiten-mainz/' ),
			),
		),
		array(
			'von'   => 0.40,
			'bis'   => 0.47,
			'titel' => 'Unfall- und Fahrzeuginstandsetzung',
			'text'  => 'Nach einem Unfall setzen wir Ihr Fahrzeug fachgerecht und nach Herstellervorgaben instand.',
			'links' => array(
				array( 'Unfallinstandsetzung', '/unfallinstandsetzung-mainz/' ),
				array( 'Fahrzeuginstandsetzung', '/fahrzeuginstandsetzung/' ),
			),
		),
		array(
			'von'   => 0.52,
			'bis'   => 0.59,
			'titel' => 'Autoglas',
			'text'  => 'Steinschlag oder gebrochene Scheibe: Wir reparieren oder tauschen die Verglasung.',
			'links' => array(
				array( 'Autoglas', '/autoglas-mainz/' ),
			),
		),
		array(
			'von'   => 0.69,
			'bis'   => 0.77,
			'titel' => 'Fahrzeugrestaurierung',
			'text'  => 'Teil für Teil aufgearbeitet, mit möglichst viel Originalsubstanz.',
			'links' => array(
				array( 'Fahrzeugrestaurierung', '/restaurierung/' ),
			),
		),
		array(
			'von'   => 0.90,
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
