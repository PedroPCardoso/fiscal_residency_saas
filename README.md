# Fiscal Residency SaaS - Planejamento de Residência Fiscal

Uma aplicação SaaS completa para ajudar brasileiros a planejarem sua mudança de residência fiscal, com análise inteligente via IA (OpenAI) e sistema de pagamentos (Stripe).

## 🚀 Tecnologias

### Backend
- **Laravel 11** - Framework PHP
- **MySQL/PostgreSQL** - Banco de dados
- **Laravel Sanctum** - Autenticação API
- **OpenAI API** - Análise inteligente com IA
- **Stripe API** - Sistema de pagamentos

### Frontend
- **Vue.js 3** - Framework JavaScript
- **TypeScript** - Tipagem estática
- **Vue Router** - Roteamento
- **Pinia** - Gerenciamento de estado
- **Tailwind CSS** - Estilização
- **Vite** - Build tool
- **Axios** - Cliente HTTP

## 🏛️ Arquitetura

### Backend - Laravel

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── QuestionnaireController.php
│   │   ├── TaxCalculatorController.php
│   │   ├── RoadmapController.php
│   │   └── SubscriptionController.php
│   └── Requests/
│       ├── RegisterRequest.php
│       ├── LoginRequest.php
│       ├── QuestionnaireRequest.php
│       ├── TaxCalculationRequest.php
│       └── SubscriptionRequest.php
├── Models/
│   ├── User.php
│   ├── Questionnaire.php
│   ├── TaxCalculation.php
│   ├── Roadmap.php
│   └── Subscription.php
├── Repositories/
│   ├── UserRepository.php
│   ├── QuestionnaireRepository.php
│   ├── TaxCalculationRepository.php
│   ├── RoadmapRepository.php
│   └── SubscriptionRepository.php
└── Services/
    ├── OpenAIService.php
    ├── StripeService.php
    ├── QuestionnaireService.php
    ├── TaxCalculationService.php
    ├── RoadmapService.php
    └── SubscriptionService.php
```

### Frontend - Vue.js 3

```
src/
├── components/
│   ├── Navbar.vue
│   ├── LoadingSpinner.vue
│   └── SubscriptionPlans.vue
├── views/
│   ├── HomePage.vue
│   ├── LoginPage.vue
│   ├── RegisterPage.vue
│   ├── DashboardPage.vue
│   ├── QuestionnairePage.vue
│   ├── TaxCalculatorPage.vue
│   ├── RoadmapPage.vue
│   └── SubscriptionsPage.vue
├── services/
│   ├── api.ts
│   ├── authService.ts
│   ├── questionnaireService.ts
│   ├── taxService.ts
│   ├── roadmapService.ts
│   └── subscriptionService.ts
├── stores/
│   └── authStore.ts
├── router/
│   └── index.ts
├── types/
│   └── index.ts
├── App.vue
└── main.ts
```

## 🛠️ Instalação e Configuração

### Pré-requisitos

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+ ou PostgreSQL 14+
- Conta OpenAI com API Key
- Conta Stripe com API Keys

### 1. Backend (Laravel)

```bash
# Clone o repositório
cd fiscal_residency_saas

# Instale as dependências
composer install

# Copie o arquivo .env
cp .env.example .env

# Gere a chave da aplicação
php artisan key:generate

# Configure as variáveis de ambiente no .env
# Edite o arquivo .env e adicione:
# - Credenciais do banco de dados
# - OPENAI_API_KEY
# - STRIPE_SECRET_KEY
# - STRIPE_PUBLISHABLE_KEY
# - STRIPE_WEBHOOK_SECRET

# Execute as migrations
php artisan migrate

# Inicie o servidor
php artisan serve
# Backend rodando em http://localhost:8000
```

### 2. Frontend (Vue.js)

```bash
# Entre na pasta do frontend
cd frontend

# Instale as dependências
npm install

# Copie o arquivo .env
cp .env.example .env

# Configure as variáveis no .env:
# VITE_API_BASE_URL=http://localhost:8000/api
# VITE_STRIPE_PUBLISHABLE_KEY=sua_chave_aqui

# Inicie o servidor de desenvolvimento
npm run dev
# Frontend rodando em http://localhost:3000
```

## 💻 Funcionalidades

### 1. Sistema de Autenticação
- Registro de usuários
- Login/Logout
- Autenticação via tokens (Laravel Sanctum)

### 2. Questionário Inteligente
- Formulário multi-step para capturar perfil do usuário
- Análise automática com OpenAI
- Recomendações personalizadas de países

### 3. Calculadora de Impostos
- Comparação entre países
- Cálculos detalhados de impostos
- Visualização de economia potencial
- Suporte para: Brasil, Portugal, Dubai, Paraguai, EUA

### 4. Roadmap Personalizado (Premium/Pro)
- Geração automática de roadmap com IA
- Plano passo a passo para mudança
- Baseado em questionário ou dados customizados

### 5. Sistema de Assinaturas
- **Free**: Acesso básico à calculadora
- **Premium ($49/mês)**: Análise com IA + Roadmap
- **Pro ($99/mês)**: Tudo do Premium + Roadmaps customizados
- Integração completa com Stripe
- Webhooks para atualizações automáticas

## 🔑 Integrações

### OpenAI API

A aplicação usa OpenAI GPT-4 para:
- Analisar perfil fiscal do usuário
- Recomendar melhores países
- Gerar roadmaps personalizados
- Fornecer insights e estimativas

### Stripe API

Integração completa com Stripe para:
- Criação de clientes
- Gerenciamento de assinaturas
- Processamento de pagamentos
- Webhooks para eventos
- Cancelamento de assinaturas

## 📡 Endpoints da API

### Autenticação
```
POST   /api/auth/register       - Registrar novo usuário
POST   /api/auth/login          - Login
POST   /api/auth/logout         - Logout (auth)
GET    /api/auth/me             - Dados do usuário (auth)
```

### Questionários
```
GET    /api/questionnaires           - Listar questionários (auth)
POST   /api/questionnaires           - Criar questionário (auth)
GET    /api/questionnaires/{id}      - Ver questionário (auth)
POST   /api/questionnaires/{id}/analyze - Analisar com IA (auth, premium)
DELETE /api/questionnaires/{id}      - Excluir (auth)
```

### Calculadora de Impostos
```
GET    /api/tax-calculator/countries  - Listar países (auth)
GET    /api/tax-calculator            - Listar cálculos (auth)
POST   /api/tax-calculator/calculate  - Calcular impostos (auth)
GET    /api/tax-calculator/{id}       - Ver cálculo (auth)
DELETE /api/tax-calculator/{id}       - Excluir (auth)
```

### Roadmaps
```
GET    /api/roadmaps                              - Listar roadmaps (auth)
POST   /api/roadmaps/generate-from-questionnaire  - Gerar do questionário (auth, premium)
POST   /api/roadmaps/generate-from-data           - Gerar customizado (auth, pro)
GET    /api/roadmaps/{id}                         - Ver roadmap (auth)
DELETE /api/roadmaps/{id}                         - Excluir (auth)
```

### Assinaturas
```
GET    /api/subscriptions/plans   - Listar planos
GET    /api/subscriptions         - Listar assinaturas (auth)
GET    /api/subscriptions/active  - Assinatura ativa (auth)
POST   /api/subscriptions         - Criar assinatura (auth)
POST   /api/subscriptions/{id}/cancel - Cancelar (auth)
POST   /api/webhooks/stripe       - Webhook Stripe
```

## 📊 Database Schema

### users
- id, name, email, password
- subscription_tier (free, premium, pro)
- stripe_customer_id
- timestamps

### questionnaires
- id, user_id
- data (JSON)
- ai_analysis (TEXT)
- timestamps

### tax_calculations
- id, user_id
- current_country, target_country
- income
- results (JSON)
- timestamps

### roadmaps
- id, user_id, questionnaire_id
- content (TEXT)
- timestamps

### subscriptions
- id, user_id
- stripe_subscription_id
- plan, status
- trial_ends_at, ends_at
- timestamps

## 🛡️ Segurança

- Autenticação via Laravel Sanctum (tokens)
- Validação de dados com Form Requests
- Proteção CSRF
- Middleware de autenticação e autorização
- Verificação de subscription tier
- Hash de senhas com bcrypt

## 📝 Nota Importante

**Este localhost refere-se ao localhost do computador que estou usando para rodar a aplicação, não sua máquina local. Para acessar localmente ou remotamente, você precisará implantar a aplicação em seu próprio sistema.**

## 🚀 Próximos Passos

1. Configure suas credenciais de OpenAI e Stripe
2. Execute as migrations do banco de dados
3. Inicie o backend e frontend
4. Registre um usuário de teste
5. Teste as funcionalidades

## 💬 Suporte

Para dúvidas ou problemas, consulte a documentação oficial:
- [Laravel Documentation](https://laravel.com/docs)
- [Vue.js Documentation](https://vuejs.org/guide/)
- [OpenAI API Documentation](https://platform.openai.com/docs)
- [Stripe API Documentation](https://stripe.com/docs/api)

## 📝 Licença

Este projeto é desenvolvido para fins educacionais e de demonstração.
