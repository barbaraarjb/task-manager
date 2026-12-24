# Task Manager

Aplicação web para gerenciamento de tarefas pessoais. Cada usuário autenticado cria, acompanha e conclui suas próprias tarefas, organiza-as por categorias e recebe lembretes por e-mail das tarefas que vencem no dia.

## Stack

- PHP 8.3+ e Laravel 13
- Inertia.js v3 + Vue 3 + Tailwind CSS 4
- Laravel Fortify (autenticação)
- Laravel Wayfinder (rotas tipadas no frontend)
- MySQL
- Pest (testes), Pint (formatação) e Larastan (análise estática)

## Funcionalidades

- Cadastro, login e recuperação de senha
- CRUD de tarefas com título, descrição, prioridade (baixa, média, alta), status (pendente, em andamento, concluída) e data de vencimento
- Conclusão de tarefas
- Página de detalhes da tarefa
- Lembretes por e-mail das tarefas que vencem no dia (comando `app:expiring-task`)
- Categorias para organizar as tarefas

### Sobre as categorias

A feature de categorias **não estava prevista inicialmente**. Ela foi adicionada durante o desenvolvimento, ao identificarmos a necessidade de organizar melhor as tarefas.

Ainda **serão implementados no futuro**:

- Identificação visual da categoria por cor
- Filtro de tarefas por categoria

## Pré-requisitos

- PHP 8.3 ou superior (com as extensões usuais do Laravel e `pdo_mysql`)
- Composer
- Node.js e npm
- MySQL

## Como executar

1. Instale as dependências e gere o `.env`:

    ```bash
    composer install
    cp .env.example .env
    php artisan key:generate
    npm install
    ```

2. Crie um banco de dados MySQL (o padrão é `taskmanager`) e ajuste as credenciais no `.env`:

    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=taskmanager
    DB_USERNAME=seu_usuario
    DB_PASSWORD=sua_senha
    ```

3. Execute as migrations:

    ```bash
    php artisan migrate
    ```

4. Inicie o ambiente de desenvolvimento (servidor, fila e Vite):

    ```bash
    composer run dev
    ```

    Depois acesse a URL exibida no terminal (normalmente `http://localhost:8000`) e crie uma conta.

Alternativamente, `composer run setup` executa a instalação, a geração da chave, as migrations e o build do frontend de uma só vez (requer o `.env` com o banco já configurado).

### Verificação de e-mail no cadastro

As rotas da aplicação exigem e-mail verificado. Depois de criar a conta, é preciso abrir o link de verificação enviado por e-mail. Como o padrão é `MAIL_MAILER=log`, nenhum e-mail é realmente entregue: o conteúdo, incluindo o link de verificação, fica no log da aplicação.

Como o e-mail é gravado inteiro (em HTML), o link fica no meio do log e o `&` aparece como `&amp;`. Para extrair a URL de verificação mais recente já corrigida, rode:

```bash
grep -o 'http[^ "<>]*email/verify[^ "<>]*' storage/logs/laravel.log | tail -1 | sed 's/&amp;/\&/g'
```

Copie a URL exibida (`http://.../email/verify/...`) e abra no navegador. O mesmo vale para o e-mail de recuperação de senha (troque `email/verify` por `reset-password`) e para os lembretes de tarefas.

## Testes e qualidade de código

```bash
php artisan test --compact   # testes (Pest)
composer lint                # formata o PHP com Pint
composer types:check         # análise estática (PHPStan/Larastan)
npm run check                # verificações do frontend
```
