<?php
/**
 * Unternehmensdaten: zentrale Pflege von Name, Adresse, Telefon usw.
 * Header, Footer, Kontaktbereiche und strukturierte Daten lesen von hier.
 *
 * @package KavotecCore
 */

defined( 'ABSPATH' ) || exit;

const KAVOTEC_COMPANY_OPTION = 'kavotec_company';
const KAVOTEC_COMPANY_CAP    = 'kavotec_edit_company';

/**
 * Felder der Unternehmensdaten: Schlüssel => [Beschriftung, Typ, Standardwert].
 *
 * @return array<string, array{0:string,1:string,2:string}>
 */
function kavotec_company_fields(): array {
	return array(
		'name'           => array( 'Firmenname', 'text', 'Kavotec GmbH' ),
		'strasse'        => array( 'Straße und Hausnummer', 'text', 'Industriestraße 2' ),
		'plz'            => array( 'PLZ', 'text', '55120' ),
		'ort'            => array( 'Ort', 'text', 'Mainz' ),
		'telefon'        => array( 'Telefon (international, z. B. +49 6131 1438776)', 'text', '+49 6131 1438776' ),
		'telefon_anzeige'=> array( 'Telefon (Anzeige auf der Website)', 'text', '06131 1438776' ),
		'fax'            => array( 'Fax (Anzeige auf der Website)', 'text', '06131 1438779' ),
		'email'          => array( 'E-Mail', 'email', 'info@kavotec.de' ),
		'google_profil'  => array( 'Link zum Google-Unternehmensprofil', 'url', 'https://share.google/MNuaF5SWjH6MF32F0' ),
		'geschaeftsfuehrer' => array( 'Geschäftsführer', 'text', 'David Kaczmarek' ),
		'registergericht'=> array( 'Registergericht', 'text', 'Amtsgericht Mainz' ),
		'hrb'            => array( 'Handelsregisternummer', 'text', 'HRB 44508' ),
		'ust_id'         => array( 'USt-IdNr.', 'text', 'DE287407925' ),
		'bewertungen_anzahl' => array( 'Anzahl der Google-Bewertungen', 'text', '62' ),
		'bewertungen_stand'  => array( 'Stand der Bewertungsanzahl (Datum)', 'text', '23.11.2026' ),
	);
}

/**
 * Einen Wert der Unternehmensdaten lesen (mit Standardwert).
 */
function kavotec_company( string $key ): string {
	$fields = kavotec_company_fields();
	$data   = get_option( KAVOTEC_COMPANY_OPTION, array() );
	if ( isset( $data[ $key ] ) && '' !== $data[ $key ] ) {
		return (string) $data[ $key ];
	}
	return isset( $fields[ $key ] ) ? $fields[ $key ][2] : '';
}

/**
 * Telefonnummer für tel:-Links (nur + und Ziffern).
 */
function kavotec_company_tel_href(): string {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', kavotec_company( 'telefon' ) );
}

/* ---------------------------------------------------------------------
 * Einstellungsseite
 * ------------------------------------------------------------------ */

add_action(
	'admin_menu',
	static function () {
		add_menu_page(
			'Unternehmensdaten',
			'Unternehmensdaten',
			KAVOTEC_COMPANY_CAP,
			'kavotec-unternehmensdaten',
			'kavotec_company_render_page',
			'dashicons-building',
			58
		);
	}
);

add_action(
	'admin_init',
	static function () {
		register_setting(
			'kavotec_company_group',
			KAVOTEC_COMPANY_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'kavotec_company_sanitize',
				'default'           => array(),
			)
		);
	}
);

// Speichern über options.php mit eigener Berechtigung statt manage_options.
add_filter(
	'option_page_capability_kavotec_company_group',
	static fn() => KAVOTEC_COMPANY_CAP
);

/**
 * Eingaben bereinigen.
 *
 * @param mixed $input Rohdaten aus dem Formular.
 * @return array<string,string>
 */
function kavotec_company_sanitize( $input ): array {
	$clean = array();
	if ( ! is_array( $input ) ) {
		return $clean;
	}
	foreach ( kavotec_company_fields() as $key => $field ) {
		$value = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
		switch ( $field[1] ) {
			case 'email':
				$clean[ $key ] = sanitize_email( $value );
				break;
			case 'url':
				$clean[ $key ] = esc_url_raw( $value, array( 'https' ) );
				break;
			default:
				$clean[ $key ] = sanitize_text_field( $value );
		}
	}
	return $clean;
}

/**
 * Einstellungsseite ausgeben.
 */
function kavotec_company_render_page(): void {
	if ( ! current_user_can( KAVOTEC_COMPANY_CAP ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>Unternehmensdaten</h1>
		<p>Diese Angaben erscheinen in Header, Footer, auf der Kontaktseite, im Impressum und in den strukturierten Daten für Google. Bitte überall identisch halten.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'kavotec_company_group' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( kavotec_company_fields() as $key => $field ) : ?>
					<tr>
						<th scope="row"><label for="kavotec-company-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field[0] ); ?></label></th>
						<td>
							<input
								type="<?php echo esc_attr( 'email' === $field[1] ? 'email' : ( 'url' === $field[1] ? 'url' : 'text' ) ); ?>"
								id="kavotec-company-<?php echo esc_attr( $key ); ?>"
								name="<?php echo esc_attr( KAVOTEC_COMPANY_OPTION . '[' . $key . ']' ); ?>"
								value="<?php echo esc_attr( kavotec_company( $key ) ); ?>"
								class="regular-text"
							>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'Speichern' ); ?>
		</form>
	</div>
	<?php
}

/* ---------------------------------------------------------------------
 * Ausgabe per Shortcode (in Template-Teilen und Inhalten nutzbar)
 * ------------------------------------------------------------------ */

/**
 * [kavotec feld="telefon_anzeige"] gibt ein einzelnes Feld aus.
 */
add_shortcode(
	'kavotec',
	static function ( $atts ): string {
		$atts = shortcode_atts( array( 'feld' => '' ), $atts, 'kavotec' );
		$key  = sanitize_key( $atts['feld'] );
		switch ( $key ) {
			case 'telefon_link':
				return sprintf( '<a href="%s">%s</a>', esc_attr( kavotec_company_tel_href() ), esc_html( kavotec_company( 'telefon_anzeige' ) ) );
			case 'email_link':
				$mail = kavotec_company( 'email' );
				return sprintf( '<a href="mailto:%1$s">%2$s</a>', esc_attr( antispambot( $mail ) ), esc_html( antispambot( $mail ) ) );
			default:
				return array_key_exists( $key, kavotec_company_fields() ) ? esc_html( kavotec_company( $key ) ) : '';
		}
	}
);

/**
 * [kavotec_anruf] Anruf-Button im Header.
 */
add_shortcode(
	'kavotec_anruf',
	static function (): string {
		return sprintf(
			'<a class="kv-header__phone" href="%1$s" title="%2$s" aria-label="Rufen Sie uns an: %2$s"><span class="kv-header__phone-label">Rufen Sie uns an.</span></a>',
			esc_attr( kavotec_company_tel_href() ),
			esc_attr( kavotec_company( 'telefon_anzeige' ) )
		);
	}
);

/**
 * [kavotec_kontakt] Kontaktblock im Footer.
 */
add_shortcode(
	'kavotec_kontakt',
	static function (): string {
		$mail = antispambot( kavotec_company( 'email' ) );
		$out  = sprintf(
			'<address>%1$s<br>%2$s<br>%3$s %4$s</address>',
			esc_html( kavotec_company( 'name' ) ),
			esc_html( kavotec_company( 'strasse' ) ),
			esc_html( kavotec_company( 'plz' ) ),
			esc_html( kavotec_company( 'ort' ) )
		);
		$out .= '<p>';
		$out .= sprintf( 'Telefon <a href="%1$s">%2$s</a><br>', esc_attr( kavotec_company_tel_href() ), esc_html( kavotec_company( 'telefon_anzeige' ) ) );
		if ( '' !== kavotec_company( 'fax' ) ) {
			$out .= sprintf( 'Fax %s<br>', esc_html( kavotec_company( 'fax' ) ) );
		}
		$out .= sprintf( 'E-Mail <a href="mailto:%1$s">%1$s</a>', esc_html( $mail ) );
		$out .= '</p>';
		return $out;
	}
);

/**
 * [kavotec_google_link text="..."] Link zum Google-Unternehmensprofil.
 */
add_shortcode(
	'kavotec_google_link',
	static function ( $atts ): string {
		$atts = shortcode_atts( array( 'text' => 'Unser Google-Unternehmensprofil' ), $atts, 'kavotec_google_link' );
		return sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( kavotec_company( 'google_profil' ) ),
			esc_html( $atts['text'] )
		);
	}
);
