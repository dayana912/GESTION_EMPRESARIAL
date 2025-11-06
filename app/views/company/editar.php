<div class="card">
    <h1><i class="fas fa-edit"></i> Editar Empresa</h1>
    
    <form action="<?php echo BASE_URL; ?>empresas/actualizar" method="POST">
        <input type="hidden" name="id" value="<?php echo $empresa['id']; ?>">
        
        <div class="form-group">
            <label for="nombre"><i class="fas fa-building"></i> Nombre de la Empresa *</label>
            <input type="text" id="nombre" name="nombre" class="form-control" required 
                   value="<?php echo htmlspecialchars($empresa['nombre']); ?>">
        </div>

        <div class="form-group">
            <label for="ruc"><i class="fas fa-id-card"></i> RUC *</label>
            <input type="text" id="ruc" name="ruc" class="form-control" required 
                   value="<?php echo htmlspecialchars($empresa['ruc']); ?>">
        </div>

        <div class="form-group">
            <label for="direccion"><i class="fas fa-map-marker-alt"></i> Dirección</label>
            <input type="text" id="direccion" name="direccion" class="form-control" 
                   value="<?php echo htmlspecialchars($empresa['direccion']); ?>">
        </div>

        <div class="form-group">
            <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
            <input type="tel" id="telefono" name="telefono" class="form-control" 
                   value="<?php echo htmlspecialchars($empresa['telefono']); ?>">
        </div>

        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email *</label>
            <input type="email" id="email" name="email" class="form-control" required 
                   value="<?php echo htmlspecialchars($empresa['email']); ?>">
        </div>

        <div class="form-group">
            <label for="sector"><i class="fas fa-industry"></i> Sector</label>
            <select id="sector" name="sector" class="form-control">
                <option value="">Seleccione un sector</option>
                <option value="Tecnología" <?php echo $empresa['sector'] == 'Tecnología' ? 'selected' : ''; ?>>Tecnología</option>
                <option value="Retail" <?php echo $empresa['sector'] == 'Retail' ? 'selected' : ''; ?>>Retail</option>
                <option value="Manufactura" <?php echo $empresa['sector'] == 'Manufactura' ? 'selected' : ''; ?>>Manufactura</option>
                <option value="Servicios" <?php echo $empresa['sector'] == 'Servicios' ? 'selected' : ''; ?>>Servicios</option>
                <option value="Construcción" <?php echo $empresa['sector'] == 'Construcción' ? 'selected' : ''; ?>>Construcción</option>
                <option value="Salud" <?php echo $empresa['sector'] == 'Salud' ? 'selected' : ''; ?>>Salud</option>
                <option value="Educación" <?php echo $empresa['sector'] == 'Educación' ? 'selected' : ''; ?>>Educación</option>
                <option value="Finanzas" <?php echo $empresa['sector'] == 'Finanzas' ? 'selected' : ''; ?>>Finanzas</option>
                <option value="Otro" <?php echo $empresa['sector'] == 'Otro' ? 'selected' : ''; ?>>Otro</option>
            </select>
        </div>

        <div class="form-group">
            <label for="descripcion"><i class="fas fa-align-left"></i> Descripción</label>
            <textarea id="descripcion" name="descripcion" class="form-control"><?php echo htmlspecialchars($empresa['descripcion']); ?></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Actualizar Empresa
            </button>
            <a href="<?php echo BASE_URL; ?>empresas" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Cancelar
            </a>
        </div>
    </form>
</div>

