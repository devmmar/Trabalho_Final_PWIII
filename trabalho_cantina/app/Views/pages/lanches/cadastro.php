<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="page-title">
    <div>
        <h1><?= empty($lanche) ? 'Novo produto' : 'Editar produto' ?></h1>
        <p>Os produtos salvos aqui ficam disponiveis para a API e para o totem.</p>
    </div>
</div>

<?php if (session('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach (session('errors') as $erro): ?>
            <div><?= esc($erro) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="panel-card form-panel">
    <form method="post" action="<?= $acao ?? site_url('admin/lanches/salvar') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nome</label>
            <input class="form-control" type="text" name="nome" value="<?= esc(old('nome', $lanche['nome'] ?? '')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Preco</label>
            <input class="form-control" type="number" step="0.01" name="preco" value="<?= esc(old('preco', $lanche['preco'] ?? '')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Categoria</label>
            <input class="form-control" type="text" name="tipo" value="<?= esc(old('tipo', $lanche['tipo'] ?? 'Lanches')) ?>">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Estoque inicial</label>
                <input class="form-control" type="number" name="estoque" value="<?= esc(old('estoque', $lanche['estoque'] ?? '0')) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Estoque minimo</label>
                <input class="form-control" type="number" name="estoque_limite" value="<?= esc(old('estoque_limite', $lanche['estoque_limite'] ?? '0')) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Foto</label>
            <input class="form-control" type="file" name="foto" accept="image/*">
        </div>

        <?php if (!empty($lanche['foto'])): ?>
            <div class="mb-3">
                <img class="product-thumb" src="<?= 'http://localhost/trabalho_final_api/uploads/produtos/' . esc($lanche['foto']) ?>" alt="<?= esc($lanche['nome']) ?>">
            </div>
        <?php endif; ?>

        <button class="btn btn-primary" type="submit"><?= empty($lanche) ? 'Cadastrar' : 'Salvar alteracoes' ?></button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/lanches') ?>">Cancelar</a>
    </form>
</div>

<?= $this->endSection() ?>
