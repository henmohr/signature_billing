<?php
$tabs = [
    ['label' => 'Planos', 'route' => 'signature_billing.admin.plans'],
    ['label' => 'Assinaturas', 'route' => 'signature_billing.admin.subscriptions'],
    ['label' => 'Analytics', 'route' => 'signature_billing.admin.analytics'],
];
$currentRoute = 'signature_billing.admin.subscriptions';
$subscriptions = $_['subscriptions'] ?? [];
$filters = $_['filters'] ?? ['user_id' => '', 'status' => '', 'plan_id' => 0];
$page = max(1, (int)($_['page'] ?? 1));
$totalPages = max(1, (int)($_['totalPages'] ?? 1));
?>

<h2>Assinaturas</h2>
<nav class="signature-billing-tabs">
    <?php foreach ($tabs as $tab): ?>
        <a class="signature-billing-tab<?php if ($tab['route'] === $currentRoute) { print_unescaped(' active'); } ?>" href="<?php p(\OC::$server->getURLGenerator()->linkToRoute($tab['route'])); ?>"><?php p($tab['label']); ?></a>
    <?php endforeach; ?>
</nav>
<form method="get" action="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.subscriptions')); ?>">
    <label>Usuario <input type="text" name="user_id" value="<?php p($filters['user_id']); ?>"></label>
    <label>Status <input type="text" name="status" value="<?php p($filters['status']); ?>" placeholder="trial|active|past_due"></label>
    <label>Plano ID <input type="number" name="plan_id" value="<?php p((string)$filters['plan_id']); ?>"></label>
    <button type="submit">Filtrar</button>
</form>

<table class="grid">
    <thead>
        <tr>
            <th>ID</th>
            <th>UUID</th>
            <th>Usuario</th>
            <th>Plano</th>
            <th>Status</th>
            <th>Periodo</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($subscriptions as $subscription): ?>
            <tr>
                <td><?php p((string)$subscription->getId()); ?></td>
                <td><?php p($subscription->getSubscriptionUuid()); ?></td>
                <td><?php p($subscription->getUserId()); ?></td>
                <td><?php p((string)$subscription->getPlanId()); ?></td>
                <td><?php p($subscription->getStatus()); ?></td>
                <td><?php p($subscription->getCurrentPeriodStart() ?? ''); ?> - <?php p($subscription->getCurrentPeriodEnd() ?? ''); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($totalPages > 1): ?>
    <div class="signature-billing-plan-actions">
        <?php if ($page > 1): ?>
            <a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.subscriptions', array_merge($filters, ['page' => $page - 1]))); ?>">Anterior</a>
        <?php endif; ?>
        <span>Pagina <?php p((string)$page); ?> de <?php p((string)$totalPages); ?></span>
        <?php if ($page < $totalPages): ?>
            <a href="<?php p(\OC::$server->getURLGenerator()->linkToRoute('signature_billing.admin.subscriptions', array_merge($filters, ['page' => $page + 1]))); ?>">Proxima</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
