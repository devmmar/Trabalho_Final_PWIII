<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>
<h1>Criar conta</h1>
<p class="subtitle">Informe seus dados para acessar o sistema.</p>

<?php if (session()->getFlashdata('erros')): ?>
    <p class="alert alert-error"><?= esc(session()->getFlashdata('erros')) ?></p>
<?php endif; ?>

<form action="<?= site_url('salvar_usuario') ?>" method="post">
    <?= csrf_field() ?>

    <label>
        E-mail
        <input name="email" type="email" placeholder="voce@email.com" value="<?= esc(old('email')) ?>" required>
    </label>

    <label>
        Senha
        <input type="password" name="senha" placeholder="Crie uma senha" required>
    </label>

    <button type="submit">Cadastrar</button>
</form>

<div class="links">
    <a href="<?= site_url('login') ?>">Voltar para login</a>
</div>
<?= $this->endSection() ?>
