<?php
/**
 * Elementor 3D Model Viewer widget.
 *
 * @package Elementor3DModelViewer
 */

namespace Elementor3DModelViewer\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Plugin;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Elementor model-viewer widget.
 */
class Model_Viewer_Widget extends Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'e3dmv-model-viewer';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( '3D Model Viewer', 'elementor-3d-model-viewer' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-media-carousel';
	}

	/**
	 * Widget category.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Widget search keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( '3d', 'model', 'glb', 'viewer', 'model-viewer' );
	}

	/**
	 * Widget script dependencies.
	 *
	 * @return array
	 */
	public function get_script_depends() {
		return array( 'e3dmv-model-viewer', 'e3dmv-frontend' );
	}

	/**
	 * Widget style dependencies.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'e3dmv-frontend' );
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	/**
	 * Register model content controls.
	 *
	 * @return void
	 */
	private function register_content_controls() {
		$this->start_controls_section(
			'section_model',
			array(
				'label' => esc_html__( '3D Model', 'elementor-3d-model-viewer' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'model_url',
			array(
				'label'       => esc_html__( 'GLB Model', 'elementor-3d-model-viewer' ),
				'type'        => Controls_Manager::MEDIA,
				'media_types' => array( 'application' ),
				'description' => esc_html__( 'Upload a single .glb model file or enter its URL.', 'elementor-3d-model-viewer' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'poster',
			array(
				'label'   => esc_html__( 'Poster Image', 'elementor-3d-model-viewer' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'alt_text',
			array(
				'label'       => esc_html__( 'Alt Text', 'elementor-3d-model-viewer' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '3D model', 'elementor-3d-model-viewer' ),
				'placeholder' => esc_html__( 'Describe the 3D model', 'elementor-3d-model-viewer' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_responsive_control(
			'model_width',
			array(
				'label'      => esc_html__( 'Width', 'elementor-3d-model-viewer' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'vw' ),
				'range'      => array(
					'px' => array(
						'min' => 100,
						'max' => 2000,
					),
					'%'  => array(
						'min' => 10,
						'max' => 100,
					),
					'vw' => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'  => array(
					'{{WRAPPER}} .e3dmv-model' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'model_height',
			array(
				'label'      => esc_html__( 'Height', 'elementor-3d-model-viewer' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array(
						'min' => 150,
						'max' => 1200,
					),
					'vh' => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 500,
				),
				'selectors'  => array(
					'{{WRAPPER}} .e3dmv-model' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'model_background',
			array(
				'label'     => esc_html__( 'Background Color', 'elementor-3d-model-viewer' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#f5f5f5',
				'selectors' => array(
					'{{WRAPPER}} .e3dmv-model' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'transparent_background!' => 'yes',
				),
			)
		);

		$this->add_control(
			'transparent_background',
			array(
				'label'        => esc_html__( 'Transparent Background', 'elementor-3d-model-viewer' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'elementor-3d-model-viewer' ),
				'label_off'    => esc_html__( 'No', 'elementor-3d-model-viewer' ),
				'return_value' => 'yes',
				'default'      => '',
				'selectors'    => array(
					'{{WRAPPER}} .e3dmv-model' => 'background-color: transparent !important;',
				),
			)
		);

		$this->add_responsive_control(
			'model_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'elementor-3d-model-viewer' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .e3dmv-model' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'auto_rotate',
			array(
				'label'        => esc_html__( 'Auto Rotate', 'elementor-3d-model-viewer' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'elementor-3d-model-viewer' ),
				'label_off'    => esc_html__( 'No', 'elementor-3d-model-viewer' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'camera_controls',
			array(
				'label'        => esc_html__( 'Camera Controls', 'elementor-3d-model-viewer' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'disable_zoom',
			array(
				'label'        => esc_html__( 'Disable Zoom', 'elementor-3d-model-viewer' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'camera_controls' => 'yes',
				),
			)
		);

		$this->add_control(
			'shadow_intensity',
			array(
				'label'   => esc_html__( 'Shadow Intensity', 'elementor-3d-model-viewer' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array(
					'' => array(
						'min'  => 0,
						'max'  => 3,
						'step' => 0.1,
					),
				),
				'default' => array( 'size' => 1 ),
			)
		);

		$this->add_control(
			'exposure',
			array(
				'label'   => esc_html__( 'Exposure', 'elementor-3d-model-viewer' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array(
					'' => array(
						'min'  => 0,
						'max'  => 2,
						'step' => 0.1,
					),
				),
				'default' => array( 'size' => 1 ),
			)
		);

		$this->add_control(
			'environment_image',
			array(
				'label'   => esc_html__( 'Environment Image', 'elementor-3d-model-viewer' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'neutral',
				'options' => array(
					'neutral' => esc_html__( 'Neutral', 'elementor-3d-model-viewer' ),
					'legacy'  => esc_html__( 'Legacy', 'elementor-3d-model-viewer' ),
					'custom'  => esc_html__( 'Custom URL', 'elementor-3d-model-viewer' ),
				),
			)
		);

		$this->add_control(
			'custom_environment_url',
			array(
				'label'       => esc_html__( 'Custom Environment URL', 'elementor-3d-model-viewer' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://example.com/environment.hdr',
				'dynamic'     => array( 'active' => true ),
				'condition'   => array(
					'environment_image' => 'custom',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register style controls.
	 *
	 * @return void
	 */
	private function register_style_controls() {
		$this->start_controls_section(
			'section_wrapper_style',
			array(
				'label' => esc_html__( 'Wrapper', 'elementor-3d-model-viewer' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'wrapper_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .e3dmv-wrapper',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'wrapper_border',
				'selector' => '{{WRAPPER}} .e3dmv-wrapper',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .e3dmv-wrapper',
			)
		);

		$this->add_responsive_control(
			'wrapper_padding',
			array(
				'label'      => esc_html__( 'Padding', 'elementor-3d-model-viewer' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .e3dmv-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'elementor-3d-model-viewer' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .e3dmv-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'style_model_height',
			array(
				'label'      => esc_html__( 'Model Height', 'elementor-3d-model-viewer' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array(
						'min' => 150,
						'max' => 1200,
					),
					'vh' => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .e3dmv-model' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output.
	 *
	 * @return void
	 */
	protected function render() {
		$settings  = $this->get_settings_for_display();
		$model_url = $this->get_media_url( $settings, 'model_url' );

		if ( empty( $model_url ) ) {
			if ( $this->is_elementor_editor() ) {
				echo '<div class="e3dmv-placeholder elementor-alert elementor-alert-info">';
				echo esc_html__( 'Choose a GLB model to preview the 3D Model Viewer.', 'elementor-3d-model-viewer' );
				echo '</div>';
			}
			return;
		}

		$wrapper_classes = array( 'e3dmv-wrapper' );

		$attributes = array(
			'class'            => 'e3dmv-model',
			'src'              => $model_url,
			'alt'              => sanitize_text_field( $settings['alt_text'] ?? '' ),
			'loading'          => 'eager',
			'reveal'           => 'auto',
			'shadow-intensity' => $this->sanitize_float( $settings['shadow_intensity']['size'] ?? 1, 0, 3, 1 ),
			'exposure'         => $this->sanitize_float( $settings['exposure']['size'] ?? 1, 0, 2, 1 ),
		);

		$poster_url = $this->get_media_url( $settings, 'poster' );
		if ( $poster_url ) {
			$attributes['poster'] = $poster_url;
		}

		$environment_image = $this->get_environment_image( $settings );
		if ( $environment_image ) {
			$attributes['environment-image'] = $environment_image;
		}

		$boolean_attributes = array();

		if ( 'yes' === ( $settings['auto_rotate'] ?? '' ) ) {
			$boolean_attributes[] = 'auto-rotate';
		}

		if ( 'yes' === ( $settings['camera_controls'] ?? '' ) ) {
			$boolean_attributes[] = 'camera-controls';
		}

		if (
			'yes' === ( $settings['camera_controls'] ?? '' ) &&
			'yes' === ( $settings['disable_zoom'] ?? '' )
		) {
			$boolean_attributes[] = 'disable-zoom';
		}

		$wrapper_attributes = array(
			'class'             => implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ),
			'data-e3dmv-widget' => 'true',
		);

		echo '<div';
		foreach ( $wrapper_attributes as $attribute_name => $attribute_value ) {
			printf(
				' %1$s="%2$s"',
				esc_attr( $attribute_name ),
				esc_attr( $attribute_value )
			);
		}
		echo '>';

		echo '<model-viewer';
		foreach ( $attributes as $attribute_name => $attribute_value ) {
			printf(
				' %1$s="%2$s"',
				esc_attr( $attribute_name ),
				esc_attr( $attribute_value )
			);
		}

		foreach ( $boolean_attributes as $boolean_attribute ) {
			printf( ' %s', esc_attr( $boolean_attribute ) );
		}

		echo '></model-viewer>';

		echo '<div class="e3dmv-error" role="alert" hidden>';
		echo esc_html__( 'The 3D model could not be loaded. Check that the selected file is a valid GLB model.', 'elementor-3d-model-viewer' );
		echo '</div>';
		echo '</div>';
	}

	/**
	 * Get and sanitize a media control URL.
	 *
	 * @param array  $settings Widget settings.
	 * @param string $key      Setting key.
	 * @return string
	 */
	private function get_media_url( $settings, $key ) {
		if ( ! empty( $settings[ $key ]['url'] ) ) {
			return esc_url_raw( $settings[ $key ]['url'] );
		}

		if ( ! empty( $settings[ $key ]['id'] ) ) {
			$attachment_url = wp_get_attachment_url( absint( $settings[ $key ]['id'] ) );

			if ( $attachment_url ) {
				return esc_url_raw( $attachment_url );
			}
		}

		return '';
	}

	/**
	 * Resolve the selected environment image.
	 *
	 * @param array $settings Widget settings.
	 * @return string
	 */
	private function get_environment_image( $settings ) {
		$environment = sanitize_key( $settings['environment_image'] ?? 'neutral' );

		if ( in_array( $environment, array( 'neutral', 'legacy' ), true ) ) {
			return $environment;
		}

		if ( 'custom' !== $environment || empty( $settings['custom_environment_url']['url'] ) ) {
			return '';
		}

		return esc_url_raw( $settings['custom_environment_url']['url'] );
	}

	/**
	 * Clamp a numeric setting.
	 *
	 * @param mixed $value    Value to sanitize.
	 * @param float $minimum  Minimum value.
	 * @param float $maximum  Maximum value.
	 * @param float $fallback Fallback value.
	 * @return string
	 */
	private function sanitize_float( $value, $minimum, $maximum, $fallback ) {
		if ( ! is_numeric( $value ) ) {
			$value = $fallback;
		}

		$value = max( $minimum, min( $maximum, (float) $value ) );

		return (string) $value;
	}

	/**
	 * Determine whether the widget is rendering in the Elementor editor.
	 *
	 * @return bool
	 */
	private function is_elementor_editor() {
		return isset( Plugin::$instance->editor ) && Plugin::$instance->editor->is_edit_mode();
	}
}
