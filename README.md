# 💰 Gestão Financeira Web

Sistema completo de **Gestão Financeira Pessoal** desenvolvido com **Laravel 10**, **Bootstrap 5** e **Chart.js**. Permite controlar receitas, despesas, categorias, fazer upload de extratos bancários e visualizar relatórios financeiros interativos.

---

## 📋 Funcionalidades

### 🔐 Autenticação
- Registro e login de usuários
- Proteção de rotas para usuários autenticados
- Gerenciamento de perfil e alteração de senha

### 📊 Dashboard
- Cards com resumo financeiro: total de receitas, despesas e saldo
- Gráfico de barras: receitas vs despesas nos últimos 6 meses
- Gráfico de pizza (donut): distribuição de gastos por categoria
- Listagem das últimas 5 transações

### 💸 Transações Financeiras (CRUD completo)
- Cadastro de receitas e despesas
- Classificação por categoria
- Filtros por tipo, categoria, data inicial e data final
- Paginação de resultados (15 por página)
- Observações opcionais por lançamento

### 🏷️ Categorias
- Criação e edição de categorias personalizadas
- Tipos: Receita, Despesa ou Ambos
- Contagem de transações vinculadas

### 📁 Upload de Arquivos
- Upload de extratos bancários (CSV, OFX, XLSX)
- Upload de relatórios fiscais (PDF)
- Suporte a arquivos de até 10MB
- Listagem e exclusão de arquivos enviados

### 📈 Relatórios
- Filtro por ano de referência
- Totais anuais de receitas, despesas e saldo
- Gráfico de barras com detalhamento mensal
- Gráfico de pizza por categoria no ano selecionado
- Tabela detalhada mês a mês com totalizador anual

---

## 🛠️ Tecnologias Utilizadas

| Tecnologia     | Versão    | Finalidade                          |
|----------------|-----------|-------------------------------------|
| Laravel        | 10.x      | Framework PHP backend               |
| PHP            | 8.1+      | Linguagem de programação            |
| MySQL          | 8.0+      | Banco de dados relacional           |
| Bootstrap      | 5.3       | Framework CSS responsivo            |
| Chart.js       | 4.x       | Gráficos interativos                |
| Vite           | 5.x       | Build de assets frontend            |
| Bootstrap Icons| 1.11      | Ícones SVG                          |
| Laravel Breeze | 1.x       | Scaffolding de autenticação         |

---

## 📁 Estrutura do Banco de Dados

### Tabela `users`
Gerenciada pelo Laravel Breeze (padrão Laravel).

### Tabela `categorias`
| Campo       | Tipo                              | Descrição                    |
|-------------|-----------------------------------|------------------------------|
| id          | bigint (PK)                       | Identificador único          |
| nome        | string(100)                       | Nome da categoria            |
| tipo        | enum(receita, despesa, ambos)     | Classificação da categoria   |
| created_at  | timestamp                         | Data de criação              |
| updated_at  | timestamp                         | Data de atualização          |

### Tabela `transacoes`
| Campo        | Tipo                        | Descrição                        |
|--------------|-----------------------------|----------------------------------|
| id           | bigint (PK)                 | Identificador único              |
| user_id      | bigint (FK → users)         | Usuário dono da transação        |
| descricao    | string(255)                 | Descrição do lançamento          |
| valor        | decimal(10,2)               | Valor monetário                  |
| tipo         | enum(receita, despesa)      | Tipo da transação                |
| categoria_id | bigint (FK → categorias)    | Categoria (nullable)             |
| data         | date                        | Data da transação                |
| observacao   | text (nullable)             | Observação adicional             |
| created_at   | timestamp                   | Data de criação                  |
| updated_at   | timestamp                   | Data de atualização              |

### Tabela `arquivos_uploads`
| Campo        | Tipo                                    | Descrição                    |
|--------------|-----------------------------------------|------------------------------|
| id           | bigint (PK)                             | Identificador único          |
| user_id      | bigint (FK → users)                     | Usuário que fez o upload     |
| nome_arquivo | string(255)                             | Nome original do arquivo     |
| tipo         | enum(extrato, relatorio_fiscal, outro)  | Tipo do arquivo              |
| caminho      | string(255)                             | Caminho no storage           |
| extensao     | string(10) (nullable)                   | Extensão do arquivo          |
| tamanho      | bigint (nullable)                       | Tamanho em bytes             |
| created_at   | timestamp                               | Data de criação              |
| updated_at   | timestamp                               | Data de atualização          |

---

## 🚀 Instalação e Execução

### Pré-requisitos
- PHP 8.1 ou superior
- Composer 2.x
- Node.js 18+ e npm
- MySQL 8.0+

### Passo a Passo

**1. Clone o repositório**
```bash
git clone https://github.com/MarceloBrito1/gestao-financeira-web.git
cd gestao-financeira-web
```

**2. Instale as dependências PHP**
```bash
composer install
```

**3. Instale as dependências Node.js**
```bash
npm install
```

**4. Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Configure o banco de dados**

Edite o arquivo `.env` com suas credenciais MySQL:
```env
DB_DATABASE=gestao_financeira
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

**6. Execute as migrations e seeders**
```bash
php artisan migrate --seed
```

**7. Compile os assets**
```bash
npm run build
```

**8. Configure o storage (para uploads)**
```bash
php artisan storage:link
```

**9. Inicie o servidor**
```bash
php artisan serve
```

Acesse em: **http://localhost:8000**

### Usuário de Demonstração
Após executar os seeders, use as credenciais abaixo para testar:
- **E-mail:** `demo@gestaofinanceira.com`
- **Senha:** `password`

---

## 🗂️ Estrutura do Projeto

```
gestao-financeira-web/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php      # Dashboard com resumo financeiro
│   │   ├── TransacaoController.php      # CRUD de transações
│   │   ├── CategoriaController.php      # CRUD de categorias
│   │   ├── UploadController.php         # Upload de arquivos
│   │   └── RelatorioController.php      # Relatórios financeiros
│   ├── Models/
│   │   ├── Transacao.php                # Model de transação
│   │   ├── Categoria.php                # Model de categoria
│   │   └── ArquivoUpload.php            # Model de arquivo
│   └── Policies/
│       └── TransacaoPolicy.php          # Autorização de transações
├── database/
│   ├── migrations/                      # Estrutura do banco de dados
│   └── seeders/
│       ├── CategoriaSeeder.php          # Categorias iniciais
│       └── TransacaoSeeder.php          # Transações e usuário demo
├── resources/
│   ├── css/app.css                      # Estilos Bootstrap + customizações
│   ├── js/app.js                        # Bootstrap JS + Chart.js
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php            # Layout principal (sidebar + navbar)
│       │   └── guest.blade.php          # Layout para autenticação
│       ├── dashboard.blade.php          # Página do dashboard
│       ├── transacoes/                  # Views de transações
│       ├── categorias/                  # Views de categorias
│       ├── uploads/                     # Views de upload
│       ├── relatorios/                  # Views de relatórios
│       └── auth/                        # Views de autenticação
└── routes/
    └── web.php                          # Definição de todas as rotas
```

---

## 📄 Licença

Este projeto é de código aberto e está disponível sob a [MIT License](LICENSE).

---

**Desenvolvido com ❤️ usando Laravel 10 + Bootstrap 5 + Chart.js**
