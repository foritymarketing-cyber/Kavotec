<?php
/**
 * Rollen, Rechte und Schutz des Designsystems.
 *
 * Der Kunde arbeitet mit der Rolle „Redaktion Kavotec“: Seiten und Projekte pflegen,
 * Medien hochladen, Unternehmensdaten ändern. Kein Zugriff auf Website-Editor,
 * Theme, Plugins, Einstellungen oder rohes HTML.
 *
 * @package KavotecCore
 */

defined( 'ABSPATH' ) || exit;

const KAVOTEC_ROLE = 'kavotec_redaktion';

/**
 * Rolle anlegen bzw. aktualisieren. Wird über kavotec_core_upgrade() aufgerufen.
 */
function kavotec_protection_setup_roles(): void {
	$editor = get_role( 'editor' );
	$caps   = $editor ? $editor->capabilities : array();

	// Kein ungefiltertes HTML (Schutz vor eingeschleustem Code und Layoutbruch).
	unset( $caps['unfiltered_html'] );
	// Beiträge (Blog) werden nicht genutzt.
	foreach ( array( 'edit_posts', 'edit_others_posts', 'edit_published_posts', 'publish_posts', 'delete_posts', 'delete_others_posts', 'delete_published_posts', 'delete_private_posts', 'edit_private_posts', 'read_private_posts', 'manage_categories', 'moderate_comments' ) as $cap ) {
		unset( $caps[ $cap ] );
	}
	// edit_posts wird vom Block-Editor für Mediathek und wiederverwendbare Blöcke geprüft.
	$caps['edit_posts']           = true;
	$caps[ KAVOTEC_COMPANY_CAP ]   = true;

	remove_role( KAVOTEC_ROLE );
	add_role( KAVOTEC_ROLE, 'Redaktion Kavotec', $caps );

	$admin = get_role( 'administrator' );
	if ( $admin ) {
		$admin->add_cap( KAVOTEC_COMPANY_CAP );
	}
}

/**
 * Ist der aktuelle Nutzer die Kundenredaktion (kein Administrator)?
 */
function kavotec_is_redaktion(): bool {
	return is_user_logged_in() && ! current_user_can( 'manage_options' );
}

/* ---------------------------------------------------------------------
 * Allgemeine Härtung
 * ------------------------------------------------------------------ */

// XML-RPC wird nicht gebraucht.
add_filter( 'xmlrpc_enabled', '__return_false' );

// WordPress-Version nicht verraten.
remove_action( 'wp_head', 'wp_generator' );

// Kommentare komplett abschalten.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_action(
	'init',
	static function () {
		foreach ( get_post_types() as $type ) {
			if ( post_type_supports( $type, 'comments' ) ) {
				remove_post_type_support( $type, 'comments' );
				remove_post_type_support( $type, 'trackbacks' );
			}
		}
	},
	100
);

// Autorenarchive und Benutzer-Aufzählung verhindern.
add_action(
	'template_redirect',
	static function () {
		if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1 // Vor redirect_canonical(), das sonst den Benutzernamen in der URL verrät.
);
add_filter(
	'rest_endpoints',
	static function ( array $endpoints ): array {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

/* ---------------------------------------------------------------------
 * Backend für die Redaktion aufräumen
 * ------------------------------------------------------------------ */

add_action(
	'admin_menu',
	static function () {
		if ( ! kavotec_is_redaktion() ) {
			return;
		}
		remove_menu_page( 'edit.php' );          // Beiträge.
		remove_menu_page( 'edit-comments.php' ); // Kommentare.
		remove_menu_page( 'tools.php' );         // Werkzeuge.
	},
	99
);

add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ) {
		$bar->remove_node( 'comments' );
		if ( kavotec_is_redaktion() ) {
			$bar->remove_node( 'new-post' );
		}
	},
	99
);

// Website-Editor und Stile nur für Administratoren (Entwickler).
add_action(
	'admin_init',
	static function () {
		global $pagenow;
		if ( kavotec_is_redaktion() && in_array( $pagenow, array( 'site-editor.php', 'themes.php', 'customize.php', 'widgets.php', 'nav-menus.php' ), true ) ) {
			wp_safe_redirect( admin_url() );
			exit;
		}
	}
);

/* ---------------------------------------------------------------------
 * Block-Editor einschränken
 * ------------------------------------------------------------------ */

/**
 * Erlaubte Blöcke für die Redaktion. Gestaltung kommt aus den eigenen Kavotec-Blöcken.
 *
 * @param bool|string[]           $allowed Erlaubte Blöcke.
 * @param WP_Block_Editor_Context $context Editor-Kontext.
 * @return bool|string[]
 */
function kavotec_protection_allowed_blocks( $allowed, $context ) {
	if ( ! kavotec_is_redaktion() ) {
		return $allowed;
	}
	$core = array(
		'core/paragraph',
		'core/heading',
		'core/list',
		'core/list-item',
		'core/image',
		'core/gallery',
		'core/quote',
		'core/buttons',
		'core/button',
		'core/details',
		'core/table',
		'core/separator',
	);
	$own = array();
	foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
		if ( str_starts_with( $name, 'kavotec/' ) && empty( $type->supports['kavotecLocked'] ) ) {
			$own[] = $name;
		}
	}
	return array_merge( $core, $own );
}
add_filter( 'allowed_block_types_all', 'kavotec_protection_allowed_blocks', 10, 2 );

add_filter(
	'block_editor_settings_all',
	static function ( array $settings ): array {
		if ( kavotec_is_redaktion() ) {
			$settings['codeEditingEnabled']        = false; // Kein Code-Editor.
			$settings['canLockBlocks']             = false; // Sperren nicht aufheben.
			$settings['enableOpenverseMediaCategory'] = false; // Keine fremden Bilder ohne Lizenzprüfung.
		}
		return $settings;
	}
);

// Keine Blöcke aus dem WordPress.org-Verzeichnis nachinstallieren.
remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
