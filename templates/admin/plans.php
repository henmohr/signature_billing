<?php
/** @var array $_ */
$plans = $_['plans'] ?? [];
$editPlan = $_['editPlan'] ?? null;
$isEdit = $editPlan !== null;
$flash = $_['flash'] ?? null;
$page = max(1, (int)($_['page'] ?? 1));
$totalPages = max(1, (int)($_['totalPages'] ?? 1));
$tabs = [
    ['label' => 'Planos', 'route' => 'signature_billing.admin.plans'],
    ['label' => 'Assinaturas', 'route' => 'signature_billing.admin.subscriptions'],
    ['label' => 'Analytics', 'route' => 'signature_billing.admin.analytics'],
];
$currentRoute = 'signature_billing.admin.plans';
?>

<h2>Planos</h2>
<nav class="signature-billing-tabs">
    <?php foreach ($tabs as $tab): ?>
        <a class="signature-billing-tab<?php if ($tab['route'] === $currentRoute) { print_unescaped(' active'); } ?>" href="<?php p(\OC::$server->getURLGenerator()->linkToRoute($tab['route'])); ?>"><?php p($tab['label']); ?></a>
    <?php endforeach; ?>
</nav>
<?php if (is_array($flash)): ?>
	<div class="signature-billing-notice <?php p($flash['type']); ?>"><?php p($flash['message']); ?></div>
<?php endif; ?>
<form method="post" action="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.saveplan')); ?>">
	<input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">
	<input type="hidden" name="id" value="<?php p($isEdit ? (string)$editPlan->getId() : ''); ?>">
	<div>
		<label>Codigo do plano <input type="text" name="plan_code" required value="<?php p($isEdit ? $editPlan->getPlanCode() : ''); ?>"></label>
		<label>Nome <input type="text" name="name" required value="<?php p($isEdit ? $editPlan->getName() : ''); ?>"></label>
		<label>Descricao <input type="text" name="description" value="<?php p($isEdit ? ($editPlan->getDescription() ?? '') : ''); ?>"></label>
	</div>
	<div>
		<label>Preco mensal <input type="text" name="price_monthly" value="<?php p($isEdit ? $editPlan->getPriceMonthly() : '0.00'); ?>"></label>
		<label>Preco anual <input type="text" name="price_yearly" value="<?php p($isEdit ? ($editPlan->getPriceYearly() ?? '') : ''); ?>"></label>
		<label>Moeda <input type="text" name="currency" value="<?php p($isEdit ? $editPlan->getCurrency() : 'BRL'); ?>"></label>
	</div>
	<div>
		<label>Documentos <input type="number" name="documents_limit" value="<?php p($isEdit ? (string)$editPlan->getDocumentsLimit() : '0'); ?>"></label>
		<label>Assinaturas por doc <input type="number" name="signatures_per_document_limit" value="<?php p($isEdit ? (string)$editPlan->getSignaturesPerDocumentLimit() : '0'); ?>"></label>
		<label>Assinaturas totais <input type="number" name="signatures_total_limit" value="<?php p($isEdit ? (string)$editPlan->getSignaturesTotalLimit() : '0'); ?>"></label>
		<label>Storage GB <input type="number" name="storage_limit_gb" value="<?php p($isEdit ? (string)$editPlan->getStorageLimitGb() : '5'); ?>"></label>
		<label>Usuarios <input type="number" name="users_limit" value="<?php p($isEdit ? (string)$editPlan->getUsersLimit() : '1'); ?>"></label>
		<label>API calls <input type="number" name="api_calls_limit" value="<?php p($isEdit ? (string)$editPlan->getApiCallsLimit() : '0'); ?>"></label>
	</div>
	<div>
		<label>Trial (dias) <input type="number" name="trial_days" value="<?php p($isEdit ? (string)$editPlan->getTrialDays() : '0'); ?>"></label>
		<label>Ordem <input type="number" name="display_order" value="<?php p($isEdit ? (string)$editPlan->getDisplayOrder() : '0'); ?>"></label>
	</div>
	<div>
		<label><input type="checkbox" name="is_active" <?php if (!$isEdit || $editPlan->getIsActive()) { print_unescaped('checked'); } ?>> Ativo</label>
		<label><input type="checkbox" name="is_visible" <?php if (!$isEdit || $editPlan->getIsVisible()) { print_unescaped('checked'); } ?>> Visivel</label>
	</div>
	<div>
		<button type="submit"><?php p($isEdit ? 'Atualizar plano' : 'Salvar plano'); ?></button>
		<?php if ($isEdit): ?>
			<a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.plans')); ?>">Cancelar</a>
		<?php endif; ?>
	</div>
</form>

<h3>Planos existentes</h3>
<table class="grid">
	<thead>
		<tr>
			<th>ID</th>
			<th>Codigo</th>
			<th>Nome</th>
			<th>Preco mensal</th>
			<th>Status</th>
			<th>Acoes</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($plans as $plan): ?>
			<tr>
				<td><?php p((string)$plan->getId()); ?></td>
				<td><?php p($plan->getPlanCode()); ?></td>
				<td><?php p($plan->getName()); ?></td>
				<td><?php p($plan->getPriceMonthly()); ?></td>
				<td><?php p($plan->getIsActive() ? 'ativo' : 'inativo'); ?></td>
				<td>
					<span class="signature-billing-plan-actions">
						<a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.plans', ['edit_id' => $plan->getId()])); ?>">Editar</a>
						<a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.plans', ['duplicate_id' => $plan->getId()])); ?>">Duplicar</a>
						<form method="post" action="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.deleteplan', ['id' => $plan->getId()])); ?>">
							<input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">
							<button type="submit">Excluir</button>
						</form>
					</span>
				</td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>

<?php if ($totalPages > 1): ?>
	<div class="signature-billing-plan-actions">
		<?php if ($page > 1): ?>
			<a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.plans', ['page' => $page - 1])); ?>">Anterior</a>
		<?php endif; ?>
		<span>Pagina <?php p((string)$page); ?> de <?php p((string)$totalPages); ?></span>
		<?php if ($page < $totalPages): ?>
			<a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.plans', ['page' => $page + 1])); ?>">Proxima</a>
		<?php endif; ?>
	</div>
<?php endif; ?>
