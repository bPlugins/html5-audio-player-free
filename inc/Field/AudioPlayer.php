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
    $h5ap_new_badge = ' <span class="h5ap-new-badge" style="background:#04a504;color:#fff;font-size:10px;padding:2px 6px;border-radius:0;margin-left:6px;font-weight:600;">NEW</span>';

    $h5ap_crown_icon = '<span class="h5ap-crown-icon" style="display: inline-flex; width: 18px; height: 18px; vertical-align: middle; margin-right: 5px; align-items: center; justify-content: center;"><img src="' . esc_url(H5AP_PLUGIN_DIR . 'assets/images/crown.png') . '" alt="pro-icon" style="width: 18px; height: 16px; display: block;" /></span>';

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
            'opt-1' => 'Standard Player',
            'opt-3' => 'Sticky Player',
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
          'button_title' => 'Upload Audio',
          'remove_title' => 'Remove Audio',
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
            'equalizer' => 'Real-time Equalizer (Jumping Bars)',
            'waveform'  => 'Static Waveform (SoundCloud Style)',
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
            'play'         => 'Play',
            'progress'     => 'Progressbar',
            'duration'     => 'Duration',
            'current-time' => 'Current Time',
            'mute'         => 'Mute Button',
            'volume'       => 'Volume Control',
            'settings'     => 'Setting Button',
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
            'start' => 'Left',
            'center' => 'Center',
            'end' => 'Right'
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
            'auto'     => 'Auto - Preload entire audio file when page loads.',
            'metadata' => 'Metadata - Preload only audio metadata (duration, headers) when page loads.',
            'none'     => 'None - Do not preload audio until user clicks Play.',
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
          'content' => '
                    <div class="h5ap-pro-notice-box">
                        <h4 class="h5ap-pro-notice-title">Available in HTML5 Audio Player Pro</h4>
                        <p class="h5ap-pro-notice-desc">Pro adds these features to the Standard Player:</p>
                        <ul class="h5ap-pro-notice-list">
                            <li><strong>AI Transcript:</strong><span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">NEW</span> Generate the transcript from the audio automatically with AI.</li>
                            <li><strong>Transcript Download:</strong><span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">NEW</span> Let visitors download the transcript as .vtt or .txt.</li>
                            <li><strong>Pro Skins:</strong> 7 more player skins.</li>
                            <li><strong>Primary Color:</strong> Set a custom primary theme color for your player.</li>
                            <li><strong>Background Color:</strong> Set a custom background color for your player.</li>
                            <li><strong>Text Color:</strong> Set a custom text color for your player.</li>
                            <li><strong>Pro Controls:</strong> Access advanced controls like Restart, Rewind, Fast Forward and Download.</li>
                            <li><strong>Seek Time:</strong> Set the time, in seconds, to seek when a user hits fast forward or rewind.</li>
                            <li><strong>Start Time:</strong> Set the specific time, in seconds, where the audio should start playing.</li>
                            <li><strong>End Time:</strong> Set the specific time, in seconds, where the audio should stop playing.</li>
                            <li><strong>Disable Pause:</strong> Prevent users from pausing the audio playback.</li>
                            <li><strong>Save State:</strong> Save the player\'s time state so it resumes from where the user left off.</li>
                        </ul>
                        <div class="h5ap-pro-notice-cta">
                            <a href="' . esc_url(admin_url('admin.php?page=html5-audio-player-help-demo#/pricing')) . '" 
                            class="h5ap-pro-notice-button"> ' . $h5ap_crown_icon . ' Upgrade to Pro</a>
                            <span class="h5ap-pro-notice-note">Your players and settings are kept.</span>
                        </div>
                    </div>
                ',
        ),

        // ==========================================
        // 3. STICKY PLAYER (opt-3)
        // ==========================================

        // --- Sticky Pro Notice Box ---
        array(
          'type' => 'content',
          'dependency' => array('h5ap_player_type', '==', 'opt-3'),
          'content'    => '
                    <div class="h5ap-pro-notice-box">
                        <h4 class="h5ap-pro-notice-title">Available in HTML5 Audio Player Pro</h4>
                        <p class="h5ap-pro-notice-desc">Pro adds these features to the Sticky Player:</p>
                        <ul class="h5ap-pro-notice-list">
                            <li><strong>AI Transcript:</strong><span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">NEW</span> Write the transcript from the audio in one click. No API key needed.</li>
                            <li><strong>Transcript Download:</strong><span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">NEW</span> Let visitors download the transcript as .vtt or .txt.</li>
                            <li><strong>Pro Skin:</strong> The clean and minimal Simple skin for the sticky player.</li>
                            <li><strong>Background Color:</strong> Set a custom background color for your sticky player.</li>
                            <li><strong>Save State:</strong> Save the player\'s time state so it resumes from where the user left off.</li>
                            <li><strong>Download Button:</strong> Allow users to download the audio file directly.</li>
                            <li><strong>Initial Volume:</strong> Set the initial volume level of the player.</li>
                        </ul>
                        <div class="h5ap-pro-notice-cta">
                            <a href="' . esc_url(admin_url('admin.php?page=html5-audio-player-help-demo#/pricing')) . '" 
                            class="h5ap-pro-notice-button"> ' . $h5ap_crown_icon . ' Upgrade to Pro</a>
                            <span class="h5ap-pro-notice-note">Your players and settings are kept.</span>
                        </div>
                    </div>
                ',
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
}
