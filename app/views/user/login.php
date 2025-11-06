<div class="card">
    <h1 class="text-center mb-3"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</h1>
    <p class="text-center mb-3">Ingresa a tu cuenta para gestionar tus empresas</p>

    <form action="<?php echo BASE_URL; ?>login/procesar" method="POST" style="max-width: 600px; margin: 0 auto;">
        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email *</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="correo@ejemplo.com">
        </div>

        <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Contraseña *</label>
            <input type="password" id="password" name="password" class="form-control" required
                placeholder="Ingrese su contraseña">
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </button>
        </div>

        <p class="text-center">
            ¿No tienes una cuenta? <a href="<?php echo BASE_URL; ?>registro">Regístrate aquí</a>
        </p>
    </form>
</div>