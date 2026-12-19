# Dry Cleaning Express

Sistema web da Bacuri Digital voltado à gestão de serviços de lavanderia.

**Site do projeto:** [drycleaning.bacuridigital.com](https://drycleaning.bacuridigital.com) · [Catálogo Bacuri Digital](https://github.com/domgaga79/bacuri-sistemas)

## Estrutura funcional identificada

A estrutura SQL publicada contempla usuários, clientes, serviços, ordens de serviço e seus itens, pagamentos, movimentações das ordens e configurações.

## Tecnologias

- PHP
- MySQL/MariaDB
- HTML, CSS e JavaScript

## Instalação no ambiente de teste

1. Prepare um ambiente PHP e MySQL/MariaDB compatível.
2. Crie um banco vazio e revise [database/schema.sql](database/schema.sql) antes de importá-lo. Ajustes e dados iniciais podem ser necessários.
3. Copie `config/database.example.php` para `config/database.php` e configure credenciais próprias localmente.
4. Valide o fluxo de autenticação e ordens de serviço antes de implantar.

## Escopo

Importação inicial parcial. Credenciais reais, dados de clientes, arquivos de produção e dependências adicionais não acompanham o repositório. A instalação funcional ainda não foi validada.
