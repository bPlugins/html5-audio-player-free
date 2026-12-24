<?php

namespace H5APPlayer\Elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Core\Schemes\Color;

if (! defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * Elementor Hello World
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class Simple extends Widget_Base
{

	public function get_name()
	{
		return 'SimpleAudioPlayer';
	}

	public function get_title()
	{
		return __('Simple Audio Player', 'html5-audio-player');
	}

	public function get_icon()
	{
		return 'eicon-play-o';
	}

	public function get_categories()
	{
		return ['basic'];
	}

	public function get_script_depends()
	{
		return array_merge(['h5ap-player', 'h5ap-plyr'], $this->transcript_preview_depends());
	}

	/**
	 * In the Elementor editor preview, load the transcript assets up front so the transcript works while editing.
	 * On the live site they are loaded only when a transcript is shown.
	 */
	private function transcript_preview_depends()
	{
		if (class_exists('\\H5APPlayer\\Helper\\Transcript') && isset(\Elementor\Plugin::$instance->preview) && \Elementor\Plugin::$instance->preview->is_preview_mode()) {
			\H5APPlayer\Helper\Transcript::register_assets();
			return ['h5ap-transcript'];
		}
		return [];
	}

	/**
	 * Style
	 */
	public function get_style_depends()
	{
		return array_merge(['h5ap-player', 'h5ap-plyr'], $this->transcript_preview_depends());
	}

	protected function register_controls()
	{
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__('Simple Audio Player', 'html5-audio-player'),
				'tab' 	=> Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'baudio_url',
			[
				'label' 		=> esc_html__('Upload or paste audio file', 'html5-audio-player'),
				'type' 			=> 'h5ap-select-file',
				'separator' 	=> 'before',
			]
		);
		$this->add_control(
			'baudio_audio_title',
			[
				'label' 		=> esc_html__('Title', 'html5-audio-player'),
				'type' 			=> Controls_Manager::TEXT,
				'separator' 	=> 'before',
				'default' => 'Audio Title Will go here',
				'label_block' => true
			]
		);

		$this->add_control(
			'baudio_muted',
			[
				'label' => __('Muted', 'html5-audio-player'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __('Yes', 'html5-audio-player'),
				'label_off' => __('No', 'html5-audio-player'),
				'return_value' => 'true',
				'default' => '',
				'separator' 	=> 'before',
			]
		);

		$this->add_control(
			'baudio_repeat',
			[
				'label' => __('Repeat', 'html5-audio-player'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __('Yes', 'html5-audio-player'),
				'label_off' => __('No', 'html5-audio-player'),
				'return_value' => 'true',
				'default' => '',
				'separator' 	=> 'before',
			]
		);
		$this->add_control(
			'baudio_autoplay',
			[
				'label' => __('Autoplay', 'html5-audio-player'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __('Yes', 'html5-audio-player'),
				'label_off' => __('No', 'html5-audio-player'),
				'return_value' => 'true',
				'default' => '',
				'separator' 	=> 'before',
			]
		);

		$this->add_control(
			'baudio_seek_time',
			[
				'label' 		=> esc_html__('Seek Time', 'html5-audio-player'),
				'type' 			=> Controls_Manager::NUMBER,
				'placeholder'	=> esc_attr__('Input seek time here', 'html5-audio-player'),
				'default'		=> 15,
				'label_block'	=> false,
			]
		);

		$this->add_control(
			'baudio_preload',
			[
				'label' => __('Preload', 'html5-audio-player'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'metadata' => __('Metadata (Default)', 'html5-audio-player'),
					'none' => __('None (Load on interaction)', 'html5-audio-player'),
					'auto' => __('Auto', 'html5-audio-player'),
				],
				'default' => 'metadata',
				'separator' 	=> 'before',
			]
		);


		$this->end_controls_section();

		// Transcript (off by default).
		if (class_exists('\\H5APPlayer\\Helper\\Transcript')) {
			\H5APPlayer\Helper\Transcript::register_elementor_controls($this);
		}

		$this->start_controls_section('style', [
			'label' => esc_html__("Style", "html5-audio-player"),
			'tab' => Controls_Manager::TAB_STYLE
		]);

		$this->add_control(
			'baudio_width',
			[
				'label' 		=> __('Width', 'html5-audio-player'),
				'type'			=> Controls_Manager::SLIDER,
				'size_units' 	=> ['px', '%', 'em'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
					'em' => [
						'min' => 0,
						'max' => 10,
						'step' => 0.1,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 500,
				],
				'selectors' => [
					'{{WRAPPER}} .skin_simple' => 'width:{{SIZE}}{{UNIT}};margin:0 auto;max-width:100%;',
				],
			]
		);


		$this->add_control(
			'primary',
			[
				'label' 		=> esc_html__('Primary Color', 'html5-audio-player'),
				'type' => Controls_Manager::COLOR,
				// 'scheme' => [
				// 	'type' => Color::get_type(),
				// 	'value' => Color::COLOR_1,
				// ],
				'label_block'	=> false,
				'selectors' => [
					'{{WRAPPER}} .skin_simple .plyr' => '--plyr-audio-control-color:{{VALUE}};--plyr-color-main:{{VALUE}}',
					'{{WRAPPER}} .skin_simple .plyr__control:hover' => 'background:{{VALUE}}',
				],
				'default' => '#4f5b5f'
			]
		);

		$this->add_control(
			'background',
			[
				'label' 		=> esc_html__('Background Color', 'html5-audio-player'),
				'type' => Controls_Manager::COLOR,
				// 'scheme' => [
				// 	'type' => Color::get_type(),
				// 	'value' => Color::COLOR_1,
				// ],
				'label_block'	=> false,
				'selectors' => [
					'{{WRAPPER}} .skin_simple .plyr--audio .plyr__controls' => 'background:{{VALUE}};',
					'{{WRAPPER}} .skin_simple .plyr__control:hover' => 'color:#fff;',
				],
				'default' => '#F5F5F5'
			]
		);

		$this->end_controls_section();


		// Player Mode and Player Size Options




	}

	/**
	 * Render the widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function render()
	{
		wp_enqueue_style('h5ap-public');
		$settings = $this->get_settings_for_display();

		$arm = '';
		$arm .= $settings['baudio_repeat'] === 'true' ? ' loop' : '';
		$arm .= $settings['baudio_autoplay'] === 'true' ? ' autoplay' : '';
		$arm .= $settings['baudio_muted'] == 'true' ? ' muted' : '';

		// A SoundCloud track plays in SoundCloud's official embed player.
		if (h5ap_is_soundcloud_page_url($settings['baudio_url'] ?? '')) {
			echo wp_kses(h5ap_soundcloud_embed_html($settings['baudio_url']), h5ap_soundcloud_embed_allowed_html());
			return;
		}

		$s = $settings;
		if (class_exists('\\H5APPlayer\\Analytics\\Analytics') && !empty($settings['baudio_url']) && is_string($settings['baudio_url'])) {
			\H5APPlayer\Analytics\Analytics::remember_sources($settings['baudio_url']);
		}
		$global_preload = class_exists('\H5APPlayer\Helper\Functions') ? \H5APPlayer\Helper\Functions::getSetting('h5ap_preload', 'metadata') : 'metadata';
		$preload = !empty($s['baudio_preload']) ? $s['baudio_preload'] : $global_preload;
		$options = array(
			'controls' => ['play', 'progress', 'current-time', 'duration', 'mute', 'volume', 'settings'],
			'seekTime' => isset($s['baudio_seek_time']) ? absint($s['baudio_seek_time']) : 15,
			'preload' => $preload
		);



		// Same "download=false" query as before, added with add_query_arg() so a URL that already has a query stays valid.
		$audio_src = add_query_arg('download', 'false', $settings['baudio_url']);
?>

		<?php // "skin_simple" stays: Elementor stores the CSS it builds from this widget's selectors on each page. ?>
		<div id="<?php echo esc_attr('h5ap-el-' . $this->get_id()); ?>" class="skin_simple h5ap_standard_player">
			<audio controls id="<?php echo esc_attr('h5ap-el-audio-' . $this->get_id()); ?>" src="<?php echo esc_url($audio_src); ?>" preload="<?php echo esc_attr($preload); ?>" <?php echo esc_attr($arm); ?>>
				<source src="<?php echo esc_url($audio_src); ?>" type="<?php echo esc_attr(h5ap_get_audio_type($settings['baudio_url'])) ?>">
			</audio>
		</div>

<?php
		// The player script reads the options from here, not from the markup (see h5ap_print_player_data()).
		h5ap_print_player_data('h5ap-el-' . $this->get_id(), $options);
		if (class_exists('\\H5APPlayer\\Helper\\Transcript')) {
			echo wp_kses(\H5APPlayer\Helper\Transcript::render_elementor($settings, 'h5ap-el-' . $this->get_id(), $this), \H5APPlayer\Helper\Kses::allowed());
		}
	}
}
