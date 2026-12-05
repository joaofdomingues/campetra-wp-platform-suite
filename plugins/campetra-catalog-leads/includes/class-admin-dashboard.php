<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Campetra_Admin_Dashboard {
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'register_menu' ) );
        add_action( 'admin_init', array( $this, 'maybe_export_csv' ) );
    }

    public function register_menu() {
        add_menu_page(
            'CAMPETRA Pedidos',
            'CAMPETRA Pedidos',
            'manage_options',
            'campetra-leads',
            array( $this, 'render_admin_page' ),
            'dashicons-email-alt',
            26
        );
    }

    public function maybe_export_csv() {
        if ( ! isset( $_GET['page'], $_GET['export_csv'] ) || 'campetra-leads' !== $_GET['page'] ) {
            return;
        }
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        check_admin_referer( 'campetra_export_csv_nonce' );

        global $wpdb;
        $table_name = $wpdb->prefix . 'campetra_leads';
        $rows       = $wpdb->get_results( "SELECT id, full_name, email, service_interest, message, status, created_at FROM {$table_name} ORDER BY created_at DESC", ARRAY_A );

        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=campetra-leads-' . gmdate( 'Y-m-d' ) . '.csv' );

        $output = fopen( 'php://output', 'w' );
        fputcsv( $output, array( 'ID', 'Nome', 'Email', 'Area', 'Mensagem', 'Estado', 'Data' ) );
        foreach ( $rows as $row ) {
            fputcsv( $output, $row );
        }
        fclose( $output );
        exit;
    }

    public function render_admin_page() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'campetra_leads';
        $leads      = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY created_at DESC LIMIT 100" );
        $export_url = wp_nonce_url( admin_url( 'admin.php?page=campetra-leads&export_csv=1' ), 'campetra_export_csv_nonce' );
        ?>
        <div class="wrap">
            <h1>Pedidos Recebidos — CAMPETRA FIID</h1>
            <p><a href="<?php echo esc_url( $export_url ); ?>" class="button button-primary">Exportar CSV</a></p>
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Área</th>
                        <th>Mensagem</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $leads ) ) : ?>
                        <tr><td colspan="6">Ainda não existem pedidos registados.</td></tr>
                    <?php else : ?>
                        <?php foreach ( $leads as $lead ) : ?>
                            <tr>
                                <td><?php echo esc_html( $lead->id ); ?></td>
                                <td><?php echo esc_html( $lead->full_name ); ?></td>
                                <td><?php echo esc_html( $lead->email ); ?></td>
                                <td><?php echo esc_html( $lead->service_interest ); ?></td>
                                <td><?php echo esc_html( $lead->message ); ?></td>
                                <td><?php echo esc_html( $lead->created_at ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
