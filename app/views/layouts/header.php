<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? $titulo . ' - ' : ''; ?>Sistema de Gestión Empresarial</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo BASE_URL; ?>" class="logo">
                <i class="fas fa-building"></i> Gestión Empresarial
            </a>
            <button class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-menu">
                <li><a href="<?php echo BASE_URL; ?>"><i class="fas fa-home"></i> Inicio</a></li>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li><a href="<?php echo BASE_URL; ?>dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>empresas"><i class="fas fa-building"></i> Empresas</a></li>
                    <li><a href="<?php echo BASE_URL; ?>clientes"><i class="fas fa-users"></i> Clientes</a></li>
                    <li><a href="<?php echo BASE_URL; ?>logout"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                <?php else: ?>
                    <li><a href="<?php echo BASE_URL; ?>registro"><i class="fas fa-user-plus"></i> Registro</a></li>
                    <li><a href="<?php echo BASE_URL; ?>login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <?php endif; ?>
                <li><a href="<?php echo BASE_URL; ?>contacto"><i class="fas fa-envelope"></i> Contacto</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>