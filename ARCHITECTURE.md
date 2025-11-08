# Documentación de Arquitectura

## Introducción

Este documento detalla las decisiones arquitectónicas tomadas en el desarrollo de la API REST de e-commerce, justificando la elección de la arquitectura hexagonal y los patrones implementados.

## 1. Arquitectura Hexagonal (Ports & Adapters)

### ¿Por qué Arquitectura Hexagonal?

La arquitectura hexagonal, también conocida como **Ports & Adapters**, fue propuesta por Alistair Cockburn y tiene como objetivo principal **aislar la lógica de negocio de los detalles técnicos**.

#### Beneficios Principales:

1. **Independencia del Framework**
   - La lógica de negocio no depende de Symfony
   - Podemos cambiar de framework sin reescribir el dominio
   - Ejemplo: Cambiar de Symfony a Laravel solo requiere reescribir la capa de infraestructura

2. **Testabilidad**
   - Tests unitarios sin dependencias externas
   - Fácil creación de mocks para repositorios
   - Tests rápidos que no requieren base de datos

3. **Mantenibilidad**
   - Separación clara de responsabilidades
   - Cambios en UI/DB no afectan la lógica de negocio
   - Código más limpio y organizado

4. **Escalabilidad**
   - Fácil añadir nuevos adaptadores (GraphQL, gRPC, CLI)
   - Múltiples implementaciones de repositorios (MySQL, MongoDB, Redis)

### Capas de la Arquitectura

```
┌─────────────────────────────────────────────────────────────┐
│                    CAPA DE INFRAESTRUCTURA                   │
│  (Controllers, Doctrine, Security, External APIs)            │
│                                                              │
│  ┌────────────┐  ┌────────────┐  ┌────────────┐           │
│  │ REST API   │  │  CLI       │  │  GraphQL   │           │
│  │ Controller │  │  Command   │  │  Resolver  │           │
│  └──────┬─────┘  └──────┬─────┘  └──────┬─────┘           │
│         │                │                │                  │
│         └────────────────┴────────────────┘                 │
│                          │                                   │
└──────────────────────────┼───────────────────────────────────┘
                           │
┌──────────────────────────┼───────────────────────────────────┐
│                          ▼                                   │
│                  CAPA DE APLICACIÓN                          │
│        (Use Cases, Commands, Queries, DTOs)                  │
│                                                              │
│  ┌────────────────────┐    ┌────────────────────┐          │
│  │ CreateProduct      │    │ ListProducts       │          │
│  │ UseCase            │    │ UseCase            │          │
│  └────────┬───────────┘    └────────┬───────────┘          │
│           │                          │                       │
│           └──────────────┬───────────┘                      │
│                          │                                   │
└──────────────────────────┼───────────────────────────────────┘
                           │
┌──────────────────────────┼───────────────────────────────────┐
│                          ▼                                   │
│                    CAPA DE DOMINIO                           │
│     (Entities, Value Objects, Domain Logic, Interfaces)      │
│                                                              │
│  ┌────────────────────────────────────────────────┐         │
│  │             Product (Aggregate Root)            │         │
│  │  - calculatePriceWithVat()                     │         │
│  │  - update()                                    │         │
│  └────────────────────────────────────────────────┘         │
│                                                              │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐      │
│  │ProductId │ │   Price   │ │VatRate  │ │  Name    │      │
│  │(VO)      │ │   (VO)    │ │  (VO)   │ │  (VO)    │      │
│  └──────────┘ └──────────┘ └──────────┘ └──────────┘      │
│                                                              │
│  ┌────────────────────────────────────────────────┐         │
│  │   ProductRepositoryInterface (Port)            │         │
│  └────────────────────────────────────────────────┘         │
└─────────────────────────────────────────────────────────────┘
```

## 2. Domain-Driven Design (DDD)

### Value Objects

Los Value Objects son objetos inmutables que representan valores del dominio con sus propias reglas de validación.

#### ProductId
```php
final class ProductId
{
    private string $value;

    public static function generate(): self
    {
        return new self(Uuid::v4()->toRfc4122());
    }
}
```

**Ventajas**:
- Generación automática de UUIDs
- Validación en construcción
- Type safety (no podemos pasar un string cualquiera)

#### Price
```php
final class Price
{
    public function __construct(float $value)
    {
        $this->validate($value);
        $this->value = round($value, 2);
    }
}
```

**Ventajas**:
- Validación de valores negativos
- Redondeo automático a 2 decimales
- Imposible crear precios inválidos

#### VatRate
```php
final class VatRate
{
    private const ALLOWED_RATES = [4, 10, 21];
}
```

**Ventajas**:
- Solo permite tasas válidas en España
- Auto-documentación del dominio
- Previene errores en tiempo de compilación

### Aggregate Root: Product

El agregado `Product` es el punto de entrada para todas las operaciones sobre productos.

```php
class Product
{
    private function calculatePriceWithVat(): Price
    {
        $priceWithoutVat = $this->priceWithoutVat->value();
        $vatRateValue = $this->vatRate->value();
        $priceWithVat = $priceWithoutVat * (1 + $vatRateValue / 100);

        return new Price($priceWithVat);
    }
}
```

**Responsabilidades**:
- Calcular precio con IVA (lógica de negocio)
- Mantener consistencia de sus datos
- Validar cambios a través de Value Objects

## 3. Patrones de Diseño

### 3.1 Repository Pattern

**Objetivo**: Abstraer la lógica de persistencia del dominio.

```php
interface ProductRepositoryInterface
{
    public function save(Product $product): void;
    public function findById(ProductId $id): ?Product;
    public function findAll(?string $nameFilter, int $page, int $limit): array;
}
```

**Implementación**:
```php
final class DoctrineProductRepository implements ProductRepositoryInterface
{
    // Implementación específica con Doctrine
}
```

**Ventajas**:
- El dominio no conoce Doctrine
- Fácil cambio de ORM o base de datos
- Testeable con implementaciones in-memory

### 3.2 Command Pattern

**Objetivo**: Encapsular una petición como un objeto.

```php
final class CreateProductCommand
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly float $priceWithoutVat,
        public readonly int $vatRate
    ) {}
}
```

**Ventajas**:
- Validación centralizada
- Fácil serialización
- Auditoría de comandos

### 3.3 Use Case Pattern

**Objetivo**: Encapsular la lógica de aplicación.

```php
final class CreateProductUseCase
{
    public function execute(CreateProductCommand $command): CreateProductResponse
    {
        $product = new Product(...);
        $this->productRepository->save($product);
        return new CreateProductResponse(...);
    }
}
```

**Responsabilidades**:
- Orquestar operaciones
- Coordinar entre dominio e infraestructura
- Manejar transacciones

### 3.4 DTO Pattern

**Objetivo**: Transferir datos entre capas.

```php
final class CreateProductResponse
{
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            // ...
        ];
    }
}
```

**Ventajas**:
- Desacoplamiento entre capas
- Fácil serialización a JSON
- Control sobre qué datos exponemos

## 4. Principios SOLID

### Single Responsibility Principle (SRP)
- Cada clase tiene una única razón para cambiar
- `Product`: Lógica de negocio de productos
- `ProductRepository`: Solo persistencia
- `CreateProductUseCase`: Solo coordinar creación

### Open/Closed Principle (OCP)
- Abierto a extensión, cerrado a modificación
- Interfaces permiten nuevas implementaciones sin cambiar código existente
- Ejemplo: Añadir `MongoProductRepository` sin tocar el dominio

### Liskov Substitution Principle (LSP)
- Las implementaciones respetan los contratos de sus interfaces
- `DoctrineProductRepository` puede sustituirse por `InMemoryProductRepository`

### Interface Segregation Principle (ISP)
- Interfaces específicas y cohesivas
- `ProductRepositoryInterface` solo tiene métodos relacionados con productos

### Dependency Inversion Principle (DIP)
- Dependemos de abstracciones, no de implementaciones
- Los casos de uso dependen de `ProductRepositoryInterface`, no de Doctrine

## 5. Flujo de Datos

### Crear Producto (POST /api/products)

```
1. HTTP Request (JSON)
   ↓
2. CreateProductController (Infrastructure)
   - Valida datos de entrada
   - Crea CreateProductCommand
   ↓
3. CreateProductUseCase (Application)
   - Crea Value Objects (validación)
   - Crea Product (cálculo IVA)
   - Llama a repository
   ↓
4. DoctrineProductRepository (Infrastructure)
   - Convierte Product → ProductEntity
   - Persiste en base de datos
   ↓
5. CreateProductResponse (Application)
   - DTO con datos del producto creado
   ↓
6. JSON Response
```

### Listar Productos (GET /api/products)

```
1. HTTP Request (Query Params)
   ↓
2. ListProductsController (Infrastructure)
   - Extrae parámetros
   - Crea ListProductsQuery
   ↓
3. ListProductsUseCase (Application)
   - Llama a repository con filtros
   ↓
4. DoctrineProductRepository (Infrastructure)
   - Query con paginación
   - Convierte ProductEntity → Product
   ↓
5. ListProductsResponse (Application)
   - DTO con array de productos
   ↓
6. JSON Response
```

## 6. Testing Strategy

### Pirámide de Testing

```
        /\
       /  \      E2E Tests (Functional)
      /────\     - Controllers completos
     /      \    - Base de datos real
    /────────\
   /          \  Integration Tests
  /────────────\ - Use Cases con repositorios
 /              \
/────────────────\  Unit Tests
     ▓▓▓▓▓▓▓      - Value Objects
                  - Domain Models
                  - Lógica de negocio
```

### Unit Tests
- Rápidos (< 1ms)
- Sin dependencias externas
- Cubren Value Objects y Domain Models

### Integration Tests
- Moderados (< 100ms)
- Con repositorios in-memory
- Cubren Use Cases

### Functional Tests
- Lentos (< 1s)
- Con base de datos de test
- Cubren endpoints completos (E2E)

## 7. Seguridad

### Autenticación

Implementación personalizada con `ApiTokenAuthenticator`:

```php
public function authenticate(Request $request): Passport
{
    $token = $this->extractToken($request);

    if ($token !== $this->adminToken) {
        throw new AuthenticationException('Invalid token');
    }

    return new SelfValidatingPassport(
        new UserBadge('admin', fn() => new ApiUser('admin', ['ROLE_ADMIN']))
    );
}
```

**Características**:
- Stateless (sin sesiones)
- Bearer Token en header Authorization
- Extensible a JWT

### Control de Acceso

```yaml
access_control:
    - { path: ^/api/products$, methods: [GET], roles: PUBLIC_ACCESS }
    - { path: ^/api/products, methods: [POST], roles: ROLE_ADMIN }
```

## 8. Extensibilidad Futura

### Añadir Nuevos Endpoints

1. Crear nuevo caso de uso en `Application/UseCase/`
2. Crear controlador en `Infrastructure/Controller/`
3. No tocar el dominio si no hay nueva lógica de negocio

### Cambiar de Base de Datos

1. Crear nueva implementación de `ProductRepositoryInterface`
2. Actualizar configuración en `services.yaml`
3. El dominio y aplicación no cambian

### Añadir GraphQL

1. Crear resolver en `Infrastructure/GraphQL/`
2. Reutilizar los mismos casos de uso
3. Misma lógica de negocio, diferente transporte

## 9. Mejoras Futuras

### Corto Plazo
- [ ] Implementar JWT en lugar de token estático
- [ ] Añadir eventos de dominio (DomainEvents)
- [ ] Implementar CQRS (separar lectura/escritura)
- [ ] Añadir cache para listados

### Medio Plazo
- [ ] Event Sourcing para auditoría
- [ ] Message Bus (Symfony Messenger)
- [ ] API versioning
- [ ] Swagger/OpenAPI documentation

### Largo Plazo
- [ ] Microservicios (si es necesario)
- [ ] GraphQL API
- [ ] Real-time con WebSockets
- [ ] Machine Learning para recomendaciones

## 10. Conclusiones

La arquitectura hexagonal en combinación con DDD proporciona:

1. **Flexibilidad**: Fácil cambio de frameworks y tecnologías
2. **Testabilidad**: Tests rápidos y confiables
3. **Mantenibilidad**: Código organizado y limpio
4. **Escalabilidad**: Base sólida para crecimiento

Esta arquitectura es especialmente adecuada para:
- Proyectos de medio/largo plazo
- Equipos de múltiples desarrolladores
- Dominios complejos con mucha lógica de negocio
- Aplicaciones que requieren alta disponibilidad

---

**Autor**: Miguel
**Fecha**: Noviembre 2024
**Versión**: 1.0
