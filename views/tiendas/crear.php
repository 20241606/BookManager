<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->conectar();

$tiendaModel = new Tienda($db);

$error = '';

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'id_tienda' => trim($_POST['id_tienda'] ?? ''),
        'nombre_tienda' => trim($_POST['nombre_tienda'] ?? ''),
        'direcc_tienda' => trim($_POST['direcc_tienda'] ?? ''),
        'ciudad' => trim($_POST['ciudad'] ?? ''),
        'estado' => trim($_POST['estado'] ?? ''),
        'pais' => trim($_POST['pais'] ?? ''),
        'cod_postal' => trim($_POST['cod_postal'] ?? ''),
        'terminos' => trim($_POST['terminos'] ?? '')
    ];

    // Validar campos obligatorios
    if (in_array('', $datos, true)) {

        $error = 'Todos los campos son obligatorios.';

    } else {

        try {

            // Verificar si el ID ya existe
            if ($tiendaModel->getById($datos['id_tienda'])) {

                $error = 'Ya existe una tienda con ese ID.';

            } elseif ($tiendaModel->create($datos)) {

                header('Location: index.php');
                exit;

            } else {

                $error = 'No se pudo registrar la tienda.';

            }

        } catch (PDOException $e) {

            $error = 'Error al guardar la tienda.';

        }
    }
}

require_once __DIR__ . '/../../includes/header.php';

?>

<h1 class="mt-4">Nueva tienda</h1>

<p class="text-muted">
    Complete los datos para registrar una tienda.
</p>

<?php if ($error !== ''): ?>

    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>

<?php endif; ?>

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-store"></i>
        Registrar tienda
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">ID de tienda</label>

                    <input type="text"
                           name="id_tienda"
                           class="form-control"
                           maxlength="4"
                           required>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre de la tienda</label>

                    <input type="text"
                           name="nombre_tienda"
                           class="form-control"
                           maxlength="40"
                           required>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Dirección</label>

                    <input type="text"
                           name="direcc_tienda"
                           class="form-control"
                           maxlength="40"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Ciudad</label>

                    <input type="text"
                           name="ciudad"
                           class="form-control"
                           maxlength="15"
                           required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Estado</label>

                    <input type="text"
                           name="estado"
                           class="form-control"
                           maxlength="2"
                           required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">País</label>

                    <input type="text"
                           name="pais"
                           class="form-control"
                           maxlength="3"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Código postal</label>

                    <input type="text"
                           name="cod_postal"
                           class="form-control"
                           maxlength="5"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Términos</label>

                    <select name="terminos"
                            class="form-select"
                            required>

                        <option value="">Seleccione</option>
                        <option value="Net 30">Net 30</option>
                        <option value="Net 60">Net 60</option>

                    </select>
                </div>

            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i>
                Guardar tienda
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