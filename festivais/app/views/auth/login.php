<?php /** @var array $dados  @var ?string $erro */ ?>
<div class="form-auth mx-auto">
  <h1 class="h3 mb-3"><?= e(t('auth.entrar')) ?></h1>

  <?php if ($erro): ?>
    <div class="alert alert-danger"><?= e($erro) ?></div>
  <?php endif; ?>

  <form method="post" action="<?= e(url('auth/login')) ?>" novalidate>
    <?= csrf_campo() ?>
    <div class="mb-3">
      <label class="form-label" for="email"><?= e(t('campo.email')) ?></label>
      <input class="form-control" type="email" id="email" name="email" value="<?= valor($dados, 'email') ?>"
             autocomplete="email" required autofocus>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password"><?= e(t('campo.password')) ?></label>
      <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary w-100" type="submit"><?= e(t('auth.entrar')) ?></button>
  </form>

  <p class="text-center mt-3 mb-0">
    <?= e(t('auth.sem_conta')) ?> <a href="<?= e(url('auth/registo')) ?>"><?= e(t('auth.criar_conta')) ?></a>
  </p>
</div>
