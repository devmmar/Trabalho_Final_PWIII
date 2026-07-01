<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Cantina') ?></title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background:
                radial-gradient(circle at top left, rgba(15, 118, 110, .18), transparent 28rem),
                linear-gradient(135deg, rgba(23, 105, 170, .10), rgba(217, 119, 6, .10)),
                #f5f7f9;
            color: #1f2933;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            padding: 24px;
        }

        main {
            width: min(420px, calc(100vw - 32px));
            background: #fff;
            border: 1px solid #d9e2ec;
            border-radius: 8px;
            padding: 34px;
            box-shadow: 0 22px 54px rgba(15, 23, 42, 0.12);
        }

        main::before {
            content: "TF";
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #0f766e, #334155);
            color: #fff;
            font-weight: 800;
            box-shadow: 0 12px 26px rgba(15, 118, 110, .24);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 1.75rem;
            font-weight: 800;
        }

        .subtitle {
            margin: 0 0 24px;
            color: #667085;
            line-height: 1.45;
        }

        form {
            display: grid;
            gap: 14px;
        }

        label {
            display: grid;
            gap: 6px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        input {
            width: 100%;
            border: 1px solid #cfd4dc;
            border-radius: 8px;
            padding: 11px 12px;
            font-size: 1rem;
        }

        input:focus {
            border-color: #1769aa;
            outline: 3px solid rgba(23, 105, 170, 0.15);
        }

        button {
            border: 0;
            border-radius: 8px;
            padding: 12px 14px;
            background: #0f766e;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #115e59;
        }

        .links {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
            font-size: 0.92rem;
        }

        a {
            color: #0f766e;
            text-decoration: none;
            font-weight: 650;
        }

        a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 6px;
            margin: 0 0 16px;
            padding: 10px 12px;
            line-height: 1.4;
        }

        .alert-success {
            background: #ecfdf3;
            color: #027a48;
            border: 1px solid #abefc6;
        }

        .alert-error {
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
        }
    </style>
</head>
<body>
    <main>
        <?= $this->renderSection('conteudo') ?>
    </main>
</body>
</html>
