<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

class Version0001Date20260205160000 extends SimpleMigrationStep {
	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options): ISchemaWrapper {
		/** @var ISchemaWrapper $schema */
		$schema = $schemaClosure();

		if (!$schema->hasTable('libresign_plans')) {
			$table = $schema->createTable('libresign_plans');
			$table->addColumn('id', 'integer', ['autoincrement' => true, 'notnull' => true]);
			$table->addColumn('plan_code', 'string', ['length' => 50, 'notnull' => true]);
			$table->addColumn('name', 'string', ['length' => 100, 'notnull' => true]);
			$table->addColumn('description', 'text', ['notnull' => false]);
			$table->addColumn('price_monthly', 'decimal', ['precision' => 10, 'scale' => 2, 'notnull' => true]);
			$table->addColumn('price_yearly', 'decimal', ['precision' => 10, 'scale' => 2, 'notnull' => false]);
			$table->addColumn('currency', 'string', ['length' => 3, 'notnull' => true, 'default' => 'BRL']);
			$table->addColumn('documents_limit', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('signatures_per_document_limit', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('signatures_total_limit', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('storage_limit_gb', 'integer', ['notnull' => true, 'default' => 5]);
			$table->addColumn('users_limit', 'integer', ['notnull' => true, 'default' => 1]);
			$table->addColumn('api_calls_limit', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('features', 'text', ['notnull' => false]);
			$table->addColumn('trial_days', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('is_active', 'boolean', ['notnull' => true, 'default' => true]);
			$table->addColumn('is_visible', 'boolean', ['notnull' => true, 'default' => true]);
			$table->addColumn('display_order', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('created_at', 'datetime', ['notnull' => false]);
			$table->addColumn('updated_at', 'datetime', ['notnull' => false]);
			$table->setPrimaryKey(['id'], 'pk_lsb_plans');
			$table->addUniqueIndex(['plan_code'], 'uq_lsb_plans_code');
			$table->addIndex(['is_active'], 'idx_lsb_plans_active');
			$table->addIndex(['display_order'], 'idx_lsb_plans_order');
		}

		if (!$schema->hasTable('libresign_subscriptions')) {
			$table = $schema->createTable('libresign_subscriptions');
			$table->addColumn('id', 'integer', ['autoincrement' => true, 'notnull' => true]);
			$table->addColumn('subscription_uuid', 'string', ['length' => 36, 'notnull' => true]);
			$table->addColumn('user_id', 'string', ['length' => 64, 'notnull' => true]);
			$table->addColumn('plan_id', 'integer', ['notnull' => true]);
			$table->addColumn('status', 'string', ['length' => 20, 'notnull' => true]);
			$table->addColumn('trial_start_date', 'datetime', ['notnull' => false]);
			$table->addColumn('trial_end_date', 'datetime', ['notnull' => false]);
			$table->addColumn('start_date', 'datetime', ['notnull' => true]);
			$table->addColumn('current_period_start', 'datetime', ['notnull' => true]);
			$table->addColumn('current_period_end', 'datetime', ['notnull' => true]);
			$table->addColumn('canceled_at', 'datetime', ['notnull' => false]);
			$table->addColumn('ended_at', 'datetime', ['notnull' => false]);
			$table->addColumn('billing_cycle', 'string', ['length' => 10, 'notnull' => true]);
			$table->addColumn('next_billing_date', 'datetime', ['notnull' => false]);
			$table->addColumn('auto_renew', 'boolean', ['notnull' => true, 'default' => true]);
			$table->addColumn('payment_gateway', 'string', ['length' => 50, 'notnull' => false]);
			$table->addColumn('gateway_subscription_id', 'string', ['length' => 255, 'notnull' => false]);
			$table->addColumn('payment_method_id', 'integer', ['notnull' => false]);
			$table->addColumn('metadata', 'text', ['notnull' => false]);
			$table->addColumn('created_at', 'datetime', ['notnull' => false]);
			$table->addColumn('updated_at', 'datetime', ['notnull' => false]);
			$table->setPrimaryKey(['id'], 'pk_lsb_subs');
			$table->addUniqueIndex(['subscription_uuid'], 'uq_lsb_subs_uuid');
			$table->addIndex(['user_id'], 'idx_lsb_subs_user');
			$table->addIndex(['plan_id'], 'idx_lsb_subs_plan');
			$table->addIndex(['status'], 'idx_lsb_subs_status');
			$table->addIndex(['next_billing_date'], 'idx_lsb_subs_nextbill');
			$table->addIndex(['gateway_subscription_id'], 'idx_lsb_subs_gateway');
			$table->addIndex(['payment_method_id'], 'idx_lsb_subs_paymethod');
		}

		if (!$schema->hasTable('libresign_usage_tracking')) {
			$table = $schema->createTable('libresign_usage_tracking');
			$table->addColumn('id', 'integer', ['autoincrement' => true, 'notnull' => true]);
			$table->addColumn('subscription_id', 'integer', ['notnull' => true]);
			$table->addColumn('period_start', 'datetime', ['notnull' => true]);
			$table->addColumn('period_end', 'datetime', ['notnull' => true]);
			$table->addColumn('documents_created', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('documents_signed', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('signatures_total', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('storage_used_bytes', 'bigint', ['notnull' => true, 'default' => 0]);
			$table->addColumn('api_calls', 'integer', ['notnull' => true, 'default' => 0]);
			$table->addColumn('documents_limit', 'integer', ['notnull' => false]);
			$table->addColumn('signatures_limit', 'integer', ['notnull' => false]);
			$table->addColumn('storage_limit_bytes', 'bigint', ['notnull' => false]);
			$table->addColumn('last_reset_at', 'datetime', ['notnull' => false]);
			$table->addColumn('created_at', 'datetime', ['notnull' => false]);
			$table->addColumn('updated_at', 'datetime', ['notnull' => false]);
			$table->setPrimaryKey(['id'], 'pk_lsb_usage');
			$table->addUniqueIndex(['subscription_id', 'period_start'], 'uq_lsb_usage_period');
			$table->addIndex(['subscription_id'], 'idx_lsb_usage_sub');
		}

		if (!$schema->hasTable('libresign_invoices')) {
			$table = $schema->createTable('libresign_invoices');
			$table->addColumn('id', 'integer', ['autoincrement' => true, 'notnull' => true]);
			$table->addColumn('invoice_number', 'string', ['length' => 50, 'notnull' => true]);
			$table->addColumn('subscription_id', 'integer', ['notnull' => true]);
			$table->addColumn('subtotal', 'decimal', ['precision' => 10, 'scale' => 2, 'notnull' => true]);
			$table->addColumn('discount', 'decimal', ['precision' => 10, 'scale' => 2, 'notnull' => true, 'default' => 0]);
			$table->addColumn('tax', 'decimal', ['precision' => 10, 'scale' => 2, 'notnull' => true, 'default' => 0]);
			$table->addColumn('total', 'decimal', ['precision' => 10, 'scale' => 2, 'notnull' => true]);
			$table->addColumn('currency', 'string', ['length' => 3, 'notnull' => true, 'default' => 'BRL']);
			$table->addColumn('status', 'string', ['length' => 20, 'notnull' => true]);
			$table->addColumn('issue_date', 'datetime', ['notnull' => true]);
			$table->addColumn('due_date', 'datetime', ['notnull' => true]);
			$table->addColumn('paid_at', 'datetime', ['notnull' => false]);
			$table->addColumn('payment_gateway', 'string', ['length' => 50, 'notnull' => false]);
			$table->addColumn('gateway_invoice_id', 'string', ['length' => 255, 'notnull' => false]);
			$table->addColumn('payment_method', 'string', ['length' => 50, 'notnull' => false]);
			$table->addColumn('items', 'text', ['notnull' => false]);
			$table->addColumn('pdf_path', 'string', ['length' => 255, 'notnull' => false]);
			$table->addColumn('notes', 'text', ['notnull' => false]);
			$table->addColumn('created_at', 'datetime', ['notnull' => false]);
			$table->addColumn('updated_at', 'datetime', ['notnull' => false]);
			$table->setPrimaryKey(['id'], 'pk_lsb_invoices');
			$table->addUniqueIndex(['invoice_number'], 'uq_lsb_inv_number');
			$table->addIndex(['subscription_id'], 'idx_lsb_inv_sub');
			$table->addIndex(['status'], 'idx_lsb_inv_status');
			$table->addIndex(['due_date'], 'idx_lsb_inv_due');
			$table->addIndex(['gateway_invoice_id'], 'idx_lsb_inv_gateway');
		}

		if (!$schema->hasTable('libresign_payment_methods')) {
			$table = $schema->createTable('libresign_payment_methods');
			$table->addColumn('id', 'integer', ['autoincrement' => true, 'notnull' => true]);
			$table->addColumn('user_id', 'string', ['length' => 64, 'notnull' => true]);
			$table->addColumn('type', 'string', ['length' => 20, 'notnull' => true]);
			$table->addColumn('gateway', 'string', ['length' => 50, 'notnull' => true]);
			$table->addColumn('gateway_payment_method_id', 'string', ['length' => 255, 'notnull' => false]);
			$table->addColumn('card_brand', 'string', ['length' => 50, 'notnull' => false]);
			$table->addColumn('card_last4', 'string', ['length' => 4, 'notnull' => false]);
			$table->addColumn('card_exp_month', 'integer', ['notnull' => false]);
			$table->addColumn('card_exp_year', 'integer', ['notnull' => false]);
			$table->addColumn('is_default', 'boolean', ['notnull' => true, 'default' => false]);
			$table->addColumn('is_active', 'boolean', ['notnull' => true, 'default' => true]);
			$table->addColumn('created_at', 'datetime', ['notnull' => false]);
			$table->addColumn('updated_at', 'datetime', ['notnull' => false]);
			$table->setPrimaryKey(['id'], 'pk_lsb_paymethod');
			$table->addIndex(['user_id'], 'idx_lsb_pay_user');
			$table->addIndex(['is_default'], 'idx_lsb_pay_default');
			$table->addIndex(['gateway_payment_method_id'], 'idx_lsb_pay_gateway');
		}

		if (!$schema->hasTable('libresign_subscription_history')) {
			$table = $schema->createTable('libresign_subscription_history');
			$table->addColumn('id', 'integer', ['autoincrement' => true, 'notnull' => true]);
			$table->addColumn('subscription_id', 'integer', ['notnull' => true]);
			$table->addColumn('event_type', 'string', ['length' => 20, 'notnull' => true]);
			$table->addColumn('old_plan_id', 'integer', ['notnull' => false]);
			$table->addColumn('new_plan_id', 'integer', ['notnull' => false]);
			$table->addColumn('old_status', 'string', ['length' => 50, 'notnull' => false]);
			$table->addColumn('new_status', 'string', ['length' => 50, 'notnull' => false]);
			$table->addColumn('amount', 'decimal', ['precision' => 10, 'scale' => 2, 'notnull' => false]);
			$table->addColumn('description', 'text', ['notnull' => false]);
			$table->addColumn('metadata', 'text', ['notnull' => false]);
			$table->addColumn('created_at', 'datetime', ['notnull' => false]);
			$table->setPrimaryKey(['id'], 'pk_lsb_hist');
			$table->addIndex(['subscription_id'], 'idx_lsb_hist_sub');
			$table->addIndex(['event_type'], 'idx_lsb_hist_event');
			$table->addIndex(['created_at'], 'idx_lsb_hist_created');
		}

		return $schema;
	}
}
