# Modelagem e Implementação de API REST para Integração de Sistemas

Projeto desenvolvido para a disciplina **Projeto Integrador IV-B** do curso Superior de Tecnologia em **Análise e Desenvolvimento de Sistemas** da **Universidade Católica de Pelotas (UCPel)**[cite: 3, 4].

* **Autores:** Érick Ferreira Garcia e João Ortiz[cite: 3, 4]
* **Docentes Orientadores:** Prof. Alessander Osorio e Profa. Morgana Macedo Azevedo da Rosa[cite: 3, 4]
* **Ano:** 2026[cite: 3, 4]

---

## Visão Geral e Arquitetura

O sistema implementa um cenário de **Gestão Acadêmica** (recurso `/alunos`) estruturado em **três camadas lógicas** desacopladas, comunicando-se via protocolo **HTTP** e troca de mensagens padronizadas em **JSON**[cite: 5, 11, 14]:

```text
┌─────────────────────────┐      HTTP / JSON      ┌─────────────────────────┐      SQL Parametrizado      ┌─────────────────────────┐
│  Camada de Apresentação │ ────────────────────► │   Camada de Serviços    │ ──────────────────────────► │  Camada de Persistência │
│    Cliente Web (PHP)    │ ◄──────────────────── │  API REST (Python/Flask)│ ◄────────────────────────── │   SQLite (banco_pi.db)  │
└─────────────────────────┘    Status 200..404    └─────────────────────────┘          Registros          └─────────────────────────┘
```

* **Camada de Persistência (`SQLite`):** Armazena a tabela `alunos` no arquivo `banco_pi.db` (gerado automaticamente na primeira execução com 2 registros iniciais), garantindo chave primária autoincremental (`id`) e restrição de unicidade (`UNIQUE`) no campo `matricula`[cite: 12, 13, 17].
* **Camada de Serviços (`Python + Flask`):** API RESTful *stateless* (`app.py`) que centraliza o acesso ao banco de dados, valida regras de negócio, habilita CORS (`flask-cors`) e devolve todas as respostas — inclusive erros — em JSON[cite: 9, 13].
* **Camada de Apresentação (`PHP 8.3`):** Cliente web (`cliente_php/`) que consome os endpoints via requisições HTTP *server-side*, sem acesso direto ao banco de dados, aplicando sanitização com `htmlspecialchars` (prevenção contra XSS) e tratamento amigável de erros[cite: 9, 13, 14, 31, 34].

---

## Estrutura do Repositório

```text
pi4b-arquitetura-rest/
├── app.py                  # API RESTful em Python/Flask e inicialização do SQLite
├── banco_pi.db             # Banco de dados SQLite (gerado automaticamente ao rodar app.py)
└── cliente_php/
    ├── api_client.php      # Cliente HTTP server-side (stream_context_create)
    └── index.php           # Interface web CRUD e tratamento de erros/XSS
```

---

## Contrato dos Endpoints REST

Todas as requisições com corpo utilizam `Content-Type: application/json`, e erros seguem o padrão `{"erro": "descricao_do_erro"}`[cite: 15].

| Método | Rota | Descrição | Sucesso | Erros Documentados |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/alunos` | Lista todos os alunos cadastrados | `200 OK` | — |
| `GET` | `/alunos/{id}` | Consulta um aluno específico pelo ID | `200 OK` | `404 Not Found` |
| `POST` | `/alunos` | Cadastra um novo aluno (`nome`, `matricula`, `curso`) | `201 Created` | `400 Bad Request` |
| `PUT` | `/alunos/{id}` | Atualiza os dados de um aluno existente | `200 OK` | `400 Bad Request`, `404 Not Found` |
| `DELETE` | `/alunos/{id}` | Remove um aluno pelo ID | `200 OK` | `404 Not Found` |

### Exemplo de Payload JSON (`GET /alunos`)

```json
[
  {
    "id": 1,
    "nome": "Érick Garcia",
    "matricula": "2026001",
    "curso": "Análise e Desenvolvimento de Sistemas"
  },
  {
    "id": 2,
    "nome": "João Ortiz",
    "matricula": "2026002",
    "curso": "Análise e Desenvolvimento de Sistemas"
  }
]
```

---

## Como Executar Localmente

### Pré-requisitos
* Python 3.10+ (`flask` e `flask-cors`)
* PHP 8.1+ (com suporte nativo a JSON)

### 1. Clonar o repositório e instalar dependências da API

```bash
git clone [https://github.com/erickgarcia-dev/pi4b-arquitetura-rest.git](https://github.com/erickgarcia-dev/pi4b-arquitetura-rest.git)
cd pi4b-arquitetura-rest
pip install flask flask-cors
```

### 2. Iniciar a Camada de Serviços (API Flask — Porta 5000)

```bash
python app.py
```

A API ficará disponível em `http://127.0.0.1:5000/alunos`[cite: 17].

### 3. Iniciar a Camada de Apresentação (Cliente PHP — Porta 8080)

Em um segundo terminal, na raiz do projeto:

```bash
php -S 127.0.0.1:8080 -t cliente_php
```

Acesse `http://127.0.0.1:8080` no navegador para utilizar a interface web integrada.

---

## Segurança e Boas Práticas Implementadas

* **Prevenção contra SQL Injection:** Consultas executadas via parâmetros (`?`) no módulo `sqlite3`[cite: 12, 33].
* **Prevenção contra XSS:** Escape de caracteres especiais HTML via `htmlspecialchars` em todas as saídas renderizadas no cliente PHP[cite: 31, 34].
* **Resiliência na Integração:** Tratamento de *timeout* e indisponibilidade da API na camada cliente, exibindo alertas claros sem quebra da interface[cite: 32].
* **Versionamento:** Desenvolvimento incremental organizado em *feature branches* integradas à `main` via Pull Requests[cite: 16].