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
      'title' => \__('Player Configuration', 'html5-audio-player'),
      'post_type' => 'audioplayer',
    ));

    \CSF::createMetabox('_h5ap_plyr_skins', array(
      'title' => \__('Pro Version Skins', 'html5-audio-player'),       
      'post_type' => 'audioplayer',
      'context' => 'side',
    ));

    $this->configure($prefix);
  }

  public function configure($prefix) {

    $h5ap_crown_icon = '<span class="h5ap-crown-icon" style="display: inline-flex; width: 18px; height: 18px; vertical-align: middle; margin-right: 5px; align-items: center; justify-content: center;"><img src="' . H5AP_PLUGIN_DIR . 'assets/images/crown.png" alt="pro-icon" style="width: 18px; height: 16px; display: block;" /></span>';

     \CSF::createSection($prefix, array(
      'fields' => array(

        // ==========================================
        // MAIN PLAYER TYPE SELECTOR
        // ==========================================
        array(
          'id' => 'h5ap_player_type',
          'type' => 'button_set',
          'title' => \__('Player Type', 'html5-audio-player'),
          'class' => 'abu-button-set-trigger',
          'options' => array(
            'opt-1' => 'Standard Player',
            'opt-3' => 'Sticky Player',
          ),
          'desc' => \__('Select player mode: Standard (single track) or Sticky (fixed screen bottom bar). For playlists, use the Audio Playlist block.', 'html5-audio-player'),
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
              <span>🎵</span> ' . \__('1. Audio Source &amp; Metadata', 'html5-audio-player') . '
            </div>
          ',
        ),
        array(
          'id' => 'h5vp_default_audio',
          'type' => 'upload',
          'title' => \__('Audio File', 'html5-audio-player'),
          'desc' => \__('Upload or select an audio file to play.', 'html5-audio-player'),
          'library' => 'audio',
          'dependency' => array('h5ap_player_type', 'any', 'opt-1,opt-3'),
          'button_title' => 'Upload Audio',
          'remove_title' => 'Remove Audio',
        ),
        // Sticky player title and poster. The sticky template reads these keys, so existing players keep their values.
        array(
          'id' => 'title_sticky',
          'type' => 'text',
          'title' => \__('Title', 'html5-audio-player'),
          'default' => 'Audio Title',
          'desc' => \__('Enter the title of the audio', 'html5-audio-player'),
          'dependency' => array('h5ap_player_type', '==', 'opt-3'),
        ),
        array(
          'id' => 'poster_sticky',
          'type' => 'upload',
          'library' => 'image',
          'title' => \__('Poster', 'html5-audio-player'),
          'button_title' => \__('Add or Upload Poster Image', 'html5-audio-player'),
          'remove_title' => \__('Remove', 'html5-audio-player'),
          'desc' => \__('100x100 px photo is the standard poster size, accepted file type .png, .jpeg, .jpg ', 'html5-audio-player'),
          'dependency' => array('h5ap_player_type', '==', 'opt-3'),
        ),
        array(
          'id' => 'standard_skin',
          'type' => 'button_set',
          'title' => \__('Player Skin', 'html5-audio-player'),
          'options' => array(
            'default' => 'Default',
            'fusion' => 'Fusion',
            'stamp' => 'Stamp',
            'wave' => 'Wave',
          ),
          'desc' => \__('Choose a visual skin for the standard player.', 'html5-audio-player'),
          'default' => 'default',
          'dependency' => array('h5ap_player_type', '==', 'opt-1'),
        ),
        array(
          'id' => 'title',
          'type' => 'text',
          'title' => \__('Title', 'html5-audio-player'),
          'default' => 'Audio Title',
          'desc' => \__('Enter the title of the audio', 'html5-audio-player'),
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', 'not-any', 'default'),
          ),
        ),
        array(
          'id' => 'author',
          'type' => 'text',
          'title' => \__('Author', 'html5-audio-player'),
          'default' => 'Author Name',
          'desc' => \__('Enter the author of the audio', 'html5-audio-player'),
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', 'any', 'wave'),
          ),
        ),
        array(
          'id' => 'sticky_poster',
          'type' => 'upload',
          'library' => 'image',
          'title' => \__('Poster', 'html5-audio-player'),
          'button_title' => \__('Add or Upload Poster Image', 'html5-audio-player'),
          'remove_title' => \__('Remove', 'html5-audio-player'),
          'desc' => \__('100x100 px photo is the standard poster size, accepted file type .png, .jpeg, .jpg ', 'html5-audio-player'),
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', 'not-any', 'default,stamp'),
          ),
        ),
        array(
          'id' => 'hide_poster',
          'type' => 'switcher',
          'title' => \__('Hide Poster Image <span class="h5ap-new-badge" style="background:#04a504;color:#fff;font-size:10px;padding:2px 6px;border-radius:0;margin-left:6px;font-weight:600;">NEW</span>', 'html5-audio-player'),
          'desc' => \__('Show the Fusion player without any image (the default image is not loaded either).', 'html5-audio-player'),
          'default' => false,
          'dependency' => array(
            array('h5ap_player_type', '==', 'opt-1'),
            array('standard_skin', '==', 'fusion'),
          ),
        ),
        array(
          'id'         => 'waveType',
          'type'       => 'select',
          'title'      => \__('Waveform Style <span class="h5ap-new-badge" style="background:#04a504;color:#fff;font-size:10px;padding:2px 6px;border-radius:0;margin-left:6px;font-weight:600;">NEW</span>', 'html5-audio-player'),
          'desc'       => \__('Choose between dynamic jumping equalizer bars or a SoundCloud-style static waveform.', 'html5-audio-player'),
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
              <span>🎛️</span> ' . \__('2. Controls &amp; Components', 'html5-audio-player') . '
            </div>
          ',
        ),
        array(
          'id' => 'controls',
          'type' => 'button_set',
          'title' => \__('Control buttons and Components', 'html5-audio-player'),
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
          'help' => \__('Click on the item to turn ON/OFF', 'html5-audio-player'),
          'desc' => \__('Enable/Disable audio player controls. Note: Play button is mandatory and always enabled for proper player functionality.', 'html5-audio-player'),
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
              <span>🎨</span> ' . \__('3. Theme, Colors &amp; Styling', 'html5-audio-player') . '
            </div>
          ',
        ),
        array(
          'id' => 'control_color',
          'type' => 'color',
          'title' => \__('Control color', 'html5-audio-player'),
          'desc' => \__('Set the color for the player control buttons (like play, pause, volume).', 'html5-audio-player'),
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
          'title' => \__('Player Width', 'html5-audio-player'),
          'desc' => \__('Set the maximum width of the standard player (in pixels or percentage).', 'html5-audio-player'),
          'default' => array(
            'width' => '100',
            'unit' => '%',
          ),
          'dependency' => array('h5ap_player_type', '==', 'opt-1', 'all')
        ),
        array(
          'id' => 'plp_align',
          'type' => 'button_set',
          'title' => \__('Player Alignment', 'html5-audio-player'),
          'desc' => \__('Set the horizontal alignment of the player within its container.', 'html5-audio-player'),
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
          'title' => \__('Border radius', 'html5-audio-player'),
          'desc' => \__('Defines the radius of the Player\'s corners.', 'html5-audio-player'),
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
              <span>⚡</span> ' . \__('4. Playback Behavior &amp; Options', 'html5-audio-player') . '
            </div>
          ',
        ),
        array(
          'id' => 'autoplay',
          'type' => 'switcher',
          'title' => \__('AutoPlay', 'html5-audio-player'),
          'desc' => \__('AutoPlay starts the player muted, because browsers block sound that starts on its own. While AutoPlay is on, Muted stays on; visitors can unmute from the player. <a href="https://developers.google.com/web/updates/2017/09/autoplay-policy-changes" target="_blank" >Read More</a>', 'html5-audio-player'),
          'default' => false,
          'dependency' => array('h5ap_player_type', '==', 'opt-1')
        ),
        array(
          'id' => 'muted',
          'type' => 'switcher',
          'title' => \__('Muted', 'html5-audio-player'),
          'desc' => \__('Start playback muted. Always on while AutoPlay is on; with AutoPlay off you can choose.', 'html5-audio-player'),
          'default' => false,
          'dependency' => array('h5ap_player_type', '==', 'opt-1')
        ),
        array(
          'id' => 'repeat',
          'type' => 'switcher',
          'title' => \__('Repeat', 'html5-audio-player'),
          'desc' => \__('Enable this to automatically loop the audio playback once it finishes.', 'html5-audio-player'),
          'default' => '0',
          'dependency' => array('h5ap_player_type', '==', 'opt-1', 'all'),
        ),
        array(
          'id'         => 'preload',
          'type'       => 'radio',
          'title'      => \__('Preload Strategy', 'html5-audio-player'),
          'desc'       => \__('Specify how much audio data browser preloads on page load.', 'html5-audio-player'),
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
          'title' => \__('Disable Loading', 'html5-audio-player'),
          'desc' => \__('Enable this option if you want to disable the loading animation', 'html5-audio-player'),
          'default' => '0',
          'dependency' => array('h5ap_player_type', '==', 'opt-1')
        ),
        array(
          'id'      => 'lazy_load',
          'type'    => 'button_set',
          'title'   => \__('Lazy Load', 'html5-audio-player'),
          'desc' => \__('Load player only when in viewport. (Unavailable when "Enable Sticky" is active).', 'html5-audio-player'),
          'options' => array(
            'default' => \__('Inherit (Global Settings)', 'html5-audio-player'),
            'on'      => \__('Enable', 'html5-audio-player'),
            'off'     => \__('Disable', 'html5-audio-player'),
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
          'title' => \__('Enable Sticky', 'html5-audio-player'),
          'desc' => \__('Keep player visible while scrolling. (Hides Lazy Load since sticky players must load immediately).', 'html5-audio-player'),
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
                        <h4 class="h5ap-pro-notice-title">Unlock More with HTML5 Audio Player Pro</h4>
                        <p class="h5ap-pro-notice-desc">Upgrade to use these features in your Standard Player:</p>
                        <ul class="h5ap-pro-notice-list">
                            <li><strong>AI Transcript:</strong><span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">NEW</span> Generate the transcript from the audio automatically with AI.</li>
                            <li><strong>Transcript Download:</strong><span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">NEW</span> Let visitors download the transcript as .vtt or .txt.</li>
                            <li><strong>Pro Skins:</strong> Unlock 7 additional beautifully designed pro player skins.</li>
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
                            <a href="' . admin_url('admin.php?page=html5-audio-player-help-demo#/pricing') . '" 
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
                        <h4 class="h5ap-pro-notice-title">Unlock More with HTML5 Audio Player Pro</h4>
                        <p class="h5ap-pro-notice-desc">Upgrade to use these features in your Sticky Player:</p>
                        <ul class="h5ap-pro-notice-list">
                            <li><strong>AI Transcript:</strong><span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">NEW</span> Write the transcript from the audio in one click. No API key needed.</li>
                            <li><strong>Transcript Download:</strong><span style="display:inline-block;background:#04a504;color:#fff;font-size:10px;line-height:1.6;padding:1px 6px;border-radius:0;margin:0 6px 0 4px;font-weight:600;vertical-align:middle;">NEW</span> Let visitors download the transcript as .vtt or .txt.</li>
                            <li><strong>Pro Skin:</strong> Unlock the clean and minimal Simple skin for your sticky player.</li>
                            <li><strong>Background Color:</strong> Set a custom background color for your sticky player.</li>
                            <li><strong>Repeat:</strong> Loop the audio to play continuously.</li>
                            <li><strong>Save State:</strong> Save the player\'s time state so it resumes from where the user left off.</li>
                            <li><strong>Download Button:</strong> Allow users to download the audio file directly.</li>
                            <li><strong>Initial Volume:</strong> Set the initial volume level of the player.</li>
                        </ul>
                        <div class="h5ap-pro-notice-cta">
                            <a href="' . admin_url('admin.php?page=html5-audio-player-help-demo#/pricing') . '" 
                            class="h5ap-pro-notice-button"> ' . $h5ap_crown_icon . ' Upgrade to Pro</a>
                            <span class="h5ap-pro-notice-note">Your players and settings are kept.</span>
                        </div>
                    </div>
                ',
        ),

      )
    ));

    \CSF::createSection('_h5ap_plyr_skins', array(
      'title' => \__('The following skins are available in the pro version.', 'html5-audio-player'),
      'post_type' => 'audioplayer',
      'context' => 'side',
      'fields' => array(
        array(
          'id' => 'standard_skin',
          'type' => 'content',
          'content' => '
          <div class="h5ap-skin-box">
            <h3>Card 1</h3>
            <img src="' . H5AP_PLUGIN_DIR . 'assets/images/skins/card-1.png" alt="Standard">
            <h3>Card 2</h3>
            <img src="' . H5AP_PLUGIN_DIR . 'assets/images/skins/card-2.png" alt="Standard">
            <h3>Simple 1</h3>
            <img src="' . H5AP_PLUGIN_DIR . 'assets/images/skins/simple-1.png" alt="Standard">
            <h3>Simple 2</h3>
            <img src="' . H5AP_PLUGIN_DIR . 'assets/images/skins/simple-2.png" alt="Standard">
            <h3>Player 9</h3>
            <img src="' . H5AP_PLUGIN_DIR . 'assets/images/skins/player-9.png" alt="Standard">
            <h3>Player 10</h3>
            <img src="' . H5AP_PLUGIN_DIR . 'assets/images/skins/player-10.png" alt="Standard">
            <h3>Player 11</h3>
            <img src="' . H5AP_PLUGIN_DIR . 'assets/images/skins/player-11.png" alt="Standard">
          </div>  
          ',
        )
      )
    ));
  }
}
