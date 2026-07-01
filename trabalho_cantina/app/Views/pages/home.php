<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabalho Final</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f5f7f9;
            color: #1f2933;
            font-family: Arial, Helvetica, sans-serif;
        }

        main {
            width: min(680px, calc(100vw - 32px));
            background: #fff;
            border: 1px solid #d9e2ec;
            border-radius: 8px;
            padding: 36px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .08);
        }

        h1 { margin: 0 0 8px; }
        p { color: #66788a; line-height: 1.5; }
        a {
            display: inline-block;
            margin-top: 12px;
            padding: 12px 16px;
            border-radius: 6px;
            background: #1769aa;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <main>
        <h1>Painel da cantina</h1>
        <p>Gerencie produtos, estoque e os proximos paineis da Parte 3 do trabalho final.</p>
        <a href="<?= site_url('/admin/lanches') ?>">Acessar painel</a>
    </main>
</body>
</html>
