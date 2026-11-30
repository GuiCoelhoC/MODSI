<?php /** @var string $separador */
$separadores = ['index' => 'admin.indicadores', 'utilizadores' => 'admin.utilizadores', 'festivais' => 'admin.festivais'];
?>
<h1 class="h3 mb-3"><?= e(t('menu.administracao')) ?></h1>
<ul class="nav nav-pills mb-4">
  <?php foreach ($separadores as $rota => $texto): ?>
    <li class="nav-item"><a class="nav-link<?= $separador === $rota ? ' active' : '' ?>" href="<?= e(url('admin/' . $rota)) ?>"><?= e(t($texto)) ?></a></li>
  <?php endforeach; ?>
</ul>
