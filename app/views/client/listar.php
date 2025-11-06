<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1><i class="fas fa-users"></i> Lista de Clientes</h1>
        <a href="<?php echo BASE_URL; ?>clientes/crear" class="btn btn-success">
            <i class="fas fa-plus"></i> Nuevo Cliente
        </a>
    </div>

    <?php if (count($clientes) > 0): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Empresa</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['direccion']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['empresa_nombre']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>clientes/editar?id=<?php echo $cliente['id']; ?>" 
                           class="btn btn-warning" style="padding: 0.5rem 1rem;">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="<?php echo BASE_URL; ?>clientes/eliminar?id=<?php echo $cliente['id']; ?>" 
                           class="btn btn-danger" style="padding: 0.5rem 1rem;"
                           onclick="return confirmarEliminacion('¿Está seguro de eliminar este cliente?')">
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
        <i class="fas fa-users" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
        <h2>No hay clientes registrados</h2>
        <p>Registra tu primer cliente para comenzar</p>
        <a href="<?php echo BASE_URL; ?>clientes/crear" class="btn btn-primary">
            <i class="fas fa-plus"></i> Registrar Primer Cliente
        </a>
    </div>
    <?php endif; ?>
</div>
