<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>
<h1>Link invalido</h1>
<p class="subtitle">O link de redefinicao de senha nao existe ou expirou.</p>

<div class="links">
    <a href="<?= site_url('recuperar-senha') ?>">Pedir novo link</a>
    <a href="<?= site_url('login') ?>">Voltar para login</a>
</div>
<?= $this->endSection() ?>
