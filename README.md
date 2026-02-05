# Signature Billing

App de gerenciamento de planos, assinaturas e faturamento para o SaaS LibreSign.

## Instalar no Nextcloud (dev)
1. Copiar a pasta `signature_billing` para `apps-extra/`
2. Ativar o app: `occ app:enable signature_billing`
3. Rodar migrações: `occ migrations:status signature_billing`

## Recursos (Fase 2)
- CRUD de planos via admin
- Estruturas de assinatura, uso, invoices e metodos de pagamento
- Base para webhooks e jobs em background
