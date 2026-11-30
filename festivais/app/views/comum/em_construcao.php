<?php /** @var string $titulo  @var array $casosUso  ['UC12' => 'texto', ...] */ ?>
<h1 class="h3 mb-3"><?= e($titulo) ?></h1>
<div class="alert alert-info">
  <i class="bi bi-cone-striped"></i> <?= e(t('comum.em_construcao')) ?>
</div>
<ul class="list-group">
  <?php foreach ($casosUso as $uc => $texto): ?>
    <li class="list-group-item"><span class="badge text-bg-secondary me-2"><?= e($uc) ?></span><?= e($texto) ?></li>
  <?php endforeach; ?>
</ul>
