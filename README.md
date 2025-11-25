# Campos Personalizados

Una solución completa de campos personalizados para WordPress, similar a Advanced Custom Fields.

## Descripción

Campos Personalizados te permite crear y gestionar campos personalizados con una interfaz intuitiva. Añade campos personalizados a tus entradas, páginas y tipos de contenido personalizados.

## Características

- ✅ Interfaz de administración intuitiva
- ✅ Múltiples tipos de campos (texto, textarea, número, email, select, checkbox, imagen, etc.)
- ✅ Sistema de ubicaciones condicionales
- ✅ API REST completa
- ✅ Funciones de API para desarrolladores
- ✅ Soporte para WordPress Media Library
- ✅ Sistema de caché integrado
- ✅ Totalmente traducible

## Tipos de Campos Disponibles

1. **Texto** - Campo de texto simple
2. **Área de texto** - Campo de texto multilínea
3. **Número** - Campo numérico con validación
4. **Email** - Campo de email con validación
5. **Select** - Lista desplegable
6. **Checkbox** - Casillas de verificación múltiples
7. **True/False** - Interruptor de verdadero/falso
8. **Imagen** - Selector de imagen con Media Library

## Instalación

1. Sube la carpeta `campos-personalizados` al directorio `/wp-content/plugins/`
2. Activa el plugin desde el menú 'Plugins' en WordPress
3. Ve a 'Campos Personalizados' para crear tu primer grupo de campos

## Uso Básico

### Crear un Grupo de Campos

1. Ve a **Campos Personalizados > Añadir Nuevo**
2. Añade un título para tu grupo
3. Añade campos usando el botón "Añadir Campo"
4. Configura las reglas de ubicación para definir dónde aparecerán los campos
5. Publica el grupo de campos

### API para Desarrolladores

#### Obtener valor de un campo

```php
$value = get_field('nombre_campo');
$value = get_field('nombre_campo', $post_id);
```

#### Mostrar valor de un campo

```php
the_field('nombre_campo');
the_field('nombre_campo', $post_id);
```

#### Actualizar valor de un campo

```php
update_field('nombre_campo', $nuevo_valor);
update_field('nombre_campo', $nuevo_valor, $post_id);
```

#### Obtener todos los campos de una entrada

```php
$fields = get_fields();
$fields = get_fields($post_id);
```

#### Verificar si un campo tiene valor

```php
if (has_field('nombre_campo')) {
    // El campo tiene valor
}
```

#### Trabajar con campos repetidores

```php
if (have_rows('nombre_repetidor')) {
    while (the_row()) {
        $valor = get_sub_field('sub_campo');
    }
}
```

### REST API

El plugin expone los siguientes endpoints REST:

```
GET /wp-json/cpm/v1/field-groups
GET /wp-json/cpm/v1/field-groups/{id}
GET /wp-json/cpm/v1/fields/{post_id}
POST /wp-json/cpm/v1/fields/{post_id}
GET /wp-json/cpm/v1/fields/{post_id}/{field_key}
POST /wp-json/cpm/v1/fields/{post_id}/{field_key}
```

### Ejemplo de uso en temas

```php
<?php
// En single.php o cualquier template
if (have_posts()) {
    while (have_posts()) {
        the_post();
        
        // Título y contenido normales
        the_title();
        the_content();
        
        // Mostrar campos personalizados
        if (get_field('subtitulo')) {
            echo '<h2>' . get_field('subtitulo') . '</h2>';
        }
        
        $imagen = get_field('imagen_destacada');
        if ($imagen) {
            echo '<img src="' . wp_get_attachment_url($imagen) . '" />';
        }
        
        // Todos los campos
        $todos_campos = get_fields();
        foreach ($todos_campos as $key => $value) {
            echo '<p>' . $key . ': ' . $value . '</p>';
        }
    }
}
?>
```

## Reglas de Ubicación

Las reglas de ubicación determinan dónde aparecerán tus campos personalizados. Puedes usar:

- **Tipo de entrada** - Posts, Páginas, CPTs
- **Plantilla de página** - Plantillas específicas
- **Categoría** - Categorías específicas
- **Rol de usuario** - Basado en el rol del usuario actual

Las reglas pueden combinarse con lógica AND (y) y OR (o).

## Hooks y Filtros

### Filtros disponibles

```php
// Modificar valor antes de mostrarlo
add_filter('cpm_format_value', function($value, $field_key, $post_id) {
    // Tu código aquí
    return $value;
}, 10, 3);

// Añadir parámetros de ubicación personalizados
add_filter('cpm_location_params', function($params) {
    $params['custom_param'] = array(
        'label' => 'Mi Parámetro',
        'choices' => array(),
        'operators' => array('==', '!=')
    );
    return $params;
});
```

## Herramientas

El plugin incluye una página de herramientas con:

- Exportar grupos de campos como JSON
- Importar grupos de campos desde JSON
- Limpiar caché del plugin
- Información del sistema

## Requisitos

- WordPress 5.8 o superior
- PHP 7.4 o superior
- MySQL 5.6 o superior

## Soporte

Para soporte, visita [https://codigoverso.es](https://codigoverso.es)

## Licencia

Este plugin está licenciado bajo GPL v2 o posterior.

## Autor

**Alejandro Gimeno Martin**
- Web: [https://codigoverso.es](https://codigoverso.es)

## Changelog

### 1.0.0
- Versión inicial
- Tipos de campos básicos
- Sistema de ubicaciones
- REST API
- Funciones de API para desarrolladores

