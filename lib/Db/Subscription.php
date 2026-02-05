<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Db;

use OCP\AppFramework\Db\Entity;

class Subscription extends Entity {
	protected string $subscriptionUuid = '';
	protected string $userId = '';
	protected int $planId = 0;
	protected string $status = 'trial';
	protected ?string $trialStartDate = null;
	protected ?string $trialEndDate = null;
	protected ?string $startDate = null;
	protected ?string $currentPeriodStart = null;
	protected ?string $currentPeriodEnd = null;
	protected ?string $canceledAt = null;
	protected ?string $endedAt = null;
	protected string $billingCycle = 'monthly';
	protected ?string $nextBillingDate = null;
	protected bool $autoRenew = true;
	protected ?string $paymentGateway = null;
	protected ?string $gatewaySubscriptionId = null;
	protected ?int $paymentMethodId = null;
	protected ?string $metadata = null;
	protected ?string $createdAt = null;
	protected ?string $updatedAt = null;

	public function getMetadataArray(): array {
		if ($this->metadata === null || $this->metadata === '') {
			return [];
		}
		$data = json_decode($this->metadata, true);
		return is_array($data) ? $data : [];
	}

	public function setMetadataArray(array $metadata): void {
		$this->metadata = json_encode($metadata);
	}
}
