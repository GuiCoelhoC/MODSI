<?php
/**
 * Lista de festivais (também devolvida por AJAX).
 * @var array $festivais  @var int $total  @var int $pagina  @var int $paginas
 * @var array $filtros    @var ?string $erroFiltro
 */
?>
<?php if ($erroFiltro): ?>
  <div class="alert alert-warning py-2"><?= e($erroFiltro) ?></div>
<?php endif; ?>

<p class="text-muted small"><?= e(t('festival.encontrados', ['n' => $total])) ?></p>

<?php if (!$festivais): ?>
  <div class="alert alert-light border text-center py-5">
    <i class="bi bi-calendar-x fs-2 d-block mb-2"></i><?= e(t('festival.nenhum')) ?>
  </div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
    <?php foreach ($festivais as $f): ?>
      <div class="col">
        <?php $c = contagem($f['data_inicio'], $f['data_fim']); ?>
        <div class="card h-100 cartao-festival">
          <div class="capa-festival" style="--matiz: <?= matiz($f['id_festival']) ?>">
            <span class="contagem<?= $c['tipo'] === 'ao_vivo' ? ' ao-vivo' : '' ?>">
              <?php if ($c['tipo'] === 'ao_vivo'): ?><span class="ponto-vivo bg-white"></span><?php endif; ?><?= e($c['texto']) ?>
            </span>
            <span class="bloco-data"><span class="dia"><?= e(date('d', strtotime($f['data_inicio']))) ?></span><span class="mes"><?= e(mes_curto($f['data_inicio'])) ?></span></span>
          </div>
          <div class="card-body">
            <h2 class="h5 card-title mb-1">
              <a class="stretched-link text-decoration-none text-body" href="<?= e(url('festivais/ver', ['id' => $f['id_festival']])) ?>"><?= e($f['nome']) ?></a>
            </h2>
            <p class="card-text text-muted small mb-2">
              <i class="bi bi-geo-alt"></i> <?= e($f['localizacao']) ?> &nbsp;·&nbsp;
              <i class="bi bi-calendar-event"></i> <?= e(data_fmt($f['data_inicio'])) ?><?= $f['data_fim'] !== $f['data_inicio'] ? ' – ' . e(data_fmt($f['data_fim'])) : '' ?>
            </p>
            <?php require APP . '/views/festivais/_estado_inscricoes.php'; ?>
          </div>
          <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
            <span class="fw-semibold fs-5"><?= e(dinheiro($f['preco'])) ?></span>
            <span class="small text-primary fw-semibold"><?= e(t('festival.ver_mais')) ?> <i class="bi bi-arrow-right"></i></span>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($paginas > 1): ?>
    <nav class="mt-4" aria-label="<?= e(t('comum.paginacao')) ?>">
      <ul class="pagination justify-content-center">
        <?php for ($p = 1; $p <= $paginas; $p++): ?>
          <li class="page-item<?= $p === $pagina ? ' active' : '' ?>">
            <a class="page-link" data-ajax href="<?= e(url('festivais/index', array_filter($filtros) + ['pagina' => $p])) ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
<?php endif; ?>
