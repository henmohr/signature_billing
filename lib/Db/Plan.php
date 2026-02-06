<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Db;

use OCP\AppFramework\Db\Entity;

class Plan extends Entity {
	protected string $planCode = '';
	protected string $name = '';
	protected ?string $description = null;
	protected string $priceMonthly = '0.00';
	protected ?string $priceYearly = null;
	protected string $currency = 'BRL';
	protected int $documentsLimit = 0;
	protected int $signaturesPerDocumentLimit = 0;
	protected int $signaturesTotalLimit = 0;
	protected int $storageLimitGb = 5;
	protected int $usersLimit = 1;
	protected int $apiCallsLimit = 0;
	protected ?string $features = null;
	protected int $trialDays = 0;
	protected bool $isActive = true;
	protected bool $isVisible = true;
	protected int $displayOrder = 0;
	protected ?string $createdAt = null;
	protected ?string $updatedAt = null;

	public function setPriceMonthly(string $priceMonthly): void {
		// Ensure the field is always marked as updated, even for 0.00 defaults.
		$this->markFieldUpdated('priceMonthly');
		$this->priceMonthly = $priceMonthly;
	}

	public function getFeaturesArray(): array {
		if ($this->features === null || $this->features === '') {
			return [];
		}
		$data = json_decode($this->features, true);
		return is_array($data) ? $data : [];
	}

	public function setFeaturesArray(array $features): void {
		$this->features = json_encode($features);
	}
}
