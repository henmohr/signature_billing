<?php
$tabs = [
\t['label' => 'Planos', 'route' => 'signature_billing.admin.plans'],
\t['label' => 'Assinaturas', 'route' => 'signature_billing.admin.subscriptions'],
\t['label' => 'Analytics', 'route' => 'signature_billing.admin.analytics'],
];
$currentRoute = 'signature_billing.admin.subscriptions';
$subscriptions = $_['subscriptions'] ?? [];
$filters = $_['filters'] ?? ['user_id' => '', 'status' => '', 'plan_id' => 0];
$page = max(1, (int)($_['page'] ?? 1));
$totalPages = max(1, (int)($_['totalPages'] ?? 1));
?>

<h2>Assinaturas</h2>
<nav class="signature-billing-tabs">
\t<?php foreach ($tabs as $tab): ?>
\t\t<a class="signature-billing-tab<?php if ($tab['route'] === $currentRoute) { print_unescaped(' active'); } ?>" href="<?php p(\OC::$server->getURLGenerator()->linkToRoute($tab['route'])); ?>"><?php p($tab['label']); ?></a>
\t<?php endforeach; ?>
</nav>
<form method="get" action="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.subscriptions')); ?>">
\t<label>Usuario <input type="text" name="user_id" value="<?php p($filters['user_id']); ?>"></label>
\t<label>Status <input type="text" name="status" value="<?php p($filters['status']); ?>" placeholder="trial|active|past_due"></label>
\t<label>Plano ID <input type="number" name="plan_id" value="<?php p((string)$filters['plan_id']); ?>"></label>
\t<button type="submit">Filtrar</button>
</form>

<table class="grid">
\t<thead>
\t\t<tr>
\t\t\t<th>ID</th>
\t\t\t<th>UUID</th>
\t\t\t<th>Usuario</th>
\t\t\t<th>Plano</th>
\t\t\t<th>Status</th>
\t\t\t<th>Periodo</th>
\t\t</tr>
\t</thead>
\t<tbody>
\t\t<?php foreach ($subscriptions as $subscription): ?>
\t\t\t<tr>
\t\t\t\t<td><?php p((string)$subscription->getId()); ?></td>
\t\t\t\t<td><?php p($subscription->getSubscriptionUuid()); ?></td>
\t\t\t\t<td><?php p($subscription->getUserId()); ?></td>
\t\t\t\t<td><?php p((string)$subscription->getPlanId()); ?></td>
\t\t\t\t<td><?php p($subscription->getStatus()); ?></td>
\t\t\t\t<td><?php p($subscription->getCurrentPeriodStart() ?? ''); ?> - <?php p($subscription->getCurrentPeriodEnd() ?? ''); ?></td>
\t\t\t</tr>
\t\t<?php endforeach; ?>
\t</tbody>
</table>

<?php if ($totalPages > 1): ?>
\t<div class="signature-billing-plan-actions">
\t\t<?php if ($page > 1): ?>
\t\t\t<a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.subscriptions', array_merge($filters, ['page' => $page - 1]))); ?>">Anterior</a>
\t\t<?php endif; ?>
\t\t<span>Pagina <?php p((string)$page); ?> de <?php p((string)$totalPages); ?></span>
\t\t<?php if ($page < $totalPages): ?>
\t\t\t<a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.subscriptions', array_merge($filters, ['page' => $page + 1]))); ?>">Proxima</a>
\t\t<?php endif; ?>
\t</div>
<?php endif; ?>
