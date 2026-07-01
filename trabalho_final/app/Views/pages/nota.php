<?= $this->extend('templates/totem') ?>

<?= $this->section('conteudo') ?>
<div class="container cupom-area">
    <div>
        <section class="cupom-fiscal">
            <div class="cupom-titulo">
                <h1 class="h4 mb-1">Lancheria</h1>
                <p class="mb-1">Cupom do pedido</p>
                <p class="mb-1">Totem: <strong id="totem-pedido"></strong></p>
                <p class="mb-0">Pedido numero: <strong id="numero-pedido"></strong></p>
            </div>

            <div id="nota-itens"></div>

            <div class="cupom-total d-flex justify-content-between">
                <strong>Total</strong>
                <strong>R$ <span id="nota-total"></span></strong>
            </div>
        </section>

        <div class="text-center mt-3">
            <a class="btn btn-dark" href="<?= site_url('/') ?>" onclick="novoPedido()">Novo pedido</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function montarNota() {
        const nota = JSON.parse(localStorage.getItem('nota') || 'null');

        if (!nota) {
            document.getElementById('nota-itens').innerHTML = '<div class="alert alert-warning">Nenhum pedido finalizado.</div>';
            document.getElementById('nota-total').innerText = '0,00';
            return;
        }

        document.getElementById('numero-pedido').innerText = nota.id_pedido;
        document.getElementById('totem-pedido').innerText = nota.identificador_totem || identificadorTotem;
        document.getElementById('nota-total').innerText = dinheiro(nota.total);
        document.getElementById('nota-itens').innerHTML = `
            ${nota.itens.map((item) => `
                <div class="cupom-item">
                    <div class="d-flex justify-content-between gap-3">
                        <span>${item.quantidade}x ${item.nome}</span>
                        <strong>R$ ${dinheiro(item.preco * item.quantidade)}</strong>
                    </div>
                    <small>Valor unitario: R$ ${dinheiro(item.preco)}</small>
                </div>
            `).join('')}
        `;
    }

    function novoPedido() {
        localStorage.removeItem('nota');
        localStorage.removeItem('carrinho');
    }

    montarNota();
</script>
<?= $this->endSection() ?>
