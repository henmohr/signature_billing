<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Db;

use OCP\AppFramework\Db\Entity;

class PaymentMethod extends Entity {
	protected string $userId = '';
	protected string $type = '';
	protected string $gateway = '';
	protected ?string $gatewayPaymentMethodId = null;
	protected ?string $cardBrand = null;
	protected ?string $cardLast4 = null;
	protected ?int $cardExpMonth = null;
	protected ?int $cardExpYear = null;
	protected bool $isDefault = false;
	protected bool $isActive = true;
	protected ?string $createdAt = null;
	protected ?string $updatedAt = null;
}
