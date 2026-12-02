# Infraestructura-LandingPage

Servicio web (Landing Page) desplegado mediante contenedores Docker en AWS EC2 con arquitectura LAMP (Apache/PHP y MariaDB).

## Estructura del Proyecto

* docker-compose.yml: Orquestacion de los servicios web (Apache + PHP) y db (MariaDB), puertos, red interna y volumen persistente.
* .env.example: Plantilla con las variables de entorno requeridas para ejecutar los contenedores.
* .gitignore: Exclusion de credenciales reales (.env), respaldos de base de datos (*.sql) y archivos temporales.
* Codigo fuente de la aplicacion web (/var/www/html).

## Requisitos Previos

* Docker y Docker Compose instalados.
* Archivo .env configurado a partir de .env.example.

## Guia de Despliegue

1. Clonar el repositorio:
   git clone [https://github.com/5varos/Infraestructura-LandingPage.git](https://github.com/5varos/Infraestructura-LandingPage.git)
   cd Infraestructura-LandingPage

2. Configurar las variables de entorno:
   cp .env.example .env
   nano .env

3. Crear la red interna y el volumen de persistencia:
   sudo docker network create red_lamp
   sudo docker volume create db_data

4. Levantar los servicios en segundo plano:
   sudo docker compose up -d
   sudo docker compose ps

## Respaldo y Restauracion de Base de Datos

* Generar respaldo (Backup):
  sudo docker exec base_datos mariadb-dump -u root -p"$MARIADB_ROOT_PASSWORD" mi_base_datos > respaldo_mi_base_datos_$(date +%F).sql

* Restaurar respaldo (Restore):
  cat respaldo_mi_base_datos_YYYY-MM-DD.sql | sudo docker exec -i base_datos mariadb -u root -p"$MARIADB_ROOT_PASSWORD" mi_base_datos
