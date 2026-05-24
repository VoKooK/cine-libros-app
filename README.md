# CineLibros App 🎬 📚

Un catálogo y organizador personal moderno para tus películas, series y libros favoritos. Desarrollado con **Symfony**, **Doctrine ORM**, **MySQL** y estilizado con **Tailwind CSS** mediante **Webpack Encore**.

El proyecto se integra con las siguientes APIs públicas (sin necesidad de claves):
- **TVmaze API** para metadatos, descripciones y portadas de series y películas.
- **Google Books API** para metadatos, descripciones y portadas de libros.

---

## 🚀 Características Principales

- **Buscador Unificado**: Busca películas y libros de forma simultánea o filtrando por tipo de contenido.
- **Biblioteca Personal**: Añade elementos a tu estante con diferentes estados: *Por ver/leer (To Watch/Read)*, *En progreso (In Progress)* o *Completado (Completed)*.
- **Calificaciones y Notas**: Califica tus películas y libros con estrellas (escala 1-5) y escribe notas/reseñas personales sobre cada uno.
- **Diseño Premium**: Interfaz responsive con tema oscuro, estética *glassmorphic* y micro-animaciones modernas.
- **Estadísticas Rápidas**: Visualiza en tu dashboard el total de elementos guardados, cuántos están en progreso y cuántos has completado.

---

## 🛠️ Tecnologías Utilizadas

- **Backend**: Symfony 6.x / 7.x & PHP 8.2+
- **Base de datos**: MySQL / MariaDB (con Doctrine ORM)
- **Frontend**: Twig, Webpack Encore, Tailwind CSS 4
- **APIs externas**: TVmaze API, Google Books API

---

## ⚙️ Instalación y Configuración

Sigue estos pasos para ejecutar el proyecto en tu entorno local:

### 1. Clonar el repositorio
```bash
git clone https://github.com/VoKooK/cine-libros-app.git
cd cine-libros-app
```

### 2. Instalar dependencias de PHP y Node.js
```bash
composer install
npm install
```

### 3. Configurar las variables de entorno
Crea un archivo `.env.local` en la raíz del proyecto para definir tu conexión a la base de datos (por ejemplo, con XAMPP):
```ini
DATABASE_URL="mysql://root:@127.0.0.1:3306/cine_libros?serverVersion=8.0.32&charset=utf8mb4"
```

### 4. Crear la Base de Datos y las Tablas
Asegúrate de que tu servicio MySQL (en XAMPP u otro servidor) esté activo y ejecuta:
```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:update --force
```

### 5. Compilar los recursos del Frontend (Tailwind CSS)
Para compilar los recursos de CSS/JS una vez o dejarlos en modo escucha:
```bash
# Compilar para desarrollo y escuchar cambios
npm run watch

# Compilar para producción
npm run build
```

### 6. Iniciar el Servidor de Desarrollo
Puedes usar el servidor local de Symfony:
```bash
symfony server:start
```
O el servidor interno de PHP:
```bash
php -S 127.0.0.1:8000 -t public
```

---

## 📸 Capturas de Pantalla (Diseño)
El diseño está inspirado en una estética moderna con efectos traslúcidos (*glassmorphism*), tarjetas minimalistas e interactividad suave.

---

## 📄 Licencia
Este proyecto es de código abierto. Siéntete libre de clonarlo y mejorarlo.
