<?php

declare(strict_types=1);

require_once __DIR__ . '/api_client.php';

$res_lista = requisitar_api('GET', API_BASE_URL);
$alunos = ($res_lista['ok'] && is_array($res_lista['dados'])) ? $res_lista['dados'] : [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Acadêmica — Cliente Web PHP</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { background: #f4f6f9; color: #1f2937; margin: 0; padding: 24px; }
        .container { max-width: 920px; margin: 0 auto; }
        header { background: #1e3a8a; color: #fff; padding: 20px 24px; border-radius: 8px; margin-bottom: 20px; }
        header h1 { margin: 0 0 4px; font-size: 1.4rem; }
        header p { margin: 0; font-size: 0.9rem; opacity: 0.9; }
        .card { background: #fff; padding: 20px 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .card h2 { margin-top: 0; font-size: 1.1rem; color: #1e3a8a; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-size: 0.85rem; text-transform: uppercase; color: #475569; }
        .vazio { text-align: center; color: #64748b; padding: 20px; }
    </style>
</head>
<body>
<div class="container">
    <header>
        <h1>Sistema de Gestão Acadêmica — Camada de Apresentação (PHP)</h1>
        <p>Consumo desacoplado da API REST (Python + Flask + SQLite) via HTTP / JSON</p>
    </header>

    <div class="card">
        <h2>Alunos Cadastrados (GET /alunos)</h2>
        <?php if (empty($alunos)): ?>
            <p class="vazio">Nenhum aluno cadastrado no momento.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Matrícula</th>
                        <th>Curso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td><?= $aluno['id'] ?></td>
                            <td><?= $aluno['nome'] ?></td>
                            <td><?= $aluno['matricula'] ?></td>
                            <td><?= $aluno['curso'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>