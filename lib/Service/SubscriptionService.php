<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Service;

use DateTimeImmutable;
use OCA\SignatureBilling\Db\Plan;
use OCA\SignatureBilling\Db\Subscription;
use OCA\SignatureBilling\Db\SubscriptionMapper;
use Ramsey\Uuid\Uuid;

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

	public function createTrialForUser(string $userId, Plan $plan, int $days): ?Subscription {
		if ($plan->getId() === null) {
			return null;
		}

		$existing = $this->mapper->findLatestByUserId($userId);
		if ($existing !== null) {
			return null;
		}

		$now = new DateTimeImmutable();
		$trialEnd = $now->modify('+' . $days . ' days');
		$subscription = new Subscription();
		$subscription->setSubscriptionUuid(Uuid::uuid4()->toString());
		$subscription->setUserId($userId);
		$subscription->setPlanId((int)$plan->getId());
		$subscription->setStatus('trial');
		$subscription->setTrialStartDate($now->format('Y-m-d H:i:s'));
		$subscription->setTrialEndDate($trialEnd->format('Y-m-d H:i:s'));
		$subscription->setStartDate($now->format('Y-m-d H:i:s'));
		$subscription->setCurrentPeriodStart($now->format('Y-m-d H:i:s'));
		$subscription->setCurrentPeriodEnd($trialEnd->format('Y-m-d H:i:s'));
		$subscription->setBillingCycle('monthly');
		$subscription->setAutoRenew(false);
		$subscription->setCreatedAt($now->format('Y-m-d H:i:s'));
		$subscription->setUpdatedAt($now->format('Y-m-d H:i:s'));

		return $this->mapper->insert($subscription);
	}
}
