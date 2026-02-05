<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Middleware;

use OCP\AppFramework\Middleware;
use OCP\IUserSession;

class SubscriptionCheckMiddleware extends Middleware {
	public function __construct(private IUserSession $userSession) {
	}
}
