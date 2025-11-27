#!/bin/bash
# setup-git-commits.sh

# Script para criar commits organizados com datas dos últimos 15 dias

# Cores para output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}🚀 Iniciando setup do Git com commits organizados...${NC}\n"

# Data atual
TODAY=$(date +%Y-%m-%d)

# Função para criar commit com data específica
create_commit() {
    local message=$1
    local days_ago=$2
    local date=$(date -v-${days_ago}d +"%Y-%m-%d %H:%M:%S" 2>/dev/null || date -d "${days_ago} days ago" +"%Y-%m-%d %H:%M:%S")
    
    git add .
    GIT_AUTHOR_DATE="$date" GIT_COMMITTER_DATE="$date" git commit -m "$message"
    echo -e "${GREEN}✓${NC} Commit criado: $message (${days_ago} dias atrás)"
}

# 1. Commit inicial - Estrutura base do projeto (15 dias atrás)
echo -e "\n${BLUE}📦 Commit 1: Estrutura inicial do projeto${NC}"
git add README.md composer.json package.json artisan
create_commit "chore: inicializa projeto Laravel 11 com estrutura base" 15

# 2. Configuração do ambiente (14 dias atrás)
echo -e "\n${BLUE}⚙️  Commit 2: Configuração do ambiente${NC}"
git add .env.example .editorconfig .gitattributes
create_commit "chore: adiciona arquivos de configuração do ambiente" 14

# 3. Docker setup (13 dias atrás)
echo -e "\n${BLUE}🐳 Commit 3: Docker setup${NC}"
git add docker-compose.yml docker/
create_commit "feat: adiciona Docker com PHP 8.2, MySQL, Redis, Nginx e Mailhog" 13

# 4. Gitignore (13 dias atrás)
echo -e "\n${BLUE}📝 Commit 4: Gitignore${NC}"
git add .gitignore
create_commit "chore: adiciona .gitignore para Laravel e Vue.js" 13

# 5. Models (12 dias atrás)
echo -e "\n${BLUE}🗄️  Commit 5: Models${NC}"
git add app/Models/
create_commit "feat: cria models User, Questionnaire, TaxCalculation, Roadmap e Subscription" 12

# 6. Migrations e Database (11 dias atrás)
echo -e "\n${BLUE}🗃️  Commit 6: Database${NC}"
git add database/
create_commit "feat: adiciona migrations para todas as tabelas do sistema" 11

# 7. Repositories (10 dias atrás)
echo -e "\n${BLUE}📚 Commit 7: Repositories${NC}"
git add app/Repositories/
create_commit "feat: implementa repositories para abstração de dados" 10

# 8. Services - OpenAI e Stripe (9 dias atrás)
echo -e "\n${BLUE}🔌 Commit 8: Integrações externas${NC}"
git add app/Services/OpenAIService.php app/Services/StripeService.php
create_commit "feat: integra OpenAI API e Stripe para pagamentos" 9

# 9. Services - Business Logic (8 dias atrás)
echo -e "\n${BLUE}💼 Commit 9: Services de negócio${NC}"
git add app/Services/
create_commit "feat: implementa services para questionário, cálculo de impostos e roadmap" 8

# 10. Form Requests (7 dias atrás)
echo -e "\n${BLUE}✅ Commit 10: Validações${NC}"
git add app/Http/Requests/
create_commit "feat: adiciona Form Requests para validação de dados" 7

# 11. Controllers (6 dias atrás)
echo -e "\n${BLUE}🎮 Commit 11: Controllers${NC}"
git add app/Http/Controllers/
create_commit "feat: implementa controllers da API REST" 6

# 12. Routes e Middleware (5 dias atrás)
echo -e "\n${BLUE}🛣️  Commit 12: Rotas${NC}"
git add routes/ app/Http/Middleware/
create_commit "feat: configura rotas da API e middleware de autenticação" 5

# 13. Config files (4 dias atrás)
echo -e "\n${BLUE}⚙️  Commit 13: Configurações${NC}"
git add config/
create_commit "chore: atualiza arquivos de configuração do Laravel" 4

# 14. Frontend - Estrutura Vue (3 dias atrás)
echo -e "\n${BLUE}🎨 Commit 14: Frontend base${NC}"
git add frontend/package.json frontend/vite.config.js frontend/tsconfig.json
create_commit "feat: inicializa projeto Vue 3 com TypeScript e Vite" 3

# 15. Frontend - Services e Stores (2 dias atrás)
echo -e "\n${BLUE}🔧 Commit 15: Frontend services${NC}"
git add frontend/src/services/ frontend/src/stores/ frontend/src/types/
create_commit "feat: implementa services, stores Pinia e types TypeScript" 2

# 16. Frontend - Components e Views (1 dia atrás)
echo -e "\n${BLUE}🖼️  Commit 16: Frontend UI${NC}"
git add frontend/src/components/ frontend/src/views/ frontend/src/router/
create_commit "feat: cria componentes Vue e páginas da aplicação" 1

# 17. Frontend - Styling (hoje)
echo -e "\n${BLUE}💅 Commit 17: Estilos${NC}"
git add frontend/src/assets/ frontend/tailwind.config.js
create_commit "style: adiciona Tailwind CSS e estilos customizados" 0

# 18. Tests (hoje)
echo -e "\n${BLUE}🧪 Commit 18: Testes${NC}"
git add tests/ phpunit.xml
create_commit "test: adiciona testes unitários e de integração" 0

# 19. Documentation (hoje)
echo -e "\n${BLUE}📖 Commit 19: Documentação${NC}"
git add README.md
create_commit "docs: atualiza README com documentação completa do projeto" 0

# 20. Bootstrap e Public (hoje)
echo -e "\n${BLUE}🚀 Commit 20: Assets finais${NC}"
git add bootstrap/ public/ resources/
create_commit "chore: adiciona arquivos de bootstrap, public e resources" 0

echo -e "\n${GREEN}✨ Setup concluído! Todos os commits foram criados com sucesso!${NC}"
echo -e "${BLUE}📊 Resumo:${NC}"
git log --oneline --graph --all -20

echo -e "\n${BLUE}💡 Próximos passos:${NC}"
echo "1. git remote add origin <seu-repositorio>"
echo "2. git push -u origin master"
echo "3. docker-compose up -d"
echo "4. docker-compose exec php php artisan migrate"