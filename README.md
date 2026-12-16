# Habit Tracker — Laravel Curso

Sistema simples e eficiente de acompanhamento de hábitos diários desenvolvido com **Laravel** e **Blade**, criado durante estudos práticos dos fundamentos do ecossistema Laravel.

> 📺 **Playlist das aulas originais:** [Curso de Laravel no YouTube](https://www.youtube.com/playlist?list=PLD7Cv06_bpM8zzn66ln1oyx89jZSRFIFL)

---

## 🚀 Tecnologias Utilizadas

- **PHP** `^8.3`
- **Laravel** `^13.17`
- **Blade Templates** (Componentização e Dynamic Components)
- **Tailwind CSS** `^4.0` (`@tailwindcss/vite`)
- **Vite** `^8.0`
- **SQLite** (banco padrão configurado no `.env.example`)
- **Pest** (`^5.3`) e **Laravel Pint** (`^1.27`) para testes e padronização de código

---

## ✨ O que foi implementado no projeto

### Backend
- ✅ **Autenticação completa:** cadastro (`/cadastro`), login (`/login`) e logout (`/logout`) com regeneração de sessão.
- ✅ **Migrations, Models, Factories e Seeders:** modelagem de usuários, hábitos e logs de conclusão diária.
- ✅ **Relacionamentos Eloquent:** `User` (`hasMany` hábitos e logs), `Habit` (`belongsTo` usuário, `hasMany` logs) e `HabitLog` (`belongsTo` usuário e hábito).
- ✅ **CRUD completo de hábitos:** criação, listagem para gerenciamento, edição e exclusão via `Route::resource`.
- ✅ **Check-in diário (`toggle`):** marcação/desmarcação de hábitos concluídos no dia atual, garantindo unicidade por hábito e data no banco (`unique(['habit_id', 'completed_at'])`).
- ✅ **Eager Loading:** carregamento antecipado de `habitLogs` no dashboard e no histórico anual para evitar consultas N+1.
- ✅ **Laravel Policies:** `HabitPolicy` protegendo atualização, exclusão e check-in para que cada usuário acesse apenas os próprios hábitos.
- ✅ **Form Requests:** validação isolada e mensagens em português (`HabitRequest`, `LoginRequest`, `RegisterRequest`).
- ✅ **Flash Messages:** feedback nas ações de criação, edição, exclusão e check-in (`success`, `warning`, `error`).

### Frontend
- ✅ **Tailwind CSS v4:** interface com identidade visual em estilo neobrutalista (bordas e sombras marcadas, fundo quadriculado e paleta laranja/creme).
- ✅ **Blade Components reutilizáveis:** layout base, cabeçalho, rodapé, barra de navegação, título e card de contribuição.
- ✅ **Dynamic Components:** renderização dinâmica de ícones nos alertas toast (`<x-dynamic-component>`).
- ✅ **Dashboard diário ("Hoje"):** exibição da data atual em português (`pt_BR`) e lista interativa de hábitos com check-in imediato.
- ✅ **Grid de contribuições estilo GitHub:** visualização anual de consistência por hábito (`Habit::generateYearGrid`), com legenda ("Feito" / "Não feito") e tooltip com data.
- ✅ **Navegação por anos:** filtro dinâmico do histórico entre 2025 e o ano atual.
- ✅ **Toast messages temporizadas:** exibição automática de notificações com remoção após 3 segundos via JavaScript (`resources/js/toast.js`).
- ✅ **Responsividade e microinterações:** adaptação para diferentes tamanhos de tela e transições CSS.

---

## 🗄️ Estrutura de Dados

- **`users`**: `id`, `name`, `email`, `password` (com cast `hashed`), `timestamps`.
- **`habits`**: `id`, `user_id` (FK com `cascadeOnDelete`), `name` (único), `timestamps`.
- **`habit_logs`**: `id`, `user_id` (FK), `habit_id` (FK com `cascadeOnDelete`), `completed_at` (`date`), `timestamps` e chave única composta `['habit_id', 'completed_at']`.

---

## 🧭 Principais Rotas

| Método | Rota | Descrição | Acesso |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | Página inicial | Público |
| `GET` / `POST` | `/login` | Formulário e autenticação | Público |
| `GET` / `POST` | `/cadastro` | Formulário e criação de conta | Público |
| `POST` | `/logout` | Encerramento da sessão | Autenticado |
| `GET` | `/dashboard/habits` | Dashboard diário ("Hoje") | Autenticado |
| `GET` | `/dashboard/habits/create` | Formulário de novo hábito | Autenticado |
| `POST` | `/dashboard/habits` | Salva um novo hábito | Autenticado |
| `GET` | `/dashboard/habits/{habit}/edit` | Formulário de edição | Autenticado (Owner) |
| `PUT/PATCH` | `/dashboard/habits/{habit}` | Atualiza um hábito | Autenticado (Owner) |
| `DELETE` | `/dashboard/habits/{habit}` | Remove um hábito | Autenticado (Owner) |
| `POST` | `/dashboard/habits/{habit}/toggle` | Marca/desmarca check-in do dia | Autenticado (Owner) |
| `GET` | `/dashboard/habits/historico/{year?}` | Grid anual de contribuições | Autenticado |
| `GET` | `/dashboard/habits/configurar` | Listagem para editar/excluir hábitos | Autenticado |

---

## ⚙️ Como Executar Localmente

### Pré-requisitos
- PHP `>= 8.3`
- Composer
- Node.js e npm

### 1. Clonar o repositório
```bash
git clone https://github.com/Daniel-DelAntonio/LaravelCurso.git
cd LaravelCurso
```

### 2. Setup automático (recomendado)
O projeto possui um script configurado no `composer.json` que instala dependências PHP/JS, cria o `.env`, gera a chave da aplicação, executa as migrations e gera o build dos assets:

```bash
composer run setup
```

> Caso utilize SQLite e o arquivo ainda não exista, crie `database/database.sqlite` antes das migrations.

### 3. Ou setup manual passo a passo
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

### 4. Popular dados iniciais (opcional)
Para testar com dados de exemplo (`UserSeeder`, `HabitSeeder` e `HabitLogSeeder`):
```bash
php artisan db:seed
```
Usuários criados pelo `UserSeeder`:
- **Admin:** `admin@gmail.com` | senha: `123456`
- **Usuário:** `user@gmail.com` | senha: `123456`

### 5. Iniciar o servidor de desenvolvimento
Para iniciar servidor Laravel, fila e Vite em conjunto:
```bash
composer run dev
```
Ou em terminais separados:
```bash
php artisan serve
npm run dev
```

Acesse em: `http://localhost:8000`

---

## 🧪 Testes e Padronização

```bash
# Executar os testes com Pest
composer run test

# Formatar código PHP com Laravel Pint
vendor/bin/pint
```

---

Um projeto simples, mas muito eficiente para aprender e consolidar as principais bases do Laravel.
