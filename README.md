# 🧩 Práctica 1 – Integración de Conexión, Manipulación de Datos y Testing en Back-End

## 📘 Descripción General

Este proyecto corresponde a la **Práctica Individual de Integración Back-End**, cuyo propósito es aplicar los conocimientos revisados en los temas:

- “Conexión y Manipulación de Datos en un SGBD desde el Back-End”  
- “Fundamentos de Testing Aplicados en la Lógica del Back-End”

El objetivo principal es **diseñar, implementar y validar un módulo backend completo utilizando Laravel y PostgreSQL**, aplicando buenas prácticas de desarrollo, validación de datos y pruebas automatizadas.

---

## 🎯 Objetivo de la Actividad

Demostrar la capacidad de:
- Diseñar la estructura de una base de datos relacional.  
- Implementar la lógica de negocio usando **Laravel**.  
- Validar el correcto funcionamiento mediante **pruebas unitarias e integradas**.  
- Aplicar buenas prácticas de programación, validación y manejo de errores.

---

## 🧠 Requisitos Técnicos

### 🔹 Estructura de Base de Datos
- Creación de  **dos tablas relacionadas** ( `categorías` y `productos`).
- Generación de **migraciones** con tipos de datos, llaves primarias y foráneas.
- Implementación de **relaciones Eloquent** (`hasMany`, `belongsTo`, etc.).

### 🔹 Lógica de Aplicación
- Creación de **modelos** con sus relaciones respectivas.  
- Desarrollo de **controladores** con operaciones CRUD completas (`Create`, `Read`, `Update`, `Delete`).  
- Inclusión de **validaciones de entrada** y **manejo de errores**.  

### 🔹 Testing
- Implementación de al menos **una prueba unitaria** y **una prueba de integración** usando **PHPUnit** o **Pest**.  
- Pruebas que verifiquen:
  - Creación de registros.
  - Validación de datos.
  - Respuestas de los endpoints.
- Configuración de entorno de pruebas (`.env.testing`) con base de datos **SQLite en memoria** o **PostgreSQL de prueba**.  

---

## ⚙️ Instalación y Configuración

1. Clonar el repositorio o descomprimir el archivo del proyecto:
   ```bash
   git clone <url_del_repositorio>
   ```
   o copiar los archivos localmente.

2. Instalar las dependencias de Laravel:
   ```bash
   composer install
   ```

3. Crear el archivo de entorno:
   ```bash
   cp .env.example .env
   ```

4. Configurar las variables de conexión a **PostgreSQL** en el archivo `.env`:
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=nombre_bd
   DB_USERNAME=usuario
   DB_PASSWORD=contraseña
   ```

5. Generar la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```

6. Ejecutar las migraciones:
   ```bash
   php artisan migrate
   ```

---

## 🧪 Ejecución de Pruebas

1. Configurar el entorno de pruebas:
   ```bash
   cp .env .env.testing
   ```
   Ajustar el `.env.testing` para usar una base de datos SQLite en memoria:
   ```
   DB_CONNECTION=sqlite
   DB_DATABASE=:memory:
   ```

2. Ejecutar las pruebas con PHPUnit o Pest:
   ```bash
   php artisan test
   ```
   o
   ```bash
   ./vendor/bin/pest
   ```

3. Verificar los resultados en consola (deben aparecer todas las pruebas exitosas ✅).

---

## 🧱 Estructura del Proyecto

```
practica_1/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   └── ...
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── tests/
│   ├── Unit/
│   └── Feature/
├── .env
├── .env.testing
└── README.md
```

---


## 👨‍💻 Autor
**[Guillermo Andres Luzardo Alcivar]**  
Estudiante de [Aplicaiones Web 2]  
Universidad Laica Eloy Alfaro de Manabi 
