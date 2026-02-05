<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Db;

use OCP\AppFramework\Db\Entity;

class Usage extends Entity {
	protected int $subscriptionId = 0;
	protected ?string $periodStart = null;
	protected ?string $periodEnd = null;
	protected int $documentsCreated = 0;
	protected int $documentsSigned = 0;
	protected int $signaturesTotal = 0;
	protected int $storageUsedBytes = 0;
	protected int $apiCalls = 0;
	protected ?int $documentsLimit = null;
	protected ?int $signaturesLimit = null;
	protected ?int $storageLimitBytes = null;
	protected ?string $lastResetAt = null;
	protected ?string $createdAt = null;
	protected ?string $updatedAt = null;
}
