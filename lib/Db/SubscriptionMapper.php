<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Db;

use OCP\AppFramework\Db\QBMapper;
use OCP\DB\QueryBuilder\IQueryBuilder;
use OCP\IDBConnection;

class SubscriptionMapper extends QBMapper {
	public function __construct(IDBConnection $db) {
		parent::__construct($db, 'lsb_subs', Subscription::class);
	}

	/** @return Subscription[] */
	public function findFiltered(array $filters, int $limit, int $offset): array {
		$qb = $this->db->getQueryBuilder();
		$qb->select('*')
			->from($this->getTableName())
			->orderBy('id', 'DESC')
			->setMaxResults($limit)
			->setFirstResult($offset);

		if (!empty($filters['user_id'])) {
			$qb->andWhere($qb->expr()->eq('user_id', $qb->createNamedParameter($filters['user_id'])));
		}
		if (!empty($filters['status'])) {
			$qb->andWhere($qb->expr()->eq('status', $qb->createNamedParameter($filters['status'])));
		}
		if (!empty($filters['plan_id'])) {
			$qb->andWhere($qb->expr()->eq('plan_id', $qb->createNamedParameter((int)$filters['plan_id'], \PDO::PARAM_INT)));
		}

		return $this->findEntities($qb);
	}

	public function countFiltered(array $filters): int {
		$qb = $this->db->getQueryBuilder();
		$qb->select($qb->createFunction('COUNT(*)'))
			->from($this->getTableName());

		if (!empty($filters['user_id'])) {
			$qb->andWhere($qb->expr()->eq('user_id', $qb->createNamedParameter($filters['user_id'])));
		}
		if (!empty($filters['status'])) {
			$qb->andWhere($qb->expr()->eq('status', $qb->createNamedParameter($filters['status'])));
		}
		if (!empty($filters['plan_id'])) {
			$qb->andWhere($qb->expr()->eq('plan_id', $qb->createNamedParameter((int)$filters['plan_id'], \PDO::PARAM_INT)));
		}

		$result = $qb->executeQuery()->fetchOne();
		return (int)$result;
	}

	public function findLatestByUserId(string $userId): ?Subscription {
		$qb = $this->db->getQueryBuilder();
		$qb->select('*')
			->from($this->getTableName())
			->where($qb->expr()->eq('user_id', $qb->createNamedParameter($userId)))
			->orderBy('id', 'DESC')
			->setMaxResults(1);

		try {
			return $this->findEntity($qb);
		} catch (\Throwable) {
			return null;
		}
	}

	/**
	 * @param string[] $userIds
	 * @return Subscription[]
	 */
	public function findLatestByUserIds(array $userIds): array {
		if ($userIds === []) {
			return [];
		}

		$qb = $this->db->getQueryBuilder();
		$qb->select('*')
			->from($this->getTableName())
			->where($qb->expr()->in('user_id', $qb->createNamedParameter($userIds, IQueryBuilder::PARAM_STR_ARRAY)))
			->orderBy('id', 'DESC');

		$all = $this->findEntities($qb);
		$latestByUser = [];
		foreach ($all as $subscription) {
			$uid = $subscription->getUserId();
			if (!isset($latestByUser[$uid])) {
				$latestByUser[$uid] = $subscription;
			}
		}

		return array_values($latestByUser);
	}
}
