<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\AppInfo;

use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\User\Events\UserCreatedEvent;
use OCA\SignatureBilling\Listener\UserCreatedListener;
use OCA\SignatureBilling\Middleware\SubscriptionCheckMiddleware;

class Application extends App implements IBootstrap {
	public const APP_ID = 'signature_billing';

	public function __construct() {
		parent::__construct(self::APP_ID);
	}

	public function boot(IBootContext $context): void {
	}

	public function register(IRegistrationContext $context): void {
		$context->registerEventListener(UserCreatedEvent::class, UserCreatedListener::class);
		$context->registerMiddleWare(SubscriptionCheckMiddleware::class, true);
	}
}
