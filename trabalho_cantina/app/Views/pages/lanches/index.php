<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="page-title">
    <div>
        <h1>Produtos</h1>
        <p>Cadastre e edite os itens que aparecem no totem.</p>
    </div>
    <a href="<?= site_url('admin/lanches/novo') ?>" class="btn btn-primary">Novo produto</a>
</div>

<div class="panel-card">
    <div class="card-body">
        <form class="filter-card" method="get" action="<?= site_url('admin/lanches') ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Filtrar por nome</label>
                    <input name="busca" value="<?= esc($busca ?? '') ?>" placeholder="Buscar por nome" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Filtrar por preco</label>
                    <select name="filtro_preco" id="filtro_preco" class="form-select">
                        <option value="">Todos</option>
                        <option value="abaixo_5" <?= ($filtro_preco ?? '') == 'abaixo_5' ? 'selected' : '' ?>>Abaixo de R$ 5,00</option>
                        <option value="5_a_10" <?= ($filtro_preco ?? '') == '5_a_10' ? 'selected' : '' ?>>R$ 5,00 a R$ 10,00</option>
                        <option value="acima_10" <?= ($filtro_preco ?? '') == 'acima_10' ? 'selected' : '' ?>>Acima de R$ 10,00</option>
                    </select>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Buscar</button>
                <?php if ($busca || $filtro_preco): ?>
                    <a href="<?= site_url('admin/lanches') ?>" class="btn btn-outline-secondary">Limpar</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="border-top my-4"></div>

        <?php if (!empty($lanches)) : ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preco</th>
                            <th>Estoque</th>
                            <th>Foto</th>
                            <th class="text-end">Acoes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lanches as $lanche) : ?>
                            <tr>
                                <td><?= esc($lanche['id']) ?></td>
                                <td class="fw-semibold"><?= esc($lanche['nome']) ?></td>
                                <td><span class="status-pill status-neutral"><?= esc($lanche['tipo'] ?? '-') ?></span></td>
                                <td class="fw-semibold">R$ <?= number_format($lanche['preco'], 2, ',', '.') ?></td>
                                <td><span class="status-pill status-neutral"><?= esc($lanche['estoque'] ?? 0) ?></span></td>
                                <td>
                                    <?php if (!empty($lanche['foto'])): ?>
                                        <a href="<?= 'http://localhost/trabalho_final_api/uploads/produtos/' . esc($lanche['foto']) ?>" target="_blank">
                                            <img class="product-thumb" src="<?= 'http://localhost/trabalho_final_api/uploads/produtos/' . esc($lanche['foto']) ?>" alt="<?= esc($lanche['nome']) ?>">
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Sem foto</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/lanches/editar/' . $lanche['id']) ?>">Editar</a>
                                    <a class="btn btn-sm btn-outline-danger" href="<?= site_url('admin/lanches/excluir/' . $lanche['id']) ?>" onclick='return confirm("Excluir?")'>Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else : ?>
            <div class="empty-state">
                <p class="mb-0">Nenhum produto cadastrado.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
