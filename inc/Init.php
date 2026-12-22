<?php

namespace H5APPlayer;

if (!defined('ABSPATH')) {
    exit;
}

class Init {

    public static function get_services() {
        return [
            Base\GlobalAction::class,
            Elementor\Widgets\Register::class,
            Elementor\Controls\Register::class,
            PostType\AudioPlayer::class,
            PostType\RadioPlayer::class,
            Field\AudioPlayer::class,
            Field\Settings::class,
            Core\Ajax::class,
            Services\Shortcode::class,
            Services\EnqueueAssets::class,
            Model\GlobalChanges::class,
            Helper\Functions::class,
            Helper\Kses::class,
            Analytics\Analytics::class,
        ];
    }

   

    public static function register_services() {
        foreach (self::get_services() as $class) {
            $services = self::instantiate($class);
            if (method_exists($services, 'register')) {
                $services->register();
            }
        }
    }

    private static function instantiate($class) {
        if (class_exists($class)) {
            return new $class();
        }
        return new \stdClass();
    }
}
