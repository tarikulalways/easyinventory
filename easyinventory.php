<?php
/**
 * Plugin Name: Easy POS System
 * Plugin URI: https://pos.com/
 * Version: 0.0.1
 * Author: Tarikul
 * Description: This is a inventory management system plugin (POS)
 * License: GPLv2 or later
 * Text Domain: easyinventory
 */

final class Easyinventory{
    private function __construct(){
        $this->define_constant();
        $this->loade_dependency();
        add_action('plugins_loaded', [$this, 'one_plugin_loaded']);
        add_action('easyinventory_loaded', [$this, 'init_plugin']);
    }

    public static function init(){
        static $instance = false;
        if(! $instance){
            $instance = new self();
        }

        return $instance;
    }

    public function define_constant(){
        define('EASYINVENTORY_VERSION', '0.0.1');
        define('EASYINVENTORY_SETTINGS', 'easyinventory_settings');
        define('EASYINVENTORY_PLUGIN_SLUG', 'easyinventory');
        define('EASYINVENTORY_PLUGIN_FILE', __FILE__);
        define('EASYINVENTORY_PLUGIN_BASENAME', plugin_basename(__FILE__));
        define('EASYINVENTORY_ROOT_DIR_PATH', plugin_dir_path(__FILE__));
        define('EASYINVENTORY_PLUGIN_URL', plugins_url('/' . __FILE__));
        define('EASYINVENTORY_PLUGIN_ASSETS', EASYINVENTORY_ROOT_DIR_PATH . 'assets');
        define('EASYINVENTORY_PLUGIN_INCLUDES', EASYINVENTORY_ROOT_DIR_PATH . 'includes');
    }

    public function one_plugin_loaded(){
        do_action('easyinventory_loaded');
    }

    public function init_plugin(){
        do_action('easyinventory_before_start');
        $this->dispatch_hook();
        do_action('easyinventory_init');
    }

    public function dispatch_hook(){
        if(is_admin()){
            Easyinventory\Admin::init();
        }
    }

    public function loade_dependency(){
        require_once EASYINVENTORY_PLUGIN_INCLUDES . '/autoload.php';
    }


}

function easyinventory_start(){
    return Easyinventory::init();
}
easyinventory_start();