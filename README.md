# Kilombo Urbano - Plataforma de E-Commerce

Sistema de e-commerce para venda de roupas personalizadas (camisetas e moletons) da marca **Kilombo Urbano**.

## 📋 Descrição do Projeto

Plataforma web desenvolvida em **PHP** com banco de dados **MySQL** que permite aos clientes:
- Visualizar e selecionar produtos (camisetas e moletons em diferentes cores e tamanhos)
- Adicionar itens ao carrinho de compras
- Efetuar pedidos com informações de entrega
- Realizar pagamento com comprovante
- Acompanhar status do pedido

Para administradores:
- Painel de controle para gerenciar pedidos
- Visualizar informações de clientes
- Confirmar pagamentos
- Exportar pedidos/dados
- Gerenciar usuários administrativos

## 🛠️ Tecnologias Utilizadas

- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL
- **Frontend**: HTML5, CSS3, Tailwind CSS
- **Servidor**: Apache (XAMPP)

## 📁 Estrutura do Projeto

```
kilomboUrbano/
├── index.php              # Página principal - carrinho de compras
├── login.php              # Sistema de login administrativo
├── admin.php              # Painel administrativo
├── processar-pedido.php   # Processamento e gravação de pedidos
├── deletar-pedido.php     # Exclusão de pedidos (admin)
├── exportar.php           # Exportação de dados
├── gerar-senha.php        # Geração de senhas administrativas
├── logout.php             # Logout do painel admin
├── sucesso.php            # Página de sucesso após pedido
├── config.php             # Configurações e conexão com BD
├── bd.sql                 # Schema do banco de dados
├── img/                   # Imagens do projeto
└── uploads/               # Diretório para uploads de comprovantes
    └── index.html         # Proteção do diretório
```

## 🗄️ Estrutura do Banco de Dados

### Tabelas Principais

**usuarios_admin**
- Gerencia credenciais de acesso administrativo
- Campos: id, usuario, senha, nome

**pedidos**
- Armazena informações de cada pedido
- Campos: id, nome_comprador, email, whatsapp, endereco, indicado_por, valor_total, comprovante_path, status_pagamento, data_criacao

**pedido_itens**
- Detalhes de produtos em cada pedido
- Campos: id, pedido_id, produto_tipo, cor, tamanho, quantidade, preco_unitario

## 🚀 Instalação

### Pré-requisitos
- XAMPP ou ambiente PHP com MySQL
- PHP 7.4 ou superior
- MySQL 5.7 ou superior

### Passos

1. **Clone ou copie o projeto**
   ```bash
   # Para o diretório htdocs do XAMPP
   C:\xampp\htdocs\kilomboUrbano
   ```

2. **Configure o banco de dados**
   - Acesse phpMyAdmin: `http://localhost/phpmyadmin`
   - Crie um novo banco de dados
   - Importe o arquivo `bd.sql`

3. **Atualize as credenciais no `config.php`**
   ```php
   $host = 'seu_host';
   $db   = 'seu_banco';
   $user = 'seu_usuario';
   $pass = 'sua_senha';
   ```

4. **Acesse a aplicação**
   - Home: `http://localhost/kilomboUrbano`
   - Admin: `http://localhost/kilomboUrbano/login.php`

## 📝 Funcionalidades Principais

### Cliente
- ✅ Carrinho de compras dinâmico
- ✅ Seleção de produtos, cores e tamanhos
- ✅ Cálculo automático de preços
- ✅ Formulário de checkout
- ✅ Upload de comprovante de pagamento
- ✅ Confirmação de pedido por email

### Administrador
- ✅ Login seguro
- ✅ Dashboard com lista de pedidos
- ✅ Filtro por status de pagamento
- ✅ Visualização de detalhes do pedido
- ✅ Confirmação de pagamento
- ✅ Exclusão de pedidos
- ✅ Exportação de dados
- ✅ Gerenciamento de usuários

## 🔒 Segurança

- Senhas com hash (criptografia)
- Validação de dados no servidor
- Proteção contra SQL Injection com PDO
- Prevenção de cache em páginas sensíveis
- Diretório de uploads protegido

## 📧 Configuração de E-mail

A aplicação envia confirmações para clientes após pedidos. Configure as credenciais SMTP em `config.php` ou nos arquivos de processamento.

## 🐛 Troubleshooting

### Erro de conexão com BD
- Verifique as credenciais em `config.php`
- Confirme se o banco de dados foi importado
- Teste a conexão no phpMyAdmin

### Arquivo de upload não funciona
- Verifique permissões da pasta `uploads/`
- Aumente o limite de upload no `php.ini` (upload_max_filesize)

### Problemas de sessão/login
- Limpe os cookies do navegador
- Reinicie o Apache/MySQL
- Verifique se as sessões PHP estão habilitadas

## 📄 Licença

Projeto desenvolvido para Kilombo Urbano.

## ✉️ Contato

Para dúvidas ou sugestões sobre o projeto, entre em contato através do WhatsApp ou email disponível na plataforma.

---

**Última atualização**: 10 de março de 2026
