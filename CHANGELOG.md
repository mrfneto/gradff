# Changelog

Todas as mudanças notáveis neste projeto serão documentadas neste arquivo.

O formato é baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.0.0/),
e este projeto adota [Versionamento Semântico](https://semver.org/lang/pt-BR/).

## [0.6.6] - 2025-09-29
### Added
- Exibição de mensagens de sucesso e erro nas operaçoes de crud.
- Integração com flash messages do Inertia para feedback ao usuário.

## [0.1.6] - 2025-09-21

### Added

- Função de exclusão de menus no `MenuController@destroy`.
- Botão "Excluir" na tabela de menus em `Menu/Index.vue` com Modal de confirmação.

## [0.1.5] - 2025-09-21

### Changed

- Pesquisa por título em menus agora é reativa:
    - Filtro executado automaticamente ao digitar.
    - Adicionado debounce de 500ms para evitar múltiplas requisições.
    - Histórico de navegação não é poluído ao atualizar a pesquisa.

## [0.1.4] - 2025-09-21

### Added

- Filtro de pesquisa por título na listagem de menus (`MenuController@index` e `Menu/Index.vue`).

## [0.1.5] - 2025-09-18

### Added

- Métodos `create`, `store`, `edit` e `update` no `MenuController`.
- Página `Menu/Form.vue` para criação e edição de menus.

## [0.1.4] - 2025-09-18

### Added

- Componente `Breadcrumb.vue`:
    - Separador `ChevronRight` entre os itens.
    - Último item exibido como texto estático com `aria-current="page"`.
    - Melhorias de contraste e acessibilidade.

## [0.1.3] - 2025-09-18

### Added

- Controller `MenuController@index` para listagem de menus.
- Página `Menu/Index.vue` com tabela, paginação e ações de edição/criação.

## [0.1.2] - 2025-09-18

### Added

- Criação da Migration `menus` com campos `title`, `slug`, `active` e `order`.
- Model `Menu`.
- Factory `MenuFactory` para geração de menus falsos em testes e seeds.

## [0.1.1] - 2025-09-17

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
