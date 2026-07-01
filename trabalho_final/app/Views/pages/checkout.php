<?= $this->extend('templates/totem') ?>

<?= $this->section('conteudo') ?>
<div class="container">
    <div class="topo">
        <div>
            <a class="logo" href="<?= site_url('/') ?>">Lancheria</a>
            <div class="totem-identificacao mt-2">Totem <?= esc($totemId) ?></div>
            <h2 class="mt-3">Checkout</h2>
        </div>
        <a class="btn btn-outline-secondary" href="<?= site_url('carrinho') ?>">Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h4>Conferir pedido</h4>
            <div id="resumo-checkout" class="mb-3"></div>
            <button id="btn-enviar-pedido" class="btn btn-success btn-lg" onclick="enviarPedido()">Confirmar pedido</button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function enviarPedido() {
        const carrinho = lerCarrinho();

        if (carrinho.length === 0) {
            alert('Adicione pelo menos um produto.');
            window.location.href = urlProdutos;
            return;
        }

        const botao = document.getElementById('btn-enviar-pedido');
        botao.disabled = true;
        botao.innerText = 'Enviando...';

        fetch(apiCheckout, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                apiKey: apiKey
            },
            body: JSON.stringify({
                status: 'novo',
                identificador_totem: identificadorTotem,
                produtos: carrinho.map((item) => ({
                    id_produto: item.id,
                    quantidade: item.quantidade,
                    preco_unitario: item.preco
                }))
            })
        })
            .then((resposta) => resposta.json())
            .then((dados) => {
                if (!dados.status) {
                    const mensagem = dados.messages
                        ? Object.values(dados.messages).join('\n')
                        : (dados.message || 'Erro ao enviar pedido.');
                    alert(mensagem);
                    return;
                }

                localStorage.setItem('nota', JSON.stringify({
                    id_pedido: dados.id_pedido,
                    identificador_totem: dados.identificador_totem || identificadorTotem,
                    total: dados.total,
                    itens: carrinho
                }));
                localStorage.removeItem('carrinho');
                window.location.href = urlNota;
            })
            .finally(() => {
                botao.disabled = false;
                botao.innerText = 'Confirmar pedido';
            });
    }

    montarResumoPedido('resumo-checkout');
</script>
<?= $this->endSection() ?>
