<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

// Conexión con la base de datos
$database = new Database();
$db = $database->conectar();

$tituloModel = new Titulo($db);

// Obtener el ID del libro
$id = $_GET['id'] ?? '';

// Buscar el libro
$titulo = $tituloModel->getById($id);

if (!$titulo) {
    header('Location: index.php');
    exit;
}

$error = '';

// Generar token de seguridad
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Procesar la eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {

        $error = 'Solicitud no válida.';

    } else {

        try {

            // Verificar si el libro tiene registros relacionados
            $tablas = ['detalle_venta', 'titulo_autor', 'derechos'];

            foreach ($tablas as $tabla) {

                $stmt = $db->prepare(
                    "SELECT COUNT(*) FROM $tabla WHERE id_titulo = :id"
                );

                $stmt->execute(['id' => $id]);

                if ($stmt->fetchColumn() > 0) {
                    $error = 'No se puede eliminar el libro porque tiene registros relacionados.';
                    break;
                }
            }

            if ($error === '') {

                if ($tituloModel->delete($id)) {

                    header('Location: index.php');
                    exit;

                } else {

                    $error = 'No se pudo eliminar el libro.';

                }
            }

        } catch (PDOException $e) {

            $error = 'Ocurrió un error al eliminar el libro.';

        }
    }
}

require_once __DIR__ . '/../../includes/header.php';

?>

<h1 class="mt-4">Eliminar libro</h1>

<p class="text-muted">
    Confirme la eliminación del libro seleccionado.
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

            ¿Está seguro de que desea eliminar este libro?
            Esta acción no se puede deshacer.

        </div>

        <table class="table table-bordered">

            <tr>
                <th>ID</th>
                <td>
                    <?= htmlspecialchars($titulo['id_titulo']) ?>
                </td>
            </tr>

            <tr>
                <th>Título</th>
                <td>
                    <?= htmlspecialchars($titulo['titulo']) ?>
                </td>
            </tr>

            <tr>
                <th>Tipo</th>
                <td>
                    <?= htmlspecialchars($titulo['tipo']) ?>
                </td>
            </tr>

            <tr>
                <th>Precio</th>
                <td>
                    <?= $titulo['precio'] !== null
                        ? '$' . number_format($titulo['precio'], 2)
                        : 'Sin precio' ?>
                </td>
            </tr>

        </table>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button type="submit" class="btn btn-danger">

                <i class="fas fa-trash"></i>
                Eliminar definitivamente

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