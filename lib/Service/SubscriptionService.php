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
use OCP\Security\ISecureRandom;

class SubscriptionService {
	public function __construct(
		private SubscriptionMapper $mapper,
		private ISecureRandom $random
	) {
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
		$subscription->setSubscriptionUuid($this->generateUuid());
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

	public function ensureTrialStatus(string $userId): ?Subscription {
		$subscription = $this->mapper->findLatestByUserId($userId);
		if ($subscription === null) {
			return null;
		}

		if ($subscription->getStatus() !== 'trial') {
			return $subscription;
		}

		$trialEnd = $subscription->getTrialEndDate();
		if ($trialEnd === null || $trialEnd === '') {
			return $subscription;
		}

		try {
			$trialEndDate = new DateTimeImmutable($trialEnd);
		} catch (\Throwable) {
			return $subscription;
		}

		$now = new DateTimeImmutable();
		if ($trialEndDate <= $now) {
			$subscription->setStatus('expired');
			$subscription->setEndedAt($now->format('Y-m-d H:i:s'));
			$subscription->setUpdatedAt($now->format('Y-m-d H:i:s'));
			$subscription = $this->mapper->update($subscription);
		}

		return $subscription;
	}

	private function generateUuid(): string {
		$hex = $this->random->generate(32, '0123456789abcdef');
		$hex[12] = '4';
		$hex[16] = dechex((hexdec($hex[16]) & 0x3) | 0x8);
		return sprintf(
			'%s-%s-%s-%s-%s',
			substr($hex, 0, 8),
			substr($hex, 8, 4),
			substr($hex, 12, 4),
			substr($hex, 16, 4),
			substr($hex, 20, 12)
		);
	}
}
