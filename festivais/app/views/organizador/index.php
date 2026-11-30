<?php /** @var array $festivais (vw_ocupacao_festival) */
$cores = ['rascunho' => 'secondary', 'publicado' => 'success', 'cancelado' => 'danger', 'terminado' => 'dark'];
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h1 class="h3 mb-0"><?= e(t('menu.meus_festivais')) ?></h1>
  <a class="btn btn-primary" href="<?= e(url('organizador/novo')) ?>"><i class="bi bi-plus-lg"></i> <?= e(t('festival.novo')) ?></a>
</div>

<?php if (!$festivais): ?>
  <div class="alert alert-light border text-center py-5"><?= e(t('festival.sem_festivais')) ?></div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th><?= e(t('inscricao.festival')) ?></th>
          <th><?= e(t('inscricao.datas')) ?></th>
          <th><?= e(t('inscricao.estado')) ?></th>
          <th class="text-end"><?= e(t('festival.ocupacao')) ?></th>
          <th class="text-end"><?= e(t('festival.receita')) ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($festivais as $f): ?>
          <tr>
            <td><a class="fw-semibold" href="<?= e(url('organizador/festival', ['id' => $f['id_festival']])) ?>"><?= e($f['nome']) ?></a></td>
            <td class="text-nowrap"><?= e(data_fmt($f['data_inicio'])) ?> – <?= e(data_fmt($f['data_fim'])) ?></td>
            <td>
              <span class="badge text-bg-<?= $cores[$f['estado']] ?>"><?= e(t('estado.' . $f['estado'])) ?></span>
              <?php if (!$f['ativo']): ?><span class="badge text-bg-warning"><?= e(t('festival.desativado_admin')) ?></span><?php endif; ?>
            </td>
            <td class="text-end" style="min-width: 10rem">
              <div class="small"><?= (int) $f['confirmadas'] ?> / <?= (int) $f['capacidade'] ?></div>
              <div class="progress" style="height: .4rem" role="progressbar" aria-valuenow="<?= e($f['taxa_ocupacao']) ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width: <?= min(100, (float) $f['taxa_ocupacao']) ?>%"></div>
              </div>
            </td>
            <td class="text-end text-nowrap"><?= e(dinheiro($f['receita'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
