<?php
// ✅ Archivo de arranque: carga todas las clases, crea los repositorios
// y define funciones globales como e() y manejo de errores
// Carga de clases — el orden importa: primero las que otras necesitan
require_once __DIR__ . '/src/excepciones.php';
require_once __DIR__ . '/src/Entidad.php';
require_once __DIR__ . '/src/Libro.php';
require_once __DIR__ . '/src/Socio.php';
require_once __DIR__ . '/src/Prestamo.php';
require_once __DIR__ . '/src/Repositorio.php';
require_once __DIR__ . '/src/RepositorioJson.php';
require_once __DIR__ . '/src/RepositoriosConcretos.php';
require_once __DIR__ . '/src/Biblioteca.php';

// Aseguramos que la carpeta /data exista
$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir)) {
 mkdir($dataDir, 0755, true);
}

// Objetos compartidos por todas las páginas
$repoLibros = new RepositorioLibros($dataDir . '/libros.json');
$repoSocios = new RepositorioSocios($dataDir . '/socios.json');
$repoPrestamos = new RepositorioPrestamos($dataDir . '/prestamos.json');
$biblioteca = new Biblioteca($repoLibros, $repoSocios, $repoPrestamos);

// Escapa texto antes de mostrarlo en HTML (evita inyección de código)
function e(string $texto): string
{
 return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// Último recurso: si hay un error no capturado, mostramos un mensaje limpio
set_exception_handler(function (Throwable $e) {
 http_response_code(500);
 echo "<p class='error'>Error de la aplicación: " . e($e->getMessage()) . "</p>";
});
