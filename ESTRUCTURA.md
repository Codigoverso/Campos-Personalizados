# Estructura del Plugin Campos Personalizados

## Estructura de Archivos

```
campos-personalizados/
│
├── campos-personalizados.php          # Archivo principal del plugin
├── README.md                          # Documentación principal
├── ejemplos-uso.php                   # Ejemplos de código
│
├── includes/                          # Clases PHP principales
│   ├── class-cpm.php                 # Clase principal (Singleton)
│   ├── class-cpm-activator.php       # Activación del plugin
│   ├── class-cpm-deactivator.php     # Desactivación del plugin
│   ├── class-cpm-database.php        # Operaciones de base de datos
│   ├── class-cpm-post-types.php      # Registro de CPTs
│   ├── class-cpm-field-group.php     # Gestión de grupos de campos
│   ├── class-cpm-field.php           # Clase base abstracta para campos
│   ├── class-cpm-location.php        # Sistema de ubicaciones condicionales
│   ├── class-cpm-admin.php           # Interfaz de administración
│   ├── class-cpm-rest-api.php        # Endpoints REST API
│   │
│   ├── fields/                        # Tipos de campos
│   │   ├── class-cpm-field-text.php
│   │   ├── class-cpm-field-textarea.php
│   │   ├── class-cpm-field-number.php
│   │   ├── class-cpm-field-email.php
│   │   ├── class-cpm-field-url.php
│   │   ├── class-cpm-field-select.php
│   │   ├── class-cpm-field-checkbox.php
│   │   ├── class-cpm-field-radio.php
│   │   ├── class-cpm-field-true-false.php
│   │   ├── class-cpm-field-image.php
│   │   ├── class-cpm-field-file.php
│   │   ├── class-cpm-field-gallery.php
│   │   └── class-cpm-field-wysiwyg.php
│   │
│   ├── api/                           # API pública
│   │   └── functions.php             # Funciones para desarrolladores
│   │
│   └── blocks/                        # Bloques de Gutenberg (futuro)
│
├── assets/                            # Recursos estáticos
│   ├── css/
│   │   └── admin.css                 # Estilos del administrador
│   ├── js/
│   │   └── admin.js                  # Scripts del administrador
│   └── blocks/                        # JS de bloques (futuro)
│
├── templates/                         # Plantillas PHP
│   └── admin/
│       ├── field-group-fields.php    # Template de campos
│       ├── field-group-location.php  # Template de ubicaciones
│       ├── field-group-settings.php  # Template de configuración
│       └── tools.php                 # Página de herramientas
│
└── languages/                         # Archivos de traducción
```

## Arquitectura del Plugin

### 1. Clase Principal (CPM)
- **Patrón**: Singleton
- **Responsabilidad**: Inicializar y coordinar todos los componentes
- **Archivo**: `includes/class-cpm.php`

### 2. Sistema de Autoloading
- Carga automática de clases con prefijo `CPM_`
- Convención: `CPM_Nombre_Clase` → `class-cpm-nombre-clase.php`
- Clases de campos en carpeta `fields/`

### 3. Custom Post Types
- **CPT**: `cpm_field_group`
- **Propósito**: Almacenar configuración de grupos de campos
- **Meta Keys**:
  - `cpm_fields`: Array de configuración de campos (JSON)
  - `cpm_location`: Reglas de ubicación (JSON)
  - `cpm_settings`: Configuración del grupo (JSON)

### 4. Sistema de Campos
- **Clase Base**: `CPM_Field` (abstracta)
- **Método Obligatorio**: `render_field()`
- **Métodos Opcionales**:
  - `format_value()`: Formatear valor para display
  - `validate_value()`: Validar valor
  - `prepare_value()`: Preparar valor para guardar

### 5. Sistema de Ubicaciones
- **Operadores**: `==`, `!=`, `contains`
- **Parámetros disponibles**:
  - `post_type`: Tipo de entrada
  - `post_template`: Plantilla de página
  - `post_category`: Categoría
  - `user_role`: Rol de usuario
- **Lógica**: Grupos OR de reglas AND

### 6. API REST
- **Namespace**: `cpm/v1`
- **Endpoints**:
  - `GET /field-groups`: Listar grupos
  - `GET /field-groups/{id}`: Obtener grupo
  - `GET /fields/{post_id}`: Obtener campos de entrada
  - `POST /fields/{post_id}`: Actualizar campos
  - `GET /fields/{post_id}/{field_key}`: Campo específico
  - `POST /fields/{post_id}/{field_key}`: Actualizar campo

### 7. API Pública (Funciones)
```php
get_field($selector, $post_id)
the_field($selector, $post_id)
update_field($selector, $value, $post_id)
delete_field($selector, $post_id)
get_fields($post_id)
has_field($selector, $post_id)
get_field_object($selector, $post_id)
have_rows($selector, $post_id)
the_row($selector)
get_sub_field($selector)
the_sub_field($selector)
get_row_index()
reset_rows()
```

### 8. Sistema de Caché
- **Método**: WordPress Transients + Object Cache
- **Duración**: 1 hora (3600 segundos)
- **Keys**:
  - `cpm_active_field_groups`: Lista de grupos activos
  - `cpm_field_{key}_{post_id}`: Valores de campos individuales

### 9. Almacenamiento de Datos
- **Método Actual**: WordPress postmeta
- **Función**: `update_post_meta()` / `get_post_meta()`
- **Tabla Opcional**: `wp_cpm_values` (para optimización futura)

## Flujo de Trabajo

### Creación de Grupo de Campos
1. Usuario crea nuevo grupo en admin
2. Añade campos con constructor visual
3. Configura reglas de ubicación
4. Guarda como CPT `cpm_field_group`
5. Campos se serializan como JSON en meta

### Renderizado de Campos
1. Hook `add_meta_boxes` se dispara
2. `CPM_Field_Group::add_meta_boxes()` evalúa ubicaciones
3. Si coincide, añade meta box con `add_meta_box()`
4. Campos se renderizan con clases específicas
5. JavaScript maneja interactividad

### Guardado de Valores
1. Hook `save_post` se dispara
2. `CPM_Field_Group::save_field_values()` valida nonce
3. Itera sobre campos del grupo
4. Sanitiza valores según tipo
5. Guarda con `update_post_meta()`

### Obtención de Valores
1. Desarrollador llama `get_field('nombre')`
2. Función busca en caché primero
3. Si no existe, consulta `get_post_meta()`
4. Aplica filtro `cpm_format_value`
5. Cachea y retorna valor

## Hooks y Filtros

### Filtros Disponibles
```php
// Modificar parámetros de ubicación
apply_filters('cpm_location_params', $params)

// Modificar valor antes de mostrar
apply_filters('cpm_format_value', $value, $selector, $post_id)

// Modificar argumentos del CPT
apply_filters('register_post_type_args', $args, $post_type)

// Comparación personalizada en ubicaciones
apply_filters('cpm_location_compare_values', $result, $current, $operator, $rule_value)

// Valor actual de parámetro de ubicación
apply_filters('cpm_location_get_current_value', $value, $param)
```

### Actions Disponibles
```php
// Después de registrar CPT
do_action('registered_post_type', $post_type, $post_type_object)

// Añadir meta boxes personalizadas
do_action('add_meta_boxes_{post_type}', $post)
```

## Extensibilidad

### Añadir Tipo de Campo Personalizado
```php
class CPM_Field_Custom extends CPM_Field {
    public $type = 'custom';
    
    public function render_field($field, $value) {
        // Tu HTML aquí
    }
}
```

### Añadir Parámetro de Ubicación
```php
add_filter('cpm_location_params', function($params) {
    $params['custom_param'] = array(
        'label' => 'Mi Parámetro',
        'choices' => array(),
        'operators' => array('==', '!=')
    );
    return $params;
});
```

## Performance

### Optimizaciones Implementadas
1. ✅ Object caching para valores de campos
2. ✅ Transients para grupos activos
3. ✅ Lazy loading de clases con autoloader
4. ✅ Query única para obtener grupos
5. ✅ Minimización de llamadas a DB

### Optimizaciones Futuras
1. ⏳ Tabla personalizada para valores frecuentes
2. ⏳ Compilación de reglas de ubicación
3. ⏳ Agrupación de actualizaciones de meta
4. ⏳ Índices personalizados en BD

## Testing

### Checklist de Testing Manual
- [ ] Crear grupo de campos
- [ ] Añadir diferentes tipos de campos
- [ ] Configurar reglas de ubicación
- [ ] Guardar y verificar en entrada
- [ ] Probar API REST endpoints
- [ ] Verificar funciones públicas
- [ ] Exportar/Importar grupos
- [ ] Limpiar caché
- [ ] Desactivar/Activar plugin

## Próximos Pasos (Roadmap)

### Fase 1 - Completada ✅
- [x] Estructura base del plugin
- [x] CPTs y meta boxes
- [x] Tipos de campos básicos
- [x] Sistema de ubicaciones
- [x] API REST
- [x] Funciones públicas
- [x] Interfaz de administración

### Fase 2 - Pendiente
- [ ] Campos avanzados (Repeater, Flexible Content)
- [ ] Bloques de Gutenberg
- [ ] Importación/Exportación funcional
- [ ] Tests unitarios
- [ ] Documentación extendida

### Fase 3 - Futuro
- [ ] Page builders integration
- [ ] Herramienta de migración desde ACF
- [ ] Campos condicionales
- [ ] Validación avanzada
- [ ] Internacionalización completa

