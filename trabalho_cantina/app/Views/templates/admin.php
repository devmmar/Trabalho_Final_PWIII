<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --app-bg: #f6f8fb;
            --app-panel: #ffffff;
            --app-soft: #eef3f7;
            --app-border: #dce4ec;
            --app-text: #17212b;
            --app-muted: #6b7c8d;
            --app-primary: #0f766e;
            --app-primary-soft: #e7f6f3;
            --app-accent: #d97706;
            --app-success: #1f8a5b;
            --app-warning: #b7791f;
            --app-danger: #c43d4b;
            --app-shadow: 0 18px 45px rgba(17, 31, 44, .08);
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, rgba(15, 118, 110, .12), transparent 28rem),
                linear-gradient(180deg, #ffffff 0, var(--app-bg) 320px);
            color: var(--app-text);
            font-size: .95rem;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .topbar {
            min-height: 68px;
            background: rgba(255, 255, 255, .92);
            border-bottom: 1px solid var(--app-border);
            backdrop-filter: blur(14px);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .brand-mark {
            display: inline-grid; place-items: center; width: 38px; height: 38px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--app-primary), #334155);
            color: #fff;
            font-weight: 800;
            box-shadow: 0 10px 20px rgba(15, 107, 143, .22);
        }

        .brand-title { line-height: 1.1; }
        .brand-title strong { display: block; color: var(--app-text); letter-spacing: 0; }
        .brand-title span { color: var(--app-muted); font-size: .82rem; }

        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 38px;
            padding: 6px 10px;
            border: 1px solid var(--app-border);
            border-radius: 8px;
            background: #fff;
            color: var(--app-text);
        }

        .user-avatar {
            display: inline-grid;
            place-items: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--app-primary-soft);
            color: var(--app-primary);
            font-size: .78rem;
            font-weight: 800;
        }

        .sidebar-desktop {
            min-height: calc(100vh - 68px);
            border-right: 1px solid var(--app-border);
            background: rgba(255, 255, 255, .82);
            position: sticky;
            top: 68px;
        }

        .sidebar-label {
            color: #8493a3;
            font-size: .72rem;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .menu-link {
            display: flex; align-items: center; gap: 10px; padding: 11px 12px;
            text-decoration: none;
            color: #425466;
            border-radius: 8px;
            margin-bottom: 5px;
            font-weight: 650;
            border: 1px solid transparent;
            transition: background-color .16s ease, color .16s ease, border-color .16s ease;
        }
        .menu-link:hover { background-color: var(--app-soft); color: var(--app-text); }
        .menu-link.ativo {
            background-color: var(--app-primary-soft);
            color: var(--app-primary);
            border-color: #bee3ec;
        }

        .menu-icon {
            display: inline-grid;
            place-items: center;
            width: 26px;
            height: 26px;
            border-radius: 7px;
            background: #f3f6f9;
            color: inherit;
            font-size: .82rem;
            font-weight: 800;
            flex: 0 0 auto;
        }

        .menu-link.ativo .menu-icon { background: #fff; }

        .page-shell { max-width: 1200px; }
        .page-title {
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; margin-bottom: 22px;
        }
        .page-title h1 {
            margin: 0;
            font-size: clamp(1.45rem, 2vw, 1.9rem);
            font-weight: 800;
            letter-spacing: 0;
        }
        .page-title p { margin: 5px 0 0; color: var(--app-muted); max-width: 680px; }
        .panel-card {
            background: var(--app-panel);
            border: 1px solid var(--app-border);
            border-radius: 8px;
            box-shadow: var(--app-shadow);
        }

        .panel-card .card-body { padding: 22px; }
        .filter-card { padding: 18px; }
        .form-panel {
            max-width: 760px;
            padding: 24px;
        }

        .btn-primary {
            --bs-btn-bg: var(--app-primary); --bs-btn-border-color: var(--app-primary);
            --bs-btn-hover-bg: #115e59; --bs-btn-hover-border-color: #115e59;
        }

        .btn { border-radius: 8px; font-weight: 650; }
        .btn-sm { --bs-btn-border-radius: 7px; }
        .btn-outline-secondary { --bs-btn-color: #556575; --bs-btn-border-color: #c9d3dd; }
        .btn-outline-primary { --bs-btn-color: var(--app-primary); --bs-btn-border-color: #a8ced9; }
        .btn-outline-success { --bs-btn-color: var(--app-success); --bs-btn-border-color: #9ed4bd; }
        .btn-outline-warning { --bs-btn-color: var(--app-warning); --bs-btn-border-color: #e2c37a; }
        .btn-outline-danger { --bs-btn-color: var(--app-danger); --bs-btn-border-color: #e5a4ad; }

        .form-control, .form-select {
            border-color: #ccd7e2;
            border-radius: 8px;
            min-height: 42px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #5fb5ad;
            box-shadow: 0 0 0 .2rem rgba(15, 118, 110, .13);
        }
        .form-label { color: #354657; font-size: .88rem; }

        .table {
            margin-bottom: 0;
            --bs-table-hover-bg: #f8fbfd;
        }
        .table thead th {
            background: #f6f8fa;
            color: #516171;
            border-bottom: 1px solid var(--app-border);
            font-size: .75rem;
            letter-spacing: .05em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .table tbody td {
            border-color: #edf1f5;
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            min-height: 26px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 750;
            border: 1px solid transparent;
        }
        .status-ok { color: #176647; background: #e6f6ee; border-color: #bfe6d1; }
        .status-off { color: #9d2734; background: #fbe9ec; border-color: #efbac1; }
        .status-neutral { color: #566879; background: #f4f7fa; border-color: #d9e2ea; }

        .product-thumb {
            width: 64px; height: 64px; object-fit: cover; border-radius: 8px;
            border: 1px solid var(--app-border); background: #f8fafc;
        }
        .empty-state {
            border: 1px dashed #bcccdc; border-radius: 8px; padding: 28px;
            text-align: center; color: var(--app-muted); background: #fff;
        }

        .metric-card {
            padding: 18px;
            min-height: 92px;
        }
        .metric-label {
            margin-bottom: 4px;
            color: var(--app-muted);
            font-size: .8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
        }
        .metric-value {
            margin: 0;
            color: var(--app-text);
            font-size: 1.55rem;
            font-weight: 800;
        }

        @media (max-width: 767.98px) {
            .page-title { align-items: flex-start; flex-direction: column; }
            main { padding-top: 20px; }
            .panel-card .card-body { padding: 16px; }
        }
    </style>
</head>
<body>
    <?php
        $uri = service('uri')->getPath();
        $ativo = static function (string $prefixo) use ($uri): string {
            return str_starts_with($uri, $prefixo) ? ' ativo' : '';
        };
        $usuario = session()->get('usuario') ?? [];
        $emailUsuario = (string) ($usuario['email'] ?? '');
        $iniciais = $emailUsuario !== '' ? strtoupper(substr($emailUsuario, 0, 1)) : 'U';
    ?>

    <nav class="navbar topbar px-3">
        <div class="d-flex align-items-center">
            <button class="btn btn-outline-secondary d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-controls="menuMobile">
                Menu
            </button>

            <a class="navbar-brand mb-0 d-flex align-items-center gap-2" href="<?= site_url('admin/lanches') ?>">
                <span class="brand-mark"><i class="bi bi-shop"></i></span>
                <span class="brand-title">
                    <strong>Trabalho Final</strong>
                    <span>Painel da cantina</span>
                </span>
            </a>
        </div>

        <div class="d-none d-sm-flex align-items-center gap-2">
            <?php if (session()->get('logado')): ?>
                <span class="user-chip">
                    <span class="user-avatar"><?= esc($iniciais) ?></span>
                    <span><?= esc($emailUsuario) ?></span>
                </span>
            <?php endif; ?>
            <?php if (session()->get('logado')): ?>
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('logout') ?>">Sair</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 sidebar-desktop p-3 d-none d-md-block">
                <h6 class="sidebar-label mb-3">Menu</h6>

                <a href="<?= site_url('admin/lanches') ?>" class="menu-link<?= $ativo('admin/lanches') ?>"><span class="menu-icon"><i class="bi bi-bag"></i></span>Produtos</a>
                <a href="<?= site_url('admin/estoque') ?>" class="menu-link<?= $ativo('admin/estoque') ?>"><span class="menu-icon"><i class="bi bi-box-seam"></i></span>Estoque</a>
                <a href="<?= site_url('admin/usuarios') ?>" class="menu-link<?= $ativo('admin/usuarios') ?>"><span class="menu-icon"><i class="bi bi-people"></i></span>Usuarios</a>
                <a href="<?= site_url('admin/relatorios/consumo') ?>" class="menu-link<?= $ativo('admin/relatorios/consumo') ?>"><span class="menu-icon"><i class="bi bi-bar-chart"></i></span>Painel de consumo</a>
                <a href="<?= site_url('admin/relatorios/vendas') ?>" class="menu-link<?= $ativo('admin/relatorios/vendas') ?>"><span class="menu-icon"><i class="bi bi-graph-up-arrow"></i></span>Painel de vendas</a>
                <a href="<?= site_url('perfil') ?>" class="menu-link<?= $ativo('perfil') ?>"><span class="menu-icon"><i class="bi bi-person"></i></span>Meus dados</a>
                <?php if (session()->get('logado')): ?>
                    <a href="<?= site_url('logout') ?>" class="menu-link d-sm-none"><span class="menu-icon"><i class="bi bi-box-arrow-right"></i></span>Sair</a>
                <?php endif; ?>
            </aside>

            <main class="col-12 col-md-9 col-lg-10 px-3 px-md-4 py-4">
                <div class="page-shell">
                    <?= $this->renderSection('conteudo') ?>
                </div>
            </main>
        </div>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="menuMobile" aria-labelledby="menuMobileLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="menuMobileLabel">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
        </div>

        <div class="offcanvas-body">
            <a href="<?= site_url('admin/lanches') ?>" class="menu-link<?= $ativo('admin/lanches') ?>"><span class="menu-icon"><i class="bi bi-bag"></i></span>Produtos</a>
            <a href="<?= site_url('admin/estoque') ?>" class="menu-link<?= $ativo('admin/estoque') ?>"><span class="menu-icon"><i class="bi bi-box-seam"></i></span>Estoque</a>
            <a href="<?= site_url('admin/usuarios') ?>" class="menu-link<?= $ativo('admin/usuarios') ?>"><span class="menu-icon"><i class="bi bi-people"></i></span>Usuarios</a>
            <a href="<?= site_url('admin/relatorios/consumo') ?>" class="menu-link<?= $ativo('admin/relatorios/consumo') ?>"><span class="menu-icon"><i class="bi bi-bar-chart"></i></span>Painel de consumo</a>
            <a href="<?= site_url('admin/relatorios/vendas') ?>" class="menu-link<?= $ativo('admin/relatorios/vendas') ?>"><span class="menu-icon"><i class="bi bi-graph-up-arrow"></i></span>Painel de vendas</a>
            <a href="<?= site_url('perfil') ?>" class="menu-link<?= $ativo('perfil') ?>"><span class="menu-icon"><i class="bi bi-person"></i></span>Meus dados</a>
            <?php if (session()->get('logado')): ?>
                <a href="<?= site_url('logout') ?>" class="menu-link"><span class="menu-icon"><i class="bi bi-box-arrow-right"></i></span>Sair</a>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
