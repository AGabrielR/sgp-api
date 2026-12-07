# SGP-API

**English** · [Português](#português)

REST API for managing science fairs and evaluating the projects presented in them. It started as a project management system and became my final project (TCC) for the Internet Systems degree.

## What it does

- **Events and projects.** Create an event, register projects with category, teaching level and knowledge areas.
- **Evaluation.** Each event has its own criteria and sub-criteria. Evaluators score the projects assigned to them, and the results can be exported.
- **Access control.** Roles, permissions and modules decide who can do what. Authentication uses Laravel Sanctum and JWT.
- **Imports.** Seeders that load evaluators, advisors and projects from spreadsheets (the spreadsheets themselves are not in this repository, since they held real people's data).
- **Documentation.** The API is documented with Scribe and served at `/docs`.

## Stack

`PHP 8.1+` `Laravel 10` `Sanctum` `JWT` `MySQL 8` `Redis` `Docker (Laravel Sail)` `Scribe` `PHPUnit`

## Structure

- `app/Http/Controllers`: thin controllers, one per resource (events, projects, evaluations, users, categories, teaching levels, knowledge areas, auth).
- `app/Domain`: services, repositories, enums, exports and traits, where the rules live.
- `database/seeders`: reference data (roles, permissions, criteria, categories) and the import seeders.

## Running it

You need [Docker](https://docs.docker.com/get-docker/) with Compose. On Windows, follow the [Laravel documentation](https://laravel.com/docs/10.x/installation#getting-started-on-windows).

```bash
cp .env.example .env
bash ./script/install-sail.sh
sail up
sail artisan key:generate
sail artisan migrate
sail artisan db:seed --class=ProductionSeeder
```

Run the seeders again after every pull that brings new reference data.

```bash
sail test
sail artisan scribe:generate
```

The documentation is at http://localhost/docs.

## Notes

This is a university project, built between late 2024 and 2025. Test coverage is small: the suite is mostly the framework's examples. The seeders that import spreadsheets expect files that are not published here.

---

## Português

API REST para gerenciar feiras de ciências e avaliar os projetos apresentados nelas. Começou como um sistema de gestão de projetos e virou o meu trabalho de conclusão de curso (TCC) de Sistemas para Internet.

### O que faz

- **Eventos e projetos.** Cria o evento e cadastra os projetos com categoria, nível de ensino e áreas do conhecimento.
- **Avaliação.** Cada evento tem seus critérios e subcritérios. Os avaliadores dão nota aos projetos que receberam, e o resultado pode ser exportado.
- **Controle de acesso.** Perfis, permissões e módulos definem quem pode o quê. A autenticação usa Laravel Sanctum e JWT.
- **Importações.** Seeders que carregam avaliadores, orientadores e projetos a partir de planilhas (as planilhas não estão neste repositório, porque tinham dados de pessoas reais).
- **Documentação.** A API é documentada com o Scribe e fica em `/docs`.

### Como rodar

Precisa do [Docker](https://docs.docker.com/get-docker/) com Compose. No Windows, siga a [documentação do Laravel](https://laravel.com/docs/10.x/installation#getting-started-on-windows).

```bash
cp .env.example .env
bash ./script/install-sail.sh
sail up
sail artisan key:generate
sail artisan migrate
sail artisan db:seed --class=ProductionSeeder
```

Rode os seeders de novo depois de todo `pull` que trouxer dados de referência novos. Para os testes use `sail test`, e para gerar a documentação, `sail artisan scribe:generate`, que fica em http://localhost/docs.

### Observação

É um projeto da faculdade, feito entre o fim de 2024 e 2025. A cobertura de testes é pequena: a suíte é quase só os exemplos do framework. Os seeders de importação esperam planilhas que não estão publicadas aqui.
