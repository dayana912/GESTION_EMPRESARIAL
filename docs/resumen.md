# Resumen del Proyecto

## Características Principales

### Funcionalidades

1. **Autenticación de Usuarios**
   - Registro de usuarios
   - Inicio de sesión
   - Cierre de sesión
   - Protección de rutas

2. **Gestión de Empresas (CRUD)**
   - Crear empresas
   - Listar empresas
   - Editar empresas
   - Eliminar empresas
   - Dashboard con estadísticas

3. **Gestión de Clientes (CRUD)**
   - Crear clientes
   - Listar clientes
   - Editar clientes
   - Eliminar clientes
   - Asociación con empresas

4. **Formulario de Contacto**
   - Envío de mensajes
   - Almacenamiento en base de datos
   - Validación de campos

5. **Contenido Multimedia**
   - Slider de imágenes automático
   - Animaciones CSS
   - Iconos Font Awesome

6. **Diseño Responsive**
   - Adaptable a móviles
   - Adaptable a tablets
   - Adaptable a escritorio
## Operaciones CRUD

### Empresas

- **CREATE**: Crear empresa con todos los campos
- **READ**: Listar empresas, buscar por ID, dashboard
- **UPDATE**: Editar empresa existente
- **DELETE**: Eliminar empresa con cascade delete

### Clientes

- **CREATE**: Crear cliente asociado a empresa
- **READ**: Listar clientes, buscar por ID, filtrar por empresa
- **UPDATE**: Editar cliente existente
- **DELETE**: Eliminar cliente

### Usuarios

- **CREATE**: Registro de usuarios
- **READ**: Login, buscar por email/ID
- **UPDATE**: Actualizar información (preparado)
- **DELETE**: Eliminar usuario (preparado)
