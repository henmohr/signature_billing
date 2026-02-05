<?php
$tabs = [
\t['label' => 'Minha assinatura', 'route' => 'signature_billing.subscription.index'],
\t['label' => 'Uso', 'route' => 'signature_billing.subscription.usage'],
\t['label' => 'Faturamento', 'route' => 'signature_billing.subscription.billing'],
\t['label' => 'Upgrade', 'route' => 'signature_billing.subscription.upgrade'],
];
$currentRoute = 'signature_billing.subscription.index';
?>

<h2>Minha assinatura</h2>
<nav class="signature-billing-tabs">
\t<?php foreach ($tabs as $tab): ?>
\t\t<a class="signature-billing-tab<?php if ($tab['route'] === $currentRoute) { print_unescaped(' active'); } ?>" href="<?php p(\OC::$server->getURLGenerator()->linkToRoute($tab['route'])); ?>"><?php p($tab['label']); ?></a>
\t<?php endforeach; ?>
</nav>
<p>Dashboard do usuario em construcao.</p>
