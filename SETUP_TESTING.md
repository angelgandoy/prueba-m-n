# Guía Rápida de Setup y Testing

Este documento proporciona instrucciones paso a paso para configurar el proyecto y ejecutar los tests sin problemas.

## 🚀 Instalación Completa (Primera vez)

### Opción 1: Script Automatizado (Recomendado)

**Windows:**
```cmd
setup.bat
```

**Linux/macOS:**
```bash
bash setup.sh
```

Este script automáticamente:
- ✅ Levanta los contenedores Docker
- ✅ Instala dependencias de Composer
- ✅ Ejecuta migraciones en base de datos principal
- ✅ Crea y configura base de datos de test
- ✅ Ejecuta migraciones en base de datos de test
- ✅ Limpia cache

### Opción 2: Instalación Manual

```bash
# 1. Levantar Docker
docker-compose up -d

# 2. Instalar dependencias
docker-compose exec php composer install

# 3. Ejecutar migraciones (desarrollo)
docker-compose exec php bin/console doctrine:migrations:migrate -n

# 4. Configurar entorno de testing
bash setup_test.sh      # Linux/macOS
setup_test.bat          # Windows
```

## 🧪 Ejecutar Tests

Una vez configurado el entorno, los tests funcionarán sin problemas:

```bash
docker-compose exec php bin/phpunit
```

**Resultado esperado:**
```
OK (25 tests, 55 assertions)
```

### Ejecutar tests específicos

```bash
# Solo tests unitarios
docker-compose exec php bin/phpunit --testsuite "Unit Tests"

# Solo tests funcionales
docker-compose exec php bin/phpunit --testsuite "Functional Tests"

# Con formato detallado
docker-compose exec php bin/phpunit --testdox
```

## 🔧 Solución de Problemas

### Problema: Tests fallan con error de base de datos

**Solución:** Ejecutar el script de configuración de test

```bash
# Windows
setup_test.bat

# Linux/macOS
bash setup_test.sh
```

O manualmente:
```bash
# Crear BD de test con permisos root
docker-compose exec mysql mysql -u root -proot_password -e "CREATE DATABASE IF NOT EXISTS ecommerce_db_test;"
docker-compose exec mysql mysql -u root -proot_password -e "GRANT ALL PRIVILEGES ON ecommerce_db_test.* TO 'ecommerce_user'@'%';"
docker-compose exec mysql mysql -u root -proot_password -e "FLUSH PRIVILEGES;"

# Ejecutar migraciones en test
docker-compose exec php bin/console doctrine:migrations:migrate --env=test -n
```

### Problema: "Database ecommerce_db_test does not exist"

**Causa:** El entorno de test no está configurado.

**Solución:** Ejecutar `setup_test.bat` o `setup_test.sh`

### Problema: Tests pasan pero algunos productos quedan en BD

**Esto es normal.** Los tests funcionales crean productos reales en la BD de test. Para limpiar:

```bash
# Recrear schema de test limpio
docker-compose exec php bin/console doctrine:schema:drop --force --env=test
docker-compose exec php bin/console doctrine:migrations:migrate --env=test -n
```

## 📋 Checklist de Verificación

Antes de entregar o compartir el proyecto, verifica:

- [ ] Docker containers están corriendo: `docker-compose ps`
- [ ] API responde: `curl http://localhost:8080/api/products`
- [ ] Tests pasan: `docker-compose exec php bin/phpunit`
- [ ] Documentación está actualizada
- [ ] .env.test existe y está configurado correctamente

## 🎯 Comandos Útiles

```bash
# Ver logs de PHP
docker-compose logs -f php

# Ver logs de MySQL
docker-compose logs -f mysql

# Acceder al contenedor PHP
docker-compose exec php bash

# Limpiar cache
docker-compose exec php bin/console cache:clear

# Ver estado de migraciones
docker-compose exec php bin/console doctrine:migrations:status

# Recrear todo desde cero
docker-compose down -v
docker-compose up -d
bash setup.sh  # o setup.bat en Windows
```

## 📊 Estructura de Bases de Datos

El proyecto utiliza **dos bases de datos separadas**:

| Base de Datos | Entorno | Puerto | Descripción |
|---------------|---------|--------|-------------|
| `ecommerce_db` | dev | 3307 | Base de datos de desarrollo |
| `ecommerce_db_test` | test | 3307 | Base de datos exclusiva para tests |

**Importante:**
- La BD de desarrollo se crea automáticamente con Docker
- La BD de test requiere configuración manual (script `setup_test.*`)
- Ambas usan el mismo usuario: `ecommerce_user` / `ecommerce_password`

## ✅ Verificación Final

Para asegurar que todo funciona correctamente:

```bash
# 1. Verificar que Docker está corriendo
docker-compose ps

# 2. Verificar API
curl http://localhost:8080/api/products

# 3. Verificar tests
docker-compose exec php bin/phpunit --testdox

# Deberías ver:
# ✔ 25 tests
# ✔ 55 assertions
# ✔ 0 errores
```

Si algún paso falla, revisa la sección de **Solución de Problemas** arriba.

---

**¡Listo para entregar!** 🎉
