<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Service;

use OCA\SignatureBilling\Db\SubscriptionMapper;

class SubscriptionService {
	public function __construct(private SubscriptionMapper $mapper) {
	}

	public function listFiltered(array $filters, int $limit, int $offset): array {
		return $this->mapper->findFiltered($filters, $limit, $offset);
	}

	public function countFiltered(array $filters): int {
		return $this->mapper->countFiltered($filters);
	}

	/**
	 * @param string[] $userIds
	 */
	public function findLatestByUserIds(array $userIds): array {
		return $this->mapper->findLatestByUserIds($userIds);
	}
}
