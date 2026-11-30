<?php
// ✅ Mejora 2: Límite de 3 préstamos por socio
// Implementado con constante MAX_PRESTAMOS y verificación en prestar()
class Biblioteca
{
    public const MAX_PRESTAMOS = 3;

    private Repositorio $libros;
    private Repositorio $socios;
    private Repositorio $prestamos;

    public function __construct(Repositorio $libros, Repositorio $socios, Repositorio $prestamos)
    {
        $this->libros = $libros;
        $this->socios = $socios;
        $this->prestamos = $prestamos;
    }

    // ✅ Cuenta los préstamos activos de un socio
public function contarPrestamosActivos(int $socioId): int
    {
        return count(array_filter($this->prestamos->todos(), fn($p) => $p->getSocioId() === $socioId && $p->estaActivo()));
    }

    // ✅ Intenta prestar un libro, pero lanza error si el socio ya tiene 3
public function prestar(int $libroId, int $socioId): Prestamo
    {
        $libro = $this->libros->buscar($libroId);
        $socio = $this->socios->buscar($socioId);

        if ($this->contarPrestamosActivos($socioId) >= self::MAX_PRESTAMOS) {
            throw new LimitePrestamosException("{$socio->getNombre()} ya tiene " . self::MAX_PRESTAMOS . " préstamos activos.");
        }

        $libro->marcarPrestado();
        $this->libros->guardar($libro);

        $prestamo = new Prestamo($libroId, $socioId);
        $this->prestamos->guardar($prestamo);

        return $prestamo;
    }

    // ✅ Registra la devolución y marca el libro como disponible
public function devolver(int $prestamoId): void
    {
        $prestamo = $this->prestamos->buscar($prestamoId);
        $prestamo->registrarDevolucion();
        $this->prestamos->guardar($prestamo);

        $libro = $this->libros->buscar($prestamo->getLibroId());
        $libro->marcarDevuelto();
        $this->libros->guardar($libro);
    }

    // ✅ Devuelve todos los préstamos que aún no se han devuelto
public function prestamosActivos(): array
    {
        return array_values(array_filter($this->prestamos->todos(), fn($p) => $p->estaActivo()));
    }

    // ✅ Devuelve solo los préstamos activos de un socio
public function prestamosActivosDe(int $socioId): array
    {
        return array_filter($this->prestamosActivos(), fn($p) => $p->getSocioId() === $socioId);
    }

    // ✅ No se puede borrar un socio si tiene préstamos pendientes
public function eliminarSocio(int $socioId): void
    {
        foreach ($this->prestamosActivos() as $prestamo) {
            if ($prestamo->getSocioId() === $socioId) {
                throw new BibliotecaException("No se puede eliminar un socio con préstamos activos.");
            }
        }
        $this->socios->eliminar($socioId);
    }
}
