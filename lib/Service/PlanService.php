<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Service;

use OCA\SignatureBilling\Db\Plan;
use OCA\SignatureBilling\Db\PlanMapper;
use OCP\AppFramework\Db\DoesNotExistException;
use OCP\AppFramework\Db\MultipleObjectsReturnedException;

class PlanService {
	public function __construct(private PlanMapper $mapper) {
	}

	/** @return Plan[] */
	public function listAll(): array {
		return $this->mapper->findAll();
	}

	public function find(int $id): Plan {
		try {
			return $this->mapper->find($id);
		} catch (DoesNotExistException|MultipleObjectsReturnedException $e) {
			throw $e;
		}
	}

	public function save(array $data): Plan {
		$plan = new Plan();
		if (!empty($data['id'])) {
			$plan->setId((int)$data['id']);
		}
		$plan->setPlanCode((string)($data['plan_code'] ?? ''));
		$plan->setName((string)($data['name'] ?? ''));
		$plan->setDescription((string)($data['description'] ?? ''));
		$plan->setPriceMonthly((string)($data['price_monthly'] ?? '0.00'));
		$plan->setPriceYearly((string)($data['price_yearly'] ?? ''));
		$plan->setCurrency((string)($data['currency'] ?? 'BRL'));
		$plan->setDocumentsLimit((int)($data['documents_limit'] ?? 0));
		$plan->setSignaturesPerDocumentLimit((int)($data['signatures_per_document_limit'] ?? 0));
		$plan->setSignaturesTotalLimit((int)($data['signatures_total_limit'] ?? 0));
		$plan->setStorageLimitGb((int)($data['storage_limit_gb'] ?? 0));
		$plan->setUsersLimit((int)($data['users_limit'] ?? 1));
		$plan->setApiCallsLimit((int)($data['api_calls_limit'] ?? 0));
		$plan->setFeatures((string)($data['features'] ?? ''));
		$plan->setTrialDays((int)($data['trial_days'] ?? 0));
		$plan->setIsActive(!empty($data['is_active']));
		$plan->setIsVisible(!empty($data['is_visible']));
		$plan->setDisplayOrder((int)($data['display_order'] ?? 0));

		if ($plan->getId() !== null) {
			return $this->mapper->update($plan);
		}

		return $this->mapper->insert($plan);
	}

	public function delete(int $id): void {
		$plan = $this->mapper->find($id);
		$this->mapper->delete($plan);
	}
}
