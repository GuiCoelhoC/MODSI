<?php /** @var array $filtros  @var array $localizacoes  @var array $estatisticas */ ?>
<section class="destaque mb-0">
  <div class="row align-items-end g-4">
    <div class="col-lg-7">
      <p class="text-uppercase small fw-semibold mb-2 opacity-75"><i class="bi bi-music-note-beamed"></i> <?= e(t('app.nome')) ?></p>
      <h1 class="mb-2"><?= e(t('inicio.titulo')) ?></h1>
      <p class="mb-0 opacity-75"><?= e(t('inicio.subtitulo')) ?></p>
    </div>
    <div class="col-lg-5">
      <div class="d-flex gap-4 justify-content-lg-end">
        <div><div class="numero" data-contar="<?= (int) $estatisticas['festivais'] ?>"><?= (int) $estatisticas['festivais'] ?></div><div class="small opacity-75"><?= e(t('inicio.festivais')) ?></div></div>
        <div><div class="numero" data-contar="<?= (int) $estatisticas['artistas'] ?>"><?= (int) $estatisticas['artistas'] ?></div><div class="small opacity-75"><?= e(t('inicio.artistas')) ?></div></div>
        <div><div class="numero" data-contar="<?= (int) $estatisticas['cidades'] ?>"><?= (int) $estatisticas['cidades'] ?></div><div class="small opacity-75"><?= e(t('inicio.cidades')) ?></div></div>
        <?php if ((int) $estatisticas['hoje'] > 0): ?>
          <div><div class="numero"><span class="ponto-vivo"></span><?= (int) $estatisticas['hoje'] ?></div><div class="small opacity-75"><?= e(t('inicio.hoje')) ?></div></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<form id="filtros-festivais" class="card card-body filtros-flutuantes mx-2 mx-md-4 mb-4" method="get" action="<?= e(url('festivais/index')) ?>" role="search">
  <input type="hidden" name="r" value="festivais/index">
  <div class="row g-2 align-items-end">
    <div class="col-md-4">
      <label class="form-label small" for="pesquisa"><?= e(t('festival.pesquisar')) ?></label>
      <div class="input-group">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input class="form-control" type="search" id="pesquisa" name="pesquisa" value="<?= valor($filtros, 'pesquisa') ?>"
               placeholder="<?= e(t('festival.pesquisar_placeholder')) ?>" maxlength="100">
      </div>
    </div>
    <div class="col-md-3">
      <label class="form-label small" for="local"><?= e(t('festival.localizacao')) ?></label>
      <select class="form-select" id="local" name="local">
        <option value=""><?= e(t('festival.todas')) ?></option>
        <?php foreach ($localizacoes as $local): ?>
          <option value="<?= e($local) ?>"<?= $filtros['local'] === $local ? ' selected' : '' ?>><?= e($local) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <label class="form-label small" for="data_de"><?= e(t('festival.de')) ?></label>
      <input class="form-control" type="date" id="data_de" name="data_de" value="<?= valor($filtros, 'data_de') ?>">
    </div>
    <div class="col-6 col-md-2">
      <label class="form-label small" for="data_ate"><?= e(t('festival.ate')) ?></label>
      <input class="form-control" type="date" id="data_ate" name="data_ate" value="<?= valor($filtros, 'data_ate') ?>">
    </div>
    <div class="col-md-1 d-grid">
      <button class="btn btn-primary" type="submit" title="<?= e(t('festival.filtrar')) ?>">
        <i class="bi bi-funnel"></i><span class="d-md-none ms-1"><?= e(t('festival.filtrar')) ?></span>
      </button>
    </div>
  </div>
</form>

<div id="resultados" aria-live="polite">
  <?php require APP . '/views/festivais/_resultados.php'; ?>
</div>
