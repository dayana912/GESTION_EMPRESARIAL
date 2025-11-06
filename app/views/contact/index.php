<div class="card">
    <h1 class="text-center mb-3"><i class="fas fa-envelope"></i> Contáctanos</h1>
    <p class="text-center mb-3">
        ¿Tienes preguntas? ¿Necesitas ayuda? Estamos aquí para asistirte. 
        Completa el formulario y nos pondremos en contacto contigo lo antes posible.
    </p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-phone"></i>
            </div>
            <h3>Teléfono</h3>
            <p>+57 301 5631539</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <h3>Email</h3>
            <p>dsalasji@estudiante.ibero.edu.co</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <h3>Dirección</h3>
            <p>Barranquilla Atlantico</p>
        </div>
    </div>
    
    <form action="<?php echo BASE_URL; ?>contacto/enviar" method="POST" style="max-width: 800px; margin: 0 auto;">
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
            <label for="mensaje"><i class="fas fa-comment"></i> Mensaje *</label>
            <textarea id="mensaje" name="mensaje" class="form-control" required 
                      placeholder="Escriba su mensaje aquí..." rows="6"></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-paper-plane"></i> Enviar Mensaje
            </button>
        </div>
    </form>
</div>

<!-- Información adicional -->
<div class="card">
    <h2><i class="fas fa-info-circle"></i> ¿Por qué contactarnos?</h2>
    <div style="margin-top: 2rem;">
        <p>
            Nuestro equipo está comprometido con el éxito de tu emprendimiento. Si tienes alguna duda sobre 
            cómo utilizar el sistema, necesitas ayuda con alguna funcionalidad, o quieres sugerir mejoras, 
            estamos aquí para ayudarte.
        </p>
        <p style="margin-top: 1rem;">
            También puedes contactarnos si estás interesado en:
        </p>
        <ul style="margin-top: 1rem; padding-left: 2rem;">
            <li>Consultoría empresarial</li>
            <li>Capacitación en uso del sistema</li>
            <li>Funcionalidades personalizadas</li>
            <li>Asociaciones comerciales</li>
        </ul>
    </div>
</div>

