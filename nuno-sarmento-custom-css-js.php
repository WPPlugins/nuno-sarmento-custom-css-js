<?php
/**
 * Plugin Name:       Nuno Sarmento Custom CSS - JS
 * Plugin URI:        https://wordpress.org/plugins/nuno-sarmento-custom-css-js/
 * Description:       Add custom CSS, JavaScript and external files to your whole site or to a single post, from a snippet library or the block editor sidebar.
 * Version:           2.0.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Nuno Sarmento
 * Author URI:        https://nuno-sarmento.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nuno-sarmento-custom-css-js
 * Domain Path:       /languages
 *
 * @package NunoSarmentoCustomCssJs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NUNO_SARMENTO_CCJ_VERSION', '2.0.0' );
define( 'NUNO_SARMENTO_CCJ_FILE', __FILE__ );
define( 'NUNO_SARMENTO_CCJ_PATH', plugin_dir_path( __FILE__ ) );
define( 'NUNO_SARMENTO_CCJ_URL', plugin_dir_url( __FILE__ ) );
define( 'NUNO_SARMENTO_CCJ_POST_TYPE', 'nuno_sarmento_ccj' );
define( 'NUNO_SARMENTO_CCJ_CAPABILITY', 'nuno_sarmento_ccj_manage' );

// Shared by the front end, the REST API and the admin.
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/get-choices.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/get-meta-keys.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/get-settings.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/get-snippet-settings.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/sanitize-snippet-settings.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/parse-urls.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/has-invalid-urls.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/sanitize-urls.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/has-pasted-tag.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/get-code-warning.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/keep-unregistered-types.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/map-capability.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/can-edit-post-code.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/register-post-type.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/register-post-meta.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/filter-revision-meta-keys.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/mark-revision.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/protect-post-code.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/protect-post-code-by-id.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/get-current-post-id.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/protect-code-on-restore.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/create-snippet.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/acquire-lock.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/release-lock.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/migrate-post-code.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/migrate.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/get-active-snippets.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/get-context.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/matches-context.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/print-code.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/print-snippets.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/print-post-code.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/print-header.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/print-body.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/print-footer.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/print-login.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/add-editor-styles.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/activate.php';
require_once NUNO_SARMENTO_CCJ_PATH . 'includes/deactivate.php';

register_activation_hook( __FILE__, 'nuno_sarmento_ccj_activate' );
register_deactivation_hook( __FILE__, 'nuno_sarmento_ccj_deactivate' );

add_filter( 'map_meta_cap', 'nuno_sarmento_ccj_map_capability', 10, 3 );
add_action( 'init', 'nuno_sarmento_ccj_register_post_type' );
add_action( 'init', 'nuno_sarmento_ccj_register_post_meta', 99 );
add_action( 'init', 'nuno_sarmento_ccj_migrate', 100 );

add_filter( 'wp_post_revision_meta_keys', 'nuno_sarmento_ccj_filter_revision_meta_keys', 100 );
add_action( '_wp_put_post_revision', 'nuno_sarmento_ccj_mark_revision', 20, 2 );
add_filter( 'add_post_metadata', 'nuno_sarmento_ccj_protect_post_code', 10, 3 );
add_filter( 'update_post_metadata', 'nuno_sarmento_ccj_protect_post_code', 10, 3 );
add_filter( 'update_post_metadata_by_mid', 'nuno_sarmento_ccj_protect_post_code_by_id', 10, 4 );
add_action( 'wp_restore_post_revision', 'nuno_sarmento_ccj_protect_code_on_restore', 9, 2 );

// 102 runs after the theme's styles and the Customizer's Additional CSS (101).
add_action( 'wp_head', 'nuno_sarmento_ccj_print_header', 102 );
add_action( 'wp_body_open', 'nuno_sarmento_ccj_print_body' );
add_action( 'wp_footer', 'nuno_sarmento_ccj_print_footer', 100 );
add_action( 'login_head', 'nuno_sarmento_ccj_print_login', 100 );
add_filter( 'block_editor_settings_all', 'nuno_sarmento_ccj_add_editor_styles', 20, 2 );

if ( is_admin() ) {
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/is-plugin-screen.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-body-class.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/get-action-url.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/redirect-with-notice.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-notice.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-header.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-select.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-warning.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-keyboard-hint.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-removable-args.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/add-menu-pages.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/add-legacy-page.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/redirect-legacy-page.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-legacy-page.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/enqueue-assets.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/get-code-editor-settings.php';

	// Snippet edit screen.
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/add-snippet-boxes.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/get-snippet-warnings.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-snippet-code-box.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-snippet-status-box.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-snippet-settings-box.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-snippet-data.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/save-snippet.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-updated-messages.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-title-placeholder.php';

	// Snippet list screen.
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-columns.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-column.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-row-actions.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-views.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-post-states.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-bulk-actions.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/filter-bulk-messages.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/handle-bulk-actions.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/set-snippet-status.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/handle-toggle.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/handle-duplicate.php';

	// Code on individual posts.
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/add-post-box.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-post-box.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/save-post-code.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/enqueue-sidebar.php';

	// Plugin pages.
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-overview-page.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-transfer-page.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/render-settings-page.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/handle-export.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/handle-import.php';
	require_once NUNO_SARMENTO_CCJ_PATH . 'admin/handle-settings.php';

	add_action( 'admin_menu', 'nuno_sarmento_ccj_add_menu_pages' );
	add_action( 'admin_menu', 'nuno_sarmento_ccj_add_legacy_page' );
	add_action( 'admin_enqueue_scripts', 'nuno_sarmento_ccj_enqueue_assets' );
	add_filter( 'admin_body_class', 'nuno_sarmento_ccj_filter_body_class' );
	add_action( 'in_admin_header', 'nuno_sarmento_ccj_render_header' );
	add_action( 'admin_notices', 'nuno_sarmento_ccj_render_notice' );
	add_filter( 'removable_query_args', 'nuno_sarmento_ccj_filter_removable_args' );

	add_action( 'add_meta_boxes_' . NUNO_SARMENTO_CCJ_POST_TYPE, 'nuno_sarmento_ccj_add_snippet_boxes' );
	add_filter( 'wp_insert_post_data', 'nuno_sarmento_ccj_filter_snippet_data', 10, 2 );
	add_action( 'save_post_' . NUNO_SARMENTO_CCJ_POST_TYPE, 'nuno_sarmento_ccj_save_snippet' );
	add_filter( 'post_updated_messages', 'nuno_sarmento_ccj_filter_updated_messages' );
	add_filter( 'enter_title_here', 'nuno_sarmento_ccj_filter_title_placeholder', 10, 2 );

	add_filter( 'manage_' . NUNO_SARMENTO_CCJ_POST_TYPE . '_posts_columns', 'nuno_sarmento_ccj_filter_columns' );
	add_action( 'manage_' . NUNO_SARMENTO_CCJ_POST_TYPE . '_posts_custom_column', 'nuno_sarmento_ccj_render_column', 10, 2 );
	add_filter( 'post_row_actions', 'nuno_sarmento_ccj_filter_row_actions', 10, 2 );
	add_filter( 'views_edit-' . NUNO_SARMENTO_CCJ_POST_TYPE, 'nuno_sarmento_ccj_filter_views' );
	add_filter( 'display_post_states', 'nuno_sarmento_ccj_filter_post_states', 10, 2 );
	add_filter( 'bulk_actions-edit-' . NUNO_SARMENTO_CCJ_POST_TYPE, 'nuno_sarmento_ccj_filter_bulk_actions' );
	add_filter( 'handle_bulk_actions-edit-' . NUNO_SARMENTO_CCJ_POST_TYPE, 'nuno_sarmento_ccj_handle_bulk_actions', 10, 3 );
	add_filter( 'bulk_post_updated_messages', 'nuno_sarmento_ccj_filter_bulk_messages', 10, 2 );
	add_action( 'admin_post_nuno_sarmento_ccj_toggle', 'nuno_sarmento_ccj_handle_toggle' );
	add_action( 'admin_post_nuno_sarmento_ccj_duplicate', 'nuno_sarmento_ccj_handle_duplicate' );

	add_action( 'add_meta_boxes', 'nuno_sarmento_ccj_add_post_box', 10, 2 );
	add_action( 'save_post', 'nuno_sarmento_ccj_save_post_code' );
	add_action( 'enqueue_block_editor_assets', 'nuno_sarmento_ccj_enqueue_sidebar' );

	add_action( 'admin_post_nuno_sarmento_ccj_export', 'nuno_sarmento_ccj_handle_export' );
	add_action( 'admin_post_nuno_sarmento_ccj_import', 'nuno_sarmento_ccj_handle_import' );
	add_action( 'admin_post_nuno_sarmento_ccj_settings', 'nuno_sarmento_ccj_handle_settings' );
}
