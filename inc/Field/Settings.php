<?php

namespace H5APPlayer\Field;

if (!defined('ABSPATH')) {
    exit;
}

use H5APPlayer\Helper\Functions;

class Settings
{
  protected $prefix = 'h5ap_settings';

  public function register()
  {

    add_action('init', array($this, 'registerSettings'), 0);
    add_filter('csf_h5ap_settings_save', array($this, 'keep_saved_values'));
  }

  // Saving Settings replaces the stored option with the fields of this version. Values saved by an earlier version for
  // fields that no longer exist (the shortcode defaults, the analytics retention) are kept.
  public function keep_saved_values($data)
  {
    $old = get_option($this->prefix);
    if (empty($data) || !is_array($data) || !is_array($old)) {
      return $data;
    }
    return $data + $old;
  }

  public function registerSettings()
  {
    if (!class_exists('CSF')) {
      return false;
    }

    \CSF::createOptions($this->prefix, array(
      'framework_title' => \esc_html__('Html5 Audio Player Settings', 'html5-audio-player'),
      'menu_title' => \esc_html__('Settings', 'html5-audio-player'),
      'menu_slug'  => 'html5-audio-player-settings',
      'menu_parent' => 'html5-audio-player',
      'menu_type' => 'submenu',
      'theme' => 'light',
      'show_bar_menu' => false,
      /* translators: %s: link to bplugins.com */
      'footer_text' => sprintf(\esc_html__('Powered by %s', 'html5-audio-player'), '<a href="https://bplugins.com" target="_blank" rel="noopener noreferrer">bPlugins</a>'),
    ));

    $this->performance_settings();
    $this->white_listed_stream_url();
  }

  public function performance_settings()
  {
    \CSF::createSection($this->prefix, array(
      'title' => \esc_html__('Performance', 'html5-audio-player'),
      'fields' => array(
        array(
          'id'      => 'h5ap_lazy_load',
          'type'    => 'switcher',
          'title'   => \esc_html__('Enable Lazy Load', 'html5-audio-player'),
          'default' => false,
          'desc'    => \esc_html__('Enable this to only initialize and load the player and its resources when it enters the viewport.', 'html5-audio-player')
        ),
        array(
          'id'      => 'h5ap_loading_spinner',
          'type'    => 'switcher',
          'title'   => \esc_html__('Loading spinner', 'html5-audio-player') . ' <span class="h5ap-an-new-badge">' . \esc_html__('New', 'html5-audio-player') . '</span>',
          'default' => true,
          'desc'    => \esc_html__('Show a spinner on the play button while the audio is loading after play is pressed (for example a large file or a Google Drive link).', 'html5-audio-player')
        ),
      )
    ));
  }

  public function white_listed_stream_url()
  {
    \CSF::createSection($this->prefix, array(
      'title' => \esc_html__('White List Stream URL', 'html5-audio-player'),
      'fields' => array(
        array(
          'type'    => 'content',
          'content' => '
            <div class="h5ap-settings-shortcode-container" style="max-width: 100%; margin-bottom: 24px;">
              <div class="h5ap-settings-shortcode-title" style="display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-shield" style="color: var(--success-color);" aria-hidden="true"></span> ' . \esc_html__('Stream Whitelist Security', 'html5-audio-player') . '
              </div>
              <div class="h5ap-settings-shortcode-desc" style="line-height: 1.5; font-size: 12px; color: var(--text-secondary);">
                ' . \esc_html__('To prevent hotlinking, protect bandwidth, and authorize metadata/played history fetching, you can restrict access to specific hostnames.', 'html5-audio-player') . '
                <br><br>
                <strong>' . \esc_html__('How to use:', 'html5-audio-player') . '</strong> ' . \esc_html__('Click the Add New button and enter only the stream hostname (without protocols, paths, or query strings).', 'html5-audio-player') . '
                <br><br>
                <strong>' . \esc_html__('Example:', 'html5-audio-player') . '</strong>
                <br>
                &bull; ' . \esc_html__('Full Stream URL:', 'html5-audio-player') . ' <code>https://classicrock.stream.laut.fm/classicrock</code>
                <br>
                &bull; ' . \esc_html__('What to remove:', 'html5-audio-player') . ' <code>https://</code> / <code>http://</code> ' . \esc_html__('(from the beginning) and', 'html5-audio-player') . ' <code>/classicrock</code> ' . \esc_html__('(from the end).', 'html5-audio-player') . '
                <br>
                &bull; ' . \esc_html__('Value to enter:', 'html5-audio-player') . ' <code>classicrock.stream.laut.fm</code>
              </div>
            </div>
          '
        ),
        array(
          'id' => 'white_listed_stream_url',
          'title' => '',
          'type' => 'group',
          // Keep only the hostname of each entry, as the help text says.
          'sanitize' => function ($rows) {
            $clean = [];
            foreach (is_array($rows) ? $rows : [] as $row) {
              $host = is_array($row) && isset($row['url']) ? Functions::streamHost($row['url']) : '';
              if ($host !== '') {
                $clean[] = ['url' => $host];
              }
            }
            return $clean;
          },
          'fields' => array(
            array(
              'id' => 'url',
              'type' => 'text',              
              'desc' => \esc_html__('Enter the stream URL or hostname. Protocols (http/https) and paths will be automatically removed.', 'html5-audio-player'),
              'title' => \esc_html__('Stream URL / Hostname', 'html5-audio-player'),
            ),
          )
        ),
       
      )
    ));
  }

}
