# Gestão de Pilotos

CRUD de pilotos de uma equipa de corridas em Symfony, com autenticação,
upload de imagem e controlo de acesso. 

PHP 8.5 / Symfony 8.1

## Configuração

Correr no terminal, por ordem:

    composer install
    php bin/console doctrine:migrations:migrate
    php bin/console app:create-user
    symfony serve

Usar `app:create-user` para criar o utilizador 'admin' padrão.
Em alternativa, criar conta via página de registo `/register`.

## Rotas

- `/` — homepage
- `/piloto` — listagem (pública)
- `/piloto/{id}` — detalhe (pública)
- `/piloto/new` — criação (exige login)
- `/piloto/{id}/edit` — edição (exige login)
- `/piloto/{id}` — eliminação (exige login, token CSRF)
- `/register`, `/login`, `/logout` — autenticação

## Regras de negócio

- Campos Obrigatórios: nome, nacionalidade, numeroCarro, categoria, equipa, pontos, ativo
- `idade` opcional; quando preenchida, > 0
- `numeroCarro` > 0; `pontos` >= 0
- `foto` opcional: JPG/JPEG/PNG, máx. 2 MB, guardada em `public/uploads/pilotos`

## Notas

- BD SQLite, por defeito no .env
- Rotas de escrita protegidas `#[IsGranted('ROLE_USER')]` no controller
- Eliminação por POST com validação de token CSRF e confirmação no cliente
