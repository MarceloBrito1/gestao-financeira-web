# 💰 Gestão Financeira Web

Sistema web completo de gestão financeira pessoal construído com Python Flask.

## ✨ Funcionalidades

- **Dashboard interativo** com cards de resumo (receitas, despesas, saldo) e gráficos em tempo real
- **Upload de arquivos** CSV, XLSX, XLS e PDF com processamento automático de transações
- **Relatórios detalhados** com gráficos de barras, linhas e pizza
- **Filtros avançados** por data, arquivo e tipo de transação
- **Autenticação segura** com Flask-Login e senhas criptografadas (Werkzeug)
- **Interface responsiva** com Bootstrap 5, sidebar fixa e suporte a dispositivos móveis
- **Detecção automática de colunas** em arquivos CSV/Excel (português e inglês)
- **Drag & drop** na área de upload de arquivos

## 🛠️ Tecnologias

| Camada | Tecnologia |
|--------|-----------|
| Backend | Python 3.10+, Flask 3.0 |
| ORM | Flask-SQLAlchemy (SQLite) |
| Autenticação | Flask-Login, Werkzeug |
| Processamento | pandas, openpyxl |
| Frontend | Bootstrap 5.3, Chart.js 4, Font Awesome 6 |
| Configuração | python-dotenv |

## 🚀 Instalação

```bash
# 1. Clone o repositório
git clone https://github.com/seu-usuario/gestao-financeira-web.git
cd gestao-financeira-web

# 2. Crie e ative o ambiente virtual
python -m venv venv
source venv/bin/activate        # Linux/macOS
# venv\Scripts\activate         # Windows

# 3. Instale as dependências
pip install -r requirements.txt

# 4. Configure as variáveis de ambiente
cp .env.example .env
# Edite .env e defina uma SECRET_KEY segura

# 5. Execute a aplicação
python app.py
```

Acesse: **http://localhost:5000**

## 🔐 Credenciais Padrão

| Usuário | Senha |
|---------|-------|
| `admin` | `demo` |

> ⚠️ Altere a senha após o primeiro acesso em produção.

## 📁 Formatos de Arquivo Suportados

### CSV / Excel (`.csv`, `.xlsx`, `.xls`)

O sistema detecta automaticamente as colunas. Nomes reconhecidos:

| Campo | Nomes aceitos |
|-------|--------------|
| **Data** | `data`, `date`, `data_lancamento`, `dt_lancamento` |
| **Descrição** | `descricao`, `description`, `historico`, `memo`, `lancamento` |
| **Valor** | `valor`, `amount`, `value`, `credito_debito`, `vlr_lancamento`, `saldo` |

Valores no formato brasileiro (`R$ 1.234,56`) são convertidos automaticamente.

### PDF (`.pdf`)

Arquivos PDF são armazenados mas não processados automaticamente para extração de transações.

## 📂 Estrutura do Projeto

```
gestao-financeira-web/
├── app.py                  # Aplicação principal Flask
├── requirements.txt        # Dependências Python
├── .env.example            # Exemplo de variáveis de ambiente
├── static/
│   ├── css/style.css       # Estilos personalizados
│   └── js/charts.js        # Helpers Chart.js
└── templates/
    ├── base.html           # Template base com sidebar
    ├── login.html          # Página de login
    ├── dashboard.html      # Dashboard principal
    ├── upload.html         # Upload de arquivos
    └── reports.html        # Relatórios e análises
```

## 📄 Licença

MIT License — consulte o arquivo [LICENSE](LICENSE) para detalhes.
