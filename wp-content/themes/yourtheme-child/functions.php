<?php
// Enqueue parent and child styles
function yourtheme_child_enqueue_styles() {
    $parenthandle = 'parent-style'; // This can be changed if the parent theme uses a custom handle
    $theme = wp_get_theme();

    wp_enqueue_style( $parenthandle, get_template_directory_uri() . '/style.css',
        array(),  // dependencies
        $theme->parent()->get('Version')
    );

    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css',
        array( $parenthandle ),
        $theme->get('Version')
    );
}
add_action( 'wp_enqueue_scripts', 'yourtheme_child_enqueue_styles' );

// Custom walker to add Bootstrap classes and button for last item
class Child_Theme_Nav_Walker extends Walker_Nav_Menu {

    function start_el(&$output, $item, $depth=0, $args=[], $id=0) {
        $classes = empty($item->classes) ? [] : (array) $item->classes;
        $classes[] = 'nav-item';

        $attributes  = !empty($item->url) ? ' href="' . esc_url($item->url) . '"' : '';
        $attributes .= ' class="nav-link"';

        // Make last menu item a button if last_as_button is set
        if (!empty($args->last_as_button) && end($args->menu->items) === $item) {
            $attributes = ' href="' . esc_url($item->url) . '" class="btn border rounded"';
        }

        $output .= '<li class="' . esc_attr(implode(' ', $classes)) . '">';
        $output .= '<a' . $attributes . '>' . apply_filters('the_title', $item->title, $item->ID) . '</a>';
    }

    function end_el(&$output, $item, $depth=0, $args=[], $id=0) {
        $output .= "</li>\n";
    }
}
function enqueue_bootstrap_for_child() {
    // Bootstrap CSS (optional if not already loaded)
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');

    // Bootstrap JS
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'enqueue_bootstrap_for_child');
