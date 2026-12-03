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

// Procesar los cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'nombre_tienda' => trim($_POST['nombre_tienda'] ?? ''),
        'direcc_tienda' => trim($_POST['direcc_tienda'] ?? ''),
        'ciudad' => trim($_POST['ciudad'] ?? ''),
        'estado' => trim($_POST['estado'] ?? ''),
        'pais' => trim($_POST['pais'] ?? ''),
        'cod_postal' => trim($_POST['cod_postal'] ?? ''),
        'terminos' => trim($_POST['terminos'] ?? '')
    ];

    // Mantener los datos ingresados
    $tienda = array_merge($tienda, $datos);

    // Validar campos obligatorios
    if (in_array('', $datos, true)) {

        $error = 'Todos los campos son obligatorios.';

    } else {

        try {

            if ($tiendaModel->update($id, $datos)) {

                header('Location: index.php');
                exit;

            } else {

                $error = 'No se pudo actualizar la tienda.';

            }

        } catch (PDOException $e) {

            $error = 'Error al actualizar la tienda.';

        }
    }
}

require_once __DIR__ . '/../../includes/header.php';

?>

<h1 class="mt-4">Editar tienda</h1>

<p class="text-muted">
    Modifique los datos de la tienda seleccionada.
</p>

<?php if ($error !== ''): ?>

    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>

<?php endif; ?>

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-edit"></i>
        Actualizar tienda
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">ID de tienda</label>

                    <input type="text"
                           class="form-control"
                           value="<?= htmlspecialchars($tienda['id_tienda']) ?>"
                           readonly>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre de la tienda</label>

                    <input type="text"
                           name="nombre_tienda"
                           class="form-control"
                           value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>"
                           maxlength="40"
                           required>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Dirección</label>

                    <input type="text"
                           name="direcc_tienda"
                           class="form-control"
                           value="<?= htmlspecialchars($tienda['direcc_tienda']) ?>"
                           maxlength="40"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Ciudad</label>

                    <input type="text"
                           name="ciudad"
                           class="form-control"
                           value="<?= htmlspecialchars($tienda['ciudad']) ?>"
                           maxlength="15"
                           required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Estado</label>

                    <input type="text"
                           name="estado"
                           class="form-control"
                           value="<?= htmlspecialchars($tienda['estado']) ?>"
                           maxlength="2"
                           required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">País</label>

                    <input type="text"
                           name="pais"
                           class="form-control"
                           value="<?= htmlspecialchars($tienda['pais']) ?>"
                           maxlength="3"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Código postal</label>

                    <input type="text"
                           name="cod_postal"
                           class="form-control"
                           value="<?= htmlspecialchars($tienda['cod_postal']) ?>"
                           maxlength="5"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Términos</label>

                    <select name="terminos"
                            class="form-select"
                            required>

                        <option value="Net 30"
                            <?= $tienda['terminos'] === 'Net 30' ? 'selected' : '' ?>>
                            Net 30
                        </option>

                        <option value="Net 60"
                            <?= $tienda['terminos'] === 'Net 60' ? 'selected' : '' ?>>
                            Net 60
                        </option>

                    </select>
                </div>

            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i>
                Guardar cambios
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