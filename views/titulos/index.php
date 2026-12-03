<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

// Conectar con la base de datos
$database = new Database();
$db = $database->conectar();

// Instanciar el modelo
$tituloModel = new Titulo($db);

// Obtener los títulos registrados
$titulos = $tituloModel->getAll();

require_once __DIR__ . '/../../includes/header.php';

?>

<h1 class="mt-4">Gestión de títulos</h1>

<p class="text-muted">
    Administración de los libros registrados.
</p>

<div class="mb-3">

    <a href="crear.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo libro
    </a>

</div>

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-book"></i>
        Listado de libros
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Ventas</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($titulos as $titulo): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($titulo['id_titulo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($titulo['titulo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($titulo['tipo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($titulo['nombre_pub'] ?? 'Sin editorial') ?>
                            </td>

                            <td>
                                <?php if ($titulo['precio'] !== null): ?>

                                    $<?= number_format($titulo['precio'], 2) ?>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Sin precio
                                    </span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) ($titulo['total_ventas'] ?? 0)) ?>
                            </td>

                            <td class="text-nowrap">

                                <a href="editar.php?id=<?= urlencode($titulo['id_titulo']) ?>"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>
                                    Editar

                                </a>

                                <a href="eliminar.php?id=<?= urlencode($titulo['id_titulo']) ?>"
                                   class="btn btn-danger btn-sm">

                                    <i class="fas fa-trash"></i>
                                    Eliminar

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($titulos)): ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                No hay libros registrados.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="text-muted">
            Total de libros: <?= count($titulos) ?>
        </p>

    </div>

</div>

<?php

require_once __DIR__ . '/../../includes/footer.php';

?>