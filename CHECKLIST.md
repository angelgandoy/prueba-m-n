# Checklist de Verificación - Pre-Entrega

Esta checklist te ayuda a verificar que todo está correcto antes de entregar la prueba técnica.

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

## ✅ Verificación Final

### Instalación Limpia
```bash
# Clonar repo
git clone <your-repo>
cd prueba_tecnica_ecommerce

# Verificar que setup funciona
docker-compose up -d
docker-compose exec php composer install
docker-compose exec php bin/console doctrine:database:create
docker-compose exec php bin/console doctrine:migrations:migrate -n

# Verificar que API responde
curl http://localhost:8080/api/products

# Verificar tests
docker-compose exec php bin/phpunit
```

- [ ] Setup completo sin errores
- [ ] API responde correctamente
- [ ] Tests pasan todos

### Tests Manuales de API

#### Test 1: Listar productos vacío
```bash
curl http://localhost:8080/api/products
```
**Esperado**: 200 OK, array vacío

#### Test 2: Crear producto sin auth
```bash
curl -X POST http://localhost:8080/api/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","price_without_vat":100,"vat_rate":21}'
```
**Esperado**: 401 Unauthorized

#### Test 3: Crear producto con auth
```bash
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -d '{"name":"Laptop Test","description":"Test","price_without_vat":100,"vat_rate":21}'
```
**Esperado**: 201 Created, producto con IVA calculado (121.00)

#### Test 4: Listar productos
```bash
curl http://localhost:8080/api/products
```
**Esperado**: 200 OK, array con 1 producto

#### Test 5: Filtrar por nombre
```bash
curl "http://localhost:8080/api/products?name=laptop"
```
**Esperado**: 200 OK, productos filtrados

#### Test 6: Paginación
```bash
curl "http://localhost:8080/api/products?page=1&limit=5"
```
**Esperado**: 200 OK, máximo 5 resultados

#### Test 7: VAT inválido
```bash
curl -X POST http://localhost:8080/api/products \
  -H "Authorization: Bearer admintoken" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","price_without_vat":100,"vat_rate":15}'
```
**Esperado**: 400 Bad Request

- [ ] Test 1 pasa
- [ ] Test 2 pasa
- [ ] Test 3 pasa
- [ ] Test 4 pasa
- [ ] Test 5 pasa
- [ ] Test 6 pasa
- [ ] Test 7 pasa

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

## 📋 Antes de Entregar

### Checklist Final
1. [ ] Leer README.md de principio a fin
2. [ ] Verificar que todos los enlaces funcionan
3. [ ] Ejecutar setup desde cero
4. [ ] Ejecutar todos los tests
5. [ ] Probar endpoints manualmente
6. [ ] Revisar que no hay TODOs pendientes
7. [ ] Verificar que .env no tiene secretos reales
8. [ ] Asegurar que el repositorio es público/accesible
9. [ ] Añadir tu contacto al README
10. [ ] Hacer commit final y push

### Email de Entrega
```
Asunto: Entrega Prueba Técnica Backend Symfony - [Tu Nombre]

Estimado equipo,

Adjunto el enlace a mi repositorio con la solución de la prueba técnica:

🔗 Repositorio: [URL]

Resumen:
- ✅ Arquitectura Hexagonal implementada
- ✅ API REST con Symfony 6.4
- ✅ Tests (Unit, Integration, Functional)
- ✅ Docker para desarrollo
- ✅ Documentación completa

Para ejecutar el proyecto:
1. docker-compose up -d
2. docker-compose exec php composer install
3. docker-compose exec php bin/console doctrine:database:create
4. docker-compose exec php bin/console doctrine:migrations:migrate -n

La API estará disponible en: http://localhost:8080

Para más detalles, ver README.md

Saludos,
[Tu Nombre]
```

---

## 🎉 ¡Listo para Entregar!

Si has completado todos los checks, tu prueba técnica está lista para ser entregada.

**¡Mucha suerte!** 🚀
