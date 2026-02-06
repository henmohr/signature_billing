<?php
$tabs = [
    ['label' => 'Planos', 'route' => 'signature_billing.admin.plans'],
    ['label' => 'Assinaturas', 'route' => 'signature_billing.admin.subscriptions'],
    ['label' => 'Analytics', 'route' => 'signature_billing.admin.analytics'],
];
$currentRoute = 'signature_billing.admin.subscriptions';
$rows = $_['rows'] ?? [];
$filters = $_['filters'] ?? ['query' => '', 'status' => '', 'plan_id' => 0];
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
    <label>Usuario ou nome <input type="text" name="query" value="<?php p($filters['query']); ?>"></label>
    <label>Status <input type="text" name="status" value="<?php p($filters['status']); ?>" placeholder="trial|active|past_due"></label>
    <label>Plano ID <input type="number" name="plan_id" value="<?php p((string)$filters['plan_id']); ?>"></label>
    <button type="submit">Filtrar</button>
</form>

<table class="grid">
    <thead>
        <tr>
            <th>Usuario</th>
            <th>Nome</th>
            <th>Plano</th>
            <th>Status</th>
            <th>Periodo</th>
            <th>Proximo billing</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $row): ?>
            <?php $subscription = $row['subscription']; ?>
            <tr>
                <td><?php p($row['user']->getUID()); ?></td>
                <td><?php p($row['user']->getDisplayName()); ?></td>
                <td><?php p($row['plan'] ? $row['plan']->getName() : 'Sem assinatura'); ?></td>
                <td><?php p($subscription ? $subscription->getStatus() : '-'); ?></td>
                <td><?php p($subscription ? ($subscription->getCurrentPeriodStart() ?? '') : '-'); ?> - <?php p($subscription ? ($subscription->getCurrentPeriodEnd() ?? '') : '-'); ?></td>
                <td><?php p($subscription ? ($subscription->getNextBillingDate() ?? '-') : '-'); ?></td>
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
