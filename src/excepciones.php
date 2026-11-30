<?php
// ✅ Sistema de excepciones de la biblioteca
// Todas heredan de BibliotecaException para un manejo centralizado
// Excepción base de la app
class BibliotecaException extends Exception {}

// Para errores de validación: campo vacío, email mal formado, etc.
class ValidacionException extends BibliotecaException {}

// Cuando se busca un ID que no existe
class NoEncontradoException extends BibliotecaException {}

// Cuando se intenta prestar un libro ya prestado
class NoDisponibleException extends BibliotecaException {}

// Cuando un socio supera el límite de préstamos
class LimitePrestamosException extends BibliotecaException {}
