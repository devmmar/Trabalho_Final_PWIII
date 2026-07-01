<?= $this->extend('templates/cozinha') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Pedidos</h1>
        <p class="text-secondary mb-0">Acompanhe os pedidos enviados pelo totem.</p>
    </div>
    <button class="btn btn-dark" id="btn-atualizar" type="button">Atualizar</button>
</div>

<div class="filtros-pedidos d-flex gap-2 mb-3" aria-label="Filtros de pedidos">
    <button class="btn btn-dark btn-sm" type="button" data-filtro="ativos">Ativos</button>
    <button class="btn btn-outline-dark btn-sm" type="button" data-filtro="todos">Todos</button>
    <button class="btn btn-outline-dark btn-sm" type="button" data-filtro="novo">Novos</button>
    <button class="btn btn-outline-dark btn-sm" type="button" data-filtro="em_preparo">Em preparo</button>
    <button class="btn btn-outline-dark btn-sm" type="button" data-filtro="finalizado">Finalizados</button>
    <button class="btn btn-outline-dark btn-sm" type="button" data-filtro="cancelado">Cancelados</button>
</div>

<div id="mensagem" class="alert alert-secondary">Carregando pedidos...</div>
<div id="lista-pedidos" class="d-grid gap-3"></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let filtroAtual = 'ativos';
    let pedidosCarregados = [];

    async function carregarPedidos() {
        const mensagem = document.getElementById('mensagem');
        const botao = document.getElementById('btn-atualizar');

        botao.disabled = true;

        try {
            const resposta = await fetch(apiPedidos, {
                headers: { apiKey: apiKey },
            });

            if (!resposta.ok) {
                throw new Error('Nao foi possivel buscar os pedidos.');
            }

            pedidosCarregados = await resposta.json();
            renderizarPedidos();
        } catch (erro) {
            pedidosCarregados = [];
            renderizarPedidos(erro.message);
        } finally {
            botao.disabled = false;
        }
    }

    function renderizarPedidos(erro = null) {
        const mensagem = document.getElementById('mensagem');
        const lista = document.getElementById('lista-pedidos');

        if (erro) {
            lista.innerHTML = '';
            mensagem.className = 'alert alert-danger';
            mensagem.innerText = erro;
            return;
        }

        const pedidosFiltrados = pedidosCarregados.filter((pedido) => {
            if (filtroAtual === 'todos') {
                return true;
            }

            if (filtroAtual === 'ativos') {
                return ['novo', 'em_preparo'].includes(pedido.status);
            }

            return pedido.status === filtroAtual;
        });

        if (pedidosFiltrados.length === 0) {
            lista.innerHTML = '';
            mensagem.className = 'alert alert-info';

            if (pedidosCarregados.length === 0) {
                mensagem.className = 'alert alert-info';
                mensagem.innerText = 'Nenhum pedido foi realizado.';
                return;
            }

            mensagem.innerText = 'Nenhum pedido encontrado neste filtro.';
            return;
        }

        mensagem.className = 'd-none';
        lista.innerHTML = pedidosFiltrados.map((pedido) => `
            <div class="pedido-linha bg-white border rounded p-3" data-status="${pedido.status}">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <strong class="fs-5">Pedido #${pedido.id}</strong>
                            <span class="badge ${classeStatus(pedido.status)}">${textoStatus(pedido.status)}</span>
                        </div>
                        <div class="fw-semibold">${pedido.identificador_totem || 'TOTEM-01'}</div>
                        <span class="text-secondary">${pedido.created_at || ''}</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <strong>R$ ${dinheiro(pedido.total)}</strong>
                        <a class="btn btn-outline-dark" href="${urlPedido}/${pedido.id}">Ver pedido</a>
                    </div>
                </div>
            </div>
        `).join('');
    }

    document.querySelectorAll('[data-filtro]').forEach((botao) => {
        botao.addEventListener('click', () => {
            filtroAtual = botao.dataset.filtro;

            document.querySelectorAll('[data-filtro]').forEach((item) => {
                item.className = item === botao ? 'btn btn-dark btn-sm' : 'btn btn-outline-dark btn-sm';
            });

            renderizarPedidos();
        });
    });

    document.getElementById('btn-atualizar').addEventListener('click', carregarPedidos);
    carregarPedidos();
    setInterval(carregarPedidos, 10000);
</script>
<?= $this->endSection() ?>
