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

	/**
	 * @param string[] $userIds
	 * @return Subscription[]
	 */
	public function findLatestByUserIds(array $userIds): array {
		if ($userIds === []) {
			return [];
		}

		$subQb = $this->db->getQueryBuilder();
		$subQb->select('user_id')
			->addSelect($subQb->createFunction('MAX(id) AS max_id'))
			->from($this->getTableName())
			->where($subQb->expr()->in('user_id', $subQb->createNamedParameter($userIds, IQueryBuilder::PARAM_STR_ARRAY)))
			->groupBy('user_id');

		$qb = $this->db->getQueryBuilder();
		$qb->select('s.*')
			->from($this->getTableName(), 's')
			->innerJoin('s', '(' . $subQb->getSQL() . ')', 't', 's.user_id = t.user_id AND s.id = t.max_id');

		foreach ($subQb->getParameters() as $key => $value) {
			$type = $subQb->getParameterType($key);
			$qb->setParameter($key, $value, $type);
		}

		return $this->findEntities($qb);
	}
}
