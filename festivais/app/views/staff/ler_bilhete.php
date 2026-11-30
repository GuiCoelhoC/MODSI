<?php /** Página mostrada quando alguém que não é Staff lê o QR de um bilhete. */ ?>
<div class="text-center py-5 mx-auto" style="max-width: 32rem">
  <i class="bi bi-ticket-perforated display-3 text-primary"></i>
  <h1 class="h4 mt-3"><?= e(t('bilhete.lido_titulo')) ?></h1>
  <p class="text-muted"><?= e(t('bilhete.lido_texto')) ?></p>
  <?php if (Auth::tem('PARTICIPANTE')): ?>
    <a class="btn btn-primary" href="<?= e(url('participante/index')) ?>"><?= e(t('menu.minhas_inscricoes')) ?></a>
  <?php else: ?>
    <a class="btn btn-primary" href="<?= e(url()) ?>"><?= e(t('comum.voltar_inicio')) ?></a>
  <?php endif; ?>
</div>
