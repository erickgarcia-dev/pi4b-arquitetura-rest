<?php

declare(strict_types=1);

require_once __DIR__ . '/api_client.php';

$mensagem_sucesso = null;
$mensagem_erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'criar') {
    $payload = [
        'nome' => $_POST['nome'] ?? '',
        'matricula' => $_POST['matricula'] ?? '',
        'curso' => $_POST['curso'] ?? '',
    ];
    $res = requisitar_api('POST', API_BASE_URL, $payload);

    if ($res['ok']) {
        $mensagem_sucesso = 'Aluno cadastrado com sucesso! (HTTP 201 Created)';
    } else {
        $mensagem_erro = 'Erro ao cadastrar aluno: ' . ($res['erro'] ?? 'falha_desconhecida');
    }
}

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
        .alerta { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-weight: 500; }
        .alerta-sucesso { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alerta-erro { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .form-grid { display: grid; grid-template-columns: 2fr 1fr 2fr; gap: 12px; margin-bottom: 14px; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px; }
        input[type="text"] { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .btn { padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.88rem; }
        .btn-primario { background: #2563eb; color: #fff; }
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

    <?php if ($mensagem_sucesso !== null): ?>
        <div class="alerta alerta-sucesso"><?= $mensagem_sucesso ?></div>
    <?php endif; ?>

    <?php if ($mensagem_erro !== null): ?>
        <div class="alerta alerta-erro"><?= $mensagem_erro ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Cadastrar Novo Aluno</h2>
        <form method="POST" action="index.php">
            <input type="hidden" name="acao" value="criar">
            <div class="form-grid">
                <div>
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" required placeholder="Ex.: Maria Silva">
                </div>
                <div>
                    <label for="matricula">Matrícula</label>
                    <input type="text" id="matricula" name="matricula" required placeholder="Ex.: 2026003">
                </div>
                <div>
                    <label for="curso">Curso</label>
                    <input type="text" id="curso" name="curso" required placeholder="Ex.: Análise e Desenvolvimento de Sistemas">
                </div>
            </div>
            <button type="submit" class="btn btn-primario">Cadastrar Aluno (POST)</button>
        </form>
    </div>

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