<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>
<h1>Entrar</h1>
<p class="subtitle">Acesse o painel administrativo do trabalho final.</p>

<?php if (session()->getFlashdata('sucesso')): ?>
    <p class="alert alert-success"><?= esc(session()->getFlashdata('sucesso')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('erros')): ?>
    <p class="alert alert-error"><?= esc(session()->getFlashdata('erros')) ?></p>
<?php endif; ?>

<form action="<?= site_url('login') ?>" method="post">
    <?= csrf_field() ?>

    <label>
        E-mail
        <input name="email" type="email" placeholder="voce@email.com" value="<?= esc(old('email')) ?>" required>
    </label>

    <label>
        Senha
        <input type="password" name="senha" placeholder="Sua senha" required>
    </label>

    <button type="submit">Entrar</button>
</form>

<div class="links">
    <a href="<?= site_url('cadastrar') ?>">Criar conta</a>
    <a href="<?= site_url('recuperar-senha') ?>">Recuperar senha</a>
</div>
<?= $this->endSection() ?>
