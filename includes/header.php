<?php
$base = strpos($_SERVER['SCRIPT_NAME'], '/bookmanager/') === 0
    ? '/bookmanager'
    : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>BookManager</title>

    <link href="<?= $base ?>/assets/css/styles.css"
          rel="stylesheet">

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"
            crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

    <!-- Barra superior -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">

        <a class="navbar-brand ps-3"
           href="<?= $base ?>/index.php">
            BookManager
        </a>

        <button class="btn btn-link btn-sm"
                id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

    </nav>

    <div id="layoutSidenav">

        <!-- Menú lateral -->
        <div id="layoutSidenav_nav">

            <nav class="sb-sidenav accordion sb-sidenav-dark">

                <div class="sb-sidenav-menu">

                    <div class="nav">

                        <div class="sb-sidenav-menu-heading">
                            Menú principal
                        </div>

                        <a class="nav-link"
                           href="<?= $base ?>/index.php">

                            <div class="sb-nav-link-icon">
                                <i class="fas fa-home"></i>
                            </div>

                            Inicio
                        </a>

                        <a class="nav-link"
                           href="<?= $base ?>/views/tiendas/index.php">

                            <div class="sb-nav-link-icon">
                                <i class="fas fa-store"></i>
                            </div>

                            Tiendas
                        </a>

                        <a class="nav-link"
                           href="<?= $base ?>/views/titulos/index.php">

                            <div class="sb-nav-link-icon">
                                <i class="fas fa-book"></i>
                            </div>

                            Títulos
                        </a>

                    </div>

                </div>

                <div class="sb-sidenav-footer">
                    Proyecto Final - ITLA
                </div>

            </nav>

        </div>

        <div id="layoutSidenav_content">

            <main>
                <div class="container-fluid px-4">