<?php

namespace Easyinventory\Admin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Security check
}

class Menu{
    
    public static function init(){
        $self = new self();
        add_action('admin_menu', [$self, 'admin_menu_register']);
    }

    public function admin_menu_register(){
        add_menu_page('EasyInventory', 'EasyInventory', 'manage_options', EASYINVENTORY_PLUGIN_SLUG, [$this, 'load_main_template'], '');
        add_submenu_page(EASYINVENTORY_PLUGIN_SLUG, 'Dashboard', 'Dashboard', 'manage_options', EASYINVENTORY_PLUGIN_SLUG , [$this, 'load_main_template']);
        add_submenu_page(EASYINVENTORY_PLUGIN_SLUG, 'POS', 'POS', 'manage_options', EASYINVENTORY_PLUGIN_SLUG . '-pos', [$this, 'load_main_template']);
        add_submenu_page(EASYINVENTORY_PLUGIN_SLUG, 'Taxonomy', 'Taxonomy', 'manage_options', EASYINVENTORY_PLUGIN_SLUG . '-taxonomy', [$this, 'load_main_template']);
        add_submenu_page(EASYINVENTORY_PLUGIN_SLUG, 'Product', 'Product', 'manage_options', EASYINVENTORY_PLUGIN_SLUG . '-product', [$this, 'load_main_template']);
    }

    public function load_main_template(){
        echo '<div class="easyinventory">Comming Soon!</div>';
    }
}