<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Aura Motion Slider Widget.
 */
class Aura_Motion_Slider_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'aura_motion_slider';
	}

	public function get_title() {
		return esc_html__( 'Aura Motion Slider', 'aura-motion-slider' );
	}

	public function get_icon() {
		return 'eicon-slides';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	public function get_keywords() {
		return [ 'slider', 'cards', 'gsap', 'motion', 'aura' ];
	}

	public function get_script_depends() {
		return [ 'aura-motion-slider-js' ];
	}

	public function get_style_depends() {
		return [ 'aura-motion-slider-css' ];
	}

	protected function register_controls() {

		// Content Section
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Slides', 'aura-motion-slider' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'place',
			[
				'label' => esc_html__( 'Place', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Verdant Valleys', 'aura-motion-slider' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'title1',
			[
				'label' => esc_html__( 'Title Line 1', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'SILENT', 'aura-motion-slider' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'title2',
			[
				'label' => esc_html__( 'Title Line 2', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'ECHOES', 'aura-motion-slider' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( "Breathe in the emerald essence of untouched wilderness, where time stands still amidst the whispering pines and rolling hills.", 'aura-motion-slider' ),
			]
		);

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'Image', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'btn_text',
			[
				'label' => esc_html__( 'Button Text', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Wander Further', 'aura-motion-slider' ),
			]
		);

		$repeater->add_control(
			'btn_link',
			[
				'label' => esc_html__( 'Button Link', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'aura-motion-slider' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'slides',
			[
				'label' => esc_html__( 'Slide List', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'place' => esc_html__( 'Verdant Valleys', 'aura-motion-slider' ),
						'title1' => esc_html__( 'SILENT', 'aura-motion-slider' ),
						'title2' => esc_html__( 'ECHOES', 'aura-motion-slider' ),
						'description' => esc_html__( 'Breathe in the emerald essence of untouched wilderness, where time stands still.', 'aura-motion-slider' ),
						'btn_text' => esc_html__( 'Wander Further', 'aura-motion-slider' ),
					],
					[
						'place' => esc_html__( 'Azure Coasts', 'aura-motion-slider' ),
						'title1' => esc_html__( 'INFINITE', 'aura-motion-slider' ),
						'title2' => esc_html__( 'TIDES', 'aura-motion-slider' ),
						'description' => esc_html__( 'Lose yourself in the rhythmic embrace of the sea, where every wave tells a story of distant shores.', 'aura-motion-slider' ),
						'btn_text' => esc_html__( 'Sail Away', 'aura-motion-slider' ),
					],
				],
				'title_field' => '{{{ place }}}',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label' => esc_html__( 'Autoplay Speed (seconds)', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 20,
				'step' => 0.5,
				'default' => 8,
			]
		);

		$this->add_control(
			'loop_enabled',
			[
				'label' => esc_html__( 'Enable Infinite Loop', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'elementor-timed-cards-slider' ),
				'label_off' => esc_html__( 'No', 'elementor-timed-cards-slider' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_arrows',
			[
				'label' => esc_html__( 'Show Navigation Arrows', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'elementor-timed-cards-slider' ),
				'label_off' => esc_html__( 'Hide', 'elementor-timed-cards-slider' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_pagination',
			[
				'label' => esc_html__( 'Show Pagination Numbers', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'elementor-timed-cards-slider' ),
				'label_off' => esc_html__( 'Hide', 'elementor-timed-cards-slider' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_progress_bar',
			[
				'label' => esc_html__( 'Show Progress Bar', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'elementor-timed-cards-slider' ),
				'label_off' => esc_html__( 'Hide', 'elementor-timed-cards-slider' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

		// Style Section
		$this->start_controls_section(
			'section_style',
			[
				'label' => esc_html__( 'Style', 'elementor-timed-cards-slider' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'container_background',
				'label' => esc_html__( 'Background', 'elementor-timed-cards-slider' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .elementor-timed-cards-slider-container',
			]
		);

		$this->add_responsive_control(
			'slider_height',
			[
				'label' => esc_html__( 'Slider Height', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh', 'em' ],
				'range' => [
					'px' => [
						'min' => 400,
						'max' => 1200,
					],
					'vh' => [
						'min' => 50,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .elementor-timed-cards-slider-container' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Title Color', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .details .title-1, {{WRAPPER}} .details .title-2' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label' => esc_html__( 'Description Color', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .details .desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label' => esc_html__( 'Accent Color', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ecad29',
				'selectors' => [
					'{{WRAPPER}} .details .cta .bookmark' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .pagination .progress-sub-foreground' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .indicator' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_width',
			[
				'label' => esc_html__( 'Card Width', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 100,
						'max' => 500,
					],
				],
				'default' => [
					'size' => 200,
				],
				'render_type' => 'template',
			]
		);

		$this->add_responsive_control(
			'card_height',
			[
				'label' => esc_html__( 'Card Height', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 100,
						'max' => 600,
					],
				],
				'default' => [
					'size' => 300,
				],
				'render_type' => 'template',
			]
		);

		$this->add_control(
			'border_radius',
			[
				'label' => esc_html__( 'Card Border Radius', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
					],
				],
				'default' => [
					'size' => 10,
				],
				'selectors' => [
					'{{WRAPPER}} .card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'button_text_color',
			[
				'label' => esc_html__( 'Button Text Color', 'elementor-timed-cards-slider' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .details .cta .discover' => 'color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'button_hover_color',
			[
				'label' => esc_html__( 'Button Hover Color', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .details .cta .discover:hover' => 'background-color: {{VALUE}}; color: #fff;',
				],
			]
		);

		$this->end_controls_section();

		// Overlay Section
		$this->start_controls_section(
			'section_overlay',
			[
				'label' => esc_html__( 'Overlay', 'aura-motion-slider' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'overlay_background',
				'label' => esc_html__( 'Overlay Background', 'aura-motion-slider' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .aura-overlay',
			]
		);

		$this->add_control(
			'overlay_opacity',
			[
				'label' => esc_html__( 'Opacity', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .aura-overlay' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'hr_card_overlay',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'card_overlay_background',
				'label' => esc_html__( 'Small Card Overlay', 'aura-motion-slider' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .card-overlay',
			]
		);

		$this->add_control(
			'card_overlay_opacity',
			[
				'label' => esc_html__( 'Small Card Overlay Opacity', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .card-overlay' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_section();

		// Animation Section
		$this->start_controls_section(
			'section_animation',
			[
				'label' => esc_html__( 'Animations', 'aura-motion-slider' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'enable_zoom',
			[
				'label' => esc_html__( 'Enable Continuous Zoom (Ken Burns)', 'aura-motion-slider' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'aura-motion-slider' ),
				'label_off' => esc_html__( 'No', 'aura-motion-slider' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$id = $this->get_id();

		if ( empty( $settings['slides'] ) ) {
			return;
		}

		$this->add_render_attribute( 'container', 'class', 'elementor-timed-cards-slider-container' );
		$this->add_render_attribute( 'container', 'id', 'slider-' . $id );
		$this->add_render_attribute( 'container', 'data-settings', wp_json_encode( [
			'autoplay_speed' => $settings['autoplay_speed'],
			'loop_enabled' => $settings['loop_enabled'],
			'enable_zoom' => $settings['enable_zoom'],
			'card_width' => $settings['card_width']['size'],
			'card_height' => $settings['card_height']['size'],
			'card_width_tablet' => !empty($settings['card_width_tablet']['size']) ? $settings['card_width_tablet']['size'] : $settings['card_width']['size'],
			'card_height_tablet' => !empty($settings['card_height_tablet']['size']) ? $settings['card_height_tablet']['size'] : $settings['card_height']['size'],
			'card_width_mobile' => !empty($settings['card_width_mobile']['size']) ? $settings['card_width_mobile']['size'] : $settings['card_width']['size'],
			'card_height_mobile' => !empty($settings['card_height_mobile']['size']) ? $settings['card_height_mobile']['size'] : $settings['card_height']['size'],
		] ) );

		?>
		<div <?php echo $this->get_render_attribute_string( 'container' ); ?>>
			<?php if ( 'yes' === $settings['show_progress_bar'] ) : ?>
				<div class="indicator"></div>
			<?php endif; ?>

			<div class="aura-overlay"></div>

			<div class="demo">
				<?php foreach ( $settings['slides'] as $index => $slide ) : ?>
					<div class="card" data-index="<?php echo $index; ?>" style="background-image:url(<?php echo esc_url( $slide['image']['url'] ); ?>)">
						<div class="card-overlay"></div>
					</div>
					<div class="card-content" data-index="<?php echo $index; ?>">
						<div class="content-start"></div>
						<div class="content-place"><?php echo esc_html( $slide['place'] ); ?></div>
						<div class="content-title-1"><?php echo esc_html( $slide['title1'] ); ?></div>
						<div class="content-title-2"><?php echo esc_html( $slide['title2'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="details details-even">
				<div class="place-box">
					<div class="text"></div>
				</div>
				<div class="title-box-1"><div class="title-1"></div></div>
				<div class="title-box-2"><div class="title-2"></div></div>
				<div class="desc"></div>
				<div class="cta">
					<a href="#" class="discover">Embark on Journey</a>
				</div>
			</div>

			<div class="details details-odd">
				<div class="place-box">
					<div class="text"></div>
				</div>
				<div class="title-box-1"><div class="title-1"></div></div>
				<div class="title-box-2"><div class="title-2"></div></div>
				<div class="desc"></div>
				<div class="cta">
					<a href="#" class="discover">Embark on Journey</a>
				</div>
			</div>

			<div class="pagination">
				<?php if ( 'yes' === $settings['show_arrows'] ) : ?>
					<div class="arrow arrow-left">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
						</svg>
					</div>
					<div class="arrow arrow-right">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
						</svg>
					</div>
				<?php endif; ?>

				<?php if ( 'yes' === $settings['show_progress_bar'] ) : ?>
					<div class="progress-sub-container">
						<div class="progress-sub-background">
							<div class="progress-sub-foreground"></div>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( 'yes' === $settings['show_pagination'] ) : ?>
					<div class="slide-numbers">
						<?php foreach ( $settings['slides'] as $index => $slide ) : ?>
							<div class="item" data-index="<?php echo $index; ?>"><?php echo esc_html( $index + 1 ); ?></div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="cover"></div>
		</div>

		<script type="text/javascript">
			var timedCardsSliderData_<?php echo $id; ?> = <?php echo wp_json_encode($settings['slides']); ?>;
		</script>
		<?php
	}
}
