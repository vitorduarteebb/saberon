# Saber ON - Sistema de Gestão Educacional

Sistema web desenvolvido em PHP com Laravel para gestão de usuários educacionais com três tipos de perfis: Administrador, Aluno e Revendedor.

## 🚀 Características

- **Sistema de Autenticação**: Login seguro com três tipos de usuários
- **Dashboard Administrativo**: Painel completo com métricas e estatísticas
- **Gestão de Usuários**: CRUD completo para administração de usuários
- **Módulo de Vitrines**: Gerenciamento de produtos e entregas
- **Módulo de Vendas**: Acompanhamento de comunicações e transações
- **Módulo de Atendimento**: Sistema de suporte e tickets
- **Design Responsivo**: Interface moderna com tema dark
- **Segurança**: Middleware de autenticação e autorização

## 📋 Pré-requisitos

- PHP 8.1 ou superior
- Composer
- MySQL 5.7 ou superior
- Node.js e NPM (para compilação de assets)

## 🛠️ Instalação

### 1. Clone o repositório
```bash
git clone <url-do-repositorio>
cd saberon-app
```

### 2. Instale as dependências do PHP
```bash
composer install
```

### 3. Configure o ambiente
```bash
cp env.example .env
```

Edite o arquivo `.env` com suas configurações:
```env
APP_NAME="Saber ON"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saberon
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Gere a chave da aplicação
```bash
php artisan key:generate
```

### 5. Execute as migrações e seeders
```bash
php artisan migrate --seed
```

### 6. Instale as dependências do Node.js (opcional)
```bash
npm install
npm run build
```

### 7. Configure o servidor web
Configure seu servidor web (Apache/Nginx) para apontar para a pasta `public/` do projeto.

## 👥 Usuários de Demonstração

Após executar o seeder, você terá acesso aos seguintes usuários:

### Administrador
- **Email**: admin@saberon.com
- **Senha**: admin123
- **Acesso**: Dashboard completo, gestão de usuários, vitrines, vendas e atendimento

### Aluno
- **Email**: aluno@saberon.com
- **Senha**: aluno123
- **Acesso**: Dashboard básico (apenas visualização)

### Revendedor
- **Email**: revendedor@saberon.com
- **Senha**: revendedor123
- **Acesso**: Dashboard intermediário

## 🎨 Interface

A aplicação possui uma interface moderna com:
- **Tema Dark**: Design elegante com cores escuras
- **Responsivo**: Adaptável a diferentes tamanhos de tela
- **Componentes Reutilizáveis**: Botões, formulários e cards padronizados
- **Animações Suaves**: Transições e efeitos visuais
- **Navegação Intuitiva**: Menu lateral e breadcrumbs

## 📱 Funcionalidades por Módulo

### Dashboard
- Métricas de usuários e atividades
- Gráficos de crescimento
- Rankings de pontos e engajamento
- Distribuição de acessos

### Usuários
- Listagem com filtros e busca
- Criação e edição de usuários
- Perfil detalhado com histórico
- Gestão de entregas

### Vitrines
- Organização por categorias
- Produtos com status (publicado/não listado)
- Controle de conteúdo e preços
- Adição de novos produtos

### Vendas
- Acompanhamento de comunicações
- Status de transações
- Filtros por período e status
- Detalhes de aprovação

### Atendimento
- Sistema de tickets
- Departamentos organizacionais
- Filtros por status
- Busca por ID

## 🔧 Desenvolvimento

### Estrutura do Projeto
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── VitrinesController.php
│   │   ├── UsuariosController.php
│   │   ├── VendasController.php
│   │   └── AtendimentoController.php
│   └── Middleware/
│       ├── AdminMiddleware.php
│       └── Authenticate.php
├── Models/
│   └── User.php
└── Providers/

resources/
└── views/
    ├── auth/
    ├── admin/
    └── layouts/

routes/
├── web.php
└── api.php

database/
├── migrations/
└── seeders/
```

### Comandos Úteis
```bash
# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Executar testes
php artisan test

# Criar nova migration
php artisan make:migration create_table_name

# Criar novo controller
php artisan make:controller ControllerName

# Executar seeders
php artisan db:seed
```

## 🚀 Deploy

### Produção
1. Configure `APP_ENV=production` no `.env`
2. Configure `APP_DEBUG=false`
3. Execute `php artisan config:cache`
4. Execute `php artisan route:cache`
5. Execute `php artisan view:cache`

### Servidor Web
Configure seu servidor web para:
- Apontar para a pasta `public/`
- Permitir reescrita de URL (mod_rewrite)
- Configurar SSL para HTTPS

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 🤝 Contribuição

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📞 Suporte

Para suporte técnico ou dúvidas sobre o sistema, entre em contato através do WhatsApp disponível na interface ou por email.

---

**Desenvolvido com ❤️ para a educação digital**
