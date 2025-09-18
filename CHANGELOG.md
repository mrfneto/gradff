# Changelog

Todas as mudanças notáveis neste projeto serão documentadas neste arquivo.

O formato é baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.0.0/),
e este projeto adota [Versionamento Semântico](https://semver.org/lang/pt-BR/).

## [0.3.0] - 2025-09-18
### Added
- Criação da Migration `menus` com campos `title`, `slug`, `active` e `order`.
- Model `Menu`.
- Factory `MenuFactory` para geração de menus falsos em testes e seeds.

## [0.2.0] - 2025-09-17
### Alterado
- Refatorado `AuthenticatedLayout`:
  - Removido menu mobile lateral
  - Adicionados links de navegação ao dropdown no mobile

## [0.1.0] - 2025-09-17

### Adicionado

- Instalação do Laravel 12 com Breeze
- Configuração do Inertia.js com Vue.js
- Estrutura inicial de autenticação (login, registro, recuperação de senha)
- Configuração base do Vite e Tailwind CSS
