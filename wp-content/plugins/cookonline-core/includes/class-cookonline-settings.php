<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class CookOnline_Settings {
 const OPTION='cookonline_core_settings';
 public static function init(){add_action('admin_init',array(__CLASS__,'register'));}
 public static function defaults(){return array('default_city'=>'Port Harcourt','currency_symbol'=>'₦','enable_lagos'=>0,'enable_abuja'=>0,'enable_bank_transfer'=>0,'enable_ussd'=>0,'enable_card_placeholder'=>0,'order_prefix'=>'CO','vat_percent'=>0,'service_charge_percent'=>0,'price_per_km'=>0,'max_market_distance_km'=>0,'google_maps_api_key'=>'','enable_location_prompt'=>1,'lagos_image_url'=>'','abuja_image_url'=>'','lagos_video_url'=>'','abuja_video_url'=>'','enable_referral_capture'=>0,'referral_parameter'=>'ref','affiliate_note'=>'');}
 public static function register(){register_setting('cookonline_core_settings',self::OPTION,array('sanitize_callback'=>array(__CLASS__,'sanitize'),'default'=>self::defaults()));}
 public static function get(){return wp_parse_args(get_option(self::OPTION,array()),self::defaults());}
 public static function sanitize($in){$out=self::defaults();foreach(array('enable_lagos','enable_abuja','enable_bank_transfer','enable_ussd','enable_card_placeholder','enable_location_prompt','enable_referral_capture') as $k)$out[$k]=empty($in[$k])?0:1;foreach(array('vat_percent','service_charge_percent','price_per_km','max_market_distance_km') as $k)$out[$k]=floatval($in[$k]??0);foreach(array('lagos_image_url','abuja_image_url','lagos_video_url','abuja_video_url') as $k)$out[$k]=esc_url_raw($in[$k]??'');$out['google_maps_api_key']=sanitize_text_field($in['google_maps_api_key']??'');$out['default_city']=sanitize_text_field($in['default_city']??'Port Harcourt');$out['currency_symbol']=sanitize_text_field($in['currency_symbol']??'₦');$out['order_prefix']=sanitize_key($in['order_prefix']??'CO');$out['referral_parameter']=sanitize_key($in['referral_parameter']??'ref');$out['affiliate_note']=sanitize_textarea_field($in['affiliate_note']??'');return $out;}
 public static function frontend(){$s=self::get();unset($s['google_maps_api_key'],$s['affiliate_note']);return $s;}
}
