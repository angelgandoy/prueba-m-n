# Ejemplos de Uso de la API

Colección de ejemplos de peticiones HTTP para probar y validar los endpoints de la API REST.

## Configuración Base

**Base URL**: `http://localhost:8080/api`
**Token de Autenticación**: `admintoken`
**Content-Type**: `application/json`

---

## Endpoints Implementados

### 1. Crear Producto

**Método**: `POST /products`
**Autenticación**: Requerida (Bearer Token)
**Descripción**: Crea un nuevo producto con cálculo automático de IVA

**Ejemplo de Request**:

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

**Respuesta Exitosa (201 Created)**:
```json
{
  "id": "550e8400-e29b-41d4-a716-446655440000",
  "name": "Laptop Gaming MSI",
  "description": "Laptop de alta gama para gaming con RTX 4080",
  "price_without_vat": 1999.99,
  "price_with_vat": 2419.99,
  "vat_rate": 21,
  "created_at": "2024-11-08 10:30:00"
}
```

---

### 2. Listar Todos los Productos

**Método**: `GET /products`
**Autenticación**: No requerida
**Descripción**: Obtiene listado paginado de todos los productos

**Ejemplo de Request**:

```http
GET http://localhost:8080/api/products
```

**Respuesta Exitosa (200 OK)**:
```json
{
  "products": [...],
  "pagination": {
    "total": 100,
    "page": 1,
    "limit": 10,
    "pages": 10
  }
}
```

---

### 3. Listar con Filtro por Nombre

**Método**: `GET /products?name={query}`
**Autenticación**: No requerida
**Descripción**: Filtra productos por coincidencia parcial en nombre (case-insensitive)

**Ejemplo de Request**:

```http
GET http://localhost:8080/api/products?name=laptop
```

---

### 4. Listar con Paginación

**Método**: `GET /products?page={page}&limit={limit}`
**Autenticación**: No requerida
**Descripción**: Control de paginación (límite máximo: 100 items)

**Ejemplo de Request**:

```http
GET http://localhost:8080/api/products?page=1&limit=10
```

---

## Ejemplos por Categoría de IVA

### IVA 4% - Productos de Primera Necesidad

Aplicable a productos básicos según normativa española:

```json
{
  "name": "Pan Integral",
  "description": "Pan integral de trigo 100% natural",
  "price_without_vat": 2.50,
  "vat_rate": 4
}
```

**Cálculo**: 2.50 × 1.04 = 2.60 €

---

### IVA 10% - Alimentos Procesados

Aplicable a alimentos elaborados:

```json
{
  "name": "Aceite de Oliva Virgen Extra",
  "description": "Aceite de oliva virgen extra de primera calidad",
  "price_without_vat": 12.99,
  "vat_rate": 10
}
```

**Cálculo**: 12.99 × 1.10 = 14.29 €

---

### IVA 21% - Tipo General

Aplicable a electrónica y productos no esenciales:

```json
{
  "name": "iPhone 15 Pro Max",
  "description": "Smartphone Apple iPhone 15 Pro Max 256GB",
  "price_without_vat": 1200.00,
  "vat_rate": 21
}
```

**Cálculo**: 1200.00 × 1.21 = 1452.00 €

---

## Casos de Validación y Errores

### Error 400: Nombre demasiado corto

**Validación**: El nombre debe tener mínimo 3 caracteres

```json
{
  "name": "AB",
  "description": "Test",
  "price_without_vat": 10.00,
  "vat_rate": 21
}
```

**Respuesta**: `400 Bad Request` con mensaje de error de validación

---

### Error 400: Precio negativo

**Validación**: El precio debe ser mayor o igual a 0

```json
{
  "name": "Producto Test",
  "description": "Test",
  "price_without_vat": -10.00,
  "vat_rate": 21
}
```

**Respuesta**: `400 Bad Request` - "Price cannot be negative"

---

### Error 400: Tasa de IVA inválida

**Validación**: Solo se permiten tasas 4, 10 o 21 según normativa española

```json
{
  "name": "Producto Test",
  "description": "Test",
  "price_without_vat": 10.00,
  "vat_rate": 15
}
```

**Respuesta**: `400 Bad Request` - "Invalid VAT rate. Allowed: 4, 10, 21"

---

### Error 401: Sin autenticación

**Validación**: Endpoint POST requiere Bearer Token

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

**Respuesta**: `401 Unauthorized` - Token ausente o inválido

---

## Ejemplos con cURL

Para testing desde terminal/línea de comandos:

### Listar productos

```bash
curl http://localhost:8080/api/products
```

---

### Crear producto con autenticación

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

---

### Filtrar por nombre

```bash
curl "http://localhost:8080/api/products?name=laptop"
```

---

### Consulta con paginación

```bash
curl "http://localhost:8080/api/products?page=1&limit=5"
```

---

## Importar en Postman

Para usar estos ejemplos en Postman:

1. Crear nueva Collection "E-Commerce API"
2. Configurar variable de entorno:
   - `base_url`: `http://localhost:8080/api`
   - `admin_token`: `admintoken`
3. Agregar header global de autorización:
   - Key: `Authorization`
   - Value: `Bearer {{admin_token}}`
4. Importar cada endpoint como request individual

---

## Notas de Implementación

- **UUIDs**: Los IDs son UUID v4 generados automáticamente
- **Timestamps**: Formato ISO 8601 (YYYY-MM-DD HH:MM:SS)
- **Decimales**: Precisión de 2 decimales para precios
- **Case-insensitive**: Búsqueda por nombre ignora mayúsculas/minúsculas
- **Stateless**: No requiere gestión de sesiones, cada request es independiente
