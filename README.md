# CAMPETRA WP Platform Suite â€” Tema Filho, CPT, Leads & SeguranÃ§a

SoluÃ§Ã£o modular construÃ­da sobre **WordPress** e **Hello Elementor** com captura assÃ­ncrona de pedidos via AJAX, persistÃªncia em tabela MySQL prÃ³pria (`$wpdb`), exportaÃ§Ã£o CSV, disparo do hook `campetra_lead_created` e *hardening* base via `mu-plugins`.

## Estrutura

- `plugins/campetra-catalog-leads/` â€” FormulÃ¡rio AJAX `[campetra_quote_form]`, tabela MySQL, gestÃ£o no WP Admin e exportaÃ§Ã£o `.csv`.
- `themes/campetra-child-theme/` â€” PersonalizaÃ§Ãµes sobre *Hello Elementor* (quando presente).
- `mu-plugins/campetra-hardening.php` â€” Bloqueio de ediÃ§Ã£o de ficheiros no painel e desativaÃ§Ã£o de XML-RPC.
