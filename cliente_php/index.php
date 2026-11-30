<?php

declare(strict_types=1);

require_once __DIR__ . '/api_client.php';

/**
 * Escapa caracteres especiais HTML para prevenção contra XSS (Risco 6.6).
 */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Traduz os códigos de erro JSON da API em mensagens amigáveis ao usuário.
 */
function mensagem_erro_amigavel(?string $codigo_erro): string
{
    return match ($codigo_erro) {
        'campos_obrigatorios_ausentes' => 'Preencha todos os campos obrigatórios (Nome, Matrícula e Curso).',
        'matricula_ja_cadastrada' => 'A matrícula informada já está cadastrada no sistema.',
        'aluno_nao_encontrado' => 'O aluno solicitado não foi encontrado na base de dados.',
        default => (string) $codigo_erro,
    };
}

$mensagem_sucesso = null;
$mensagem_erro = null;
$aluno_edicao = null;

// 1. Processa ações de escrita (POST, PUT, DELETE via formulário PHP)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'criar') {
        $payload = [
            'nome' => $_POST['nome'] ?? '',
            'matricula' => $_POST['matricula'] ?? '',
            'curso' => $_POST['curso'] ?? '',
        ];
        $res = requisitar_api('POST', API_BASE_URL, $payload);

        if ($res['ok']) {
            $mensagem_sucesso = 'Aluno cadastrado com sucesso! (HTTP 201 Created)';
        } else {
            $mensagem_erro = mensagem_erro_amigavel($res['erro']);
        }
    } elseif ($acao === 'atualizar') {
        $id = (int) ($_POST['id'] ?? 0);
        $payload = [
            'nome' => $_POST['nome'] ?? '',
            'matricula' => $_POST['matricula'] ?? '',
            'curso' => $_POST['curso'] ?? '',
        ];
        $res = requisitar_api('PUT', API_BASE_URL . '/' . $id, $payload);

        if ($res['ok']) {
            $mensagem_sucesso = "Dados do aluno #{$id} atualizados com sucesso! (HTTP 200 OK)";
        } else {
            $mensagem_erro = mensagem_erro_amigavel($res['erro']);
        }
    } elseif ($acao === 'excluir') {
        $id = (int) ($_POST['id'] ?? 0);
        $res = requisitar_api('DELETE', API_BASE_URL . '/' . $id);

        if ($res['ok']) {
            $mensagem_sucesso = "Aluno #{$id} removido com sucesso! (HTTP 200 OK)";
        } else {
            $mensagem_erro = mensagem_erro_amigavel($res['erro']);
        }
    }
}

// 2. Carrega dados de um aluno específico caso o usuário clique em "Editar" (GET /alunos/{id})
if (isset($_GET['editar'])) {
    $id_editar = (int) $_GET['editar'];
    $res_busca = requisitar_api('GET', API_BASE_URL . '/' . $id_editar);

    if ($res_busca['ok'] && is_array($res_busca['dados'])) {
        $aluno_edicao = $res_busca['dados'];
    } else {
        $mensagem_erro = mensagem_erro_amigavel($res_busca['erro']);
    }
}

// 3. Consulta a lista completa de alunos para exibição (GET /alunos)
$res_lista = requisitar_api('GET', API_BASE_URL);
$alunos = [];

if ($res_lista['ok'] && is_array($res_lista['dados'])) {
    $alunos = $res_lista['dados'];
} elseif ($mensagem_erro === null) {
    $mensagem_erro = mensagem_erro_amigavel($res_lista['erro']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Acadêmica — Cliente Web PHP (API REST)</title>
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
        .btn { padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; font-size: 0.88rem; }
        .btn-primario { background: #2563eb; color: #fff; }
        .btn-secundario { background: #64748b; color: #fff; }
        .btn-editar { background: #f59e0b; color: #fff; padding: 5px 10px; font-size: 0.82rem; }
        .btn-excluir { background: #dc2626; color: #fff; padding: 5px 10px; font-size: 0.82rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-size: 0.85rem; text-transform: uppercase; color: #475569; }
        .acoes { display: flex; gap: 6px; }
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
        <div class="alerta alerta-sucesso"><?= e($mensagem_sucesso) ?></div>
    <?php endif; ?>

    <?php if ($mensagem_erro !== null): ?>
        <div class="alerta alerta-erro"><?= e($mensagem_erro) ?></div>
    <?php endif; ?>

    <div class="card">
        <h2><?= $aluno_edicao ? 'Editar Aluno #' . e($aluno_edicao['id']) : 'Cadastrar Novo Aluno' ?></h2>
        <form method="POST" action="index.php">
            <input type="hidden" name="acao" value="<?= $aluno_edicao ? 'atualizar' : 'criar' ?>">
            <?php if ($aluno_edicao): ?>
                <input type="hidden" name="id" value="<?= e($aluno_edicao['id']) ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div>
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" required
                           value="<?= e($aluno_edicao['nome'] ?? '') ?>"
                           placeholder="Ex.: Maria Silva">
                </div>
                <div>
                    <label for="matricula">Matrícula</label>
                    <input type="text" id="matricula" name="matricula" required
                           value="<?= e($aluno_edicao['matricula'] ?? '') ?>"
                           placeholder="Ex.: 2026003">
                </div>
                <div>
                    <label for="curso">Curso</label>
                    <input type="text" id="curso" name="curso" required
                           value="<?= e($aluno_edicao['curso'] ?? '') ?>"
                           placeholder="Ex.: Análise e Desenvolvimento de Sistemas">
                </div>
            </div>

            <button type="submit" class="btn btn-primario">
                <?= $aluno_edicao ? 'Salvar Alterações (PUT)' : 'Cadastrar Aluno (POST)' ?>
            </button>
            <?php if ($aluno_edicao): ?>
                <a href="index.php" class="btn btn-secundario">Cancelar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Alunos Cadastrados (GET /alunos)</h2>
        <?php if (empty($alunos)): ?>
            <p class="vazio">Nenhum aluno cadastrado ou serviço indisponível no momento.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Matrícula</th>
                        <th>Curso</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td><?= e($aluno['id']) ?></td>
                            <td><?= e($aluno['nome']) ?></td>
                            <td><?= e($aluno['matricula']) ?></td>
                            <td><?= e($aluno['curso']) ?></td>
                            <td class="acoes">
                                <a href="index.php?editar=<?= e($aluno['id']) ?>" class="btn btn-editar">Editar</a>
                                <form method="POST" action="index.php" style="display:inline;"
                                      onsubmit="return confirm('Deseja remover este aluno?');">
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id" value="<?= e($aluno['id']) ?>">
                                    <button type="submit" class="btn btn-excluir">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>