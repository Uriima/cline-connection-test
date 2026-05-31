<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class CookOnline_Activator {public static function activate(){CookOnline_Markets::register();CookOnline_Products::register();if(false===get_option(CookOnline_Settings::OPTION,false))add_option(CookOnline_Settings::OPTION,CookOnline_Settings::defaults());CookOnline_Seed_Data::run();flush_rewrite_rules();}public static function deactivate(){flush_rewrite_rules();}}
