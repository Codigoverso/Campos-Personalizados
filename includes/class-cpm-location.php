<?php
/**
 * Location rules management
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Location class
 */
class CPM_Location {

	/**
	 * Available location parameters
	 *
	 * @var array
	 */
	private $location_params = array();

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->init_location_params();
	}

	/**
	 * Initialize available location parameters
	 */
	private function init_location_params() {
		$this->location_params = array(
			'post_type' => array(
				'label'    => __( 'Tipo de entrada', 'campos-personalizados' ),
				'choices'  => $this->get_post_types(),
				'operators' => array( '==', '!=' ),
			),
			'post_template' => array(
				'label'    => __( 'Plantilla de página', 'campos-personalizados' ),
				'choices'  => $this->get_page_templates(),
				'operators' => array( '==', '!=' ),
			),
			'post_category' => array(
				'label'    => __( 'Categoría', 'campos-personalizados' ),
				'choices'  => $this->get_taxonomy_terms( 'category' ),
				'operators' => array( '==', '!=' ),
			),
			'user_role' => array(
				'label'    => __( 'Rol de usuario', 'campos-personalizados' ),
				'choices'  => $this->get_user_roles(),
				'operators' => array( '==', '!=' ),
			),
		);

		// Allow filtering
		$this->location_params = apply_filters( 'cpm_location_params', $this->location_params );
	}

	/**
	 * Match location rules
	 *
	 * @param array $rules Location rules.
	 * @return bool Whether rules match
	 */
	public function match_rules( $rules ) {
		if ( empty( $rules ) || ! is_array( $rules ) ) {
			return false;
		}

		// Rules are in OR groups (any group can match)
		foreach ( $rules as $group ) {
			if ( $this->match_rule_group( $group ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Match a rule group (AND logic)
	 *
	 * @param array $group Rule group.
	 * @return bool Whether group matches
	 */
	private function match_rule_group( $group ) {
		if ( empty( $group ) || ! is_array( $group ) ) {
			return false;
		}

		// All rules in group must match
		foreach ( $group as $rule ) {
			if ( ! $this->match_rule( $rule ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Match a single rule
	 *
	 * @param array $rule Rule configuration.
	 * @return bool Whether rule matches
	 */
	private function match_rule( $rule ) {
		$param    = $rule['param'] ?? '';
		$operator = $rule['operator'] ?? '==';
		$value    = $rule['value'] ?? '';

		$current_value = $this->get_current_value( $param );

		return $this->compare_values( $current_value, $operator, $value );
	}

	/**
	 * Get current value for a parameter
	 *
	 * @param string $param Parameter name.
	 * @return mixed Current value
	 */
	private function get_current_value( $param ) {
		global $post;

		switch ( $param ) {
			case 'post_type':
				return get_post_type();

			case 'post_template':
				if ( $post ) {
					return get_page_template_slug( $post->ID );
				}
				return '';

			case 'post_category':
				if ( $post ) {
					$categories = wp_get_post_categories( $post->ID );
					return $categories;
				}
				return array();

			case 'user_role':
				$user = wp_get_current_user();
				return $user->roles;

			default:
				return apply_filters( 'cpm_location_get_current_value', '', $param );
		}
	}

	/**
	 * Compare values with operator
	 *
	 * @param mixed  $current_value Current value.
	 * @param string $operator Comparison operator.
	 * @param mixed  $rule_value Rule value.
	 * @return bool Comparison result
	 */
	private function compare_values( $current_value, $operator, $rule_value ) {
		switch ( $operator ) {
			case '==':
				if ( is_array( $current_value ) ) {
					return in_array( $rule_value, $current_value );
				}
				return $current_value == $rule_value;

			case '!=':
				if ( is_array( $current_value ) ) {
					return ! in_array( $rule_value, $current_value );
				}
				return $current_value != $rule_value;

			case 'contains':
				if ( is_string( $current_value ) ) {
					return strpos( $current_value, $rule_value ) !== false;
				}
				return false;

			default:
				return apply_filters( 'cpm_location_compare_values', false, $current_value, $operator, $rule_value );
		}
	}

	/**
	 * Get available post types
	 *
	 * @return array Post types
	 */
	private function get_post_types() {
		$post_types = get_post_types( array( 'public' => true ), 'objects' );
		$choices    = array();

		foreach ( $post_types as $post_type ) {
			if ( $post_type->name !== 'attachment' ) {
				$choices[ $post_type->name ] = $post_type->label;
			}
		}

		return $choices;
	}

	/**
	 * Get page templates
	 *
	 * @return array Page templates
	 */
	private function get_page_templates() {
		$templates = wp_get_theme()->get_page_templates();
		$choices   = array( '' => __( 'Plantilla por defecto', 'campos-personalizados' ) );

		foreach ( $templates as $file => $name ) {
			$choices[ $file ] = $name;
		}

		return $choices;
	}

	/**
	 * Get taxonomy terms
	 *
	 * @param string $taxonomy Taxonomy name.
	 * @return array Terms
	 */
	private function get_taxonomy_terms( $taxonomy ) {
		$terms   = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) );
		$choices = array();

		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$choices[ $term->term_id ] = $term->name;
			}
		}

		return $choices;
	}

	/**
	 * Get user roles
	 *
	 * @return array User roles
	 */
	private function get_user_roles() {
		global $wp_roles;

		if ( ! isset( $wp_roles ) ) {
			$wp_roles = new WP_Roles();
		}

		$choices = array();
		foreach ( $wp_roles->roles as $role => $details ) {
			$choices[ $role ] = $details['name'];
		}

		return $choices;
	}

	/**
	 * Get location parameters
	 *
	 * @return array Location parameters
	 */
	public function get_location_params() {
		return $this->location_params;
	}
}

