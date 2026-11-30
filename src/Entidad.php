<?php
// ✅ Clase base para Libro, Socio y Prestamo
// Asegura que todos tengan ID y obliga a definir toArray()
// No se puede instanciar directamente — es abstracta
abstract class Entidad
{
    protected ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    abstract public function toArray(): array;
}
