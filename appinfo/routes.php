<?php

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
return [
	'routes' => [
		['name' => 'subscription#index', 'url' => '/subscriptions', 'verb' => 'GET'],
		['name' => 'subscription#show', 'url' => '/subscriptions/{id}', 'verb' => 'GET'],
		['name' => 'subscription#upgrade', 'url' => '/subscriptions/{id}/upgrade', 'verb' => 'POST'],
		['name' => 'subscription#downgrade', 'url' => '/subscriptions/{id}/downgrade', 'verb' => 'POST'],
		['name' => 'subscription#usage', 'url' => '/subscriptions/usage', 'verb' => 'GET'],
		['name' => 'subscription#billing', 'url' => '/subscriptions/billing', 'verb' => 'GET'],
		['name' => 'subscription#upgradePage', 'url' => '/subscriptions/upgrade', 'verb' => 'GET'],

		['name' => 'billing#paymentMethods', 'url' => '/billing/payment-methods', 'verb' => 'GET'],
		['name' => 'billing#addPaymentMethod', 'url' => '/billing/payment-methods', 'verb' => 'POST'],
		['name' => 'billing#removePaymentMethod', 'url' => '/billing/payment-methods/{id}', 'verb' => 'DELETE'],

		['name' => 'admin#plans', 'url' => '/admin/plans', 'verb' => 'GET'],
		['name' => 'admin#savePlan', 'url' => '/admin/plans', 'verb' => 'POST'],
		['name' => 'admin#deletePlan', 'url' => '/admin/plans/{id}', 'verb' => 'POST'],
		['name' => 'admin#subscriptions', 'url' => '/admin/subscriptions', 'verb' => 'GET'],
		['name' => 'admin#analytics', 'url' => '/admin/analytics', 'verb' => 'GET'],

		['name' => 'webhook#handle', 'url' => '/webhooks/{gateway}', 'verb' => 'POST'],
	],
];
