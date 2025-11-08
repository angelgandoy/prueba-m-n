# Postman Collection - E-Commerce API

Este archivo contiene ejemplos de peticiones HTTP para probar la API.

## Crear Producto

```http
POST http://localhost:8080/api/products
Authorization: Bearer admintoken
Content-Type: application/json

{
  "name": "Laptop Gaming MSI",
  "description": "Laptop de alta gama para gaming con RTX 4080",
  "price_without_vat": 1999.99,
  "vat_rate": 21
}
```

## Listar Todos los Productos

```http
GET http://localhost:8080/api/products
```

## Listar con Filtro por Nombre

```http
GET http://localhost:8080/api/products?name=laptop
```

## Listar con Paginación

```http
GET http://localhost:8080/api/products?page=1&limit=10
```

## Ejemplos de Productos para Probar

### Producto con IVA 4% (Productos básicos)

```json
{
  "name": "Pan Integral",
  "description": "Pan integral de trigo 100% natural",
  "price_without_vat": 2.50,
  "vat_rate": 4
}
```

### Producto con IVA 10% (Alimentos procesados)

```json
{
  "name": "Aceite de Oliva Virgen Extra",
  "description": "Aceite de oliva virgen extra de primera calidad",
  "price_without_vat": 12.99,
  "vat_rate": 10
}
```

### Producto con IVA 21% (Electrónica)

```json
{
  "name": "iPhone 15 Pro Max",
  "description": "Smartphone Apple iPhone 15 Pro Max 256GB",
  "price_without_vat": 1200.00,
  "vat_rate": 21
}
```

## Pruebas de Validación

### Error: Nombre muy corto

```json
{
  "name": "AB",
  "description": "Test",
  "price_without_vat": 10.00,
  "vat_rate": 21
}
```

Respuesta esperada: 400 Bad Request

### Error: Precio negativo

```json
{
  "name": "Producto Test",
  "description": "Test",
  "price_without_vat": -10.00,
  "vat_rate": 21
}
```

Respuesta esperada: 400 Bad Request

### Error: IVA inválido

```json
{
  "name": "Producto Test",
  "description": "Test",
  "price_without_vat": 10.00,
  "vat_rate": 15
}
```

Respuesta esperada: 400 Bad Request

### Error: Sin autenticación

```http
POST http://localhost:8080/api/products
Content-Type: application/json

{
  "name": "Producto Test",
  "description": "Test",
  "price_without_vat": 10.00,
  "vat_rate": 21
}
```

Respuesta esperada: 401 Unauthorized

## Usando cURL

### Listar productos

```bash
curl http://localhost:8080/api/products
```

### Crear producto

```bash
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Laptop Gaming",
    "description": "Alta gama",
    "price_without_vat": 1999.99,
    "vat_rate": 21
  }'
```

### Filtrar por nombre

```bash
curl "http://localhost:8080/api/products?name=laptop"
```

### Con paginación

```bash
curl "http://localhost:8080/api/products?page=1&limit=5"
```
