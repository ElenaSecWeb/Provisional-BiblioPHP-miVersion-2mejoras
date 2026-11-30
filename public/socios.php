<?php
// ✅ Mejora 2: Columna añadida para mostrar préstamos activos / 3
// La lógica está en Biblioteca::prestamosActivosDe() y MAX_PRESTAMOS
require_once __DIR__ . '/../bootstrap.php';

$tituloPagina = 'Socios';
$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 try {
 if ($_POST['accion'] === 'alta') {
 $socio = new Socio($_POST['nombre'] ?? '', $_POST['email'] ?? '');
 $repoSocios->guardar($socio);
 $mensaje = "Socio '{$socio->getNombre()}' guardado con id {$socio->getId()}";
 } elseif ($_POST['accion'] === 'eliminar') {
 $biblioteca->eliminarSocio((int) $_POST['id']);
 $mensaje = 'Socio eliminado';
 }
 } catch (BibliotecaException $e) {
 $error = $e->getMessage();
 }
}

$socios = $repoSocios->todos();

require __DIR__ . '/../vistas/cabecera.php';
?>
<h2>Nuevo Socio</h2>
<form method="post" class="alta">
 <input type="hidden" name="accion" value="alta">
 <input type="text" name="nombre" placeholder="Nombre" required>
 <input type="text" name="email" placeholder="Email" required>
 <button type="submit">Guardar</button>
</form>

<h2>Socios (<?= count($socios) ?>)</h2>

<?php if (count($socios) === 0): ?>
 <p><em>No hay socios registrados aún.</em></p>
<?php else: ?>
 <table>
 <tr>
 <th>Id</th>
 <th>Nombre</th>
 <th>Email</th>
 <th>Préstamos</th>
 <th></th>
 </tr>
 <?php foreach ($socios as $socio): ?>
 <tr>
 <td><?= $socio->getId() ?></td>
 <td><?= $socio->getNombre() ?></td>
 <td><?= $socio->getEmail() ?></td>
 <td>
 <?php
 // ✅ Cuenta los préstamos activos del socio
 $activos = count($biblioteca->prestamosActivosDe($socio->getId()));
 // ✅ Muestra: "2 / 3"
 echo "$activos / " . Biblioteca::MAX_PRESTAMOS;
 ?>
 </td>
 <td>
 <form method="post">
 <input type="hidden" name="accion" value="eliminar">
 <input type="hidden" name="id" value="<?= $socio->getId() ?>">
 <button type="submit">Eliminar</button>
 </form>
 </td>
 </tr>
 <?php endforeach; ?>
 </table>
<?php endif; ?>

<?php require __DIR__ . '/../vistas/pie.php'; ?>
