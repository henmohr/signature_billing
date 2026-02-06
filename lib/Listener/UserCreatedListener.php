<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Listener;

use OCA\SignatureBilling\AppInfo\Application;
use OCA\SignatureBilling\Service\PlanService;
use OCA\SignatureBilling\Service\SubscriptionService;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\IGroupManager;
use OCP\IUserSession;
use OCP\IAppConfig;
use OCP\User\Events\UserCreatedEvent;

/** @template-implements IEventListener<UserCreatedEvent> */
class UserCreatedListener implements IEventListener {
	public function __construct(
		private IUserSession $userSession,
		private IGroupManager $groupManager,
		private IAppConfig $appConfig,
		private PlanService $planService,
		private SubscriptionService $subscriptionService,
	) {
	}

	public function handle(Event $event): void {
		if (!($event instanceof UserCreatedEvent)) {
			return;
		}

		if (PHP_SAPI === 'cli') {
			return;
		}

		$initiator = $this->userSession->getUser();
		if ($initiator !== null) {
			return;
		}

		$enabled = $this->appConfig->getValueString(Application::APP_ID, 'trial_enabled', 'yes');
		if ($enabled !== 'yes') {
			return;
		}

		$days = (int)$this->appConfig->getValueString(Application::APP_ID, 'trial_days', '30');
		if ($days <= 0) {
			return;
		}

		$trialGroup = trim($this->appConfig->getValueString(Application::APP_ID, 'trial_group', ''));
		$user = $event->getUser();
		if ($trialGroup !== '') {
			$group = $this->groupManager->get($trialGroup);
			if ($group === null || !$this->groupManager->isInGroup($user, $group)) {
				return;
			}
		}

		$planCode = trim($this->appConfig->getValueString(Application::APP_ID, 'trial_plan_code', 'trial'));
		$plan = $this->planService->findByPlanCode($planCode);
		if ($plan === null || $plan->getId() === null) {
			return;
		}

		$this->subscriptionService->createTrialForUser($user->getUID(), $plan, $days);
	}
}
