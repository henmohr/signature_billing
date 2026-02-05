<?php

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Settings;

use OCA\SignatureBilling\AppInfo\Application;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\Settings\ISettings;

class Admin implements ISettings {
	public function getForm() {
		return new TemplateResponse(Application::APP_ID, 'admin/plans', [], '');
	}

	public function getSection() {
		return 'server';
	}

	public function getPriority() {
		return 85;
	}
}
