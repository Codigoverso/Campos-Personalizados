# Solución de Problemas - Campos Personalizados

## ✅ Problema Resuelto: Warning "Cannot modify header information"

### Descripción del Error

```
Warning: Cannot modify header information - headers already sent by 
(output started at /wp-includes/fonts/class-wp-font-face.php:121) 
in /wp-includes/pluggable.php on line 1450
```

### Causa

El error se producía porque la función `render_field_groups_page()` en la clase `CPM_Admin` intentaba hacer un `wp_redirect()` después de que WordPress ya había enviado headers HTTP.

### Solución Aplicada

Se ha eliminado el redirect y ahora el menú principal del plugin apunta directamente al listado de Custom Post Types de WordPress:

**Antes:**
```php
add_menu_page(
    'Campos Personalizados',
    'Campos Personalizados',
    'manage_options',
    'cpm-field-groups',  // Slug personalizado
    array( $this, 'render_field_groups_page' ),  // Función que hacía redirect
    'dashicons-list-view',
    58
);
```

**Después:**
```php
add_menu_page(
    'Campos Personalizados',
    'Campos Personalizados',
    'manage_options',
    'edit.php?post_type=cpm_field_group',  // URL directa al CPT
    '',  // Sin callback
    'dashicons-list-view',
    58
);
```

### Verificación

Para verificar que el problema está resuelto:

1. Ve al panel de administración de WordPress
2. Haz clic en **"Campos Personalizados"** en el menú lateral
3. Ya NO deberías ver el warning
4. Deberías ver directamente el listado de grupos de campos

---

## Otros Problemas Comunes

### El plugin no aparece en el menú

**Causa:** Permisos de usuario o plugin no activado

**Solución:**
1. Verifica que el usuario tenga la capacidad `manage_options` (administrador)
2. Verifica que el plugin esté activado en Plugins → Plugins instalados

### Los campos no se muestran al editar una entrada

**Causa:** Reglas de ubicación mal configuradas

**Solución:**
1. Ve a Campos Personalizados → Edita el grupo de campos
2. Verifica las reglas de ubicación
3. Asegúrate de que coincidan con el tipo de entrada que estás editando
4. Guarda el grupo de campos

### Error "Class not found"

**Causa:** Problema con el autoloader

**Solución:**
1. Verifica que todos los archivos estén en su lugar
2. Desactiva y reactiva el plugin
3. Limpia la caché desde Herramientas

### Los estilos o JavaScript no se cargan

**Causa:** Assets no encolados correctamente

**Solución:**
1. Limpia la caché del navegador (Ctrl+Shift+R o Cmd+Shift+R)
2. Verifica que los archivos existan en `/assets/css/` y `/assets/js/`
3. Verifica los permisos de lectura de los archivos

### Error al guardar campos

**Causa:** Nonce inválido o problema de permisos

**Solución:**
1. Cierra sesión y vuelve a iniciarla
2. Desactiva otros plugins para detectar conflictos
3. Verifica que tengas permisos de escritura en la base de datos

### La caché no se limpia

**Causa:** Object cache persistente (Redis, Memcached)

**Solución:**
1. Ve a Campos Personalizados → Herramientas
2. Haz clic en "Limpiar Caché"
3. Si usas caché externo, límpialo también desde su panel

---

## Limpieza Completa

Si necesitas hacer una limpieza completa del plugin:

### 1. Limpiar Caché
```
Campos Personalizados → Herramientas → Limpiar Caché
```

### 2. Desactivar y Reactivar
```
Plugins → Desactivar "Campos Personalizados"
Plugins → Activar "Campos Personalizados"
```

### 3. Limpiar desde Base de Datos (CUIDADO)

⚠️ **ADVERTENCIA:** Esto eliminará todos tus grupos de campos y datos.

```sql
-- Eliminar grupos de campos
DELETE FROM wp_posts WHERE post_type = 'cpm_field_group';
DELETE FROM wp_postmeta WHERE post_id IN (
    SELECT ID FROM wp_posts WHERE post_type = 'cpm_field_group'
);

-- Limpiar opciones
DELETE FROM wp_options WHERE option_name LIKE 'cpm_%';

-- Limpiar transients
DELETE FROM wp_options WHERE option_name LIKE '_transient_cpm_%';
DELETE FROM wp_options WHERE option_name LIKE '_transient_timeout_cpm_%';
```

---

## Debugging

### Activar modo Debug de WordPress

En `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Los errores se guardarán en `/wp-content/debug.log`

### Verificar que el plugin se carga

Añade esto temporalmente en el archivo principal:

```php
add_action('init', function() {
    error_log('Plugin Campos Personalizados cargado correctamente');
});
```

Revisa el log para ver el mensaje.

### Verificar que las clases se cargan

```php
add_action('init', function() {
    $classes = array(
        'CPM',
        'CPM_Admin',
        'CPM_Database',
        'CPM_Field_Group',
    );
    
    foreach ($classes as $class) {
        if (!class_exists($class)) {
            error_log("Clase no encontrada: $class");
        }
    }
});
```

---

## Compatibilidad

### WordPress
- **Versión mínima:** 5.8
- **Versión recomendada:** 6.0+
- **Probado hasta:** 6.4

### PHP
- **Versión mínima:** 7.4
- **Versión recomendada:** 8.0+
- **Extensiones requeridas:** json, mbstring

### MySQL
- **Versión mínima:** 5.6
- **Versión recomendada:** 8.0+

### Temas
- Compatible con cualquier tema que siga los estándares de WordPress
- Probado con:
  - Twenty Twenty-Four
  - Twenty Twenty-Three
  - GeneratePress
  - Astra

### Plugins Conocidos Compatibles
- ✅ Yoast SEO
- ✅ WooCommerce
- ✅ Contact Form 7
- ✅ Jetpack
- ✅ Wordfence

### Plugins con Posibles Conflictos
- ⚠️ Advanced Custom Fields (usar solo uno)
- ⚠️ Pods (puede causar conflictos de nombres)
- ⚠️ Meta Box (puede causar conflictos)

---

## Reportar Problemas

Si encuentras un problema que no está aquí:

1. Activa WP_DEBUG y revisa el log
2. Desactiva otros plugins para aislar el problema
3. Cambia al tema por defecto de WordPress
4. Si el problema persiste, contacta al soporte

**Información a incluir al reportar:**
- Versión de WordPress
- Versión de PHP
- Versión del plugin
- Mensaje de error completo
- Pasos para reproducir el problema

---

## Contacto

**Web:** https://codigoverso.es  
**Autor:** Alejandro Gimeno Martin

---

**Última actualización:** 25 de noviembre de 2025

