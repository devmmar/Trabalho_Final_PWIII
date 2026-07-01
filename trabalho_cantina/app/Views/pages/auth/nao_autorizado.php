<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>
<h1>401</h1>
<p class="subtitle">Voce nao tem permissao para acessar esta pagina.</p>

<?php if (session()->getFlashdata('erros')): ?>
    <p class="alert alert-error"><?= esc(session()->getFlashdata('erros')) ?></p>
<?php endif; ?>

<div class="links">
    <a href="<?= site_url('admin/lanches') ?>">Voltar</a>
    <a href="<?= site_url('logout') ?>">Sair</a>
</div>
<?= $this->endSection() ?>
