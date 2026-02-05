<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Controller;

use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\DataResponse;
use OCP\IRequest;

class BillingController extends Controller {
	public function __construct(string $appName, IRequest $request) {
		parent::__construct($appName, $request);
	}

	public function paymentMethods(): DataResponse {
		return new DataResponse(['status' => 'ok']);
	}

	public function addPaymentMethod(): DataResponse {
		return new DataResponse(['status' => 'ok']);
	}

	public function removePaymentMethod(int $id): DataResponse {
		return new DataResponse(['status' => 'ok', 'id' => $id]);
	}
}
