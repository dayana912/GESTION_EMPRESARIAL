<div class="card">
    <h1><i class="fas fa-plus-circle"></i> Nueva Empresa</h1>
    
    <form action="<?php echo BASE_URL; ?>empresas/guardar" method="POST">
        <div class="form-group">
            <label for="nombre"><i class="fas fa-building"></i> Nombre de la Empresa *</label>
            <input type="text" id="nombre" name="nombre" class="form-control" required 
                   placeholder="Nombre comercial de la empresa">
        </div>

        <div class="form-group">
            <label for="ruc"><i class="fas fa-id-card"></i> RUC *</label>
            <input type="text" id="ruc" name="ruc" class="form-control" required 
                   placeholder="Número de RUC">
        </div>

        <div class="form-group">
            <label for="direccion"><i class="fas fa-map-marker-alt"></i> Dirección</label>
            <input type="text" id="direccion" name="direccion" class="form-control" 
                   placeholder="Dirección completa">
        </div>

        <div class="form-group">
            <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
            <input type="tel" id="telefono" name="telefono" class="form-control" 
                   placeholder="Número de teléfono">
        </div>

        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email *</label>
            <input type="email" id="email" name="email" class="form-control" required 
                   placeholder="correo@empresa.com">
        </div>

        <div class="form-group">
            <label for="sector"><i class="fas fa-industry"></i> Sector</label>
            <select id="sector" name="sector" class="form-control">
                <option value="">Seleccione un sector</option>
                <option value="Tecnología">Tecnología</option>
                <option value="Retail">Retail</option>
                <option value="Manufactura">Manufactura</option>
                <option value="Servicios">Servicios</option>
                <option value="Construcción">Construcción</option>
                <option value="Salud">Salud</option>
                <option value="Educación">Educación</option>
                <option value="Finanzas">Finanzas</option>
                <option value="Otro">Otro</option>
            </select>
        </div>

        <div class="form-group">
            <label for="descripcion"><i class="fas fa-align-left"></i> Descripción</label>
            <textarea id="descripcion" name="descripcion" class="form-control" 
                      placeholder="Descripción de la empresa y sus actividades"></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Guardar Empresa
            </button>
            <a href="<?php echo BASE_URL; ?>empresas" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Cancelar
            </a>
        </div>
    </form>
</div>

