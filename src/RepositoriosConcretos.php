<?php
// ✅ Repositorios concretos que usan JSON
// Cada uno sabe cómo crear su tipo de entidad (Libro, Prestamo, Socio)
// Y RepositorioLibros incluye la búsqueda por título o autor (Mejora 1)
class RepositorioLibros extends RepositorioJson
{
 #[Override]
protected function crearEntidad(array $datos): Entidad
 {
 return Libro::fromArray($datos);
 }

 // ✅ Mejora 1: Busca libros por título o autor (insensible a mayúsculas)
public function buscarPorTexto(string $texto): array
 {
 $texto = trim($texto);
 if ($texto === '') {
 return $this->todos();
 }

 $resultado = [];
 foreach ($this->todos() as $libro) {
 if (mb_stripos($libro->getTitulo(), $texto) !== false ||
 mb_stripos($libro->getAutor(), $texto) !== false) {
 $resultado[] = $libro;
 }
 }
 return $resultado;
 }
}

class RepositorioPrestamos extends RepositorioJson
{
 #[Override]
protected function crearEntidad(array $datos): Entidad
 {
 return Prestamo::fromArray($datos);
 }
}

class RepositorioSocios extends RepositorioJson
{
 #[Override]
protected function crearEntidad(array $datos): Entidad
 {
 return Socio::fromArray($datos);
 }
}
