<?= $this->extend('templates/cozinha') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Pedido #<?= esc($idPedido) ?></h1>
        <p class="text-secondary mb-0">Confira os itens antes de finalizar ou cancelar.</p>
    </div>
    <a class="btn btn-outline-dark" href="<?= site_url('/') ?>">Voltar</a>
</div>

<div id="mensagem" class="alert alert-secondary">Carregando pedido...</div>

<section id="detalhes-pedido" class="d-none">
    <div class="cupom-area">
        <div class="cupom-fiscal">
            <div class="cupom-titulo">
                <h2 class="h4 mb-1">Lancheria</h2>
                <p class="mb-1">Cupom da cozinha</p>
                <p class="mb-1">Totem: <strong id="totem-pedido"></strong></p>
                <p class="mb-0">Pedido #<?= esc($idPedido) ?></p>
            </div>

            <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                <span id="status-pedido" class="badge"></span>
                <strong id="data-pedido"></strong>
            </div>

            <div id="itens-pedido"></div>

            <div class="cupom-total d-flex justify-content-between">
                <strong>Total</strong>
                <strong id="total-pedido"></strong>
            </div>
        </div>
    </div>

    <div id="acoes-pedido" class="d-flex flex-wrap justify-content-center gap-2 mt-4">
        <form action="<?= site_url('pedido/' . $idPedido . '/cancelar') ?>" method="post">
            <button class="btn btn-outline-danger" type="submit">Cancelar pedido</button>
        </form>
        <form id="form-preparar" action="<?= site_url('pedido/' . $idPedido . '/preparar') ?>" method="post">
            <button class="btn btn-warning" type="submit">Iniciar preparo</button>
        </form>
        <form action="<?= site_url('pedido/' . $idPedido . '/finalizar') ?>" method="post">
            <button class="btn btn-success" type="submit">Finalizar pedido</button>
        </form>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const idPedido = <?= (int) $idPedido ?>;

    async function carregarPedido() {
        const mensagem = document.getElementById('mensagem');
        const detalhes = document.getElementById('detalhes-pedido');

        try {
            const resposta = await fetch(`${apiPedidos}/${idPedido}`, {
                headers: { apiKey: apiKey },
            });

            if (!resposta.ok) {
                throw new Error('Pedido nao encontrado.');
            }

            const dados = await resposta.json();
            const pedido = dados.pedido;
            const status = document.getElementById('status-pedido');

            status.className = `badge ${classeStatus(pedido.status)}`;
            status.innerText = textoStatus(pedido.status);
            document.getElementById('totem-pedido').innerText = pedido.identificador_totem || 'TOTEM-01';
            document.getElementById('data-pedido').innerText = pedido.created_at || '';
            document.getElementById('total-pedido').innerText = `R$ ${dinheiro(pedido.total)}`;
            document.getElementById('itens-pedido').innerHTML = dados.produtos.map((produto) => `
                <div class="cupom-item">
                    <div class="d-flex justify-content-between gap-3">
                        <span>${produto.quantidade}x ${produto.nome}</span>
                        <strong>R$ ${dinheiro(produto.quantidade * produto.preco_unitario)}</strong>
                    </div>
                    <small>Valor unitario: R$ ${dinheiro(produto.preco_unitario)}</small>
                </div>
            `).join('');

            if (pedido.status !== 'novo') {
                document.getElementById('form-preparar').classList.add('d-none');
            }

            if (['finalizado', 'cancelado'].includes(pedido.status)) {
                document.getElementById('acoes-pedido').classList.add('d-none');
            }

            mensagem.className = 'd-none';
            detalhes.classList.remove('d-none');
        } catch (erro) {
            detalhes.classList.add('d-none');
            mensagem.className = 'alert alert-danger';
            mensagem.innerText = erro.message;
        }
    }

    carregarPedido();
</script>
<?= $this->endSection() ?>
