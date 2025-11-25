# Changelog - Campos Personalizados

Todos los cambios notables en este proyecto serán documentados en este archivo.

El formato está basado en [Keep a Changelog](https://keepachangelog.com/es/1.0.0/),
y este proyecto se adhiere a [Semantic Versioning](https://semver.org/lang/es/).

## [1.0.0] - 2024-11-25

### Añadido - Versión Inicial

#### Core
- Sistema de plugin completo con arquitectura MVC
- Patrón Singleton para clase principal
- Autoloader automático para clases
- Sistema de constantes del plugin
- Hooks de activación y desactivación

#### Custom Post Types
- CPT `cpm_field_group` para gestión de grupos
- Meta boxes personalizadas para configuración
- Sistema de capacidades y permisos

#### Tipos de Campos (13 tipos)
- Campo de texto simple
- Campo de área de texto (textarea)
- Campo numérico con validación
- Campo de email con validación
- Campo de URL con validación
- Campo selector (select) con opciones
- Campo de casillas de verificación (checkbox)
- Campo de botones de radio (radio)
- Campo True/False (interruptor)
- Campo de imagen con Media Library
- Campo de archivo con Media Library
- Campo de galería de imágenes
- Campo WYSIWYG (editor visual)

#### Sistema de Ubicaciones
- Reglas condicionales para mostrar campos
- Operadores: `==`, `!=`
- Parámetros disponibles:
  - Tipo de entrada (post_type)
  - Plantilla de página (post_template)
  - Categoría (post_category)
  - Rol de usuario (user_role)
- Lógica AND/OR para combinar reglas
- Sistema extensible para añadir parámetros

#### Interfaz de Administración
- Menú principal "Campos Personalizados"
- Constructor visual de campos con drag & drop
- Editor de reglas de ubicación
- Configuración de grupos de campos
- Página de herramientas
- Integración con WordPress Media Library
- Estilos CSS personalizados
- JavaScript interactivo

#### API REST (6 endpoints)
- `GET /wp-json/cpm/v1/field-groups` - Listar todos los grupos
- `GET /wp-json/cpm/v1/field-groups/{id}` - Obtener un grupo específico
- `GET /wp-json/cpm/v1/fields/{post_id}` - Obtener campos de una entrada
- `POST /wp-json/cpm/v1/fields/{post_id}` - Actualizar múltiples campos
- `GET /wp-json/cpm/v1/fields/{post_id}/{field_key}` - Obtener campo específico
- `POST /wp-json/cpm/v1/fields/{post_id}/{field_key}` - Actualizar campo específico

#### API Pública (13 funciones)
- `get_field()` - Obtener valor de campo
- `the_field()` - Mostrar valor de campo
- `update_field()` - Actualizar campo
- `delete_field()` - Eliminar campo
- `get_fields()` - Obtener todos los campos
- `has_field()` - Verificar si campo tiene valor
- `get_field_object()` - Obtener configuración de campo
- `have_rows()` - Verificar filas en repetidor (preparado)
- `the_row()` - Iterar filas de repetidor (preparado)
- `get_sub_field()` - Obtener sub-campo (preparado)
- `the_sub_field()` - Mostrar sub-campo (preparado)
- `get_row_index()` - Obtener índice de fila (preparado)
- `reset_rows()` - Resetear iterador (preparado)

#### Sistema de Base de Datos
- Almacenamiento en postmeta de WordPress
- Tabla personalizada `wp_cpm_values` creada (para futuro)
- Operaciones CRUD completas
- Sanitización automática por tipo de campo

#### Sistema de Caché
- Object Cache de WordPress
- Transients para grupos activos
- Duración: 1 hora (3600 segundos)
- Función de limpieza manual en herramientas

#### Documentación
- README.md completo con ejemplos
- ESTRUCTURA.md con arquitectura detallada
- INSTALACION.md con guía paso a paso
- ejemplos-uso.php con 17 ejemplos de código
- PHPDoc en todas las clases y métodos

#### Herramientas
- Página de herramientas en admin
- Exportar grupos (preparado)
- Importar grupos (preparado)
- Limpiar caché funcional
- Información del sistema

#### Seguridad
- Verificación de ABSPATH en todos los archivos
- Nonces en formularios
- Verificación de permisos
- Sanitización de entradas
- Escape de salidas
- Validación de tipos de datos

#### Performance
- Carga perezosa de clases (lazy loading)
- Caché de consultas frecuentes
- Minimización de queries a BD
- Assets solo en páginas necesarias

#### Compatibilidad
- WordPress 5.8+
- PHP 7.4+
- MySQL 5.6+
- Multisite compatible

### Filtros y Hooks

#### Filtros Añadidos
- `cpm_format_value` - Formatear valor antes de mostrar
- `cpm_location_params` - Añadir parámetros de ubicación
- `cpm_location_compare_values` - Comparación personalizada
- `cpm_location_get_current_value` - Valor actual personalizado
- `register_post_type_args` - Modificar args del CPT

#### Actions Añadidos
- `plugins_loaded` - Inicialización del plugin
- `init` - Registro de CPTs y carga de traducciones
- `admin_menu` - Menús de administración
- `admin_enqueue_scripts` - Assets del admin
- `add_meta_boxes` - Meta boxes dinámicas
- `save_post` - Guardado de campos
- `rest_api_init` - Endpoints REST

### Assets

#### CSS
- admin.css (7KB) - Estilos completos del admin
- Responsive design
- Compatibilidad con tema de WordPress

#### JavaScript
- admin.js (13KB) - Funcionalidad completa del admin
- Constructor visual de campos
- Editor de ubicaciones
- Integración con Media Library
- Sortable para reordenar campos
- Validación de formularios

### Estructura de Archivos
```
campos-personalizados/
├── campos-personalizados.php (2KB)
├── README.md (5KB)
├── ESTRUCTURA.md (8KB)
├── INSTALACION.md (3KB)
├── CHANGELOG.md (este archivo)
├── ejemplos-uso.php (6KB)
├── includes/ (11 archivos, 50KB)
│   ├── api/ (1 archivo, 6KB)
│   ├── blocks/ (vacío, preparado)
│   └── fields/ (13 archivos, 15KB)
├── assets/
│   ├── css/ (1 archivo, 7KB)
│   ├── js/ (1 archivo, 13KB)
│   └── blocks/ (vacío, preparado)
├── templates/admin/ (4 archivos, 8KB)
└── languages/ (vacío, preparado)
```

**Total**: ~120KB de código PHP, CSS y JS

### Líneas de Código
- PHP: ~3,000 líneas
- JavaScript: ~450 líneas
- CSS: ~350 líneas
- Markdown: ~1,000 líneas

### Clases Creadas
1. `CPM` - Clase principal
2. `CPM_Activator` - Activación
3. `CPM_Deactivator` - Desactivación
4. `CPM_Database` - Base de datos
5. `CPM_Post_Types` - CPTs
6. `CPM_Field_Group` - Grupos de campos
7. `CPM_Field` - Campo base (abstracta)
8. `CPM_Location` - Ubicaciones
9. `CPM_Admin` - Administración
10. `CPM_Rest_API` - REST API
11-23. `CPM_Field_*` - 13 clases de campos

**Total**: 23 clases PHP

## [Unreleased] - Próximas versiones

### Planificado para v1.1.0
- [ ] Campo Repeater funcional
- [ ] Campo Flexible Content
- [ ] Importación/Exportación JSON funcional
- [ ] Migración desde ACF
- [ ] Tests unitarios

### Planificado para v1.2.0
- [ ] Bloques de Gutenberg
- [ ] Campo Date Picker con librería
- [ ] Campo Color Picker nativo
- [ ] Campo de relaciones (Relationship)
- [ ] Campo de taxonomías

### Planificado para v1.3.0
- [ ] Integración con Elementor
- [ ] Integración con Beaver Builder
- [ ] Campos condicionales
- [ ] Validación avanzada
- [ ] Máscaras de entrada

### Ideas para Futuro
- [ ] Constructor visual de formularios
- [ ] Exportar campos a código PHP
- [ ] Panel de estadísticas
- [ ] Campos calculados
- [ ] Historial de cambios
- [ ] Revisiones de campos

---

## Notas de la Versión

### v1.0.0 - Release Notes

Esta es la primera versión estable del plugin Campos Personalizados. Incluye todas las funcionalidades básicas necesarias para gestionar campos personalizados en WordPress de manera profesional.

#### Lo que funciona perfecto
✅ Creación y gestión de grupos de campos
✅ 13 tipos de campos diferentes
✅ Sistema de ubicaciones condicionales
✅ API REST completa
✅ Funciones para desarrolladores
✅ Interfaz de administración intuitiva
✅ Sistema de caché
✅ Documentación completa

#### Lo que está preparado pero pendiente
⏳ Campos Repeater y Flexible Content
⏳ Bloques de Gutenberg
⏳ Importación/Exportación funcional
⏳ Tests unitarios

#### Limitaciones conocidas
- No incluye campos condicionales (mostrar/ocultar basado en otros campos)
- No incluye validación avanzada con regex personalizado
- No incluye integración con page builders (planificado para v1.3)

#### Notas de migración desde ACF
Si vienes desde ACF, ten en cuenta:
- Las funciones tienen los mismos nombres
- La estructura de datos es compatible
- No es necesario migrar, puedes usar ambos plugins
- En v1.1 habrá herramienta de importación desde ACF

---

**Autor**: Alejandro Gimeno Martin  
**Web**: https://codigoverso.es  
**Licencia**: GPL v2 or later  
**Versión de WordPress**: 5.8+  
**Versión de PHP**: 7.4+

