<?php
/**
 * Child Theme Header
 *
 * @package Law Office Lite Child
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip link -->
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content','law-office-lite'); ?></a>

<!-- Top Info Bar -->
<div class="top-info-bar bg-light py-1">
    <div class="container d-flex justify-content-end align-items-center small flex-wrap">
        <?php if(get_theme_mod('law_office_lite_header_email')) : ?>
            <a class="me-3" href="mailto:<?php echo esc_url(get_theme_mod('law_office_lite_header_email')); ?>">
                <i class="fa-solid fa-envelope-open-text me-1"></i><?php echo esc_html(get_theme_mod('law_office_lite_header_email')); ?>
            </a>
        <?php endif; ?>

        <?php if(get_theme_mod('law_office_lite_header_phone_number')) : ?>
            <a class="me-3" href="tel:<?php echo esc_url(get_theme_mod('law_office_lite_header_phone_number')); ?>">
                <i class="fas fa-phone me-1"></i><?php echo esc_html(get_theme_mod('law_office_lite_header_phone_number')); ?>
            </a>
        <?php endif; ?>

        <?php if(get_theme_mod('law_office_lite_header_location_text') && get_theme_mod('law_office_lite_header_location_link')) : ?>
            <a target="_blank" href="<?php echo esc_url(get_theme_mod('law_office_lite_header_location_link')); ?>" class="me-3">
                <i class="fa-solid fa-location-dot me-1"></i><?php echo esc_html(get_theme_mod('law_office_lite_header_location_text')); ?>
            </a>
        <?php endif; ?>

        <?php $social_links = get_theme_mod('law_office_lite_social_links_settings'); ?>
        <?php if($social_links && (is_array($social_links) || is_object($social_links))) : ?>
            <span class="social-links">
                <?php foreach($social_links as $link) : ?>
                    <a class="me-2" href="<?php echo esc_url($link['link_url']); ?>" target="_blank">
                        <i class="<?php echo esc_attr($link['link_text']); ?>"></i>
                    </a>
                <?php endforeach; ?>
            </span>
        <?php endif; ?>
    </div>
</div>

<!-- Main Navbar -->
<header class="header sticky-top shadow-sm bg-white">
    <div class="container d-flex justify-content-between align-items-center py-2">

        <!-- Logo -->
        <div class="logo d-flex align-items-center">
            <?php if(function_exists('the_custom_logo')) { the_custom_logo(); } ?>
            <a class="navbar-brand fw-bold imary ms-2" href="<?php echo esc_url(home_url('/')); ?>">
                <?php bloginfo('name'); ?>
            </a>
        </div>

        <!-- Mobile toggle -->
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu"
    aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
</button>

<!-- Navigation -->
<nav class="collapse navbar-collapse" id="main-menu">
    <ul class="navbar-nav ms-auto align-items-lg-center flex-column flex-lg-row">
        <li class="nav-item"><a class="nav-link" href="#plans">Plans</a></li>
        <li class="nav-item"><a class="nav-link" href="#why">Why Us</a></li>
        <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item ms-lg-3">
            <a href="#contact" class="btn border rounded">Get a Quote</a>
        </li>
    </ul>
</nav>
    </div>
</header>
