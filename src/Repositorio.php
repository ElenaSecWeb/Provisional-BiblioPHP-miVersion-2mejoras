<?php
// ✅ Interfaz base para todos los repositorios
// Define las operaciones comunes: buscar, guardar, eliminar, listar
// Así cualquier repositorio (libros, socios, préstamos) sigue el mismo contrato
interface Repositorio
{
 public function todos(): array;

 public function buscar(int $id): Entidad;

 public function guardar(Entidad $entidad): void;

 public function eliminar(int $id): void;
}
