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

class AdminController extends Controller {
	public function __construct(string $appName, IRequest $request, private PlanService $planService) {
		parent::__construct($appName, $request);
	}

	public function plans(): TemplateResponse {
		$plans = $this->planService->listAll();
		return new TemplateResponse($this->appName, 'admin/plans', ['plans' => $plans], TemplateResponse::RENDER_AS_GUEST);
	}

	public function savePlan(): RedirectResponse {
		$this->planService->save($this->request->getParams());
		$referer = $this->request->getHeader('Referer');
		return new RedirectResponse($referer ?: '/index.php/settings/admin/server');
	}

	public function deletePlan(int $id): RedirectResponse {
		$this->planService->delete($id);
		$referer = $this->request->getHeader('Referer');
		return new RedirectResponse($referer ?: '/index.php/settings/admin/server');
	}

	public function subscriptions(): TemplateResponse {
		return new TemplateResponse($this->appName, 'admin/subscriptions', [], TemplateResponse::RENDER_AS_GUEST);
	}

	public function analytics(): TemplateResponse {
		return new TemplateResponse($this->appName, 'admin/analytics', [], TemplateResponse::RENDER_AS_GUEST);
	}
}
