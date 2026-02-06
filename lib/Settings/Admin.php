<?php

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Settings;

use OCA\SignatureBilling\AppInfo\Application;
use OCA\SignatureBilling\Service\PlanService;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IRequest;
use OCP\Settings\ISettings;
use OCP\Util;

class Admin implements ISettings {
	public function __construct(
		private IRequest $request,
		private PlanService $planService
	) {
	}

	public function getForm() {
		Util::addStyle(Application::APP_ID, 'admin');
		$perPage = 10;
		$page = max(1, (int)$this->request->getParam('page'));
		$total = $this->planService->countAll();
		$totalPages = max(1, (int)ceil($total / $perPage));
		if ($page > $totalPages) {
			$page = $totalPages;
		}
		$plans = $this->planService->listPaged($perPage, ($page - 1) * $perPage);

		return new TemplateResponse(
			Application::APP_ID,
			'admin/plans',
			[
				'plans' => $plans,
				'editPlan' => null,
				'flash' => null,
				'page' => $page,
				'totalPages' => $totalPages,
				'requesttoken' => \OC::$server->getCsrfTokenManager()->getToken()->getEncryptedValue(),
			],
			''
		);
	}

	public function getSection() {
		return Application::APP_ID;
	}

	public function getPriority() {
		return 100;
	}
}
