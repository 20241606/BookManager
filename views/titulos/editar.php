<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

// Conexión con la base de datos
$database = new Database();
$db = $database->conectar();

$tituloModel = new Titulo($db);

// Obtener el ID del libro
$id = $_GET['id'] ?? '';

// Buscar el libro seleccionado
$titulo = $tituloModel->getById($id);

if (!$titulo) {
    header('Location: index.php');
    exit;
}

// Obtener las editoriales
$publicadores = $tituloModel->getPublicadores();

$error = '';

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'titulo' => trim($_POST['titulo']),
        'tipo' => trim($_POST['tipo']),
        'id_pub' => $_POST['id_pub'],
        'precio' => $_POST['precio'] === '' ? null : $_POST['precio'],
        'avance' => $_POST['avance'] === '' ? null : $_POST['avance'],
        'total_ventas' => $_POST['total_ventas'] === '' ? null : $_POST['total_ventas'],
        'notas' => trim($_POST['notas']),
        'fecha_pub' => $_POST['fecha_pub'],
        'contrato' => $_POST['contrato']
    ];

    // Conservar los datos si ocurre un error
    $titulo = array_merge($titulo, $datos);

    // Validar los campos obligatorios
    if (
        $datos['titulo'] === '' ||
        $datos['tipo'] === '' ||
        $datos['id_pub'] === '' ||
        $datos['fecha_pub'] === ''
    ) {

        $error = 'Complete todos los campos obligatorios.';

    } elseif (
        $datos['precio'] !== null &&
        (!is_numeric($datos['precio']) || $datos['precio'] < 0)
    ) {

        $error = 'El precio no puede ser negativo.';

    } elseif (
        $datos['avance'] !== null &&
        (!is_numeric($datos['avance']) || $datos['avance'] < 0)
    ) {

        $error = 'El avance no puede ser negativo.';

    } elseif (
        $datos['total_ventas'] !== null &&
        (filter_var($datos['total_ventas'], FILTER_VALIDATE_INT) === false ||
        $datos['total_ventas'] < 0)
    ) {

        $error = 'Las ventas deben ser un número entero no negativo.';

    } elseif (
        !in_array($datos['id_pub'], array_column($publicadores, 'id_pub'), true)
    ) {

        $error = 'Seleccione una editorial válida.';

    } elseif (!in_array($datos['contrato'], ['0', '1'], true)) {

        $error = 'Seleccione un contrato válido.';

    } else {

        try {

            if ($tituloModel->update($id, $datos)) {

                header('Location: index.php');
                exit;

            } else {

                $error = 'No se pudo actualizar el libro.';

            }

        } catch (PDOException $e) {

            $error = 'Error al actualizar el libro.';

        }
    }
}

require_once __DIR__ . '/../../includes/header.php';

?>

<h1 class="mt-4">Editar libro</h1>

<p class="text-muted">
    Modifique los datos del libro seleccionado.
</p>

<?php if ($error !== ''): ?>

    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>

<?php endif; ?>

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-edit"></i>
        Datos del libro
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">ID del libro</label>

                    <input type="text"
                           class="form-control"
                           value="<?= htmlspecialchars($titulo['id_titulo']) ?>"
                           readonly>

                </div>

                <div class="col-md-8 mb-3">

                    <label class="form-label">Título</label>

                    <input type="text"
                           name="titulo"
                           class="form-control"
                           maxlength="60"
                           value="<?= htmlspecialchars($titulo['titulo']) ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Tipo</label>

                    <input type="text"
                           name="tipo"
                           class="form-control"
                           maxlength="15"
                           value="<?= htmlspecialchars($titulo['tipo']) ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Editorial</label>

                    <select name="id_pub"
                            class="form-select"
                            required>

                        <option value="">
                            Seleccione una editorial
                        </option>

                        <?php foreach ($publicadores as $pub): ?>

                            <option
                                value="<?= htmlspecialchars($pub['id_pub']) ?>"
                                <?= $titulo['id_pub'] === $pub['id_pub'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($pub['nombre_pub']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">Precio</label>

                    <input type="number"
                           name="precio"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="<?= htmlspecialchars((string) ($titulo['precio'] ?? '')) ?>">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">Avance</label>

                    <input type="number"
                           name="avance"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="<?= htmlspecialchars((string) ($titulo['avance'] ?? '')) ?>">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">Total de ventas</label>

                    <input type="number"
                           name="total_ventas"
                           class="form-control"
                           min="0"
                           value="<?= htmlspecialchars((string) ($titulo['total_ventas'] ?? '')) ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Fecha de publicación
                    </label>

                    <input type="date"
                           name="fecha_pub"
                           class="form-control"
                           value="<?= htmlspecialchars(substr($titulo['fecha_pub'], 0, 10)) ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Contrato</label>

                    <select name="contrato" class="form-select" required>

                        <option value="">Seleccione</option>

                        <option value="1"
                            <?= (string) $titulo['contrato'] === '1' ? 'selected' : '' ?>>
                            Sí
                        </option>

                        <option value="0"
                            <?= (string) $titulo['contrato'] === '0' ? 'selected' : '' ?>>
                            No
                        </option>

                    </select>

                </div>

                <div class="col-md-12 mb-3">

                    <label class="form-label">Notas</label>

                    <textarea name="notas"
                              class="form-control"
                              rows="4"
                              maxlength="255"><?= htmlspecialchars($titulo['notas']) ?></textarea>

                </div>

            </div>

            <button type="submit" class="btn btn-warning">

                <i class="fas fa-save"></i>
                Actualizar libro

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