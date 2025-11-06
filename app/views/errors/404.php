<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página no encontrada</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container" style="text-align: center; padding: 4rem 2rem;">
        <i class="fas fa-exclamation-triangle" style="font-size: 6rem; color: var(--warning-color); margin-bottom: 2rem;"></i>
        <h1>404 - Página no encontrada</h1>
        <p style="font-size: 1.2rem; margin: 1rem 0;">Lo sentimos, la página que buscas no existe.</p>
        <a href="<?php echo BASE_URL; ?>" class="btn btn-primary">
            <i class="fas fa-home"></i> Volver al Inicio
        </a>
    </div>
</body>
</html>

