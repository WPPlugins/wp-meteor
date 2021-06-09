<?php

/**
 * WP_Meteor
 *
 * @package   WP_Meteor
 * @author    Aleksandr Guidrevitch <alex@excitingstartup.com>
 * @copyright 2020 wp-meteor.com
 * @license   GPL 2.0+
 * @link      https://wp-meteor.com
 */

namespace WP_Meteor\Blocker\Exclusions;

/**
 * Provide Import and Export of the settings of the plugin
 */
class Compatibility extends \WP_Meteor\Blocker\Base
{
    public $adminPriority = -1;
    public $priority = 100;
    public $defaultEnabled = true;
    public $rocket_delay_js_script_regexp = '';

    public function __construct()
    {
        parent::__construct();

        add_filter('wpmeteor_exclude', function ($content, $exclude) {
            // Fast Velocity Minify
            if (strpos($content, 'function fvmuag(') !== false) {
                return true;
            }

            // Divi
            if (strpos($content, 'function et_core_page_resource_fallback(') !== false) {
                return true;
            }

            // WP Rocket Lazyload
            if (
                preg_match('/\blazyLoadOptions\s*=/', $content)
                || preg_match('/\/lazyload\.min\.js/i', $content)
            ) {
                return true;
            }

            // Autoptimize Lazyload
            if (
                preg_match('/\blazySizesConfig\s*=/', $content)
                || preg_match('/\/lazysizes\.min\.js/i', $content)
                || strpos('function wprRemoveCPCSS(', $content) !== false
            ) {
                return true;
            }

            // WP Rocket delay_js support
            // WP Rocket delays all the scripts but those listed
            /*
            if (
                $this->rocket_delay_js_script_regexp
                && !preg_match('#(' . $this->rocket_delay_js_script_regexp . ')#', $content)
            ) {
                return true;
            }
            */

            return $exclude;
        }, null, 2);

        /*
        add_filter('rocket_delay_js_scripts', function ($delay_js_scripts) {
            if (!empty($delay_js_scripts)) {
                foreach ((array) $delay_js_scripts as $i => $delay_js_script) {
                    $delay_js_scripts[$i] = preg_quote(str_replace('#', '\#', $delay_js_script), '#');
                }

                $this->rocket_delay_js_script_regexp = implode('|', $delay_js_scripts);
            }
            return $delay_js_scripts;
        });
        */
    }

    public function backend_display_settings()
    {
    }

    public function backend_adjust_wpmeteor($wpmeteor, $settings)
    {
        return $wpmeteor;
    }

    public function backend_save_settings($sanitized, $settings)
    {
        return $sanitized;
    }

    /* triggered from wpmeteor_load_settings */
    public function load_settings($settings)
    {
        return $settings;
    }

    public function frontend_adjust_wpmeteor($wpmeteor, $settings)
    {
        return $wpmeteor;
    }
}
