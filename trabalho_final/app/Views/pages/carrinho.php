<?= $this->extend('templates/totem') ?>

<?= $this->section('conteudo') ?>
<div class="container">
    <div class="topo">
        <div>
            <a class="logo" href="<?= site_url('/') ?>">Lancheria</a>
            <div class="totem-identificacao mt-2">Totem <?= esc($totemId) ?></div>
            <h2 class="mt-3">Seu carrinho</h2>
        </div>
        <a class="btn btn-outline-secondary" href="<?= site_url('produtos') ?>">Voltar</a>
    </div>

    <div id="itens-carrinho"></div>

    <div class="card resumo-carrinho mt-4">
        <div class="card-body d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <strong>Total: R$ <span id="total-carrinho">0,00</span></strong>
            <a class="btn btn-dark" href="<?= site_url('checkout') ?>" onclick="return validarCarrinho()">Finalizar pedido</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function atualizarCarrinho() {
        const carrinho = lerCarrinho();
        const area = document.getElementById('itens-carrinho');

        if (carrinho.length === 0) {
            area.innerHTML = '<div class="alert alert-warning">Carrinho vazio.</div>';
        } else {
            area.innerHTML = carrinho.map((item) => `
                <div class="card mb-2">
                    <div class="card-body d-flex flex-wrap gap-3 align-items-center justify-content-between">
                        <div>
                            <h5>${item.nome}</h5>
                            <span>R$ ${dinheiro(item.preco)} x ${item.quantidade}</span>
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-outline-secondary" onclick="diminuirQuantidade(${item.id})">-</button>
                            <button class="btn btn-outline-secondary" disabled>${item.quantidade}</button>
                            <button class="btn btn-outline-secondary" onclick="aumentarQuantidade(${item.id})">+</button>
                            <button class="btn btn-outline-danger" onclick="removerItem(${item.id})">Remover</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        document.getElementById('total-carrinho').innerText = dinheiro(totalPedido());
        atualizarContador();
    }

    function aumentarQuantidade(id) {
        const carrinho = lerCarrinho();
        const item = carrinho.find((produto) => Number(produto.id) === Number(id));

        if (item.estoque && item.quantidade + 1 > Number(item.estoque)) {
            alert('Quantidade excedeu o limite disponivel para este produto.');
            return;
        }

        item.quantidade++;
        salvarCarrinho(carrinho);
        atualizarCarrinho();
    }

    function diminuirQuantidade(id) {
        const carrinho = lerCarrinho();
        const item = carrinho.find((produto) => Number(produto.id) === Number(id));

        if (item.quantidade > 1) {
            item.quantidade--;
            salvarCarrinho(carrinho);
        } else {
            removerItem(id);
            return;
        }

        atualizarCarrinho();
    }

    function removerItem(id) {
        const carrinho = lerCarrinho().filter((produto) => Number(produto.id) !== Number(id));
        salvarCarrinho(carrinho);
        atualizarCarrinho();
    }

    function validarCarrinho() {
        if (lerCarrinho().length === 0) {
            alert('Adicione pelo menos um produto.');
            return false;
        }

        return true;
    }

    atualizarCarrinho();
</script>
<?= $this->endSection() ?>
