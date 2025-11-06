<div class="card">
    <h1><i class="fas fa-edit"></i> Editar Cliente</h1>
    
    <form action="<?php echo BASE_URL; ?>clientes/actualizar" method="POST">
        <input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">
        
        <div class="form-group">
            <label for="nombre"><i class="fas fa-user"></i> Nombre del Cliente *</label>
            <input type="text" id="nombre" name="nombre" class="form-control" required 
                   value="<?php echo htmlspecialchars($cliente['nombre']); ?>">
        </div>

        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email *</label>
            <input type="email" id="email" name="email" class="form-control" required 
                   value="<?php echo htmlspecialchars($cliente['email']); ?>">
        </div>

        <div class="form-group">
            <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
            <input type="tel" id="telefono" name="telefono" class="form-control" 
                   value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
        </div>

        <div class="form-group">
            <label for="direccion"><i class="fas fa-map-marker-alt"></i> Dirección</label>
            <input type="text" id="direccion" name="direccion" class="form-control" 
                   value="<?php echo htmlspecialchars($cliente['direccion']); ?>">
        </div>

        <div class="form-group">
            <label for="empresa_id"><i class="fas fa-building"></i> Empresa *</label>
            <select id="empresa_id" name="empresa_id" class="form-control" required>
                <option value="">Seleccione una empresa</option>
                <?php foreach ($empresas as $empresa): ?>
                    <option value="<?php echo $empresa['id']; ?>" 
                            <?php echo $cliente['empresa_id'] == $empresa['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($empresa['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Actualizar Cliente
            </button>
            <a href="<?php echo BASE_URL; ?>clientes" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Cancelar
            </a>
        </div>
    </form>
</div>
