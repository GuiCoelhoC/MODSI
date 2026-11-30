<?php /** UC27 @var array $utilizadores  @var array $filtros  @var int $total  @var int $pagina  @var int $paginas */
$separador = 'utilizadores'; require APP . '/views/admin/_menu.php';
?>
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
  <form class="d-flex flex-wrap gap-2" method="get" action="<?= e(url()) ?>" role="search">
    <input type="hidden" name="r" value="admin/utilizadores">
    <input class="form-control" type="search" name="pesquisa" value="<?= e($filtros['pesquisa']) ?>" style="max-width: 16rem"
           placeholder="<?= e(t('admin.pesquisar_utilizador')) ?>" aria-label="<?= e(t('festival.pesquisar')) ?>">
    <select class="form-select w-auto" name="perfil" aria-label="<?= e(t('perfil.perfil_conta')) ?>">
      <option value=""><?= e(t('admin.todos_perfis')) ?></option>
      <?php foreach (Administracao::PERFIS as $p): ?>
        <option value="<?= $p ?>"<?= $filtros['perfil'] === $p ? ' selected' : '' ?>><?= e(t('perfil.' . $p)) ?></option>
      <?php endforeach; ?>
    </select>
    <select class="form-select w-auto" name="ativo" aria-label="<?= e(t('admin.estado_conta')) ?>">
      <option value=""><?= e(t('admin.todas_contas')) ?></option>
      <option value="1"<?= $filtros['ativo'] === '1' ? ' selected' : '' ?>><?= e(t('admin.ativas')) ?></option>
      <option value="0"<?= $filtros['ativo'] === '0' ? ' selected' : '' ?>><?= e(t('admin.desativadas')) ?></option>
    </select>
    <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
  </form>
  <a class="btn btn-primary" href="<?= e(url('admin/novoUtilizador')) ?>"><i class="bi bi-person-plus"></i> <?= e(t('admin.nova_conta')) ?></a>
</div>

<p class="small text-muted"><?= e(t('admin.contas_encontradas', ['n' => $total])) ?></p>
<div class="table-responsive">
  <table class="table table-sm align-middle">
    <thead><tr>
      <th><?= e(t('campo.nome')) ?></th><th><?= e(t('campo.email')) ?></th><th><?= e(t('perfil.perfil_conta')) ?></th>
      <th><?= e(t('admin.estado_conta')) ?></th><th><?= e(t('admin.criada_em')) ?></th><th></th>
    </tr></thead>
    <tbody>
      <?php foreach ($utilizadores as $c): ?>
        <tr class="<?= $c['ativo'] ? '' : 'text-muted' ?>">
          <td><?= e($c['nome']) ?></td>
          <td class="small"><?= e($c['email']) ?></td>
          <td><span class="badge text-bg-light border"><?= e(t('perfil.' . $c['perfil_codigo'])) ?></span></td>
          <td><?= $c['ativo'] ? '<span class="badge text-bg-success">' . e(t('admin.ativa')) . '</span>' : '<span class="badge text-bg-secondary">' . e(t('admin.desativada')) . '</span>' ?></td>
          <td class="small text-nowrap"><?= e(data_fmt($c['criado_em'])) ?></td>
          <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/editarUtilizador', ['id' => $c['id_utilizador']])) ?>"><?= e(t('comum.editar')) ?></a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php if ($paginas > 1): ?>
  <nav aria-label="<?= e(t('comum.paginacao')) ?>">
    <ul class="pagination pagination-sm justify-content-center">
      <?php for ($p = 1; $p <= $paginas; $p++): ?>
        <li class="page-item<?= $p === $pagina ? ' active' : '' ?>"><a class="page-link" href="<?= e(url('admin/utilizadores', array_filter($filtros, 'strlen') + ['pagina' => $p])) ?>"><?= $p ?></a></li>
      <?php endfor; ?>
    </ul>
  </nav>
<?php endif; ?>
