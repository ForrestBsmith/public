<?php

class Whizzie {

	public function __construct() {
		$this->init();
	}

	public function init()
	{
		
	}

	public static function law_office_lite_setup_widgets(){

	set_theme_mod( 'law_office_lite_header_email', 'medical12@example.com' );
	set_theme_mod( 'law_office_lite_header_location_text', 'Location1234newyear' );
	set_theme_mod( 'law_office_lite_header_location_link', '#' );
	set_theme_mod( 'law_office_lite_header_phone_number', '1234567890' );
	set_theme_mod( 'law_office_lite_header_button_text', 'Consultaion' );
	set_theme_mod( 'law_office_lite_header_button_link', '#' );
	set_theme_mod('law_office_lite_social_links_settings', array(
		array(
			"link_text" => "fab fa-instagram",
			"link_url" => "www.instagram.com"
		),
		array(
			"link_text" => "fab fa-twitter",
			"link_url" => "www.twitter.com"
		),
		array(
			"link_text" => "fab fa-youtube",
			"link_url" => "www.youtube.com"
		),
		array(
			"link_text" => "fab fa-linkedin-in",
			"link_url" => "www.linkedin.com"
		)
	));

}

}
 