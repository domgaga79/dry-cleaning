# DRY CLEANING — Sistema de Lavagem a Seco

Sistema web em PHP + MySQL para lavanderia/lavagem a seco com cadastro de clientes, serviços, emissão de OS, impressão/salvamento em PDF pelo navegador, financeiro e relatórios.

## Requisitos

- PHP 8.0 ou superior
- MySQL/MariaDB
- Servidor Apache com suporte a `.htaccess`

## Instalação

1. Envie a pasta `dry-cleaning` para sua hospedagem.
2. Crie/importe o banco usando o arquivo `instalar.sql`.
3. Edite `config/database.php` com os dados do banco:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
4. Acesse o sistema pelo navegador.

## Login inicial

- E-mail: `admin@drycleaning.local`
- Senha: `admin123`

Altere a senha em **Usuários** após instalar.

## Como gerar PDF da OS

Abra uma Ordem de Serviço e clique em **Abrir PDF**. O navegador exibirá a versão de impressão. Clique em **Imprimir / Salvar em PDF** e selecione “Salvar como PDF”.

## Fluxo operacional

1. Cadastrar cliente ou criar cliente rápido na abertura da OS.
2. Selecionar peças e serviços.
3. Registrar observações sobre manchas, avarias, cor, marca e cuidados especiais.
4. Salvar a OS.
5. Imprimir ou salvar PDF para enviar ao cliente.
6. Atualizar status de produção até “Pronta” e “Entregue”.
7. Registrar pagamentos parciais ou totais.
8. Acompanhar financeiro e relatórios.

## Estrutura principal

- `clientes.php`: cadastro e histórico de clientes.
- `servicos.php`: tabela de serviços, valores e prazos.
- `nova_os.php`: abertura da OS.
- `ordem.php`: detalhes, status e pagamentos.
- `os_pdf.php`: layout de impressão/PDF.
- `financeiro.php`: recebimentos e pendências.
- `relatorios.php`: indicadores por período.
- `usuarios.php`: controle de acesso.
- `configuracoes.php`: dados da empresa e termos da OS.
