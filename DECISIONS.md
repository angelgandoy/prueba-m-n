# Decisiones Técnicas y Justificaciones

Este documento explica las decisiones técnicas tomadas durante el desarrollo de la API REST de e-commerce.

## 1. Stack Tecnológico

### PHP 8.1+
**Decisión**: Usar PHP 8.1 como versión mínima

**Justificación**:
- **Readonly properties**: Permite crear DTOs inmutables de forma nativa
- **Enums**: Útil para valores fijos (aunque usamos Value Objects)
- **Named arguments**: Mejora legibilidad en construcción de objetos
- **Performance**: Mejoras significativas en JIT compiler

**Ejemplo en el código**:
```php
final class CreateProductCommand
{
    public function __construct(
        public readonly string $name,        // readonly = inmutable
        public readonly string $description,
        public readonly float $priceWithoutVat,
        public readonly int $vatRate
    ) {}
}
```

### Symfony 6.4 LTS
**Decisión**: Usar Symfony 6.4 (versión LTS)

**Justificación**:
- **Long Term Support**: Soporte hasta noviembre 2027
- **Madurez**: Framework estable y probado en producción
- **Ecosystem**: Gran cantidad de bundles y documentación
- **Attributes**: Routing y configuración con PHP Attributes
- **Security**: Sistema de seguridad robusto y flexible

**Alternativas consideradas**:
- Laravel: Más "mágico", menos explícito
- Slim/Lumen: Demasiado minimalista para una arquitectura hexagonal completa

### Doctrine ORM
**Decisión**: Usar Doctrine ORM para persistencia

**Justificación**:
- **Data Mapper Pattern**: Separación entre modelo de dominio y persistencia
- **Migrations**: Control de versiones de base de datos
- **DQL**: Queries orientadas a objetos
- **Integración**: Excelente integración con Symfony

**Separación de entidades**:
```
Product (Domain)          ProductEntity (Infrastructure)
- Lógica de negocio       - Anotaciones Doctrine
- Sin dependencias        - Mapeo a DB
- Testeable              - Detalles técnicos
```

### MySQL 8.0
**Decisión**: Usar MySQL 8.0

**Justificación**:
- **Window Functions**: Para queries complejas futuras
- **JSON Support**: Campos JSON si son necesarios
- **Performance**: Optimizaciones significativas vs 5.7
- **Compatibility**: Amplio soporte en hosting providers

**Alternativas**:
- PostgreSQL: Más features pero menos común en hosting compartido
- MongoDB: No relacional, no ideal para productos con relaciones

### Docker
**Decisión**: Usar Docker para desarrollo

**Justificación**:
- **Consistencia**: Mismo entorno en desarrollo y producción
- **Portabilidad**: Funciona en Windows, Mac, Linux
- **Aislamiento**: No contamina el sistema local
- **Fácil setup**: Un comando para levantar todo

## 2. Arquitectura Hexagonal

### ¿Por qué no MVC tradicional?

**MVC tradicional en Symfony**:
```
Controller → Service → Repository → Database
     ↓
   Twig
```

**Problemas de MVC**:
- Controladores gordos con lógica de negocio
- Servicios acoplados al framework
- Difícil testear sin base de datos
- Cambiar framework = reescribir todo

**Arquitectura Hexagonal**:
```
Infrastructure → Application → Domain
   (Adapters)    (Use Cases)   (Business Logic)
```

**Ventajas**:
- Lógica de negocio independiente del framework
- Tests unitarios sin dependencias
- Fácil cambiar de infraestructura
- Más mantenible a largo plazo

### Separación en 3 capas

#### Domain (Dominio)
**Contenido**: Entities, Value Objects, Domain Services, Repository Interfaces

**Reglas**:
- ❌ NO puede depender de Infrastructure o Application
- ❌ NO puede depender de Symfony
- ❌ NO puede depender de Doctrine
- ✅ Solo lógica de negocio pura
- ✅ 100% testeable sin mocks

**Ejemplo**:
```php
// ✅ CORRECTO: Lógica de negocio pura
class Product
{
    private function calculatePriceWithVat(): Price
    {
        // Cálculo usando solo matemáticas
    }
}

// ❌ INCORRECTO: Dependencia de framework
class Product
{
    private EntityManagerInterface $em; // ¡NO!
}
```

#### Application (Aplicación)
**Contenido**: Use Cases, Commands, Queries, DTOs

**Reglas**:
- ✅ Puede usar Domain
- ❌ NO puede depender de Infrastructure
- ✅ Orquesta operaciones
- ❌ NO contiene lógica de negocio

**Ejemplo**:
```php
// ✅ CORRECTO: Solo orquestación
class CreateProductUseCase
{
    public function execute(CreateProductCommand $command): CreateProductResponse
    {
        $product = new Product(...); // Domain crea
        $this->repository->save($product); // Repository persiste
        return new CreateProductResponse(...); // DTO responde
    }
}
```

#### Infrastructure (Infraestructura)
**Contenido**: Controllers, Doctrine Entities, Security, External APIs

**Reglas**:
- ✅ Puede usar Application y Domain
- ✅ Implementa interfaces del Domain
- ✅ Detalles técnicos del framework
- ✅ Adapta requests/responses

## 3. Patrones de Diseño

### Repository Pattern

**Sin Repository Pattern**:
```php
class CreateProductController
{
    public function __invoke(Request $request, EntityManagerInterface $em)
    {
        $entity = new ProductEntity(...);
        $em->persist($entity);
        $em->flush();
        // Controller acoplado a Doctrine
    }
}
```

**Con Repository Pattern**:
```php
class CreateProductController
{
    public function __invoke(Request $request, CreateProductUseCase $useCase)
    {
        $response = $useCase->execute($command);
        // Controller no conoce Doctrine
    }
}
```

**Ventajas**:
- Fácil cambiar de ORM (Doctrine → Eloquent)
- Tests con InMemoryRepository
- Queries centralizadas

### Value Object Pattern

**Sin Value Objects**:
```php
class Product
{
    private string $name;

    public function setName(string $name): void
    {
        // ¿Validación aquí? ¿En el controller? ¿En un validator?
        $this->name = $name;
    }
}

// Problema: Validación distribuida
$product->setName(''); // ¿Válido?
$product->setName('AB'); // ¿Válido?
```

**Con Value Objects**:
```php
final class ProductName
{
    public function __construct(string $value)
    {
        if (strlen($value) < 3) {
            throw new \InvalidArgumentException('...');
        }
        $this->value = $value;
    }
}

// Ventaja: Imposible crear nombre inválido
$name = new ProductName('AB'); // ❌ Exception
$name = new ProductName('Laptop'); // ✅ OK
```

**Ventajas**:
- Validación en un solo lugar
- Fail-fast (errores en construcción)
- Auto-documentación
- Type safety

### Command/Query Pattern (CQRS Light)

**Decisión**: Separar Commands (write) de Queries (read)

```php
// Command: Modifica estado
class CreateProductCommand
{
    // Solo datos para crear
}

// Query: Solo lee
class ListProductsQuery
{
    // Solo parámetros de búsqueda
}
```

**Ventajas**:
- Intención clara (leer vs escribir)
- Fácil implementar CQRS completo en futuro
- Optimizaciones separadas (write vs read DB)

## 4. Testing Strategy

### Pirámide de Testing

**Distribución recomendada**:
- 70% Unit Tests (rápidos, sin dependencias)
- 20% Integration Tests (con repositorios)
- 10% Functional Tests (E2E completos)

### Unit Tests

**Qué testear**:
- ✅ Value Objects (validaciones)
- ✅ Domain Models (cálculos)
- ✅ Domain Services (lógica compleja)

**Qué NO testear**:
- ❌ Getters/Setters simples
- ❌ Constructores sin lógica
- ❌ Configuración

**Ejemplo**:
```php
public function testProductCalculatesVatCorrectly(): void
{
    $product = new Product(
        ProductId::generate(),
        new ProductName('Test'),
        'Description',
        new Price(100.0),
        new VatRate(21)
    );

    $this->assertEquals(121.0, $product->priceWithVat()->value());
}
```

### Integration Tests

**Qué testear**:
- ✅ Use Cases con repositorios reales
- ✅ Queries complejas de Doctrine
- ✅ Transacciones

**Setup**:
```php
class CreateProductUseCaseTest extends KernelTestCase
{
    private CreateProductUseCase $useCase;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->useCase = self::getContainer()->get(CreateProductUseCase::class);
    }
}
```

### Functional Tests

**Qué testear**:
- ✅ Endpoints completos (HTTP)
- ✅ Autenticación
- ✅ Validaciones de input
- ✅ Formato de respuestas

**Ejemplo**:
```php
public function testCreateProductRequiresAuthentication(): void
{
    $client = static::createClient();
    $client->request('POST', '/api/products');

    $this->assertResponseStatusCodeSame(401);
}
```

## 5. Seguridad

### Autenticación Custom vs JWT

**Decisión**: Implementar autenticación custom con Bearer Token

**Para la prueba técnica**:
```php
class ApiTokenAuthenticator extends AbstractAuthenticator
{
    public function authenticate(Request $request): Passport
    {
        if ($token !== $this->adminToken) {
            throw new AuthenticationException('Invalid token');
        }
        // ...
    }
}
```

**Para producción recomendaría**:
- JWT (JSON Web Tokens) con lexik/jwt-authentication-bundle
- OAuth2 con league/oauth2-server-bundle
- API Keys con rate limiting

**Justificación de la decisión**:
- ✅ Simple para la prueba
- ✅ Demuestra comprensión del sistema de seguridad de Symfony
- ✅ Stateless (sin sesiones)
- ✅ Extensible a JWT fácilmente

### Validación en Capas

**Capa 1 - Controller**: Validación básica de formato
```php
if (!isset($data['name'])) {
    return new JsonResponse(['error' => '...'], 400);
}
```

**Capa 2 - Value Objects**: Validación de reglas de negocio
```php
if (strlen($value) < 3) {
    throw new \InvalidArgumentException('...');
}
```

**Capa 3 - Domain**: Validación de consistencia
```php
if ($this->priceWithoutVat->value() < 0) {
    throw new DomainException('...');
}
```

## 6. Performance

### Decisiones de Optimización

#### Paginación
**Implementación**:
```php
$queryBuilder->setFirstResult(($page - 1) * $limit);
$queryBuilder->setMaxResults($limit);
```

**Alternativas**:
- Cursor-based pagination (mejor para datasets grandes)
- Offset-based (implementado, más simple)

#### Índices de Base de Datos
```php
#[ORM\Index(name: 'idx_name', columns: ['name'])]
```

**Justificación**: Filtro por nombre es común, índice mejora performance

#### Cache (Futuro)
Para implementar cache:
```php
// En el repository
$cacheKey = sprintf('products.list.%s.%d.%d', $nameFilter, $page, $limit);
return $this->cache->get($cacheKey, function() {
    return $this->queryDatabase();
});
```

## 7. Posibles Evoluciones

La arquitectura actual permite las siguientes evoluciones sin modificar el núcleo:

### Evolución de Infraestructura

**Domain Events**
```php
class ProductCreated implements DomainEvent
{
    public function __construct(public readonly ProductId $productId) {}
}
```
- Desacoplamiento de operaciones secundarias
- Base para Event Sourcing
- Integración con message brokers

**Symfony Validator**
```php
#[Assert\NotBlank]
#[Assert\Length(min: 3, max: 255)]
private string $name;
```
- Validaciones declarativas
- Reutilización de validaciones
- Mensajes de error estandarizados

**Symfony Serializer**
```php
$this->serializer->serialize($product, 'json');
```
- Normalización automática de objetos
- Soporte para múltiples formatos (JSON, XML, CSV)
- Personalización de serialización

### Evolución de Arquitectura

**CQRS Completo**
- Separación física de modelos de lectura y escritura
- Optimización independiente de queries y commands
- Escalado horizontal específico por tipo de operación

**Event Sourcing**
- Auditoría completa e inmutable de cambios
- Posibilidad de reconstruir estado histórico
- Base para proyecciones y analytics

**Búsqueda Avanzada**
- Integración con Elasticsearch para búsquedas complejas
- Autocompletado y sugerencias
- Búsqueda full-text multiidioma

### Evolución de Funcionalidades

**API Platform**
- Generación automática de API REST
- Documentación OpenAPI automática
- GraphQL endpoint integrado

## 8. Análisis de Decisiones

### Aspectos Exitosos

**1. Value Objects como Estrategia de Validación**
- Centralización de reglas de negocio
- Fail-fast approach que previene estados inválidos
- Código autodocumentado y type-safe

**2. Repository Pattern para Abstracción de Persistencia**
- Facilita testing con implementaciones in-memory
- Permite cambio de tecnología de persistencia sin impacto en dominio
- Queries centralizadas y reutilizables

**3. Use Cases como Orquestadores**
- Separación clara entre lógica de aplicación y lógica de dominio
- Fácil comprensión del flujo de negocio
- Puntos de entrada bien definidos para la API

**4. Docker para Gestión de Entorno**
- Setup rápido y reproducible
- Consistencia entre entornos de desarrollo
- Aislamiento de dependencias

### Trade-offs Asumidos

**1. Complejidad Estructural**
- **Decisión**: Mayor número de archivos y capas
- **Beneficio**: Organización clara y mantenibilidad a largo plazo
- **Costo**: Navegación más compleja para desarrolladores nuevos

**2. Verbosidad del Código**
- **Decisión**: Código más explícito y verbose
- **Beneficio**: Intención clara y autodocumentación
- **Costo**: Más líneas de código para operaciones simples

**3. Curva de Aprendizaje**
- **Decisión**: Arquitectura avanzada (Hexagonal + DDD)
- **Beneficio**: Código escalable y testeable
- **Costo**: Requiere conocimiento de patrones arquitectónicos

**4. Inversión Inicial en Setup**
- **Decisión**: Configuración elaborada de Docker y estructura
- **Beneficio**: Amortizado en tiempo de desarrollo y debugging
- **Costo**: Tiempo inicial de configuración más alto

### 📚 Referencias

- [Hexagonal Architecture](https://alistair.cockburn.us/hexagonal-architecture/)
- [Domain-Driven Design](https://www.domainlanguage.com/ddd/)
- [Symfony Best Practices](https://symfony.com/doc/current/best_practices.html)
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)
- [Test-Driven Development](https://martinfowler.com/bliki/TestDrivenDevelopment.html)

---

**Proyecto**: E-Commerce API
**Framework**: Symfony 6.4 LTS
**Versión**: 1.0
**Fecha**: Noviembre 2024
