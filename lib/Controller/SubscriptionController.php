<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Controller;

use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\DataResponse;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IRequest;

class SubscriptionController extends Controller {
	public function __construct(string $appName, IRequest $request) {
		parent::__construct($appName, $request);
	}

	public function index(): TemplateResponse {
		return new TemplateResponse($this->appName, 'user/subscription-dashboard', [], TemplateResponse::RENDER_AS_GUEST);
	}

	public function show(int $id): DataResponse {
		return new DataResponse(['status' => 'ok', 'id' => $id]);
	}

	public function upgrade(int $id): DataResponse {
		return new DataResponse(['status' => 'ok', 'id' => $id, 'action' => 'upgrade']);
	}

	public function downgrade(int $id): DataResponse {
		return new DataResponse(['status' => 'ok', 'id' => $id, 'action' => 'downgrade']);
	}

	public function usage(): TemplateResponse {
		return new TemplateResponse($this->appName, 'user/usage', [], TemplateResponse::RENDER_AS_GUEST);
	}

	public function billing(): TemplateResponse {
		return new TemplateResponse($this->appName, 'user/billing', [], TemplateResponse::RENDER_AS_GUEST);
	}

	public function upgradePage(): TemplateResponse {
		return new TemplateResponse($this->appName, 'user/upgrade', [], TemplateResponse::RENDER_AS_GUEST);
	}
}
