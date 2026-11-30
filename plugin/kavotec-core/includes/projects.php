<?php
/**
 * Inhaltstyp „Projekt“ mit den Bereichen Alltagsfahrzeuge, Sportwagen und Oldtimer.
 *
 * URLs: /projekte/ (Übersicht), /projekte/<bereich>/ (Bereich), /projekt/<name>/ (Projekt).
 *
 * @package KavotecCore
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_type(
			'projekt',
			array(
				'labels'        => array(
					'name'               => 'Projekte',
					'singular_name'      => 'Projekt',
					'add_new'            => 'Neues Projekt',
					'add_new_item'       => 'Neues Projekt anlegen',
					'edit_item'          => 'Projekt bearbeiten',
					'new_item'           => 'Neues Projekt',
					'view_item'          => 'Projekt ansehen',
					'search_items'       => 'Projekte durchsuchen',
					'not_found'          => 'Keine Projekte gefunden',
					'not_found_in_trash' => 'Keine Projekte im Papierkorb',
					'all_items'          => 'Alle Projekte',
					'menu_name'          => 'Projekte',
				),
				'public'        => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-car',
				'menu_position' => 21,
				'has_archive'   => 'projekte',
				'rewrite'       => array( 'slug' => 'projekt', 'with_front' => false ),
				'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
				'capability_type' => 'page',
				'map_meta_cap'  => true,
			)
		);

		register_taxonomy(
			'fahrzeugbereich',
			'projekt',
			array(
				'labels'            => array(
					'name'          => 'Fahrzeugbereiche',
					'singular_name' => 'Fahrzeugbereich',
					'menu_name'     => 'Fahrzeugbereiche',
					'all_items'     => 'Alle Bereiche',
					'edit_item'     => 'Bereich bearbeiten',
				),
				'public'            => true,
				'hierarchical'      => true, // Auswahl per Checkbox im Editor.
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'projekte', 'with_front' => false ),
				// Bereiche sind fest: Redaktion darf zuordnen, aber keine neuen anlegen oder löschen.
				'capabilities'      => array(
					'manage_terms' => 'manage_options',
					'edit_terms'   => 'manage_options',
					'delete_terms' => 'manage_options',
					'assign_terms' => 'edit_pages',
				),
			)
		);

		register_post_meta(
			'projekt',
			'kavotec_fahrzeug',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static fn() => current_user_can( 'edit_pages' ),
			)
		);
	}
);

/**
 * Feste Bereiche anlegen. Wird über kavotec_core_upgrade() aufgerufen.
 */
function kavotec_projects_setup_terms(): void {
	$terms = array(
		'alltagsfahrzeuge' => 'Alltagsfahrzeuge',
		'sportwagen'       => 'Sportwagen',
		'oldtimer'         => 'Oldtimer',
	);
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'fahrzeugbereich' ) ) {
			wp_insert_term( $name, 'fahrzeugbereich', array( 'slug' => $slug ) );
		}
	}
}

/* Feld „Fahrzeug“ im Editor (einfache Meta-Box, bis der Projekt-Block in Phase 6 kommt). */
add_action(
	'add_meta_boxes_projekt',
	static function () {
		add_meta_box(
			'kavotec-projekt-daten',
			'Projektdaten',
			static function ( WP_Post $post ) {
				wp_nonce_field( 'kavotec_projekt_daten', 'kavotec_projekt_nonce' );
				printf(
					'<p><label for="kavotec-fahrzeug"><strong>Fahrzeug</strong></label><br><input type="text" id="kavotec-fahrzeug" name="kavotec_fahrzeug" value="%s" class="widefat" placeholder="z. B. Kompaktwagen, Baujahr 2019"></p>',
					esc_attr( (string) get_post_meta( $post->ID, 'kavotec_fahrzeug', true ) )
				);
			},
			'side'
		);
	}
);

add_action(
	'save_post_projekt',
	static function ( int $post_id ) {
		if ( ! isset( $_POST['kavotec_projekt_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kavotec_projekt_nonce'] ), 'kavotec_projekt_daten' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$value = isset( $_POST['kavotec_fahrzeug'] ) ? sanitize_text_field( wp_unslash( $_POST['kavotec_fahrzeug'] ) ) : '';
		update_post_meta( $post_id, 'kavotec_fahrzeug', $value );
	}
);

// Übersicht: 9 Projekte pro Seite, neueste zuerst.
add_action(
	'pre_get_posts',
	static function ( WP_Query $query ) {
		if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( 'projekt' ) || $query->is_tax( 'fahrzeugbereich' ) ) ) {
			$query->set( 'posts_per_page', 9 );
		}
	}
);

/* ---------------------------------------------------------------------
 * Ausgaben für die Projekt-Templates
 * ------------------------------------------------------------------ */

/**
 * [kavotec_filter] Navigation zwischen den Projektbereichen.
 */
add_shortcode(
	'kavotec_filter',
	static function (): string {
		$links   = array( array( 'Alle', get_post_type_archive_link( 'projekt' ), is_post_type_archive( 'projekt' ) ) );
		$terms   = get_terms( array( 'taxonomy' => 'fahrzeugbereich', 'hide_empty' => false, 'orderby' => 'term_id' ) );
		$current = is_tax( 'fahrzeugbereich' ) ? get_queried_object_id() : 0;
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$links[] = array( $term->name, get_term_link( $term ), $term->term_id === $current );
			}
		}
		$out = '<nav class="kv-filter" aria-label="Projektbereiche">';
		foreach ( $links as $link ) {
			if ( is_wp_error( $link[1] ) || ! $link[1] ) {
				continue;
			}
			$out .= sprintf( '<a href="%1$s"%3$s>%2$s</a>', esc_url( $link[1] ), esc_html( $link[0] ), $link[2] ? ' aria-current="page"' : '' );
		}
		return $out . '</nav>';
	}
);

/**
 * [kavotec_bereich_kopf] Überschrift und Einleitung einer Bereichsseite.
 */
add_shortcode(
	'kavotec_bereich_kopf',
	static function (): string {
		$term = get_queried_object();
		if ( ! $term instanceof WP_Term ) {
			return '';
		}
		$out = sprintf( '<h1>%s</h1>', esc_html( $term->name ) );
		if ( $term->description ) {
			$out .= sprintf( '<p class="kv-projekte__intro">%s</p>', esc_html( $term->description ) );
		}
		return $out;
	}
);

/**
 * [kavotec_projekt_fahrzeug] Fahrzeugangabe eines Projekts.
 */
add_shortcode(
	'kavotec_projekt_fahrzeug',
	static function (): string {
		$value = (string) get_post_meta( get_the_ID(), 'kavotec_fahrzeug', true );
		return '' === $value ? '' : sprintf( '<p class="kv-projekt__fahrzeug">Fahrzeug: %s</p>', esc_html( $value ) );
	}
);
