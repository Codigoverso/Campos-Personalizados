# Guía de Instalación Rápida - Campos Personalizados

## ✅ Instalación Completada

El plugin **Campos Personalizados** ha sido creado exitosamente en:
```
/wp-content/plugins/campos-personalizados/
```

## 🚀 Activación del Plugin

1. Ve al panel de administración de WordPress
2. Navega a **Plugins** → **Plugins instalados**
3. Busca "Campos Personalizados"
4. Haz clic en **Activar**

## 📋 Verificación Post-Activación

Después de activar el plugin, verifica que:

- [x] Aparece el menú "Campos Personalizados" en el sidebar del admin
- [x] Puedes acceder a la página de administración
- [x] No hay errores de PHP en el log

## 🎯 Primeros Pasos

### 1. Crear tu primer Grupo de Campos

1. Ve a **Campos Personalizados** → **Añadir Nuevo**
2. Introduce un título (ej: "Información de Producto")
3. Haz clic en **"Añadir Campo"**
4. Configura el campo:
   - **Etiqueta**: Precio
   - **Nombre**: precio
   - **Tipo**: Número

### 2. Configurar Ubicación

En la caja "Ubicación":
1. Selecciona **"Tipo de entrada"** → **"es igual a"** → **"Producto"** (o el tipo que prefieras)
2. Publica el grupo de campos

### 3. Usar los Campos

Ahora cuando edites una entrada del tipo seleccionado, verás tus campos personalizados.

## 💻 Uso en tu Tema

### Mostrar un campo:
```php
<?php 
// Obtener valor
$precio = get_field('precio');
echo $precio;

// O mostrar directamente
the_field('precio');
?>
```

### Ejemplo completo en single.php:
```php
<?php
get_header();

while (have_posts()) {
    the_post();
    ?>
    <article>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
        
        <?php if (get_field('precio')) : ?>
            <div class="precio">
                <strong>Precio:</strong> <?php the_field('precio'); ?> €
            </div>
        <?php endif; ?>
    </article>
    <?php
}

get_footer();
?>
```

## 📚 Recursos Adicionales

- **README.md**: Documentación completa
- **ESTRUCTURA.md**: Arquitectura del plugin
- **ejemplos-uso.php**: 17 ejemplos de código
- **Herramientas**: Ve a Campos Personalizados → Herramientas

## 🔧 Tipos de Campos Disponibles

1. ✅ **Texto** - Campo de texto simple
2. ✅ **Área de texto** - Texto multilínea
3. ✅ **Número** - Números con validación
4. ✅ **Email** - Email con validación
5. ✅ **URL** - URLs con validación
6. ✅ **Select** - Lista desplegable
7. ✅ **Checkbox** - Casillas múltiples
8. ✅ **Radio** - Botones de radio
9. ✅ **True/False** - Interruptor
10. ✅ **Imagen** - Selector de imagen
11. ✅ **Archivo** - Selector de archivo
12. ✅ **Galería** - Múltiples imágenes
13. ✅ **WYSIWYG** - Editor visual

## 🌐 API REST

El plugin expone endpoints REST:

```bash
# Obtener todos los grupos de campos
GET /wp-json/cpm/v1/field-groups

# Obtener campos de una entrada
GET /wp-json/cpm/v1/fields/123

# Actualizar campos
POST /wp-json/cpm/v1/fields/123
Content-Type: application/json

{
  "precio": "29.99",
  "titulo_corto": "Mi título"
}
```

## 🐛 Solución de Problemas

### El plugin no aparece en la lista
- Verifica que la carpeta esté en `/wp-content/plugins/`
- Asegúrate de que los permisos son correctos

### Error al activar
- Verifica que tu PHP es 7.4 o superior
- Verifica que WordPress es 5.8 o superior
- Revisa el log de errores de PHP

### Los campos no aparecen
- Verifica las reglas de ubicación del grupo
- Asegúrate de que el grupo está publicado
- Limpia la caché desde Herramientas

## 📞 Soporte

Para soporte o consultas:
- Web: https://codigoverso.es
- Autor: Alejandro Gimeno Martin

## 📝 Changelog

### Versión 1.0.0
- Versión inicial
- 13 tipos de campos
- Sistema de ubicaciones condicionales
- REST API completa
- Interfaz de administración completa
- Sistema de caché integrado

## ✨ Próximas Características

- Campo Repeater (subcampos repetibles)
- Campo Flexible Content (layouts dinámicos)
- Bloques de Gutenberg
- Importación/Exportación JSON funcional
- Migración desde ACF

---

**¡Gracias por usar Campos Personalizados!** 🎉

