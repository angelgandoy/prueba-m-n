#!/bin/bash

# Script para cargar datos de prueba en la base de datos
# Útil para desarrollo y testing manual

set -e

echo "Cargando datos de prueba..."
echo ""

# Productos de ejemplo con diferentes tasas de IVA

# IVA 4% - Productos básicos
echo "Creando productos con IVA 4%..."
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Pan Integral",
    "description": "Pan integral de trigo 100% natural",
    "price_without_vat": 2.50,
    "vat_rate": 4
  }'

curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Leche Fresca",
    "description": "Leche fresca de vaca, 1 litro",
    "price_without_vat": 1.20,
    "vat_rate": 4
  }'

# IVA 10% - Alimentos procesados
echo ""
echo "Creando productos con IVA 10%..."
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Aceite de Oliva Virgen Extra",
    "description": "Aceite de oliva virgen extra de primera calidad, 1L",
    "price_without_vat": 12.99,
    "vat_rate": 10
  }'

curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Pasta Italiana",
    "description": "Pasta italiana de trigo duro, 500g",
    "price_without_vat": 3.50,
    "vat_rate": 10
  }'

# IVA 21% - Electrónica y productos generales
echo ""
echo "Creando productos con IVA 21%..."
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Laptop Gaming MSI GF63",
    "description": "Laptop gaming MSI GF63 con Intel i7, 16GB RAM, RTX 3050",
    "price_without_vat": 899.99,
    "vat_rate": 21
  }'

curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "iPhone 15 Pro Max",
    "description": "Smartphone Apple iPhone 15 Pro Max 256GB Titanio Natural",
    "price_without_vat": 1199.00,
    "vat_rate": 21
  }'

curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Samsung Galaxy S24 Ultra",
    "description": "Smartphone Samsung Galaxy S24 Ultra 512GB Titanium Gray",
    "price_without_vat": 1099.00,
    "vat_rate": 21
  }'

curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Teclado Mecánico Logitech",
    "description": "Teclado mecánico gaming Logitech G Pro X, switches Cherry MX",
    "price_without_vat": 129.99,
    "vat_rate": 21
  }'

curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Mouse Gaming Razer",
    "description": "Mouse gaming Razer DeathAdder V3, sensor óptico 30000 DPI",
    "price_without_vat": 79.99,
    "vat_rate": 21
  }'

curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -s -o /dev/null -w "Status: %{http_code}\n" \
  -d '{
    "name": "Monitor LG UltraWide 34",
    "description": "Monitor LG UltraWide 34 pulgadas, 3440x1440, 144Hz, IPS",
    "price_without_vat": 499.99,
    "vat_rate": 21
  }'

echo ""
echo "✓ Datos de prueba cargados correctamente!"
echo ""
echo "Verifica los productos creados:"
echo "  curl http://localhost:8080/api/products"
