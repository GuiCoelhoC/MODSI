<?php /** UC29 + UC30 @var array $festivais  @var string $estado  @var string $ativo */
$separador = 'festivais'; require APP . '/views/admin/_menu.php';
$cores = ['rascunho' => 'secondary', 'publicado' => 'success', 'cancelado' => 'danger', 'terminado' => 'dark'];
?>
<form class="d-flex flex-wrap gap-2 mb-3" method="get" action="<?= e(url()) ?>">
  <input type="hidden" name="r" value="admin/festivais">
  <select class="form-select w-auto" name="estado" aria-label="<?= e(t('inscricao.estado')) ?>" onchange="this.form.submit()">
    <option value=""><?= e(t('admin.todos_estados')) ?></option>
    <?php foreach (FestivalGestao::ESTADOS as $s): ?>
      <option value="<?= $s ?>"<?= $estado === $s ? ' selected' : '' ?>><?= e(t('estado.' . $s)) ?></option>
    <?php endforeach; ?>
  </select>
  <select class="form-select w-auto" name="ativo" aria-label="<?= e(t('admin.ativo')) ?>" onchange="this.form.submit()">
    <option value=""><?= e(t('admin.ativos_e_desativados')) ?></option>
    <option value="1"<?= $ativo === '1' ? ' selected' : '' ?>><?= e(t('admin.ativos')) ?></option>
    <option value="0"<?= $ativo === '0' ? ' selected' : '' ?>><?= e(t('admin.desativados')) ?></option>
  </select>
  <noscript><button class="btn btn-outline-primary" type="submit"><?= e(t('festival.filtrar')) ?></button></noscript>
</form>

<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr>
      <th><?= e(t('inscricao.festival')) ?></th><th><?= e(t('admin.organizador')) ?></th><th><?= e(t('inscricao.datas')) ?></th>
      <th><?= e(t('inscricao.estado')) ?></th><th class="text-end"><?= e(t('festival.ocupacao')) ?></th><th class="text-end"><?= e(t('admin.ativo')) ?></th>
    </tr></thead>
    <tbody>
      <?php foreach ($festivais as $f): ?>
        <tr class="<?= $f['ativo'] ? '' : 'table-warning' ?>">
          <td><?= e($f['nome']) ?></td>
          <td class="small"><?= e($f['organizador']) ?></td>
          <td class="small text-nowrap"><?= e(data_fmt($f['data_inicio'])) ?> – <?= e(data_fmt($f['data_fim'])) ?></td>
          <td><span class="badge text-bg-<?= $cores[$f['estado']] ?>"><?= e(t('estado.' . $f['estado'])) ?></span></td>
          <td class="text-end small"><?= (int) $f['confirmadas'] ?> / <?= (int) $f['capacidade'] ?></td>
          <td class="text-end">
            <form method="post" action="<?= e(url('admin/ativarFestival')) ?>"
                  data-confirmar="<?= e(t($f['ativo'] ? 'admin.confirmar_desativar' : 'admin.confirmar_ativar', ['nome' => $f['nome']])) ?>">
              <?= csrf_campo() ?>
              <input type="hidden" name="id" value="<?= (int) $f['id_festival'] ?>">
              <input type="hidden" name="ativo" value="<?= $f['ativo'] ? '' : '1' ?>">
              <button class="btn btn-sm <?= $f['ativo'] ? 'btn-outline-warning' : 'btn-success' ?>" type="submit"><?= e(t($f['ativo'] ? 'admin.desativar' : 'admin.ativar')) ?></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$festivais): ?>
        <tr><td colspan="6" class="text-center text-muted py-4"><?= e(t('festival.nenhum')) ?></td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
