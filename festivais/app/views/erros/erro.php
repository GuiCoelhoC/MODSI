<?php /** @var int $codigo  @var ?Throwable $detalhe */ ?>
<div class="text-center py-5">
  <div class="display-1 text-primary fw-bold"><?= (int) $codigo ?></div>
  <h1 class="h3"><?= e(t("erro.http$codigo")) ?></h1>
  <p class="text-muted"><?= e(t("erro.http{$codigo}_texto")) ?></p>
  <a class="btn btn-primary" href="<?= e(url()) ?>"><?= e(t('comum.voltar_inicio')) ?></a>
</div>
<?php if ($detalhe && APP_DEBUG): ?>
  <pre class="bg-dark text-light p-3 small rounded"><?= e((string) $detalhe) ?></pre>
<?php endif; ?>
