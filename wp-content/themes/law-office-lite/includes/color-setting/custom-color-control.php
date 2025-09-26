<?php

  $law_office_lite_theme_custom_setting_css = '';

    // Global Color
    $law_office_lite_first_theme_color = get_theme_mod('law_office_lite_first_theme_color', '#B68C5A');
    $law_office_lite_second_theme_color = get_theme_mod('law_office_lite_second_theme_color', '#000000');
    $law_office_lite_third_theme_color = get_theme_mod('law_office_lite_third_theme_color', '#162542');

    $law_office_lite_theme_custom_setting_css .=':root {';
        $law_office_lite_theme_custom_setting_css .='--primary-theme-color: '.esc_attr($law_office_lite_first_theme_color ).'!important;';
        $law_office_lite_theme_custom_setting_css .='--secondary-theme-color: '.esc_attr($law_office_lite_second_theme_color ).'!important;';
        $law_office_lite_theme_custom_setting_css .='--tertiary-theme-color: '.esc_attr($law_office_lite_third_theme_color ).'!important;';
    $law_office_lite_theme_custom_setting_css .='}';

	// Scroll to top alignment
	$law_office_lite_scroll_alignment = get_theme_mod('law_office_lite_scroll_alignment', 'right');

    if($law_office_lite_scroll_alignment == 'right'){
        $law_office_lite_theme_custom_setting_css .='.scroll-up{';
            $law_office_lite_theme_custom_setting_css .='right: 30px;!important;';
			$law_office_lite_theme_custom_setting_css .='left: auto;!important;';
        $law_office_lite_theme_custom_setting_css .='}';
    }else if($law_office_lite_scroll_alignment == 'center'){
        $law_office_lite_theme_custom_setting_css .='.scroll-up{';
            $law_office_lite_theme_custom_setting_css .='left: calc(50% - 10px) !important;';
        $law_office_lite_theme_custom_setting_css .='}';
    }else if($law_office_lite_scroll_alignment == 'left'){
        $law_office_lite_theme_custom_setting_css .='.scroll-up{';
            $law_office_lite_theme_custom_setting_css .='left: 30px;!important;';
			$law_office_lite_theme_custom_setting_css .='right: auto;!important;';
        $law_office_lite_theme_custom_setting_css .='}';
    }

    // Woocommerce Sale Position
    $law_office_lite_sale_badge_position = get_theme_mod( 'law_office_lite_sale_badge_position','right');
    if($law_office_lite_sale_badge_position == 'left'){
        $law_office_lite_theme_custom_setting_css .='.woocommerce ul.products li.product .onsale{';
            $law_office_lite_theme_custom_setting_css .='left: 10px; right: auto;';
        $law_office_lite_theme_custom_setting_css .='}';
    }else if($law_office_lite_sale_badge_position == 'right'){
        $law_office_lite_theme_custom_setting_css .='.woocommerce ul.products li.product .onsale{';
            $law_office_lite_theme_custom_setting_css .='left: auto; right: 10px;';
        $law_office_lite_theme_custom_setting_css .='}';
    }