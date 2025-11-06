<div class="card">
    <h1><i class="fas fa-user-plus"></i> Nuevo Cliente</h1>
    
    <form action="<?php echo BASE_URL; ?>clientes/guardar" method="POST">
        <div class="form-group">
            <label for="nombre"><i class="fas fa-user"></i> Nombre del Cliente *</label>
            <input type="text" id="nombre" name="nombre" class="form-control" required 
                   placeholder="Nombre completo del cliente">
        </div>

        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email *</label>
            <input type="email" id="email" name="email" class="form-control" required 
                   placeholder="correo@cliente.com">
        </div>

        <div class="form-group">
            <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
            <input type="tel" id="telefono" name="telefono" class="form-control" 
                   placeholder="Número de teléfono">
        </div>

        <div class="form-group">
            <label for="direccion"><i class="fas fa-map-marker-alt"></i> Dirección</label>
            <input type="text" id="direccion" name="direccion" class="form-control" 
                   placeholder="Dirección completa">
        </div>

        <div class="form-group">
            <label for="empresa_id"><i class="fas fa-building"></i> Empresa *</label>
            <select id="empresa_id" name="empresa_id" class="form-control" required>
                <option value="">Seleccione una empresa</option>
                <?php foreach ($empresas as $empresa): ?>
                    <option value="<?php echo $empresa['id']; ?>">
                        <?php echo htmlspecialchars($empresa['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Guardar Cliente
            </button>
            <a href="<?php echo BASE_URL; ?>clientes" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Cancelar
            </a>
        </div>
    </form>
</div>
