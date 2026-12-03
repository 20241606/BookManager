<?php

require_once __DIR__ . '/config/database.php';

// Conectar con la base de datos
$database = new Database();
$db = $database->conectar();

// Contar tiendas
$stmt = $db->prepare("SELECT COUNT(*) FROM tiendas");
$stmt->execute();
$totalTiendas = $stmt->fetchColumn();

// Contar títulos
$stmt = $db->prepare("SELECT COUNT(*) FROM titulos");
$stmt->execute();
$totalTitulos = $stmt->fetchColumn();

// Contar editoriales
$stmt = $db->prepare("SELECT COUNT(*) FROM publicadores");
$stmt->execute();
$totalEditoriales = $stmt->fetchColumn();

require_once __DIR__ . '/includes/header.php';

?>

<h1 class="mt-4">Dashboard</h1>

<p class="text-muted">
    Sistema de gestión de librería
</p>

<div class="row">

    <!-- Tarjeta de tiendas -->
    <div class="col-xl-4 col-md-6">

        <div class="card bg-primary text-white mb-4">

            <div class="card-body">

                <h5>Tiendas</h5>

                <h2><?= $totalTiendas ?></h2>

            </div>

            <div class="card-footer">

                <a class="text-white"
                   href="views/tiendas/index.php">
                    Ver tiendas
                </a>

            </div>

        </div>

    </div>

    <!-- Tarjeta de títulos -->
    <div class="col-xl-4 col-md-6">

        <div class="card bg-success text-white mb-4">

            <div class="card-body">

                <h5>Libros</h5>

                <h2><?= $totalTitulos ?></h2>

            </div>

            <div class="card-footer">

                <a class="text-white"
                   href="views/titulos/index.php">
                    Ver títulos
                </a>

            </div>

        </div>

    </div>

    <!-- Tarjeta de editoriales -->
    <div class="col-xl-4 col-md-6">

        <div class="card bg-warning text-dark mb-4">

            <div class="card-body">

                <h5>Editoriales</h5>

                <h2><?= $totalEditoriales ?></h2>

            </div>

            <div class="card-footer">
                Editoriales registradas
            </div>

        </div>

    </div>

</div>

<div class="card mb-4">

    <div class="card-header">
        Bienvenido a BookManager
    </div>

    <div class="card-body">

        <p>
            Este sistema permite gestionar las tiendas
            y los títulos registrados en la librería.
        </p>

        <a href="views/tiendas/index.php"
           class="btn btn-primary">
            Gestionar tiendas
        </a>

    </div>

</div>

<?php

require_once __DIR__ . '/includes/footer.php';

?>