<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Campetra_Shortcode_Ajax {
    public function __construct() {
        add_shortcode( 'campetra_quote_form', array( $this, 'render_form' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'wp_ajax_campetra_submit_lead', array( $this, 'handle_ajax_submission' ) );
        add_action( 'wp_ajax_nopriv_campetra_submit_lead', array( $this, 'handle_ajax_submission' ) );
    }

    public function enqueue_assets() {
        wp_enqueue_style(
            'campetra-leads-css',
            CAMPETRA_LEADS_URL . 'assets/css/plugin-style.css',
            array(),
            CAMPETRA_LEADS_VERSION
        );
        wp_enqueue_script(
            'campetra-leads-js',
            CAMPETRA_LEADS_URL . 'assets/js/form-handler.js',
            array(),
            CAMPETRA_LEADS_VERSION,
            true
        );
        wp_localize_script(
            'campetra-leads-js',
            'CampetraAjax',
            array(
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( 'campetra_lead_nonce' ),
            )
        );
    }

    public function render_form() {
        ob_start();
        ?>
        <div class="campetra-form-wrapper">
            <h3>Solicitar Proposta / Contacto Técnico</h3>
            <form id="campetra-lead-form" novalidate>
                <div class="campetra-field">
                    <label for="campetra_name">Nome Completo *</label>
                    <input type="text" id="campetra_name" name="full_name" required placeholder="Ex: João Domingues">
                </div>
                <div class="campetra-field">
                    <label for="campetra_email">Email *</label>
                    <input type="email" id="campetra_email" name="email" required placeholder="nome@empresa.pt">
                </div>
                <div class="campetra-field">
                    <label for="campetra_service">Área de Interesse *</label>
                    <select id="campetra_service" name="service_interest">
                        <option value="Website WordPress">Website WordPress / Elementor</option>
                        <option value="Loja WooCommerce">Loja Online WooCommerce</option>
                        <option value="Otimizacao SEO & Performance">Otimização SEO & Performance</option>
                        <option value="Desenvolvimento Personalizado">Plugin / Integração à Medida</option>
                    </select>
                </div>
                <div class="campetra-field">
                    <label for="campetra_message">Descrição do Projeto *</label>
                    <textarea id="campetra_message" name="message" rows="4" required placeholder="Descreva brevemente os objetivos..."></textarea>
                </div>
                <button type="submit" class="campetra-submit-btn">Enviar Pedido</button>
                <div id="campetra-form-feedback" role="status" aria-live="polite"></div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    public function handle_ajax_submission() {
        check_ajax_referer( 'campetra_lead_nonce', 'nonce' );

        $full_name = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
        $email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
        $service   = isset( $_POST['service_interest'] ) ? sanitize_text_field( wp_unslash( $_POST['service_interest'] ) ) : '';
        $message   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

        if ( empty( $full_name ) || ! is_email( $email ) || empty( $message ) ) {
            wp_send_json_error( array( 'message' => 'Por favor preencha corretamente todos os campos obrigatórios.' ), 400 );
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'campetra_leads';

        $inserted = $wpdb->insert(
            $table_name,
            array(
                'full_name'        => $full_name,
                'email'            => $email,
                'service_interest' => $service,
                'message'          => $message,
                'status'           => 'novo',
                'created_at'       => current_time( 'mysql' ),
            ),
            array( '%s', '%s', '%s', '%s', '%s', '%s' )
        );

        if ( false === $inserted ) {
            wp_send_json_error( array( 'message' => 'Erro ao guardar registo na base de dados.' ), 500 );
        }$lead_id = (int) $wpdb->insert_id;

if ( $lead_id > 0 ) {
	do_action(
		'campetra_lead_created',
		$lead_id,
		[
			'source'  => 'catalog_quote_form',
			'name'    => $full_name,
			'email'   => $email,
			'area'    => $service,
			'message' => $message,
		]
	);
}

        wp_send_json_success( array( 'message' => 'Pedido registado com sucesso! Entraremos em contacto brevemente.' ) );
    }
}
