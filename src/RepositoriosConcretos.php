<?php

    class RepositorioLibros extends RepositorioJson {

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Libro::fromArray($datos);
        }
        // Mejora 1: Devuelve los libros cuyo titulo o autor contienen el texto.
        public function buscarPorTexto(string $texto): array {
            $texto = trim($texto);
            if ($texto === '') {
                return $this->todos();
            }
            $resultado = [];
            foreach ($this->todos() as $libro) {
                // mb_stripos no distingue mayúsculas y minúsculas
                if (mb_stripos($libro->getTitulo(), $texto) !== false
                    || mb_strripos($libro->getAutor(), $texto) !== false) {
                        $resultado[] = $libro;
                    }
            }
            return $resultado;
        }
    }

    class RepositorioPrestamos extends RepositorioJson {

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Prestamo::fromArray($datos);
        }
    }

    class RepositorioSocios extends RepositorioJson {

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Socio::fromArray($datos);
        }
    }
?>