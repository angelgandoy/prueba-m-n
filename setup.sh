#!/bin/bash

# Script de setup inicial para el proyecto E-Commerce API
# Este script automatiza el proceso de instalación y configuración

set -e  # Salir si hay algún error

echo "╔═══════════════════════════════════════════════════╗"
echo "║   E-Commerce API - Setup Script                  ║"
echo "║   Prueba Técnica Backend Symfony                 ║"
echo "╚═══════════════════════════════════════════════════╝"
echo ""

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Función para mostrar mensajes de éxito
success() {
    echo -e "${GREEN}✓ $1${NC}"
}

# Función para mostrar mensajes de error
error() {
    echo -e "${RED}✗ $1${NC}"
}

# Función para mostrar mensajes de información
info() {
    echo -e "${YELLOW}ℹ $1${NC}"
}

# Verificar si Docker está instalado
echo "Verificando dependencias..."
if ! command -v docker &> /dev/null; then
    error "Docker no está instalado. Por favor, instala Docker primero."
    exit 1
fi
success "Docker está instalado"

if ! command -v docker-compose &> /dev/null; then
    error "Docker Compose no está instalado. Por favor, instala Docker Compose primero."
    exit 1
fi
success "Docker Compose está instalado"

echo ""
info "Iniciando contenedores Docker..."
docker-compose up -d

echo ""
info "Esperando a que los servicios estén listos..."
sleep 10

echo ""
info "Instalando dependencias de Composer..."
docker-compose exec -T php composer install --no-interaction

echo ""
info "Verificando base de datos..."
info "(Docker ya crea la BD automáticamente al levantar)"
docker-compose exec -T php bin/console doctrine:database:create --if-not-exists

echo ""
info "Ejecutando migraciones..."
docker-compose exec -T php bin/console doctrine:migrations:migrate --no-interaction

echo ""
info "Limpiando cache..."
docker-compose exec -T php bin/console cache:clear

echo ""
info "Configurando entorno de testing..."
docker-compose exec -T mysql mysql -u root -proot_password -e "CREATE DATABASE IF NOT EXISTS ecommerce_db_test;" 2>/dev/null || true
docker-compose exec -T mysql mysql -u root -proot_password -e "GRANT ALL PRIVILEGES ON ecommerce_db_test.* TO 'ecommerce_user'@'%';" 2>/dev/null || true
docker-compose exec -T mysql mysql -u root -proot_password -e "FLUSH PRIVILEGES;" 2>/dev/null || true
docker-compose exec -T php bin/console doctrine:migrations:migrate --env=test --no-interaction

echo ""
echo "╔═══════════════════════════════════════════════════╗"
echo "║               ¡Setup Completado! ✓               ║"
echo "╚═══════════════════════════════════════════════════╝"
echo ""
success "La API está disponible en: http://localhost:8080"
echo ""
echo "Comandos útiles:"
echo "  - Ver logs:           docker-compose logs -f php"
echo "  - Ejecutar tests:     docker-compose exec php bin/phpunit"
echo "  - Acceder al bash:    docker-compose exec php bash"
echo "  - Detener servicios:  docker-compose down"
echo ""
echo "Endpoints disponibles:"
echo "  GET  /api/products       - Listar productos (público)"
echo "  POST /api/products       - Crear producto (requiere: Bearer admintoken)"
echo ""
info "Para más información, consulta el README.md"
