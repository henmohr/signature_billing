<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Controller;

use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\AppFramework\Http\RedirectResponse;
use OCP\AppFramework\Http\Attribute\AdminRequired;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use OCP\IRequest;
use OCP\IUserManager;
use OCA\SignatureBilling\Service\PlanService;
use OCA\SignatureBilling\Service\SubscriptionService;
use InvalidArgumentException;

class AdminController extends Controller {
	public function __construct(
		string $appName,
		IRequest $request,
		private IUserManager $userManager,
		private PlanService $planService,
		private SubscriptionService $subscriptionService
	) {
		parent::__construct($appName, $request);
	}

	#[AdminRequired]
	#[NoCSRFRequired]
	public function plans(): TemplateResponse {
		$perPage = 10;
		$page = max(1, (int)$this->request->getParam('page'));
		$total = $this->planService->countAll();
		$totalPages = max(1, (int)ceil($total / $perPage));
		if ($page > $totalPages) {
			$page = $totalPages;
		}
		$plans = $this->planService->listPaged($perPage, ($page - 1) * $perPage);
		$editId = (int)$this->request->getParam('edit_id');
		$duplicateId = (int)$this->request->getParam('duplicate_id');
		$editPlan = null;
		$flash = null;
		$msg = (string)$this->request->getParam('msg');
		$type = (string)$this->request->getParam('type');
		if ($msg !== '') {
			$flash = ['type' => $type ?: 'info', 'message' => $msg];
		}
		if ($editId > 0) {
			try {
				$editPlan = $this->planService->find($editId);
			} catch (\Throwable) {
				$editPlan = null;
			}
		}
		if ($duplicateId > 0 && $editPlan === null) {
			try {
				$sourcePlan = $this->planService->find($duplicateId);
				$editPlan = $this->planService->prepareDuplicate($sourcePlan);
			} catch (\Throwable) {
				$editPlan = null;
			}
		}
		return new TemplateResponse(
			$this->appName,
			'admin/plans',
			[
				'plans' => $plans,
				'editPlan' => $editPlan,
				'flash' => $flash,
				'page' => $page,
				'totalPages' => $totalPages,
			],
			TemplateResponse::RENDER_AS_GUEST
		);
	}

	#[AdminRequired]
	public function savePlan(): RedirectResponse {
		try {
			$this->planService->save($this->request->getParams());
			return new RedirectResponse($this->plansUrl('Plano salvo com sucesso.', 'success'));
		} catch (InvalidArgumentException $e) {
			return new RedirectResponse($this->plansUrl($e->getMessage(), 'error'));
		} catch (\Throwable) {
			return new RedirectResponse($this->plansUrl('Erro ao salvar o plano.', 'error'));
		}
	}

	#[AdminRequired]
	public function deletePlan(int $id): RedirectResponse {
		try {
			$this->planService->delete($id);
			return new RedirectResponse($this->plansUrl('Plano removido.', 'success'));
		} catch (\Throwable) {
			return new RedirectResponse($this->plansUrl('Erro ao remover o plano.', 'error'));
		}
	}

	private function plansUrl(string $message, string $type): string {
		$params = [
			'msg' => $message,
			'type' => $type,
		];
		return \OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.plans', $params);
	}

	#[AdminRequired]
	#[NoCSRFRequired]
	public function subscriptions(): TemplateResponse {
		$filters = [
			'query' => trim((string)$this->request->getParam('query')),
			'status' => trim((string)$this->request->getParam('status')),
			'plan_id' => (int)$this->request->getParam('plan_id'),
		];
		$perPage = 10;
		$page = max(1, (int)$this->request->getParam('page'));

		$users = [];
		if ($filters['query'] !== '') {
			$users = $this->userManager->searchDisplayName($filters['query']);
			foreach ($this->userManager->search($filters['query']) as $user) {
				$users[$user->getUID()] = $user;
			}
			$users = array_values($users);
		} else {
			$this->userManager->callForAllUsers(static function ($user) use (&$users): void {
				$users[] = $user;
			});
		}

		$total = count($users);
		$totalPages = max(1, (int)ceil($total / $perPage));
		if ($page > $totalPages) {
			$page = $totalPages;
		}
		$pagedUsers = array_slice($users, ($page - 1) * $perPage, $perPage);
		$userIds = array_map(static fn($user) => $user->getUID(), $pagedUsers);
		$latestSubs = $this->subscriptionService->findLatestByUserIds($userIds);
		$subsByUser = [];
		foreach ($latestSubs as $subscription) {
			$subsByUser[$subscription->getUserId()] = $subscription;
		}

		$plans = [];
		foreach ($this->planService->listAll() as $plan) {
			$plans[$plan->getId()] = $plan;
		}

		$rows = [];
		foreach ($pagedUsers as $user) {
			$subscription = $subsByUser[$user->getUID()] ?? null;
			if ($subscription !== null) {
				if ($filters['status'] !== '' && $subscription->getStatus() !== $filters['status']) {
					$subscription = null;
				} elseif ($filters['plan_id'] > 0 && $subscription->getPlanId() !== $filters['plan_id']) {
					$subscription = null;
				}
			}
			$rows[] = [
				'user' => $user,
				'subscription' => $subscription,
				'plan' => $subscription !== null ? ($plans[$subscription->getPlanId()] ?? null) : null,
			];
		}

		return new TemplateResponse(
			$this->appName,
			'admin/subscriptions',
			[
				'rows' => $rows,
				'filters' => $filters,
				'page' => $page,
				'totalPages' => $totalPages,
			],
			TemplateResponse::RENDER_AS_GUEST
		);
	}

	#[AdminRequired]
	#[NoCSRFRequired]
	public function analytics(): TemplateResponse {
		return new TemplateResponse($this->appName, 'admin/analytics', [], TemplateResponse::RENDER_AS_GUEST);
	}
}
