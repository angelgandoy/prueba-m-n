# Checklist de Verificación Pre-Entrega

Lista de verificación exhaustiva para asegurar la calidad y completitud de la implementación antes de la entrega final.

## ✅ Requisitos Funcionales

### Listado de Productos
- [ ] Endpoint GET /api/products funciona
- [ ] Filtro por nombre funciona correctamente
- [ ] Paginación implementada (page, limit)
- [ ] Resultados ordenados por fecha de creación
- [ ] Endpoint es público (sin autenticación)

### Creación de Producto
- [ ] Endpoint POST /api/products funciona
- [ ] Requiere autenticación (Bearer Token)
- [ ] Valida campos requeridos
- [ ] Calcula precio con IVA correctamente (4%, 10%, 21%)
- [ ] Almacena precio sin IVA y con IVA
- [ ] Retorna 201 Created en éxito
- [ ] Retorna 401 Unauthorized sin token
- [ ] Retorna 400 Bad Request con datos inválidos

## ✅ Arquitectura

### Estructura de Carpetas
- [ ] src/Product/Domain/ existe
- [ ] src/Product/Application/ existe
- [ ] src/Product/Infrastructure/ existe
- [ ] Separación clara entre capas
- [ ] Sin dependencias circulares

### Domain Layer
- [ ] Product (Aggregate) implementado
- [ ] ProductId (Value Object) implementado
- [ ] ProductName (Value Object) implementado
- [ ] Price (Value Object) implementado
- [ ] VatRate (Value Object) implementado
- [ ] ProductRepositoryInterface definida
- [ ] Sin dependencias de frameworks

### Application Layer
- [ ] CreateProductUseCase implementado
- [ ] ListProductsUseCase implementado
- [ ] CreateProductCommand definido
- [ ] ListProductsQuery definido
- [ ] DTOs de respuesta implementados

### Infrastructure Layer
- [ ] Controllers REST implementados
- [ ] DoctrineProductRepository implementado
- [ ] ProductEntity con mappings Doctrine
- [ ] ApiTokenAuthenticator implementado
- [ ] Configuración de seguridad correcta

## ✅ Testing

### Unit Tests
- [ ] Tests de Value Objects ejecutan sin errores
- [ ] Tests de Product ejecutan sin errores
- [ ] Coverage > 70% en Domain
- [ ] Tests rápidos (< 1 segundo total)

### Integration Tests
- [ ] Tests de Use Cases existen (opcional)
- [ ] Tests con base de datos test

### Functional Tests
- [ ] Tests E2E de endpoints existen
- [ ] Test de autenticación funciona
- [ ] Test de validación funciona

### Ejecución
- [ ] `bin/phpunit` ejecuta sin errores
- [ ] Todos los tests pasan (verde)
- [ ] No hay warnings o deprecations críticos

## ✅ Base de Datos

### Migrations
- [ ] Migration inicial creada
- [ ] Migration ejecuta sin errores
- [ ] Tabla `products` se crea correctamente
- [ ] Índice en nombre creado

### Modelo
- [ ] UUID como Primary Key
- [ ] Campos DECIMAL para precios
- [ ] Campo created_at tipo datetime_immutable
- [ ] Restricciones de NOT NULL apropiadas

## ✅ Seguridad

### Autenticación
- [ ] Bearer Token implementado
- [ ] Header Authorization validado
- [ ] Token "admintoken" funciona
- [ ] Token inválido rechazado (401)

### Autorización
- [ ] GET /api/products es público
- [ ] POST /api/products requiere ROLE_ADMIN
- [ ] Access control configurado en security.yaml

### Validación
- [ ] Validación en Value Objects
- [ ] Validación en Controllers
- [ ] Mensajes de error claros

## ✅ Documentación

### README.md
- [ ] Descripción del proyecto
- [ ] Instrucciones de instalación
- [ ] Instrucciones de uso
- [ ] Documentación de API endpoints
- [ ] Ejemplos de requests
- [ ] Comandos útiles

### ARCHITECTURE.md
- [ ] Explicación de arquitectura hexagonal
- [ ] Diagrama de capas
- [ ] Justificación de decisiones
- [ ] Patrones de diseño utilizados

### Código
- [ ] Docblocks en clases importantes
- [ ] Comentarios explicativos donde necesario
- [ ] Nombres de variables descriptivos
- [ ] Código limpio y formateado

## ✅ Docker

### Configuración
- [ ] docker-compose.yml existe
- [ ] Dockerfile para PHP existe
- [ ] nginx configurado correctamente
- [ ] Variables de entorno en .env

### Funcionamiento
- [ ] `docker-compose up -d` funciona
- [ ] Servicios levantan correctamente
- [ ] API responde en localhost:8080
- [ ] Base de datos accesible

## ✅ Git y Entrega

### Repositorio
- [ ] .gitignore configurado
- [ ] Vendor/ ignorado
- [ ] var/ ignorado
- [ ] .env.local ignorado

### Commits
- [ ] Commits descriptivos
- [ ] Historia limpia
- [ ] Sin archivos innecesarios

### README
- [ ] Incluye enlace al repositorio
- [ ] Instrucciones claras de setup
- [ ] Contacto incluido

## 📋 Verificación Final del Sistema

### Proceso de Instalación Completa
Ejecutar desde un entorno limpio para validar reproducibilidad:

```bash
# 1. Clonar repositorio
git clone <repository-url>
cd prueba_tecnica_ecommerce

# 2. Verificar funcionamiento del setup
docker-compose up -d
docker-compose exec php composer install
docker-compose exec php bin/console doctrine:database:create
docker-compose exec php bin/console doctrine:migrations:migrate -n

# 3. Verificar respuesta de la API
curl http://localhost:8080/api/products

# 4. Verificar suite de tests
docker-compose exec php bin/phpunit
```

**Criterios de Éxito**:
- [ ] Setup ejecuta sin errores
- [ ] API responde con JSON válido
- [ ] Todos los tests ejecutan exitosamente (verde)

### Validación de Endpoints con Ejemplos

#### Escenario 1: Consulta sin productos
```bash
curl http://localhost:8080/api/products
```
**Resultado esperado**: HTTP 200 OK con array vacío `{"products":[],"pagination":{...}}`

#### Escenario 2: Creación sin autenticación
```bash
curl -X POST http://localhost:8080/api/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","price_without_vat":100,"vat_rate":21}'
```
**Resultado esperado**: HTTP 401 Unauthorized

#### Escenario 3: Creación con autenticación válida
```bash
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -d '{"name":"Laptop Test","description":"Test","price_without_vat":100,"vat_rate":21}'
```
**Resultado esperado**: HTTP 201 Created con producto y IVA calculado (121.00)

#### Escenario 4: Listado con datos
```bash
curl http://localhost:8080/api/products
```
**Resultado esperado**: HTTP 200 OK con array conteniendo 1 producto

#### Escenario 5: Filtrado por nombre
```bash
curl "http://localhost:8080/api/products?name=laptop"
```
**Resultado esperado**: HTTP 200 OK con productos filtrados (case-insensitive)

#### Escenario 6: Paginación
```bash
curl "http://localhost:8080/api/products?page=1&limit=5"
```
**Resultado esperado**: HTTP 200 OK con máximo 5 resultados

#### Escenario 7: Validación de tasa de IVA
```bash
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","price_without_vat":100,"vat_rate":15}'
```
**Resultado esperado**: HTTP 400 Bad Request (tasa inválida)

**Resumen de Validación**:
- [ ] Escenario 1: ✅ Pasa
- [ ] Escenario 2: ✅ Pasa
- [ ] Escenario 3: ✅ Pasa
- [ ] Escenario 4: ✅ Pasa
- [ ] Escenario 5: ✅ Pasa
- [ ] Escenario 6: ✅ Pasa
- [ ] Escenario 7: ✅ Pasa

## ✅ Code Quality

### SOLID Principles
- [ ] Single Responsibility aplicado
- [ ] Open/Closed respetado
- [ ] Liskov Substitution cumplido
- [ ] Interface Segregation implementado
- [ ] Dependency Inversion aplicado

### Clean Code
- [ ] Funciones pequeñas (< 20 líneas ideal)
- [ ] Nombres descriptivos
- [ ] No código duplicado
- [ ] Sin código comentado
- [ ] Sin dead code

### PSR Standards
- [ ] PSR-12 (coding style) seguido
- [ ] PSR-4 (autoloading) implementado
- [ ] Namespaces correctos

## 🎯 Puntos Extras Implementados

- [ ] Scripts de setup automatizados (setup.sh, setup.bat)
- [ ] Scripts para cargar datos de prueba
- [ ] Documentación de arquitectura detallada
- [ ] Documentación de decisiones técnicas
- [ ] Ejemplos de API con cURL
- [ ] Tests funcionales E2E
- [ ] Value Objects con validación robusta
- [ ] Cálculo de IVA en Domain (DDD)

## 📋 Pasos Previos a la Entrega

### Lista de Verificación Final
1. [ ] Revisar README.md completo y verificar coherencia
2. [ ] Validar que todos los enlaces de documentación funcionan
3. [ ] Ejecutar setup desde entorno limpio
4. [ ] Ejecutar suite completa de tests
5. [ ] Probar endpoints manualmente según escenarios
6. [ ] Buscar y resolver TODOs pendientes en código
7. [ ] Verificar que .env no contiene secretos reales de producción
8. [ ] Confirmar accesibilidad del repositorio
9. [ ] Validar información de contacto en documentación
10. [ ] Commit final y push de cambios

### Template de Comunicación de Entrega
```
Asunto: Entrega de Solución Técnica Backend - E-Commerce API

Estimado equipo:

Adjunto el enlace al repositorio con la implementación solicitada:

🔗 Repositorio: [URL]

Características Implementadas:
- ✅ Arquitectura Hexagonal con DDD
- ✅ API REST con Symfony 6.4 LTS
- ✅ Suite de tests (Unit, Integration, Functional)
- ✅ Entorno containerizado con Docker
- ✅ Documentación técnica completa

Instrucciones de Instalación:
1. docker-compose up -d
2. docker-compose exec php composer install
3. docker-compose exec php bin/console doctrine:database:create
4. docker-compose exec php bin/console doctrine:migrations:migrate -n

Acceso a la API: http://localhost:8080

Para información técnica detallada, consultar:
- README.md: Guía de instalación y uso
- ARCHITECTURE.md: Diseño arquitectónico
- DECISIONS.md: Justificaciones técnicas

Saludos cordiales,
[Nombre]
```

---

## ✅ Estado de la Implementación

Si todos los checks anteriores están completados, la solución está lista para entrega profesional.
