#!/bin/bash

# Script para configurar el entorno de testing

set -e

echo ""
echo "========================================================"
echo "   Configurando entorno de testing"
echo "========================================================"
echo ""

echo "Creando base de datos de test con usuario root..."
docker-compose exec -T mysql mysql -u root -proot_password -e "CREATE DATABASE IF NOT EXISTS ecommerce_db_test;" 2>/dev/null || true

echo "Otorgando permisos al usuario ecommerce_user..."
docker-compose exec -T mysql mysql -u root -proot_password -e "GRANT ALL PRIVILEGES ON ecommerce_db_test.* TO 'ecommerce_user'@'%';" 2>/dev/null || true
docker-compose exec -T mysql mysql -u root -proot_password -e "FLUSH PRIVILEGES;" 2>/dev/null || true

echo "Ejecutando migraciones en entorno de test..."
docker-compose exec -T php bin/console doctrine:migrations:migrate --env=test --no-interaction

echo ""
echo "========================================================"
echo "   Entorno de testing configurado correctamente"
echo "========================================================"
echo ""
echo "Puedes ejecutar los tests con:"
echo "  docker-compose exec php bin/phpunit"
echo ""
