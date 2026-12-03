<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

// Conectar con la base de datos
$database = new Database();
$db = $database->conectar();

// Instanciar el modelo Tienda
$tiendaModel = new Tienda($db);

// Obtener todas las tiendas
$tiendas = $tiendaModel->getAll();

require_once __DIR__ . '/../../includes/header.php';

?>

<h1 class="mt-4">Gestión de tiendas</h1>

<p class="text-muted">
    Administración de las tiendas registradas.
</p>

<div class="mb-3">
    <a href="crear.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nueva tienda
    </a>
</div>

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-store"></i>
        Listado de tiendas
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Código postal</th>
                        <th>Términos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($tiendas as $tienda): ?>

                        <tr>
                            <td><?= htmlspecialchars($tienda['id_tienda']) ?></td>

                            <td><?= htmlspecialchars($tienda['nombre_tienda']) ?></td>

                            <td><?= htmlspecialchars($tienda['direcc_tienda']) ?></td>

                            <td><?= htmlspecialchars($tienda['ciudad']) ?></td>

                            <td><?= htmlspecialchars($tienda['estado']) ?></td>

                            <td><?= htmlspecialchars($tienda['pais']) ?></td>

                            <td><?= htmlspecialchars($tienda['cod_postal']) ?></td>

                            <td><?= htmlspecialchars($tienda['terminos']) ?></td>

                            <td class="text-nowrap">

                                <a href="editar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>
                                    Editar

                                </a>

                                <a href="eliminar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
                                   class="btn btn-danger btn-sm">

                                    <i class="fas fa-trash"></i>
                                    Eliminar

                                </a>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <p class="text-muted">
            Total de tiendas: <?= count($tiendas) ?>
        </p>

    </div>

</div>

<?php

require_once __DIR__ . '/../../includes/footer.php';

?>