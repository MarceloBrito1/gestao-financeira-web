from __future__ import annotations

import json
import os
import re
import uuid
from datetime import datetime

import pandas as pd
from dotenv import load_dotenv
from flask import (
    Flask,
    flash,
    jsonify,
    redirect,
    render_template,
    request,
    send_from_directory,
    url_for,
)
from flask_login import (
    LoginManager,
    UserMixin,
    login_required,
    login_user,
    logout_user,
    current_user,
)
from flask_sqlalchemy import SQLAlchemy
from werkzeug.security import check_password_hash, generate_password_hash
from werkzeug.utils import secure_filename

load_dotenv()

app = Flask(__name__)
app.config['SECRET_KEY'] = os.environ.get('SECRET_KEY', 'dev-secret-key-change-in-production')
app.config['SQLALCHEMY_DATABASE_URI'] = os.environ.get('DATABASE_URL', 'sqlite:///gestao_financeira.db')
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False
app.config['UPLOAD_FOLDER'] = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'uploads')
app.config['MAX_CONTENT_LENGTH'] = 16 * 1024 * 1024
app.config['ALLOWED_EXTENSIONS'] = {'csv', 'xlsx', 'xls', 'pdf'}

db = SQLAlchemy(app)

login_manager = LoginManager(app)
login_manager.login_view = 'login'
login_manager.login_message = 'Por favor, faça login para acessar esta página.'
login_manager.login_message_category = 'warning'


# ---------------------------------------------------------------------------
# Constants
# ---------------------------------------------------------------------------

MAX_CATEGORY_LABEL_LENGTH = 40  # Max chars for category/description labels in charts




class User(db.Model, UserMixin):
    id = db.Column(db.Integer, primary_key=True)
    username = db.Column(db.String(80), unique=True, nullable=False)
    password_hash = db.Column(db.String(256), nullable=False)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    files = db.relationship('UploadedFile', backref='owner', lazy=True)

    def set_password(self, password: str) -> None:
        self.password_hash = generate_password_hash(password)

    def check_password(self, password: str) -> bool:
        return check_password_hash(self.password_hash, password)

    def __repr__(self) -> str:
        return f'<User {self.username}>'


class UploadedFile(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    user_id = db.Column(db.Integer, db.ForeignKey('user.id'), nullable=False)
    filename = db.Column(db.String(256), nullable=False)
    original_name = db.Column(db.String(256), nullable=False)
    file_type = db.Column(db.String(50), nullable=False)
    uploaded_at = db.Column(db.DateTime, default=datetime.utcnow)
    processed = db.Column(db.Boolean, default=False)
    transactions_json = db.Column(db.Text, nullable=True)
    transactions = db.relationship('Transaction', backref='file', lazy=True)

    def __repr__(self) -> str:
        return f'<UploadedFile {self.original_name}>'


class Transaction(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    file_id = db.Column(db.Integer, db.ForeignKey('uploaded_file.id'), nullable=False)
    date = db.Column(db.String(20), nullable=True)
    description = db.Column(db.String(500), nullable=True)
    amount = db.Column(db.Float, nullable=False)
    category = db.Column(db.String(100), nullable=True)

    def __repr__(self) -> str:
        return f'<Transaction {self.description} {self.amount}>'


@login_manager.user_loader
def load_user(user_id: str):
    return db.session.get(User, int(user_id))


# ---------------------------------------------------------------------------
# Helpers
# ---------------------------------------------------------------------------

def allowed_file(filename: str) -> bool:
    return (
        '.' in filename
        and filename.rsplit('.', 1)[1].lower() in app.config['ALLOWED_EXTENSIONS']
    )


def detect_columns(df: pd.DataFrame) -> tuple[str | None, str | None, str | None]:
    """Return (date_col, description_col, amount_col) by inspecting column names."""
    columns_lower = {col.lower().strip(): col for col in df.columns}

    date_candidates = ['data', 'date', 'data_lancamento', 'dt_lancamento']
    description_candidates = ['descricao', 'description', 'historico', 'memo', 'lancamento']
    amount_candidates = ['valor', 'amount', 'value', 'credito_debito', 'vlr_lancamento', 'saldo']

    date_col = next((columns_lower[c] for c in date_candidates if c in columns_lower), None)
    description_col = next(
        (columns_lower[c] for c in description_candidates if c in columns_lower), None
    )
    amount_col = next((columns_lower[c] for c in amount_candidates if c in columns_lower), None)

    # Fallback: pick first column that looks numeric for amount
    if amount_col is None:
        for col in df.columns:
            try:
                pd.to_numeric(df[col].dropna().head(5), errors='raise')
                amount_col = col
                break
            except (ValueError, TypeError):
                continue

    return date_col, description_col, amount_col


def _parse_amount(value) -> float:
    """Convert a value that may be a Brazilian-formatted string to float.

    Falls back to 0.0 for unparseable values (e.g., empty strings or
    non-numeric text). Callers should validate expected data shapes upstream.
    """
    if isinstance(value, (int, float)):
        return float(value)
    text = str(value).strip()
    # Remove currency symbols (R$), whitespace and thousands separators, fix decimal comma
    text = re.sub(r'[R\$\s]', '', text)
    text = text.replace('.', '').replace(',', '.')
    try:
        return float(text)
    except ValueError:
        return 0.0


def _read_csv_with_fallback(filepath: str) -> pd.DataFrame:
    """Try multiple encodings and separators to read a CSV file."""
    for enc in ('utf-8', 'latin-1', 'cp1252'):
        for sep in (',', ';', '\t'):
            try:
                df = pd.read_csv(filepath, encoding=enc, sep=sep)
                if len(df.columns) > 1:
                    return df
            except (UnicodeDecodeError, pd.errors.ParserError, ValueError):
                continue
    return pd.DataFrame()


def process_csv_excel(filepath: str) -> list[dict]:
    """Parse a CSV or Excel file and return a list of transaction dicts."""
    try:
        ext = filepath.rsplit('.', 1)[-1].lower()
        if ext == 'csv':
            df = _read_csv_with_fallback(filepath)
        else:
            df = pd.read_excel(filepath)

        if df.empty or len(df.columns) == 0:
            return []

        date_col, description_col, amount_col = detect_columns(df)

        if amount_col is None:
            return []

        transactions: list[dict] = []
        for _, row in df.iterrows():
            amount = _parse_amount(row[amount_col])
            date_val = str(row[date_col]).strip() if date_col and pd.notna(row[date_col]) else ''
            desc_val = str(row[description_col]).strip() if description_col and pd.notna(row[description_col]) else ''
            transactions.append({
                'date': date_val,
                'description': desc_val,
                'amount': amount,
            })

        return transactions
    except (FileNotFoundError, pd.errors.ParserError, ValueError, KeyError, OSError):
        return []


# ---------------------------------------------------------------------------
# Routes
# ---------------------------------------------------------------------------

@app.route('/login', methods=['GET', 'POST'])
def login():
    if current_user.is_authenticated:
        return redirect(url_for('dashboard'))
    if request.method == 'POST':
        username = request.form.get('username', '').strip()
        password = request.form.get('password', '')
        user = User.query.filter_by(username=username).first()
        if user and user.check_password(password):
            login_user(user)
            return redirect(url_for('dashboard'))
        flash('Usuário ou senha inválidos.', 'danger')
    return render_template('login.html')


@app.route('/logout')
@login_required
def logout():
    logout_user()
    return redirect(url_for('login'))


@app.route('/')
def index():
    if current_user.is_authenticated:
        return redirect(url_for('dashboard'))
    return redirect(url_for('login'))


@app.route('/dashboard')
@login_required
def dashboard():
    files = UploadedFile.query.filter_by(user_id=current_user.id).all()
    file_ids = [f.id for f in files]

    transactions = (
        Transaction.query.filter(Transaction.file_id.in_(file_ids)).all()
        if file_ids
        else []
    )

    total_files = len(files)
    total_transactions = len(transactions)
    total_income = sum(t.amount for t in transactions if t.amount > 0)
    total_expenses = sum(t.amount for t in transactions if t.amount < 0)
    balance = total_income + total_expenses

    recent_transactions = (
        Transaction.query.filter(Transaction.file_id.in_(file_ids))
        .order_by(Transaction.id.desc())
        .limit(10)
        .all()
        if file_ids
        else []
    )

    return render_template(
        'dashboard.html',
        total_files=total_files,
        total_transactions=total_transactions,
        total_income=total_income,
        total_expenses=total_expenses,
        balance=balance,
        recent_transactions=recent_transactions,
    )


@app.route('/upload', methods=['GET', 'POST'])
@login_required
def upload():
    if request.method == 'POST':
        if 'file' not in request.files:
            flash('Nenhum arquivo selecionado.', 'warning')
            return redirect(url_for('upload'))

        file = request.files['file']
        file_type = request.form.get('file_type', 'extrato')

        if file.filename == '':
            flash('Nenhum arquivo selecionado.', 'warning')
            return redirect(url_for('upload'))

        if not allowed_file(file.filename):
            flash('Tipo de arquivo não permitido. Use CSV, XLSX, XLS ou PDF.', 'danger')
            return redirect(url_for('upload'))

        original_name = secure_filename(file.filename)
        ext = original_name.rsplit('.', 1)[-1].lower()
        unique_name = f"{uuid.uuid4().hex}.{ext}"

        os.makedirs(app.config['UPLOAD_FOLDER'], exist_ok=True)
        filepath = os.path.join(app.config['UPLOAD_FOLDER'], unique_name)
        file.save(filepath)

        uploaded_file = UploadedFile(
            user_id=current_user.id,
            filename=unique_name,
            original_name=original_name,
            file_type=file_type,
        )
        db.session.add(uploaded_file)
        db.session.flush()  # get uploaded_file.id

        if ext in ('csv', 'xlsx', 'xls'):
            transactions_data = process_csv_excel(filepath)
            for tx in transactions_data:
                transaction = Transaction(
                    file_id=uploaded_file.id,
                    date=tx.get('date', ''),
                    description=tx.get('description', ''),
                    amount=tx.get('amount', 0.0),
                )
                db.session.add(transaction)
            uploaded_file.processed = True
            uploaded_file.transactions_json = json.dumps(transactions_data)
            flash(
                f'Arquivo enviado e processado com sucesso! {len(transactions_data)} transações importadas.',
                'success',
            )
        else:
            flash('Arquivo enviado com sucesso! (PDF não processado automaticamente)', 'success')

        db.session.commit()
        return redirect(url_for('upload'))

    user_files = (
        UploadedFile.query.filter_by(user_id=current_user.id)
        .order_by(UploadedFile.uploaded_at.desc())
        .all()
    )
    return render_template('upload.html', files=user_files)


@app.route('/delete-file/<int:file_id>', methods=['POST'])
@login_required
def delete_file(file_id: int):
    file = UploadedFile.query.filter_by(id=file_id, user_id=current_user.id).first_or_404()

    # Remove transactions first
    db.session.query(Transaction).filter_by(file_id=file.id).delete()

    # Remove file from disk
    filepath = os.path.join(app.config['UPLOAD_FOLDER'], file.filename)
    if os.path.exists(filepath):
        os.remove(filepath)

    db.session.delete(file)
    db.session.commit()
    flash('Arquivo excluído com sucesso.', 'success')
    return redirect(url_for('upload'))


@app.route('/reports')
@login_required
def reports():
    files = UploadedFile.query.filter_by(user_id=current_user.id).all()
    file_ids = [f.id for f in files]
    transactions = (
        Transaction.query.filter(Transaction.file_id.in_(file_ids)).all()
        if file_ids
        else []
    )
    return render_template('reports.html', transactions=transactions, files=files)


@app.route('/api/chart-data')
@login_required
def chart_data():
    files = UploadedFile.query.filter_by(user_id=current_user.id).all()
    file_ids = [f.id for f in files]

    if not file_ids:
        return jsonify({'monthly': [], 'categories': [], 'recent_transactions': []})

    transactions = Transaction.query.filter(Transaction.file_id.in_(file_ids)).all()

    if not transactions:
        return jsonify({'monthly': [], 'categories': [], 'recent_transactions': []})

    # Aggregate by month
    monthly: dict[str, dict] = {}
    for t in transactions:
        # Try to extract YYYY-MM from the date string
        date_str = (t.date or '').strip()
        match = re.search(r'(\d{4}[-/]\d{2})', date_str)
        if match:
            month_key = match.group(1).replace('/', '-')
        else:
            # Try DD/MM/YYYY or DD-MM-YYYY
            match2 = re.search(r'(\d{2})[-/](\d{2})[-/](\d{4})', date_str)
            if match2:
                month_key = f"{match2.group(3)}-{match2.group(2)}"
            else:
                month_key = 'Sem data'

        if month_key not in monthly:
            monthly[month_key] = {'month': month_key, 'income': 0.0, 'expense': 0.0}
        if t.amount >= 0:
            monthly[month_key]['income'] += t.amount
        else:
            monthly[month_key]['expense'] += abs(t.amount)

    monthly_list = sorted(monthly.values(), key=lambda x: x['month'])

    # Top 10 categories by expense
    category_totals: dict[str, float] = {}
    for t in transactions:
        if t.amount < 0:
            label = t.category or t.description or 'Outros'
            # Truncate long descriptions
            label = label[:MAX_CATEGORY_LABEL_LENGTH]
            category_totals[label] = category_totals.get(label, 0.0) + abs(t.amount)

    top_categories = sorted(category_totals.items(), key=lambda x: x[1], reverse=True)[:10]
    categories_list = [{'label': k, 'value': round(v, 2)} for k, v in top_categories]

    # Recent transactions
    recent = (
        Transaction.query.filter(Transaction.file_id.in_(file_ids))
        .order_by(Transaction.id.desc())
        .limit(10)
        .all()
    )
    recent_list = [
        {
            'date': t.date or '',
            'description': (t.description or '')[:60],
            'amount': t.amount,
        }
        for t in recent
    ]

    return jsonify({
        'monthly': monthly_list,
        'categories': categories_list,
        'recent_transactions': recent_list,
    })


# ---------------------------------------------------------------------------
# Entry point
# ---------------------------------------------------------------------------

if __name__ == '__main__':
    with app.app_context():
        db.create_all()
        if User.query.count() == 0:
            admin = User(username='admin')
            admin.set_password('demo')
            db.session.add(admin)
            db.session.commit()
        os.makedirs(app.config['UPLOAD_FOLDER'], exist_ok=True)
    app.run(debug=os.environ.get('FLASK_DEBUG', 'false').lower() == 'true')
