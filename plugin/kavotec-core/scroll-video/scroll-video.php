<?php
/**
 * Scroll-Video der Startseite.
 *
 * Gesperrter Server-Block ohne Attribute. Er steht nur im Template front-page.html,
 * erscheint nicht im Inserter und ist für die Redaktion nicht verfügbar.
 * Inhalt, Frames und Zeitachse kommen ausschließlich aus config.php.
 *
 * @package KavotecCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Konfiguration laden (einmal pro Anfrage).
 *
 * @return array<string,mixed>
 */
function kavotec_scroll_video_config(): array {
	static $config = null;
	if ( null === $config ) {
		$config = require KAVOTEC_CORE_DIR . 'scroll-video/config.php';
	}
	return $config;
}

add_action(
	'init',
	static function () {
		$base = KAVOTEC_CORE_URL . 'scroll-video/assets/';
		$dir  = KAVOTEC_CORE_DIR . 'scroll-video/assets/';
		wp_register_style( 'kavotec-scroll-video', $base . 'scroll-video.css', array(), (string) filemtime( $dir . 'scroll-video.css' ) );
		wp_register_script(
			'kavotec-scroll-video',
			$base . 'scroll-video.js',
			array(),
			(string) filemtime( $dir . 'scroll-video.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		register_block_type(
			'kavotec/scroll-video',
			array(
				'api_version'     => 3,
				'title'           => 'Scroll-Video (geschützt)',
				'category'        => 'theme',
				'attributes'      => array(),
				'supports'        => array(
					'inserter'      => false,
					'html'          => false,
					'reusable'      => false,
					'lock'          => false,
					'kavotecLocked' => true,
				),
				'render_callback' => 'kavotec_scroll_video_render',
			)
		);
	}
);

/**
 * HTML der Sektion. Ohne JavaScript oder bei reduzierter Bewegung bleibt ein statisches
 * Bild des fertigen Autos mit Überschrift und allen Leistungslinks stehen.
 *
 * @return string
 */
function kavotec_scroll_video_render(): string {
	$c      = kavotec_scroll_video_config();
	$frames = KAVOTEC_CORE_URL . 'scroll-video/' . ( $c['ordner'] ?? 'frames' ) . '/';

	wp_enqueue_style( 'kavotec-scroll-video' );
	wp_enqueue_script( 'kavotec-scroll-video' );

	$js_config = array(
		'frames'   => (int) $c['frames'],
		'fps'      => (int) $c['fps'],
		'hoehe'    => (int) $c['hoehe'],
		'maxBreite' => (int) ( $c['max_breite'] ?? 960 ),
		'stops'    => $c['stops'],
		'introBis' => (float) $c['intro_bis'],
		'phasen'   => array_map(
			static fn( $p ) => array( (float) $p['von'], (float) $p['bis'] ),
			$c['phasen']
		),
		'sets'     => array(
			'desktop' => array(
				'url'    => $frames . 'desktop/',
				'breite' => (int) $c['sets']['desktop']['breite'],
			),
			'mobil'   => array(
				'url'    => $frames . 'mobil/',
				'breite' => (int) $c['sets']['mobil']['breite'],
			),
		),
		'version'  => (string) $c['version'],
		'rast'     => array_map( 'floatval', $c['rast'] ?? array() ),
		'stand'    => array(
			'desktop' => KAVOTEC_CORE_URL . 'scroll-video/standbilder/desktop/',
			'mobil'   => KAVOTEC_CORE_URL . 'scroll-video/standbilder/mobil/',
			'blende'  => (float) ( $c['blende_s'] ?? 0.35 ),
			'bilder'  => array_map(
				static fn( $b ) => array(
					'bild'  => (string) $b['bild'],
					't'     => isset( $b['t'] ) ? (float) $b['t'] : null,
					'von'   => (float) ( $b['von'] ?? 0 ),
					'bis'   => (float) ( $b['bis'] ?? 0 ),
					'ein'   => (float) ( $b['ein'] ?? 0 ),
					'skala' => (float) $b['skala'],
					'dx'    => (float) $b['dx'],
					'dy'    => (float) $b['dy'],
				),
				$c['standbilder'] ?? array()
			),
		),
	);

	$anzahl = count( $c['phasen'] );
	ob_start();
	?>
<section class="kv-sv" aria-labelledby="kv-start-titel" data-kv-sv="<?php echo esc_attr( wp_json_encode( $js_config ) ); ?>">
	<div class="kv-sv__buehne">
		<picture class="kv-sv__poster">
			<img src="<?php echo esc_url( $frames . 'poster-ende.webp?v=' . rawurlencode( $c['version'] ) ); ?>" data-start="<?php echo esc_url( KAVOTEC_CORE_URL . 'scroll-video/standbilder/desktop/k1.webp?v=' . rawurlencode( $c['version'] ) ); ?>" alt="" width="1280" height="720" fetchpriority="high" decoding="async">
		</picture>
		<canvas class="kv-sv__canvas" aria-hidden="true"></canvas>
		<div class="kv-sv__intro">
			<p class="kv-eyebrow"><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<h1 id="kv-start-titel"><?php echo esc_html( $c['titel'] ); ?></h1>
			<p class="kv-sv__introtext"><?php echo esc_html( $c['intro'] ); ?></p>
		</div>
		<ol class="kv-sv__phasen">
			<?php foreach ( $c['phasen'] as $i => $phase ) : ?>
			<li class="kv-sv__phase" data-phase="<?php echo (int) $i; ?>">
				<span class="kv-sv__segmente" aria-hidden="true"><?php for ( $s = 0; $s < $anzahl; $s++ ) : ?><i<?php echo $s <= $i ? ' class="an"' : ''; ?>></i><?php endfor; ?></span>
				<span class="screen-reader-text"><?php echo esc_html( sprintf( 'Schritt %d von %d', $i + 1, $anzahl ) ); ?></span>
				<p class="kv-sv__titel"><?php echo esc_html( $phase['titel'] ); ?></p>
				<p class="kv-sv__text"><?php echo esc_html( $phase['text'] ); ?></p>
				<p class="kv-sv__links">
					<?php foreach ( $phase['links'] as $link ) : ?>
					<a class="kv-flow" href="<?php echo esc_url( home_url( $link[1] ) ); ?>"><svg class="kv-flow__pfeil kv-flow__pfeil--links" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg><span class="kv-flow__text"><?php echo esc_html( $link[0] ); ?></span><span class="kv-flow__kreis" aria-hidden="true"></span><svg class="kv-flow__pfeil kv-flow__pfeil--rechts" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
					<?php endforeach; ?>
				</p>
			</li>
			<?php endforeach; ?>
		</ol>
		<button type="button" class="kv-sv__skip" hidden>Überspringen</button>
	</div>
</section>
	<?php
	return (string) ob_get_clean();
}
