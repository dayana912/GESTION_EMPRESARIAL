<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1><i class="fas fa-building"></i> Lista de Empresas</h1>
        <a href="<?php echo BASE_URL; ?>empresas/crear" class="btn btn-success">
            <i class="fas fa-plus"></i> Nueva Empresa
        </a>
    </div>

    <?php if (count($empresas) > 0): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>RUC</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Sector</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empresas as $empresa): ?>
                <tr>
                    <td><?php echo htmlspecialchars($empresa['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($empresa['ruc']); ?></td>
                    <td><?php echo htmlspecialchars($empresa['direccion']); ?></td>
                    <td><?php echo htmlspecialchars($empresa['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($empresa['email']); ?></td>
                    <td><?php echo htmlspecialchars($empresa['sector']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>empresas/editar?id=<?php echo $empresa['id']; ?>" 
                           class="btn btn-warning" style="padding: 0.5rem 1rem;">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="<?php echo BASE_URL; ?>empresas/eliminar?id=<?php echo $empresa['id']; ?>" 
                           class="btn btn-danger" style="padding: 0.5rem 1rem;"
                           onclick="return confirmarEliminacion('¿Está seguro de eliminar esta empresa?')">
                            <i class="fas fa-trash"></i> Eliminar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center" style="padding: 3rem;">
        <i class="fas fa-building" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
        <h2>No hay empresas registradas</h2>
        <p>Crea tu primera empresa para comenzar</p>
        <a href="<?php echo BASE_URL; ?>empresas/crear" class="btn btn-primary">
            <i class="fas fa-plus"></i> Crear Primera Empresa
        </a>
    </div>
    <?php endif; ?>
</div>

