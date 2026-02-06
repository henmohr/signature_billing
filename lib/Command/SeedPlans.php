<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
namespace OCA\SignatureBilling\Command;

use OCA\SignatureBilling\Service\PlanService;
use OCP\AppFramework\Db\DoesNotExistException;
use OCP\AppFramework\Db\MultipleObjectsReturnedException;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SeedPlans extends Command {
	public function __construct(private PlanService $planService) {
		parent::__construct();
	}

	protected function configure(): void {
		$this->setName('signature_billing:seed-plans');
		$this->setDescription('Seed default signature billing plans');
	}

	protected function execute(InputInterface $input, OutputInterface $output): int {
		try {
			$created = $this->planService->seedDefaults();
			$output->writeln('Plans created: ' . $created);
			return Command::SUCCESS;
		} catch (DoesNotExistException|MultipleObjectsReturnedException $e) {
			$output->writeln('Error seeding plans: ' . $e->getMessage());
			return Command::FAILURE;
		}
	}
}
