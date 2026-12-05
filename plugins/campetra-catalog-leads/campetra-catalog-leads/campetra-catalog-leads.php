<?php
/**
 * Plugin Name: CAMPETRA Catalog & Leads Manager
 * Description: Custom MySQL table, AJAX quote request shortcode [campetra_quote_form], CSRF nonce security, and Admin CSV export.
 * Version:     1.0.0
 * Author:      João Domingues
 * Text Domain: campetra-leads
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CAMPETRA_LEADS_VERSION', '1.0.0' );
define( 'CAMPETRA_LEADS_PATH', plugin_dir_path( __FILE__ ) );
define( 'CAMPETRA_LEADS_URL', plugin_dir_url( __FILE__ ) );

require_once CAMPETRA_LEADS_PATH . 'includes/class-db-installer.php';
require_once CAMPETRA_LEADS_PATH . 'includes/class-shortcode-ajax.php';
require_once CAMPETRA_LEADS_PATH . 'includes/class-admin-dashboard.php';

register_activation_hook( __FILE__, array( 'Campetra_DB_Installer', 'install' ) );

add_action( 'plugins_loaded', function () {
    new Campetra_Shortcode_Ajax();
    if ( is_admin() ) {
        new Campetra_Admin_Dashboard();
    }
} );
