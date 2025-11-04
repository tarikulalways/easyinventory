<?php

namespace Easyinventory;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Security check
}

class Admin{

    public static function init(){
        $self = new self();
        $self->dispatch_admin();
    }

    public function dispatch_admin(){
        Admin\Menu::init();
    }
}