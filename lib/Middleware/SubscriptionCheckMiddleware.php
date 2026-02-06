<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Middleware;

use Exception;
use OCA\SignatureBilling\Exception\TrialExpiredException;
use OCA\SignatureBilling\Service\SubscriptionService;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\RedirectResponse;
use OCP\AppFramework\Middleware;
use OCP\IGroupManager;
use OCP\IRequest;
use OCP\IURLGenerator;
use OCP\IUserSession;

class SubscriptionCheckMiddleware extends Middleware {
	public function __construct(
		private IRequest $request,
		private IUserSession $userSession,
		private IGroupManager $groupManager,
		private IURLGenerator $urlGenerator,
		private SubscriptionService $subscriptionService
	) {
	}

	public function beforeController(Controller $controller, string $methodName): void {
		$user = $this->userSession->getUser();
		if ($user === null) {
			return;
		}

		if ($this->groupManager->isAdmin($user->getUID())) {
			return;
		}

		$path = $this->request->getPathInfo();
		if ($this->isAllowedPath($path)) {
			return;
		}

		$subscription = $this->subscriptionService->ensureTrialStatus($user->getUID());
		if ($subscription !== null && $subscription->getStatus() === 'expired') {
			throw new TrialExpiredException('Trial expired');
		}
	}

	public function afterException(Controller $controller, string $methodName, Exception $exception) {
		if ($exception instanceof TrialExpiredException) {
			return new RedirectResponse(
				$this->urlGenerator->linkToRoute('signature_billing.subscription.upgradePage')
			);
		}

		throw $exception;
	}

	private function isAllowedPath(string $path): bool {
		if ($path === '/login' || $path === '/logout') {
			return true;
		}

		if (str_starts_with($path, '/apps/signature_billing')) {
			return true;
		}

		return false;
	}
}
