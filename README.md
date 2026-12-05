# CAMPETRA WP Platform Suite - Tema Filho, CPT, Leads & Seguranca

Solucao modular construida sobre **WordPress** e **Hello Elementor** com captura assincrona de pedidos via AJAX, validacao e nonces, persistencia em tabela MySQL propria ($wpdb), exportacao CSV, disparo do hook campetra_lead_created e hardening base via mu-plugins.

## Estrutura

- plugins/campetra-catalog-leads/ - Formulario AJAX [campetra_quote_form], tabela MySQL, gestao no WP Admin e exportacao .csv.
- 	hemes/campetra-child-theme/ - Personalizacoes sobre Hello Elementor (quando presente).
- mu-plugins/campetra-hardening.php - Bloqueio de edicao de ficheiros no painel e desativacao de XML-RPC.
