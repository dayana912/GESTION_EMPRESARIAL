<?php if (isset($mostrarHero) && $mostrarHero): ?>
<section class="hero">
    <h1>Gestión Empresarial Integral</h1>
    <p>Administra tu empresa de manera eficiente con nuestra plataforma de gestión empresarial</p>
    <div class="hero-buttons">
        <?php if (!isset($_SESSION['usuario_id'])): ?>
            <a href="<?php echo BASE_URL; ?>registro" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Registrarse Ahora
            </a>
            <a href="<?php echo BASE_URL; ?>login" class="btn btn-success">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>dashboard" class="btn btn-primary">
                <i class="fas fa-tachometer-alt"></i> Ir al Dashboard
            </a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<div class="slider">
    <div class="slider-item active">
        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200" alt="Gestión Empresarial">
    </div>
    <div class="slider-item">
        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=1200" alt="Equipo de Trabajo">
    </div>
    <div class="slider-item">
        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=1200" alt="Administración">
    </div>
</div>

<section class="features">
    <div class="feature-item">
        <div class="feature-icon">
            <i class="fas fa-building"></i>
        </div>
        <h3>Gestión de Empresas</h3>
        <p>Administra toda la información de tus empresas de manera centralizada. Registra datos comerciales, contactos y sectores industriales.</p>
    </div>
    <div class="feature-item">
        <div class="feature-icon">
            <i class="fas fa-users"></i>
        </div>
        <h3>Control de Clientes</h3>
        <p>Mantén un registro completo de tus clientes. Organiza la información de contacto y relación con tus empresas.</p>
    </div>
    <div class="feature-item">
        <div class="feature-icon">
            <i class="fas fa-chart-line"></i>
        </div>
        <h3>Dashboard Analítico</h3>
        <p>Visualiza estadísticas y métricas importantes de tu negocio en tiempo real desde un panel intuitivo.</p>
    </div>
    <div class="feature-item">
        <div class="feature-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Seguridad y Privacidad</h3>
        <p>Tus datos están protegidos con las mejores prácticas de seguridad. Acceso restringido y encriptación.</p>
    </div>
</section>

<section class="card">
    <h2 class="text-center mb-3">Conoce Nuestra Plataforma</h2>
    <div class="video-container">
        <img src="public/images/presentation.jpg" alt="Video de presentación" style="width: 100%; height: auto; display: block; border-radius: 8px;">
    </div>
    <p class="mt-3">
        Nuestro sistema de gestión empresarial te permite administrar todas las operaciones de tu negocio 
        desde un solo lugar. Con herramientas intuitivas y una interfaz moderna, podrás gestionar empresas, 
        clientes, contactos y mucho más. Ideal para emprendedores y profesionales de la administración de empresas.
    </p>
</section>

<section class="card">
    <h2>¿Por qué elegir nuestro Sistema de Gestión Empresarial?</h2>
    <div style="margin-top: 2rem;">
        <h3><i class="fas fa-check-circle" style="color: var(--success-color);"></i> Gestión Centralizada</h3>
        <p>
            Administra todas tus empresas y clientes desde una plataforma única. No necesitas múltiples herramientas 
            para gestionar diferentes aspectos de tu negocio. Todo está integrado para facilitar tu trabajo diario.
        </p>
        
        <h3 style="margin-top: 1.5rem;"><i class="fas fa-check-circle" style="color: var(--success-color);"></i> Fácil de Usar</h3>
        <p>
            Nuestra interfaz ha sido diseñada pensando en la usabilidad. No necesitas conocimientos técnicos avanzados 
            para utilizar el sistema. En minutos estarás gestionando tu empresa de manera profesional.
        </p>
        
        <h3 style="margin-top: 1.5rem;"><i class="fas fa-check-circle" style="color: var(--success-color);"></i> Escalable</h3>
        <p>
            El sistema crece contigo. Ya sea que tengas una empresa pequeña o múltiples empresas, nuestro sistema 
            se adapta a tus necesidades. Perfecto para emprendedores que están comenzando y para empresas establecidas.
        </p>
        
        <h3 style="margin-top: 1.5rem;"><i class="fas fa-check-circle" style="color: var(--success-color);"></i> Ideal para Emprendimientos</h3>
        <p>
            Diseñado específicamente para profesionales de administración de empresas. Si estás comenzando tu emprendimiento 
            o ya tienes uno establecido, esta plataforma te ayudará a organizar y gestionar toda la información de manera eficiente.
        </p>
    </div>
</section>

<section class="card" style="background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%); color: white; text-align: center;">
    <h2>¿Listo para comenzar?</h2>
    <p style="font-size: 1.2rem; margin: 1rem 0;">
        Únete a cientos de profesionales que ya están gestionando sus empresas con nuestra plataforma
    </p>
    <?php if (!isset($_SESSION['usuario_id'])): ?>
        <a href="<?php echo BASE_URL; ?>registro" class="btn btn-primary" style="background: white; color: var(--secondary-color); font-size: 1.1rem; padding: 1rem 2rem;">
            <i class="fas fa-rocket"></i> Crear Cuenta Gratuita
        </a>
    <?php else: ?>
        <a href="<?php echo BASE_URL; ?>dashboard" class="btn btn-primary" style="background: white; color: var(--secondary-color); font-size: 1.1rem; padding: 1rem 2rem;">
            <i class="fas fa-tachometer-alt"></i> Ir al Dashboard
        </a>
    <?php endif; ?>
</section>

