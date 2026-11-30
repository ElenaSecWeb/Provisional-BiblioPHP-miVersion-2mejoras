<?php
// ✅ Mejora 2: El límite de 3 préstamos por socio se aplica aquí
//              gracias al método $biblioteca->prestar(), que ya lo comprueba
require_once __DIR__ . '/../bootstrap.php';

$tituloPagina = "Préstamos";
$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($_POST['accion'] === 'prestar') {
            $prestamo = $biblioteca->prestar((int) $_POST['libroId'], (int) $_POST['socioId']);
            $mensaje = "Préstamo registrado con id {$prestamo->getId()}.";
        } elseif ($_POST['accion'] === 'devolver') {
            $biblioteca->devolver((int) $_POST['id']);
            $mensaje = "Devolución registrada";
        }
    } catch (BibliotecaException $e) {
        $error = $e->getMessage();
    }
}

// ✅ Corregido: nombre bien escrito
$librosDisponibles = array_filter($repoLibros->todos(), fn(Libro $l) => $l->estaDisponible());
$socios = $repoSocios->todos();
$activos = $biblioteca->prestamosActivos();

require __DIR__ . '/../vistas/cabecera.php';
?>
<h2>Nuevo préstamo</h2>
<form method="post" class="alta">
    <input type="hidden" name="accion" value="prestar">
    <select name="libroId" required>
        <option value="">-- Elige libro --</option>
        <?php foreach ($librosDisponibles as $libro): ?>
            <option value="<?= $libro->getId() ?>"><?= e($libro->getTitulo()) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="socioId" required>
        <option value="">-- Elige socio --</option>
        <?php foreach ($socios as $socio): ?>
            <option value="<?= $socio->getId() ?>"><?= e($socio->getNombre()) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Prestar</button>
</form>

<h2>Préstamos activos (<?= count($activos) ?>)</h2>

<?php if (count($activos) === 0): ?>
    <p><em>No hay préstamos activos en este momento.</em></p>
<?php else: ?>
    <table>
        <tr>
            <th>Id</th>
            <th>Libro</th>
            <th>Socio</th>
            <th>Fecha</th>
            <th></th>
        </tr>
        <?php foreach ($activos as $prestamo): ?>
            <tr>
                <td><?= $prestamo->getId() ?></td>
                <td><?= e($repoLibros->buscar($prestamo->getLibroId())->getTitulo()) ?></td>
                <td><?= e($repoSocios->buscar($prestamo->getSocioId())->getNombre()) ?></td>
                <td><?= e($prestamo->getFechaPrestamo()) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="accion" value="devolver">
                        <input type="hidden" name="id" value="<?= $prestamo->getId() ?>">
                        <button type="submit">Devolver</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../vistas/pie.php'; ?>
