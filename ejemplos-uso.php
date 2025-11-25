<?php
/**
 * Ejemplos de uso del plugin Campos Personalizados
 *
 * Este archivo contiene ejemplos de cómo usar las funciones del plugin
 * en tus themes y plugins.
 *
 * @package Campos_Personalizados
 */

// NOTA: Este archivo es solo para referencia. No lo incluyas en tu código.

// ============================================================================
// EJEMPLO 1: Obtener y mostrar un campo de texto
// ============================================================================

// En single.php o cualquier template
if ( get_field( 'subtitulo' ) ) {
	echo '<h2>' . get_field( 'subtitulo' ) . '</h2>';
}

// También puedes usar the_field() para mostrar directamente
the_field( 'subtitulo' );

// ============================================================================
// EJEMPLO 2: Trabajar con campos de imagen
// ============================================================================

// Obtener ID de imagen
$imagen_id = get_field( 'imagen_principal' );
if ( $imagen_id ) {
	echo wp_get_attachment_image( $imagen_id, 'large' );
}

// Obtener URL de imagen
$imagen_url = wp_get_attachment_url( get_field( 'imagen_principal' ) );
if ( $imagen_url ) {
	echo '<img src="' . esc_url( $imagen_url ) . '" alt="" />';
}

// ============================================================================
// EJEMPLO 3: Trabajar con campos de selección
// ============================================================================

$color = get_field( 'color_preferido' );
if ( $color ) {
	echo '<div class="box ' . esc_attr( $color ) . '">';
	echo 'Color seleccionado: ' . esc_html( $color );
	echo '</div>';
}

// ============================================================================
// EJEMPLO 4: Trabajar con checkboxes
// ============================================================================

$opciones = get_field( 'opciones_seleccionadas' );
if ( $opciones && is_array( $opciones ) ) {
	echo '<ul>';
	foreach ( $opciones as $opcion ) {
		echo '<li>' . esc_html( $opcion ) . '</li>';
	}
	echo '</ul>';
}

// ============================================================================
// EJEMPLO 5: Trabajar con campos True/False
// ============================================================================

if ( get_field( 'mostrar_sidebar' ) ) {
	get_sidebar();
}

// ============================================================================
// EJEMPLO 6: Trabajar con galería de imágenes
// ============================================================================

$galeria_ids = get_field( 'galeria' );
if ( $galeria_ids ) {
	// Si es string, convertir a array
	if ( is_string( $galeria_ids ) ) {
		$galeria_ids = explode( ',', $galeria_ids );
	}

	echo '<div class="galeria">';
	foreach ( $galeria_ids as $imagen_id ) {
		echo wp_get_attachment_image( $imagen_id, 'medium' );
	}
	echo '</div>';
}

// ============================================================================
// EJEMPLO 7: Obtener todos los campos de una entrada
// ============================================================================

$todos_campos = get_fields();
if ( $todos_campos ) {
	foreach ( $todos_campos as $key => $value ) {
		echo '<div class="campo">';
		echo '<strong>' . esc_html( $key ) . ':</strong> ';
		echo esc_html( $value );
		echo '</div>';
	}
}

// ============================================================================
// EJEMPLO 8: Actualizar campos programáticamente
// ============================================================================

// Actualizar un campo
update_field( 'contador_visitas', 100 );

// Actualizar múltiples campos
$post_id = 123;
update_field( 'titulo_personalizado', 'Mi Título', $post_id );
update_field( 'descripcion_corta', 'Una descripción', $post_id );

// ============================================================================
// EJEMPLO 9: Verificar si un campo tiene valor
// ============================================================================

if ( has_field( 'video_url' ) ) {
	echo '<iframe src="' . esc_url( get_field( 'video_url' ) ) . '"></iframe>';
}

// ============================================================================
// EJEMPLO 10: Usar en un loop de WordPress
// ============================================================================

$args = array(
	'post_type' => 'producto',
	'posts_per_page' => 10,
);

$query = new WP_Query( $args );

if ( $query->have_posts() ) {
	while ( $query->have_posts() ) {
		$query->the_post();

		echo '<div class="producto">';
		the_title( '<h3>', '</h3>' );

		// Mostrar precio
		if ( get_field( 'precio' ) ) {
			echo '<p class="precio">' . get_field( 'precio' ) . ' €</p>';
		}

		// Mostrar imagen del producto
		$imagen = get_field( 'imagen_producto' );
		if ( $imagen ) {
			echo wp_get_attachment_image( $imagen, 'medium' );
		}

		echo '</div>';
	}
	wp_reset_postdata();
}

// ============================================================================
// EJEMPLO 11: Usar con WP REST API
// ============================================================================

// Obtener campos de una entrada vía REST API
// GET /wp-json/cpm/v1/fields/123

// Actualizar campos vía REST API
// POST /wp-json/cpm/v1/fields/123
// Body: { "subtitulo": "Nuevo subtítulo", "precio": "19.99" }

// ============================================================================
// EJEMPLO 12: Crear un shortcode con campos personalizados
// ============================================================================

function mi_shortcode_producto( $atts ) {
	$atts = shortcode_atts( array(
		'id' => get_the_ID(),
	), $atts );

	$precio = get_field( 'precio', $atts['id'] );
	$imagen = get_field( 'imagen_producto', $atts['id'] );

	ob_start();
	?>
	<div class="producto-shortcode">
		<?php if ( $imagen ) : ?>
			<?php echo wp_get_attachment_image( $imagen, 'thumbnail' ); ?>
		<?php endif; ?>
		<?php if ( $precio ) : ?>
			<span class="precio"><?php echo esc_html( $precio ); ?> €</span>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'producto', 'mi_shortcode_producto' );

// Uso: [producto id="123"]

// ============================================================================
// EJEMPLO 13: Usar con Gutenberg
// ============================================================================

// Los campos aparecerán automáticamente en el editor de bloques
// cuando edites una entrada que coincida con las reglas de ubicación

// ============================================================================
// EJEMPLO 14: Añadir filtros personalizados
// ============================================================================

// Formatear valor antes de mostrarlo
add_filter( 'cpm_format_value', function( $value, $field_key, $post_id ) {
	// Añadir símbolo de euro a campos de precio
	if ( $field_key === 'precio' ) {
		return $value . ' €';
	}
	return $value;
}, 10, 3 );

// ============================================================================
// EJEMPLO 15: Usar en widgets
// ============================================================================

class Mi_Widget extends WP_Widget {

	public function widget( $args, $instance ) {
		$post_id = $instance['post_id'];

		echo $args['before_widget'];

		$titulo = get_field( 'titulo_widget', $post_id );
		if ( $titulo ) {
			echo $args['before_title'] . $titulo . $args['after_title'];
		}

		$contenido = get_field( 'contenido_widget', $post_id );
		if ( $contenido ) {
			echo wpautop( $contenido );
		}

		echo $args['after_widget'];
	}
}

// ============================================================================
// EJEMPLO 16: Uso avanzado - Guardar campos al crear una entrada
// ============================================================================

function crear_entrada_con_campos() {
	// Crear la entrada
	$post_id = wp_insert_post( array(
		'post_title'   => 'Mi nueva entrada',
		'post_content' => 'Contenido de la entrada',
		'post_status'  => 'publish',
		'post_type'    => 'post',
	) );

	if ( $post_id ) {
		// Añadir campos personalizados
		update_field( 'subtitulo', 'Un subtítulo genial', $post_id );
		update_field( 'precio', '29.99', $post_id );
		update_field( 'mostrar_sidebar', true, $post_id );
	}
}

// ============================================================================
// EJEMPLO 17: Clonar campos de una entrada a otra
// ============================================================================

function clonar_campos( $origen_id, $destino_id ) {
	$campos = get_fields( $origen_id );

	if ( $campos ) {
		foreach ( $campos as $key => $value ) {
			update_field( $key, $value, $destino_id );
		}
	}
}

// Uso
// clonar_campos( 123, 456 ); // Clona campos de entrada 123 a 456

?>

