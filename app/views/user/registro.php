<div class="card">
    <h1 class="text-center mb-3"><i class="fas fa-user-plus"></i> Registro de Usuario</h1>
    <p class="text-center mb-3">Crea una cuenta para comenzar a gestionar tus empresas</p>
    
    <form action="<?php echo BASE_URL; ?>registro/procesar" method="POST" style="max-width: 600px; margin: 0 auto;">
        <div class="form-group">
            <label for="nombre"><i class="fas fa-user"></i> Nombre Completo *</label>
            <input type="text" id="nombre" name="nombre" class="form-control" required 
                   placeholder="Ingrese su nombre completo">
        </div>

        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email *</label>
            <input type="email" id="email" name="email" class="form-control" required 
                   placeholder="correo@ejemplo.com">
        </div>

        <div class="form-group">
            <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
            <input type="tel" id="telefono" name="telefono" class="form-control" 
                   placeholder="+1234567890">
        </div>

        <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Contraseña *</label>
            <input type="password" id="password" name="password" class="form-control" required 
                   placeholder="Mínimo 6 caracteres" minlength="6">
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-check"></i> Registrarse
            </button>
        </div>

        <p class="text-center">
            ¿Ya tienes una cuenta? <a href="<?php echo BASE_URL; ?>login">Inicia sesión aquí</a>
        </p>
    </form>
</div>

