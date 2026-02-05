<?php
$tabs = [
\t['label' => 'Planos', 'route' => 'signature_billing.admin.plans'],
\t['label' => 'Assinaturas', 'route' => 'signature_billing.admin.subscriptions'],
\t['label' => 'Analytics', 'route' => 'signature_billing.admin.analytics'],
];
$currentRoute = 'signature_billing.admin.subscriptions';
?>

<h2>Assinaturas</h2>
<nav class="signature-billing-tabs">
\t<?php foreach ($tabs as $tab): ?>
\t\t<a class="signature-billing-tab<?php if ($tab['route'] === $currentRoute) { print_unescaped(' active'); } ?>" href="<?php p(\OC::$server->getURLGenerator()->linkToRoute($tab['route'])); ?>"><?php p($tab['label']); ?></a>
\t<?php endforeach; ?>
</nav>
<p>Interface admin de assinaturas em construcao.</p>
