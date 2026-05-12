# CRUD de Cursos - Laravel - Aulas 1 e 2

Este repositório contém os arquivos principais do CRUD de Cursos pedido nas páginas 1 a 29 do material da aula.

## 1. Criar o projeto Laravel

```bash
composer create-project --prefer-dist laravel/laravel crud
cd crud
code .
```

## 2. Criar Model, Migration e Controller

```bash
php artisan make:model Curso -m
php artisan make:controller Admin/CursoController
```

Depois, substitua os arquivos gerados pelos arquivos deste pacote.

## 3. Configurar o banco PostgreSQL

No pgAdmin4, crie um banco chamado:

```text
cursos
```

No arquivo `.env`, configure:

```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=cursos
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

## 4. Rodar as migrations

```bash
php artisan migrate
```

## 5. Inserir um curso de teste

No pgAdmin4, execute:

```sql
INSERT INTO cursos (titulo, descricao, imagem, valor, publicado, created_at, updated_at)
VALUES ('PHP', 'Curso de linguagem de programação para a web', '', 0, 'sim', NOW(), NOW());
```

## 6. Rodar o servidor

```bash
php artisan serve
```

Abra no navegador:

```text
http://127.0.0.1:8000/admin/cursos
```

## 7. Arquivos criados/alterados

- `app/Models/Curso.php`
- `app/Http/Controllers/Admin/CursoController.php`
- `database/migrations/2026_05_10_000000_create_cursos_table.php`
- `routes/web.php`
- `resources/views/layout/_cabecalho.blade.php`
- `resources/views/layout/_rodape.blade.php`
- `resources/views/layout/site.blade.php`
- `resources/views/admin/cursos/index.blade.php`
- `resources/views/admin/cursos/adicionar.blade.php`
- `resources/views/admin/cursos/editar.blade.php`
- `resources/views/admin/cursos/_form.blade.php`
- `public/img/cursos/.gitkeep`

## 8. Subir no GitHub

```bash
git init
git add .
git commit -m "CRUD de cursos - aulas 1 e 2"
git branch -M main
git remote add origin https://github.com/SEU-USUARIO/NOME-DO-REPOSITORIO.git
git push -u origin main
```

Troque `SEU-USUARIO` e `NOME-DO-REPOSITORIO` pelos dados do seu GitHub.

## Observação

O pacote não inclui a pasta `vendor`, pois ela é criada pelo Composer. Depois de baixar/clonar o projeto em outro computador, rode:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```
