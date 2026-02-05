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
use OCP\IRequest;
use OCA\SignatureBilling\Service\PlanService;
use InvalidArgumentException;

class AdminController extends Controller {
	public function __construct(string $appName, IRequest $request, private PlanService $planService) {
		parent::__construct($appName, $request);
	}

	public function plans(): TemplateResponse {
		$plans = $this->planService->listAll();
		$editId = (int)$this->request->getParam('edit_id');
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
		return new TemplateResponse(
			$this->appName,
			'admin/plans',
			['plans' => $plans, 'editPlan' => $editPlan, 'flash' => $flash],
			TemplateResponse::RENDER_AS_GUEST
		);
	}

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

	public function subscriptions(): TemplateResponse {
		return new TemplateResponse($this->appName, 'admin/subscriptions', [], TemplateResponse::RENDER_AS_GUEST);
	}

	public function analytics(): TemplateResponse {
		return new TemplateResponse($this->appName, 'admin/analytics', [], TemplateResponse::RENDER_AS_GUEST);
	}
}
