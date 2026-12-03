<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

// Conectar con la base de datos
$database = new Database();
$db = $database->conectar();

$tiendaModel = new Tienda($db);

// Obtener el ID de la tienda
$id = $_GET['id'] ?? '';

if ($id === '') {
    header('Location: index.php');
    exit;
}

// Buscar la tienda
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php');
    exit;
}

$error = '';

// Eliminar solamente cuando se confirme
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        if ($tiendaModel->delete($id)) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'No se pudo eliminar la tienda.';
        }

    } catch (PDOException $e) {

        $error = 'Error al eliminar la tienda.';

    }
}

require_once __DIR__ . '/../../includes/header.php';

?>

<h1 class="mt-4">Eliminar tienda</h1>

<p class="text-muted">
    Confirmación de eliminación de una tienda.
</p>

<?php if ($error !== ''): ?>

    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>

<?php endif; ?>

<div class="card border-danger mb-4">

    <div class="card-header bg-danger text-white">
        <i class="fas fa-trash"></i>
        Confirmar eliminación
    </div>

    <div class="card-body">

        <div class="alert alert-warning">
            ¿Está seguro de que desea eliminar esta tienda?
            Esta acción no se puede deshacer.
        </div>

        <p>
            <strong>ID:</strong>
            <?= htmlspecialchars($tienda['id_tienda']) ?>
        </p>

        <p>
            <strong>Nombre:</strong>
            <?= htmlspecialchars($tienda['nombre_tienda']) ?>
        </p>

        <p>
            <strong>Dirección:</strong>
            <?= htmlspecialchars($tienda['direcc_tienda']) ?>
        </p>

        <p>
            <strong>Ciudad:</strong>
            <?= htmlspecialchars($tienda['ciudad']) ?>
        </p>

        <form method="POST">

            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i>
                Confirmar eliminación
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

<?php

require_once __DIR__ . '/../../includes/footer.php';

?>