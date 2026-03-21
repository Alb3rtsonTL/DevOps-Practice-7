# Práctica 7 - Web App con Docker y MySQL 🐳

![Docker](https://img.shields.io/badge/Docker-ready-blue)
![MySQL](https://img.shields.io/badge/MySQL-connected-orange)
![PHP](https://img.shields.io/badge/PHP-Backend-purple)
![Status](https://img.shields.io/badge/Estado-Funcionando-brightgreen)

<img src="/src/assets/img/preview.png" alt="Preview del proyecto"><br>

---

## 📑 Descripción

Esta práctica consiste en crear una **aplicación web tipo "Hola Mundo"** que se conecte a una base de datos **MySQL**, utilizando **Dockerfile y Docker Compose**.

La aplicación permite:

- Mostrar una interfaz web
- Enviar datos mediante un formulario
- Guardar información en MySQL
- Mostrar un mensaje dinámico según el resultado (éxito o error)

---

## 🧱 Estructura del Proyecto

```
project/
│
├── src/ # Código fuente de la app
│ ├── index.php
│ ├── save.php
│ ├── db.php
│ ├── styles.css
│ └── scripts.js
│
├── mysql/
│ └── init.sql # Script de creación de BD
│
├── Dockerfile # Imagen del servidor web (PHP + Apache)
├── docker-compose.yml # Servicios (web + mysql)
└── README.md
```

---

## ⚙️ Tecnologías Utilizadas

- PHP (Backend)
- MySQL (Base de datos)
- HTML, CSS, JavaScript (Frontend)
- Docker
- Docker Compose

---

## 🐳 Configuración con Docker

### 🔹 Dockerfile

Se utiliza una imagen base de PHP con Apache y se instala la extensión mysqli:

```dockerfile
FROM php:8.2-apache

RUN docker-php-ext-install mysqli
RUN docker-php-ext-enable mysqli
```

### 🔹 docker-compose.yml

Define dos servicios:

```yml
services:
  web:
    build: ./src
    volumes:
      - ./src:/var/www/html
    ports:
      - "8080:80"
    depends_on:
      - db

  db:
    image: mysql:5.7
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: landing_app
    ports:
      - "3306:3306"
    volumes:
      - ./mysql/init.sql:/docker-entrypoint-initdb.d/init.sql
```

### 🗄 Base de Datos

Se crea automáticamente con:

```sql
CREATE DATABASE landing_app;

USE landing_app;

CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100),
    client_position VARCHAR(100),
    client_company VARCHAR(100),
    testimonial_text TEXT,
    rating INT
);
```

🔄 Flujo de la Aplicación

El usuario accede a: ```http://localhost:8080```

Completa el formulario

Se envía a save.php

PHP inserta los datos en MySQL usando:

```php
$stmt = $conn->prepare(...)

# Se redirige con estado:

?status=success

?status=error
```

Se muestra un mensaje dinámico en pantalla

💬 Sistema de Alertas

El sistema usa un badge dinámico:
``` php
$status = $_GET['status'] ?? null;
```
Mensajes:

💬 Por defecto → Tu opinión importa

✅ success → Opinión enviada correctamente

❌ error → Error al enviar

▶️ Ejecución del Proyecto
```bash
# 1. Clonar repositorio
git clone https://github.com/TU-USUARIO/TU-REPO.git
cd TU-REPO

# 2. Ejecutar Docker
docker-compose up --build

# 3. Abrir en navegador
http://localhost:8080

# Para verificar los datos en la BD:

docker exec -it <contenedor_db> mysql -u root -p
USE landing_app;
SELECT * FROM testimonials;
```

### 🎯 Requisitos de la práctica (Cumplidos)

✔️ a) Carpeta src con código fuente

✔️ b) Archivo docker-compose.yml

✔️ c) Servicio web (PHP + Apache)

✔️ d) Servicio MySQL

✔️ Conexión funcional entre app y BD

[![Portafolio](https://img.shields.io/badge/Alb3rtsonTL-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Alb3rtsonTL)