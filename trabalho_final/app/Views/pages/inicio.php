<?= $this->extend('templates/totem') ?>

<?= $this->section('conteudo') ?>
<div class="container py-5 text-center">
    <div class="logo mb-4">Lancheria</div>
    <div class="totem-identificacao mb-2">Totem <?= esc($totemId) ?></div>
    <h1 class="mb-3">Faca seu pedido</h1>
    <p class="lead mb-4">Escolha seus produtos no totem e finalize no checkout.</p>
    <a class="btn btn-dark btn-lg" href="<?= site_url('produtos') ?>" onclick="iniciarNovoPedido()">Iniciar pedido</a>
</div>
<?= $this->endSection() ?>
