<div class="card">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
    <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></p>
</div>

<div class="card-grid">
    <div class="card">
        <h2><i class="fas fa-building"></i> Total de Empresas</h2>
        <p style="font-size: 3rem; color: var(--secondary-color); margin: 1rem 0;">
            <?php echo $totalEmpresas; ?>
        </p>
        <a href="<?php echo BASE_URL; ?>empresas" class="btn btn-primary">
            Ver todas las empresas
        </a>
    </div>

    <div class="card">
        <h2><i class="fas fa-plus-circle"></i> Acciones Rápidas</h2>
        <div style="margin-top: 1rem;">
            <a href="<?php echo BASE_URL; ?>empresas/crear" class="btn btn-success" style="width: 100%; margin-bottom: 0.5rem;">
                <i class="fas fa-plus"></i> Nueva Empresa
            </a>
            <a href="<?php echo BASE_URL; ?>clientes" class="btn btn-primary" style="width: 100%; margin-bottom: 0.5rem;">
                <i class="fas fa-users"></i> Ver Clientes
            </a>
            <a href="<?php echo BASE_URL; ?>clientes/crear" class="btn btn-warning" style="width: 100%;">
                <i class="fas fa-user-plus"></i> Nuevo Cliente
            </a>
        </div>
    </div>
</div>

<?php if (count($empresas) > 0): ?>
<div class="card">
    <h2><i class="fas fa-list"></i> Mis Empresas Recientes</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>RUC</th>
                    <th>Sector</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empresas as $empresa): ?>
                <tr>
                    <td><?php echo htmlspecialchars($empresa['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($empresa['ruc']); ?></td>
                    <td><?php echo htmlspecialchars($empresa['sector']); ?></td>
                    <td><?php echo htmlspecialchars($empresa['email']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>empresas/editar?id=<?php echo $empresa['id']; ?>" 
                           class="btn btn-warning" style="padding: 0.5rem 1rem;">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?php echo BASE_URL; ?>empresas/eliminar?id=<?php echo $empresa['id']; ?>" 
                           class="btn btn-danger" style="padding: 0.5rem 1rem;"
                           onclick="return confirmarEliminacion('¿Está seguro de eliminar esta empresa?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="card" style="text-align: center;">
    <h2><i class="fas fa-building"></i> Aún no tienes empresas registradas</h2>
    <p>Crea tu primera empresa para comenzar a gestionarla</p>
    <a href="<?php echo BASE_URL; ?>empresas/crear" class="btn btn-primary">
        <i class="fas fa-plus"></i> Crear Primera Empresa
    </a>
</div>
<?php endif; ?>

