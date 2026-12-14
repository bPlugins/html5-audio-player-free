<?php
namespace H5APPlayer\Helper;

if (!defined('ABSPATH')) {
    exit;
}
use H5APPlayer\Helper\Functions;

class LocalizeScript{

    public static function translatedText(){
       return [
            "restart" =>  Functions::getSetting("h5apt_restart",'Restart') ,
            "rewind" =>  Functions::getSetting("h5apt_rewind",'Rewind {seektime}s') ,
            "play" =>  Functions::getSetting("h5apt_play",'Play'),
            "pause" =>  Functions::getSetting("h5apt_pause",'Pause'),
            "fastForward:" =>  Functions::getSetting("h5apt_forward_seektime",'Forward {seektime}s'),
            "seek" =>  Functions::getSetting("h5apt_seek",'Seek'), 
            "seekLabel" =>  Functions::getSetting("h5apt_currenttime_of_duration",'{currentTime} of {duration}'),
            "played" =>  Functions::getSetting("h5apt_played",'Played'),
            "buffered" =>  Functions::getSetting("buffered",'Buffered'),
            "currentTime:" =>  Functions::getSetting("h5apt_current_time",'Current time'),
            "duration" =>  Functions::getSetting("h5apt_duration",'Duration'),
            "volume" =>  Functions::getSetting("h5apt_volume",'Volume'),
            "mute" =>  Functions::getSetting("h5apt_mute",'Mute'),
            "unmute" =>  Functions::getSetting("h5apt_unmute",'Unmute'),
            "enableCaptions" => Functions::getSetting('h5apt_enable_captions', 'Enable captions'),
            "disableCaptions" => Functions::getSetting('h5apt_disable_captions', 'Disable captions'),
            "download" =>  Functions::getSetting("download",'Download'),
            "enterFullscreen" => Functions::getSetting('h5apt_enter_fullscreen', 'Enter fullscreen'),
            "exitFullscreen" => Functions::getSetting('h5apt_exit_fullscreen', 'Exit fullscreen'),
            "frameTitle" =>  Functions::getSetting("h5apt_player_for",'Player for {title}'),
            "captions" => Functions::getSetting('h5apt_captions', 'Captions'),
            "settings" =>  Functions::getSetting("h5apt_settings",'Settings'),
            "pip" => Functions::getSetting('h5apt_pip', 'PIP'),
            "menuBack" =>  Functions::getSetting("h5apt_go_back",'Go back to previous menu'),
            "speed" =>  Functions::getSetting("h5apt_speed",'Speed'),
            "normal" =>  Functions::getSetting("h5apt_normal",'Normal') ,
            "quality" =>  Functions::getSetting("h5apt_quality",'Quality'),
            "loop" =>  Functions::getSetting("h5apt_loop",'Loop'),
            "start" =>  Functions::getSetting("h5apt_start",'Start'),
            "end" =>  Functions::getSetting("h5apt_end",'End'),
            "all" =>  Functions::getSetting("h5apt_all",'All'),
            "reset" =>  Functions::getSetting("h5apt_reset",'Reset'),
            "disabled" =>  Functions::getSetting("h5apt_disabled",'Disabled'),
            "enabled" =>  Functions::getSetting("h5apt_enabled",'Enabled'),
            "advertisement" => Functions::getSetting('h5apt_ad', 'Ad'),
            "qualityBadge" =>  [
                "2160" =>  '4K',
                "1440"=> 'HD',
                "1080"=> 'HD',
                "720" =>  'HD',
                "576" => 'SD',
                "480" =>  'SD',
            ],
        ];
    }
}
