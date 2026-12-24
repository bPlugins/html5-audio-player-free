<?php

namespace H5APPlayer\Field;

if (!defined('ABSPATH')) {
    exit;
}

class AudioPlayer
{

  public function register() {
    add_action('init', [$this, 'init'], 0);
    add_filter('csf__h5ap_plyr_save', [$this, 'keep_saved_values'], 10, 2);
  }

  // Saving the Edit Player screen replaces the stored settings with the fields of this version. Values saved by an
  // earlier version for fields that no longer exist are kept, so they are not lost when an old player is saved.
  public function keep_saved_values($data, $post_id) {
    $old = get_post_meta((int) $post_id, '_h5ap_plyr', true);
    if (empty($data) || !is_array($data) || !is_array($old)) {
      return $data;
    }
    // A player type this version no longer offers (the Playlist type) is submitted empty; keep the stored one.
    if (isset($data['h5ap_player_type'], $old['h5ap_player_type']) && $data['h5ap_player_type'] === '') {
      $data['h5ap_player_type'] = $old['h5ap_player_type'];
    }
    return $data + $old;
  }

  public function init(){
    if (!class_exists('CSF')) {
      return false;
    }

    $prefix = '_h5ap_plyr';
    \CSF::createMetabox($prefix, array(
      'title' => \esc_html__('Player Configuration', 'html5-audio-player'),
      'post_type' => 'audioplayer',
    ));

    \CSF::createMetabox('_h5ap_plyr_skins', array(
      'title' => \esc_html__('Pro Version Skins', 'html5-audio-player'),       
      'post_type' => 'audioplayer',
      'context' => 'side',
    ));

    $this->configure($prefix);
  }

  public function configure($prefix) {

    // Badge markup stays outside the translated text, so a translation cannot add HTML.
    $h5ap_new_badge = ' <span class="h5ap-new-badge" style="background:#04a504;color:#fff;font-size:10px;padding:2px 6px;border-radius:0;margin-left:6px;font-weight:600;">' . esc_html__('NEW', 'html5-audio-player') . '</span>';


     \CSF::createSection($prefix, array(
      'fields' => array(

        // ==========================================
        // MAIN PLAYER TYPE SELECTOR
        // ==========================================
        array(
          'id' => 'h5ap_player_type',
          'type' => 'button_set',
          'title' => \esc_html__('Player Type', 'html5-audio-player'),
          'class' => 'abu-button-set-trigger',
          'options' => array(
            'opt-1' => \__('Standard Player', 'html5-audio-player'),
            'opt-3' => \__('Sticky Player', 'html5-audio-player'),
          ),
          'desc' => \esc_html__('Select player mode: Standard (single track) or Sticky (fixed screen bottom bar). For playlists, use the Audio Playlist block.', 'html5-audio-player'),
          'default' => 'opt-1',
        ),

        // ==========================================
        // 1. STANDARD PLAYER (opt-1)
        // ==========================================

        // --- Section Header 1: Content & Source ---
        array(
          'type'       => 'content',
          'dependency' => array('h5ap_player_type', 'any', 'opt-1,opt-3'),
          'content'    => '
            <div class="h5ap-section-header blue">
              <span>🎵</span> ' . \esc_html__('1. Audio Source &amp; Metadata', 'html5-audio-player') . '
            </div>
          ',
        ),
        array(
          'id' => 'h5vp_default_audio',
          'type' => 'upload',
          'sanitize' => 'h5ap_sanitize_media_value',
          'title' => \esc_html__('Audio File', 'html5-audio-player'),
          'desc' => \esc_html__('Upload or select an audio file to play.', 'html5-audio-player'),
          'library' => 'audio',
          'dependency' => array('h5ap_player_type', 'any', 'opt-1,opt-3'),
          'button_title' => \__('Upload Audio', 'html5-audio-player'),
          'remove_title' => \__('Remove Audio', 'html5-audio-player'),
        ),
        // Sticky player title and poster. The sticky template reads these keys, so existing players keep their values.
        array(
          'id' => 'title_sticky',
          'type' => 'text',
          'sanitize' => 'sanitize_text_field',
          'title' => \esc_html__('Title', 'html5-audio-player'),
          'default' => 'Audio Title',
          'desc' => \esc_html__('Enter the title of the audio', 'html5-audio-player'),
          'dependency' => array('h5ap_player_type', '==', 'opt-3'),
        ),
        array(
          'id' => 'poster_sticky',
          'type' => 'upload',
          'sanitize' => 'h5ap_sanitize_media_value',
          'library' => 'image',
          'title' => \esc_html__('Poster', 'html5-audio-player'),
          'button_title' => \esc_html__('Add or Upload Poster Image', 'html5-audio-player'),
          'remove_title' => \esc_html__('Remove', 'html5-audio-player'),
          'desc' => \esc_html__('100x100 px photo is the standard poster size, accepted file type .png, .jpeg, .jpg ', 'html5-audio-player'),
          'dependency' => array('h5ap_player_type', '==', 'opt-3'),
        ),
        array(
          'id' => 'standard_skin',
          'type' => 'button_set',
          'title' => \esc_html__('Player Skin', 'html5-audio-player'),
          'options' => array(
            'default' => 'Default',
            'fusion' => 'Fusion',
            'stamp' => 'Stamp',
            'wave' => 'Wave',
          ),
          'desc' => \esc_html__('Choose a visual skin for the standard player.', 'html5-audio-player'),
          'default' => 'default',
          'dependency' => array('h5ap_player_type', '==', 'opt-1'),
        ),
        array(
          'id' => 'title',
          'type' => 'text',
          'sanitize' => 'sanitize_text_field',
          'title' => \esc_html__('Title', 'html5-audio-player'),
          'default' => 'Audio Title',
          'desc' => \esc_html__('Enter the title of the audio', 'html5-audio-player'),
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', 'not-any', 'default'),
          ),
        ),
        array(
          'id' => 'author',
          'type' => 'text',
          'sanitize' => 'sanitize_text_field',
          'title' => \esc_html__('Author', 'html5-audio-player'),
          'default' => 'Author Name',
          'desc' => \esc_html__('Enter the author of the audio', 'html5-audio-player'),
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', 'any', 'wave'),
          ),
        ),
        array(
          'id' => 'sticky_poster',
          'type' => 'upload',
          'sanitize' => 'h5ap_sanitize_media_value',
          'library' => 'image',
          'title' => \esc_html__('Poster', 'html5-audio-player'),
          'button_title' => \esc_html__('Add or Upload Poster Image', 'html5-audio-player'),
          'remove_title' => \esc_html__('Remove', 'html5-audio-player'),
          'desc' => \esc_html__('100x100 px photo is the standard poster size, accepted file type .png, .jpeg, .jpg ', 'html5-audio-player'),
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', 'not-any', 'default,stamp'),
          ),
        ),
        array(
          'id' => 'hide_poster',
          'type' => 'switcher',
          'title' => \esc_html__('Hide Poster Image', 'html5-audio-player') . $h5ap_new_badge,
          'desc' => \esc_html__('Show the Fusion player without any image (the default image is not loaded either).', 'html5-audio-player'),
          'default' => false,
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', '==', 'fusion'),
          ),
        ),
        array(
          'id'         => 'waveType',
          'type'       => 'select',
          'title'      => \esc_html__('Waveform Style', 'html5-audio-player') . $h5ap_new_badge,
          'desc'       => \esc_html__('Choose between dynamic jumping equalizer bars or a SoundCloud-style static waveform.', 'html5-audio-player'),
          'options'    => array(
            'equalizer' => \__('Real-time Equalizer (Jumping Bars)', 'html5-audio-player'),
            'waveform'  => \__('Static Waveform (SoundCloud Style)', 'html5-audio-player'),
          ),
          'default'    => 'equalizer',
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', '==', 'wave'),
          ),
        ),

        // --- Section Header 2: Controls & Components ---
        array(
          'type'       => 'content',
          'dependency' => array(
            'h5ap_player_type|standard_skin',
            '==|==',
            'opt-1|default',
            'all'
          ),
          'content'    => '
            <div class="h5ap-section-header green">
              <span>🎛️</span> ' . \esc_html__('2. Controls &amp; Components', 'html5-audio-player') . '
            </div>
          ',
        ),
        array(
          'id' => 'controls',
          'type' => 'button_set',
          'title' => \esc_html__('Control buttons and Components', 'html5-audio-player'),
          'multiple' => true,
          'options' => array(
            'play'         => \__('Play', 'html5-audio-player'),
            'progress'     => \__('Progressbar', 'html5-audio-player'),
            'duration'     => \__('Duration', 'html5-audio-player'),
            'current-time' => \__('Current Time', 'html5-audio-player'),
            'mute'         => \__('Mute Button', 'html5-audio-player'),
            'volume'       => \__('Volume Control', 'html5-audio-player'),
            'settings'     => \__('Setting Button', 'html5-audio-player'),
          ),
          'default' => array('play', 'progress', 'current-time', 'mute', 'volume', 'settings'),
          'help' => \esc_html__('Click on the item to turn ON/OFF', 'html5-audio-player'),
          'desc' => \esc_html__('Enable/Disable audio player controls. Note: Play button is mandatory and always enabled for proper player functionality.', 'html5-audio-player'),
          'dependency' => array(
            'h5ap_player_type|standard_skin',
            '==|==',
            'opt-1|default',
            'all'
          )
        ),

        // --- Section Header 3: Appearance & Styling ---
        array(
          'type'       => 'content',
          'dependency' => array('h5ap_player_type', '==', 'opt-1'),
          'content'    => '
            <div class="h5ap-section-header amber">
              <span>🎨</span> ' . \esc_html__('3. Theme, Colors &amp; Styling', 'html5-audio-player') . '
            </div>
          ',
        ),
        array(
          'id' => 'control_color',
          'type' => 'color',
          'title' => \esc_html__('Control color', 'html5-audio-player'),
          'desc' => \esc_html__('Set the color for the player control buttons (like play, pause, volume).', 'html5-audio-player'),
          'dependency' => array(
            'h5ap_player_type|standard_skin',
            '==|any',
            'opt-1|default,wave,stamp,fusion'
          ),
        ),
        array(
          'id' => 'width',
          'type' => 'dimensions',
          'height' => false,
          'units' => array(
            'px',
            '%'
          ),
          'title' => \esc_html__('Player Width', 'html5-audio-player'),
          'desc' => \esc_html__('Set the maximum width of the standard player (in pixels or percentage).', 'html5-audio-player'),
          'default' => array(
            'width' => '100',
            'unit' => '%',
          ),
          'dependency' => array('h5ap_player_type', '==', 'opt-1', 'all')
        ),
        array(
          'id' => 'plp_align',
          'type' => 'button_set',
          'title' => \esc_html__('Player Alignment', 'html5-audio-player'),
          'desc' => \esc_html__('Set the horizontal alignment of the player within its container.', 'html5-audio-player'),
          'options' => [
            'start' => \__('Left', 'html5-audio-player'),
            'center' => \__('Center', 'html5-audio-player'),
            'end' => \__('Right', 'html5-audio-player')
          ],
          'default' => 'center',
          'dependency' => array('h5ap_player_type', '==', 'opt-1', 'all'),
        ),
        array(
          'id' => 'radius',
          'type' => 'slider',
          'title' => \esc_html__('Border radius', 'html5-audio-player'),
          'desc' => \esc_html__('Defines the radius of the Player\'s corners.', 'html5-audio-player'),
          'min' => 0,
          'max' => 50,
          'step' => 1,
          'unit' => 'px',
          'default' => 10,
          'dependency' => array('h5ap_player_type', '==', 'opt-1')
        ),
        // Shown only when the transcript is on.
        \H5APPlayer\Helper\Transcript::metabox_field('radius'),
        \H5APPlayer\Helper\Transcript::metabox_field('colors'),

        // --- Section Header 4: Playback Behavior & Options ---
        array(
          'type'       => 'content',
          'dependency' => array('h5ap_player_type', '==', 'opt-1'),
          'content'    => '
            <div class="h5ap-section-header indigo">
              <span>⚡</span> ' . \esc_html__('4. Playback Behavior &amp; Options', 'html5-audio-player') . '
            </div>
          ',
        ),
        array(
          'id' => 'autoplay',
          'type' => 'switcher',
          'title' => \esc_html__('AutoPlay', 'html5-audio-player'),
          'desc' => \esc_html__('AutoPlay starts the player muted, because browsers block sound that starts on its own. While AutoPlay is on, Muted stays on; visitors can unmute from the player.', 'html5-audio-player') . ' <a href="' . \esc_url('https://developers.google.com/web/updates/2017/09/autoplay-policy-changes') . '" target="_blank" rel="noopener noreferrer">' . \esc_html__('Read More', 'html5-audio-player') . '</a>',
          'default' => false,
          'dependency' => array('h5ap_player_type', '==', 'opt-1')
        ),
        array(
          'id' => 'muted',
          'type' => 'switcher',
          'title' => \esc_html__('Muted', 'html5-audio-player'),
          'desc' => \esc_html__('Start playback muted. Always on while AutoPlay is on; with AutoPlay off you can choose.', 'html5-audio-player'),
          'default' => false,
          'dependency' => array('h5ap_player_type', '==', 'opt-1')
        ),
        array(
          'id' => 'repeat',
          'type' => 'switcher',
          'title' => \esc_html__('Repeat', 'html5-audio-player'),
          'desc' => \esc_html__('Enable this to automatically loop the audio playback once it finishes.', 'html5-audio-player'),
          'default' => '0',
          'dependency' => array('h5ap_player_type', '==', 'opt-1', 'all'),
        ),
        array(
          'id'         => 'preload',
          'type'       => 'radio',
          'title'      => \esc_html__('Preload Strategy', 'html5-audio-player'),
          'desc'       => \esc_html__('Specify how much audio data browser preloads on page load.', 'html5-audio-player'),
          'options'    => array(
            'auto'     => \__('Auto - Preload entire audio file when page loads.', 'html5-audio-player'),
            'metadata' => \__('Metadata - Preload only audio metadata (duration, headers) when page loads.', 'html5-audio-player'),
            'none'     => \__('None - Do not preload audio until user clicks Play.', 'html5-audio-player'),
          ),
          'default'    => 'metadata',
          'dependency' => array('h5ap_player_type', '==', 'opt-1')
        ),
        array(
          'id' => 'disable_loader',
          'type' => 'switcher',
          'title' => \esc_html__('Disable Loading', 'html5-audio-player'),
          'desc' => \esc_html__('Enable this option if you want to disable the loading animation', 'html5-audio-player'),
          'default' => '0',
          'dependency' => array('h5ap_player_type', '==', 'opt-1')
        ),
        array(
          'id'      => 'lazy_load',
          'type'    => 'button_set',
          'title'   => \esc_html__('Lazy Load', 'html5-audio-player'),
          'desc' => \esc_html__('Load player only when in viewport. (Unavailable when "Enable Sticky" is active).', 'html5-audio-player'),
          'options' => array(
            'default' => \esc_html__('Inherit (Global Settings)', 'html5-audio-player'),
            'on'      => \esc_html__('Enable', 'html5-audio-player'),
            'off'     => \esc_html__('Disable', 'html5-audio-player'),
          ),
          'default' => 'default',
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('enable_sticky', '!=', '1'),
          )
        ),
        array(
          'id' => 'enable_sticky',
          'type' => 'switcher',
          'title' => \esc_html__('Enable Sticky', 'html5-audio-player'),
          'desc' => \esc_html__('Keep player visible while scrolling. (Hides Lazy Load since sticky players must load immediately).', 'html5-audio-player'),
          'default' => false,
          'dependency' => array(
            array('h5ap_player_type|standard_skin', '==|any', 'opt-1|default,fusion,stamp,wave')
          ),
        ),

        // --- Transcript (Standard Player) ---
        // Transcript: Standard and Sticky players.
        \H5APPlayer\Helper\Transcript::metabox_field('heading', ['opt-1']),
        \H5APPlayer\Helper\Transcript::metabox_field('heading', ['opt-3']),
        \H5APPlayer\Helper\Transcript::metabox_field('show', ['opt-1', 'opt-3']),
        \H5APPlayer\Helper\Transcript::metabox_field('text', ['opt-1', 'opt-3']),
        \H5APPlayer\Helper\Transcript::metabox_field('search', ['opt-1', 'opt-3']),
        \H5APPlayer\Helper\Transcript::metabox_field('open', ['opt-1', 'opt-3']),
        \H5APPlayer\Helper\Transcript::metabox_field('radius_list', ['opt-3']),
        \H5APPlayer\Helper\Transcript::metabox_field('colors_list', ['opt-3']),

        // --- Standard Pro Notice Box ---
        array(
          'type' => 'content',
          'dependency' => array('h5ap_player_type', '==', 'opt-1'),
          'content' => self::pro_notice(\__('Pro adds these features to the Standard Player:', 'html5-audio-player'), array(
            array(\__('AI Transcript:', 'html5-audio-player'), \__('Generate the transcript from the audio automatically with AI.', 'html5-audio-player'), true),
            array(\__('Transcript Download:', 'html5-audio-player'), \__('Let visitors download the transcript as .vtt or .txt.', 'html5-audio-player'), true),
            array(\__('Pro Skins:', 'html5-audio-player'), \__('7 more player skins.', 'html5-audio-player')),
            array(\__('Primary Color:', 'html5-audio-player'), \__('Set a custom primary theme color for your player.', 'html5-audio-player')),
            array(\__('Background Color:', 'html5-audio-player'), \__('Set a custom background color for your player.', 'html5-audio-player')),
            array(\__('Text Color:', 'html5-audio-player'), \__('Set a custom text color for your player.', 'html5-audio-player')),
            /* translators: %s: example shortcode */
            array(\__('More Controls:', 'html5-audio-player'), sprintf(\__('Restart, Rewind, Fast Forward and Download buttons in these settings (the %s shortcode already accepts them).', 'html5-audio-player'), '<code>[h5ap_audio_player controls=&quot;...&quot;]</code>')),
            array(\__('Seek Time:', 'html5-audio-player'), \__('Set the fast forward and rewind step, in seconds.', 'html5-audio-player')),
            /* translators: %s: shortcode attribute name */
            array(\__('Start Time:', 'html5-audio-player'), sprintf(\__('Set where the audio starts, in seconds, in these settings (the shortcode already accepts %s).', 'html5-audio-player'), '<code>start_time</code>')),
            array(\__('End Time:', 'html5-audio-player'), \__('Set the specific time, in seconds, where the audio should stop playing.', 'html5-audio-player')),
            array(\__('Disable Pause:', 'html5-audio-player'), \__('Prevent users from pausing the audio playback.', 'html5-audio-player')),
            array(\__('Save State:', 'html5-audio-player'), \__('Save the player\'s time state so it resumes from where the user left off.', 'html5-audio-player')),
          )),
        ),

        // ==========================================
        // 3. STICKY PLAYER (opt-3)
        // ==========================================

        // --- Sticky Pro Notice Box ---
        array(
          'type' => 'content',
          'dependency' => array('h5ap_player_type', '==', 'opt-3'),
          'content'    => self::pro_notice(\__('Pro adds these features to the Sticky Player:', 'html5-audio-player'), array(
            array(\__('AI Transcript:', 'html5-audio-player'), \__('Write the transcript from the audio in one click. No API key needed.', 'html5-audio-player'), true),
            array(\__('Transcript Download:', 'html5-audio-player'), \__('Let visitors download the transcript as .vtt or .txt.', 'html5-audio-player'), true),
            array(\__('Pro Skin:', 'html5-audio-player'), \__('The clean and minimal Simple skin for the sticky player.', 'html5-audio-player')),
            array(\__('Background Color:', 'html5-audio-player'), \__('Set a custom background color for your sticky player.', 'html5-audio-player')),
            array(\__('Save State:', 'html5-audio-player'), \__('Save the player\'s time state so it resumes from where the user left off.', 'html5-audio-player')),
            array(\__('Download Button:', 'html5-audio-player'), \__('Allow users to download the audio file directly.', 'html5-audio-player')),
            array(\__('Initial Volume:', 'html5-audio-player'), \__('Set the initial volume level of the player.', 'html5-audio-player')),
          )),
        ),

      )
    ));

    \CSF::createSection('_h5ap_plyr_skins', array(
      'title' => \esc_html__('The following skins are available in the pro version.', 'html5-audio-player'),
      'post_type' => 'audioplayer',
      'context' => 'side',
      'fields' => array(
        array(
          'id' => 'standard_skin',
          'type' => 'content',
          'content' => '
          <div class="h5ap-skin-box">
            <h3>Card 1</h3>
            <img src="' . esc_url(H5AP_PLUGIN_DIR . 'assets/images/skins/card-1.png') . '" alt="Standard">
            <h3>Card 2</h3>
            <img src="' . esc_url(H5AP_PLUGIN_DIR . 'assets/images/skins/card-2.png') . '" alt="Standard">
            <h3>Simple 1</h3>
            <img src="' . esc_url(H5AP_PLUGIN_DIR . 'assets/images/skins/simple-1.png') . '" alt="Standard">
            <h3>Simple 2</h3>
            <img src="' . esc_url(H5AP_PLUGIN_DIR . 'assets/images/skins/simple-2.png') . '" alt="Standard">
            <h3>Player 9</h3>
            <img src="' . esc_url(H5AP_PLUGIN_DIR . 'assets/images/skins/player-9.png') . '" alt="Standard">
            <h3>Player 10</h3>
            <img src="' . esc_url(H5AP_PLUGIN_DIR . 'assets/images/skins/player-10.png') . '" alt="Standard">
            <h3>Player 11</h3>
            <img src="' . esc_url(H5AP_PLUGIN_DIR . 'assets/images/skins/player-11.png') . '" alt="Standard">
          </div>  
          ',
        )
      )
    ));
  }

  /**
   * The "Available in HTML5 Audio Player Pro" box. $items: [label, text (may hold <code>), is new].
   */
  private static function pro_notice($intro, $items) {
    $new = '<span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">' . \esc_html__('NEW', 'html5-audio-player') . '</span>';
    $list = '';
    foreach ($items as $item) {
      $list .= '<li><strong>' . \esc_html($item[0]) . '</strong>' . (empty($item[2]) ? '' : $new) . ' ' . \wp_kses($item[1], array('code' => array())) . '</li>';
    }
    return '<div class="h5ap-pro-notice-box">'
      . '<h4 class="h5ap-pro-notice-title">' . \esc_html__('Available in HTML5 Audio Player Pro', 'html5-audio-player') . '</h4>'
      . '<p class="h5ap-pro-notice-desc">' . \esc_html($intro) . '</p>'
      . '<ul class="h5ap-pro-notice-list">' . $list . '</ul>'
      . '<div class="h5ap-pro-notice-cta">'
      . '<a href="' . \esc_url(\admin_url('admin.php?page=html5-audio-player-help-demo#/pricing')) . '" class="h5ap-pro-notice-button">' . \esc_html__('Upgrade to Pro', 'html5-audio-player') . '</a>'
      . '<span class="h5ap-pro-notice-note">' . \esc_html__('Your players and settings are kept.', 'html5-audio-player') . '</span>'
      . '</div></div>';
  }
}
