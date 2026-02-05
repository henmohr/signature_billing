<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Db;

use OCP\AppFramework\Db\QBMapper;
use OCP\IDBConnection;

class PlanMapper extends QBMapper {
	public function __construct(IDBConnection $db) {
		parent::__construct($db, 'libresign_plans', Plan::class);
	}

	public function findByPlanCode(string $planCode): ?Plan {
		$qb = $this->db->getQueryBuilder();
		$qb->select('*')
			->from($this->getTableName())
			->where($qb->expr()->eq('plan_code', $qb->createNamedParameter($planCode)))
			->setMaxResults(1);

		try {
			return $this->findEntity($qb);
		} catch (\Throwable) {
			return null;
		}
	}
}
