<?php
$tabs = [
    ['label' => 'Planos', 'route' => 'signature_billing.admin.plans'],
    ['label' => 'Assinaturas', 'route' => 'signature_billing.admin.subscriptions'],
    ['label' => 'Analytics', 'route' => 'signature_billing.admin.analytics'],
];
$currentRoute = 'signature_billing.admin.analytics';
?>

<h2>Analiticos</h2>
<nav class="signature-billing-tabs">
    <?php foreach ($tabs as $tab): ?>
        <a class="signature-billing-tab<?php if ($tab['route'] === $currentRoute) { print_unescaped(' active'); } ?>" href="<?php p(\OC::$server->getURLGenerator()->linkToRoute($tab['route'])); ?>"><?php p($tab['label']); ?></a>
    <?php endforeach; ?>
</nav>
<p>Dashboard de uso em construcao.</p>
