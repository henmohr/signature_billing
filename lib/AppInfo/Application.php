<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\AppInfo;

use OCP\AppFramework\App;

class Application extends App {
	public const APP_ID = 'signature_billing';

	public function __construct() {
		parent::__construct(self::APP_ID);
	}
}
