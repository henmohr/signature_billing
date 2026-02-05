<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Db;

use OCP\AppFramework\Db\Entity;

class Invoice extends Entity {
	protected string $invoiceNumber = '';
	protected int $subscriptionId = 0;
	protected string $subtotal = '0.00';
	protected string $discount = '0.00';
	protected string $tax = '0.00';
	protected string $total = '0.00';
	protected string $currency = 'BRL';
	protected string $status = 'draft';
	protected ?string $issueDate = null;
	protected ?string $dueDate = null;
	protected ?string $paidAt = null;
	protected ?string $paymentGateway = null;
	protected ?string $gatewayInvoiceId = null;
	protected ?string $paymentMethod = null;
	protected ?string $items = null;
	protected ?string $pdfPath = null;
	protected ?string $notes = null;
	protected ?string $createdAt = null;
	protected ?string $updatedAt = null;

	public function getItemsArray(): array {
		if ($this->items === null || $this->items === '') {
			return [];
		}
		$data = json_decode($this->items, true);
		return is_array($data) ? $data : [];
	}

	public function setItemsArray(array $items): void {
		$this->items = json_encode($items);
	}
}
