<?php
/** @var array $_ */
$plans = $_['plans'] ?? [];
?>

<h2>Planos</h2>
<form method="post" action="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.saveplan')); ?>">
	<input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">
	<input type="hidden" name="id" value="">
	<div>
		<label>Codigo do plano <input type="text" name="plan_code" required></label>
		<label>Nome <input type="text" name="name" required></label>
		<label>Descricao <input type="text" name="description"></label>
	</div>
	<div>
		<label>Preco mensal <input type="text" name="price_monthly" value="0.00"></label>
		<label>Preco anual <input type="text" name="price_yearly"></label>
		<label>Moeda <input type="text" name="currency" value="BRL"></label>
	</div>
	<div>
		<label>Documentos <input type="number" name="documents_limit" value="0"></label>
		<label>Assinaturas por doc <input type="number" name="signatures_per_document_limit" value="0"></label>
		<label>Assinaturas totais <input type="number" name="signatures_total_limit" value="0"></label>
		<label>Storage GB <input type="number" name="storage_limit_gb" value="5"></label>
		<label>Usuarios <input type="number" name="users_limit" value="1"></label>
		<label>API calls <input type="number" name="api_calls_limit" value="0"></label>
	</div>
	<div>
		<label>Trial (dias) <input type="number" name="trial_days" value="0"></label>
		<label>Ordem <input type="number" name="display_order" value="0"></label>
	</div>
	<div>
		<label><input type="checkbox" name="is_active" checked> Ativo</label>
		<label><input type="checkbox" name="is_visible" checked> Visivel</label>
	</div>
	<div>
		<button type="submit">Salvar plano</button>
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
					<form method="post" action="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.deleteplan', ['id' => $plan->getId()])); ?>">
						<input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">
						<button type="submit">Excluir</button>
					</form>
				</td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
