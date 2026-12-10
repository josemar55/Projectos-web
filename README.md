# Elizama Cosméticos — Documentação do Projecto

## Estrutura de Pastas

```
elizama/
│
├── index.php               ← Redireciona para public/index.php
├── banco.sql               ← Script SQL para criar a base de dados
├── .htaccess               ← Protecção de pastas sensíveis
├── README.md               ← Esta documentação
│
├── public/                 ← Páginas visíveis ao cliente
│   ├── index.php           ← Página inicial
│   ├── login.php           ← Login
│   ├── sign_up.php         ← Cadastro (login automático após registo)
│   ├── produtos.php        ← Lista de produtos com filtros por categoria
│   ├── carrinho.php        ← Carrinho de compras
│   ├── pagar.php           ← Pagamento Multicaixa Express
│   └── minha_conta.php     ← Perfil, histórico de pedidos e edição de dados
│
├── admin/                  ← Painel de administração (acesso restrito)
│   ├── painel.php          ← Dashboard, pedidos, produtos, clientes, admins
│   └── setup.php           ← Configuração inicial (APAGAR após usar!)
│
├── includes/               ← Ficheiros internos (não acessíveis pelo browser)
│   ├── conexao.php         ← Ligação à base de dados MySQL
│   ├── menu.php            ← Menu partilhado por todas as páginas
│   ├── fatura.php          ← Geração de fatura HTML + envio por e-mail
│   └── multicaixa_sim.php  ← Simulação da API Multicaixa Express
│
├── assets/
│   ├── css/
│   │   └── style.css       ← Estilos globais do site
│   └── img/                ← Imagens dos produtos
│       ├── perfumes/
│       ├── maquilhagem/
│       ├── pele/
│       ├── cabelo/
│       └── kits/
│
├── faturas/                ← Faturas geradas (acesso bloqueado pelo browser)
└── uploads/                ← Futuros uploads (ex: imagens de produtos)
```

---

## Instalação Local (XAMPP)

1. Instale o XAMPP em https://apachefriends.org
2. Inicie o **Apache** e o **MySQL**
3. Copie a pasta `elizama/` para `C:\xampp\htdocs\`
4. Abra http://localhost/phpmyadmin
5. Crie a base de dados `elizama_db`
6. Importe o ficheiro `banco.sql`
7. Edite `includes/conexao.php` com os seus dados de acesso
8. Aceda ao site em http://localhost/elizama/

---

## Configuração do Admin

1. Aceda a http://localhost/elizama/admin/setup.php
2. Insira a chave de activação: **ELIZAMA-SETUP-2026**
3. Preencha os dados do primeiro administrador
4. **Apague o ficheiro `admin/setup.php` após concluir!**
5. Aceda ao painel em http://localhost/elizama/admin/painel.php

### Níveis de Acesso
| Nível | Permissões |
|-------|-----------|
| **Super Admin** | Acesso total: pedidos, produtos, clientes, admins |
| **Editor** | Gere pedidos e produtos apenas |

---

## Fluxo de Compra

```
Produtos → Carrinho → Checkout → Multicaixa Express → Pagamento → Fatura
```

1. Cliente adiciona produtos ao carrinho
2. Preenche endereço e método de pagamento
3. Se Multicaixa Express → recebe notificação no telefone
4. Confirma o pagamento na app
5. Sistema valida e gera a fatura automaticamente
6. Fatura enviada por e-mail e disponível para download

---

## Base de Dados

| Tabela | Descrição |
|--------|-----------|
| `clientes` | Utilizadores registados no site |
| `produtos` | Catálogo de produtos com categorias |
| `pedidos` | Histórico de compras com status |
| `carrinho` | Itens no carrinho por cliente |
| `admins` | Administradores do sistema |

---

## Métodos de Pagamento
- 📱 Multicaixa Express
- 🏦 Transferência Bancária
- 🏧 Referência Multicaixa
- 💵 Pagamento na Entrega

---

## Contactos
- Email: Elizamacosméticos@gmail.com
- Tel: 928307439
- Desenvolvido por Délca António
