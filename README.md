# Dry Cleaning Express

[![PHP 8.4 — sintaxe](https://github.com/domgaga79/dry-cleaning/actions/workflows/php-lint.yml/badge.svg)](https://github.com/domgaga79/dry-cleaning/actions/workflows/php-lint.yml)

Sistema web da Bacuri Digital voltado à gestão de serviços de lavanderia.

**Site do projeto:** [drycleaning.bacuridigital.com](https://drycleaning.bacuridigital.com) · [Catálogo Bacuri Digital](https://github.com/domgaga79/bacuri-sistemas)

## Estrutura funcional identificada

A estrutura SQL publicada contempla usuários, clientes, serviços, ordens de serviço e seus itens, pagamentos, movimentações das ordens e configurações.

## Tecnologias

- PHP
- MySQL/MariaDB
- HTML, CSS e JavaScript

## Instalação no ambiente de teste

[Guia detalhado de instalação e homologação](README_INSTALACAO.md) (banco vazio, configuração local, administrador fictício e checklist).

1. Prepare um ambiente PHP e MySQL/MariaDB compatível.
2. Crie um banco vazio e revise [database/schema.sql](database/schema.sql) antes de importá-lo. Ajustes e dados iniciais podem ser necessários.
3. Copie `config/database.example.php` para `config/database.php` e configure credenciais próprias localmente.
4. Valide o fluxo de autenticação e ordens de serviço antes de implantar.

## Escopo

Importação inicial parcial. Credenciais reais, dados de clientes, arquivos de produção e dependências adicionais não acompanham o repositório. A instalação funcional ainda não foi validada.

## Validação automatizada

O GitHub Actions verifica a sintaxe dos arquivos PHP versionados com PHP 8.4. Essa checagem não executa a aplicação, não acessa banco de dados e não realiza deploy. A instalação e os fluxos de negócio precisam de homologação separada.

O [workflow de schema MariaDB](https://github.com/domgaga79/dry-cleaning/actions/workflows/schema-check.yml) verifica a importação das 8 tabelas em banco descartável, sem dados reais, além da ausência de contas iniciais. Consulte o status da execução antes de considerar a estrutura validada.

O [workflow de autenticação HTTP](https://github.com/domgaga79/dry-cleaning/actions/workflows/auth-check.yml) verifica login, CSRF, usuário inativo, renovação de sessão, painel e logout em PHP e MariaDB descartáveis. Não realiza deploy nem substitui a homologação dos módulos.

## Acesso fácil à demonstração

No ambiente de teste isolado, defina a variável `BACURI_DEMO=1` para exibir e preencher automaticamente o acesso de exemplo. O usuário deve existir no banco de demonstração; essa opção não cria contas nem muda senhas. Os dados de exemplo não devem ser usados em produção. Sem a variável, os campos ficam vazios.

O workflow de autenticação permite gerar novas capturas pela opção **Run workflow**, usando um banco descartável e uma conta fictícia.

## Telas do sistema

Capturas reais geradas em homologação isolada, com registros inteiramente fictícios. O login de demonstração é preenchido automaticamente somente quando o modo de teste está habilitado.

### Painel principal

![Painel principal — dry-cleaning](docs/screenshots/dashboard.jpg)

### Cadastro e gestão de clientes

![Cadastro e gestão de clientes — dry-cleaning](docs/screenshots/clientes.jpg)

### Catálogo de serviços

![Catálogo de serviços — dry-cleaning](docs/screenshots/servicos.jpg)

### Ordens de serviço

![Ordens de serviço — dry-cleaning](docs/screenshots/ordens.jpg)

### Acompanhamento da produção

![Acompanhamento da produção — dry-cleaning](docs/screenshots/producao.jpg)

### Acesso de demonstração

![Acesso de demonstração — dry-cleaning](docs/screenshots/login.jpg)

[Execução que gerou as capturas](https://github.com/domgaga79/dry-cleaning/actions/runs/50483248379).

[Execução das telas operacionais](https://github.com/domgaga79/dry-cleaning/actions/runs/50483934382).


<!-- BACURI-COPYRIGHT-BEGIN -->

## Direitos autorais e licenciamento

**Copyright (c) 2026 Bacuri Digital - Iuri Abreu Garcia.**

Todos os direitos reservados sobre o codigo
proprietario de titularidade de seus autores.

O uso comercial do codigo proprietario depende
de autorizacao expressa ou licenciamento.

Consulte [Direitos autorais](COPYRIGHT.md).

Licencas de terceiros e direitos anteriormente
concedidos permanecem respeitados.

**Contratacao e demonstracoes:**
https://bacuridigital.com

<!-- BACURI-COPYRIGHT-END -->
