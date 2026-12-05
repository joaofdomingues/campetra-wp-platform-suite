<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Campetra_DB_Installer {
    public static function install() {
        global $wpdb;
        $table_name      = $wpdb->prefix . 'campetra_leads';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table_name} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            full_name VARCHAR(120) NOT NULL,
            email VARCHAR(150) NOT NULL,
            service_interest VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            status VARCHAR(30) NOT NULL DEFAULT 'novo',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY status_idx (status),
            KEY created_idx (created_at)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
        update_option( 'campetra_leads_db_version', CAMPETRA_LEADS_VERSION );
    }
}
