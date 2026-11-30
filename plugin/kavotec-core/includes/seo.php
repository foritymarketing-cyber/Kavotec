<?php
/**
 * SEO: Titel, Meta-Description, Robots, Canonical, Open Graph, strukturierte Daten (JSON-LD),
 * Sitemap-Anpassungen und 301-Weiterleitungen.
 *
 * @package KavotecCore
 */

defined( 'ABSPATH' ) || exit;

const KAVOTEC_SEO_POST_TYPES = array( 'page', 'projekt' );

/* ---------------------------------------------------------------------
 * Felder je Seite und Projekt
 * ------------------------------------------------------------------ */

add_action(
	'init',
	static function () {
		$fields = array(
			'kavotec_seo_title'       => 'string',
			'kavotec_seo_description' => 'string',
			'kavotec_noindex'         => 'boolean',
			'kavotec_leistung'        => 'string', // Name der Leistung, wenn die Seite eine Leistungsseite ist.
		);
		foreach ( KAVOTEC_SEO_POST_TYPES as $type ) {
			foreach ( $fields as $key => $kind ) {
				register_post_meta(
					$type,
					$key,
					array(
						'type'          => $kind,
						'single'        => true,
						'show_in_rest'  => true,
						'auth_callback' => static fn() => current_user_can( 'edit_pages' ),
					)
				);
			}
		}
	}
);

add_action(
	'add_meta_boxes',
	static function () {
		foreach ( KAVOTEC_SEO_POST_TYPES as $type ) {
			add_meta_box( 'kavotec-seo', 'Suchmaschinen (SEO)', 'kavotec_seo_render_box', $type, 'normal', 'low' );
		}
	}
);

/**
 * Meta-Box ausgeben.
 */
function kavotec_seo_render_box( WP_Post $post ): void {
	wp_nonce_field( 'kavotec_seo_box', 'kavotec_seo_nonce' );
	$title    = (string) get_post_meta( $post->ID, 'kavotec_seo_title', true );
	$desc     = (string) get_post_meta( $post->ID, 'kavotec_seo_description', true );
	$noindex  = (bool) get_post_meta( $post->ID, 'kavotec_noindex', true );
	$leistung = (string) get_post_meta( $post->ID, 'kavotec_leistung', true );
	?>
	<p>
		<label for="kavotec-seo-title"><strong>SEO-Titel</strong> (Ziel: unter 60 Zeichen, wichtigstes Suchwort vorne)</label><br>
		<input type="text" id="kavotec-seo-title" name="kavotec_seo_title" value="<?php echo esc_attr( $title ); ?>" class="widefat" maxlength="90">
	</p>
	<p>
		<label for="kavotec-seo-desc"><strong>Meta-Description</strong> (Ziel: unter 155 Zeichen)</label><br>
		<textarea id="kavotec-seo-desc" name="kavotec_seo_description" class="widefat" rows="3" maxlength="300"><?php echo esc_textarea( $desc ); ?></textarea>
	</p>
	<?php if ( 'page' === $post->post_type ) : ?>
		<p>
			<label for="kavotec-leistung"><strong>Leistungsseite</strong>: Name der Leistung (leer lassen, wenn keine Leistungsseite)</label><br>
			<input type="text" id="kavotec-leistung" name="kavotec_leistung" value="<?php echo esc_attr( $leistung ); ?>" class="widefat" placeholder="z. B. Fahrzeuglackierung">
		</p>
	<?php endif; ?>
	<p>
		<label><input type="checkbox" name="kavotec_noindex" value="1" <?php checked( $noindex ); ?>> Nicht in Suchmaschinen anzeigen (noindex)</label>
	</p>
	<?php
}

add_action(
	'save_post',
	static function ( int $post_id, WP_Post $post ) {
		if ( ! in_array( $post->post_type, KAVOTEC_SEO_POST_TYPES, true ) ) {
			return;
		}
		if ( ! isset( $_POST['kavotec_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kavotec_seo_nonce'] ), 'kavotec_seo_box' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, 'kavotec_seo_title', sanitize_text_field( wp_unslash( $_POST['kavotec_seo_title'] ?? '' ) ) );
		update_post_meta( $post_id, 'kavotec_seo_description', sanitize_textarea_field( wp_unslash( $_POST['kavotec_seo_description'] ?? '' ) ) );
		update_post_meta( $post_id, 'kavotec_noindex', isset( $_POST['kavotec_noindex'] ) );
		if ( 'page' === $post->post_type ) {
			update_post_meta( $post_id, 'kavotec_leistung', sanitize_text_field( wp_unslash( $_POST['kavotec_leistung'] ?? '' ) ) );
		}
	},
	10,
	2
);

/* ---------------------------------------------------------------------
 * Ausgabe im <head>
 * ------------------------------------------------------------------ */

/**
 * Texte für Übersichtsseiten (Projekte und Bereiche).
 *
 * @return array{title:string,description:string}|null
 */
function kavotec_seo_archive_texts(): ?array {
	if ( is_post_type_archive( 'projekt' ) ) {
		return array(
			'title'       => 'Projekte aus unserer Werkstatt in Mainz | Kavotec',
			'description' => 'Echte Projekte aus unserer Werkstatt in Mainz: vom Ausgangszustand bis zum Ergebnis. Alltagsfahrzeuge, Sportwagen und Oldtimer.',
		);
	}
	if ( is_tax( 'fahrzeugbereich' ) ) {
		$term = get_queried_object();
		$name = $term instanceof WP_Term ? $term->name : '';
		return array(
			'title'       => $name . ': Projekte aus Mainz | Kavotec',
			'description' => $term instanceof WP_Term && $term->description ? wp_strip_all_tags( $term->description ) : 'Projekte aus dem Bereich ' . $name . ' aus unserer Werkstatt in Mainz, vom Ausgangszustand bis zum Ergebnis.',
		);
	}
	return null;
}

add_filter(
	'pre_get_document_title',
	static function ( string $title ): string {
		if ( is_singular( KAVOTEC_SEO_POST_TYPES ) ) {
			$custom = (string) get_post_meta( get_queried_object_id(), 'kavotec_seo_title', true );
			if ( '' !== $custom ) {
				return $custom;
			}
			if ( is_front_page() ) {
				return 'Fahrzeuglackiererei Mainz · Lack & Karosserie | Kavotec';
			}
			return single_post_title( '', false ) . ' | Kavotec';
		}
		$archive = kavotec_seo_archive_texts();
		if ( $archive ) {
			return $archive['title'];
		}
		if ( is_404() ) {
			return 'Seite nicht gefunden | Kavotec';
		}
		return $title;
	}
);

/**
 * Meta-Description der aktuellen Seite.
 */
function kavotec_seo_description(): string {
	if ( is_singular( KAVOTEC_SEO_POST_TYPES ) ) {
		$desc = (string) get_post_meta( get_queried_object_id(), 'kavotec_seo_description', true );
		if ( '' === $desc && is_singular( 'projekt' ) && has_excerpt() ) {
			$desc = get_the_excerpt();
		}
		return $desc;
	}
	$archive = kavotec_seo_archive_texts();
	return $archive ? $archive['description'] : '';
}

/**
 * Kanonische URL für Seiten, die WordPress nicht selbst abdeckt.
 */
function kavotec_seo_canonical(): string {
	if ( is_post_type_archive( 'projekt' ) || is_tax( 'fahrzeugbereich' ) ) {
		$base  = is_tax() ? get_term_link( get_queried_object() ) : get_post_type_archive_link( 'projekt' );
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		if ( is_wp_error( $base ) || ! $base ) {
			return '';
		}
		return $paged > 1 ? trailingslashit( $base ) . user_trailingslashit( 'page/' . $paged, 'paged' ) : $base;
	}
	return '';
}

add_filter(
	'wp_robots',
	static function ( array $robots ): array {
		if ( is_singular( KAVOTEC_SEO_POST_TYPES ) && get_post_meta( get_queried_object_id(), 'kavotec_noindex', true ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		if ( is_search() ) {
			$robots['noindex'] = true;
		}
		return $robots;
	}
);

add_action(
	'wp_head',
	static function () {
		$desc = kavotec_seo_description();
		if ( '' !== $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		$canonical = kavotec_seo_canonical();
		if ( '' !== $canonical ) {
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
		}

		// Open Graph für Vorschauen beim Teilen.
		$og_title = wp_get_document_title();
		$og_url   = is_singular() ? wp_get_canonical_url() : ( $canonical ? $canonical : home_url( add_query_arg( array() ) ) );
		printf( '<meta property="og:locale" content="de_DE">' . "\n" );
		printf( '<meta property="og:type" content="%s">' . "\n", is_front_page() ? 'website' : 'article' );
		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( kavotec_company( 'name' ) ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $og_title ) );
		if ( '' !== $desc ) {
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		if ( $og_url ) {
			printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $og_url ) );
		}
		if ( is_singular() && has_post_thumbnail() ) {
			$img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
			if ( $img ) {
				printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img[0] ) );
			}
		}
	},
	2
);

/* ---------------------------------------------------------------------
 * Strukturierte Daten (JSON-LD). Nur echte Angaben, keine Öffnungszeiten, keine Bewertungen.
 * ------------------------------------------------------------------ */

/**
 * Unternehmensdaten als AutoBodyShop.
 *
 * @return array<string,mixed>
 */
function kavotec_seo_business_schema(): array {
	$schema = array(
		'@type'     => array( 'AutoBodyShop', 'Organization' ),
		'@id'       => home_url( '/#unternehmen' ),
		'name'      => kavotec_company( 'name' ),
		'url'       => home_url( '/' ),
		'telephone' => kavotec_company( 'telefon' ),
		'email'     => kavotec_company( 'email' ),
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => kavotec_company( 'strasse' ),
			'postalCode'      => kavotec_company( 'plz' ),
			'addressLocality' => kavotec_company( 'ort' ),
			'addressCountry'  => 'DE',
		),
		'areaServed' => array( 'Mainz', 'Wiesbaden', 'Rhein-Main-Gebiet' ),
		'vatID'      => kavotec_company( 'ust_id' ),
	);
	if ( '' !== kavotec_company( 'fax' ) ) {
		$schema['faxNumber'] = kavotec_company( 'fax' );
	}
	if ( '' !== kavotec_company( 'google_profil' ) ) {
		$schema['sameAs'] = array( kavotec_company( 'google_profil' ) );
	}
	return $schema;
}

/**
 * Brotkrümelpfad der aktuellen Seite.
 *
 * @return array<int, array{0:string,1:string}> Liste aus [Name, URL].
 */
function kavotec_seo_breadcrumbs(): array {
	$items = array( array( 'Start', home_url( '/' ) ) );
	if ( is_front_page() ) {
		return array();
	}
	if ( is_page() ) {
		$id = get_queried_object_id();
		if ( '' !== (string) get_post_meta( $id, 'kavotec_leistung', true ) ) {
			$overview = get_page_by_path( 'leistungen' );
			if ( $overview ) {
				$items[] = array( get_the_title( $overview ), get_permalink( $overview ) );
			}
		}
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $ancestor ) {
			$items[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$items[] = array( get_the_title( $id ), get_permalink( $id ) );
	} elseif ( is_singular( 'projekt' ) ) {
		$items[] = array( 'Projekte', get_post_type_archive_link( 'projekt' ) );
		$terms   = get_the_terms( get_queried_object_id(), 'fahrzeugbereich' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$items[] = array( $terms[0]->name, get_term_link( $terms[0] ) );
		}
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_post_type_archive( 'projekt' ) ) {
		$items[] = array( 'Projekte', get_post_type_archive_link( 'projekt' ) );
	} elseif ( is_tax( 'fahrzeugbereich' ) ) {
		$items[] = array( 'Projekte', get_post_type_archive_link( 'projekt' ) );
		$items[] = array( single_term_title( '', false ), get_term_link( get_queried_object() ) );
	} else {
		return array();
	}
	return $items;
}

add_action(
	'wp_head',
	static function () {
		if ( is_404() || is_search() ) {
			return;
		}
		$graph = array();
		// Unternehmen auf jeder Seite, damit Verweise (provider) auflösbar sind.
		$graph[] = kavotec_seo_business_schema();
		if ( is_page() ) {
			$leistung = (string) get_post_meta( get_queried_object_id(), 'kavotec_leistung', true );
			if ( '' !== $leistung ) {
				$graph[] = array(
					'@type'      => 'Service',
					'name'       => $leistung,
					'serviceType'=> $leistung,
					'url'        => get_permalink(),
					'areaServed' => array( 'Mainz', 'Wiesbaden', 'Rhein-Main-Gebiet' ),
					'provider'   => array( '@id' => home_url( '/#unternehmen' ) ),
				);
			}
		}
		$crumbs = kavotec_seo_breadcrumbs();
		if ( $crumbs ) {
			$list = array();
			foreach ( $crumbs as $i => $crumb ) {
				$list[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => wp_strip_all_tags( $crumb[0] ),
					'item'     => $crumb[1],
				);
			}
			$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $list );
		}
		if ( $graph ) {
			printf(
				'<script type="application/ld+json">%s</script>' . "\n",
				wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG )
			);
		}
	},
	3
);

/* ---------------------------------------------------------------------
 * Sitemap (/wp-sitemap.xml)
 * ------------------------------------------------------------------ */

add_filter(
	'wp_sitemaps_add_provider',
	static fn( $provider, string $name ) => 'users' === $name ? false : $provider,
	10,
	2
);
add_filter(
	'wp_sitemaps_post_types',
	static function ( array $types ): array {
		unset( $types['post'], $types['attachment'] );
		return $types;
	}
);
add_filter(
	'wp_sitemaps_taxonomies',
	static function ( array $taxonomies ): array {
		unset( $taxonomies['category'], $taxonomies['post_tag'], $taxonomies['post_format'] );
		return $taxonomies;
	}
);
add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( array $args ): array {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'relation' => 'OR',
			array( 'key' => 'kavotec_noindex', 'compare' => 'NOT EXISTS' ),
			array( 'key' => 'kavotec_noindex', 'value' => '1', 'compare' => '!=' ),
		);
		return $args;
	}
);

/* ---------------------------------------------------------------------
 * 301-Weiterleitungen von alten URLs
 * ------------------------------------------------------------------ */

/**
 * Alte Pfade => neue Pfade. Erweiterbar über den Filter „kavotec_redirects“.
 *
 * @return array<string,string>
 */
function kavotec_seo_redirects(): array {
	return (array) apply_filters(
		'kavotec_redirects',
		array(
			'/referenzen/'       => '/projekte/',
			'/sitemap_index.xml' => '/wp-sitemap.xml',
			'/page-sitemap.xml'  => '/wp-sitemap.xml',
		)
	);
}

add_action(
	'template_redirect',
	static function () {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
		if ( '' === $path ) {
			return;
		}
		foreach ( kavotec_seo_redirects() as $from => $to ) {
			if ( untrailingslashit( $path ) === untrailingslashit( $from ) ) {
				wp_safe_redirect( home_url( $to ), 301 );
				exit;
			}
		}
	},
	1
);

/**
 * [kavotec_breadcrumb] Sichtbare Brotkrümelnavigation (gleiche Daten wie im JSON-LD).
 */
add_shortcode(
	'kavotec_breadcrumb',
	static function (): string {
		$crumbs = kavotec_seo_breadcrumbs();
		if ( ! $crumbs ) {
			return '';
		}
		$parts = array();
		$last  = count( $crumbs ) - 1;
		foreach ( $crumbs as $i => $crumb ) {
			$parts[] = $i === $last
				? sprintf( '<span aria-current="page">%s</span>', esc_html( wp_strip_all_tags( $crumb[0] ) ) )
				: sprintf( '<a href="%1$s">%2$s</a>', esc_url( $crumb[1] ), esc_html( wp_strip_all_tags( $crumb[0] ) ) );
		}
		return '<nav class="kv-breadcrumb" aria-label="Brotkrümelnavigation">' . implode( ' › ', $parts ) . '</nav>';
	}
);
