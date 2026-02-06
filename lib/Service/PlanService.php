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
use DateTimeImmutable;
use InvalidArgumentException;

class PlanService {
	public function __construct(private PlanMapper $mapper) {
	}

	/** @return Plan[] */
	public function listAll(): array {
		return $this->mapper->findAll();
	}

	/** @return Plan[] */
	public function listPaged(int $limit, int $offset): array {
		return $this->mapper->findPaged($limit, $offset);
	}

	public function countAll(): int {
		return $this->mapper->countAll();
	}

	public function find(int $id): Plan {
		try {
			return $this->mapper->find($id);
		} catch (DoesNotExistException|MultipleObjectsReturnedException $e) {
			throw $e;
		}
	}

	public function findByPlanCode(string $planCode): ?Plan {
		return $this->mapper->findByPlanCode($planCode);
	}

	public function save(array $data): Plan {
		$plan = new Plan();
		if (!empty($data['id'])) {
			$plan->setId((int)$data['id']);
		}
		$now = (new DateTimeImmutable())->format('Y-m-d H:i:s');
		$planCode = trim((string)($data['plan_code'] ?? ''));
		if ($planCode === '') {
			throw new InvalidArgumentException('Codigo do plano obrigatorio.');
		}
		$existing = $this->mapper->findByPlanCode($planCode);
		if ($existing !== null && $existing->getId() !== $plan->getId()) {
			throw new InvalidArgumentException('Codigo do plano ja existe.');
		}

		$name = trim((string)($data['name'] ?? ''));
		if ($name === '') {
			throw new InvalidArgumentException('Nome do plano obrigatorio.');
		}

		$plan->setPlanCode($planCode);
		$plan->setName($name);
		$plan->setDescription((string)($data['description'] ?? ''));
		$plan->setPriceMonthly($this->normalizeMoney($data['price_monthly'] ?? '0.00', 'Preco mensal'));
		$plan->setPriceYearly($this->normalizeOptionalMoney($data['price_yearly'] ?? '', 'Preco anual'));
		$currency = strtoupper(trim((string)($data['currency'] ?? 'BRL')));
		if (strlen($currency) !== 3) {
			throw new InvalidArgumentException('Moeda invalida.');
		}
		$plan->setCurrency($currency);
		$plan->setDocumentsLimit($this->ensureNonNegativeInt($data['documents_limit'] ?? 0, 'Limite de documentos'));
		$plan->setSignaturesPerDocumentLimit($this->ensureNonNegativeInt($data['signatures_per_document_limit'] ?? 0, 'Limite de assinaturas por documento'));
		$plan->setSignaturesTotalLimit($this->ensureNonNegativeInt($data['signatures_total_limit'] ?? 0, 'Limite total de assinaturas'));
		$plan->setStorageLimitGb($this->ensureNonNegativeInt($data['storage_limit_gb'] ?? 0, 'Limite de armazenamento'));
		$plan->setUsersLimit($this->ensureNonNegativeInt($data['users_limit'] ?? 1, 'Limite de usuarios'));
		$plan->setApiCallsLimit($this->ensureNonNegativeInt($data['api_calls_limit'] ?? 0, 'Limite de API calls'));
		$plan->setFeatures((string)($data['features'] ?? ''));
		$plan->setTrialDays($this->ensureNonNegativeInt($data['trial_days'] ?? 0, 'Trial'));
		$plan->setIsActive(!empty($data['is_active']));
		$plan->setIsVisible(!empty($data['is_visible']));
		$plan->setDisplayOrder($this->ensureNonNegativeInt($data['display_order'] ?? 0, 'Ordem'));

		if ($plan->getId() !== null) {
			$plan->setUpdatedAt($now);
			return $this->mapper->update($plan);
		}

		$plan->setCreatedAt($now);
		$plan->setUpdatedAt($now);
		return $this->mapper->insert($plan);
	}

	public function delete(int $id): void {
		$plan = $this->mapper->find($id);
		$this->mapper->delete($plan);
	}

	public function prepareDuplicate(Plan $source): Plan {
		$plan = new Plan();
		$plan->setPlanCode($source->getPlanCode() . '_copy');
		$plan->setName($source->getName() . ' (copia)');
		$plan->setDescription($source->getDescription());
		$plan->setPriceMonthly($source->getPriceMonthly());
		$plan->setPriceYearly($source->getPriceYearly());
		$plan->setCurrency($source->getCurrency());
		$plan->setDocumentsLimit($source->getDocumentsLimit());
		$plan->setSignaturesPerDocumentLimit($source->getSignaturesPerDocumentLimit());
		$plan->setSignaturesTotalLimit($source->getSignaturesTotalLimit());
		$plan->setStorageLimitGb($source->getStorageLimitGb());
		$plan->setUsersLimit($source->getUsersLimit());
		$plan->setApiCallsLimit($source->getApiCallsLimit());
		$plan->setFeatures($source->getFeatures());
		$plan->setTrialDays($source->getTrialDays());
		$plan->setIsActive($source->getIsActive());
		$plan->setIsVisible($source->getIsVisible());
		$plan->setDisplayOrder($source->getDisplayOrder());
		return $plan;
	}

	private function normalizeMoney(mixed $value, string $label): string {
		$raw = trim((string)$value);
		$raw = str_replace(',', '.', $raw);
		if ($raw === '' || !is_numeric($raw)) {
			throw new InvalidArgumentException($label . ' invalido.');
		}
		$amount = (float)$raw;
		if ($amount < 0) {
			throw new InvalidArgumentException($label . ' nao pode ser negativo.');
		}
		return number_format($amount, 2, '.', '');
	}

	private function normalizeOptionalMoney(mixed $value, string $label): ?string {
		$raw = trim((string)$value);
		if ($raw === '') {
			return null;
		}
		return $this->normalizeMoney($raw, $label);
	}

	private function ensureNonNegativeInt(mixed $value, string $label): int {
		$int = (int)$value;
		if ($int < 0) {
			throw new InvalidArgumentException($label . ' nao pode ser negativo.');
		}
		return $int;
	}

	public function seedDefaults(): int {
		$defaults = [
			[
				'plan_code' => 'trial',
				'name' => 'Trial',
				'description' => 'Acesso gratuito por tempo limitado.',
				'price_monthly' => '0.00',
				'price_yearly' => '0.00',
				'currency' => 'BRL',
				'documents_limit' => 10,
				'signatures_per_document_limit' => 2,
				'signatures_total_limit' => 0,
				'storage_limit_gb' => 1,
				'users_limit' => 1,
				'api_calls_limit' => 0,
				'trial_days' => 30,
				'is_active' => true,
				'is_visible' => false,
				'display_order' => 0,
				'features' => json_encode([
					'api_access' => false,
					'webhooks' => false,
					'whitelabel' => false,
					'priority_support' => false,
				]),
			],
			[
				'plan_code' => 'basic',
				'name' => 'Basico',
				'description' => 'Plano inicial para equipes pequenas.',
				'price_monthly' => '29.00',
				'price_yearly' => '290.00',
				'currency' => 'BRL',
				'documents_limit' => 50,
				'signatures_per_document_limit' => 2,
				'signatures_total_limit' => 0,
				'storage_limit_gb' => 5,
				'users_limit' => 1,
				'api_calls_limit' => 0,
				'trial_days' => 7,
				'is_active' => true,
				'is_visible' => true,
				'display_order' => 1,
				'features' => json_encode([
					'api_access' => false,
					'webhooks' => false,
					'whitelabel' => false,
					'priority_support' => false,
				]),
			],
			[
				'plan_code' => 'professional',
				'name' => 'Profissional',
				'description' => 'Plano recomendado para equipes em crescimento.',
				'price_monthly' => '79.00',
				'price_yearly' => '790.00',
				'currency' => 'BRL',
				'documents_limit' => 0,
				'signatures_per_document_limit' => 5,
				'signatures_total_limit' => 0,
				'storage_limit_gb' => 50,
				'users_limit' => 5,
				'api_calls_limit' => 100000,
				'trial_days' => 14,
				'is_active' => true,
				'is_visible' => true,
				'display_order' => 2,
				'features' => json_encode([
					'api_access' => true,
					'webhooks' => true,
					'whitelabel' => false,
					'priority_support' => true,
				]),
			],
			[
				'plan_code' => 'enterprise',
				'name' => 'Empresarial',
				'description' => 'Plano customizado para grandes operacoes.',
				'price_monthly' => '0.00',
				'price_yearly' => '0.00',
				'currency' => 'BRL',
				'documents_limit' => 0,
				'signatures_per_document_limit' => 0,
				'signatures_total_limit' => 0,
				'storage_limit_gb' => 0,
				'users_limit' => 0,
				'api_calls_limit' => 0,
				'trial_days' => 0,
				'is_active' => true,
				'is_visible' => true,
				'display_order' => 3,
				'features' => json_encode([
					'api_access' => true,
					'webhooks' => true,
					'whitelabel' => true,
					'priority_support' => true,
				]),
			],
		];

		$created = 0;
		foreach ($defaults as $planData) {
			if ($this->mapper->findByPlanCode($planData['plan_code']) === null) {
				$this->save($planData);
				$created++;
			}
		}

		return $created;
	}
}
