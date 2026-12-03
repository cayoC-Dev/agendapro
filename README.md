## 🖥️ Como executar localmente (Windows e Linux)

O Agenda Pro pode ser executado tanto no Windows quanto no Linux utilizando o servidor interno do Laravel.

### 1. Instalar os programas necessários

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- Git

### 2. Baixar o projeto

```bash
git clone https://github.com/cayoC-Dev/agendapro.git
cd agendapro
```

### 3. Instalar as dependências

```bash
composer install
npm install
```

### 4. Configurar o projeto

Crie o arquivo `.env`:

**Windows (CMD):**
```cmd
copy .env.example .env
```

**Linux:**
```bash
cp .env.example .env
```

Gere a chave do sistema:

```bash
php artisan key:generate
```

### 5. Configurar o banco de dados

**Windows (CMD):**
```cmd
type nul > database\database.sqlite
```

**Linux:**
```bash
touch database/database.sqlite
```

Execute as migrações:

```bash
php artisan migrate --seed
```

### 6. Preparar o sistema

```bash
npm run build
```

### 7. Iniciar o servidor

```bash
php artisan serve
```

Agora, abra o navegador e acesse:

**http://127.0.0.1:8000**

### 8. Conta de Admin

Email:

```bash
admin@admin.com
```

Senha:

```bash
admin123
```

Pronto! O Agenda Pro estará funcionando localmente.
