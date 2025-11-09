# E-Commerce API

API REST para e-commerce desarrollada con **Symfony 6.4 LTS** implementando **Arquitectura Hexagonal** y principios de **Domain-Driven Design (DDD)**.

## 📋 Tabla de Contenidos

- [Características](#-características)
- [Arquitectura](#-arquitectura)
- [Requisitos](#-requisitos)
- [Instalación](#-instalación)
- [Uso](#-uso)
- [API Endpoints](#-api-endpoints)
- [Testing](#-testing)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Decisiones de Diseño](#-decisiones-de-diseño)
- [Seguridad](#-seguridad)

## ✨ Características Principales

- ✅ **API REST** para gestión de productos con endpoints documentados
- ✅ **Arquitectura Hexagonal** (Ports & Adapters) para máxima flexibilidad
- ✅ **Domain-Driven Design** con Value Objects y Aggregates
- ✅ **Autenticación stateless** mediante Bearer Token (RFC 6750)
- ✅ **Cálculo automático de IVA** según normativa española (4%, 10%, 21%)
- ✅ **Filtrado y búsqueda** por nombre de producto
- ✅ **Paginación configurable** de resultados
- ✅ **Validación robusta** con Value Objects inmutables
- ✅ **Testing completo** (Unit, Integration, Functional)
- ✅ **Entorno Dockerizado** para desarrollo reproducible

## 🏗️ Arquitectura

### Arquitectura Hexagonal (Ports & Adapters)

El proyecto implementa **Arquitectura Hexagonal**, un patrón que separa la lógica de negocio de los detalles técnicos mediante capas concéntricas con dependencias unidireccionales hacia el dominio:

```
src/
├── Product/
│   ├── Domain/                  # Capa de Dominio (Núcleo del negocio)
│   │   ├── Model/              # Agregados y Entidades
│   │   ├── ValueObject/        # Value Objects (inmutables)
│   │   └── Repository/         # Interfaces de repositorios (Ports)
│   │
│   ├── Application/             # Capa de Aplicación (Casos de Uso)
│   │   └── UseCase/
│   │       ├── CreateProduct/  # Caso de uso: Crear producto
│   │       └── ListProducts/   # Caso de uso: Listar productos
│   │
│   └── Infrastructure/          # Capa de Infraestructura (Adapters)
│       ├── Controller/         # Controladores REST
│       └── Persistence/
│           └── Doctrine/       # Implementación con Doctrine ORM
│
└── Shared/                      # Código compartido
    └── Infrastructure/
        └── Security/            # Autenticación y autorización
```

### Capas

#### 1. **Domain (Dominio)**
- **Responsabilidad**: Lógica de negocio pura, independiente de frameworks
- **Independencia**: Sin dependencias a infraestructura o aplicación
- **Componentes clave**:
  - `Product`: Aggregate root con cálculo de IVA
  - Value Objects: `ProductId`, `ProductName`, `Price`, `VatRate`
  - Interfaces de repositorio (Ports para inyección de dependencias)

#### 2. **Application (Aplicación)**
- **Responsabilidad**: Orquestación de casos de uso
- **Componentes clave**:
  - `CreateProductUseCase`: Coordinador de creación de productos
  - `ListProductsUseCase`: Coordinador de listado con filtros
  - DTOs: Commands, Queries y Responses

#### 3. **Infrastructure (Infraestructura)**
- **Responsabilidad**: Implementaciones técnicas y adaptadores
- **Componentes clave**:
  - Controladores REST (Symfony)
  - Repositorios Doctrine (implementación de ports)
  - Sistema de seguridad y autenticación

### Patrones de Diseño Utilizados

1. **Repository Pattern**: Abstracción completa de la capa de persistencia
2. **Value Object Pattern**: Encapsulación con validación inmutable
3. **Command Pattern**: Encapsulación de operaciones de escritura
4. **Query Pattern**: Encapsulación de operaciones de lectura (CQRS light)
5. **Dependency Injection**: Inversión de control mediante contenedor
6. **Factory Pattern**: Generación de identificadores únicos (UUID v4)
7. **DTO Pattern**: Transferencia de datos desacoplada entre capas
8. **Aggregate Pattern**: Product como raíz de consistencia transaccional

## 📦 Requisitos del Sistema

- **Docker**: 20.x o superior
- **Docker Compose**: 2.x o superior

No se requieren instalaciones locales de PHP, MySQL ni Composer. Todo se ejecuta en contenedores.

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone <repository-url>
cd prueba_tecnica_ecommerce
```

### 2. Configurar variables de entorno

El archivo `.env` ya está configurado con valores por defecto para desarrollo:

```env
APP_ENV=dev
APP_SECRET=your_secret_key_change_this_in_production
DATABASE_URL="mysql://ecommerce_user:ecommerce_password@mysql:3306/ecommerce_db?serverVersion=8.0&charset=utf8mb4"
ADMIN_TOKEN=admintoken
```

### 3. Levantar los contenedores Docker

```bash
docker-compose up -d
```

### 4. Instalar dependencias

```bash
docker-compose exec php composer install
```

### 5. Ejecutar migraciones

**Nota**: La base de datos `ecommerce_db` se crea automáticamente al levantar Docker (ver `docker-compose.yml`).

```bash
docker-compose exec php bin/console doctrine:migrations:migrate -n
```

### 6. Configurar entorno de testing (importante para ejecutar tests)

```bash
# Windows
setup_test.bat

# Linux/macOS
bash setup_test.sh
```

Este script:
- Crea la base de datos `ecommerce_db_test`
- Configura permisos para el usuario de test
- Ejecuta las migraciones en el entorno de test

### 7. Verificar la instalación

La API estará disponible en: `http://localhost:8080`

**Verificar con tests:**
```bash
docker-compose exec php bin/phpunit
```

## 🎯 Uso

### Comandos Útiles

#### Crear nueva migración

```bash
docker-compose exec php bin/console doctrine:migrations:diff
docker-compose exec php bin/console doctrine:migrations:migrate
```

#### Acceder a la base de datos

```bash
docker-compose exec mysql mysql -u ecommerce_user -pecommerce_password ecommerce_db
```

#### Limpiar cache

```bash
docker-compose exec php bin/console cache:clear
```

## 📡 API Endpoints

### Base URL
```
http://localhost:8080/api
```

### 1. Listar Productos (Público)

**GET** `/api/products`

**Query Parameters:**
- `name` (opcional): Filtrar por nombre
- `page` (opcional, default: 1): Número de página
- `limit` (opcional, default: 10, max: 100): Resultados por página

**Ejemplo:**
```bash
curl http://localhost:8080/api/products?name=laptop&page=1&limit=10
```

**Respuesta exitosa (200 OK):**
```json
{
  "products": [
    {
      "id": "550e8400-e29b-41d4-a716-446655440000",
      "name": "Laptop Gaming XYZ",
      "description": "Laptop de alta gama para gaming",
      "price_without_vat": 999.99,
      "price_with_vat": 1209.99,
      "vat_rate": 21,
      "created_at": "2024-01-15 10:30:00"
    }
  ],
  "pagination": {
    "total": 1,
    "page": 1,
    "limit": 10,
    "pages": 1
  }
}
```

### 2. Crear Producto (Requiere autenticación)

**POST** `/api/products`

**Headers:**
```
Authorization: Bearer admintoken
Content-Type: application/json
```

**Body:**
```json
{
  "name": "Laptop Gaming XYZ",
  "description": "Laptop de alta gama para gaming",
  "price_without_vat": 999.99,
  "vat_rate": 21
}
```

**Campos:**
- `name` (requerido, string, 3-255 caracteres): Nombre del producto
- `description` (opcional, string): Descripción del producto
- `price_without_vat` (requerido, float, >= 0): Precio sin IVA
- `vat_rate` (requerido, int): Tasa de IVA (4, 10 o 21)

**Ejemplo:**
```bash
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Laptop Gaming XYZ",
    "description": "Laptop de alta gama",
    "price_without_vat": 999.99,
    "vat_rate": 21
  }'
```

**Respuesta exitosa (201 Created):**
```json
{
  "id": "550e8400-e29b-41d4-a716-446655440000",
  "name": "Laptop Gaming XYZ",
  "description": "Laptop de alta gama",
  "price_without_vat": 999.99,
  "price_with_vat": 1209.99,
  "vat_rate": 21,
  "created_at": "2024-01-15 10:30:00"
}
```

**Errores posibles:**
- `400 Bad Request`: Datos inválidos
- `401 Unauthorized`: Token inválido o ausente

## 🧪 Testing

El proyecto incluye tres tipos de tests:

### Estructura de Tests

```
tests/
├── Unit/                   # Tests unitarios (Domain)
├── Integration/            # Tests de integración (Application)
└── Functional/            # Tests funcionales (E2E)
```

### Requisito previo para ejecutar tests

**IMPORTANTE**: Antes de ejecutar los tests por primera vez, debes configurar la base de datos de test:

```bash
# Windows
setup_test.bat

# Linux/macOS
bash setup_test.sh
```

O manualmente:
```bash
# Crear BD de test
docker-compose exec mysql mysql -u root -proot_password -e "CREATE DATABASE IF NOT EXISTS ecommerce_db_test;"
docker-compose exec mysql mysql -u root -proot_password -e "GRANT ALL PRIVILEGES ON ecommerce_db_test.* TO 'ecommerce_user'@'%';"
docker-compose exec mysql mysql -u root -proot_password -e "FLUSH PRIVILEGES;"

# Ejecutar migraciones en entorno de test
docker-compose exec php bin/console doctrine:migrations:migrate --env=test -n
```

### Ejecutar todos los tests

```bash
docker-compose exec php bin/phpunit
```

**Resultado esperado:**
```
OK (25 tests, 55 assertions)
```

### Ejecutar tests por tipo

```bash
# Tests unitarios
docker-compose exec php bin/phpunit --testsuite "Unit Tests"

# Tests de integración
docker-compose exec php bin/phpunit --testsuite "Integration Tests"

# Tests funcionales
docker-compose exec php bin/phpunit --testsuite "Functional Tests"
```

### Coverage

```bash
docker-compose exec php bin/phpunit --coverage-html coverage
```

## 📂 Estructura del Proyecto

```
prueba_tecnica_ecommerce/
├── bin/                          # Scripts ejecutables
│   ├── console                   # Consola de Symfony
│   └── phpunit                   # PHPUnit runner
│
├── config/                       # Configuración
│   ├── packages/                 # Configuración de bundles
│   │   ├── doctrine.yaml
│   │   ├── framework.yaml
│   │   └── security.yaml
│   ├── bootstrap.php
│   ├── routes.yaml
│   └── services.yaml
│
├── docker/                       # Configuración Docker
│   ├── nginx/
│   │   └── default.conf
│   └── php/
│       └── Dockerfile
│
├── public/                       # Punto de entrada público
│   └── index.php
│
├── src/                          # Código fuente
│   ├── Product/                  # Bounded Context: Product
│   │   ├── Domain/
│   │   │   ├── Model/
│   │   │   │   └── Product.php
│   │   │   ├── Repository/
│   │   │   │   └── ProductRepositoryInterface.php
│   │   │   └── ValueObject/
│   │   │       ├── Price.php
│   │   │       ├── ProductId.php
│   │   │       ├── ProductName.php
│   │   │       └── VatRate.php
│   │   │
│   │   ├── Application/
│   │   │   └── UseCase/
│   │   │       ├── CreateProduct/
│   │   │       │   ├── CreateProductCommand.php
│   │   │       │   ├── CreateProductResponse.php
│   │   │       │   └── CreateProductUseCase.php
│   │   │       └── ListProducts/
│   │   │           ├── ListProductsQuery.php
│   │   │           ├── ListProductsResponse.php
│   │   │           └── ListProductsUseCase.php
│   │   │
│   │   └── Infrastructure/
│   │       ├── Controller/
│   │       │   ├── CreateProductController.php
│   │       │   └── ListProductsController.php
│   │       └── Persistence/
│   │           └── Doctrine/
│   │               ├── Entity/
│   │               │   └── ProductEntity.php
│   │               └── Repository/
│   │                   └── DoctrineProductRepository.php
│   │
│   ├── Shared/                   # Código compartido
│   │   └── Infrastructure/
│   │       └── Security/
│   │           ├── ApiTokenAuthenticator.php
│   │           ├── ApiUser.php
│   │           └── UserProvider.php
│   │
│   └── Kernel.php
│
├── tests/                        # Tests
│   ├── Unit/
│   ├── Integration/
│   ├── Functional/
│   └── bootstrap.php
│
├── var/                          # Archivos temporales
│   ├── cache/
│   └── log/
│
├── vendor/                       # Dependencias (Composer)
│
├── .env                          # Variables de entorno
├── .gitignore
├── composer.json
├── docker-compose.yml
├── phpunit.xml.dist
└── README.md
```

## 💡 Decisiones de Diseño

### 1. Arquitectura Hexagonal

**Justificación**: Separar la lógica de negocio de los detalles técnicos permite:
- **Testabilidad**: Fácil creación de tests sin dependencias externas
- **Mantenibilidad**: Cambios en infraestructura no afectan al dominio
- **Flexibilidad**: Fácil cambio de frameworks o bases de datos

### 2. Domain-Driven Design

**Value Objects**:
- `ProductId`: UUID para identificadores únicos
- `ProductName`: Validación de longitud
- `Price`: Validación de valores positivos y formato
- `VatRate`: Solo permite valores 4, 10, 21 (España)

**Ventajas**:
- Validación en construcción (fail-fast)
- Inmutabilidad (thread-safe)
- Auto-documentación del código

### 3. Cálculo de IVA en el Dominio

El cálculo del precio con IVA está en el agregado `Product`:

```php
private function calculatePriceWithVat(): Price
{
    $priceWithoutVat = $this->priceWithoutVat->value();
    $vatRateValue = $this->vatRate->value();
    $priceWithVat = $priceWithoutVat * (1 + $vatRateValue / 100);

    return new Price($priceWithVat);
}
```

**Razón**: Es lógica de negocio pura que debe estar en el dominio.

### 4. Separación entre Entidad de Dominio y Entidad de Doctrine

- `Product` (Domain): Modelo rico con lógica de negocio
- `ProductEntity` (Infrastructure): Modelo de persistencia

**Ventajas**:
- El dominio no depende de Doctrine
- Flexibilidad para cambiar el ORM
- Cumple el principio de Inversión de Dependencias

### 5. Use Cases como Orquestadores

Los casos de uso coordinan las operaciones pero no contienen lógica de negocio:

```php
public function execute(CreateProductCommand $command): CreateProductResponse
{
    $product = new Product(...);  // Validación en Value Objects
    $this->productRepository->save($product);  // Persistencia
    return new CreateProductResponse(...);  // DTO de respuesta
}
```

### 6. Autenticación Stateless

Implementación personalizada con `ApiTokenAuthenticator`:
- Sin sesiones (stateless)
- Bearer Token simple para la prueba
- Extensible a JWT u OAuth2

## 🔒 Seguridad

### Autenticación

- **Endpoint público**: `GET /api/products`
- **Endpoint protegido**: `POST /api/products` (requiere `Bearer admintoken`)

### Configuración

Archivo `config/packages/security.yaml`:

```yaml
access_control:
    - { path: ^/api/products$, methods: [GET], roles: PUBLIC_ACCESS }
    - { path: ^/api/products, methods: [POST], roles: ROLE_ADMIN }
```

### Validaciones

1. **A nivel de Value Object**: Validación de tipos y rangos
2. **A nivel de Controller**: Validación de campos requeridos
3. **A nivel de Use Case**: Orquestación y coordinación

### Mejoras de Seguridad Recomendadas para Producción

- [ ] Implementar JWT en lugar de token estático
- [ ] Rate limiting
- [ ] CORS configurado apropiadamente
- [ ] HTTPS obligatorio
- [ ] Logging de intentos de autenticación
- [ ] Gestión de secretos con Vault o similar

## 🛠️ Comandos Útiles

### Symfony Console

```bash
# Listar todas las rutas
docker-compose exec php bin/console debug:router

# Validar la configuración
docker-compose exec php bin/console lint:yaml config

# Limpiar caché
docker-compose exec php bin/console cache:clear
```

### Doctrine

```bash
# Validar el schema
docker-compose exec php bin/console doctrine:schema:validate

# Actualizar el schema
docker-compose exec php bin/console doctrine:schema:update --force

# Crear nueva migración
docker-compose exec php bin/console doctrine:migrations:diff
```

### Docker

```bash
# Ver logs
docker-compose logs -f php

# Reiniciar servicios
docker-compose restart

# Detener todo
docker-compose down

# Detener y eliminar volúmenes
docker-compose down -v
```

## 📝 Notas Adicionales

### TDD (Test-Driven Development)

El proyecto está preparado para TDD:
1. Escribir test que falle
2. Implementar código mínimo
3. Refactorizar

### Extensibilidad

Fácil añadir nuevas funcionalidades:
- Nuevos casos de uso en `Application/UseCase/`
- Nuevos endpoints en `Infrastructure/Controller/`
- Nuevas validaciones en Value Objects

### Principios SOLID

- **S**ingle Responsibility: Cada clase tiene una única razón para cambiar
- **O**pen/Closed: Abierto a extensión, cerrado a modificación
- **L**iskov Substitution: Las interfaces definen contratos claros
- **I**nterface Segregation: Interfaces específicas y cohesivas
- **D**ependency Inversion: Dependemos de abstracciones, no implementaciones

## 👨‍💻 Autor

Desarrollado como prueba técnica para demostrar conocimientos en:
- Symfony 6.4
- Arquitectura Hexagonal
- Domain-Driven Design
- Clean Code
- Testing
- Docker

---

**Versión**: 1.0.0
**Fecha**: Noviembre 2024
