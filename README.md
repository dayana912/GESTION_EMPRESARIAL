# Sistema de Gestión Empresarial

## Características

- **Arquitectura MVC**: Separación clara de responsabilidades (Modelo-Vista-Controlador)
- **CRUD Completo**: Crear, leer, actualizar y eliminar empresas y clientes
- **Sistema de Autenticación**: Registro e inicio de sesión de usuarios
- **Dashboard Interactivo**: Panel de control con estadísticas y acciones rápidas
- **Diseño Responsive**: Adaptable a dispositivos móviles, tablets y escritorio
- **Contenido Multimedia**: Imágenes, videos, sliders y animaciones
- **Formulario de Contacto**: Sistema de mensajes para contacto con usuarios
- **Base de Datos MySQL**: Estructura optimizada con relaciones y claves foráneas

## Requisitos

- PHP >= 7.4 
- MySQL >= 5.7


### Configurar la base de datos

1. Abre phpMyAdmin
2. Importa el archivo `database/schema.sql`

### Configurar la conexión a la base de datos

Edita el archivo `config/config.php` y actualiza las credenciales:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_empresarial');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
```

### Configurar la URL base

En `config/config.php`, ajusta la URL:

```php
define('APP_URL', 'http://localhost/gestion-empresarial');
define('BASE_URL', '/gestion-empresarial/');
```

## Uso

### Acceder al Sistema

1. Abre tu navegador y ve a: `http://localhost/Proyecto/`

### Funcionalidades Principales

#### Gestión de Empresas
- Crear nuevas empresas con información completa
- Editar empresas existentes
- Eliminar empresas
- Visualizar lista de todas las empresas

#### Gestión de Clientes
- Registrar clientes asociados a empresas
- Editar información de clientes
- Eliminar clientes
- Ver lista de clientes por empresa

#### Dashboard
- Vista general de todas las empresas
- Estadísticas rápidas
- Accesos directos a funciones principales

#### Formulario de Contacto
- Envío de mensajes de contacto
- Registro de consultas en base de datos

## Características de Diseño

- **Responsive Design**: Adaptable a cualquier dispositivo del mercado
- **Animaciones CSS**: Transiciones suaves
- **Slider de Imágenes**: Carrusel automatico
- **Paleta de Colores**: Diseño profesional y moderno

## Autor
Dayana salas Jimenez

Pensado para administradores de empresas.
