@echo off
REM Script de setup inicial para el proyecto E-Commerce API (Windows)
REM Este script automatiza el proceso de instalación y configuración

echo.
echo ========================================================
echo    E-Commerce API - Setup Script
echo    Prueba Tecnica Backend Symfony
echo ========================================================
echo.

echo Verificando dependencias...
docker --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: Docker no esta instalado.
    exit /b 1
)
echo OK: Docker esta instalado

docker-compose --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: Docker Compose no esta instalado.
    exit /b 1
)
echo OK: Docker Compose esta instalado

echo.
echo Iniciando contenedores Docker...
docker-compose up -d

echo.
echo Esperando a que los servicios esten listos...
timeout /t 10 /nobreak >nul

echo.
echo Instalando dependencias de Composer...
docker-compose exec -T php composer install --no-interaction

echo.
echo Creando base de datos...
docker-compose exec -T php bin/console doctrine:database:create --if-not-exists

echo.
echo Ejecutando migraciones...
docker-compose exec -T php bin/console doctrine:migrations:migrate --no-interaction

echo.
echo Limpiando cache...
docker-compose exec -T php bin/console cache:clear

echo.
echo ========================================================
echo               Setup Completado!
echo ========================================================
echo.
echo La API esta disponible en: http://localhost:8080
echo.
echo Comandos utiles:
echo   - Ver logs:           docker-compose logs -f php
echo   - Ejecutar tests:     docker-compose exec php bin/phpunit
echo   - Acceder al bash:    docker-compose exec php bash
echo   - Detener servicios:  docker-compose down
echo.
echo Endpoints disponibles:
echo   GET  /api/products       - Listar productos (publico)
echo   POST /api/products       - Crear producto (requiere: Bearer admintoken)
echo.
echo Para mas informacion, consulta el README.md
echo.
pause
