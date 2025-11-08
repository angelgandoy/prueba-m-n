# Arquitectura del Sistema

## Introducción

Este documento detalla la arquitectura implementada en la API REST de e-commerce, describiendo las capas, patrones y decisiones técnicas que garantizan mantenibilidad, testabilidad y escalabilidad del sistema.

## 1. Arquitectura Hexagonal (Ports & Adapters)

### ¿Por qué Arquitectura Hexagonal?

La arquitectura hexagonal separa el código en capas concéntricas donde las dependencias fluyen desde la infraestructura hacia el dominio, nunca al revés. Esto proporciona:

1. **Independencia del Framework**
   - La lógica de negocio no depende de Symfony
   - Posible migración a otro framework sin reescribir el dominio
   - Ejemplo: Symfony → Laravel requiere solo reescribir la capa de infraestructura

2. **Testabilidad Mejorada**
   - Tests unitarios sin dependencias externas (sin DB, sin framework)
   - Mocks sencillos usando interfaces
   - Ejecución rápida de tests (<1ms por test unitario)

3. **Mantenibilidad y Claridad**
   - Separación clara de responsabilidades por capa
   - Cambios en UI o BD no afectan la lógica de negocio
   - Código autodocumentado por estructura

4. **Escalabilidad Técnica**
   - Fácil adición de nuevos adaptadores (GraphQL, CLI, gRPC)
   - Múltiples implementaciones de repositorios (MySQL, MongoDB, Redis)
   - Permite arquitecturas más complejas (CQRS, Event Sourcing)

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

Los Value Objects son objetos inmutables que representan valores del dominio con validación en su construcción, garantizando que los datos inválidos nunca existan en el sistema.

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

**Características**:
- Generación automática de UUIDs v4
- Type safety (imposible pasar un string cualquiera como ID)
- Facilita testing con valores predecibles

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

**Características**:
- Validación de valores negativos (fail-fast)
- Redondeo automático a 2 decimales para precisión monetaria
- Imposible crear instancias con precios inválidos

#### VatRate
```php
final class VatRate
{
    private const ALLOWED_RATES = [4, 10, 21];
}
```

**Características**:
- Restringe tasas a valores válidos según normativa española
- Autodocumenta reglas de negocio en código
- Prevención de errores en tiempo de compilación mediante tipos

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
    // Implementación específica usando Doctrine ORM
    // Conversión automática entre Product (domain) y ProductEntity (ORM)
}
```

**Beneficios del patrón**:
- El dominio desconoce Doctrine (desacoplamiento total)
- Cambio de ORM o base de datos sin tocar lógica de negocio
- Tests con implementación in-memory (sin IO, velocidad máxima)

### 3.2 Command Pattern

**Objetivo**: Encapsular una petición como un objeto inmutable con validación básica.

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

**Beneficios**:
- Separación entre validación HTTP y validación de dominio
- Inmutabilidad garantizada con `readonly`
- Facilita auditoría y logging de operaciones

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
- Orquestar operaciones entre dominio e infraestructura
- Coordinar transacciones (atomicidad)
- Manejar conversiones entre DTOs y objetos de dominio
- NO contiene lógica de negocio (esa vive en el dominio)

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

**Beneficios**:
- Desacoplamiento entre capas (infrastructure no conoce detalles de domain)
- Control total sobre qué datos se exponen en la API
- Facilita versionado de API (diferentes DTOs para diferentes versiones)

## 4. Principios SOLID Aplicados

### Single Responsibility Principle (SRP)
Cada clase tiene una única razón para cambiar:
- `Product`: Solo cambia si cambian las reglas de negocio de productos
- `DoctrineProductRepository`: Solo cambia si cambia la forma de persistir
- `CreateProductUseCase`: Solo cambia si cambia el flujo de creación

### Open/Closed Principle (OCP)
El código está abierto a extensión pero cerrado a modificación:
- Nuevas implementaciones de `ProductRepositoryInterface` no requieren cambios en use cases
- Ejemplo: Añadir `RedisProductRepository` sin modificar código existente

### Liskov Substitution Principle (LSP)
Las implementaciones son intercambiables respetando contratos:
- `DoctrineProductRepository` es sustituible por `InMemoryProductRepository` en tests
- Todos los métodos respetan las precondiciones y postcondiciones de la interfaz

### Interface Segregation Principle (ISP)
Interfaces específicas y cohesivas:
- `ProductRepositoryInterface` contiene solo operaciones relacionadas con productos
- No hay métodos que no todos los clientes necesiten

### Dependency Inversion Principle (DIP)
Las dependencias apuntan hacia abstracciones:
- Use cases dependen de `ProductRepositoryInterface` (abstracción)
- Use cases NO dependen de `DoctrineProductRepository` (implementación concreta)
- La inyección se configura en `services.yaml` (Dependency Injection Container)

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

## 6. Estrategia de Testing

### Pirámide de Testing Implementada

```
        /\
       /  \      Functional Tests (~10%)
      /────\     - Tests E2E completos
     /      \    - Base de datos de test
    /────────\   - Requests HTTP reales
   /          \
  /────────────\ Integration Tests (~20%)
 /              \- Use Cases + Repositorios
/────────────────\- Transacciones con rollback
     ▓▓▓▓▓▓▓
                  Unit Tests (~70%)
                  - Value Objects y Domain Models
                  - Sin dependencias externas
                  - Ejecución instantánea
```

### Tipos de Tests

#### Unit Tests
**Ubicación**: `tests/Unit/`
**Características**:
- Velocidad: < 1ms por test
- Sin dependencias externas (sin DB, sin HTTP)
- Cubren: Value Objects, Domain Models, lógica pura

**Ejemplo**:
```php
public function testVatRateOnlyAcceptsValidRates(): void
{
    $this->expectException(\InvalidArgumentException::class);
    new VatRate(15); // Solo 4, 10, 21 son válidos
}
```

#### Integration Tests
**Características**:
- Velocidad: < 100ms por test
- Con repositorios reales pero en memoria o DB de test
- Transacciones con rollback (no persisten datos)
- Cubren: Use Cases completos

#### Functional Tests
**Ubicación**: `tests/Functional/`
**Características**:
- Velocidad: < 1s por test
- Request HTTP completo
- Base de datos de test real
- Verifica integración total del sistema

**Ejemplo**:
```php
public function testCreateProductRequiresAuthentication(): void
{
    $client = static::createClient();
    $client->request('POST', '/api/products', [], [], [], json_encode([...]));

    $this->assertResponseStatusCodeSame(401); // Sin token = sin acceso
}
```

### Cobertura de Tests

- **Unit Tests**: ~70% del total (base de la pirámide)
- **Integration Tests**: ~20% (nivel medio)
- **Functional Tests**: ~10% (punta, más lentos pero más completos)

## 7. Implementación de Seguridad

### Autenticación: Bearer Token

Sistema de autenticación stateless implementado con `ApiTokenAuthenticator` personalizado:

```php
public function authenticate(Request $request): Passport
{
    // 1. Extrae Bearer token del header Authorization
    $token = $this->extractToken($request);

    // 2. Valida contra variable de entorno ADMIN_TOKEN
    if ($token !== $this->adminToken) {
        throw new AuthenticationException('Invalid token');
    }

    // 3. Crea usuario en memoria con roles apropiados
    return new SelfValidatingPassport(
        new UserBadge('admin', fn() => new ApiUser('admin', ['ROLE_ADMIN']))
    );
}
```

**Características del sistema**:
- **Stateless**: Sin sesiones, cada request es independiente
- **Bearer Token**: Estándar de la industria (RFC 6750)
- **Configurable**: Token definido en variables de entorno
- **Extensible**: Fácil migración a JWT añadiendo validación de firma

### Control de Acceso

Configuración declarativa en `config/packages/security.yaml`:

```yaml
access_control:
    - { path: ^/api/products$, methods: [GET], roles: PUBLIC_ACCESS }
    - { path: ^/api/products, methods: [POST], roles: ROLE_ADMIN }
```

**Políticas aplicadas**:
- Lectura de productos (GET): Acceso público
- Creación de productos (POST): Requiere ROLE_ADMIN
- Modificación/eliminación: Extensible con misma lógica

### Componentes del Sistema de Seguridad

1. **ApiTokenAuthenticator**: Extrae y valida tokens
2. **ApiUser**: Representa usuario autenticado en memoria
3. **UserProvider**: Proveedor de usuarios (extensible a BD)
4. **Security Firewall**: Protege rutas según configuración

## 8. Extensibilidad del Sistema

La arquitectura implementada permite extensiones futuras sin modificar el núcleo:

### Nuevos Adaptadores de Entrada

**Añadir GraphQL API**:
1. Crear `GraphQLProductResolver` en `Infrastructure/GraphQL/`
2. Reutilizar los mismos casos de uso (`CreateProductUseCase`, `ListProductsUseCase`)
3. Mismo dominio, diferente capa de presentación

**Añadir CLI Commands**:
1. Crear comando Symfony en `Infrastructure/Console/`
2. Invocar use cases desde consola
3. Útil para importaciones masivas o tareas administrativas

### Cambio de Tecnologías de Persistencia

**Migrar a MongoDB**:
1. Implementar `MongoProductRepository` que implemente `ProductRepositoryInterface`
2. Actualizar binding en `services.yaml`
3. Dominio y aplicación permanecen idénticos

**Añadir caché con Redis**:
1. Implementar `CachedProductRepository` que decora el repository principal
2. Pattern Decorator sin modificar código existente
3. Mejora de performance transparente para el resto del sistema

### Evolución del Dominio

**Domain Events**:
- Publicar `ProductCreated`, `ProductUpdated` events
- Subscribers reaccionan (enviar email, actualizar índices de búsqueda)
- Desacoplamiento total entre agregados

**Nuevos Agregados**:
- `Category`, `Inventory`, `Order` como agregados independientes
- Comunicación via eventos de dominio
- Preparación para microservicios si fuera necesario

## 9. Posibles Extensiones

La arquitectura implementada permite extensiones sin modificar el núcleo:

### Adaptadores Adicionales
- **GraphQL**: Añadir resolver reutilizando los mismos casos de uso
- **CLI Commands**: Comandos de consola usando los mismos use cases
- **Message Queue**: Procesamiento asíncrono con Symfony Messenger

### Mejoras de Infraestructura
- **JWT Authentication**: Reemplazar `ApiTokenAuthenticator` manteniendo la interfaz
- **Redis Cache**: Implementar cache layer en el repository sin tocar dominio
- **ElasticSearch**: Añadir búsqueda avanzada como repository adicional

### Evolución del Dominio
- **Domain Events**: Publicar eventos cuando se crea/actualiza un producto
- **Aggregate Relationships**: Añadir `Category`, `Inventory` como agregados relacionados
- **Business Rules**: Extender validaciones y cálculos en el dominio

## 10. Conclusión

Esta arquitectura proporciona:

**Ventajas Técnicas**:
- **Testabilidad**: 70% de cobertura con tests unitarios rápidos (<1ms)
- **Mantenibilidad**: Cambios localizados por capas bien definidas
- **Flexibilidad**: Cambio de framework/BD sin reescribir lógica de negocio
- **Escalabilidad**: Base sólida para añadir funcionalidades complejas

**Aplicabilidad**:
Esta arquitectura es especialmente adecuada para:
- Proyectos con lógica de negocio compleja
- Equipos de múltiples desarrolladores
- Aplicaciones con requisitos de alta disponibilidad
- Productos con ciclo de vida largo (>2 años)

**Trade-offs Asumidos**:
- Más archivos y estructura inicial vs desarrollo ágil en etapas tempranas
- Curva de aprendizaje mayor vs frameworks "mágicos"
- Verbosidad en código vs código más conciso pero acoplado

La inversión en arquitectura hexagonal se justifica cuando el valor del software supera el costo de su mantenimiento a largo plazo.

---

**Proyecto**: E-Commerce API
**Versión**: 1.0
**Framework**: Symfony 6.4 LTS
**Fecha**: Noviembre 2024
