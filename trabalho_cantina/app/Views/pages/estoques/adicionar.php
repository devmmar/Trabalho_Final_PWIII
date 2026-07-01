<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="page-title">
    <div>
        <h1>Adicionar estoque</h1>
        <p><?= esc($produto['nome']) ?> - estoque atual: <?= esc($produto['estoque']) ?></p>
    </div>
</div>

<div class="panel-card form-panel">
    <form action="<?= site_url('admin/estoque/salvar') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id_produto" value="<?= esc($produto['id']) ?>">
        <input type="hidden" name="tipo" value="entrada">

        <div class="mb-3">
            <label class="form-label fw-semibold">Quantidade</label>
            <input class="form-control" type="number" name="quantidade" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Fornecedor</label>
            <input class="form-control" type="text" name="fornecedor">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Observacao</label>
            <input class="form-control" type="text" name="observacao">
        </div>

        <button class="btn btn-primary" type="submit">Salvar entrada</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/estoque') ?>">Cancelar</a>
    </form>
</div>

<?= $this->endSection() ?>
