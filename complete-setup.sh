#!/bin/bash
# complete-setup.sh

echo "🎯 Fiscal Residency SaaS - Setup Completo"
echo "=========================================="
echo ""

# 1. Criar estrutura Docker
echo "📁 Criando estrutura Docker..."
mkdir -p docker/php docker/nginx docker/frontend

# 2. Criar .gitignore
echo "📝 Criando .gitignore..."
cat > .gitignore << 'EOF'
# Laravel
/node_modules
/public/hot
/public/storage
/storage/*.key
/vendor
.env
.env.backup
.env.production
.phpunit.result.cache
Homestead.json
Homestead.yaml
auth.json
npm-debug.log
yarn-error.log
/.fleet
/.idea
/.vscode

# Laravel specific
bootstrap/cache/*
storage/framework/cache/*
storage/framework/sessions/*
storage/framework/views/*
storage/logs/*
!storage/framework/.gitkeep
!storage/logs/.gitkeep

# Vue / Node
frontend/node_modules/
frontend/dist/
frontend/.env
frontend/.env.local
frontend/.env.*.local
frontend/npm-debug.log*
frontend/yarn-debug.log*
frontend/yarn-error.log*
frontend/pnpm-debug.log*

# Editor
.DS_Store
.idea
.vscode
*.suo
*.ntvs*
*.njsproj
*.sln
*.sw?

# Docker
docker-compose.override.yml
.docker/

# Logs
*.log
EOF

# 3. Criar docker-compose.yml
echo "🐳 Criando docker-compose.yml..."
# (conteúdo do docker-compose.yml aqui)

# 4. Criar Dockerfiles
echo "🐳 Criando Dockerfiles..."
# (conteúdos dos Dockerfiles aqui)

# 5. Criar nginx config
echo "⚙️  Criando configuração Nginx..."
# (conteúdo do nginx aqui)

# 6. Criar Makefile
echo "🔧 Criando Makefile..."
# (conteúdo do Makefile aqui)

# 7. Executar commits
echo "📦 Criando commits organizados..."
chmod +x setup-git-commits.sh
./setup-git-commits.sh

echo ""
echo "✅ Setup completo!"
echo ""
echo "🚀 Para iniciar o projeto:"
echo "   make install"
echo ""
echo "📚 Comandos disponíveis:"
echo "   make help    - Ver todos os comandos"
echo "   make up      - Iniciar containers"
echo "   make logs    - Ver logs"
echo "   make shell   - Acessar container PHP"
echo ""