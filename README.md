# Signature Billing

App de gerenciamento de planos, assinaturas e faturamento para o SaaS LibreSign.

## Instalar no Nextcloud (dev)
1. Copiar a pasta `signature_billing` para `apps-extra/`
2. Ativar o app: `occ app:enable signature_billing`
3. Rodar migrations: `occ migrations:execute signature_billing 0001Date20260205160000`
4. Seed de planos: `occ signature_billing:seed-plans`

## Notas de implementacao
- Campos JSON sao salvos como `text` no banco e serializados no app.
- `created_at/updated_at` devem ser preenchidos pelo app (sem defaults no schema).

## Recursos (Fase 2)
- CRUD de planos via admin
- Estruturas de assinatura, uso, invoices e metodos de pagamento
- Base para webhooks e jobs em background
