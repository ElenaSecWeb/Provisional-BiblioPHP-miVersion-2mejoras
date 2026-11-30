# BiblioPHP
App de Gestión de Bibliotecas con PHP

Una aplicación sencilla para gestionar libros, socios y préstamos usando solo PHP y archivos JSON. Ideal para aprender programación orientada a objetos y estructura limpia.

## ✅ Funcionalidades
- Gestionar libros: agregar, editar, eliminar y buscar por título o autor.
- Gestionar socios: con validación de nombre y email.
- Controlar préstamos: con límite de 3 libros por socio.
- Búsqueda sin mayúsculas: encuentra libros aunque no aciertes con las tildes o letras.

## 🚀 Cómo usarlo
1. Asegúrate de tener PHP 8.1 o superior.
2. En la carpeta del proyecto, ejecuta:
   ```bash
   php -S localhost:8000
   ```

## 📁 Estructura
.
├── public/         → Páginas web (index.php, socios.php, etc.)
├── src/            → Clases PHP (Libro.php, Socio.php, etc.)
├── vistas/         → Plantillas (cabecera.php, pie.php)
├── data/           → Archivos JSON (se crean al iniciar)
├── bootstrap.php   → Arranca la app
├── .gitignore      → Archivos que no se suben
└── README.md       → Este archivo

## 🛠️ Tecnologías
- PHP 8.1+
- POO (clases, interfaces, excepciones)
- JSON como base de datos
- HTML + CSS básico

## 📝 Notas
- No subas prueba.php ni los archivos de data/ a GitHub.
- Si hay un error, la app muestra un mensaje limpio, sin detalles técnicos.